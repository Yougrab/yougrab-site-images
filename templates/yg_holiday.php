<?php
if (!function_exists('yhd_phase')) {
  function yhd_phase() {
    static $ph = null;
    if ($ph !== null) return $ph;
    if (is_file(dirname(__FILE__) . '/yg_holiday.off')) return $ph = '';
    $ok = array('xmasA', 'xmasB', 'ny', 'cnyA', 'cnyB', 'cnyAfter', 'off');
    if (isset($_GET['yhd']) && in_array($_GET['yhd'], $ok, true)) return $ph = ($_GET['yhd'] === 'off' ? '' : $_GET['yhd']);
    $d = new DateTime('now', new DateTimeZone('Pacific/Auckland'));
    $t = $d->format('Y-m-d');
    if ($t <= '2026-12-16') return $ph = 'xmasA';
    if ($t <= '2026-12-25') return $ph = 'xmasB';
    if ($t <= '2026-12-31') return $ph = 'ny';
    if ($t <= '2027-01-19') return $ph = 'cnyA';
    if ($t <= '2027-02-05') return $ph = 'cnyB';
    if ($t <= '2027-02-20') return $ph = 'cnyAfter';
    return $ph = '';
  }
  function yhd_cfg() {
    $c = array(
      'xmasA'    => array('d' => '2026-xmas', 'ban' => 'banner-a-gift-box.jpg',        'alt' => '圣诞送礼精选', 'to' => '2026-12-25', 'ev' => '圣诞节', 'wish' => '纽团网祝您圣诞快乐'),
      'xmasB'    => array('d' => '2026-xmas', 'ban' => 'banner-b-winter-night.jpg',    'alt' => '圣诞送礼精选', 'to' => '2026-12-25', 'ev' => '圣诞节', 'wish' => '纽团网祝您圣诞快乐'),
      'ny'       => array('d' => '2026-xmas', 'ban' => '',                             'alt' => '',           'to' => '2027-01-01', 'ev' => '元旦',   'wish' => '纽团网祝您新年快乐'),
      'cnyA'     => array('d' => '2027-cny',  'ban' => 'banner-a-new-year-goods.jpg',  'alt' => '春节年货精选', 'to' => '2027-02-06', 'ev' => '春节',   'wish' => '纽团网祝您新春快乐'),
      'cnyB'     => array('d' => '2027-cny',  'ban' => 'banner-b-reunion-dinner.jpg',  'alt' => '团圆年夜饭',   'to' => '2027-02-06', 'ev' => '春节',   'wish' => '纽团网祝您新春快乐'),
      'cnyAfter' => array('d' => '2027-cny',  'ban' => 'banner-b-reunion-dinner.jpg',  'alt' => '团圆年夜饭',   'to' => '',           'ev' => '春节',   'wish' => '丁未羊年 · 纽团网给您拜年'),
    );
    $p = yhd_phase();
    return isset($c[$p]) ? $c[$p] : null;
  }
}
$yhd = yhd_cfg();
if ($yhd && isset($yhd_part)) {
  $yhd_x = ($yhd['d'] === '2026-xmas');
  $yhd_img = '/image/catalog/holiday/' . $yhd['d'] . '/';
  $yhd_link = 'https://www.yougrab.co.nz/index.php?route=product/category&path=65';

  if ($yhd_part === 'head' && isset($banners) && is_array($banners) && isset($module) && (int)$module === 0 && (!isset($_GET['route']) || $_GET['route'] === '' || $_GET['route'] === 'common/home')) {
    // 首屏大图：插在轮播第 1 张，其余不动
    if ($yhd['ban'] !== '') {
      array_unshift($banners, array('title' => $yhd['alt'], 'link' => $yhd_link, 'image' => $yhd_img . $yhd['ban']));
    }
    // 倒计时条文字（新西兰日期）
    $yhd_now = new DateTime('now', new DateTimeZone('Pacific/Auckland'));
    $yhd_today = new DateTime($yhd_now->format('Y-m-d'), new DateTimeZone('Pacific/Auckland'));
    if ($yhd['to'] !== '') {
      $yhd_to = new DateTime($yhd['to'], new DateTimeZone('Pacific/Auckland'));
      $yhd_days = (int) round(($yhd_to->format('U') - $yhd_today->format('U')) / 86400);
      $yhd_txt = $yhd_days > 0 ? '距' . $yhd['ev'] . '还有<b>' . $yhd_days . '</b>天' : '今天是' . $yhd['ev'];
    } else {
      $yhd_txt = '新春快乐';
    }
    $yhd_c1 = $yhd_x ? '#203E30' : '#72212E';
?>
<style id="yhd-css">
.yhd-bar{display:flex;align-items:center;justify-content:center;position:relative;height:46px;margin:0 0 16px;border-radius:12px;background:<?php echo $yhd_c1; ?>;border:1.5px solid #C5A262;color:#FFF0C9;font-size:17px;letter-spacing:1px;box-shadow:0 3px 10px rgba(0,0,0,.12)}
.yhd-bar img{position:absolute;top:50%;width:38px!important;height:38px!important;margin-top:-19px;max-width:none!important}
.yhd-bar .l{left:14px}.yhd-bar .r{right:14px}
.yhd-bar b{display:inline-block;min-width:40px;padding:0 8px;margin:0 4px;border-radius:7px;background:#C5A262;color:<?php echo $yhd_c1; ?>;font-size:21px;line-height:30px;text-align:center}
.yhd-bar .w{color:#e9cf96;margin-left:8px}
.yhd-logo{position:absolute!important;left:-16px;top:-14px;width:40px!important;height:34px!important;max-width:none!important;pointer-events:none;z-index:6;transform:rotate(-14deg)}
.yhd-cap{position:absolute!important;width:24px!important;height:21px!important;max-width:none!important;pointer-events:none;z-index:2;transform:rotate(12deg)}
.yhd-ti{display:inline-block!important;width:28px!important;height:28px!important;max-width:none!important;vertical-align:-6px;margin-right:4px}
.yhd-side{position:fixed;z-index:1;pointer-events:none;--g:calc((100vw - 1290px) / 2)}
.yhd-tree{bottom:14px;--w:min(280px, calc(var(--g) - 28px), calc(72vh * .56));width:var(--w);aspect-ratio:560/1000}
.yhd-tree.l{left:calc((var(--g) - var(--w)) / 2)}.yhd-tree.r{right:calc((var(--g) - var(--w)) / 2);transform:scaleX(-1)}
.yhd-side img{width:100%!important;height:100%!important;max-width:none!important;display:block}
.yhd-tree i{position:absolute;width:3.2%;aspect-ratio:1;margin:-1.6% 0 0 -1.6%;border-radius:50%;background:radial-gradient(circle,#fffbe8 0 30%,#ffd76a 55%,rgba(255,200,80,0) 72%);box-shadow:0 0 6px 2px rgba(255,214,110,.75);animation:yhdTw 2.2s ease-in-out infinite}
@keyframes yhdTw{0%,100%{opacity:1;transform:scale(1)}50%{opacity:.15;transform:scale(.6)}}
.yhd-lan{top:60px;--w:min(120px, calc(var(--g) - 28px), calc(72vh * .24));width:var(--w);aspect-ratio:240/1000;transform-origin:50% 0;animation:yhdSw 4.5s ease-in-out infinite alternate}
.yhd-lan.l{left:calc((var(--g) - var(--w)) / 2)}.yhd-lan.r{right:calc((var(--g) - var(--w)) / 2);animation-delay:-2.2s}
.yhd-lan img{animation:yhdGl 3s ease-in-out infinite alternate}
@keyframes yhdSw{from{transform:rotate(-2.5deg)}to{transform:rotate(2.5deg)}}
@keyframes yhdGl{from{filter:drop-shadow(0 0 4px rgba(255,80,50,.25))}to{filter:drop-shadow(0 0 14px rgba(255,110,60,.7))}}
@media (max-width:1509px){.yhd-side{display:none}}
@media (max-width:767px){.yhd-bar{height:38px;margin:0 0 10px;font-size:13px;border-radius:10px}.yhd-bar b{font-size:16px;min-width:30px;line-height:24px;margin:0 3px}.yhd-bar img{width:28px!important;height:28px!important;margin-top:-14px}.yhd-bar .l{left:8px}.yhd-bar .r{right:8px}.yhd-bar .w{display:none}.yhd-logo{left:-4px;top:-13px;width:30px!important;height:26px!important}.yhd-ti{width:24px!important;height:24px!important}}
</style>
<div class="yhd-bar"><img class="l" src="<?php echo $yhd_img; ?>countdown-left.png" alt=""><span><?php echo $yhd_txt; ?><span class="w">· <?php echo $yhd['wish']; ?></span></span><img class="r" src="<?php echo $yhd_img; ?>countdown-right.png" alt=""></div>
<script>
(function(){
  if (window.__yhdRun) return;
  var IMG = '<?php echo $yhd_img; ?>', X = <?php echo $yhd_x ? 'true' : 'false'; ?>;
  function mk(cls, src){ var i = document.createElement('img'); i.className = cls; i.src = IMG + src; i.alt = ''; return i; }
  function logo(){ var l = document.getElementById('logo'); if (l && !l.querySelector('.yhd-logo')) { l.style.position = 'relative'; l.appendChild(mk('yhd-logo', 'logo-ornament.png')); } }
  function caps(){
    if (!X) return;
    var as = document.querySelectorAll('#home-top-center a');
    for (var n = 0; n < as.length; n++) {
      var a = as[n], s = a.querySelector('svg'); if (!s) continue;
      var r = s.getBoundingClientRect(); var c = a.querySelector('.yhd-cap');
      if (!r.width) { if (c) c.style.display = 'none'; continue; }
      if (!c) { c = mk('yhd-cap', 'category-cap.png'); a.style.position = 'relative'; a.appendChild(c); }
      var ar = a.getBoundingClientRect(); c.style.display = ''; c.style.left = (r.right - ar.left - 12) + 'px'; c.style.top = (r.top - ar.top - 11) + 'px';
    }
  }
  var MAP = {'新品上市':'section-01.png','生鲜发中国':'section-02.png','新西兰奶粉':'section-03.png','纽澳保健品':'section-04.png'};
  function one(e){
    if (e.__yhd || e.childElementCount) return;
    var tg = e.tagName; if (!(tg === 'B' || (tg === 'SPAN' && !e.className) || (tg === 'DIV' && e.className === 'sn'))) return;
    var t = (e.firstChild && e.firstChild.nodeValue || '').replace(/^\s+|\s+$/g, '');
    if (MAP[t]) { e.__yhd = 1; e.insertBefore(mk('yhd-ti', MAP[t]), e.firstChild); }
  }
  function titles(){ var es = document.querySelectorAll('#content b, #content span, #content div.sn'); for (var n = 0; n < es.length; n++) one(es[n]); }
  window.__yhdRun = function(){ logo(); caps(); titles(); };
  logo(); caps();
  if (window.MutationObserver) {
    var mo = new MutationObserver(function(ms){
      for (var i = 0; i < ms.length; i++) for (var j = 0; j < ms[i].addedNodes.length; j++) {
        var nd = ms[i].addedNodes[j]; if (nd.nodeType !== 1) continue;
        if (nd.closest && !nd.closest('#content')) continue;
        one(nd); if (nd.querySelectorAll) { var es = nd.querySelectorAll('b, span, div.sn'); for (var k = 0; k < es.length; k++) one(es[k]); }
      }
    });
    mo.observe(document.documentElement, {childList: true, subtree: true});
    window.addEventListener('load', function(){ setTimeout(function(){ mo.disconnect(); }, 3000); });
  }
  document.addEventListener('DOMContentLoaded', window.__yhdRun);
  window.addEventListener('load', function(){ window.__yhdRun(); setTimeout(titles, 800); });
  var tm; window.addEventListener('resize', function(){ clearTimeout(tm); tm = setTimeout(caps, 150); });
})();
</script>
<?php
  }

  if ($yhd_part === 'tail') {
    $yhd_lights = array(array(243,201),array(292,213),array(320,232),array(266,252),array(225,258),array(304,270),array(350,280),array(197,301),array(246,313),array(370,336),array(286,344),array(178,350),array(329,368),array(254,380),array(361,400),array(301,414),array(413,424),array(237,425),array(334,463),array(213,466),array(426,480),array(280,482),array(220,508),array(121,522),array(315,522),array(268,545),array(441,552),array(94,583),array(228,586),array(374,597),array(300,607),array(463,610),array(133,658),array(329,667),array(253,682),array(475,693),array(101,733),array(322,747),array(119,803),array(451,817));
    $yhd_side = '';
    foreach (array('l', 'r') as $yhd_s) {
      if ($yhd_x) {
        $yhd_side .= '<div class="yhd-side yhd-tree ' . $yhd_s . '"><img src="' . $yhd_img . 'side-xmas-tree.png" alt="">';
        foreach ($yhd_lights as $yhd_k => $yhd_p) {
          $yhd_side .= '<i style="left:' . round($yhd_p[0] / 5.6, 2) . '%;top:' . round($yhd_p[1] / 10, 2) . '%;animation-delay:-' . round(fmod($yhd_k * 0.53, 2.2), 2) . 's;animation-duration:' . (1.6 + ($yhd_k % 5) * 0.3) . 's"></i>';
        }
        $yhd_side .= '</div>';
      } else {
        $yhd_side .= '<div class="yhd-side yhd-lan ' . $yhd_s . '"><img src="' . $yhd_img . 'side-cny-lanterns.png" alt=""></div>';
      }
    }
    echo $yhd_side;
?>
<script>window.__yhdRun && window.__yhdRun();</script>
<?php
  }
}
unset($yhd_part, $yhd, $yhd_x, $yhd_img, $yhd_link);
