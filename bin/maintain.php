<?php
if(PHP_SAPI!=='cli')exit(1);
require __DIR__.'/../src/bootstrap.php';
$count=0;db()->exec('PRAGMA secure_delete=ON');db()->beginTransaction();
foreach(db()->query('SELECT id,payload,created_at FROM leads') as $r){$p=unseal($r['payload']);$days=max(1,min(90,(int)($p['retention_days']??30)));if(strtotime($r['created_at'])<=time()-$days*86400){db()->prepare('DELETE FROM leads WHERE id=?')->execute([$r['id']]);$count++;}}
$visitDays=max(1,min(90,(int)pageConfig()['retention']));db()->prepare('DELETE FROM visit_stats WHERE day<?')->execute([date('Y-m-d',strtotime('-'.$visitDays.' days'))]);
db()->prepare('DELETE FROM limits WHERE expires<?')->execute([time()]);db()->prepare('DELETE FROM audit WHERE created_at<?')->execute([date('Y-m-d H:i:s',time()-90*86400)]);db()->commit();db()->exec('PRAGMA wal_checkpoint(TRUNCATE)');audit('retention_purge',(string)$count);echo 'purged_leads='.$count."\n";
