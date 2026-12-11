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
    if($action==='dashboard') {
        $counts=db()->query("SELECT COUNT(*) total, SUM(CASE WHEN created_at >= date('now','+9 hours') THEN 1 ELSE 0 END) today, SUM(status='new') pending, SUM(status IN ('contacted','qualified')) contacted, SUM(is_demo) demo FROM leads WHERE deleted_at IS NULL")->fetch();
        $days=[];for($i=6;$i>=0;$i--){$d=date('Y-m-d',strtotime("-$i days"));$s=db()->prepare('SELECT COUNT(*) FROM leads WHERE created_at LIKE ? AND deleted_at IS NULL');$s->execute([$d.'%']);$days[]=['day'=>$d,'count'=>(int)$s->fetchColumn()];}
        $sources=db()->query("SELECT source,COUNT(*) count FROM leads WHERE deleted_at IS NULL GROUP BY source ORDER BY count DESC LIMIT 5")->fetchAll();
        jsonOut(['ok'=>true,'counts'=>$counts,'days'=>$days,'sources'=>$sources,'published'=>pageConfig(),'draft'=>pageConfig(true),'policy'=>policyConfig(),'client'=>array_diff_key(clientInfo(),['ip'=>true]),'audit_count'=>(int)db()->query('SELECT COUNT(*) FROM audit')->fetchColumn()]);
    }
    if($action==='leads'||$action==='export') {
        [$where,$args]=$filter();$s=db()->prepare('SELECT COUNT(*) FROM leads WHERE '.$where);$s->execute($args);$count=(int)$s->fetchColumn();
        $page=max(1,(int)($_GET['page']??1));$limit=$action==='export'?5000:10;
        $s=db()->prepare('SELECT * FROM leads WHERE '.$where.' ORDER BY id DESC LIMIT '.$limit.' OFFSET '.($action==='export'?0:($page-1)*10));$s->execute($args);$rows=[];
        foreach($s as $r){$p=unseal($r['payload']);$r['name']=mb_substr($p['name'],0,1).'**';$r['phone']=substr($p['phone'],0,3).' **** '.substr($p['phone'],-4);$r['age_band']=intdiv((int)$p['age'],10)*10;unset($r['payload'],$r['phone_hash'],$r['name_hash'],$r['last4_hash'],$r['request_id']);$rows[]=$r;}
        if($action==='export'){
            audit('export_masked',(string)count($rows));header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename="oncare-masked-leads.csv"');header('Cache-Control: no-store');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,['ID','姓名（脱敏）','电话（脱敏）','状态','来源','创建时间','演示数据'],',','"','');
            foreach($rows as $r){$v=[$r['id'],$r['name'],$r['phone'],$r['status'],$r['source'],$r['created_at'],$r['is_demo']?'DEMO':''];$v=array_map(fn($x)=>preg_match('/^[=+@\-\t\r]/',(string)$x)?"'".$x:$x,$v);fputcsv($out,$v,',','"','');}exit;
        }
        jsonOut(['ok'=>true,'items'=>$rows,'count'=>$count,'page'=>$page,'pages'=>(int)ceil($count/10)]);
    }
    if($action==='detail'){
        $s=db()->prepare('SELECT * FROM leads WHERE id=?');$s->execute([(int)($_GET['id']??0)]);$r=$s->fetch();if(!$r)fail('线索不存在',404);audit('view_private',(string)$r['id']);$p=unseal($r['payload']);unset($r['payload'],$r['phone_hash'],$r['name_hash'],$r['last4_hash']);jsonOut(['ok'=>true,'item'=>array_merge($r,$p)]);
    }
    if($action==='update_lead'&&$_SERVER['REQUEST_METHOD']==='POST'){
        $v=body();$s=db()->prepare('SELECT * FROM leads WHERE id=?');$s->execute([(int)($v['id']??0)]);$r=$s->fetch();if(!$r)fail('线索不存在',404);$p=unseal($r['payload']);
        $status=$v['status']??$r['status'];if(!in_array($status,['new','contacted','qualified','invalid'],true))fail('无效状态');
        $p['notes']=mb_substr(trim((string)($v['notes']??$p['notes'])),0,2000);
        $deleted=$r['deleted_at'];if(isset($v['deleted']))$deleted=$v['deleted']?now():null;
        db()->prepare('UPDATE leads SET status=?,payload=?,updated_at=?,deleted_at=? WHERE id=?')->execute([$status,seal($p),now(),$deleted,$r['id']]);audit($deleted?'archive_lead':'update_lead',(string)$r['id']);jsonOut(['ok'=>true]);
    }
    if($action==='save_draft'&&$_SERVER['REQUEST_METHOD']==='POST'){
        $v=body();$c=pageConfig(true);foreach(['brand'=>30,'eyebrow'=>70,'headline'=>120,'description'=>240,'form_title'=>80,'button'=>40,'operator'=>100,'contact'=>120] as $k=>$len){if(isset($v[$k]))$c[$k]=mb_substr(trim((string)$v[$k]),0,$len);}
        if(isset($v['retention']))$c['retention']=max(1,min(90,(int)$v['retention']));putSetting('draft',$c);audit('save_draft');jsonOut(['ok'=>true,'draft'=>$c]);
    }
    if($action==='publish'&&$_SERVER['REQUEST_METHOD']==='POST'){
        $c=pageConfig(true);$issues=readiness($c);if($issues)fail(implode('；',$issues),422);$c['enabled']=true;$c['version']=pageConfig()['version']+1;putSetting('published',$c);putSetting('draft',$c);audit('publish',(string)$c['version']);jsonOut(['ok'=>true,'published'=>$c]);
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
