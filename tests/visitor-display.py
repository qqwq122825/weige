#!/usr/bin/env python3
from pathlib import Path
import json,os,sys,tempfile,subprocess,sqlite3,shutil
root=Path(sys.argv[1]).resolve() if len(sys.argv)>1 else Path(__file__).resolve().parents[1];observe='--observe' in sys.argv
data=Path(tempfile.mkdtemp(prefix='visit-display-'));env=dict(os.environ,APP_ENV='production',APP_DATA_DIR=str(data))
# Start with the actual old schema, not an already-migrated database.
c=sqlite3.connect(data/'app.sqlite');c.executescript("CREATE TABLE visit_stats (visitor_hash TEXT NOT NULL, day TEXT NOT NULL, ip_masked TEXT NOT NULL, country TEXT NOT NULL, language TEXT NOT NULL, device TEXT NOT NULL, browser TEXT NOT NULL, source TEXT NOT NULL, views INTEGER NOT NULL DEFAULT 0, filled INTEGER NOT NULL DEFAULT 0, first_seen TEXT NOT NULL, last_seen TEXT NOT NULL, is_demo INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(visitor_hash,day)); INSERT INTO visit_stats VALUES ('legacy',date('now'),'198.51.*.*','JP','ja','desktop','Chrome','direct',2,0,date('now')||' 01:00:00',date('now')||' 01:01:00',0);");c.commit();c.close()
def php(code):
 r=subprocess.run(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,capture_output=True,text=True);assert r.returncode==0,r.stderr;return json.loads(r.stdout)
try:
 server={'REMOTE_ADDR':'173.245.48.1','HTTP_CF_CONNECTING_IP':'203.0.113.25','HTTP_CF_IPCOUNTRY':'KR','HTTP_CF_REGION':'Seoul','HTTP_CF_IPCITY':'%EC%84%9C%EC%9A%B8','HTTP_USER_AGENT':'Mozilla/5.0 (Linux; Android 14) Mobile Chrome/130','HTTP_ACCEPT_LANGUAGE':'ko'}
 encoded=json.dumps(server)
 result=php('$s=json_decode('+json.dumps(encoded)+',true);$i=clientInfo($s);recordVisit(false,$i,"facebook");echo json_encode(["info"=>$i,"visits"=>visitRows()]);')
 rows=result['visits']['items'];new=next(r for r in rows if r['sources']=='facebook');old=next(r for r in rows if r['sources']=='direct')
 obs={'ip':new['ip'],'regions':new.get('regions',''),'cities':new.get('cities',''),'oses':new.get('oses',''),'legacy_ip':old['ip'],'legacy_views':old['views'],'views':result['visits']['summary']['counts']['total_views']}
 print(json.dumps(obs,ensure_ascii=False,sort_keys=True))
 if not observe:
  assert new['ip']=='203.0.113.25' and new['ip_complete'] is True
  assert new['regions']=='Seoul' and new['cities']=='서울' and new['oses']=='Android'
  assert old['ip']=='198.51.*.*' and old['ip_complete'] is False and old['views']==2
  assert 'ip_encrypted' not in new and 'visitor_hash' not in new
  # Forged geolocation from a direct peer is ignored; malformed labels sanitized.
  fake=dict(server,REMOTE_ADDR='127.0.0.1');fakejson=json.dumps(fake)
  info=php('echo json_encode(clientInfo(json_decode('+json.dumps(fakejson)+',true)));')
  assert info['country']=='UNKNOWN' and info['region']=='' and info['city']==''
  bad=dict(server,HTTP_CF_IPCITY='<script>',HTTP_CF_REGION='bad\nregion')
  info=php('echo json_encode(clientInfo(json_decode('+json.dumps(json.dumps(bad))+',true)));')
  assert info['city']=='' and info['region']==''
  for ua,expected in [('Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Mobile Safari','iOS'),('Mozilla/5.0 (iPad; CPU OS 18_0 like Mac OS X) Safari','iPadOS'),('Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome','Windows'),('Mozilla/5.0 (Macintosh; Intel Mac OS X 14_0) Safari','macOS')]:
   s=dict(server,HTTP_USER_AGENT=ua);i=php('echo json_encode(clientInfo(json_decode('+json.dumps(json.dumps(s))+',true)));');assert i['os']==expected,(ua,i)
  # Existing counts/status are preserved and a second db boot is idempotent.
  assert php('echo json_encode(visitSummary()["counts"]);')['total_views']==3
  raw=b''.join(p.read_bytes() for p in data.glob('app.sqlite*'));assert b'203.0.113.25' not in raw
  print('PASS display API: old-schema migration, encrypted full IP, honest legacy mask, region/city, OS, trusted proxy boundary, label validation, unchanged counts')
finally:shutil.rmtree(data)
