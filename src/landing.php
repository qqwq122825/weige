<?php
// 参考页文案直接在本模板修改；显式配置的标题仍优先使用。
$referenceHeadline = "5분 안에 딱딱해지고 18cm 굵어집니다.";
$displayHeadline = $config['headline'] === defaults()['headline'] ? $referenceHeadline : $config['headline'];
$consultTitle = $config['form_title'] === defaults()['form_title'] ? "전문 남성 건강코칭, 온라인 무료상담" : $config['form_title'];
$consultButton = $config['button'] === defaults()['button'] ? "제출 & 가격 확인" : $config['button'];
?>
<!doctype html><html lang="ko"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="<?=h($config['description'])?>"><meta name="robots" content="<?=$preview||DEMO?'noindex,nofollow':'index,follow'?>"><title><?=h($config['brand'])?> · 남성 건강 상담</title><link rel="stylesheet" href="/assets/landing.css?v=<?=filemtime(ROOT.'/public/assets/landing.css')?>"><script defer src="/assets/landing.js?v=<?=filemtime(ROOT.'/public/assets/landing.js')?>"></script></head><body class="landing" data-preview="<?=$preview?'1':'0'?>" data-demo="<?=DEMO?'1':'0'?>">
<?php if($preview||DEMO):?><div class="preview-banner"><?=$preview?'관리자 미리보기 · 이 화면에서는 접수되지 않습니다':'로컬 데모 · 실제 개인정보를 입력하지 마세요'?></div><?php endif;?>
<main class="reference-page">
<header class="page-header"><a href="#"><?=h($config['brand'])?></a><span>남성 건강 상담 안내 · 만 18세 이상</span></header>
<!-- 图片暂时使用参考页外链；后续改为 /assets/reference/ 下的本地路径即可。 -->
<section class="reference-gallery" aria-label="상담 안내">
<img class="reference-image" src="https://cdn.daisies.top/images/2026/06/23/1-112202070680928268 (3).gif" alt="" loading="eager" decoding="async" referrerpolicy="no-referrer">
<img class="reference-image" src="https://cdn.daisies.top/images/2026/11/17/11月17日.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/1-3415820.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/03(1).jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</section>
<section class="intro">
<h1><?=nl2br(h($displayHeadline))?></h1>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291553262164.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--red reference-statement--warning">사이즈가 커서 넣지 못할 수 있으니 과하게 사용하지 마십시오.</p>
<p class="reference-statement">병당 60정[회 1정 복용, 5분 전 사용]</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291554056092.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</section>
<?php $position='top';require __DIR__.'/consult-form.php';?>
<!-- 正文按参考源码顺序排列；不复制下方第二份表单、评论及第三方脚本。 -->
<section class="article-section reference-copy" aria-label="상세 안내">
<img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/翻译韩国韩语 (3).jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--red">먹기 전에 아내가 너무 작게 웃었습니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291555322500.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--red">그거 먹고 아내가 무서워 죽겠어요.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291557549200.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--red">음경이 굵어지고 단단해지며 아내의 사랑액이 뿜어져 나옵니다.</p>
<p class="reference-statement reference-statement--highlight">즉각적인 발기 전방위 강화</p>
<p class="reference-statement reference-statement--highlight">[나이와 체질에 상관없이 사후 부작용 없음]</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291558582101.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<img class="reference-image" src="https://cdn.daisies.top/202605061/291559062570.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<img class="reference-image" src="https://cdn.daisies.top/202605061/291559508102.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<img class="reference-image" src="https://cdn1.daisies.top/202605162/17-95711706856030220.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--blue">점점 더 많은 사람들이, 점점 더 많은 사람들이, 아내는 곧 울음을 터뜨릴 것입니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291600541950.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--blue">강해지고 나면 아내가 떨립니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291601083546.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--blue">1정 5분 이내에 바로 발기가 됩니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/翻译韩国韩语19.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement">영신독가의 빠른 흡수 완화 기술이다.</p>
<p class="reference-statement">72시간 이내에 5분 동안 빠르게 흡수됩니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291602488468.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--red">72시간 이내에 언제든지 발기가 가능합니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291603088130.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--blue">작별 인사를 한 번 하고 저녁에만 일곱 번 합니다.수천 건의 임상실험 인증을 거쳤습니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291603257818.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--highlight">수천 건의 임상실험 인증을 거쳤습니다.</p>
<img class="reference-image" src="https://cdn1.daisies.top/202605162/3-95705849191727116.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--red">3분 느낌, 5분 굵어짐.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291604007243.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<img class="reference-image" src="https://cdn1.daisies.top/202605162/5(1)-180655464831254540.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--red">20센티 굵기의 2차 성장</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291604417012.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--red">매번 최후에 도달하며, 사정 후 즉시 다시 발기합니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291605121440.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--highlight">이것은 황금 배합법의 특허입니다.</p>
<p class="reference-statement reference-statement--red">[그린건강은 다른 호르몬이 없는 약물 연합사용]</p>
<img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/翻译韩国韩语 2.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--blue"><br>부작용 없이 <br>85세에도 18cm까지 회복됩니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291606295833.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--blue">지연 시간은 60분입니다.</p>
<p class="reference-statement reference-statement--blue">여자들의 사랑이 폭발할 정도로 격정적인 장기전</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291607482023.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--highlight">4대 축 전면 강화</p>
<img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/01(1).jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--blue">하룻밤 사이에 음경의 전방위적인 강화가 가능하므로 걱정할 필요가 없습니다.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291608224652.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<p class="reference-statement reference-statement--blue">구멍이 꽉 찰 것 같다는 아내의 칭찬.</p>
<img class="reference-image" src="https://cdn.daisies.top/202605061/291608422796.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</section>
<footer class="site-footer"><strong><?=h($config['brand'])?></strong><p>운영 주체: <?=h($config['operator']?:'미설정 · 실제 운영 전 입력 필요')?></p><p>개인정보 문의: <?=h($config['contact']?:'미설정')?></p><p>본 페이지는 의료기관 또는 의료인의 자격을 표시하거나 보장하지 않습니다.</p><button class="privacy-link" data-open-privacy>개인정보 수집·이용 안내</button></footer></main>
<div class="mobile-cta"><span>남성 건강 상담 안내</span><a href="#top-consult">상담 요청</a></div>
<dialog id="privacy-dialog"><div class="privacy-head"><h2>개인정보 수집·이용 안내</h2><button id="close-privacy" aria-label="닫기">×</button></div><p><strong>운영 주체</strong> <?=h($config['operator']?:'미설정 — 실제 광고 집행 전 입력 필요')?></p><p><strong>목적</strong> 상담 요청 접수 및 연락</p><p><strong>필수 항목</strong> 이름, 만 나이, 휴대폰 번호</p><p><strong>선택 항목</strong> 별도 동의한 건강 관련 상담 항목</p><p><strong>보관 기간</strong> 접수일로부터 <?=h($config['retention'])?>일 이내. 철회 요청 시 확인 후 삭제합니다.</p><p><strong>동의 거부</strong> 필수 항목 동의를 거부하면 연락을 통한 상담 접수는 제한됩니다. 선택 항목에 동의하지 않아도 일반 상담을 요청할 수 있습니다.</p><p><strong>열람·정정·삭제·철회 문의</strong> <?=h($config['contact']?:'연락처 설정 필요')?></p><p>본 안내는 초안입니다. 실제 운영, 위탁·제3자 제공·국외 이전 여부에 맞게 검토한 후 공개해야 합니다.</p></dialog></body></html>
