<?php
// 参考页文案直接在本模板修改；显式配置的标题仍优先使用。
$referenceHeadline = "5분 안에 딱딱해지고 18cm 굵어집니다.";
$displayHeadline = $config['headline'] === defaults()['headline'] ? $referenceHeadline : $config['headline'];
$consultTitle = $config['form_title'] === defaults()['form_title'] ? "전문 남성 건강코칭, 온라인 무료상담" : $config['form_title'];
$consultButton = $config['button'] === defaults()['button'] ? "제출 & 가격 확인" : $config['button'];
?>
<!doctype html><html lang="ko"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="description" content="<?=h($config['description'])?>"><meta name="robots" content="<?=$preview||DEMO?'noindex,nofollow':'index,follow'?>"><title><?=h($displayHeadline)?></title><link rel="stylesheet" href="/assets/landing.css?v=<?=filemtime(ROOT.'/public/assets/landing.css')?>"><script defer src="/assets/landing.js?v=<?=filemtime(ROOT.'/public/assets/landing.js')?>"></script></head><body class="landing" data-preview="<?=$preview?'1':'0'?>" data-demo="<?=DEMO?'1':'0'?>">
<?php if($preview||DEMO):?><div class="preview-banner"><?=$preview?'관리자 미리보기 · 이 화면에서는 접수되지 않습니다':'로컬 데모 · 실제 개인정보를 입력하지 마세요'?></div><?php endif;?>
<main class="reference-page">
<!-- 图片暂时使用参考页外链；后续改为 /assets/reference/ 下的本地路径即可。 -->
<section class="reference-gallery" aria-label="상담 안내">
<img class="reference-image" src="https://cdn.daisies.top/images/2026/06/23/1-112202070680928268 (3).gif" alt="" loading="eager" decoding="async" referrerpolicy="no-referrer"><br>
<img class="reference-image" src="https://cdn.daisies.top/images/2026/11/17/11月17日.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"><br><br>
<img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/1-3415820.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"><br><br>
<img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/03(1).jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</section>
<section class="intro detail-tab">
<h1 class="reference-headline" style="text-align: center;"><span style="color: #c00000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b><?=nl2br(h($displayHeadline))?></b></span></span></h1>
<p><img class="reference-image" src="https://cdn.daisies.top/202605061/291553262164.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #ff0000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 13px; text-wrap-mode: wrap;"><b>사이즈가 커서 넣지 못할 수 있으니 과하게 사용하지 마십시오.</b></span></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #555555; font-family: Arial Helvetica sans-serif;"><span style="font-size: 23px; text-wrap-mode: wrap;"><b>병당 60정[회 1정 복용, 5분 전 사용]</b></span></span></p>
<p><img class="reference-image" src="https://cdn.daisies.top/202605061/291554056092.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"><span style="color: #ff0000; font-family: Microsoft Yahei, Helvetica Neue, Helvetica, Arial, serif;"><span style="background-color: #e03e2d;"><b style="font-size: 24px; background-color: #e03e2d;"></b></span><span style="font-size: 24px;"><span style="background-color: #e03e2d;"><b style="color: #ffff00; font-family: Helvetica, Arial, sans-serif;"></b></span><b></b></span></span></p>
</section>
<?php $position='top';require __DIR__.'/consult-form.php';?>
<section class="article-section reference-copy detail-tab" aria-label="상세 안내">
<p><img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/翻译韩国韩语 (3).jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></p>
<p class="reference-statement" style="text-align: center;"><span style="color: #c00000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>먹기 전에 아내가 너무 작게 웃었습니다.</b></span></span></p>
<p><img class="reference-image" src="https://cdn.daisies.top/202605061/291555322500.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; text-align: center;"><span style="color: #c00000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>그거 먹고 아내가 무서워 죽겠어요.</b></span></span></p>
<p><img class="reference-image" src="https://cdn.daisies.top/202605061/291557549200.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></p>
<p class="reference-statement" style="text-align: center;"><span style="color: #c00000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>음경이 굵어지고 단단해지며 아내의 사랑액이 뿜어져 나옵니다.</b></span></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; text-align: center;"><span style="color: #000000; background-color: #3598db;"><span style="color: #ffff00; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px; background-color: #3598db;"><b>즉각적인 발기 전방위 강화</b></span></span></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; text-align: center;"><span style="color: #000000; background-color: #3598db;"><span style="color: #ffff00; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px; background-color: #3598db;"><b>[나이와 체질에 상관없이 사후 부작용 없음]</b></span></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291558582101.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291559062570.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><strong><span style="margin: 0px; text-wrap-mode: wrap; font-size: 24px; color: rgb(255 0 0);"><img class="reference-image" src="https://cdn.daisies.top/202605061/291559508102.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></p>
<p class="reference-statement" style="text-align: center;"><img class="reference-image" src="https://cdn1.daisies.top/202605162/17-95711706856030220.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"><span style="text-align: -webkit-match-parent; font-size: 24px;"><span style="color: #4f81bd; font-family: Arial Helvetica sans-serif;"><b>점점 더 많은 사람들이, 점점 더 많은 사람들이, 아내는 곧 울음을 터뜨릴 것입니다.</b></span></span></p>
<p><strong><span style="background-color: rgb(255 255 255); color: rgb(79 129 189); font-family: Arial Helvetica sans-serif; font-size: 24px; text-align: center;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291600541950.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></p>
<p class="reference-statement" style="text-align: center;"><span style="color: #4f81bd; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>강해지고 나면 아내가 떨립니다.</b></span></span></p>
<p><strong><span style="background-color: rgb(255 255 255); color: rgb(79 129 189); font-family: Arial Helvetica sans-serif; font-size: 24px; text-align: center;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291601083546.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></p>
<p class="reference-statement" style="text-align: center;"><span style="color: #3598db; font-size: 24px;"><strong>1정 5분 이내에 바로 발기가 됩니다.</strong></span></p>
<p style="text-align: center;"><strong><span style="background-color: rgb(255 255 255); color: rgb(79 129 189); font-family: Arial Helvetica sans-serif; font-size: 24px; text-align: center;"><img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/翻译韩国韩语19.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #555555; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>영신독가의 빠른 흡수 완화 기술이다.</b></span></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #555555; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>72시간 이내에 5분 동안 빠르게 흡수됩니다.</b></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><strong><span style="margin: 0px; font-size: 24px;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291602488468.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #ff0000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>72시간 이내에 언제든지 발기가 가능합니다.</b></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><strong><span style="margin: 0px; font-size: 24px;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291603088130.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #0070c0; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>작별 인사를 한 번 하고 저녁에만 일곱 번 합니다.수천 건의 임상실험 인증을 거쳤습니다.</b></span></span><span style="text-align: -webkit-match-parent; font-size: 24px;"><span style="color: #0070c0; font-family: Arial Helvetica sans-serif;"><b></b></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><strong><span style="margin: 0px; font-size: 24px;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291603257818.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #3598db; background-color: #3598db;"><span style="color: #ffff00; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px; background-color: #3598db;"><b>수천 건의 임상실험 인증을 거쳤습니다.</b></span></span></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="margin: 0px; font-size: 24px;"><span style="color: #555555; font-family: &#x27;Arial Helvetica sans-serif&#x27;; font-size: 24px; text-wrap-mode: wrap;"><b><img class="reference-image" src="https://cdn1.daisies.top/202605162/3-95705849191727116.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></b></span><span style="text-align: -webkit-match-parent; font-size: 24px;"><span style="color: #c00000; font-family: Arial Helvetica sans-serif;"><b>3분 느낌, 5분 굵어짐.</b></span></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><strong><span style="margin: 0px; font-size: 24px;"><span style="margin: 0px; font-family: Arial Helvetica sans-serif; font-size: 24px; text-align: center; text-wrap-mode: wrap; background-color: rgb(255 255 255); color: rgb(192 0 0);"><img class="reference-image" src="https://cdn.daisies.top/202605061/291604007243.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></span></strong></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><strong><span style="margin: 0px; font-size: 24px;"><span style="margin: 0px; font-family: Arial Helvetica sans-serif; font-size: 24px; text-align: center; text-wrap-mode: wrap; background-color: rgb(255 255 255); color: rgb(192 0 0);"><img class="reference-image" src="https://cdn1.daisies.top/202605162/5(1)-180655464831254540.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></span></strong></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #c00000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>20센티 굵기의 2차 성장</b></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><strong><span style="margin: 0px; font-family: Arial Helvetica sans-serif; font-size: 24px; text-align: center; text-wrap-mode: wrap; background-color: rgb(255 255 255); color: rgb(192 0 0);"><img class="reference-image" src="https://cdn.daisies.top/202605061/291604417012.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #c00000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>매번 최후에 도달하며, 사정 후 즉시 다시 발기합니다.</b></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><span style="margin: 0px; text-wrap-mode: wrap; font-size: 24px; color: rgb(255 0 0);"><img class="reference-image" src="https://cdn.daisies.top/202605061/291605121440.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="background-color: #3598db;"><span style="color: #ffff00; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px; text-wrap-mode: wrap; background-color: #3598db;"><b>이것은 황금 배합법의 특허입니다.</b></span></span></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #ff0000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 17px; text-wrap-mode: wrap;"><b>[그린건강은 다른 호르몬이 없는 약물 연합사용]</b></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><span style="margin: 0px; text-wrap-mode: wrap; font-size: 24px; color: rgb(255 0 0);"><img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/翻译韩国韩语 2.jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="margin: 0px; font-size: 24px; color: rgb(192 0 0);"><span style="color: #c00000; font-family: &#x27;Arial Helvetica sans-serif&#x27;; font-size: 12px; text-wrap-mode: wrap;"><span style="font-size: 24px;"><b></b></span></span><span style="color: #c00000; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b><span style="color: #3598db;">부작용 없이 <br>85세에도 18cm까지 회복됩니다.</span></b></span></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><span style="margin: 0px; text-wrap-mode: wrap; font-size: 24px; color: rgb(255 0 0);"><img class="reference-image" src="https://cdn.daisies.top/202605061/291606295833.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></p>
<p class="reference-statement" style="text-align: center;"><span style="color: #548dd4; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px; text-wrap-mode: wrap;"><b>지연 시간은 60분입니다.</b></span></span></p>
<p class="reference-statement" style="text-align: center;"><span style="background-color: #ffffff; color: #e03e2d;"><span style="color: #548dd4; font-family: Arial Helvetica sans-serif;"><span style="font-size: 17px; text-wrap-mode: wrap; background-color: #ffffff;"><b>여자들의 사랑이 폭발할 정도로 격정적인 장기전</b></span></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><span style="color: rgb(192 0 0);"><strong><span style="margin: 0px; text-wrap-mode: wrap; font-size: 24px;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291607482023.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #3598db; background-color: #3598db;"><span style="color: #ffff00; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px; background-color: #3598db;"><b>4대 축 전면 강화</b></span></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><span style="color: rgb(192 0 0);"><strong><span style="margin: 0px; text-wrap-mode: wrap; font-size: 24px;"><img class="reference-image" src="https://cdn.daisies.top/images/2026/12/10/01(1).jpg" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #548dd4; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>하룻밤 사이에 음경의 전방위적인 강화가 가능하므로 걱정할 필요가 없습니다.</b></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><span style="color: rgb(192 0 0);"><strong><span style="margin: 0px; text-wrap-mode: wrap; font-size: 24px;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291608224652.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></span></p>
<p class="reference-statement" style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255); text-align: center;"><span style="color: #548dd4; font-family: Arial Helvetica sans-serif;"><span style="font-size: 24px;"><b>구멍이 꽉 찰 것 같다는 아내의 칭찬.</b></span></span></p>
<p style="margin-top: 0px; margin-bottom: 0px; padding: 0px; color: rgb(85 85 85); font-family: Arial Helvetica sans-serif; font-size: 12px; text-wrap-mode: wrap; background-color: rgb(255 255 255);"><span style="color: rgb(192 0 0);"><strong><span style="margin: 0px; text-wrap-mode: wrap; font-size: 24px;"><img class="reference-image" src="https://cdn.daisies.top/202605061/291608422796.gif" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer"></span></strong></span></p>
</section>
<!-- 静态参考评论：保留原文供后续编辑，不接入原站追踪、提交或翻译脚本。 -->
<section id="commentContainer" class="reference-comments" aria-labelledby="comments-title">
<h2 id="comments-title" class="reference-comments__title">참고 댓글<br><br></h2><br>
<div class="reference-comments__list">
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/a4d8c50f-9cb7-4480-941d-88b0f18c666b-96550621309566988.jpg" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">진*봉</h3>
</header>
<p class="reference-comment__text">있어요 있어요. 며칠 전 장거리 연애를 하던 여자친구와 호텔에 묵었는데、얘를 깜짝 놀라게 했어요。 약을 먹었다고 말하기는 겁나는데 2차 발육고 됐다고 해서 효과і 계속 어졌으면 좋겠고 앞으로 Been으면 좋겠어요。</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/0dcc9b6ebe7595dfbd30c25c4f28522d_1700620319636878741-96594625531215884.jpg" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/0dcc9b6ebe7595dfbd30c25c4f28522d_1700620319636878741-96594625531215884.jpg" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">1 시간 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cube.elemecdn.com/9/c2/f0ee8a3c7c9638a54940382568c9dpng.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">박*천</h3>
</header>
<p class="reference-comment__text">섹스 전에 한 알을 먹었는데 10초 정도 지났고 효력 Been 발생했습니다。 쓰기 되게 좋네요, 완전 호평</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link reference-comment__image-link--unavailable" href="https://cdn1.daisies.top/202605162/企业微信截图_20240814151513-96594644254588940.png" target="_blank" rel="noopener noreferrer" data-unavailable="1" aria-label="원본 이미지 주소 · 이미지 교체 필요">
<span class="reference-comment__image-placeholder">원본 이미지를 불러올 수 없습니다.<small>이미지 교체 필요</small></span>
</a>
</div>
<p class="reference-comment__time">1 시간 전</p>
</article><br><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/2-96594982248382476.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">변*영</h3>
</header>
<p class="reference-comment__text">알약 Been 크지 않아서 데기트하러 나갈 때 몰래 한 알 操作系统친구도 발견하지 못했습니다。 마음에 들고 아주 좋어요。</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/企业微信截图_1723700799853-96720329627402252.png" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/企业微信截图_1723700799853-96720329627402252.png" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">1 시간 전</p>
</article><br><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/19-96594998589390860.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">위*란</h3>
</header>
<p class="reference-comment__text">알약은 아주 작아서 그냥 삼켜도 문제없으니 물을 마실 필요 없어요。 하지만 효과는 강력하고 상쾌하거든요！</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/企业微信截图_20240814152005-96594698394664972.png" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/企业微信截图_20240814152005-96594698394664972.png" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">1 시간 전</p>
</article><br><br><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/16-96595013403672588.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">박*우</h3>
</header>
<p class="reference-comment__text">차 채팅방에서 봤는데, 정말 효과적네요。 53인데 먹어도 발기되는 게 신기해요。</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/ea85eb5a486d56dcc9a32c322374375e_1697097329829424500-96594732553076748.jpg" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/ea85eb5a486d56dcc9a32c322374375e_1697097329829424500-96594732553076748.jpg" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">6 시간 전</p>
</article><br><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/9-96595027949518860.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">김*수</h3>
</header>
<p class="reference-comment__text">오랜만에 성생활도 시원시원하게 하고 너무 좋아요。</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/a42cf9afc794019299b2c856c518ac32_1697097333044842900-96594748072001548.jpg" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/a42cf9afc794019299b2c856c518ac32_1697097333044842900-96594748072001548.jpg" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">10 시간 전</p>
</article><br><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cube.elemecdn.com/9/c2/f0ee8a3c7c9638a54940382568c9dpng.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">성*진</h3>
</header>
<p class="reference-comment__text">请注意，请注意以下事项：</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/8f335ee7bfd847ecbd8841e70e4c5024-96594761946759180.png" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/8f335ee7bfd847ecbd8841e70e4c5024-96594761946759180.png" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">1 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/13-96595044189863948.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">윤*준</h3>
</header>
<p class="reference-comment__text">쩔어, 진짜 대박다. 반응і 매우 빨라서 특히 경도і 많강해졌고 시간 Been 현저히 증і하였는데 대상은 만족스러워요。</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/e294a7c3396635a5ec2f8edda34e1f8f-96594780770795532.jpg" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/e294a7c3396635a5ec2f8edda34e1f8f-96594780770795532.jpg" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">1 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/8-96595059188695052.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">양*나</h3>
</header>
<p class="reference-comment__text">복용 후 효과操作系统 뚜렷해졌고 시간과 경도操作系统향상되었습니다。 여보는 나의 활약에 매우 만족합니다。</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link reference-comment__image-link--unavailable" href="https://cdn1.daisies.top/202605162/f4b48084b6a24fb69fc78cc88c8c57ad (1)-96594794075127820.jpg" target="_blank" rel="noopener noreferrer" data-unavailable="1" aria-label="원본 이미지 주소 · 이미지 교체 필요">
<span class="reference-comment__image-placeholder">원본 이미지를 불러올 수 없습니다.<small>이미지 교체 필요</small></span>
</a>
</div>
<p class="reference-comment__time">1 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cube.elemecdn.com/9/c2/f0ee8a3c7c9638a54940382568c9dpng.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">남*숙</h3>
</header>
<p class="reference-comment__text">경도і 높아졌고 허리 힘і 더 세졌어요！ 한 10대 젊고 여보랑 섹스할 때도 되게 자신감 넘치고 만족스러웠어요。</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/img_13-96594808352538636.png" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/img_13-96594808352538636.png" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">1 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/14-96595077962399756.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">정*현</h3>
</header>
<p class="reference-comment__text">매우 좋은 섹스를 돕는 제품, 중년인들의 좋은 동반자, 생활을 더욱 조화롭게 하고,请注意，请注意以下事项：</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/u=649308882,1803887219&amp;fm=253&amp;fmt=auto&amp;app=138&amp;f=JPEG-96594830062256140.jpg" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/u=649308882,1803887219&amp;fm=253&amp;fmt=auto&amp;app=138&amp;f=JPEG-96594830062256140.jpg" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">1 일 전</p>
</article><br><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cube.elemecdn.com/9/c2/f0ee8a3c7c9638a54940382568c9dpng.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">김*웅</h3>
</header>
<p class="reference-comment__text">좋다좋다, 좋다좋다, 좋다좋다.请注意，请注意以下事项： 정신도 좋았고 낮에 출근해도 피곤하지 않았어요。 조아</p>
<p class="reference-comment__time">1 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/1-96595089421238284.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">오*렬</h3>
</header>
<p class="reference-comment__text">알약을 받았는데 물류і 되게 빨랐습니다。 1알을 먹었는데 3분 후에야 그 자식右 딱딱해지기 시작했습니다。关闭 30 秒后，将关闭。</p>
<p class="reference-comment__time">1 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cube.elemecdn.com/9/c2/f0ee8a3c7c9638a54940382568c9dpng.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">나*희</h3>
</header>
<p class="reference-comment__text">请注意，请注意以下事项： 경도는 막대기로 단단하고 시간많걸어지고, 여러 і지 자세를 마음대로 바꾸니까请注意。</p>
<p class="reference-comment__time">2 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cube.elemecdn.com/9/c2/f0ee8a3c7c9638a54940382568c9dpng.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">남*현</h3>
</header>
<p class="reference-comment__text">정품인데 효과는 있습니다。 저는 1알만 먹으면 아내의 자극에 철처럼 단단해지고 운동도 더 잘 됩니다。</p>
<p class="reference-comment__time">2 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/4-96595106752102412.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">주땡맘</h3>
</header>
<p class="reference-comment__text">복용 후 얼마 지나지 않아 그 자식은 곧 굳어질 수 있습니다。 발기 후의 경도도 역시 막대기로 단단합니다。 쓰고 나면 부부 생활 Been 화목해져요。</p>
<p class="reference-comment__time">2 일 전</p>
</article><br><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cube.elemecdn.com/9/c2/f0ee8a3c7c9638a54940382568c9dpng.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">박*영</h3>
</header>
<p class="reference-comment__text">복용해보니 효과і 매우 좋고 경도져 부부생활도 원만해져서 부부생활을 할 때마다 튼튼합니다。</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/2ca3de0decca47f18a68162224cbaff1~tplv-tt-large-96594886937018380.jpg" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/2ca3de0decca47f18a68162224cbaff1~tplv-tt-large-96594886937018380.jpg" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">2 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/5-96595129552338956.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">정*항</h3>
</header>
<p class="reference-comment__text">약을 먹은 지 사흘і 지났는데, 아내와 성생활을 하는데도 뻣뻣합니다。 40분을 했는데, 아내참을 수 없을 정도로 효과좋았습니다.</p>
<div class="reference-comment__images">
<a class="reference-comment__image-link" href="https://cdn1.daisies.top/202605162/4c7c6f609516bf60a96ffd777dfb07f8_1700620319789456567-96594900358791180.jpg" target="_blank" rel="noopener noreferrer" aria-label="댓글 사진 크게 보기">
<img class="reference-comment__photo" src="https://cdn1.daisies.top/202605162/4c7c6f609516bf60a96ffd777dfb07f8_1700620319789456567-96594900358791180.jpg" alt="댓글 첨부 이미지" loading="lazy" decoding="async" referrerpolicy="no-referrer">
</a>
</div>
<p class="reference-comment__time">2 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cdn1.daisies.top/202605162/20-96595146027565068.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">최*훈</h3>
</header>
<p class="reference-comment__text">请注意，请注意以下事项：请注意，请注意以下事项。</p>
<p class="reference-comment__time">2 일 전</p>
</article><br>
<article class="reference-comment">
<header class="reference-comment__header">
<img class="reference-comment__avatar" src="https://cube.elemecdn.com/9/c2/f0ee8a3c7c9638a54940382568c9dpng.png" width="50" height="50" alt="" loading="lazy" decoding="async" referrerpolicy="no-referrer">
<h3 class="reference-comment__name">우*현</h3>
</header>
<p class="reference-comment__text">먹고 나면 한 번에 30~40분 정도 버틸 수 있고, 경도도 처음부터 끝까지 잘 유지된 상태라 그나마 만족스러워요。</p>
<p class="reference-comment__time">2 일 전</p>
</article><br><br><br>
</div>
</section>
</main>
<div class="mobile-cta"><span>남성 건강 상담 안내</span><a href="#top-consult">상담 요청</a></div>
<dialog id="privacy-dialog"><div class="privacy-head"><h2>개인정보 수집·이용 안내</h2><button id="close-privacy" aria-label="닫기">×</button></div><p><strong>운영 주체</strong> <?=h($config['operator']?:'미설정 — 실제 광고 집행 전 입력 필요')?></p><p><strong>목적</strong> 상담 요청 접수 및 연락</p><p><strong>필수 항목</strong> 이름, 만 나이, 휴대폰 번호</p><p><strong>선택 항목</strong> 별도 동의한 건강 관련 상담 항목</p><p><strong>보관 기간</strong> 접수일로부터 <?=h($config['retention'])?>일 이내. 철회 요청 시 확인 후 삭제합니다.</p><p><strong>동의 거부</strong> 필수 항목 동의를 거부하면 연락을 통한 상담 접수는 제한됩니다. 선택 항목에 동의하지 않아도 일반 상담을 요청할 수 있습니다.</p><p><strong>열람·정정·삭제·철회 문의</strong> <?=h($config['contact']?:'연락처 설정 필요')?></p><p>본 안내는 초안입니다. 실제 운영, 위탁·제3자 제공·국외 이전 여부에 맞게 검토한 후 공개해야 합니다.</p></dialog></body></html>
