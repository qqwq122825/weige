#!/usr/bin/env python3
from pathlib import Path
import os,sys,json,tempfile,subprocess,socket,time,urllib.request,urllib.error,urllib.parse,http.cookiejar,re,uuid,shutil
root=(Path(sys.argv[1]).resolve() if len(sys.argv)>1 and not sys.argv[1].startswith('--') else Path(__file__).resolve().parents[1]);verify='--observe' not in sys.argv;data=Path(tempfile.mkdtemp(prefix='visit-http-'));env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=str(data),APP_ADMIN_PATH='/office-test');sock=socket.socket();sock.bind(('127.0.0.1',0));port=sock.getsockname()[1];sock.close();base=f'http://127.0.0.1:{port}';log=tempfile.TemporaryFile();server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(root/'public'),str(root/'src/dev-router.php')],env=env,stdout=log,stderr=log);jar=http.cookiejar.CookieJar();client=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar));n=0

def req(path,body=None,headers=None,form=False,method=None):
 h=headers or {};b=None
 if body is not None:b=urllib.parse.urlencode(body).encode() if form else json.dumps(body).encode();h={'Content-Type':'application/x-www-form-urlencoded' if form else 'application/json',**h}
 try:
  r=client.open(urllib.request.Request(base+path,data=b,headers=h,method=method));return r.status,r.read().decode('utf-8-sig')
 except urllib.error.HTTPError as e:return e.code,e.read().decode('utf-8-sig')
def api(action):
 status,text=req('/office-test/api?action='+action);return status,json.loads(text)
def check(value,label):
 global n
 assert value,label;n+=1;print('PASS '+label,flush=True)
def php(code):
 r=subprocess.run(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,capture_output=True,text=True);assert r.returncode==0,r.stderr;return r.stdout
