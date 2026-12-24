#!/usr/bin/env python3
"""Phone-first merge tests, entirely in disposable data directories."""
from pathlib import Path
import argparse,os,json,subprocess,tempfile,sqlite3
parser=argparse.ArgumentParser();parser.add_argument('--root',type=Path,default=Path(__file__).resolve().parents[1]);parser.add_argument('--observe',action='store_true');args=parser.parse_args();root=args.root.resolve()
def execute(code,env):
 p=subprocess.run(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,text=True,capture_output=True)
 assert p.returncode==0 and not p.stderr,(p.returncode,p.stdout,p.stderr)
 return json.loads(p.stdout)
with tempfile.TemporaryDirectory(prefix='phone-primary-') as tmp:
 env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=tmp)
 code=r'''
$_SERVER['REMOTE_ADDR']='192.0.2.1';$_SERVER['HTTP_USER_AGENT']='Mobile Chrome';$_SERVER['HTTP_ACCEPT_LANGUAGE']='ko';
$v=['Name'=>'고객 A','Age'=>37,'Phone2'=>'01000001111','consent'=>true,'symptoms'=>[],'sensitive_consent'=>false,'token'=>formToken(),'utm_source'=>'phone-test'];
function sendFixture($v,$id){$v['request_id']='phone-request-'.str_pad((string)$id,8,'0',STR_PAD_LEFT);return createLead($v);}
$a=sendFixture($v,1);$first=db()->query('SELECT * FROM leads ORDER BY id LIMIT 1')->fetch();$id=(int)$first['id'];
$p=unseal($first['payload']);$p['notes']='KEEP FOLLOWUP';db()->prepare("UPDATE leads SET status='contacted',payload=? WHERE id=?")->execute([seal($p),$id]);
$w=$v;$w['Name']=' 고객 A ';$w['Phone2']='010 0000 1111';$b=sendFixture($w,2);
$_SERVER['REMOTE_ADDR']='192.0.2.2';$cross=sendFixture($v,3);$w=$v;$w['Name']='고객 B';$changed=sendFixture($w,4);$retry=sendFixture($w,4);
$_SERVER['REMOTE_ADDR']='192.0.2.1';$w=$v;$w['Phone2']='01000002222';$other=sendFixture($w,5);
$_SERVER['REMOTE_ADDR']='192.0.2.3';sendFixture($v,6);
$sql=function_exists('leadGroupedSql')?leadGroupedSql():'SELECT * FROM leads';$rows=db()->query($sql.' ORDER BY id')->fetchAll();
$r=$rows[0];$observed=['users'=>count($rows),'first_phone_submits'=>(int)($r['grouped_submit_count']??$r['submit_count']??1),'known_ips'=>(int)($r['submit_ip_count']??0),'known_names'=>(int)($r['submit_name_count']??1),'first_phone_preserved'=>unseal($r['payload'])['phone']==='01000001111','followup_preserved'=>$r['status']==='contacted'&&unseal($r['payload'])['notes']==='KEEP FOLLOWUP'];
db()->prepare('UPDATE leads SET deleted_at=? WHERE id=?')->execute([now(),$id]);$_SERVER['REMOTE_ADDR']='192.0.2.1';sendFixture($v,7);
$r=db()->query('SELECT * FROM leads WHERE id='.$id)->fetch();$observed['archived_repeat_restored']=$r['deleted_at']===null;$observed['count_after_archive_repeat']=(int)($r['submit_count']??1);$observed['successful_submissions']=(int)db()->query('SELECT SUM(filled) FROM visit_stats')->fetchColumn();
echo json_encode($observed);
'''
 result=execute(code,env);print(json.dumps(result,ensure_ascii=False,sort_keys=True))
 if not args.observe:
  assert result=={'users':2,'first_phone_submits':5,'known_ips':3,'known_names':2,'first_phone_preserved':True,'followup_preserved':True,'archived_repeat_restored':True,'count_after_archive_repeat':6,'successful_submissions':7},result
  processes=[]
  for i in range(4):
   code="$_SERVER['REMOTE_ADDR']='198.51.100."+str(200+i%2)+"';$v=['Name'=>'CONCURRENT','Age'=>37,'Phone2'=>'01000003333','consent'=>true,'symptoms'=>[],'token'=>formToken(),'request_id'=>'parallel-request-0000000"+str(i)+"'];echo json_encode(createLead($v));"
   processes.append(subprocess.Popen(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,text=True,stdout=subprocess.PIPE,stderr=subprocess.PIPE))
  for p in processes:
   out,err=p.communicate(timeout=20);assert p.returncode==0 and not err,(out,err);assert json.loads(out)['ok']
  rows=execute("$s=db()->prepare('SELECT * FROM ('.leadGroupedSql().') WHERE phone_hash=?');$s->execute([fingerprint('01000003333')]);echo json_encode($s->fetchAll());",env)
  assert len(rows)==1 and int(rows[0]['grouped_submit_count'])==4 and int(rows[0]['submit_ip_count'])==2,rows
  ip6=execute(r'''$v=['Name'=>'IPV6','Age'=>37,'Phone2'=>'01000004444','consent'=>true,'symptoms'=>[],'token'=>formToken()];foreach(['2001:db8::2','2001:0db8:0:0:0:0:0:2'] as $j=>$ip){$_SERVER['REMOTE_ADDR']=$ip;$v['request_id']='ipv6-request-0000000'.$j;createLead($v);}$s=db()->prepare('SELECT * FROM ('.leadGroupedSql().') WHERE phone_hash=?');$s->execute([fingerprint('01000004444')]);echo json_encode($s->fetchAll());''',env)
  assert len(ip6)==1 and int(ip6[0]['submit_ip_count'])==1 and int(ip6[0]['grouped_submit_count'])==2,ip6
  cascade=execute("$id="+str(rows[0]['id'])+";db()->prepare('DELETE FROM leads WHERE id=?')->execute([$id]);$s=db()->prepare('SELECT COUNT(*) FROM lead_requests WHERE lead_id=?');$s->execute([$id]);echo json_encode((int)$s->fetchColumn());",env);assert cascade==0
  raw=b''.join(p.read_bytes() for p in Path(tmp).glob('app.sqlite*'));assert all(v not in raw for v in [b'192.0.2.1',b'198.51.100.200',b'01000001111','고객 A'.encode()])
  print('PASS phone-primary: same IP two phones -> two users; cross-IP/name changes same phone -> one user; retry idempotent; labels have true IP/name counts; followup retained; concurrency and IPv6 safe; encrypted data; alias deletion cascades')
