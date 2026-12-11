#!/usr/bin/env python3
import urllib.request,urllib.error,urllib.parse,http.cookiejar,subprocess,tempfile,os,time,json,re,uuid,pathlib,shutil,socket
ROOT=pathlib.Path(__file__).resolve().parents[1];data=pathlib.Path(tempfile.mkdtemp(prefix='oncare-test-'));ENTRY='/office-test';env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=str(data),APP_ADMIN_PATH=ENTRY);sock=socket.socket();sock.bind(('127.0.0.1',0));port=sock.getsockname()[1];sock.close();base=f'http://127.0.0.1:{port}';log=tempfile.TemporaryFile();server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(ROOT/'public'),str(ROOT/'src/dev-router.php')],env=env,stdout=log,stderr=log);jar=http.cookiejar.CookieJar();client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar));n=0

def req(path,body=None,headers=None,form=False):
 h=headers or {};b=None
 if body is not None:b=urllib.parse.urlencode(body).encode() if form else json.dumps(body).encode();h={'Content-Type':'application/x-www-form-urlencoded' if form else 'application/json',**h}
 try:r=client.open(urllib.request.Request(base+path,data=b,headers=h));return r.status,r.read().decode('utf-8-sig'),r.headers
 except urllib.error.HTTPError as e:return e.code,e.read().decode('utf-8-sig'),e.headers

def check(v,s):
 global n
 if not v:raise AssertionError(s)
 n+=1;print('PASS '+s,flush=True)

def api(a,b=None,csrf=None):
 s,t,h=req(('/api' if a.split('&')[0] in ['form_token','submit'] else ENTRY+'/api')+'?action='+a,b,{'X-CSRF-Token':csrf} if csrf else {'Origin':base});return s,json.loads(t)
try:
 for _ in range(50):
  try:s,html,h=req('/');break
  except urllib.error.URLError:time.sleep(.1)
 check(s==200 and html.count('<form ')==1,'landing renders one form');check('checked="checked"' not in html,'consent not preselected');check('report.apilform.com' not in html and 'cloak-' not in html,'third party tracking removed');check(h.get('Content-Security-Policy') is not None,'security headers');check(req('/assets/reference/anatomy.jpg')[0]==200 if False else (ROOT/'public/assets/reference/anatomy.jpg').is_file(),'local source image exists')
 check(all(req(old)[0]==404 for old in ['/admin.php','/login.php','/preview.php','/api.php']),'old PHP entries unavailable');check(req('/api?action=dashboard')[0]==404,'public API excludes admin actions');check(api('dashboard')[0]==401,'admin API rejects unauthenticated');s,login,_=req(ENTRY);token=re.search('name="csrf" value="([^"]+)"',login)[1];creds=json.loads((data/'bootstrap-admin.json').read_text());s,admin,_=req(ENTRY,dict(creds,csrf=token),form=True);check('csrf-token' in admin,'admin login');csrf=re.search('name="csrf-token" content="([^"]+)"',admin)[1]
 check(api('save_draft',{'brand':'Test'},'bad')[0]==403,'admin CSRF enforced');s,preview,_=req(ENTRY+'/preview');check('data-preview="1"' in preview and preview.count('<form ')==1,'authenticated draft preview');check(api('publish',{},csrf)[0]==422,'publish blocks missing operator identity')
 token=api('form_token')[1]['token'];p=dict(Name='테스트확인',Age=37,Phone2='01000009999',consent=True,sensitive_consent=False,symptoms=[],request_id=str(uuid.uuid4()),token=token,utm_source='test')
 check(api('submit',dict(p,consent=False))[0]==422,'required consent');check(api('submit',dict(p,Age=17))[0]==422,'18+ validation');check(api('submit',dict(p,Phone2='abc'))[0]==422,'Korean phone validation');check(api('submit',dict(p,symptoms=['erection']))[0]==422,'sensitive consent separate');check(api('submit',p)[0]==200,'lead submission');check(api('submit',p)[0]==200,'idempotent retry');s,d=api('leads',csrf=csrf);check(d['count']==1 and '****' in d['items'][0]['phone'],'one masked lead');lid=d['items'][0]['id'];s,d=api('detail&id='+str(lid),csrf=csrf);check(d['item']['phone']==p['Phone2'],'authorized detail decryption');check(api('update_lead',{'id':lid,'status':'contacted','notes':'test note'},csrf)[0]==200,'follow-up save');check(api('leads&status=contacted',csrf=csrf)[1]['count']==1,'status filter');check(api('leads&q=9999',csrf=csrf)[1]['count']==1,'exact phone suffix search');s,csv,_=req(ENTRY+'/api?action=export');check(s==200 and '****' in csv and p['Phone2'] not in csv,'masked CSV export');check(api('update_lead',{'id':lid,'deleted':True},csrf)[0]==200 and api('leads',csrf=csrf)[1]['count']==0,'archive');check(api('leads&status=trash',csrf=csrf)[1]['count']==1,'archive list');check(api('update_lead',{'id':lid,'deleted':False},csrf)[0]==200,'restore');check(api('save_draft',{'operator':'TEST ONLY','contact':'test@example.com','retention':1,'headline':'테스트'},csrf)[0]==200,'draft save');check(api('publish',{},csrf)[0]==200,'publish ready configuration');check(api('policy',{'enabled':True,'korean_only':True,'mobile_only':True},csrf)[0]==200,'save country language mobile policy');check(not api('policy_test',{'country':'JP','language':'ko','device':'mobile'},csrf)[1]['decision']['allow'],'policy simulator rejects JP');check(api('policy_test',{'country':'KR','language':'ko','device':'mobile'},csrf)[1]['decision']['allow'],'policy simulator allows KR');check(api('logout',{},csrf)[0]==200 and api('dashboard')[0]==401,'logout invalidates session');raw=b''.join(f.read_bytes() for f in data.glob('app.sqlite*'));check(p['Phone2'].encode() not in raw and p['Name'].encode() not in raw,'database not plaintext personal data');
 unit=subprocess.run(['php',str(ROOT/'tests/policy.php')],env=env,text=True,capture_output=True);print(unit.stdout,end='');check(unit.returncode==0,'policy unit suite');maint=subprocess.run(['php',str(ROOT/'bin/maintain.php')],env=env,text=True,capture_output=True);check(maint.returncode==0 and maint.stdout=='purged_leads=0\n','retention command');print('PASS HTTP checks='+str(n))
finally:
 server.terminate();server.wait(timeout=5);log.seek(0);errors=log.read().decode();
 if 'Fatal error' in errors or 'ONCARE:' in errors:print('SERVER STDERR:',errors)
 log.close();shutil.rmtree(data)
