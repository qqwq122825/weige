#!/usr/bin/env python3
"""Optional Kakao contact end-to-end checks in an isolated temporary runtime."""
from pathlib import Path
import tempfile,os,socket,subprocess,json,time,urllib.request,urllib.error,urllib.parse,http.cookiejar,re,uuid,csv,io
root=Path(__file__).resolve().parents[1]
with tempfile.TemporaryDirectory(prefix='kakao-http-') as tmp:
 env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=tmp,APP_ADMIN_PATH='/office-test');sock=socket.socket();sock.bind(('127.0.0.1',0));port=sock.getsockname()[1];sock.close();base=f'http://127.0.0.1:{port}'
 log=tempfile.TemporaryFile();server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(root/'public'),str(root/'src/dev-router.php')],env=env,stdout=log,stderr=log);client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
 def req(path,body=None,form=False,csrf=None):
  h={'Origin':base};data=None
  if body is not None:data=(urllib.parse.urlencode(body) if form else json.dumps(body)).encode();h['Content-Type']='application/x-www-form-urlencoded' if form else 'application/json'
  if csrf:h['X-CSRF-Token']=csrf
  try:
   with client.open(urllib.request.Request(base+path,data=data,headers=h),timeout=10) as r:return r.status,r.read().decode('utf-8-sig')
  except urllib.error.HTTPError as e:return e.code,e.read().decode('utf-8-sig')
 def api(action,body=None,csrf=None):
  status,text=req(('/api' if action in ['form_token','submit'] else '/office-test/api')+'?action='+action,body,csrf=csrf);assert status==200,(status,text);return json.loads(text)
 try:
  for _ in range(80):
   try:status,html=req('/');break
   except urllib.error.URLError:time.sleep(.05)
  forms=re.findall(r'<form\b.*?</form>',html,re.S);assert len(forms)==2
  for form in forms:
   assert form.index('name="Phone2"')<form.index('name="KakaoID"')
   field=re.search(r'<input[^>]*name="KakaoID"[^>]*>',form)[0];assert 'required' not in field and 'maxlength="50"' in field
  ids=re.findall(r'id="([^"]+)"',html);assert len(ids)==len(set(ids))
  _,login=req('/office-test');csrf=re.search('name="csrf" value="([^"]+)"',login)[1];creds=json.loads((Path(tmp)/'bootstrap-admin.json').read_text());_,admin=req('/office-test',dict(creds,csrf=csrf),form=True);csrf=re.search('name="csrf-token" content="([^"]+)"',admin)[1]
  base_payload={'Name':'KAKAO CONTACT TEST','Age':37,'Phone2':'01000001111','consent':True,'symptoms':[],'token':api('form_token')['token']}
  def send(**kw):return api('submit',dict(base_payload,request_id=str(uuid.uuid4()),**kw))
  assert send()['ok'];row=api('leads')['items'][0];lid=row['id'];assert row['kakao_id']==''
  api('update_lead',{'id':lid,'status':'contacted','notes':'KEEP KAKAO FOLLOWUP'},csrf)
  for invalid in [{'not':'text'},'x'*51,'<kakao>','bad\u0001id']:
   status,text=req('/api?action=submit',dict(base_payload,request_id=str(uuid.uuid4()),KakaoID=invalid));assert status==422,(status,text)
  assert send(KakaoID=' synthetic_kakao.01 ')['ok'];detail=api('detail&id='+str(lid))['item'];assert detail['kakao_id']=='synthetic_kakao.01' and detail['status']=='contacted' and detail['notes']=='KEEP KAKAO FOLLOWUP'
  assert send(KakaoID='')['ok'];assert api('detail&id='+str(lid))['item']['kakao_id']=='synthetic_kakao.01'
  latest=dict(base_payload,request_id=str(uuid.uuid4()),KakaoID='synthetic_latest.02');api('submit',latest);api('submit',latest)
  send(Phone2='01000002222',KakaoID='synthetic_other.03')
  rows={r['phone']:r for r in api('leads')['items']};assert len(rows)==2 and rows['01000001111']['submit_count']==4 and rows['01000001111']['kakao_id']=='synthetic_latest.02'
  assert rows['01000002222']['kakao_id']=='synthetic_other.03'
  _,text=req('/office-test/api?action=export');export=list(csv.DictReader(io.StringIO(text)));assert {r['电话']:r['Kakao ID'] for r in export}=={'01000001111':'synthetic_latest.02','01000002222':'synthetic_other.03'}
  raw=b''.join(p.read_bytes() for p in Path(tmp).glob('app.sqlite*'));assert all(x not in raw for x in [b'synthetic_kakao.01',b'synthetic_latest.02',b'synthetic_other.03'])
  print('PASS Kakao HTTP: two optional fields after phone; unique IDs; blank allowed; invalid type/length/control/markup rejected; encrypted storage; authenticated list/detail/CSV; nonempty updates, blank retains; same-phone merge and notes preserved')
 finally:
  server.terminate();server.wait(timeout=5);log.seek(0);errors=log.read().decode();log.close();assert not any(s in errors for s in ['Fatal error','ONCARE:','VISIT_STATS:']),errors
