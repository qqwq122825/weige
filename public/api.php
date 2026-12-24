<?php
if (!defined('APP_ROUTED')) { http_response_code(404); exit('Not found'); }
require_once __DIR__.'/../src/bootstrap.php';
try {
    $action=$_GET['action']??'';
    if(in_array($action,['form_token','submit'],true)) {
        accessGate(true);
        if($action==='form_token') jsonOut(['ok'=>true,'token'=>formToken()]);
        if($_SERVER['REQUEST_METHOD']!=='POST') fail('Method not allowed',405);
        $origin=$_SERVER['HTTP_ORIGIN']??''; $host=$_SERVER['HTTP_HOST']??'';
        if(!$origin || strtolower((string)parse_url($origin,PHP_URL_HOST))!==strtolower((string)explode(':',$host)[0]) || (parse_url($origin,PHP_URL_PORT)??(str_starts_with($origin,'https:')?443:80)) !== (int)(explode(':',$host)[1]??(isHttps()?443:80))) fail('Origin rejected',403);
        if(($_SERVER['HTTP_SEC_FETCH_SITE']??'')==='cross-site') fail('Origin rejected',403);
        jsonOut(createLead(body()));
    }
    requireAdmin();
    if($_SERVER['REQUEST_METHOD']==='POST') csrf();
    $filter=function(): array {
        $where=['deleted_at IS NULL'];$args=[];
        $status=$_GET['status']??''; if($status==='trash') $where=['deleted_at IS NOT NULL']; elseif(in_array($status,['new','contacted','qualified','invalid'],true)){$where[]='status=?';$args[]=$status;}
        $q=trim($_GET['q']??'');if($q!==''){ $where[]='(phone_hash=? OR name_hash=? OR last4_hash=?)'; $args=array_merge($args,[fingerprint(preg_replace('/[\s-]/','',$q)),fingerprint($q),fingerprint($q)]); }
        return [implode(' AND ',$where),$args];
    };
    $leadBase=leadGroupedSql();
    if($action==='dashboard') {
        $counts=db()->query("SELECT COUNT(*) total, SUM(CASE WHEN first_submitted_at >= date('now','+9 hours') THEN 1 ELSE 0 END) today, SUM(status='new') pending, SUM(status IN ('contacted','qualified')) contacted, SUM(is_demo) demo FROM (".$leadBase.") WHERE deleted_at IS NULL")->fetch();
        $days=[];for($i=6;$i>=0;$i--){$d=date('Y-m-d',strtotime("-$i days"));$s=db()->prepare('SELECT COUNT(*) FROM ('.$leadBase.') WHERE first_submitted_at LIKE ? AND deleted_at IS NULL');$s->execute([$d.'%']);$days[]=['day'=>$d,'count'=>(int)$s->fetchColumn()];}
        $sources=db()->query("SELECT source,COUNT(*) count FROM (".$leadBase.") WHERE deleted_at IS NULL GROUP BY source ORDER BY count DESC LIMIT 5")->fetchAll();
        jsonOut(['ok'=>true,'counts'=>$counts,'days'=>$days,'sources'=>$sources,'published'=>pageConfig(),'pixel'=>pixelConfig(),'policy'=>policyConfig(),'client'=>array_diff_key(clientInfo(),['ip'=>true]),'audit_count'=>(int)db()->query('SELECT COUNT(*) FROM audit')->fetchColumn(),'traffic'=>visitSummary()]);
    }
    if($action==='pixel_settings') {
        if($_SERVER['REQUEST_METHOD']==='GET')jsonOut(['ok'=>true,'pixel'=>pixelConfig()]);
        if($_SERVER['REQUEST_METHOD']!=='POST')fail('Method not allowed',405);
        $v=body();
        if(array_diff(array_keys($v),['pixelId','verifyCode']))fail('仅接受 Pixel ID 和域名验证码',422);
        $p=pixelConfig();
        foreach(['pixelId'=>'/^[0-9]{5,30}$/D','verifyCode'=>'/^[a-zA-Z0-9_-]{1,128}$/D'] as $key=>$pattern) {
            if(!array_key_exists($key,$v))continue;
            if(!is_string($v[$key]))fail('配置必须是文本',422);
            $value=trim($v[$key]);
            if($value!==''&&!preg_match($pattern,$value))fail($key==='pixelId'?'Pixel ID 应为 5–30 位数字，不要粘贴代码':'域名验证码格式不正确',422);
            $p[$key]=$value;
        }
        putSetting('facebook_pixel',['pixelId'=>$p['pixelId'],'verifyCode'=>$p['verifyCode']]);
        audit('update_pixel_settings');jsonOut(['ok'=>true,'pixel'=>pixelConfig()]);
    }
    if($action==='visits') jsonOut(visitRows((int)($_GET['days']??7),(string)($_GET['state']??''),(int)($_GET['page']??1)));
    if($action==='leads'||$action==='export') {
        [$where,$args]=$filter();$s=db()->prepare('SELECT COUNT(*) FROM ('.$leadBase.') WHERE '.$where);$s->execute($args);$count=(int)$s->fetchColumn();
        $page=max(1,(int)($_GET['page']??1));$limit=$action==='export'?5000:10;
        $s=db()->prepare('SELECT * FROM ('.$leadBase.') WHERE '.$where.' ORDER BY grouped_last_submitted_at DESC,id DESC LIMIT '.$limit.' OFFSET '.($action==='export'?0:($page-1)*10));$s->execute($args);$rows=[];
        foreach($s as $r)$rows[]=leadForAdmin($r);
        if($action==='export'){
            audit('export_private',(string)count($rows));header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="oncare-leads.csv"');header('Cache-Control: no-store');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,['ID','姓名','电话','Kakao ID','状态','来源','创建时间','提交次数','最近提交时间','演示数据'],',','"','');
            $statusLabels=['new'=>'待联系','contacted'=>'已联系','qualified'=>'已添加','invalid'=>'无效线索'];
            foreach($rows as $r){$v=[$r['id'],$r['name'],$r['phone'],$r['kakao_id'],$statusLabels[$r['status']]??$r['status'],$r['source'],$r['first_submitted_at'],$r['submit_count'],$r['last_submitted_at'],$r['is_demo']?'DEMO':''];$v=array_map(fn($x)=>preg_match('/^[=+@\-\t\r]/',(string)$x)?"'".$x:$x,$v);fputcsv($out,$v,',','"','');}exit;
        }
        jsonOut(['ok'=>true,'items'=>$rows,'count'=>$count,'page'=>$page,'pages'=>(int)ceil($count/10)]);
    }
    if($action==='detail'){
        $s=db()->prepare('SELECT * FROM ('.$leadBase.') WHERE id=?');$s->execute([(int)($_GET['id']??0)]);$r=$s->fetch();if(!$r)fail('线索不存在',404);
        audit('view_private',(string)$r['id']);$p=unseal($r['payload']);$history=[];
        $q=db()->prepare('SELECT id,status,payload,created_at,updated_at FROM leads WHERE phone_hash=? AND is_demo=? AND id<>? ORDER BY created_at');$q->execute([$r['phone_hash'],$r['is_demo'],$r['id']]);
        foreach($q as $old){$details=unseal($old['payload']);if(($details['notes']??'')!==''||$old['status']!=='new')$history[]=['id'=>(int)$old['id'],'status'=>$old['status'],'notes'=>$details['notes']??'','created_at'=>$old['created_at'],'updated_at'=>$old['updated_at']];}
        jsonOut(['ok'=>true,'item'=>array_merge(leadForAdmin($r),$p,['previous_followups'=>$history])]);
    }
    if($action==='update_lead'&&$_SERVER['REQUEST_METHOD']==='POST'){
        $v=body();$s=db()->prepare('SELECT * FROM leads WHERE id=?');$s->execute([(int)($v['id']??0)]);$r=$s->fetch();if(!$r)fail('线索不存在',404);$p=unseal($r['payload']);
        $status=$v['status']??$r['status'];if(!in_array($status,['new','contacted','qualified','invalid'],true))fail('无效状态');
        $p['notes']=mb_substr(trim((string)($v['notes']??$p['notes'])),0,2000);
        $deleted=$r['deleted_at'];if(isset($v['deleted']))$deleted=$v['deleted']?now():null;
        db()->beginTransaction();try{db()->prepare('UPDATE leads SET status=?,payload=?,updated_at=? WHERE id=?')->execute([$status,seal($p),now(),$r['id']]);if(isset($v['deleted']))db()->prepare('UPDATE leads SET deleted_at=? WHERE phone_hash=? AND is_demo=?')->execute([$deleted,$r['phone_hash'],$r['is_demo']]);db()->commit();}catch(Throwable $e){if(db()->inTransaction())db()->rollBack();throw $e;}audit($deleted?'archive_lead':'update_lead',(string)$r['id']);jsonOut(['ok'=>true]);
    }
    if($action==='policy'&&$_SERVER['REQUEST_METHOD']==='POST'){
        $v=body();$p=policyConfig();foreach(['enabled','korean_only','mobile_only'] as $k)$p[$k]=($v[$k]??false)===true;putSetting('policy',$p);audit('update_access_policy');jsonOut(['ok'=>true,'policy'=>$p]);
    }
    if($action==='policy_test'&&$_SERVER['REQUEST_METHOD']==='POST'){
        $v=body();$info=['country'=>in_array($v['country']??'',['KR','JP','CN','US','UNKNOWN'])?$v['country']:'UNKNOWN','language'=>in_array($v['language']??'',['ko','ja','zh','en','unknown'])?$v['language']:'unknown','device'=>in_array($v['device']??'',['mobile','desktop','tablet'])?$v['device']:'desktop'];jsonOut(['ok'=>true,'decision'=>decision($info,policyConfig())]);
    }
    if($action==='logout'&&$_SERVER['REQUEST_METHOD']==='POST'){audit('logout');$_SESSION=[];session_destroy();jsonOut(['ok'=>true]);}
    fail('接口不存在',404);
} catch(Throwable $e) { error_log('ONCARE: '.$e->getMessage()); fail('服务暂时不可用，请稍后重试',500); }
