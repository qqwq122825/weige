<?php
require __DIR__.'/../src/bootstrap.php'; startAdmin(); header('Cache-Control: no-store');
if(!empty($_SESSION['admin'])) {header('Location: /admin.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
    csrf();
    if(!rate('login:'.clientInfo()['ip'],8,900)) $error='尝试次数过多，请 15 分钟后再试。';
    else {
        $s=db()->prepare('SELECT password FROM admins WHERE username=?'); $s->execute([$_POST['username']??'']); $hash=$s->fetchColumn();
        if($hash && password_verify($_POST['password']??'', $hash)) {
            session_regenerate_id(true); $_SESSION=['admin'=>$_POST['username'],'csrf'=>bin2hex(random_bytes(24)),'at'=>time()]; audit('login');header('Location: /admin.php');exit;
        } else $error='账号或密码不正确';
    }
}
?><!doctype html><html lang="zh-CN"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>登录 · ON:CARE Studio</title><link rel="stylesheet" href="/assets/admin.css?v=<?=filemtime(ROOT.'/public/assets/admin.css')?>"></head><body class="login-page"><div class="login-art"><a class="brand" href="/">ON<span>:</span>CARE <small>STUDIO</small></a><div><span class="eyebrow">A LITTLE MORE HUMAN.</span><h1>让每一次咨询，<br>都有妥善的回应。</h1><p>韩国市场落地页与线索管理工作台</p></div><span class="login-orbit"></span><p class="login-footer">CONTENT · CONTACTS · CONTROL</p></div><main class="login-wrap"><form method="post" class="login-card"><span class="eyebrow">WELCOME BACK</span><h2>登录工作台</h2><p class="muted">管理页面、咨询线索和访问策略。</p><?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><label>管理员账号<input name="username" autocomplete="username" required autofocus></label><label>登录密码<input type="password" name="password" autocomplete="current-password" required></label><button class="button primary full">登录管理后台</button><p class="login-help">首次启动的登录信息位于私有目录<br><code>var/bootstrap-admin.json</code></p></form></main></body></html>
