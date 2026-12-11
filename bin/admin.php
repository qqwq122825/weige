<?php
if(PHP_SAPI!=='cli')exit(1);
require __DIR__.'/../src/bootstrap.php';
$username=$argv[1]??'admin';if(!preg_match('/^[A-Za-z0-9_-]{3,32}$/',$username)){fwrite(STDERR,"账号需为 3–32 位字母、数字或下划线\n");exit(1);}
fwrite(STDOUT,"请输入新的后台密码（至少 12 位；不要使用面板密码）：\n");$p=rtrim(fgets(STDIN)?:'',"\r\n");if(strlen($p)<12){fwrite(STDERR,"密码至少 12 位\n");exit(1);}
db()->beginTransaction();db()->exec('DELETE FROM admins');db()->prepare('INSERT INTO admins VALUES (?,?)')->execute([$username,password_hash($p,PASSWORD_DEFAULT)]);db()->commit();if(file_exists(DATA.'/bootstrap-admin.json'))unlink(DATA.'/bootstrap-admin.json');foreach(glob(DATA.'/sessions/sess_*')?:[] as $s)unlink($s);audit('reset_admin');echo "管理员已更新；旧会话已清除。\n";
