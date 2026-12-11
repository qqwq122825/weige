#!/usr/bin/env python3
from pathlib import Path
import os,json,tempfile,subprocess,socket,time,urllib.request,urllib.error,uuid,shutil
root=Path(__file__).resolve().parents[1];data=Path(tempfile.mkdtemp(prefix='receiving-http-'));env=dict(os.environ,APP_ENV='production',APP_DATA_DIR=str(data));n=0

def php(code):
 r=subprocess.run(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,capture_output=True,text=True);assert r.returncode==0,r.stderr
# Production-mode validation with a local-only fixture policy: never configure the live service.
php('$c=pageConfig();$c["enabled"]=true;$c["operator"]="";$c["contact"]="";putSetting("published",$c);$p=policyConfig();$p["enabled"]=false;putSetting("policy",$p);')
sock=socket.socket();sock.bind(('127.0.0.1',0));port=sock.getsockname()[1];sock.close();base=f'http://127.0.0.1:{port}';log=tempfile.TemporaryFile();server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(root/'public'),str(root/'src/dev-router.php')],env=env,stdout=log,stderr=log)
def req(path,payload=None,origin=None):
 body=None if payload is None else json.dumps(payload).encode();headers={} if body is None else {'Content-Type':'application/json','Origin':origin or base}
 try:
  r=urllib.request.urlopen(urllib.request.Request(base+path,data=body,headers=headers));return r.status,r.read().decode('utf-8-sig')
 except urllib.error.HTTPError as e:return e.code,e.read().decode('utf-8-sig')
def check(value,text):
 global n
 assert value,text;n+=1;print('PASS '+text,flush=True)
try:
 for _ in range(80):
  try:req('/api?action=form_token');break
  except urllib.error.URLError:time.sleep(.05)
 check(req('/')[0]==200,'production-mode page available with empty optional operator/contact')
 token=json.loads(req('/api?action=form_token')[1])['token'];v={'Name':'ISOLATED_TEST','Age':38,'Phone2':'01000006666','consent':True,'sensitive_consent':False,'symptoms':[],'request_id':str(uuid.uuid4()),'token':token}
 check(req('/api?action=submit',dict(v,token='bad'))[0]==403,'token validation retained')
 check(req('/api?action=submit',dict(v,Age=17))[0]==422,'18+ age validation retained')
 check(req('/api?action=submit',dict(v,Phone2='bad'))[0]==422,'Korean phone validation retained')
 check(req('/api?action=submit',dict(v,consent=False))[0]==422,'required consent retained')
 check(req('/api?action=submit',dict(v,symptoms=['erection']))[0]==422,'separate sensitive consent retained')
 check(req('/api?action=submit',v,origin='https://unrelated.invalid')[0]==403,'same-origin submission protection retained')
 status,text=req('/api?action=submit',v);check(status==200 and json.loads(text)['ok'],'enabled receive accepts valid form without operator/contact')
 check(req('/api?action=submit',v)[0]==200,'idempotent retry retained')
 php('if((int)db()->query("SELECT COUNT(*) FROM leads")->fetchColumn()!==1)exit(3);if((int)db()->query("SELECT SUM(filled) FROM visit_stats")->fetchColumn()!==1)exit(4);');check(True,'one encrypted lead and one filled count, not duplicated')
 php('$c=pageConfig();$c["enabled"]=false;putSetting("published",$c);');status,text=req('/api?action=submit',dict(v,request_id=str(uuid.uuid4())));check(status==503 and '일시 중지' in json.loads(text)['message'],'explicit receive pause remains available')
 print('PASS receiving HTTP checks='+str(n))
finally:
 server.terminate();server.wait(timeout=5);log.seek(0);errors=log.read().decode();log.close();shutil.rmtree(data)
 if 'Fatal error' in errors or 'ONCARE:' in errors:print('SERVER ERRORS:\n'+errors)
