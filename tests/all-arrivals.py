#!/usr/bin/env python3
"""Origin-arrival regression. Trusted proxy headers exist ONLY in this temporary local router."""
from pathlib import Path
import sys,os,tempfile,socket,subprocess,json,urllib.request,urllib.error,time,shutil
root=Path(sys.argv[1]).resolve() if len(sys.argv)>1 else Path(__file__).resolve().parents[1]
observe='--observe' in sys.argv
data=Path(tempfile.mkdtemp(prefix='all-arrivals-'));env=dict(os.environ,APP_ENV='production',APP_DATA_DIR=str(data),APP_ADMIN_PATH='/office-test')
def php(code):
 r=subprocess.run(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,capture_output=True,text=True);assert r.returncode==0,r.stderr;return r.stdout
php('$p=policyConfig();$p["enabled"]=true;$p["mobile_only"]=true;putSetting("policy",$p);')
router=data/'router.php'
router.write_text('<?php\n$_SERVER["REMOTE_ADDR"]="173.245.48.1";\nrequire '+json.dumps(str(root/'public/index.php'),ensure_ascii=False)+';\n')
sock=socket.socket();sock.bind(('127.0.0.1',0));port=sock.getsockname()[1];sock.close();base=f'http://127.0.0.1:{port}'
class NoRedirect(urllib.request.HTTPRedirectHandler):
 def redirect_request(self,*args,**kw):return None
client=urllib.request.build_opener(NoRedirect())
log=tempfile.TemporaryFile();server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(root/'public'),str(router)],env=env,stdout=log,stderr=log)
def req(path='/',ip='192.0.2.1',country='CN',method='GET',extra=None,ua='Mobile Chrome'):
 h={'CF-Connecting-IP':ip,'CF-IPCountry':country,'Accept-Language':'ko','User-Agent':ua,**(extra or {})}
 try:
  with client.open(urllib.request.Request(base+path,headers=h,method=method),timeout=5) as r:return r.status,r.read(),dict(r.headers)
 except urllib.error.HTTPError as e:return e.code,e.read(),dict(e.headers)
def summary():return json.loads(php('echo json_encode(visitRows());'))
try:
 for _ in range(100):
  try:req('/not-found');break
  except urllib.error.URLError:time.sleep(.03)
 results=[]
 for path,ip,country,method,extra,ua in [
  ('/?utm_source=campaign-cn','192.0.2.1','CN','GET',{},'Mobile Chrome'),
  ('/?utm_source=campaign-us','192.0.2.2','US','GET',{},'Mobile Chrome'),
  ('/?utm_source=campaign-unknown','192.0.2.3','XX','GET',{},'Mobile Chrome'),
  ('/?utm_source=campaign-kr','192.0.2.4','KR','GET',{},'Mobile Chrome'),
  ('/?utm_source=campaign-desktop','192.0.2.5','KR','GET',{},'Chrome'),
  ('/?utm_source=campaign-head','192.0.2.6','CN','HEAD',{},'AdScanner'),
  ('/?utm_source=campaign-prefetch','192.0.2.7','KR','GET',{'Sec-Purpose':'prefetch'},'Mobile Chrome'),
  ('/?utm_source=campaign-cn','192.0.2.1','CN','GET',{},'Mobile Chrome')]:
  status,body,headers=req(path,ip,country,method,extra,ua);results.append(status)
  if status==302:assert headers.get('Location')=='https://www.google.com/'
 d=summary();before=d['summary']['counts'];visit_filtered_count=json.loads(php('echo json_encode(visitRows(7,"filtered"));'))['count']
 # Non-landing paths cannot pollute advertising arrivals.
 for path in ['/office-test','/office-test/preview','/office-test/api?action=visits','/api?action=form_token','/assets/landing.css','/nonexistent']:
  req(path,ip='192.0.2.99',country='KR')
 assert summary()['summary']['counts']==before,'admin/API/assets/404 inflated arrivals'
 assert results==[302,302,302,200,302,302,200,302],results
 output={'statuses':results,'views':before['total_views'],'unique_ips':before['unique_ips'],'filled_ips':before['filled_ips'],'non_landing_excluded':True}
 print(json.dumps(output,sort_keys=True))
 if not observe:
  assert before['total_views']==8 and before['unique_ips']==7 and before['filled_ips']==0
  rows={r['sources']:r for r in d['items']}
  assert rows['campaign-cn']['views']==2
  assert all(rows[k]['state']=='filtered' for k in ['campaign-cn','campaign-us','campaign-unknown','campaign-desktop','campaign-head'])
  assert all(rows[k]['state']=='unfilled' for k in ['campaign-kr','campaign-prefetch'])
  assert visit_filtered_count==5
  assert rows['campaign-head']['views']==1 and rows['campaign-prefetch']['views']==1
  assert all(r['ip'].startswith('192.0.2.') and r['ip_complete'] for r in d['items'])
  print('PASS all arrivals: denied/unknown/desktop/HEAD/prefetch recorded; repeats increment views, not unique IPs; source retained; current-policy filtered states shown; routing unchanged')
finally:
 server.terminate();server.wait(timeout=5);log.seek(0);errors=log.read().decode();log.close();shutil.rmtree(data)
 assert not any(s in errors for s in ['Fatal error','VISIT_STATS:','ONCARE:']),errors
