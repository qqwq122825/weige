#!/usr/bin/env python3
from pathlib import Path
import os,sys,json,tempfile,subprocess,socket,time,urllib.request,urllib.error,urllib.parse,http.cookiejar,re,shutil
root=Path(sys.argv[1]).resolve() if len(sys.argv)>1 and not sys.argv[1].startswith('--') else Path(__file__).resolve().parents[1];observe='--observe' in sys.argv;data=Path(tempfile.mkdtemp(prefix='login-recovery-'));env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=str(data),APP_ADMIN_PATH='/office-test');sock=socket.socket();sock.bind(('127.0.0.1',0));port=sock.getsockname()[1];sock.close();base=f'http://127.0.0.1:{port}';log=tempfile.TemporaryFile();server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(root/'public'),str(root/'src/dev-router.php')],env=env,stdout=log,stderr=log);jar=http.cookiejar.CookieJar();redirects=[];n=0
class Redirects(urllib.request.HTTPRedirectHandler):
 def redirect_request(self,req,fp,code,msg,headers,newurl):redirects.append(code);return super().redirect_request(req,fp,code,msg,headers,newurl)
client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar),Redirects())
def req(path,values=None,headers=None,is_json=False):
 body=None;h=headers or {}
 if values is not None:body=(json.dumps(values) if is_json else urllib.parse.urlencode(values)).encode();h={'Content-Type':'application/json' if is_json else 'application/x-www-form-urlencoded',**h}
 try:r=client.open(urllib.request.Request(base+path,data=body,headers=h));return r.status,r.read().decode('utf-8-sig'),r.headers
 except urllib.error.HTTPError as e:return e.code,e.read().decode('utf-8-sig'),e.headers

def check(value,label):
 global n
 assert value,label;n+=1;print('PASS '+label,flush=True)
try:
 for _ in range(80):
  try:status,html,_=req('/office-test');break
  except urllib.error.URLError:time.sleep(.05)
 old=re.search('name="csrf" value="([^"]+)"',html)[1];creds=json.loads((data/'bootstrap-admin.json').read_text())
 # Simulate session revocation after a password reset while a browser keeps the old login HTML.
 for p in (data/'sessions').glob('sess_*'):p.unlink()
 redirects.clear();status,html,h=req('/office-test',dict(creds,csrf=old));result={'status':status,'redirects':list(redirects),'html_login_form':'class="login-card"' in html,'raw_json_error':html.startswith('{"ok":false'),'authenticated':req('/office-test/api?action=dashboard')[0]==200}
 if observe:print(json.dumps(result,ensure_ascii=False,sort_keys=True));sys.exit(0)
 check(status==200 and 303 in redirects,'stale login POST redirects to a fresh GET page')
 check(result['html_login_form'] and not result['raw_json_error'],'browser receives login HTML, not raw security-error JSON')
 check('登录页面已失效' in html,'clear one-time expired-page message displayed')
 fresh=re.search('name="csrf" value="([^"]+)"',html)[1];check(fresh!=old,'fresh login page contains a new CSRF token')
 check(not result['authenticated'],'stale token never authenticates the request')
 status,clean,h=req('/office-test');check(status==200 and '登录页面已失效' not in clean,'refresh is safe GET and clears the one-time message')
 fresh=re.search('name="csrf" value="([^"]+)"',clean)[1]
 status,admin,h=req('/office-test',dict(creds,csrf=fresh));check(status==200 and 'csrf-token' in admin,'fresh form with correct credentials logs in successfully')
 check(req('/office-test/api?action=dashboard')[0]==200,'successful fresh login accesses authenticated dashboard')
 status,body,h=req('/office-test/api?action=policy',{'enabled':False},{'X-CSRF-Token':'invalid'},is_json=True);check(status==403 and json.loads(body)['ok'] is False,'admin API still rejects an invalid CSRF token with JSON403')
 print('PASS login recovery HTTP checks='+str(n))
finally:
 server.terminate();server.wait(timeout=5);log.seek(0);errors=log.read().decode();log.close();shutil.rmtree(data)
 if 'Fatal error' in errors or 'ONCARE:' in errors:print('SERVER ERRORS:\n'+errors)