try:
 for _ in range(80):
  try:req('/api?action=form_token');break
  except urllib.error.URLError:time.sleep(.05)
 if verify:check(api('visits')[0]==401,'visitor data requires admin authentication')
 _,login=req('/office-test');csrf=re.search('name="csrf" value="([^"]+)"',login)[1];creds=json.loads((data/'bootstrap-admin.json').read_text());req('/office-test',dict(creds,csrf=csrf),form=True)
 req('/');req('/');status,d=api('visits');dash=api('dashboard')[1]
 if not verify:
  print(json.dumps({'visits_api_status':status,'dashboard_has_traffic':'traffic' in dash,'has_filled_label':'已填写' in (root/'public/assets/admin.js').read_text()},ensure_ascii=False,sort_keys=True));sys.exit(0)
 check(status==200,'authenticated visitor API available');summary=d['summary'];check(summary['counts']['total_views']==2 and summary['counts']['unique_ips']==1,'two page loads count 2 views and 1 independent IP');check(summary['counts']['filled_ips']==0,'new visitor starts unfilled')
 req('/office-test/preview');req('/office-test/preview');req('/office-test');req('/assets/landing.css');req('/api?action=form_token');req('/',method='HEAD');req('/',headers={'Sec-Purpose':'prefetch'});api('dashboard')
 check(api('visits')[1]['summary']['counts']['total_views']==4,'HEAD and prefetch included; admin, preview, assets and token excluded')
 req('/',headers={'CF-Connecting-IP':'203.0.113.99','CF-IPCountry':'KR'})
 d=api('visits')[1];check(d['summary']['counts']['unique_ips']==1 and d['items'][0]['ip']=='127.0.0.1','untrusted CF IP spoof does not change visitor identity')
 token=json.loads(req('/api?action=form_token')[1])['token'];payload={'Name':'VISIT_TEST','Age':37,'Phone2':'01000008888','consent':True,'sensitive_consent':False,'symptoms':[],'request_id':str(uuid.uuid4()),'token':token,'utm_source':'test'}
 code,_=req('/api?action=submit',dict(payload,consent=False),{'Origin':base});check(code==422 and api('visits')[1]['summary']['counts']['filled_ips']==0,'invalid form does not mark filled')
 check(req('/api?action=submit',payload,{'Origin':base})[0]==200,'valid form succeeds');check(req('/api?action=submit',payload,{'Origin':base})[0]==200,'idempotent form retry succeeds')
 d=api('visits')[1];check(d['items'][0]['state']=='filled' and d['items'][0]['filled']==1 and d['summary']['counts']['filled_ips']==1,'successful form marks IP 已填写 exactly once');check(d['summary']['counts']['total_views']==5,'form posts do not inflate page views')
 for ip in ['198.51.100.20','198.51.100.20','2001:db8::2','2001:0db8:0:0:0:0:0:2']:
  php('recordVisit(false,json_decode('+json.dumps(json.dumps({'ip':ip,'country':'KR','language':'ko','device':'mobile','browser':'Chrome'}))+',true),"fixture");')
 d=api('visits')[1];check(d['summary']['counts']['total_views']==9 and d['count']==3,'separate IPs counted; equivalent IPv6 spellings deduplicated');check(api('visits&state=filled')[1]['count']==1 and api('visits&state=unfilled')[1]['count']==2,'filled and unfilled state filters match actual submits');check(d['summary']['fill_rate']==33.3,'filled-IP conversion rate uses IP deduplication')
 for ip,days in [('192.0.2.99',20),('192.0.2.100',40)]:
  info=json.dumps({'ip':ip,'country':'KR','language':'ko','device':'mobile','browser':'Chrome'})
  php('recordVisit(false,json_decode('+json.dumps(info)+',true),"aged");$h=fingerprint("visit-ip:".inet_ntop(inet_pton('+json.dumps(ip)+')));$d=date("Y-m-d",strtotime("-'+str(days)+' days"));db()->prepare("UPDATE visit_stats SET day=?,first_seen=?,last_seen=? WHERE visitor_hash=?")->execute([$d,$d." 01:00:00",$d." 01:00:00",$h]);')
 check(api('visits&days=7')[1]['count']==3 and api('visits&days=30')[1]['count']==4,'7/30 day filters do not include out-of-period IPs');check(req('/api?action=visits')[0]==404,'public API cannot expose visitor data')
 raw=b''.join(p.read_bytes() for p in data.glob('app.sqlite*'));check(all(ip not in raw for ip in [b'127.0.0.1',b'198.51.100.20',b'2001:db8::2',b'203.0.113.99']),'database has keyed IP hashes and encrypted IP, not plaintext addresses')
 r=subprocess.run(['php',str(root/'bin/maintain.php')],env=env,capture_output=True,text=True);check(r.returncode==0 and r.stdout=='purged_leads=0\n','retention command remains compatible');check(php('echo db()->query("SELECT COUNT(*) FROM visit_stats WHERE day<date(\'now\',\'-30 days\')")->fetchColumn();')=='0','expired IP aggregates purged without removing recent records')
 dash=api('dashboard')[1];check(dash['traffic']['counts']['unique_ips']==3,'overview dashboard includes the same visitor summary');check('已下载' not in (root/'public/assets/admin.js').read_text() and '已填写' in (root/'public/assets/admin.js').read_text(),'user-backend status is 已填写, not 已下载')
 print('PASS visitor HTTP checks='+str(n));print(json.dumps({'views':9,'unique_ips':3,'filled_ips':1,'filled_submissions':1,'fill_rate':33.3,'raw_ip_storage':False},ensure_ascii=False,sort_keys=True))
finally:
 server.terminate();server.wait(timeout=5);log.seek(0);errors=log.read().decode();log.close()
 if 'Fatal error' in errors or 'ONCARE:' in errors or 'VISIT_STATS:' in errors:print('SERVER ERRORS:\n'+errors)
 shutil.rmtree(data)
