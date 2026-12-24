#!/usr/bin/env python3
"""Current-policy display classification, not a backfilled historic redirect log."""
from pathlib import Path
import argparse,json,os,subprocess,tempfile
parser=argparse.ArgumentParser();parser.add_argument('--root',type=Path,default=Path(__file__).resolve().parents[1]);parser.add_argument('--observe',action='store_true');args=parser.parse_args();root=args.root.resolve()
with tempfile.TemporaryDirectory(prefix='visit-filter-test-') as data:
 env=dict(os.environ,APP_ENV='production',APP_DATA_DIR=data)
 code=r"""
require ROOT_PATH;
$fixtures=[
 ['jp','192.0.2.1','JP','ko','mobile'],['kr','192.0.2.2','KR','ko','mobile'],
 ['unknown','192.0.2.3','UNKNOWN','ko','mobile'],['filled_jp','192.0.2.4','JP','ko','mobile'],
 ['desktop','192.0.2.5','KR','ko','desktop'],['english','192.0.2.6','KR','en','mobile'],
 ['mixed','192.0.2.7','KR','ko','mobile'],['mixed_blocked','192.0.2.8','JP','ko','mobile']];
foreach($fixtures as [$source,$ip,$country,$language,$device]){
 $i=compact('ip','country','language','device');$i['browser']='Chrome';recordVisit(false,$i,$source);
 if($source==='filled_jp')recordVisit(true,$i,$source);
 if(in_array($source,['mixed','mixed_blocked'],true)){
  $hash=fingerprint('visit-ip:'.$ip);$day=date('Y-m-d',strtotime('-1 day'));
  db()->prepare('UPDATE visit_stats SET day=? WHERE visitor_hash=?')->execute([$day,$hash]);
  $i['country']=$source==='mixed'?'JP':'CN';recordVisit(false,$i,$source);
 }
}
function snapshot(){
 $r=visitRows();$states=[];foreach($r['items'] as $row)$states[$row['sources']]=$row['state'];ksort($states);
 return ['states'=>$states,'filters'=>['filtered'=>visitRows(7,'filtered')['count'],'unfilled'=>visitRows(7,'unfilled')['count'],'filled'=>visitRows(7,'filled')['count']], 'counts'=>$r['summary']['counts']];
}
$p=policyConfig();$p['enabled']=true;$p['korean_only']=false;$p['mobile_only']=false;putSetting('policy',$p);$on=snapshot();
$p['enabled']=false;putSetting('policy',$p);$off=snapshot();
$p['enabled']=true;$p['mobile_only']=true;$p['korean_only']=true;putSetting('policy',$p);$strict=snapshot();
echo json_encode(['country_only'=>$on,'disabled'=>$off,'strict'=>$strict]);
""".replace('ROOT_PATH',json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False))
 p=subprocess.run(['php','-r',code],env=env,text=True,capture_output=True)
 assert p.returncode==0,p.stderr
 assert not p.stderr,p.stderr
 result=json.loads(p.stdout);print(json.dumps(result,ensure_ascii=False,sort_keys=True))
 if not args.observe:
  on=result['country_only'];off=result['disabled'];strict=result['strict']
  assert on['states']=={'desktop':'unfilled','english':'unfilled','filled_jp':'filled','jp':'filtered','kr':'unfilled','mixed':'unfilled','mixed_blocked':'filtered','unknown':'filtered'},on
  assert on['filters']=={'filtered':3,'unfilled':4,'filled':1},on
  assert off['filters']=={'filtered':0,'unfilled':7,'filled':1},off
  assert strict['filters']=={'filtered':5,'unfilled':2,'filled':1},strict
  assert on['counts']==off['counts']==strict['counts']=={'total_views':10,'unique_ips':8,'filled_ips':1,'filled_submissions':1}
  # Validate that filters run before pagination and page counts are accurate.
  pagination=r"""require ROOT_PATH;for($i=20;$i<45;$i++)recordVisit(false,['ip'=>'198.51.100.'.$i,'country'=>'JP','language'=>'ko','device'=>'mobile','browser'=>'Chrome'],'page');$r=visitRows(7,'filtered',2);echo json_encode(['count'=>$r['count'],'page'=>$r['page'],'pages'=>$r['pages'],'size'=>count($r['items']),'states'=>array_values(array_unique(array_column($r['items'],'state')))]);""".replace('ROOT_PATH',json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False))
  q=subprocess.run(['php','-r',pagination],env=env,text=True,capture_output=True);assert q.returncode==0 and not q.stderr,q.stderr
  assert json.loads(q.stdout)=={'count':30,'page':2,'pages':2,'size':10,'states':['filtered']},q.stdout
  print('PASS filtered display: enabled JP/UNKNOWN -> filtered; KR -> unfilled; disabled -> unfilled; filled wins; mixed days honest; strict policy; filters/pagination; counts unchanged')
