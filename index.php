<?php
/* Página de vendas — 107 Estratégias
   Brasil  → checkout Wiapy
   Exterior → checkout Stripe
   Edite preços, links e datas em config.php */
$cfg = require __DIR__ . '/config.php';
require __DIR__ . '/geo.php';

// A página muda conforme o visitante: não deixar o cache do servidor/CDN guardar uma versão só
header('Cache-Control: private, no-store, max-age=0');
header('Vary: Cookie');
header('X-LiteSpeed-Cache-Control: no-cache');

$regiao = lp_detectar_regiao($cfg);       // 'BR' ou 'INT'
$R      = $cfg[$regiao];
$e      = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$linkBasico   = lp_link_checkout($R['checkout_basico'],   !empty($cfg['repassar_utm']));
$linkCompleto = lp_link_checkout($R['checkout_completo'], !empty($cfg['repassar_utm']));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>107 Estratégias para Motivar Equipes e Formar Líderes de Alta Performance</title>
<meta name="description" content="107 estratégias práticas de liderança para aumentar o engajamento, fortalecer sua liderança e construir equipes mais produtivas e comprometidas.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --red:#d62828; --red-dark:#a4161a;
    --green:#2fb344; --green-dark:#23963a; --green-soft:#e6f7ea;
    --navy:#0b1d33; --navy-2:#1b2638;
    --gold:#e9b949; --orange:#e85d2a;
    --cream:#faf8f3; --cream-2:#f1efe9;
    --text:#1b1b1b; --muted:#6b6b6b;
    --radius:14px;
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{font-family:Inter,system-ui,sans-serif;color:var(--text);background:var(--cream);line-height:1.55;-webkit-font-smoothing:antialiased}
  html,body{overflow-x:clip}
  img{max-width:100%;display:block}
  h1,h2,h3,.mont{font-family:Montserrat,sans-serif}
  .container{width:100%;max-width:760px;margin:0 auto;padding:0 20px}
  .wide{max-width:1000px}
  section{padding:56px 0}
  .center{text-align:center}
  .hl-green{color:var(--green)}
  .hl-gold{color:var(--gold)}
  .hl-orange{color:var(--orange)}
  .sub{color:var(--muted);font-size:14px;max-width:560px;margin:8px auto 0}

  /* ===== Top bar ===== */
  .topbar{background:linear-gradient(90deg,var(--red),var(--red-dark));color:#fff;text-align:center;font-size:12px;font-weight:700;letter-spacing:.5px;padding:9px 12px;text-transform:uppercase;position:sticky;top:0;z-index:50}
  .topbar .dot{display:inline-block;width:8px;height:8px;border-radius:50%;background:#fff;margin-right:6px;animation:pulse 1.2s infinite}
  @keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}

  /* ===== Hero ===== */
  .hero{padding:44px 0 56px;text-align:center}
  .hero h1{font-size:clamp(24px,4.6vw,38px);font-weight:900;line-height:1.15;text-transform:uppercase;max-width:640px;margin:0 auto}
  .pill{display:inline-block;background:var(--green);color:#fff;font-size:12px;font-weight:700;padding:6px 16px;border-radius:999px;margin-top:16px}
  .hero-img{width:100%;max-width:520px;margin:28px auto 22px}
  .hero p.lead{font-size:14px;color:#444;max-width:540px;margin:0 auto}
  .hero p.lead b{color:var(--text)}
  .btn{display:inline-block;background:var(--green);color:#fff;font-family:Montserrat,sans-serif;font-weight:800;font-size:14px;text-transform:uppercase;text-decoration:none;padding:16px 34px;border-radius:8px;box-shadow:0 6px 0 var(--green-dark),0 10px 24px rgba(47,179,68,.35);transition:transform .15s;line-height:1.4;border:0;cursor:pointer}
  .btn:hover{transform:translateY(-2px)}
  .btn.pulse{animation:btnpulse 2s infinite}
  @keyframes btnpulse{0%,100%{box-shadow:0 6px 0 var(--green-dark),0 0 0 0 rgba(47,179,68,.5)}50%{box-shadow:0 6px 0 var(--green-dark),0 0 0 14px rgba(47,179,68,0)}}
  .hero .btn{margin-top:26px}

  /* ===== Carousel ===== */
  .inside{background:var(--cream-2)}
  .inside h2{font-size:clamp(20px,3.4vw,28px);font-weight:900;text-transform:uppercase}
  .inside h2 .hl-green{text-decoration:underline;text-underline-offset:5px}
  .carousel{position:relative;max-width:500px;margin:28px auto 0}
  .track-wrap{overflow:hidden;border-radius:6px;box-shadow:0 10px 30px rgba(0,0,0,.08);background:#fff}
  .track{display:flex;transition:transform .45s ease}
  .track img{flex:0 0 100%;width:100%}
  .car-btn{position:absolute;top:50%;transform:translateY(-50%);width:38px;height:38px;border-radius:50%;background:#1d1d1d;color:#fff;border:0;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;opacity:.85}
  .car-btn.prev{left:-54px}.car-btn.next{right:-54px}
  @media(max-width:620px){.car-btn.prev{left:6px}.car-btn.next{right:6px}}
  .dots{display:flex;justify-content:center;gap:7px;margin-top:16px}
  .dots button{width:8px;height:8px;border-radius:50%;border:0;background:#cfcfcf;cursor:pointer;padding:0}
  .dots button.active{background:var(--green);width:22px;border-radius:6px}

  /* ===== O que vai mudar ===== */
  .change{background:var(--navy);color:#fff}
  .change h2{font-size:clamp(20px,3.4vw,28px);font-weight:900;text-transform:uppercase}
  .change .sub{color:#b7c1cf}
  .grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:30px}
  @media(max-width:620px){.grid2{grid-template-columns:1fr}}
  .card{background:#fff;color:var(--text);border-radius:10px;padding:20px 20px 22px}
  .card .ico{font-size:26px;line-height:1}
  .card h3{font-size:13px;font-weight:900;text-transform:uppercase;margin:12px 0 6px}
  .card p{font-size:13px;color:var(--muted)}

  /* ===== Antes/Depois ===== */
  .compare h2{font-size:clamp(21px,3.6vw,28px);font-weight:900;line-height:1.25}
  .compare h2 u{text-decoration-color:var(--green);text-underline-offset:6px}
  .ba{position:relative;max-width:620px;margin:30px auto 0;border-radius:12px;overflow:hidden;box-shadow:0 14px 34px rgba(0,0,0,.15);aspect-ratio:598/675;user-select:none;touch-action:pan-y;cursor:ew-resize}
  .ba img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;pointer-events:none}
  .ba .after{clip-path:inset(0 0 0 50%)}
  .ba .handle{position:absolute;top:0;bottom:0;left:50%;width:3px;background:#fff;transform:translateX(-50%)}
  .ba .handle::after{content:"⇆";position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:38px;height:38px;border-radius:50%;background:#fff;color:#333;display:flex;align-items:center;justify-content:center;font-size:18px;box-shadow:0 2px 10px rgba(0,0,0,.3)}
  .tag{position:absolute;top:12px;font-size:11px;font-weight:800;color:#fff;padding:4px 10px;border-radius:999px;text-transform:uppercase;z-index:2}
  .tag.antes{left:12px;background:var(--red)}.tag.depois{right:12px;background:var(--green)}
  .hint{font-size:12px;color:var(--muted);margin-top:10px}
  .lists{display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:620px;margin:26px auto 0}
  @media(max-width:620px){.lists{grid-template-columns:1fr}}
  .list{border-radius:10px;padding:18px 18px 16px;font-size:13px}
  .list h4{font-size:12px;font-weight:800;text-transform:uppercase;margin-bottom:10px;font-family:Montserrat,sans-serif}
  .list li{list-style:none;padding:5px 0 5px 20px;position:relative;color:#444}
  .list.bad{background:#fdeaea}.list.bad h4,.list.bad li::before{color:var(--red)}
  .list.bad li::before{content:"✗";position:absolute;left:0;font-weight:700}
  .list.good{background:var(--green-soft)}.list.good h4,.list.good li::before{color:var(--green-dark)}
  .list.good li::before{content:"✓";position:absolute;left:0;font-weight:700}

  /* ===== Autora ===== */
  .author{background:var(--navy);color:#fff}
  .author h2{font-size:clamp(19px,3.2vw,26px);font-weight:900;text-transform:uppercase;line-height:1.2}
  .author-box{background:#fff;color:var(--text);border-radius:12px;padding:24px;display:grid;grid-template-columns:1fr 1fr;gap:26px;margin-top:26px;align-items:center}
  @media(max-width:680px){.author-box{grid-template-columns:1fr}}
  .author-box img{border-radius:8px}
  .author-box p{font-size:14px;color:#444;margin-bottom:12px}

  /* ===== Depoimentos ===== */
  .testi{overflow:hidden}
  .badge-wa{display:inline-block;background:var(--green-soft);color:var(--green-dark);font-size:11px;font-weight:700;padding:5px 14px;border-radius:999px;text-transform:uppercase}
  .testi h2{font-size:clamp(21px,3.6vw,28px);font-weight:900;text-transform:uppercase;line-height:1.2;margin-top:14px}
  /* slider de depoimentos */
  .dep{position:relative;max-width:1000px;margin:26px auto 0}
  .dep-track{display:flex;gap:16px;overflow-x:auto;scroll-snap-type:x mandatory;scroll-behavior:smooth;-webkit-overflow-scrolling:touch;padding:6px calc(50% - 130px) 18px;scrollbar-width:none}
  .dep-track::-webkit-scrollbar{display:none}
  .dep-card{flex:0 0 260px;scroll-snap-align:center;position:relative;border:0;padding:0;background:none;cursor:zoom-in;transition:transform .3s,opacity .3s;opacity:.55;transform:scale(.92)}
  .dep-card.is-active{opacity:1;transform:scale(1)}
  .dep-card img{width:100%;height:auto;aspect-ratio:720/1628;object-fit:cover;border-radius:18px;box-shadow:0 10px 26px rgba(0,0,0,.22)}
  .dep-card .zoom{position:absolute;right:10px;bottom:10px;background:rgba(0,0,0,.6);color:#fff;font-size:11px;font-weight:600;padding:5px 10px;border-radius:999px}
  .dep-arrow{position:absolute;top:calc(50% - 30px);transform:translateY(-50%);width:46px;height:46px;border-radius:50%;border:0;background:var(--green);color:#fff;font-size:24px;line-height:1;cursor:pointer;box-shadow:0 6px 16px rgba(0,0,0,.25);z-index:3;display:flex;align-items:center;justify-content:center}
  .dep-arrow:disabled{opacity:.35;cursor:default}
  .dep-arrow.prev{left:calc(50% - 200px)}.dep-arrow.next{right:calc(50% - 200px)}
  .dep-nav{display:flex;align-items:center;justify-content:center;gap:12px;margin-top:4px}
  .dep-dots{display:flex;gap:7px}
  .dep-dots button{width:9px;height:9px;border-radius:50%;border:0;padding:0;background:#cfcfcf;cursor:pointer;transition:all .25s}
  .dep-dots button.active{background:var(--green);width:24px;border-radius:6px}
  .dep-count{font-size:12px;color:var(--muted);font-weight:600;min-width:38px}
  .swipe-hint{display:none;font-size:13px;color:var(--green-dark);font-weight:600;margin-top:12px}
  .swipe-hint span{display:inline-block;animation:swipe 1.6s ease-in-out infinite}
  @keyframes swipe{0%,100%{transform:translateX(0)}50%{transform:translateX(-12px)}}
  @media(max-width:640px){
    .dep-track{padding:6px calc(50% - 33vw) 18px;gap:12px}
    .dep-card{flex-basis:66vw}
    .dep-arrow{width:40px;height:40px;font-size:20px}
    .dep-arrow.prev{left:4px}.dep-arrow.next{right:4px}
    .swipe-hint{display:block}
  }
  /* lightbox */
  .lightbox{position:fixed;inset:0;background:rgba(0,0,0,.92);display:none;align-items:center;justify-content:center;z-index:100;padding:16px;touch-action:pan-y}
  .lightbox.open{display:flex}
  .lightbox img{max-height:88vh;max-width:100%;width:auto;border-radius:14px}
  .lb-btn{position:absolute;border:0;background:rgba(255,255,255,.15);color:#fff;width:46px;height:46px;border-radius:50%;font-size:24px;cursor:pointer;display:flex;align-items:center;justify-content:center}
  .lb-close{top:14px;right:14px}.lb-prev{left:10px;top:50%;transform:translateY(-50%)}.lb-next{right:10px;top:50%;transform:translateY(-50%)}
  .lb-count{position:absolute;bottom:14px;left:0;right:0;text-align:center;color:#ddd;font-size:13px}

  /* ===== Bônus ===== */
  .bonus-head{background:var(--red);color:#fff;text-align:center;padding:30px 20px}
  .bonus-head p{font-size:13px}
  .bonus-head h2{font-size:clamp(24px,4vw,32px);font-weight:900;margin:6px 0}
  .bonus-head .warn{color:#ffd27a;font-size:12px;text-decoration:underline}
  .bonus-head .only{color:#ffd27a;font-family:Montserrat,sans-serif;font-weight:900;font-size:13px;margin-top:10px;text-transform:uppercase;letter-spacing:.5px}
  .bonus{background:var(--cream-2)}
  .grid4{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
  @media(max-width:900px){.grid4{grid-template-columns:1fr 1fr}}
  @media(max-width:480px){.grid4{grid-template-columns:1fr}}
  .bcard{background:#fff;border-radius:10px;padding:18px 14px;text-align:center;box-shadow:0 4px 14px rgba(0,0,0,.05);display:flex;flex-direction:column;align-items:center}
  .bcard .bn{background:var(--navy);color:#fff;font-size:10px;font-weight:800;padding:4px 12px;border-radius:999px;text-transform:uppercase}
  .bcard h3{font-size:14px;font-weight:900;margin:12px 0 10px;line-height:1.3}
  .bcard img{width:100%;max-width:210px;margin:0 auto}
  .bcard p{font-size:12px;color:var(--muted);margin:10px 0}
  .bcard .price{font-size:12px;margin-top:auto}
  .bcard .price s{color:var(--muted)}
  .bcard .price b{color:var(--green-dark)}
  .bcard .only{font-family:Montserrat,sans-serif;color:var(--red);font-weight:900;font-size:11px;text-transform:uppercase;margin-top:8px;line-height:1.35}

  /* ===== Planos ===== */
  .plans{background:var(--navy-2);color:#fff}
  .badge-red{display:inline-block;background:var(--red);color:#fff;font-size:11px;font-weight:800;padding:7px 16px;border-radius:999px;text-transform:uppercase}
  .plans h2{font-size:clamp(24px,4.4vw,36px);font-weight:900;line-height:1.25;margin-top:18px}
  .plans .bar{width:46px;height:3px;background:#55607a;margin:18px auto 0;border-radius:3px}
  .countdown{display:flex;justify-content:center;gap:10px;margin-top:24px}
  .countdown div{background:#fff;color:var(--navy);border-radius:8px;min-width:62px;padding:8px 6px;text-align:center}
  .countdown b{display:block;font-family:Montserrat,sans-serif;font-size:24px;font-weight:900;line-height:1}
  .countdown span{font-size:10px;text-transform:uppercase;color:var(--muted)}
  .countdown-note{font-size:13px;color:#c9d1de;margin-top:12px}
  .countdown-note b{color:var(--gold)}
  .plan{background:#fff;color:var(--text);border-radius:12px;max-width:440px;margin:30px auto 0;padding:28px 24px;position:relative}
  .plan h3{text-align:center;font-size:16px;font-weight:900;text-transform:uppercase}
  .plan .pay{text-align:center;font-size:12px;color:var(--muted)}
  .plan .val{text-align:center;font-family:Montserrat,sans-serif;font-weight:900;font-size:40px;color:#5b6270;margin:4px 0 16px}
  .plan .old{text-align:center;font-size:14px;color:var(--muted);margin-top:6px}
  .plan ul{list-style:none}
  .plan li{display:flex;gap:10px;padding:10px 0;border-bottom:1px solid #f0f0f0;font-size:13px}
  .plan li:last-child{border-bottom:0}
  .plan li .ck{flex:0 0 20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:900}
  .plan li .ck.y{background:var(--green-soft);color:var(--green-dark)}
  .plan li .ck.n{background:#fdeaea;color:var(--red)}
  .plan li b{display:block;font-size:13px}
  .plan li small{color:var(--muted);font-size:12px}
  .plan li.no b{color:var(--red)}
  .plan .btn{display:block;text-align:center;margin-top:20px}
  .plan.full{border:3px solid var(--gold);box-shadow:0 0 0 6px rgba(233,185,73,.18),0 20px 50px rgba(0,0,0,.35)}
  .plan.full .ribbon{position:absolute;top:-15px;left:50%;transform:translateX(-50%);background:var(--gold);color:var(--navy);font-family:Montserrat,sans-serif;font-weight:900;font-size:11px;padding:6px 16px;border-radius:999px;white-space:nowrap;text-transform:uppercase}
  .plan.full .val{color:var(--green-dark);font-size:46px}
  .plan.full .kit{margin:6px auto 14px;width:100%;max-width:300px}
  .upsell{display:block;background:#000;border-radius:8px;padding:14px 12px;margin-top:20px;text-align:center;text-decoration:none;font-family:Montserrat,sans-serif}
  .upsell strong{display:block;color:#ff2e2e;font-weight:900;font-size:14px;text-transform:uppercase}
  .upsell span{display:flex;align-items:center;justify-content:center;gap:10px;color:#fff;font-weight:800;font-size:13px;margin-top:8px;line-height:1.35}
  .upsell span b{font-weight:800}
  .upsell em{font-style:normal;color:#2fe04a}
  .upsell i{font-style:normal;flex:0 0 22px;height:22px;background:#1877f2;color:#fff;border-radius:3px;display:inline-flex;align-items:center;justify-content:center;font-size:13px;animation:bob 1s ease-in-out infinite}
  @keyframes bob{0%,100%{transform:translateY(0)}50%{transform:translateY(3px)}}
  .troca{text-align:center;font-size:12px;color:var(--muted);margin-top:10px}
  .troca a{color:var(--navy);font-weight:600}
  .secure{text-align:center;font-size:11px;color:var(--muted);margin-top:12px}

  /* ===== Garantia ===== */
  .guarantee .box{display:flex;gap:24px;align-items:center;background:#fff;border-radius:12px;padding:26px;box-shadow:0 6px 20px rgba(0,0,0,.06)}
  @media(max-width:600px){.guarantee .box{flex-direction:column;text-align:center}}
  .seal{flex:0 0 120px;height:120px;border-radius:50%;background:radial-gradient(circle,var(--gold) 0 58%,#c99a2e 59% 64%,var(--gold) 65%);display:flex;flex-direction:column;align-items:center;justify-content:center;color:var(--navy);font-family:Montserrat,sans-serif;font-weight:900;text-transform:uppercase;font-size:11px;line-height:1.1}
  .seal b{font-size:38px}
  .guarantee h2{font-size:22px;font-weight:900;margin-bottom:8px}
  .guarantee p{font-size:14px;color:#444}

  /* ===== FAQ ===== */
  .faq h2{font-size:clamp(20px,3.4vw,26px);font-weight:900;text-transform:uppercase}
  .faq details{background:#fff;border-radius:10px;margin-top:12px;box-shadow:0 3px 10px rgba(0,0,0,.04)}
  .faq summary{cursor:pointer;padding:16px 44px 16px 18px;font-weight:700;font-size:14px;list-style:none;position:relative}
  .faq summary::-webkit-details-marker{display:none}
  .faq summary::after{content:"+";position:absolute;right:18px;top:50%;transform:translateY(-50%);font-size:22px;color:var(--green)}
  .faq details[open] summary::after{content:"−"}
  .faq details p{padding:0 18px 16px;font-size:14px;color:#555}

  footer{background:var(--navy);color:#9aa6b8;text-align:center;font-size:12px;padding:30px 20px}
  footer p+p{margin-top:6px}

  /* ===== Ajustes para celular ===== */
  @media(max-width:640px){
    section{padding:44px 0}
    .container{padding:0 16px}
    .topbar{font-size:11px;padding:8px 10px}
    .hero{padding:30px 0 44px}
    .hero h1{font-size:23px}
    .hero-img{margin:20px auto 16px}
    .hero p.lead,.sub{font-size:14px}
    .btn{display:block;width:100%;padding:16px 18px;font-size:15px}
    .hero .btn{margin-top:22px}
    .card{padding:16px}
    .author-box{padding:16px;gap:16px}
    .bonus-head{padding:26px 16px}
    .bcard img{max-width:240px}
    .plan{padding:24px 16px}
    .plan .val{font-size:36px}
    .plan.full .val{font-size:42px}
    .countdown div{min-width:68px}
    .guarantee .box{padding:22px 16px}
    .faq summary{font-size:14px;padding:15px 40px 15px 14px}
    .faq details p{padding:0 14px 14px}
  }
</style>
</head>
<body data-regiao="<?= $e($regiao) ?>">

<script>
  window.CONFIG = { fimOfertaISO: <?= json_encode($cfg['fim_oferta_iso']) ?> };
</script>

<div class="topbar"><span class="dot"></span>Oferta especial somente hoje <span><?= $e($cfg['data_oferta']) ?></span></div>

<!-- ===== HERO ===== -->
<header class="hero">
  <div class="container">
    <h1>107 estratégias para motivar equipes e formar líderes de alta performance</h1>
    <span class="pill">Prontas para Aplicar no Dia a Dia da Gestão</span>
    <img class="hero-img" src="img/hero-mockup.webp" alt="Guia prático 107 Estratégias — livro, tablet e páginas internas">
    <p class="lead">Pare de apagar incêndios todos os dias, lidar com equipes desmotivadas e carregar sozinho o peso dos resultados. <b>Aprenda estratégias práticas</b> para aumentar o engajamento, fortalecer sua liderança e construir <b>equipes mais produtivas e comprometidas.</b></p>
    <a href="#planos" class="btn pulse">Quero garantir meu<br>acesso agora →</a>
  </div>
</header>

<!-- ===== CARROSSEL ===== -->
<section class="inside">
  <div class="container center">
    <h2>Veja como são as <span class="hl-green">estratégias</span> por dentro</h2>
    <p class="sub">Algumas páginas reais do material para você ver o didático, o visual e a profundidade do conteúdo.</p>
    <div class="carousel" id="carousel">
      <div class="track-wrap"><div class="track">
        <img src="img/estrategia-1.webp" alt="Estratégia 01 — Ler a equipe antes de propor mudanças">
        <img src="img/estrategia-2.webp" alt="Estratégia 11 — Exercer autoridade com respeito">
        <img src="img/estrategia-3.webp" alt="Estratégia 31 — Descobrir o que motiva cada pessoa">
        <img src="img/estrategia-4.webp" alt="Estratégia 41 — Convidar a equipe a participar das decisões">
        <img src="img/estrategia-5.webp" alt="Estratégia 61 — Descrever comportamento e impacto no feedback">
        <img src="img/estrategia-6.webp" alt="Estratégia 71 — Tratar tensões antes que virem conflito aberto">
        <img src="img/estrategia-7.webp" alt="Estratégia 81 — Decidir quando uma reunião é necessária">
        <img src="img/estrategia-8.webp" alt="Estratégia 107 — Construir um plano pessoal de liderança">
      </div></div>
      <button class="car-btn prev" aria-label="Anterior">‹</button>
      <button class="car-btn next" aria-label="Próxima">›</button>
      <div class="dots"></div>
    </div>
  </div>
</section>

<!-- ===== O QUE VAI MUDAR ===== -->
<section class="change">
  <div class="container center">
    <h2>O que vai mudar na sua <span class="hl-green">liderança</span></h2>
    <p class="sub">Chega de equipes sem direção. Aqui você aprende como liderar pessoas de forma prática, aumentar o comprometimento e melhorar os resultados da empresa.</p>
    <div class="grid2" style="text-align:left">
      <div class="card"><div class="ico">🔥</div><h3>Equipe mais motivada e engajada</h3><p>Aprenda técnicas que aumentam a participação, iniciativa e comprometimento dos colaboradores.</p></div>
      <div class="card"><div class="ico">🧭</div><h3>Saiba exatamente como liderar cada situação</h3><p>Sem improvisos. Tenha clareza para lidar com conflitos, feedbacks, cobranças e desenvolvimento da equipe.</p></div>
      <div class="card"><div class="ico">⚡</div><h3>Estratégias práticas e fáceis de aplicar</h3><p>Métodos simples que podem ser usados imediatamente em reuniões, conversas individuais e gestão diária.</p></div>
      <div class="card"><div class="ico">🎯</div><h3>Resultados visíveis na produtividade da equipe</h3><p>Mais alinhamento, mais responsabilidade e mais foco em metas e resultados.</p></div>
    </div>
  </div>
</section>

<!-- ===== ANTES / DEPOIS ===== -->
<section class="compare">
  <div class="container center">
    <h2>Você conhece os <u>dois lados</u>.<br>Qual deles você quer para sua equipe?</h2>
    <div class="ba" id="ba">
      <img src="img/antes.webp" alt="Antes: equipe desmotivada em reunião">
      <img class="after" src="img/depois.webp" alt="Depois: equipe engajada usando o guia">
      <span class="tag antes">Antes</span><span class="tag depois">Depois</span>
      <div class="handle"></div>
    </div>
    <p class="hint">Arraste a barra para comparar</p>
    <div class="lists" style="text-align:left">
      <ul class="list bad"><h4>✗ Sem as estratégias de liderança</h4>
        <li>Equipe sem iniciativa e esperando ordens o tempo todo</li>
        <li>Colaboradores desmotivados e sem comprometimento</li>
        <li>Conflitos frequentes prejudicando os resultados</li>
        <li>Você resolve praticamente todos os problemas sozinho</li>
      </ul>
      <ul class="list good"><h4>✓ Com o guia de liderança</h4>
        <li>Equipe mais engajada e participativa</li>
        <li>Colaboradores assumindo responsabilidades</li>
        <li>Comunicação mais clara e eficiente</li>
        <li>Mais produtividade e menos desgaste para o líder</li>
      </ul>
    </div>
  </div>
</section>

<!-- ===== DE LÍDER PARA LÍDER ===== -->
<section class="author">
  <div class="container wide center" style="max-width:800px">
    <h2>De líder para líder <span class="hl-green">experiência real de quem vive a gestão</span></h2>
    <div class="author-box" style="text-align:left">
      <img src="img/autora.webp" alt="Fernanda, autora do guia">
      <div>
        <p>Olá, eu sou a <b>Fernanda</b>.</p>
        <p>Ao longo da minha experiência liderando equipes, percebi que muitos gestores dominam os processos da empresa, mas têm dificuldades para liderar pessoas.</p>
        <p>Foi por isso que reuni as principais estratégias de liderança, motivação e desenvolvimento de equipes em um único material prático. São técnicas simples, objetivas e que podem ser aplicadas imediatamente para melhorar o clima da equipe, aumentar o engajamento e gerar mais resultados.</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== DEPOIMENTOS ===== -->
<section class="testi">
  <div class="container center">
    <span class="badge-wa">💬 Direto do WhatsApp</span>
    <h2>Gestores já estão<br><span class="hl-orange">transformando suas equipes</span></h2>
    <p class="sub">Resultados reais de quem aplica as estratégias na prática</p>
  </div>
  <div class="dep" id="dep">
    <button class="dep-arrow prev" type="button" aria-label="Depoimento anterior">‹</button>
    <div class="dep-track">
      <button class="dep-card" type="button" aria-label="Ampliar depoimento de Carla, gestora"><img src="img/depo-carla.webp" alt="Depoimento de Carla, gestora no WhatsApp"><span class="zoom">🔍 Ampliar</span></button>
      <button class="dep-card" type="button" aria-label="Ampliar depoimento de Juliana, supervisora"><img src="img/depo-juliana.webp" alt="Depoimento de Juliana, supervisora no WhatsApp"><span class="zoom">🔍 Ampliar</span></button>
      <button class="dep-card" type="button" aria-label="Ampliar depoimento de Lucas, líder iniciante"><img src="img/depo-lucas.webp" alt="Depoimento de Lucas, líder iniciante no WhatsApp" loading="lazy"><span class="zoom">🔍 Ampliar</span></button>
      <button class="dep-card" type="button" aria-label="Ampliar depoimento de Marcos, gestor"><img src="img/depo-marcos.webp" alt="Depoimento de Marcos, gestor no WhatsApp" loading="lazy"><span class="zoom">🔍 Ampliar</span></button>
      <button class="dep-card" type="button" aria-label="Ampliar depoimento de Marina, gestora"><img src="img/depo-marina.webp" alt="Depoimento de Marina, gestora no WhatsApp" loading="lazy"><span class="zoom">🔍 Ampliar</span></button>
      <button class="dep-card" type="button" aria-label="Ampliar depoimento de Patrícia, coordenadora"><img src="img/depo-patricia.webp" alt="Depoimento de Patrícia, coordenadora no WhatsApp" loading="lazy"><span class="zoom">🔍 Ampliar</span></button>
      <button class="dep-card" type="button" aria-label="Ampliar depoimento de Rafael, gerente"><img src="img/depo-rafael.webp" alt="Depoimento de Rafael, gerente no WhatsApp" loading="lazy"><span class="zoom">🔍 Ampliar</span></button>
    </div>
    <button class="dep-arrow next" type="button" aria-label="Próximo depoimento">›</button>
    <div class="dep-nav"><div class="dep-dots"></div><span class="dep-count">1 / 7</span></div>
    <p class="swipe-hint center"><span>👈</span> Arraste para o lado para ver mais</p>
  </div>
  <p class="hint center" style="margin-top:10px">Toque em um depoimento para ampliar</p>
</section>
<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Depoimento ampliado">
  <img alt="">
  <button class="lb-btn lb-close" type="button" aria-label="Fechar">✕</button>
  <button class="lb-btn lb-prev" type="button" aria-label="Anterior">‹</button>
  <button class="lb-btn lb-next" type="button" aria-label="Próximo">›</button>
  <div class="lb-count"></div>
</div>

<!-- ===== BÔNUS ===== -->
<div class="bonus-head">
  <p>🎁 Além do <b>Material Completo de Liderança</b>,<br>ao adquirir o Plano Completo você vai levar</p>
  <h2>4 SUPER BÔNUS!</h2>
  <p class="warn">(se comprar depois não ganha)</p>
  <p class="only">Bônus disponíveis<br>somente no plano completo</p>
</div>
<section class="bonus">
  <div class="container wide">
    <div class="grid4">
      <div class="bcard"><span class="bn">⭐ Bônus 01</span><h3>50 Modelos de Feedback Prontos</h3><img src="img/bonus-01.webp" alt="Bônus 01"><p>Saiba exatamente o que falar em situações de desempenho, comportamento e desenvolvimento.</p><div class="price">De <s><?= $e($R['bonus_de'][0]) ?></s> <b>vai sair de graça!</b></div><div class="only">Bônus incluso apenas no<br>plano completo</div></div>
      <div class="bcard"><span class="bn">⭐ Bônus 02</span><h3>Guia de Reuniões Produtivas</h3><img src="img/bonus-02.webp" alt="Bônus 02"><p>Aprenda a conduzir reuniões objetivas e que realmente geram ação.</p><div class="price">De <s><?= $e($R['bonus_de'][1]) ?></s> <b>vai sair de graça!</b></div><div class="only">Bônus incluso apenas no<br>plano completo</div></div>
      <div class="bcard"><span class="bn">⭐ Bônus 03</span><h3>Banco de Dinâmicas para Engajamento de Equipes</h3><img src="img/bonus-03.webp" alt="Bônus 03"><p>Atividades práticas para fortalecer o relacionamento e aumentar a motivação.</p><div class="price">De <s><?= $e($R['bonus_de'][2]) ?></s> <b>vai sair de graça!</b></div><div class="only">Bônus incluso apenas no<br>plano completo</div></div>
      <div class="bcard"><span class="bn">⭐ Bônus 04</span><h3>Checklist Diário do Líder de Alta Performance</h3><img src="img/bonus-04.webp" alt="Bônus 04"><p>Ferramenta simples para organizar sua rotina de liderança.</p><div class="price">De <s><?= $e($R['bonus_de'][3]) ?></s> <b>vai sair de graça!</b></div><div class="only">Bônus incluso apenas no<br>plano completo</div></div>
    </div>
  </div>
</section>

<!-- ===== PLANOS ===== -->
<section class="plans" id="planos">
  <div class="container center">
    <span class="badge-red">● Oferta válida por tempo limitado</span>
    <h2>Aproveite Enquanto o <span class="hl-gold">Plano Completo</span> está em Promoção!</h2>
    <div class="bar"></div>
    <div class="countdown" id="countdown">
      <div><b id="cd-h">00</b><span>horas</span></div>
      <div><b id="cd-m">00</b><span>min</span></div>
      <div><b id="cd-s">00</b><span>seg</span></div>
    </div>
    <p class="countdown-note">Promoção válida somente hoje, <b><?= $e($cfg['data_oferta']) ?></b>.<br>A partir de <b><?= $e($cfg['data_reajuste']) ?></b>, o preço será ajustado.</p>

    <!-- Plano Básico -->
    <div class="plan" style="text-align:left">
      <h3>Plano Básico</h3>
      <p class="pay">Pagamento Único</p>
      <div class="val"><?= $e($R['preco_basico']) ?></div>
      <ul>
        <li><span class="ck y">✓</span><div><b>+107 Estratégias de Liderança</b><small>Material principal completo (sem bônus)</small></div></li>
        <li><span class="ck y">✓</span><div><b>Aplicação prática imediata</b><small>Conteúdo organizado para usar no dia a dia da gestão</small></div></li>
        <li class="no"><span class="ck n">✗</span><div><b><s>+ 4 SUPER BÔNUS</s></b><small>Bônus exclusivos não inclusos neste plano</small></div></li>
      </ul>
      <a class="btn" href="<?= $e($linkBasico) ?>" rel="nofollow">Quero essa opção!</a>
      <a class="upsell" href="#plano-completo">
        <strong>Ainda dá tempo de levar a melhor opção!</strong>
        <span><i>⬇</i><b>Leve mais e pague menos, 97% escolhem a nossa <em>SUPER OFERTA!</em></b><i>⬇</i></span>
      </a>
      <?php if (!empty($cfg['mostrar_troca_regiao'])): ?>
      <p class="troca"><?= $regiao === 'BR'
        ? 'Mora fora do Brasil? <a href="?pais=int#planos">Pague com cartão internacional</a>'
        : 'Está no Brasil? <a href="?pais=br#planos">Pague com Pix ou cartão nacional</a>' ?></p>
      <?php endif; ?>
    </div>

    <!-- Plano Completo -->
    <div class="plan full" id="plano-completo" style="text-align:left;margin-top:40px;scroll-margin-top:60px">
      <span class="ribbon">⭐ Mais vendido · Melhor oferta</span>
      <h3>Plano Completo</h3>
      <img class="kit" src="img/kit-completo.webp" alt="Kit completo: 107 Estratégias + 4 bônus">
      <p class="old">De <s><?= $e($R['preco_de_completo']) ?></s> por apenas</p>
      <div class="val"><?= $e($R['preco_completo']) ?></div>
      <ul>
        <li><span class="ck y">✓</span><div><b>+107 Estratégias de Liderança</b><small>Material principal completo</small></div></li>
        <li><span class="ck y">✓</span><div><b>Aplicação prática imediata</b><small>Conteúdo organizado para usar no dia a dia da gestão</small></div></li>
        <li><span class="ck y">✓</span><div><b>Bônus 01 — 50 Modelos de Feedback Prontos</b><small>Modelos práticos para conversas de desenvolvimento</small></div></li>
        <li><span class="ck y">✓</span><div><b>Bônus 02 — Guia de Reuniões Produtivas</b><small>Pautas e ferramentas para reuniões que geram ação</small></div></li>
        <li><span class="ck y">✓</span><div><b>Bônus 03 — Banco de Dinâmicas para Engajamento</b><small>Atividades práticas para fortalecer a colaboração</small></div></li>
        <li><span class="ck y">✓</span><div><b>Bônus 04 — Checklist Diário do Líder</b><small>Uma rotina visual para organizar sua liderança</small></div></li>
        <li><span class="ck y">✓</span><div><b>Acesso imediato e vitalício</b><small>Receba no seu e-mail logo após a confirmação</small></div></li>
      </ul>
      <a class="btn pulse" href="<?= $e($linkCompleto) ?>" rel="nofollow">Quero o plano completo →</a>
      <p class="secure"><?= $e($R['selo_pagamento']) ?></p>
      <?php if (!empty($cfg['mostrar_troca_regiao'])): ?>
      <p class="troca"><?= $regiao === 'BR'
        ? 'Mora fora do Brasil? <a href="?pais=int#planos">Pague com cartão internacional</a>'
        : 'Está no Brasil? <a href="?pais=br#planos">Pague com Pix ou cartão nacional</a>' ?></p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ===== GARANTIA ===== -->
<section class="guarantee">
  <div class="container">
    <div class="box">
      <div class="seal"><b>7</b>dias de<br>garantia</div>
      <div>
        <h2>Risco zero para você</h2>
        <p>Você tem 7 dias de garantia incondicional. Se por qualquer motivo achar que o material não é para você, basta solicitar o reembolso dentro do prazo e devolvemos 100% do valor pago. Sem perguntas e sem burocracia.</p>
      </div>
    </div>
  </div>
</section>

<!-- ===== FAQ ===== -->
<section class="faq" style="padding-top:10px">
  <div class="container">
    <h2 class="center">Perguntas frequentes</h2>
    <details><summary>Como vou receber o material?</summary><p>Logo após a confirmação do pagamento você recebe o acesso no seu e-mail. O material é 100% digital e pode ser acessado pelo celular, tablet ou computador.</p></details>
    <details><summary>O material serve para quem é líder iniciante?</summary><p>Sim. As 107 estratégias são explicadas de forma simples e prática, com passo a passo, tanto para quem está começando quanto para quem já lidera há anos.</p></details>
    <details><summary>Posso imprimir?</summary><p>Pode sim. O material está em PDF e pode ser impresso para usar no dia a dia ou em reuniões com a equipe.</p></details>
    <details><summary>Qual a diferença entre o Plano Básico e o Completo?</summary><p>O Plano Básico inclui apenas as 107 estratégias. O Plano Completo inclui as 107 estratégias e os 4 super bônus: 50 Modelos de Feedback, Guia de Reuniões Produtivas, Banco de Dinâmicas e Checklist Diário do Líder.</p></details>
    <details><summary>O pagamento é mensal?</summary><p>Não. É um pagamento único, sem mensalidades, e o acesso é vitalício.</p></details>
    <details><summary>E se eu não gostar?</summary><p>Você tem 7 dias de garantia. Se não ficar satisfeito, devolvemos 100% do seu dinheiro.</p></details>
    <div class="center" style="margin-top:30px"><a href="#planos" class="btn pulse">Quero garantir meu<br>acesso agora →</a></div>
  </div>
</section>

<footer>
  <p>© 2026 Liderança Pro — 107 Estratégias. Todos os direitos reservados.</p>
  <p>Este produto não garante a obtenção de resultados. Os resultados variam de pessoa para pessoa.</p>
</footer>

<script>
(function(){
  var C = window.CONFIG;

  // contador até o fim da oferta
  var end = new Date(C.fimOfertaISO).getTime();
  function pad(n){return String(n).padStart(2,'0')}
  function tick(){
    var d = Math.max(0, end - Date.now());
    var h = Math.floor(d/36e5), m = Math.floor(d%36e5/6e4), s = Math.floor(d%6e4/1e3);
    document.getElementById('cd-h').textContent=pad(h);
    document.getElementById('cd-m').textContent=pad(m);
    document.getElementById('cd-s').textContent=pad(s);
    if(d===0){ document.getElementById('countdown').style.display='none'; }
  }
  tick(); setInterval(tick,1000);

  // carrossel
  var car=document.getElementById('carousel'), track=car.querySelector('.track'),
      slides=track.children, dots=car.querySelector('.dots'), i=0, timer;
  for(var k=0;k<slides.length;k++){ var b=document.createElement('button'); b.setAttribute('aria-label','Página '+(k+1)); (function(k){b.onclick=function(){go(k)}})(k); dots.appendChild(b); }
  function go(n){ i=(n+slides.length)%slides.length; track.style.transform='translateX(-'+i*100+'%)';
    [].forEach.call(dots.children,function(d,j){d.classList.toggle('active',j===i)}); clearInterval(timer); timer=setInterval(function(){go(i+1)},4000); }
  car.querySelector('.prev').onclick=function(){go(i-1)};
  car.querySelector('.next').onclick=function(){go(i+1)};
  var sx=null; track.addEventListener('touchstart',function(e){sx=e.touches[0].clientX},{passive:true});
  track.addEventListener('touchend',function(e){ if(sx===null)return; var dx=e.changedTouches[0].clientX-sx; if(Math.abs(dx)>40)go(i+(dx<0?1:-1)); sx=null; });
  go(0);

  // antes/depois
  var ba=document.getElementById('ba'), after=ba.querySelector('.after'), handle=ba.querySelector('.handle'), drag=false;
  function setPos(x){ var r=ba.getBoundingClientRect(); var p=Math.min(100,Math.max(0,(x-r.left)/r.width*100));
    after.style.clipPath='inset(0 0 0 '+p+'%)'; handle.style.left=p+'%'; }
  ba.addEventListener('pointerdown',function(e){drag=true;setPos(e.clientX);ba.setPointerCapture(e.pointerId)});
  ba.addEventListener('pointermove',function(e){if(drag)setPos(e.clientX)});
  ba.addEventListener('pointerup',function(){drag=false});

  // depoimentos: slider com arrastar, setas, bolinhas e ampliação
  var dep=document.getElementById('dep'), dt=dep.querySelector('.dep-track'), dotsEl=dep.querySelector('.dep-dots'),
      cnt=dep.querySelector('.dep-count'), pv=dep.querySelector('.dep-arrow.prev'), nx=dep.querySelector('.dep-arrow.next'),
      cards=[].slice.call(dt.querySelectorAll('.dep-card')), cur=0, auto, pausedUntil=0, visible=false, lbOpen=false;
  cards.forEach(function(c,j){ var b=document.createElement('button'); b.type='button'; b.setAttribute('aria-label','Depoimento '+(j+1));
    b.onclick=function(){pause();goDep(j)}; dotsEl.appendChild(b); });
  function goDep(j){ j=Math.max(0,Math.min(cards.length-1,j)); var c=cards[j];
    dt.scrollTo({left:c.offsetLeft-(dt.clientWidth-c.offsetWidth)/2,behavior:'smooth'}); }
  function markDep(){ var mid=dt.scrollLeft+dt.clientWidth/2, best=0, bd=1e9;
    cards.forEach(function(c,j){ var d=Math.abs(c.offsetLeft+c.offsetWidth/2-mid); if(d<bd){bd=d;best=j} });
    cur=best; cards.forEach(function(c,j){c.classList.toggle('is-active',j===cur)});
    [].forEach.call(dotsEl.children,function(d,j){d.classList.toggle('active',j===cur)});
    cnt.textContent=(cur+1)+' / '+cards.length; pv.disabled=cur===0; nx.disabled=cur===cards.length-1; }
  var raf; dt.addEventListener('scroll',function(){cancelAnimationFrame(raf);raf=requestAnimationFrame(markDep)},{passive:true});
  pv.onclick=function(){pause();goDep(cur-1)}; nx.onclick=function(){pause();goDep(cur+1)};
  // passa sozinho sempre; pausa 6s quando a pessoa mexe, e enquanto o depoimento está ampliado
  function pause(){ pausedUntil=Date.now()+6000; }
  ['touchstart','pointerdown','wheel'].forEach(function(ev){dt.addEventListener(ev,pause,{passive:true})});
  dep.addEventListener('mouseenter',function(){pausedUntil=Infinity}); dep.addEventListener('mouseleave',function(){pausedUntil=Date.now()+1500});
  if('IntersectionObserver' in window){ new IntersectionObserver(function(es){visible=es[0].isIntersecting},{threshold:.3}).observe(dt); } else { visible=true; }
  auto=setInterval(function(){ if(visible && !lbOpen && Date.now()>pausedUntil) goDep(cur===cards.length-1?0:cur+1); },3500);
  window.addEventListener('resize',function(){goDep(cur)});
  markDep();

  // ampliar (lightbox) com setas, arrastar e teclado
  var lb=document.getElementById('lightbox'), lbImg=lb.querySelector('img'), lbCnt=lb.querySelector('.lb-count'), li=0;
  function showLb(j){ li=(j+cards.length)%cards.length; var im=cards[li].querySelector('img'); lbImg.src=im.src; lbImg.alt=im.alt;
    lbCnt.textContent=(li+1)+' / '+cards.length; }
  function closeLb(){ lbOpen=false; pause(); lb.classList.remove('open'); document.body.style.overflow=''; goDep(li); }
  cards.forEach(function(c,j){ c.onclick=function(){ lbOpen=true; showLb(j); lb.classList.add('open'); document.body.style.overflow='hidden'; }; });
  lb.querySelector('.lb-close').onclick=closeLb;
  lb.querySelector('.lb-prev').onclick=function(e){e.stopPropagation();showLb(li-1)};
  lb.querySelector('.lb-next').onclick=function(e){e.stopPropagation();showLb(li+1)};
  lb.addEventListener('click',function(e){ if(e.target===lb) closeLb(); });
  document.addEventListener('keydown',function(e){ if(!lb.classList.contains('open'))return;
    if(e.key==='Escape')closeLb(); if(e.key==='ArrowLeft')showLb(li-1); if(e.key==='ArrowRight')showLb(li+1); });
  var lx=null; lb.addEventListener('touchstart',function(e){lx=e.touches[0].clientX},{passive:true});
  lb.addEventListener('touchend',function(e){ if(lx===null)return; var dx=e.changedTouches[0].clientX-lx; if(Math.abs(dx)>40) showLb(li+(dx<0?1:-1)); lx=null; });
})();
</script>
</body>
</html>
