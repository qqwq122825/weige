<?php
declare(strict_types=1);

const ROOT = __DIR__ . '/..';
date_default_timezone_set('Asia/Seoul');
umask(0077);
define('DATA', getenv('APP_DATA_DIR') ?: ROOT . '/var');
if (!is_dir(DATA)) mkdir(DATA, 0700, true);
if (!file_exists(DATA . '/key')) file_put_contents(DATA . '/key', random_bytes(32), LOCK_EX);
define('APP_KEY', file_get_contents(DATA . '/key'));
$local = file_exists(ROOT . '/config/local.php') ? require ROOT . '/config/local.php' : [];
define('APP_ENV', getenv('APP_ENV') ?: ($local['environment'] ?? 'local'));
define('DEMO', APP_ENV !== 'production');
$entry = getenv('APP_ADMIN_PATH') ?: ($local['backoffice_path'] ?? '/office');
if (!preg_match('~^/[a-zA-Z0-9_-]{3,48}$~', $entry)) throw new RuntimeException('Invalid backoffice path');
define('BACKOFFICE_PATH', $entry);
function backoffice(string $suffix = ''): string { return BACKOFFICE_PATH . $suffix; }


function db(): PDO {
    static $db;
    if ($db) return $db;
    $db = new PDO('sqlite:' . DATA . '/app.sqlite', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $db->exec('PRAGMA journal_mode=WAL; PRAGMA busy_timeout=5000; PRAGMA foreign_keys=ON;');
    $db->exec("CREATE TABLE IF NOT EXISTS settings (name TEXT PRIMARY KEY, value TEXT NOT NULL);
        CREATE TABLE IF NOT EXISTS admins (username TEXT PRIMARY KEY, password TEXT NOT NULL);
        CREATE TABLE IF NOT EXISTS leads (id INTEGER PRIMARY KEY AUTOINCREMENT, request_id TEXT UNIQUE NOT NULL, payload TEXT NOT NULL, phone_hash TEXT NOT NULL, name_hash TEXT NOT NULL, last4_hash TEXT NOT NULL, status TEXT NOT NULL DEFAULT 'new', source TEXT NOT NULL, campaign TEXT NOT NULL, country TEXT NOT NULL, language TEXT NOT NULL, device TEXT NOT NULL, browser TEXT NOT NULL, is_demo INTEGER NOT NULL DEFAULT 0, created_at TEXT NOT NULL, updated_at TEXT NOT NULL, deleted_at TEXT, dedup_key TEXT NOT NULL DEFAULT '', submit_count INTEGER NOT NULL DEFAULT 1, last_submitted_at TEXT NOT NULL DEFAULT '');
        CREATE INDEX IF NOT EXISTS lead_created ON leads(created_at);
        CREATE INDEX IF NOT EXISTS lead_status ON leads(status,deleted_at);
        CREATE INDEX IF NOT EXISTS lead_phone ON leads(phone_hash);
        CREATE INDEX IF NOT EXISTS lead_name ON leads(name_hash);
        CREATE INDEX IF NOT EXISTS lead_last4 ON leads(last4_hash);
        CREATE TABLE IF NOT EXISTS visit_stats (visitor_hash TEXT NOT NULL, day TEXT NOT NULL, ip_masked TEXT NOT NULL, country TEXT NOT NULL, language TEXT NOT NULL, device TEXT NOT NULL, browser TEXT NOT NULL, source TEXT NOT NULL, views INTEGER NOT NULL DEFAULT 0, filled INTEGER NOT NULL DEFAULT 0, first_seen TEXT NOT NULL, last_seen TEXT NOT NULL, is_demo INTEGER NOT NULL DEFAULT 0, PRIMARY KEY(visitor_hash,day));
        CREATE INDEX IF NOT EXISTS visit_stats_day ON visit_stats(day,last_seen);
        CREATE TABLE IF NOT EXISTS limits (key TEXT PRIMARY KEY, count INTEGER NOT NULL, expires INTEGER NOT NULL);
        CREATE TABLE IF NOT EXISTS audit (id INTEGER PRIMARY KEY AUTOINCREMENT, action TEXT NOT NULL, target TEXT NOT NULL, created_at TEXT NOT NULL);");
    // Additive, idempotent migration: older masked rows remain valid and unchanged.
    $visitColumns=['ip_encrypted','region','city','os'];
    $existing=array_column($db->query('PRAGMA table_info(visit_stats)')->fetchAll(),'name');
    if(array_diff($visitColumns,$existing)) {
        $db->exec('BEGIN IMMEDIATE');
        try {
            $existing=array_column($db->query('PRAGMA table_info(visit_stats)')->fetchAll(),'name');
            foreach($visitColumns as $column)if(!in_array($column,$existing,true))$db->exec("ALTER TABLE visit_stats ADD COLUMN $column TEXT NOT NULL DEFAULT ''");
            $db->exec('COMMIT');
        } catch(Throwable $e) { $db->exec('ROLLBACK');throw $e; }
    }
    // Preserve old rows and consent records; phone grouping is logical, never guess historical IPs.
    $leadColumns=['dedup_key'=>"TEXT NOT NULL DEFAULT ''",'submit_count'=>'INTEGER NOT NULL DEFAULT 1','last_submitted_at'=>"TEXT NOT NULL DEFAULT ''"];
    $existing=array_column($db->query('PRAGMA table_info(leads)')->fetchAll(),'name');
    if(array_diff(array_keys($leadColumns),$existing)) {
        $db->exec('BEGIN IMMEDIATE');
        try {
            $existing=array_column($db->query('PRAGMA table_info(leads)')->fetchAll(),'name');
            foreach($leadColumns as $column=>$definition)if(!in_array($column,$existing,true))$db->exec("ALTER TABLE leads ADD COLUMN $column $definition");
            $db->exec("UPDATE leads SET last_submitted_at=created_at WHERE last_submitted_at=''");
            $db->exec('COMMIT');
        } catch(Throwable $e) { $db->exec('ROLLBACK');throw $e; }
    }
    $db->exec("CREATE UNIQUE INDEX IF NOT EXISTS lead_phone_identity ON leads(dedup_key) WHERE dedup_key<>'';
        CREATE TABLE IF NOT EXISTS lead_requests (request_id TEXT PRIMARY KEY, lead_id INTEGER NOT NULL REFERENCES leads(id) ON DELETE CASCADE, is_new INTEGER NOT NULL DEFAULT 0, created_at TEXT NOT NULL, ip_hash TEXT NOT NULL DEFAULT '', name_hash TEXT NOT NULL DEFAULT '');
        CREATE INDEX IF NOT EXISTS lead_requests_lead ON lead_requests(lead_id);");
    $requestColumns=array_column($db->query('PRAGMA table_info(lead_requests)')->fetchAll(),'name');
    if(array_diff(['ip_hash','name_hash'],$requestColumns)) {
        $db->exec('BEGIN IMMEDIATE');
        try {
            $requestColumns=array_column($db->query('PRAGMA table_info(lead_requests)')->fetchAll(),'name');
            foreach(['ip_hash','name_hash'] as $column)if(!in_array($column,$requestColumns,true))$db->exec("ALTER TABLE lead_requests ADD COLUMN $column TEXT NOT NULL DEFAULT ''");
            $db->exec('COMMIT');
        } catch(Throwable $e) { $db->exec('ROLLBACK');throw $e; }
    }
    if ((int)$db->query('SELECT COUNT(*) FROM admins')->fetchColumn() === 0) {
        $pass = bin2hex(random_bytes(10));
        $db->prepare('INSERT INTO admins VALUES (?,?)')->execute(['admin', password_hash($pass, PASSWORD_DEFAULT)]);
        file_put_contents(DATA . '/bootstrap-admin.json', json_encode(['username' => 'admin', 'password' => $pass], JSON_PRETTY_PRINT));
    }
    return $db;
}
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function now(): string { return date('Y-m-d H:i:s'); }
function seal(array $value): string {
    $iv = random_bytes(12); $tag = '';
    $cipher = openssl_encrypt(json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR), 'aes-256-gcm', APP_KEY, OPENSSL_RAW_DATA, $iv, $tag);
    if ($cipher === false) throw new RuntimeException('Encryption failed');
    return base64_encode($iv . $tag . $cipher);
}
function unseal(string $value): array {
    $raw = base64_decode($value, true);
    if (!$raw || strlen($raw) < 29) throw new RuntimeException('Invalid encrypted record');
    $plain = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', APP_KEY, OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
    if ($plain === false) throw new RuntimeException('Record authentication failed');
    return json_decode($plain, true, 512, JSON_THROW_ON_ERROR);
}
function fingerprint(string $s): string { return hash_hmac('sha256', $s, APP_KEY); }
function defaults(): array {
    return ['brand' => 'ON:CARE', 'eyebrow' => 'PRIVATE MEN’S WELLNESS', 'headline' => "혼자 고민하지 말고,\n편하게 이야기하세요.", 'description' => '말하기 어려웠던 남성 건강 고민. 편한 시간에 상담을 요청하고, 필요한 정보를 차분히 확인하세요.', 'form_title' => '남성 건강 상담, 온라인 문의', 'button' => '제출 & 비용 문의', 'operator' => '', 'contact' => '', 'retention' => 30, 'enabled' => false, 'version' => 1];
}
function setting(string $key, $fallback = null) {
    $s = db()->prepare('SELECT value FROM settings WHERE name=?'); $s->execute([$key]); $v = $s->fetchColumn();
    return $v === false ? $fallback : json_decode($v, true);
}
function putSetting(string $key, $value): void { db()->prepare('INSERT INTO settings VALUES (?,?) ON CONFLICT(name) DO UPDATE SET value=excluded.value')->execute([$key, json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]); }
function pageConfig(bool $draft = false): array { return array_merge(defaults(), setting($draft ? 'draft' : 'published', [])); }
function pixelConfig(): array {
    $stored=setting('facebook_pixel',[]);
    if(!is_array($stored))$stored=[];
    $id=$stored['pixelId']??''; $verify=$stored['verifyCode']??'';
    $pixelId=is_string($id)&&preg_match('/^[0-9]{5,30}$/D',$id)?$id:'';
    return ['pixelId'=>$pixelId,
        'verifyCode'=>is_string($verify)&&preg_match('/^[a-zA-Z0-9_-]{1,128}$/D',$verify)?$verify:'',
        'trackingEnabled'=>$pixelId!==''];
}
function policyConfig(): array { return array_merge(['enabled' => true, 'country' => 'KR', 'korean_only' => false, 'mobile_only' => false, 'redirect' => 'https://www.google.com/'], setting('policy', [])); }
function audit(string $action, string $target = ''): void { db()->prepare('INSERT INTO audit(action,target,created_at) VALUES (?,?,?)')->execute([$action, $target, now()]); }
function startAdmin(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    if (!is_dir(DATA . '/sessions')) mkdir(DATA . '/sessions', 0700);
    session_save_path(DATA . '/sessions'); session_name('oncare_admin');
    session_set_cookie_params(['httponly' => true, 'secure' => isHttps(), 'samesite' => 'Strict', 'path' => '/']); session_start();
    if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
    if (isset($_SESSION['at']) && time() - $_SESSION['at'] > 3600) { $_SESSION = ['csrf' => bin2hex(random_bytes(24))]; }
}
function isHttps(): bool { return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (trustedCloudflare() && ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'); }
function requireAdmin(): void { startAdmin(); if (empty($_SESSION['admin'])) fail('请先登录管理后台', 401); $_SESSION['at'] = time(); }
function csrf(): void { startAdmin(); if (!hash_equals($_SESSION['csrf'], $_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf'] ?? '')) fail('安全校验失败，请刷新页面', 403); }
function securityHeaders(): void {
    header('X-Content-Type-Options: nosniff'); header('X-Frame-Options: SAMEORIGIN'); header('Referrer-Policy: no-referrer');
    header("Permissions-Policy: camera=(), microphone=(), geolocation=()");
    header("Content-Security-Policy: default-src 'self'; script-src 'self' https://connect.facebook.net https://challenges.cloudflare.com; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://www.facebook.com https://cdn.daisies.top https://cdn1.daisies.top https://cube.elemecdn.com; connect-src 'self' https://www.facebook.com https://connect.facebook.net https://challenges.cloudflare.com; frame-src 'self' https://challenges.cloudflare.com; frame-ancestors 'self'; form-action 'self'; base-uri 'self'");
}
function jsonOut($value, int $status = 200): never { http_response_code($status); header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); echo json_encode($value, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR); exit; }
function fail(string $message, int $status = 400): never { jsonOut(['ok' => false, 'message' => $message], $status); }
function body(): array {
    if ((int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 16384) fail('请求过大', 413);
    $v = json_decode(file_get_contents('php://input'), true); if (!is_array($v)) fail('无效请求'); return $v;
}
function rate(string $name, int $max, int $seconds): bool {
    $key = fingerprint($name); $expiry = time() + $seconds;
    $s = db()->prepare('INSERT INTO limits(key,count,expires) VALUES (?,1,?) ON CONFLICT(key) DO UPDATE SET count=CASE WHEN expires<? THEN 1 ELSE count+1 END, expires=CASE WHEN expires<? THEN excluded.expires ELSE expires END RETURNING count');
    $s->execute([$key, $expiry, time(), time()]); return (int)$s->fetchColumn() <= $max;
}
function inCidr(string $ip, string $cidr): bool {
    [$net, $bits] = explode('/', $cidr); $a = @inet_pton($ip); $b = @inet_pton($net); if ($a === false || $b === false || strlen($a) !== strlen($b)) return false;
    $bits = (int)$bits; if ($bits < 0 || $bits > strlen($a) * 8) return false;
    $bytes = intdiv($bits, 8); $rest = $bits % 8;
    return substr($a, 0, $bytes) === substr($b, 0, $bytes) && (!$rest || ((ord($a[$bytes]) ^ ord($b[$bytes])) & (255 << (8 - $rest))) === 0);
}
function trustedCloudflare(?array $server = null): bool {
    $server ??= $_SERVER; $peer = $server['ONCARE_PROXY_PEER'] ?? $server['REMOTE_ADDR'] ?? '';
    // ONCARE_PROXY_PEER may ONLY be a server/FastCGI parameter, never an HTTP header.
    $ranges = json_decode(file_get_contents(ROOT . '/config/cloudflare-ranges.json'), true)['ranges'];
    foreach ($ranges as $range) if (inCidr($peer, $range)) return true;
    return false;
}
// Location data is read only from the trusted CDN peer; never use third-party IP queries.
function visitGeoLabel(string $value): string {
    $value=rawurldecode($value);
    return !mb_check_encoding($value,'UTF-8') || mb_strlen($value)>160 || preg_match('/[<>\x00-\x1f\x7f]/u',$value) ? '' : trim($value);
}
function clientInfo(?array $server = null): array {
    $server ??= $_SERVER; $trusted = trustedCloudflare($server);
    $ip = $trusted ? ($server['HTTP_CF_CONNECTING_IP'] ?? '') : ($server['REMOTE_ADDR'] ?? '');
    if (!filter_var($ip, FILTER_VALIDATE_IP)) $ip = $server['REMOTE_ADDR'] ?? '';
    $country = $trusted ? strtoupper($server['HTTP_CF_IPCOUNTRY'] ?? '') : '';
    if (!preg_match('/^[A-Z]{2}$/', $country) || in_array($country, ['XX','T1'])) $country = 'UNKNOWN';
    $ua = $server['HTTP_USER_AGENT'] ?? ''; $rawLanguage = $server['HTTP_ACCEPT_LANGUAGE'] ?? '';
    $choices = []; foreach (explode(',', substr($rawLanguage, 0, 512)) as $part) {
        if (preg_match('/^\s*([a-z]{2,3})(?:-[a-z0-9-]+)?(?:\s*;\s*q=([0-9.]+))?/i', $part, $m)) $choices[] = ['lang' => strtolower($m[1]), 'q' => isset($m[2]) ? (float)$m[2] : 1];
    }
    usort($choices, fn($a,$b) => $b['q'] <=> $a['q']);
    $language = ($choices[0]['q'] ?? 0) > 0 ? $choices[0]['lang'] : 'unknown';
    $device = preg_match('/Mobile|Android|iPhone|iPod/i', $ua) ? 'mobile' : (preg_match('/iPad|Tablet/i',$ua) ? 'tablet' : 'desktop');
    $browser = preg_match('/SamsungBrowser/i',$ua) ? 'Samsung' : (preg_match('/Edg/i',$ua) ? 'Edge' : (preg_match('/Chrome|CriOS/i',$ua) ? 'Chrome' : (preg_match('/Firefox|FxiOS/i',$ua) ? 'Firefox' : (preg_match('/Safari/i',$ua) ? 'Safari' : 'Other'))));
    $geoTrusted=$trusted && filter_var($server['HTTP_CF_CONNECTING_IP']??'',FILTER_VALIDATE_IP);
    $region=$geoTrusted?visitGeoLabel((string)($server['HTTP_CF_REGION']??'')):'';
    $city=$geoTrusted?visitGeoLabel((string)($server['HTTP_CF_IPCITY']??'')):'';
    $os=preg_match('/iPad/i',$ua)?'iPadOS':(preg_match('/iPhone|iPod/i',$ua)?'iOS':(preg_match('/Android/i',$ua)?'Android':(preg_match('/Windows/i',$ua)?'Windows':(preg_match('/Macintosh|Mac OS X/i',$ua)?'macOS':(preg_match('/CrOS/i',$ua)?'ChromeOS':(preg_match('/Linux/i',$ua)?'Linux':'未知'))))));
    return compact('ip','country','language','device','browser','trusted','region','city','os');
}
function decision(array $info, array $policy): array {
    if (!$policy['enabled']) return ['allow' => true, 'reason' => '规则已关闭'];
    if ($info['country'] === 'UNKNOWN') return ['allow' => false, 'reason' => '国家未知，按未放行处理'];
    if ($info['country'] !== 'KR') return ['allow' => false, 'reason' => '非韩国来源'];
    if ($policy['korean_only'] && $info['language'] !== 'ko') return ['allow' => false, 'reason' => '首选浏览器语言不是韩语'];
    if ($policy['mobile_only'] && $info['device'] !== 'mobile') return ['allow' => false, 'reason' => '不是手机设备'];
    return ['allow' => true, 'reason' => '符合当前访问规则'];
}
function accessGate(bool $api = false): void {
    // Local development and authenticated /preview.php are explicitly separate from public delivery.
    if (DEMO) return;
    $d = decision(clientInfo(), policyConfig());
    if (!$d['allow']) {
        header('Cache-Control: private, no-store'); header('Referrer-Policy: no-referrer');
        if ($api) jsonOut(['ok' => false, 'redirect' => 'https://www.google.com/'], 403);
        header('Location: https://www.google.com/', true, 302); exit;
    }
}
function formToken(): string { $v = time() . '.' . bin2hex(random_bytes(12)); return $v . '.' . hash_hmac('sha256', $v, APP_KEY); }
function validToken(string $s): bool {
    $p = explode('.', $s); return count($p) === 3 && ctype_digit($p[0]) && (int)$p[0] <= time() && time() - (int)$p[0] < 1800 && hash_equals(hash_hmac('sha256', $p[0] . '.' . $p[1], APP_KEY), $p[2]);
}
function readiness(array $c): array {
    $issues = []; if (!trim($c['operator'])) $issues[] = '请填写实际运营主体';
    if (!filter_var($c['contact'], FILTER_VALIDATE_EMAIL)) $issues[] = '请填写有效的隐私联系邮箱';
    if ($c['retention'] < 1 || $c['retention'] > 90) $issues[] = '留存期限需在 1–90 天内';
    return $issues;
}

// First-party aggregate traffic: keyed HMAC for dedup; full IP encrypted at rest, admin-only decryption.
function maskedVisitIp(string $ip): string {
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) { $p=explode('.', $ip); return $p[0].'.'.$p[1].'.*.*'; }
    $p=explode(':', inet_ntop(inet_pton($ip))); return implode(':',array_slice($p,0,3)).':*';
}
function recordVisit(bool $filled=false, ?array $info=null, ?string $source=null): void {
    $info ??= clientInfo(); $ip=(string)($info['ip']??'');
    if (!filter_var($ip,FILTER_VALIDATE_IP)) return;
    $ip=inet_ntop(inet_pton($ip)); $hash=fingerprint('visit-ip:'.$ip); $timestamp=now();
    $rawSource=$source??($_GET['utm_source']??'direct');if(!is_scalar($rawSource))$rawSource='direct';
    $source=mb_substr(preg_replace('/[\x00-\x1f<>]/u','',(string)$rawSource)??'',0,80) ?: 'direct';
    $sql='INSERT INTO visit_stats(visitor_hash,day,ip_masked,country,language,device,browser,source,views,filled,first_seen,last_seen,is_demo,ip_encrypted,region,city,os) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?) ON CONFLICT(visitor_hash,day) DO UPDATE SET views=visit_stats.views+excluded.views, filled=visit_stats.filled+excluded.filled, last_seen=excluded.last_seen, country=excluded.country, language=excluded.language, device=excluded.device, browser=excluded.browser, source=excluded.source, ip_encrypted=excluded.ip_encrypted, region=excluded.region, city=excluded.city, os=excluded.os';
    db()->prepare($sql)->execute([$hash,date('Y-m-d'),maskedVisitIp($ip),$info['country'],$info['language'],$info['device'],$info['browser'],$source,$filled?0:1,$filled?1:0,$timestamp,$timestamp,DEMO?1:0,seal(['ip'=>$ip]),visitGeoLabel((string)($info['region']??'')),visitGeoLabel((string)($info['city']??'')),(string)($info['os']??'未知')]);
}
function visitPeriod(int $days): array {
    $days=$days===30?30:7; return [$days,date('Y-m-d',strtotime('-'.($days-1).' days'))];
}
function visitSummary(int $days=7): array {
    [$days,$start]=visitPeriod($days);
    $group='SELECT visitor_hash,SUM(views) views,SUM(filled) filled FROM visit_stats WHERE day>=? GROUP BY visitor_hash HAVING SUM(views)>0';
    $q=db()->prepare('SELECT COALESCE(SUM(views),0) total_views,COUNT(*) unique_ips,COALESCE(SUM(filled>0),0) filled_ips,COALESCE(SUM(filled),0) filled_submissions FROM ('.$group.')');$q->execute([$start]);$counts=array_map('intval',$q->fetch());
    $q=db()->prepare('SELECT COALESCE(SUM(views),0) views,COALESCE(SUM(filled),0) filled FROM visit_stats WHERE day=?');$q->execute([date('Y-m-d')]);$today=$q->fetch();
    $q=db()->prepare('SELECT day,SUM(views) views,SUM(filled) filled FROM visit_stats WHERE day>=? GROUP BY day ORDER BY day');$q->execute([$start]);$byDay=[];foreach($q as $row)$byDay[$row['day']]=$row;
    $series=[];for($i=$days-1;$i>=0;$i--){$day=date('Y-m-d',strtotime('-'.$i.' days'));$r=$byDay[$day]??[];$series[]=['day'=>$day,'views'=>(int)($r['views']??0),'filled'=>(int)($r['filled']??0)];}
    return ['days'=>$days,'start'=>$start,'counts'=>$counts,'today_views'=>(int)$today['views'],'today_filled'=>(int)$today['filled'],'fill_rate'=>$counts['unique_ips']?round(100*$counts['filled_ips']/$counts['unique_ips'],1):0,'series'=>$series,'retention'=>max(1,min(90,(int)pageConfig()['retention']))];
}
function visitRows(int $days=7, string $state='', int $page=1): array {
    [$days,$start]=visitPeriod($days);$page=max(1,$page);$state=in_array($state,['filled','unfilled','filtered'],true)?$state:'';
    // Classify stored daily metadata under CURRENT policy, not historical redirect events.
    // Keep successful submissions primary; mixed histories remain unfilled if any daily row qualifies.
    $policy=policyConfig();$allowed='1';
    if($policy['enabled']) {
        $allowed="country='KR'";
        if($policy['korean_only'])$allowed.=" AND language='ko'";
        if($policy['mobile_only'])$allowed.=" AND device='mobile'";
    }
    $stateSql="CASE WHEN SUM(filled)>0 THEN 'filled' WHEN SUM(CASE WHEN (".$allowed.") THEN views ELSE 0 END)=0 THEN 'filtered' ELSE 'unfilled' END";
    $having='SUM(views)>0'.($state!==''?" AND (".$stateSql.")='".$state."'":'');
    $group='SELECT visitor_hash,MAX(ip_masked) ip,MAX(ip_encrypted) ip_encrypted,GROUP_CONCAT(DISTINCT NULLIF(region,\'\')) regions,GROUP_CONCAT(DISTINCT NULLIF(city,\'\')) cities,GROUP_CONCAT(DISTINCT NULLIF(os,\'\')) oses,MIN(first_seen) first_seen,MAX(last_seen) last_seen,SUM(views) views,SUM(filled) filled,'.$stateSql.' state,GROUP_CONCAT(DISTINCT country) countries,GROUP_CONCAT(DISTINCT device) devices,GROUP_CONCAT(DISTINCT browser) browsers,GROUP_CONCAT(DISTINCT source) sources,MAX(is_demo) is_demo FROM visit_stats WHERE day>=? GROUP BY visitor_hash HAVING '.$having;
    $q=db()->prepare('SELECT COUNT(*) FROM ('.$group.')');$q->execute([$start]);$total=(int)$q->fetchColumn();$pages=max(1,(int)ceil($total/20));$page=min($page,$pages);
    $q=db()->prepare($group.' ORDER BY last_seen DESC,visitor_hash LIMIT 20 OFFSET '.(($page-1)*20));$q->execute([$start]);$items=[];
    foreach($q as $row){
        $row['id']=substr($row['visitor_hash'],0,10);$row['ip_complete']=false;
        if($row['ip_encrypted']!=='')try{$full=unseal($row['ip_encrypted'])['ip']??'';if(filter_var($full,FILTER_VALIDATE_IP)){$row['ip']=$full;$row['ip_complete']=true;}}catch(Throwable $e){error_log('VISIT_STATS: IP display unavailable');}
        unset($row['visitor_hash'],$row['ip_encrypted']);
        foreach(['views','filled','is_demo'] as $key)$row[$key]=(int)$row[$key];$items[]=$row;
    }
    return ['ok'=>true,'items'=>$items,'count'=>$total,'page'=>$page,'pages'=>$pages,'summary'=>visitSummary($days)];
}

// One admin user per normalized phone, while keeping original legacy consent/follow-up rows intact.
// Unknown historical IPs remain unknown; only verified new submissions contribute IP/name markers.
function leadGroupedSql(): string {
    return "WITH groups AS (
        SELECT phone_hash,is_demo,COALESCE(MIN(CASE WHEN deleted_at IS NULL THEN id END),MIN(id)) canonical_id,
            SUM(submit_count) grouped_submit_count,MIN(created_at) first_submitted_at,
            MAX(COALESCE(NULLIF(last_submitted_at,''),created_at)) grouped_last_submitted_at
        FROM leads GROUP BY phone_hash,is_demo
    ), ips AS (
        SELECT l.phone_hash,l.is_demo,COUNT(DISTINCT NULLIF(r.ip_hash,'')) submit_ip_count
        FROM leads l JOIN lead_requests r ON r.lead_id=l.id GROUP BY l.phone_hash,l.is_demo
    ), names AS (
        SELECT phone_hash,is_demo,COUNT(DISTINCT name_hash) submit_name_count FROM (
            SELECT phone_hash,is_demo,name_hash FROM leads
            UNION ALL SELECT l.phone_hash,l.is_demo,r.name_hash FROM leads l JOIN lead_requests r ON r.lead_id=l.id WHERE r.name_hash<>''
        ) GROUP BY phone_hash,is_demo
    ) SELECT l.*,g.grouped_submit_count,g.first_submitted_at,g.grouped_last_submitted_at,
        COALESCE(i.submit_ip_count,0) submit_ip_count,COALESCE(n.submit_name_count,1) submit_name_count
        FROM groups g JOIN leads l ON l.id=g.canonical_id
        LEFT JOIN ips i ON i.phone_hash=g.phone_hash AND i.is_demo=g.is_demo
        LEFT JOIN names n ON n.phone_hash=g.phone_hash AND n.is_demo=g.is_demo";
}
function leadForAdmin(array $row): array {
    $p=unseal($row['payload']);$row['name']=$p['name'];$row['phone']=$p['phone'];$row['age']=(int)$p['age'];$row['kakao_id']=(string)($p['kakao_id']??'');
    $row['submit_count']=max(1,(int)$row['grouped_submit_count']);$row['last_submitted_at']=$row['grouped_last_submitted_at'];
    $row['submit_ip_count']=(int)$row['submit_ip_count'];$row['submit_name_count']=(int)$row['submit_name_count'];
    unset($row['payload'],$row['phone_hash'],$row['name_hash'],$row['last4_hash'],$row['request_id'],$row['dedup_key'],$row['grouped_submit_count'],$row['grouped_last_submitted_at']);
    return $row;
}
// Request retries are idempotent, independently of phone-based contact merging.
function acceptedLeadRequest(string $request): ?array {
    $s=db()->prepare('SELECT 1 FROM leads WHERE request_id=? UNION ALL SELECT 1 FROM lead_requests WHERE request_id=? LIMIT 1');
    $s->execute([$request,$request]);$row=$s->fetch();
    return $row===false?null:['ok'=>true,'message'=>'접수가 완료되었습니다.'];
}
function createLead(array $v): array {
    $c = pageConfig(); if (!DEMO && !$c['enabled']) fail('현재 상담 접수가 일시 중지되어 있습니다.', 503);
    if (!validToken((string)($v['token'] ?? ''))) fail('페이지를 새로고침한 후 다시 시도해 주세요.', 403);
    if (!empty($v['company_website'])) fail('요청을 확인할 수 없습니다.', 422);
    $name = trim((string)($v['Name'] ?? '')); $age = filter_var($v['Age'] ?? '', FILTER_VALIDATE_INT); $phone = preg_replace('/[\s-]/', '', (string)($v['Phone2'] ?? ''));
    if (mb_strlen($name) < 1 || mb_strlen($name) > 30 || preg_match('/[<>\x00-\x1f]/u',$name)) fail('이름을 확인해 주세요.', 422);
    if ($age === false || $age < 18 || $age > 99) fail('만 18세 이상만 신청할 수 있습니다.', 422);
    if (!preg_match('/^010[0-9]{8}$/', $phone)) fail('010으로 시작하는 11자리 번호를 입력해 주세요.', 422);
    $kakao=$v['KakaoID']??'';if(!is_string($kakao))fail('카카오 ID를 확인해 주세요.',422);$kakao=trim($kakao);
    if(mb_strlen($kakao)>50||preg_match('/[<>\x00-\x1f\x7f]/u',$kakao))fail('카카오 ID를 50자 이내로 입력해 주세요.',422);
    if (($v['consent'] ?? false) !== true) fail('개인정보 수집·이용 동의가 필요합니다.', 422);
    $symptoms = $v['symptoms'] ?? []; $allowed = ['erection','ejaculation','condition','size','urinary'];
    if (!is_array($symptoms) || array_diff($symptoms,$allowed) || count($symptoms)>5) fail('상담 항목을 확인해 주세요.',422);
    if ($symptoms && ($v['sensitive_consent'] ?? false) !== true) fail('건강 관련 항목에는 별도 동의가 필요합니다.',422);
    $request = (string)($v['request_id'] ?? ''); if (!preg_match('/^[a-zA-Z0-9-]{16,64}$/',$request)) fail('요청 식별자가 올바르지 않습니다.',422);
    if($accepted=acceptedLeadRequest($request))return $accepted;
    $info = clientInfo(); if (!rate('form:' . $info['ip'],10,600)) fail('잠시 후 다시 시도해 주세요.',429);
    $utm = []; foreach (['utm_source','utm_medium','utm_campaign','utm_content','utm_term'] as $key) $utm[$key] = mb_substr(preg_replace('/[\x00-\x1f<>]/u','',(string)($v[$key] ?? '')),0,80);
    $payload = ['name'=>$name,'age'=>$age,'phone'=>$phone,'kakao_id'=>$kakao,'symptoms'=>array_values(array_unique($symptoms)), 'notes'=>'', 'consent'=>true, 'sensitive_consent'=>($v['sensitive_consent']??false)===true, 'consent_version'=>$c['version'], 'retention_days'=>(int)$c['retention'], 'utm'=>$utm];
    $packed=@inet_pton((string)$info['ip']);
    $identity=fingerprint('lead-phone:'.(DEMO?'demo':'production').':'.$phone);
    $ipHash=$packed===false?'':fingerprint('lead-submit-ip:'.inet_ntop($packed));
    $db=db();$timestamp=now();$created=false;
    // Acquire the SQLite write lock before lookup so concurrent submissions cannot split a phone user.
    $db->exec('BEGIN IMMEDIATE');
    try {
        if($accepted=acceptedLeadRequest($request)){$db->exec('COMMIT');return $accepted;}
        $existing=false;
        $s=$db->prepare('SELECT id FROM leads WHERE phone_hash=? AND is_demo=? ORDER BY (dedup_key=?) DESC,(deleted_at IS NOT NULL),id LIMIT 1');$s->execute([fingerprint($phone),DEMO?1:0,$identity]);$existing=$s->fetchColumn();
        if($existing!==false) {
            $id=(int)$existing;
            $q=$db->prepare('SELECT payload FROM leads WHERE id=?');$q->execute([$id]);$contactPayload=(string)$q->fetchColumn();
            if($kakao!==''){$previous=unseal($contactPayload);$previous['kakao_id']=$kakao;$contactPayload=seal($previous);}
            // Preserve original consent/retention, personal details, follow-up status and notes; only non-empty Kakao ID is refreshed.
            // A fresh genuine submit restores an archived contact rather than creating a second copy.
            $db->prepare('UPDATE leads SET dedup_key=?,payload=?,submit_count=submit_count+1,last_submitted_at=?,updated_at=?,deleted_at=NULL WHERE id=?')->execute([$identity,$contactPayload,$timestamp,$timestamp,$id]);
        } else {
            $sql='INSERT INTO leads(request_id,payload,phone_hash,name_hash,last4_hash,source,campaign,country,language,device,browser,is_demo,created_at,updated_at,dedup_key,submit_count,last_submitted_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,?)';
            $db->prepare($sql)->execute([$request,seal($payload),fingerprint($phone),fingerprint($name),fingerprint(substr($phone,-4)),$utm['utm_source']?:'direct',$utm['utm_campaign'],$info['country'],$info['language'],$info['device'],$info['browser'],DEMO?1:0,$timestamp,$timestamp,$identity,$timestamp]);
            $id=(int)$db->lastInsertId();$created=true;
        }
        $db->prepare('INSERT INTO lead_requests(request_id,lead_id,is_new,created_at,ip_hash,name_hash) VALUES (?,?,?,?,?,?)')->execute([$request,$id,$created?1:0,$timestamp,$ipHash,fingerprint($name)]);
        // These count distinct successful submissions; lead/customer totals remain deduplicated.
        recordVisit(true,$info,$utm['utm_source']?:'direct');
        $db->exec('COMMIT');
    } catch(Throwable $e) { $db->exec('ROLLBACK');throw $e; }
    return ['ok'=>true,'message'=>'접수가 완료되었습니다.'];
}
function csrfMeta(): string { startAdmin(); return '<meta name="csrf-token" content="'.h($_SESSION['csrf']).'">'; }
function icon(string $name): string {
    $paths = ['grid'=>'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z','users'=>'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2 M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8 M20 8v6 M17 11h6','edit'=>'M12 20H4V4h12 M14 10l6-6 3 3-6 6-4 1z','globe'=>'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0 M3 12h18 M12 3c5 5 5 13 0 18-5-5-5-13 0-18','eye'=>'M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12 M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0','shield'=>'M12 3l8 3v6c0 5-8 9-8 9s-8-4-8-9V6z M8 12l3 3 5-6','check'=>'M5 12l4 4L19 6','logout'=>'M9 4H4v16h5 M13 8l4 4-4 4 M8 12h13','search'=>'M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16 M17 17l5 5','download'=>'M12 3v12 M7 10l5 5 5-5 M4 17v4h16v-4','phone'=>'M5 3h4l2 5-3 2c2 4 3 5 7 7l2-3 5 2v4c-1 4-8 2-13-3S1 4 5 3','clock'=>'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0 M12 7v5l3 2','plus'=>'M12 4v16 M4 12h16'];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="'.($paths[$name]??$paths['grid']).'"/></svg>';
}
securityHeaders();
db();
