#!/usr/bin/env python3
"""Authenticated group views, merge metadata, CSV and archive tests on isolated data."""
from pathlib import Path
import tempfile,os,socket,subprocess,json,time,urllib.request,urllib.error,urllib.parse,http.cookiejar,re,uuid,csv,io
root=Path(__file__).resolve().parents[1]
with tempfile.TemporaryDirectory(prefix='phone-http-') as tmp:
 env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=tmp,APP_ADMIN_PATH='/office-test')
 sock=socket.socket();sock.bind(('127.0.0.1',0));port=sock.getsockname()[1];sock.close();base=f'http://127.0.0.1:{port}'
 log=tempfile.TemporaryFile();server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(root/'public'),str(root/'src/dev-router.php')],env=env,stdout=log,stderr=log)
 client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
 def req(path,body=None,form=False,csrf=None):
  headers={'Origin':base};payload=None
  if body is not None:payload=(urllib.parse.urlencode(body) if form else json.dumps(body)).encode();headers['Content-Type']='application/x-www-form-urlencoded' if form else 'application/json'
  if csrf:headers['X-CSRF-Token']=csrf
  try:
   with client.open(urllib.request.Request(base+path,data=payload,headers=headers),timeout=10) as r:return r.status,r.read().decode('utf-8-sig')
  except urllib.error.HTTPError as e:return e.code,e.read().decode('utf-8-sig')
 def api(action,body=None,csrf=None):
  status,text=req(('/api' if action in ['form_token','submit'] else '/office-test/api')+'?action='+action,body,csrf=csrf)
  assert status==200,(status,text);return json.loads(text)
 try:
  for _ in range(80):
   try:req('/api?action=form_token');break
   except urllib.error.URLError:time.sleep(.05)
  status,text=req('/office-test/api?action=leads');assert status==401
  _,login=req('/office-test');csrf=re.search('name="csrf" value="([^"]+)"',login)[1];creds=json.loads((Path(tmp)/'bootstrap-admin.json').read_text());_,html=req('/office-test',dict(creds,csrf=csrf),form=True);csrf=re.search('name="csrf-token" content="([^"]+)"',html)[1]
  payload={'Name':'NORMAL CUSTOMER','Age':37,'Phone2':'01000001111','consent':True,'symptoms':[],'token':api('form_token')['token'],'request_id':str(uuid.uuid4())}
  initial=api('submit',payload);assert initial['ok'] is True and 'track_lead' not in initial
  lead=api('leads')['items'][0];lid=lead['id'];api('update_lead',{'id':lid,'status':'contacted','notes':'KEEP NOTES'},csrf)
  payload=dict(payload,request_id=str(uuid.uuid4()));assert api('submit',payload)['ok'] is True;assert api('submit',payload)['ok'] is True
  other=dict(payload,Phone2='01000002222',request_id=str(uuid.uuid4()));assert api('submit',other)['ok'] is True
  leads=api('leads');assert leads['count']==2 and len(leads['items'])==2
  by_phone={r['phone']:r for r in leads['items']};a=by_phone['01000001111'];b=by_phone['01000002222'];assert a['submit_count']==2 and a['submit_ip_count']==1 and b['submit_count']==1 and a['status']=='contacted'
  assert all(k not in a for k in ['dedup_key','phone_hash','name_hash','request_id','payload'])
  detail=api('detail&id='+str(lid))['item'];assert detail['notes']=='KEEP NOTES' and detail['submit_count']==2 and 'dedup_key' not in detail
  assert api('dashboard')['counts']['total']==2
  _,text=req('/office-test/api?action=export');rows=list(csv.DictReader(io.StringIO(text)));assert len(rows)==2 and {r['电话']:r['提交次数'] for r in rows}=={'01000001111':'2','01000002222':'1'} and '最近提交时间' in rows[0]
  api('update_lead',{'id':lid,'deleted':True},csrf);assert api('leads')['count']==1 and api('leads&status=trash')['count']==1
  again=dict(payload,request_id=str(uuid.uuid4()));assert api('submit',again)['ok'] is True
  assert api('leads')['count']==2 and api('leads&status=trash')['count']==0 and api('detail&id='+str(lid))['item']['submit_count']==3
  assert api('detail&id='+str(lid))['item']['notes']=='KEEP NOTES'
  # Add one genuine pre-dedup row to the same phone; keep its encrypted follow-up history.
  code=r'''$s=db()->prepare('SELECT * FROM leads WHERE id=?');$s->execute([ID]);$r=$s->fetch();$p=unseal($r['payload']);$p['name']='LEGACY OTHER NAME';$p['notes']='LEGACY FOLLOWUP';db()->prepare('INSERT INTO leads(request_id,payload,phone_hash,name_hash,last4_hash,status,source,campaign,country,language,device,browser,is_demo,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute(['legacy-other-row-00001',seal($p),$r['phone_hash'],fingerprint($p['name']),$r['last4_hash'],'qualified','direct','','KR','ko','mobile','Chrome',1,now(),now()]);'''.replace('ID',str(lid))
  p=subprocess.run(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,text=True,capture_output=True);assert p.returncode==0 and not p.stderr,p.stderr
  assert api('leads')['count']==2 and api('dashboard')['counts']['total']==2
  detail=api('detail&id='+str(lid))['item'];assert detail['submit_count']==4 and detail['submit_ip_count']==1 and detail['submit_name_count']==2 and detail['previous_followups'][0]['notes']=='LEGACY FOLLOWUP'
  api('update_lead',{'id':lid,'deleted':True},csrf);assert api('leads')['count']==1 and api('leads&status=trash')['count']==1
  print('PASS HTTP: authenticated list/dashboard/CSV phone-deduped; two phones two users; retry count stable; duplicate badges metadata; notes survive; group archive/re-submit; legacy followup history; no internal hashes exposed')
 finally:
  server.terminate();server.wait(timeout=5);log.seek(0);errors=log.read().decode();log.close();assert not any(x in errors for x in ['Fatal error','ONCARE:','VISIT_STATS:']),errors
