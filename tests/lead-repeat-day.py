#!/usr/bin/env python3
"""A contacted user submits again a day later: ID/history/status stay, latest time/order update."""
from pathlib import Path
import tempfile,subprocess,os,json
root=Path(__file__).resolve().parents[1]
with tempfile.TemporaryDirectory(prefix='repeat-next-day-') as tmp:
 env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=tmp)
 code=r'''
$_SERVER['REMOTE_ADDR']='192.0.2.10';
$v=['Name'=>'REPEAT DAY TEST','Age'=>37,'Phone2'=>'01000001111','consent'=>true,'symptoms'=>[],'token'=>formToken(),'request_id'=>'repeat-day-request-00001'];createLead($v);
$id=(int)db()->query('SELECT id FROM leads ORDER BY id LIMIT 1')->fetchColumn();$yesterday=date('Y-m-d H:i:s',time()-86400);
$r=db()->query('SELECT * FROM leads WHERE id='.$id)->fetch();$p=unseal($r['payload']);$p['notes']='YESTERDAY FOLLOWUP';
db()->prepare("UPDATE leads SET created_at=?,last_submitted_at=?,status='contacted',payload=? WHERE id=?")->execute([$yesterday,$yesterday,seal($p),$id]);
$v['Phone2']='01000002222';$v['request_id']='repeat-day-request-00002';createLead($v);$second=(int)db()->query('SELECT MAX(id) FROM leads')->fetchColumn();$earlier=date('Y-m-d H:i:s',time()-600);db()->prepare('UPDATE leads SET created_at=?,last_submitted_at=? WHERE id=?')->execute([$earlier,$earlier,$second]);
$v['Phone2']='01000001111';$v['request_id']='repeat-day-request-00003';createLead($v);
$rows=db()->query('SELECT * FROM ('.leadGroupedSql().') ORDER BY grouped_last_submitted_at DESC,id DESC')->fetchAll();$r=$rows[0];$p=unseal($r['payload']);
$result=['users'=>count($rows),'same_id'=>(int)$r['id']===$id,'submit_count'=>(int)$r['grouped_submit_count'],'first_time_unchanged'=>$r['first_submitted_at']===$yesterday,'latest_time_updated'=>$r['grouped_last_submitted_at']>$yesterday&&$r['grouped_last_submitted_at']>$earlier,'status'=>$r['status'],'notes_unchanged'=>$p['notes']==='YESTERDAY FOLLOWUP','returned_to_top'=>$p['phone']==='01000001111'];echo json_encode($result);
'''
 p=subprocess.run(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,text=True,capture_output=True);assert p.returncode==0 and not p.stderr,p.stderr
 result=json.loads(p.stdout);assert result=={'users':2,'same_id':True,'submit_count':2,'first_time_unchanged':True,'latest_time_updated':True,'status':'contacted','notes_unchanged':True,'returned_to_top':True},result
 print(json.dumps(result,sort_keys=True));print('PASS cross-day contacted repeat: same ID/one row, two submissions, first time unchanged, latest updated/top, contacted status and notes preserved')