if not args.observe:
 with tempfile.TemporaryDirectory(prefix='phone-legacy-') as tmp:
  env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=tmp)
  # Simulate the pre-migration schema and prove it remains additive/idempotent.
  con=sqlite3.connect(Path(tmp)/'app.sqlite');con.executescript("CREATE TABLE leads (id INTEGER PRIMARY KEY AUTOINCREMENT,request_id TEXT UNIQUE NOT NULL,payload TEXT NOT NULL,phone_hash TEXT NOT NULL,name_hash TEXT NOT NULL,last4_hash TEXT NOT NULL,status TEXT NOT NULL DEFAULT 'new',source TEXT NOT NULL,campaign TEXT NOT NULL,country TEXT NOT NULL,language TEXT NOT NULL,device TEXT NOT NULL,browser TEXT NOT NULL,is_demo INTEGER NOT NULL DEFAULT 0,created_at TEXT NOT NULL,updated_at TEXT NOT NULL,deleted_at TEXT);");con.commit();con.close()
  fixture=r'''foreach([['OLD A','note A'],['OLD B','note B']] as $j=>$x){$p=['name'=>$x[0],'phone'=>'01000005555','age'=>37,'notes'=>$x[1],'symptoms'=>[],'consent'=>true,'retention_days'=>30];db()->prepare('INSERT INTO leads(request_id,payload,phone_hash,name_hash,last4_hash,status,source,campaign,country,language,device,browser,is_demo,created_at,updated_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute(['old-phone-request-00000'.$j,seal($p),fingerprint($p['phone']),fingerprint($p['name']),fingerprint('5555'),'contacted','direct','','KR','ko','mobile','Chrome',1,now(),now()]);}echo json_encode(true);'''
  assert execute(fixture,env)
  query="echo json_encode(['raw'=>db()->query('SELECT id,payload,status FROM leads ORDER BY id')->fetchAll(),'groups'=>db()->query(leadGroupedSql())->fetchAll()]);"
  a=execute(query,env);b=execute(query,env);assert a==b and len(a['raw'])==2 and len(a['groups'])==1
  row=a['groups'][0];assert int(row['grouped_submit_count'])==2 and int(row['submit_ip_count'])==0 and int(row['submit_name_count'])==2
  c=execute(r'''$_SERVER['REMOTE_ADDR']='203.0.113.1';createLead(['Name'=>'OLD A','Age'=>37,'Phone2'=>'01000005555','consent'=>true,'symptoms'=>[],'token'=>formToken(),'request_id'=>'legacy-adopt-request-001']);echo json_encode(['raw'=>db()->query('SELECT id,payload,status FROM leads ORDER BY id')->fetchAll(),'groups'=>db()->query(leadGroupedSql())->fetchAll()]);''',env)
  assert c['raw']==a['raw'] and len(c['groups'])==1 and int(c['groups'][0]['grouped_submit_count'])==3 and int(c['groups'][0]['submit_ip_count'])==1
  print('PASS legacy merge: old schema migrated; same-phone rows grouped without deleting originals/notes/consents; missing historical IP not invented; repeat migration idempotent')
