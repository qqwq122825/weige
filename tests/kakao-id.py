#!/usr/bin/env python3
from pathlib import Path
import argparse,tempfile,subprocess,os,json
parser=argparse.ArgumentParser();parser.add_argument('--root',type=Path,default=Path(__file__).resolve().parents[1]);parser.add_argument('--observe',action='store_true');args=parser.parse_args();root=args.root.resolve()
with tempfile.TemporaryDirectory(prefix='kakao-check-') as tmp:
 env=dict(os.environ,APP_ENV='local',APP_DATA_DIR=tmp)
 code=r'''
$_SERVER['REMOTE_ADDR']='192.0.2.1';$v=['Name'=>'KAKAO TEST','Age'=>37,'Phone2'=>'01000001111','KakaoID'=>'synthetic_kakao.01','consent'=>true,'symptoms'=>[],'token'=>formToken(),'request_id'=>'kakao-test-request-00001'];createLead($v);
$r=db()->query('SELECT * FROM ('.leadGroupedSql().')')->fetch();$stored=unseal($r['payload']);$admin=leadForAdmin($r);
$config=pageConfig();$preview=false;ob_start();require ROOT.'/src/landing.php';$html=ob_get_clean();
echo json_encode(['form_fields'=>substr_count($html,'name="KakaoID"'),'label_present'=>str_contains($html,'5. Kakao ID'),'encrypted_payload_value'=>$stored['kakao_id']??null,'admin_value'=>$admin['kakao_id']??null,'phone'=>$admin['phone']]);
'''
 p=subprocess.run(['php','-r','require '+json.dumps(str(root/'src/bootstrap.php'),ensure_ascii=False)+';'+code],env=env,text=True,capture_output=True);assert p.returncode==0 and not p.stderr,p.stderr
 result=json.loads(p.stdout);print(json.dumps(result,ensure_ascii=False,sort_keys=True))
 if not args.observe:
  assert result=={'form_fields':2,'label_present':True,'encrypted_payload_value':'synthetic_kakao.01','admin_value':'synthetic_kakao.01','phone':'01000001111'},result
  raw=b''.join(p.read_bytes() for p in Path(tmp).glob('app.sqlite*'));assert b'synthetic_kakao.01' not in raw
  print('PASS Kakao ID: both forms numbered 5; optional contact stored encrypted; admin value available; phone remains primary')
