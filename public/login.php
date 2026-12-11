<?php
if (!defined('APP_ROUTED')) { http_response_code(404); exit('Not found'); }
require_once __DIR__.'/../src/bootstrap.php'; startAdmin(); header('Cache-Control: no-store');
if(!empty($_SESSION['admin'])) {header('Location: '.backoffice());exit;}
$error=(string)($_SESSION['login_error']??'');unset($_SESSION['login_error']);
if($_SERVER['REQUEST_METHOD']==='POST') {
    $postedCsrf=$_POST['csrf']??'';
    if(!is_string($postedCsrf)||!hash_equals($_SESSION['csrf'],$postedCsrf)) {
        $_SESSION['login_error']='登录页面已失效，请重新输入密码后登录。';
        header('Location: '.backoffice(),true,303);exit;
    }
    if(!rate('login:'.clientInfo()['ip'],8,900)) $error='尝试次数过多，请 15 分钟后再试。';
    else {
        $s=db()->prepare('SELECT password FROM admins WHERE username=?'); $s->execute([$_POST['username']??'']); $hash=$s->fetchColumn();
        if($hash && password_verify($_POST['password']??'', $hash)) {
            session_regenerate_id(true); $_SESSION=['admin'=>$_POST['username'],'csrf'=>bin2hex(random_bytes(24)),'at'=>time()]; audit('login');header('Location: '.backoffice());exit;
        } else $error='账号或密码不正确';
    }
}
?><!doctype html><html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>后台登录</title><link rel="stylesheet" href="/assets/admin.css?v=<?=filemtime(ROOT.'/public/assets/admin.css')?>"></head><body class="login-page"><main class="login-wrap"><form method="post" class="login-card"><h2>客户管理后台</h2><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><label>管理员账号<input name="username" autocomplete="username" required autofocus></label><label>登录密码<input type="password" name="password" autocomplete="current-password" required></label><button class="button primary full">登录管理后台</button></form></main></body></html>
