<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$gallery_items = array(
    array('file' => 'camel-milking-2.jpg', 'type' => 'household', 'caption' => 'Household camel milking'),
    array('file' => 'sahel-milking-photo.jpg', 'type' => 'household', 'caption' => 'Milk production data collection'),
    array('file' => 'cattle-watering-point.jpg', 'type' => 'household', 'caption' => 'Cattle at a household watering point'),
    array('file' => 'goats-browsing-thorny-savanna.png', 'type' => 'household', 'caption' => 'Goats browsing near the household'),
    array('file' => 'camel-image-9.jpg', 'type' => 'household', 'caption' => 'Camel herd at the household compound'),
    array('file' => 'camel-image-3.jpg', 'type' => 'household', 'caption' => 'Camels resting near the homestead'),
    array('file' => 'market-photo-1.jpg', 'type' => 'market', 'caption' => 'Market day data collection'),
    array('file' => 'markets-photo-2.jpg', 'type' => 'market', 'caption' => 'Livestock market survey'),
    array('file' => 'markets-photo-3.jpg', 'type' => 'market', 'caption' => 'Traders at the local market'),
    array('file' => 'markets-photo-4.jpg', 'type' => 'market', 'caption' => 'Market price monitoring'),
    array('file' => 'markets-photo-5.jpg', 'type' => 'market', 'caption' => 'Commodity trading at the market'),
    array('file' => 'nigerian-livestock-market.png', 'type' => 'market', 'caption' => 'Livestock market'),
    array('file' => 'grain-market-2.png', 'type' => 'market', 'caption' => 'Grain market activity'),
    array('file' => 'open-air-grain-market.png', 'type' => 'market', 'caption' => 'Open-air grain market'),
    array('file' => 'rangelands-photo-1.jpg', 'type' => 'rangeland', 'caption' => 'Transect pasture survey'),
    array('file' => 'rangelands-photo-2.jpg', 'type' => 'rangeland', 'caption' => 'Rangeland forage conditions'),
    array('file' => 'rangelands-photo-3.jpeg', 'type' => 'rangeland', 'caption' => 'Grazing land monitoring'),
    array('file' => 'camels-flocks-watering-hole.png', 'type' => 'rangeland', 'caption' => 'Camels and flocks at a desert watering hole'),
    array('file' => 'desert-pastoral-herd-acacia-watering-hole.png', 'type' => 'rangeland', 'caption' => 'Pastoral herd at an acacia watering hole'),
);

$chart_loader = '<div class="chart-loader"><span></span><span></span><span></span></div>';

function gallery_thumb_url($file){
    $thumb_name = preg_replace('/\.(png|jpeg)$/i', '.jpg', $file);
    return base_url('include/assets/img/gallery/thumbs/'.$thumb_name);
}

$hero_photo_keys = array_rand($gallery_items, 3);
$hero_photos = array();
foreach($hero_photo_keys as $key){
    $hero_photos[] = $gallery_items[$key];
}
shuffle($hero_photos);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kaznet — Field data, from rangeland to record</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --maroon-900:#4E1220;
    --maroon-800:#611A2B;
    --maroon-700:#7C2237;
    --maroon-600:#932A42;
    --maroon-500:#A8334C;
    --gold:#D9A441;
    --gold-light:#F2C572;
    --bg:#FAF8F5;
    --bg-alt:#F1ECE4;
    --card:#FFFFFF;
    --ink:#26161C;
    --ink-soft:#6E5C61;
    --line:#E6DED9;
    --radius-s:6px;
    --radius-m:14px;
    /* categorical chart palette, matched to Kaznet admin dashboards */
    --c-blue:#2F6FED;
    --c-teal:#17C3B2;
    --c-gold:#F2A93B;
    --c-pink:#F48FB1;
    --c-purple:#7C5CFC;
    --c-green:#2ECC71;
    --c-sky:#4FC3F7;
    --c-coral:#FF7A59;
  }
  *{box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    margin:0;
    background:var(--bg);
    color:var(--ink);
    font-family:'IBM Plex Sans', -apple-system, sans-serif;
    line-height:1.55;
  }
  h1,h2,h3,h4{
    font-family:'Fraunces', Georgia, serif;
    color:var(--maroon-700);
    margin:0 0 .4em 0;
    font-weight:600;
    letter-spacing:-0.01em;
  }
  p{margin:0 0 1em 0; color:var(--ink-soft); max-width:62ch;}
  a{color:inherit;}
  img,svg{display:block; max-width:100%;}
  .wrap{max-width:1180px; margin:0 auto; padding:0 32px;}
  button{font-family:inherit; cursor:pointer;}
  :focus-visible{outline:3px solid var(--c-blue); outline-offset:2px;}
  table{border-collapse:collapse;}

  /* ---------- NAV ---------- */
  header.site-nav{
    position:sticky; top:0; z-index:100;
    background:var(--maroon-700);
    border-bottom:1px solid var(--maroon-800);
  }
  .nav-inner{
    max-width:1180px; margin:0 auto; padding:14px 32px;
    display:flex; align-items:center; justify-content:space-between;
  }
  .brand{
    display:flex; align-items:center; gap:10px;
    font-family:'Fraunces', serif; font-weight:700; font-size:1.3rem;
    color:#fff; text-decoration:none;
  }
  .brand .mark{width:30px; height:30px;}
  nav.menu{display:flex; align-items:center; justify-content:center; flex:1; gap:6px;}
  .nav-actions{display:flex; align-items:center; gap:10px; flex:none;}
  .nav-item{position:relative;}
  .nav-link{
    background:none; border:none; padding:10px 14px; font-size:0.96rem;
    color:#EFD9DF; font-weight:500; border-radius:var(--radius-s);
    display:flex; align-items:center; gap:5px;
  }
  .nav-link:hover, .nav-link.active{background:rgba(255,255,255,0.12); color:var(--gold-light);}
  .caret{width:9px; height:9px; border-right:1.6px solid currentColor; border-bottom:1.6px solid currentColor; transform:rotate(45deg); margin-top:-3px; opacity:.75;}
  .submenu{
    position:absolute; top:calc(100% + 8px); left:0; min-width:190px;
    background:var(--card); border:1px solid var(--line); border-radius:var(--radius-m);
    box-shadow:0 12px 28px rgba(78,18,32,0.22);
    padding:6px; display:none; flex-direction:column;
  }
  .nav-item.open .submenu{display:flex;}
  .submenu button{
    text-align:left; background:none; border:none; padding:10px 12px; font-size:.92rem;
    border-radius:8px; color:var(--ink-soft); font-weight:500;
  }
  .submenu button:hover{background:var(--bg-alt); color:var(--maroon-700);}

  /* ---------- PAGE / VIEW SWITCHING ---------- */
  .view{display:none;}
  .view.active{display:block;}

  section{padding:76px 0;}
  .section-tight{padding:52px 0;}
  .eyebrow{color:var(--gold); background:var(--maroon-700); display:inline-block; padding:5px 12px; border-radius:999px; font-weight:600; font-size:0.78rem; margin-bottom:14px;}
  .eyebrow.light{background:var(--bg-alt); color:var(--maroon-700);}

  /* ---------- HERO SLIDER ---------- */
  .hero{position:relative; overflow:hidden; background:var(--maroon-800); color:#fff;}
  .slider{position:relative; height:560px;}
  .slide{
    position:absolute; inset:0; opacity:0; transition:opacity .9s ease;
    display:flex; align-items:center;
    background-size:cover; background-position:center;
  }
  .slide::before{
    content:''; position:absolute; inset:0;
    background:linear-gradient(90deg, rgba(42,10,18,0.92) 0%, rgba(42,10,18,0.8) 38%, rgba(42,10,18,0.45) 68%, rgba(42,10,18,0.2) 100%);
  }
  .slide.active{opacity:1; z-index:2;}
  .slide .wrap{position:relative; z-index:1; width:100%;}
  .slide-copy{max-width:560px;}
  .slide-copy .tag{color:var(--gold-light); font-weight:600; letter-spacing:.02em; font-size:.85rem; margin-bottom:14px;}
  .slide-copy h1{color:#fff; font-size:2.7rem; line-height:1.08; max-width:11.5ch;}
  .slide-copy p{color:#EAD9DE; max-width:44ch; font-size:1.06rem;}
  .cta-row{display:flex; gap:14px; margin-top:18px; flex-wrap:wrap;}
  .btn{
    display:inline-flex; align-items:center; gap:8px; padding:12px 22px; border-radius:999px;
    font-weight:600; font-size:.95rem; text-decoration:none; border:1.5px solid transparent;
  }
  .btn-gold{background:var(--gold); color:var(--maroon-900);}
  .btn-gold:hover{background:var(--gold-light);}
  .btn-ghost{border-color:rgba(255,255,255,0.5); color:#fff;}
  .btn-ghost:hover{background:rgba(255,255,255,0.12);}
  .slider-controls{
    position:absolute; bottom:24px; left:0; right:0; z-index:5;
    display:flex; justify-content:center; gap:9px;
  }
  .dot{width:9px; height:9px; border-radius:50%; background:rgba(255,255,255,0.35); border:none; padding:0;}
  .dot.active{background:var(--gold); width:24px; border-radius:5px; transition:width .3s;}
  .slide-arrow{
    position:absolute; top:50%; transform:translateY(-50%); z-index:5;
    background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.3); color:#fff;
    width:42px; height:42px; border-radius:50%; font-size:1.1rem;
  }
  .slide-arrow:hover{background:rgba(255,255,255,0.26);}
  .arrow-l{left:24px;} .arrow-r{right:24px;}

  /* ---------- OVERVIEW ---------- */
  .overview-grid{display:grid; grid-template-columns:1fr 0.85fr; gap:64px; align-items:center;}

  .stat-grid{
    margin-top:56px; display:grid; grid-template-columns:repeat(3,1fr); gap:2px;
    background:var(--line); border:1px solid var(--line); border-radius:var(--radius-m); overflow:hidden;
  }
  .stat-cell{background:var(--card); padding:24px 22px;}
  .stat-cell b{font-family:'Fraunces',serif; font-size:1.9rem; color:var(--maroon-700); display:block;}
  .stat-cell span{font-size:.85rem; color:var(--ink-soft); font-weight:500;}
  .stat-cell.accent{background:var(--maroon-700);}
  .stat-cell.accent b{color:var(--gold);}
  .stat-cell.accent span{color:#EAD9DE;}
  .stat-loading, .metric-loading, .chip-loading{
    display:inline-block; width:2.4em; height:0.9em; border-radius:4px;
    background:linear-gradient(90deg, rgba(0,0,0,0.08) 25%, rgba(0,0,0,0.14) 37%, rgba(0,0,0,0.08) 63%);
    background-size:400% 100%; animation:statShimmer 1.4s ease infinite;
  }
  .metric-pill .metric-loading, .chip .chip-loading{background:linear-gradient(90deg, rgba(255,255,255,0.1) 25%, rgba(255,255,255,0.22) 37%, rgba(255,255,255,0.1) 63%); background-size:400% 100%;}
  @keyframes statShimmer{0%{background-position:100% 50%;} 100%{background-position:0 50%;}}

  /* phone mockup */
  .phone{
    width:270px; margin:0 auto; background:var(--maroon-800); border-radius:34px; padding:12px;
    box-shadow:0 30px 60px rgba(78,18,32,0.32);
  }
  .phone-screen{background:var(--bg); border-radius:24px; overflow:hidden; padding-bottom:14px;}
  .phone-status{display:flex; justify-content:space-between; padding:10px 16px 4px; font-size:.65rem; color:var(--ink-soft);}
  .phone-top{background:var(--maroon-700); color:#fff; padding:10px 16px 16px; display:flex; align-items:center; justify-content:space-between;}
  .phone-top .app-name{font-weight:700; font-size:.9rem; letter-spacing:.04em;}
  .phone-banner{margin:-8px 14px 0; background:#fff; border-radius:10px; padding:12px 14px; text-align:center; box-shadow:0 6px 14px rgba(78,18,32,0.14);}
  .phone-banner small{display:block; color:var(--ink-soft); font-size:.68rem; margin-top:2px;}
  .phone-grid{display:grid; grid-template-columns:1fr 1fr; gap:10px; padding:14px;}
  .phone-card{border-radius:12px; padding:12px; font-size:.72rem;}
  .phone-card b{display:block; font-family:'IBM Plex Sans'; font-size:.82rem; color:var(--ink); margin:6px 0 2px;}
  .phone-card span{color:var(--ink-soft); font-size:.68rem;}
  .phone-card a{color:var(--maroon-700); font-weight:600; font-size:.68rem; text-decoration:underline;}
  .pc-1{background:#F4E3E8;} .pc-2{background:#FBF0D8;} .pc-3{background:#E3EEF2;} .pc-4{background:#EAF6EF;}
  .phone-tabbar{display:flex; justify-content:space-around; padding:10px 6px 2px; border-top:1px solid var(--line); margin:6px 14px 0;}

  /* ---------- ARCHITECTURE ---------- */
  .arch-wrap{background:var(--card); border:1px solid var(--line); border-radius:var(--radius-m); padding:36px; overflow-x:auto;}

  /* ---------- FEATURES ---------- */
  .feat-head{max-width:640px; margin-bottom:44px;}
  .feat-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:2px; background:var(--line); border:1px solid var(--line); border-radius:var(--radius-m); overflow:hidden;}
  .feat-card{background:var(--card); padding:28px 24px; min-height:230px; display:flex; flex-direction:column;}
  .feat-icon{width:38px; height:38px; margin-bottom:16px;}
  .feat-card h4{font-size:1.05rem; margin-bottom:8px;}
  .feat-card p{font-size:.88rem; margin:0;}

  .accordion{border-top:1px solid var(--line);}
  .acc-item{border-bottom:1px solid var(--line);}
  .acc-trigger{
    width:100%; background:none; border:none; padding:22px 4px; text-align:left;
    display:flex; align-items:center; justify-content:space-between; gap:20px;
  }
  .acc-trigger h4{margin:0; font-size:1.12rem; color:var(--maroon-700);}
  .acc-trigger .plus{width:20px; height:20px; position:relative; flex:none;}
  .acc-trigger .plus::before, .acc-trigger .plus::after{content:''; position:absolute; background:var(--gold);}
  .acc-trigger .plus::before{width:20px; height:2.4px; top:9px; border-radius:2px;}
  .acc-trigger .plus::after{width:2.4px; height:20px; left:9px; border-radius:2px; transition:transform .25s;}
  .acc-item.open .plus::after{transform:rotate(90deg);}
  .acc-panel{max-height:0; overflow:hidden; transition:max-height .35s ease;}
  .acc-panel-inner{padding:0 4px 26px;}
  .tag-list{display:flex; flex-wrap:wrap; gap:8px; margin-top:10px;}
  .tag-list span{background:var(--bg-alt); color:var(--maroon-700); font-size:.8rem; font-weight:500; padding:6px 12px; border-radius:999px;}
  .sub-block{margin-top:16px;}
  .sub-block h5{font-family:'IBM Plex Sans'; color:var(--maroon-700); font-size:.95rem; font-weight:700; margin:0 0 4px;}

  /* ---------- DASHBOARDS ---------- */
  .dash-band{background:var(--maroon-900); color:#fff;}
  .dash-band h2{color:#fff;}
  .dash-band > .wrap > p{color:#D8C2C9;}
  .dash-tabs{display:flex; gap:8px; margin:30px 0 30px; flex-wrap:wrap;}
  .dash-tab{background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.22); color:#fff; padding:9px 16px; border-radius:999px; font-size:.86rem; font-weight:500;}
  .dash-tab.active{background:var(--gold); color:var(--maroon-900); border-color:var(--gold); font-weight:700;}
  .dash-panels{position:relative;}
  .dash-panel{display:none;}
  .dash-panel.active{display:block;}
  .dash-intro{display:flex; justify-content:space-between; align-items:flex-end; gap:30px; flex-wrap:wrap; margin-bottom:22px;}
  .dash-intro p{color:#D8C2C9; margin:0; max-width:56ch;}
  .metric-row{display:flex; gap:14px; margin-top:8px; flex-wrap:wrap;}
  .metric-pill{background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.18); border-radius:12px; padding:14px 18px; min-width:130px;}
  .metric-pill b{font-family:'Fraunces',serif; font-size:1.5rem; color:var(--gold); display:block;}
  .metric-pill span{font-size:.76rem; color:#C7B4BA;}
  .chip-row{display:flex; gap:8px; margin-top:16px; flex-wrap:wrap;}
  .chip{background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.16); border-radius:999px; padding:7px 14px; font-size:.78rem; color:#EDE0E4;}
  .chip b{color:var(--gold); font-weight:700; margin-right:5px;}

  .chart-grid{display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-top:26px;}
  .chart-grid.single{grid-template-columns:1fr;}
  .chart-card{background:#fff; border-radius:12px; padding:20px 20px 12px;}
  .chart-card h5{font-family:'IBM Plex Sans'; font-size:.92rem; font-weight:700; color:var(--maroon-700); margin:0 0 10px;}
  .chart-loader{display:flex; align-items:center; justify-content:center; width:100%; height:100%; min-height:120px; gap:9px;}
  .chart-loader span{
    width:10px; height:10px; border-radius:50%; background:var(--maroon-500); display:inline-block;
    animation:chartLoaderBounce 1.1s infinite ease-in-out both;
  }
  .chart-loader span:nth-child(1){animation-delay:-0.24s;}
  .chart-loader span:nth-child(2){animation-delay:-0.12s;}
  .chart-loader span:nth-child(3){animation-delay:0s;}
  @keyframes chartLoaderBounce{
    0%, 80%, 100%{transform:scale(0.55); opacity:0.5;}
    40%{transform:scale(1); opacity:1;}
  }
  .chart-legend{display:flex; gap:14px; flex-wrap:wrap; margin-top:6px; padding-bottom:4px;}
  .chart-legend span{font-size:.72rem; color:var(--ink-soft); display:flex; align-items:center; gap:5px;}
  .legend-dot{width:9px; height:9px; border-radius:50%; display:inline-block;}
  .bar-val{font-size:9px; font-weight:700; fill:var(--ink);}
  .bar-cat{font-size:9.5px; fill:var(--ink-soft);}

  .heat-scroll{overflow-x:auto;}
  table.heatmap{width:100%; font-size:.72rem; border-collapse:collapse;}
  table.heatmap th{text-align:left; padding:6px 10px; color:var(--ink-soft); font-weight:600; white-space:nowrap;}
  table.heatmap td{text-align:center; padding:7px 9px; color:#3a2a1c; font-weight:600; white-space:nowrap;}
  .heat-legend{display:flex; align-items:center; gap:8px; margin-top:12px; font-size:.72rem; color:var(--ink-soft);}
  .heat-bar{width:130px; height:10px; border-radius:5px; background:linear-gradient(90deg,#EFE7A8,#F2C572,#E08A3C,#8C6142);}

  /* ---------- ABOUT ---------- */
  .about-hero{background:var(--bg-alt); padding:56px 0;}
  .about-tabs{display:flex; gap:10px; margin-top:10px; flex-wrap:wrap;}
  .about-tab{background:var(--card); border:1px solid var(--line); padding:10px 18px; border-radius:999px; font-size:.9rem; font-weight:600; color:var(--ink-soft);}
  .about-tab.active{background:var(--maroon-700); color:#fff; border-color:var(--maroon-700);}
  .about-view{display:none;}
  .about-view.active{display:block;}

  .team-grid{display:grid; grid-template-columns:repeat(4,1fr); gap:26px; margin-top:20px;}
  .team-card{background:var(--card); border:1px solid var(--line); border-radius:var(--radius-m); padding:22px; text-align:left;}
  .avatar{width:56px; height:56px; border-radius:50%; margin-bottom:14px; display:flex; align-items:center; justify-content:center; font-family:'Fraunces',serif; font-weight:600; color:#fff; font-size:1.2rem;}
  .team-card h4{font-size:1rem; margin-bottom:2px;}
  .team-card .role{color:var(--maroon-700); font-size:.82rem; font-weight:600; margin-bottom:10px; display:block;}
  .team-card p{font-size:.85rem; margin:0;}

  .timeline{position:relative; margin-top:30px; padding-left:28px; border-left:2px solid var(--line);}
  .tl-item{position:relative; padding-bottom:34px;}
  .tl-item::before{content:''; position:absolute; left:-34px; top:3px; width:12px; height:12px; border-radius:50%; background:var(--gold); border:3px solid var(--bg);}
  .tl-item .yr{font-family:'Fraunces',serif; color:var(--maroon-700); font-weight:700; font-size:1.1rem;}

  .contact-grid{display:grid; grid-template-columns:1fr 1fr; gap:50px; margin-top:20px;}
  .info-list{list-style:none; padding:0; margin:20px 0 0;}
  .info-list li{padding:12px 0; border-top:1px solid var(--line); font-size:.92rem;}
  .info-list li b{display:block; color:var(--maroon-700); font-size:.82rem; margin-bottom:2px;}
  .field{margin-bottom:16px;}
  .field label{display:block; font-size:.82rem; font-weight:600; color:var(--maroon-700); margin-bottom:6px;}
  .field input, .field textarea{
    width:100%; border:1.5px solid var(--line); border-radius:8px; padding:11px 13px;
    font-family:inherit; font-size:.92rem; background:#fff; color:var(--ink);
  }
  .field textarea{resize:vertical; min-height:100px;}

  /* ---------- BLOG ---------- */
  .blog-grid{display:grid; grid-template-columns:1.3fr 1fr 1fr; gap:24px; margin-top:30px;}
  .blog-card{background:var(--card); border:1px solid var(--line); border-radius:var(--radius-m); overflow:hidden; display:flex; flex-direction:column; text-decoration:none;}
  .blog-card:hover{box-shadow:0 10px 24px rgba(78,18,32,0.12);}
  .blog-card.feature{grid-row:span 2;}
  .blog-thumb{height:150px;}
  .blog-card.feature .blog-thumb{height:230px;}
  .blog-body{padding:20px; display:flex; flex-direction:column; gap:8px; flex:1;}
  .blog-cat{font-size:.74rem; font-weight:700; color:var(--maroon-700); letter-spacing:.02em;}
  .blog-card h4{font-size:1.02rem; margin:0;}
  .blog-card.feature h4{font-size:1.35rem;}
  .blog-meta{font-size:.78rem; color:var(--ink-soft); margin-top:auto;}

  /* ---------- PUBLICATIONS ---------- */
  .pub-filter{display:flex; gap:8px; margin:26px 0; flex-wrap:wrap;}
  .pub-filter button{background:var(--card); border:1px solid var(--line); padding:9px 16px; border-radius:999px; font-size:.86rem; font-weight:600; color:var(--ink-soft);}
  .pub-filter button.active{background:var(--maroon-700); color:#fff; border-color:var(--maroon-700);}
  .pub-table{border-top:1px solid var(--line);}
  .pub-row{display:grid; grid-template-columns:90px 1fr 160px 110px; gap:20px; align-items:center; padding:20px 4px; border-bottom:1px solid var(--line);}
  .pub-tag{font-size:.72rem; font-weight:700; padding:5px 10px; border-radius:6px; text-align:center; color:#fff;}
  .pub-row h4{margin:0 0 4px; font-size:1rem;}
  .pub-row p{margin:0; font-size:.84rem;}
  .pub-date{font-size:.84rem; color:var(--ink-soft);}
  .pub-dl{font-size:.85rem; font-weight:700; color:var(--maroon-700); text-decoration:none; justify-self:end;}

  /* ---------- GALLERY ---------- */
  .gallery-grid{display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-top:26px;}
  .gallery-item{position:relative; border-radius:var(--radius-m); overflow:hidden; cursor:pointer; background:var(--bg-alt); aspect-ratio:4/3; border:none; padding:0; display:block; width:100%;}
  .gallery-item img{width:100%; height:100%; object-fit:cover; display:block; transition:transform .35s ease;}
  .gallery-item:hover img{transform:scale(1.06);}
  .gallery-caption{position:absolute; left:0; right:0; bottom:0; padding:14px 16px 12px; background:linear-gradient(180deg, rgba(78,18,32,0) 0%, rgba(42,10,18,0.85) 100%); color:#fff; font-size:.84rem; font-weight:600; text-align:left;}
  .lightbox{position:fixed; inset:0; background:rgba(38,22,28,0.92); display:none; align-items:center; justify-content:center; z-index:300; padding:40px;}
  .lightbox.open{display:flex;}
  .lightbox-inner{position:relative; max-width:min(1100px,90vw); max-height:86vh;}
  .lightbox-inner img{display:block; max-width:100%; max-height:86vh; border-radius:12px; box-shadow:0 30px 60px rgba(0,0,0,0.4); margin:0 auto;}
  .lightbox-caption{margin-top:14px; text-align:center; color:#EAD9DE; font-size:.92rem;}
  .lightbox-close{position:absolute; top:-18px; right:-18px; background:var(--gold); border:none; color:var(--maroon-900); width:38px; height:38px; border-radius:50%; font-size:1.2rem; font-weight:700; line-height:1;}

  footer{background:var(--maroon-900); color:#D8C2C9; padding:56px 0 28px; margin-top:40px;}
  .footer-grid{display:grid; grid-template-columns:1.4fr 1fr 1fr 1fr; gap:36px;}
  .footer-grid h5{color:#fff; font-family:'IBM Plex Sans'; font-size:.86rem; margin:0 0 14px; font-weight:700;}
  .footer-grid ul{list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:9px;}
  .footer-grid a{color:#C7B4BA; text-decoration:none; font-size:.88rem;}
  .footer-grid a:hover{color:#fff;}
  .footer-bottom{border-top:1px solid rgba(255,255,255,0.14); margin-top:40px; padding-top:22px; font-size:.8rem; color:#9C7E86; display:flex; justify-content:space-between; flex-wrap:wrap; gap:10px;}

  @media (max-width:900px){
    nav.menu{display:none;}
    .slide::before{background:linear-gradient(180deg, rgba(42,10,18,0.55) 0%, rgba(42,10,18,0.88) 70%);}
    .overview-grid, .feat-grid, .contact-grid, .team-grid, .blog-grid, .chart-grid, .stat-grid, .gallery-grid{grid-template-columns:1fr;}
    .blog-card.feature{grid-row:auto;}
    .footer-grid{grid-template-columns:1fr 1fr;}
    .pub-row{grid-template-columns:1fr; text-align:left;}
    .pub-dl{justify-self:start;}
  }
</style>
</head>
<body>

<!-- ===================== NAV ===================== -->
<header class="site-nav">
  <div class="nav-inner">
    <a href="#" class="brand" onclick="goHome(event)">
      <svg class="mark" viewBox="0 0 40 40" fill="none">
        <circle cx="20" cy="20" r="19" fill="#611A2B"/>
        <path d="M12 24c2-8 5-11 8-13 3 2 6 5 8 13" stroke="#D9A441" stroke-width="2" fill="none" stroke-linecap="round"/>
        <path d="M20 11v6" stroke="#D9A441" stroke-width="2" stroke-linecap="round"/>
      </svg>
      Kaznet
    </a>
    <nav class="menu">
      <div class="nav-item"><button class="nav-link active" data-view="home" onclick="showView('home', this)">Home</button></div>
      <div class="nav-item" id="aboutNavItem">
        <button class="nav-link" onclick="toggleSubmenu(event)">About us <span class="caret"></span></button>
        <div class="submenu">
          <button onclick="showView('about', document.querySelector('[data-view=about-nav]')); showAboutTab('team')">Team Kaznet</button>
          <button onclick="showView('about', document.querySelector('[data-view=about-nav]')); showAboutTab('history')">History</button>
          <button onclick="showView('about', document.querySelector('[data-view=about-nav]')); showAboutTab('contact')">Contact us</button>
        </div>
      </div>
      <div class="nav-item"><button class="nav-link" data-view="about-nav" style="display:none"></button></div>
      <div class="nav-item"><button class="nav-link" data-view="blog" onclick="showView('blog', this)">Blog</button></div>
      <div class="nav-item"><button class="nav-link" data-view="publications" onclick="showView('publications', this)">Publications</button></div>
      <div class="nav-item"><button class="nav-link" data-view="gallery" onclick="showView('gallery', this)">Gallery</button></div>
    </nav>
    <div class="nav-actions">
      <a href="https://drive.google.com/file/d/1THXKP90HEazl8PGDd0UUQf8GcB0vc09t/view?usp=sharing" target="_blank" class="btn btn-gold" style="padding:10px 20px;">Get the app</a>
      <a href="<?php echo base_url('login'); ?>" class="btn btn-gold" style="padding:10px 20px;">Login</a>
    </div>
  </div>
</header>

<!-- ===================== HOME ===================== -->
<main id="home" class="view active">

  <!-- HERO SLIDER -->
  <section class="hero" style="padding:0;">
    <div class="slider" id="slider">

      <div class="slide active" style="background-image:url('<?php echo gallery_thumb_url($hero_photos[0]['file']); ?>');">
        <div class="wrap">
          <div class="slide-copy">
            <div class="tag">Field data collection</div>
            <h1>Data from the rangeland, in real time</h1>
            <p>Kaznet turns every household visit, market survey and pasture check into structured data — collected offline, verified on the ground, and synced the moment a signal returns.</p>
            <div class="cta-row">
              <a href="#" class="btn btn-gold">See how it works</a>
              <a href="#" class="btn btn-ghost">Download for Android</a>
            </div>
          </div>
        </div>
      </div>

      <div class="slide" style="background-image:url('<?php echo gallery_thumb_url($hero_photos[1]['file']); ?>');">
        <div class="wrap">
          <div class="slide-copy">
            <div class="tag">Structured workflow</div>
            <h1>Every task tracked, every submission verified</h1>
            <p>Cluster admins assign tasks by location, contributors submit from the field, and nothing reaches the record until it clears an approval workflow built for accuracy.</p>
            <div class="cta-row">
              <a href="#" class="btn btn-gold">Explore key features</a>
              <a href="#" class="btn btn-ghost">Talk to our team</a>
            </div>
          </div>
        </div>
      </div>

      <div class="slide" style="background-image:url('<?php echo gallery_thumb_url($hero_photos[2]['file']); ?>');">
        <div class="wrap">
          <div class="slide-copy">
            <div class="tag">From dust to dashboard</div>
            <h1>Turning submissions into decisions</h1>
            <p>Household, market and rangeland data flow into live dashboards — so cluster teams and policymakers see trends the same week they happen, not the next season.</p>
            <div class="cta-row">
              <a href="#" class="btn btn-gold">View sample dashboards</a>
              <a href="#" class="btn btn-ghost">Read our publications</a>
            </div>
          </div>
        </div>
      </div>

    </div>
    <button class="slide-arrow arrow-l" onclick="moveSlide(-1)" aria-label="Previous slide">‹</button>
    <button class="slide-arrow arrow-r" onclick="moveSlide(1)" aria-label="Next slide">›</button>
    <div class="slider-controls" id="sliderDots"></div>
  </section>

  <!-- OVERVIEW -->
  <section id="overview">
    <div class="wrap">
      <div class="overview-grid">
        <div>
          <div class="eyebrow light">Overview</div>
          <h2 style="font-size:2.1rem; max-width:14ch;">One system, from the pasture to the policy table</h2>
          <p>KAZNET is a mobile and web-based application designed for seamless data collection, management, and dissemination of high-frequency information. It enables contributors to collect field data through assigned tasks, while administrators oversee approvals and task assignments. </p>

          </p>The system supports offline data collection, ensuring flexibility in various field conditions, and provides a structured approval workflow to maintain data accuracy and integrity. With real-time synchronization, KAZNET ensures efficient and secure data management, while facilitating timely dissemination of actionable information to communities and stakeholders for informed decision-making.</p>
        </div>
        <div class="phone">
          <div class="phone-screen">
            <div class="phone-status"><span>4:22</span><span>●●● ᴴ ᐧ 🔋</span></div>
            <div class="phone-top">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="4" stroke="#fff" stroke-width="1.6"/><path d="M4 20c1.5-4 5-6 8-6s6.5 2 8 6" stroke="#fff" stroke-width="1.6" fill="none"/></svg>
              <span class="app-name">KAZNET</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 2a6 6 0 00-6 6v4l-2 4h16l-2-4V8a6 6 0 00-6-6z" stroke="#fff" stroke-width="1.5" fill="none"/></svg>
            </div>
            <div class="phone-banner">
              Contributor: Live Cbr
              <small>Location · Bada Arero – Guto, Ethiopia</small>
            </div>
            <div class="phone-grid">
              <div class="phone-card pc-1"><b>Respondent</b><span>Registration</span><br><a href="#">See all</a></div>
              <div class="phone-card pc-2"><b>To-Do</b><span>Assigned tasks</span><br><a href="#">See all</a></div>
              <div class="phone-card pc-3"><b>Saved</b><span>Draft entries</span><br><a href="#">See all</a></div>
              <div class="phone-card pc-4"><b>Submitted</b><span>Completed tasks</span><br><a href="#">See all</a></div>
            </div>
            <div class="phone-tabbar">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 11l8-7 8 7v9a1 1 0 01-1 1h-4v-6H9v6H5a1 1 0 01-1-1z" fill="#7C2237"/></svg>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h10" stroke="#C7B4BA" stroke-width="2" stroke-linecap="round"/></svg>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="5" y="5" width="14" height="14" rx="3" stroke="#C7B4BA" stroke-width="2"/></svg>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="#C7B4BA" stroke-width="2"/></svg>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M4 17l5-6 4 4 7-9" stroke="#C7B4BA" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
            </div>
          </div>
        </div>
      </div>

      <!-- 9-stat overview grid -->
      <div class="stat-grid">
        <div class="stat-cell accent"><b>3</b><span>Countries</span></div>
        <div class="stat-cell"><b id="statLocations" class="stat-loading">&nbsp;</b><span>Locations (UAIs)</span></div>
        <div class="stat-cell"><b id="statContributors" class="stat-loading">&nbsp;</b><span>Contributors</span></div>
        <div class="stat-cell"><b id="statHouseholds" class="stat-loading">&nbsp;</b><span>Households</span></div>
        <div class="stat-cell"><b id="statTransectPastures" class="stat-loading">&nbsp;</b><span>Transect pastures</span></div>
        <div class="stat-cell"><b id="statMilkProduction" class="stat-loading">&nbsp;</b><span>Milk production entries</span></div>
        <div class="stat-cell"><b id="statBodyConditionWeight" class="stat-loading">&nbsp;</b><span>Body condition &amp; weight entries</span></div>
        <div class="stat-cell"><b id="statLivestockPricesQuality" class="stat-loading">&nbsp;</b><span>Livestock prices &amp; quality entries</span></div>
        <div class="stat-cell"><b id="statLivestockVolumes" class="stat-loading">&nbsp;</b><span>Livestock volumes recorded</span></div>
      </div>
    </div>
  </section>

  <!-- ARCHITECTURE (moved above Key Features) -->
  <section>
    <div class="wrap">
      <div class="eyebrow light">How it fits together</div>
      <h2 style="font-size:2rem; max-width:20ch;">Mobile app to web app, in three stages</h2>
      <p>Data moves from the field, through validation and approval, into reports that inform decisions.</p>

      <div class="arch-wrap">
        <svg width="100%" viewBox="0 0 1080 300" xmlns="http://www.w3.org/2000/svg" font-family="IBM Plex Sans">
          <!-- Stage 1: Input -->
          <rect x="10" y="20" width="250" height="260" rx="14" fill="#F1ECE4" stroke="#E6DED9" stroke-width="1.5"/>
          <text x="135" y="52" text-anchor="middle" fill="#7C2237" font-size="15" font-weight="700">1. Mobile app — input</text>
          <g font-size="12.5" fill="#6E5C61">
            <rect x="34" y="70" width="202" height="34" rx="8" fill="#fff" stroke="#E6DED9"/><text x="135" y="91" text-anchor="middle">Households</text>
            <rect x="34" y="112" width="202" height="34" rx="8" fill="#fff" stroke="#E6DED9"/><text x="135" y="133" text-anchor="middle">Household activities</text>
            <rect x="34" y="154" width="202" height="34" rx="8" fill="#fff" stroke="#E6DED9"/><text x="135" y="175" text-anchor="middle">Market activities</text>
            <rect x="34" y="196" width="202" height="34" rx="8" fill="#fff" stroke="#E6DED9"/><text x="135" y="212" text-anchor="middle"><tspan x="135" dy="0">Transect pastures &amp;</tspan><tspan x="135" dy="14">forage conditions</tspan></text>
          </g>

          <path d="M262 150h48" stroke="#D9A441" stroke-width="2.5" marker-end="url(#arrow)"/>

          <!-- Stage 2: Processing -->
          <rect x="312" y="20" width="230" height="260" rx="14" fill="#F1ECE4" stroke="#E6DED9" stroke-width="1.5"/>
          <text x="427" y="52" text-anchor="middle" fill="#7C2237" font-size="15" font-weight="700">2. Data processing</text>
          <rect x="334" y="90" width="186" height="60" rx="10" fill="#17C3B2"/>
          <text x="427" y="115" text-anchor="middle" fill="#0F3E39" font-size="13" font-weight="700">Data validation</text>
          <text x="427" y="134" text-anchor="middle" fill="#0F3E39" font-size="11">Mobile side</text>
          <path d="M427 150v20" stroke="#D9A441" stroke-width="2.5" marker-end="url(#arrow)"/>
          <rect x="334" y="176" width="186" height="60" rx="10" fill="#7C2237"/>
          <text x="427" y="201" text-anchor="middle" fill="#fff" font-size="13" font-weight="600">Storage &amp; approval</text>
          <text x="427" y="220" text-anchor="middle" fill="#EAD9DE" font-size="11">Web side</text>

          <path d="M544 150h48" stroke="#D9A441" stroke-width="2.5" marker-end="url(#arrow)"/>

          <!-- Stage 3: Web app -->
          <rect x="594" y="20" width="230" height="260" rx="14" fill="#F1ECE4" stroke="#E6DED9" stroke-width="1.5"/>
          <text x="709" y="52" text-anchor="middle" fill="#7C2237" font-size="15" font-weight="700">3. Web app — storage</text>
          <text x="709" y="70" text-anchor="middle" fill="#6E5C61" font-size="11.5">Cluster admin review &amp; sync</text>
          <rect x="616" y="90" width="186" height="146" rx="10" fill="#fff" stroke="#E6DED9"/>
          <circle cx="655" cy="118" r="7" fill="#2ECC71"/><text x="672" y="122" font-size="11.5" fill="#6E5C61">Approved records</text>
          <circle cx="655" cy="146" r="7" fill="#F2A93B"/><text x="672" y="150" font-size="11.5" fill="#6E5C61">Pending review</text>
          <circle cx="655" cy="174" r="7" fill="#FF7A59"/><text x="672" y="178" font-size="11.5" fill="#6E5C61">Returned / rejected</text>
          <circle cx="655" cy="202" r="7" fill="#2F6FED"/><text x="672" y="206" font-size="11.5" fill="#6E5C61">Synced datasets</text>

          <path d="M826 150h48" stroke="#D9A441" stroke-width="2.5" marker-end="url(#arrow)"/>

          <!-- Stage 4: Output -->
          <rect x="876" y="20" width="194" height="260" rx="14" fill="#4E1220"/>
          <text x="973" y="52" text-anchor="middle" fill="#fff" font-size="15" font-weight="700">4. Output</text>
          <rect x="896" y="86" width="154" height="70" rx="10" fill="rgba(255,255,255,0.09)" stroke="rgba(255,255,255,0.25)"/>
          <text x="973" y="116" text-anchor="middle" fill="#fff" font-size="12.5" font-weight="600">Data management</text>
          <text x="973" y="134" text-anchor="middle" fill="#D8C2C9" font-size="10.5">Structured records</text>
          <rect x="896" y="168" width="154" height="70" rx="10" fill="rgba(255,255,255,0.09)" stroke="rgba(255,255,255,0.25)"/>
          <text x="973" y="196" text-anchor="middle" fill="#fff" font-size="12.5" font-weight="600"><tspan x="973">Data &amp; payment</tspan></text>
          <text x="973" y="212" text-anchor="middle" fill="#fff" font-size="12.5" font-weight="600">reports</text>

          <defs>
            <marker id="arrow" markerWidth="10" markerHeight="10" refX="7" refY="3" orient="auto">
              <path d="M0,0 L7,3 L0,6 Z" fill="#D9A441"/>
            </marker>
          </defs>
        </svg>
      </div>
    </div>
  </section>

  <!-- KEY FEATURES -->
  <section style="background:var(--bg-alt);">
    <div class="wrap">
      <div class="feat-head">
        <div class="eyebrow light">Key features</div>
        <h2 style="font-size:2rem;">Built for the realities of field work</h2>
        <p>Four pillars carry Kaznet from a herder's compound to a policymaker's desk.</p>
      </div>

      <div class="feat-grid">
        <div class="feat-card">
          <svg class="feat-icon" viewBox="0 0 40 40" fill="none"><rect x="4" y="2" width="24" height="36" rx="4" stroke="#7C2237" stroke-width="2"/><path d="M4 30h24" stroke="#7C2237" stroke-width="2"/><circle cx="16" cy="34" r="1.6" fill="#7C2237"/><path d="M30 12l6 6-6 6" stroke="#17C3B2" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <h4>Data collection</h4>
          <p>Offline-first submission with role-based logins, task and location assignment, and an interface built for low-connectivity conditions.</p>
        </div>
        <div class="feat-card">
          <svg class="feat-icon" viewBox="0 0 40 40" fill="none"><path d="M10 15a10 10 0 0120 0v9l4 6H6l4-6z" stroke="#2F6FED" stroke-width="2" fill="none" stroke-linejoin="round"/><path d="M16 34a4 4 0 008 0" stroke="#2F6FED" stroke-width="2" fill="none"/><circle cx="28" cy="10" r="4" fill="#D9A441"/></svg>
          <h4>Real-time notifications</h4>
          <p>Contributors are alerted the moment a task is assigned or a submission is returned with review remarks from the cluster admin.</p>
        </div>
        <div class="feat-card">
          <svg class="feat-icon" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="14" r="6" stroke="#7C2237" stroke-width="2"/><path d="M8 34c1-8 6-12 12-12s11 4 12 12" stroke="#7C2237" stroke-width="2" fill="none"/><rect x="24" y="4" width="12" height="9" rx="2" stroke="#D9A441" stroke-width="2"/></svg>
          <h4>Dissemination users</h4>
          <p>A restricted role for viewing and retrieving approved reports and datasets — built for analysis, not data entry.</p>
        </div>
        <div class="feat-card">
          <svg class="feat-icon" viewBox="0 0 40 40" fill="none"><rect x="4" y="6" width="14" height="14" rx="3" stroke="#F2A93B" stroke-width="2"/><rect x="22" y="6" width="14" height="14" rx="3" stroke="#2F6FED" stroke-width="2"/><rect x="4" y="24" width="14" height="10" rx="3" stroke="#17C3B2" stroke-width="2"/><rect x="22" y="24" width="14" height="10" rx="3" stroke="#7C2237" stroke-width="2"/></svg>
          <h4>Data management</h4>
          <p>Household, market and rangeland records organised into a single structure, ready for approval and reporting.</p>
        </div>
      </div>

      <!-- accordion for data management detail -->
      <div style="margin-top:60px;">
        <div class="eyebrow light">Inside data management</div>
        <h3 style="font-size:1.5rem; margin-bottom:6px;">Three categories, one structure</h3>
        <p>Household, market and rangeland data are collected through distinct task sets, each feeding the same approval workflow.</p>

        <div class="accordion">
          <div class="acc-item open">
            <button class="acc-trigger" onclick="toggleAcc(this)">
              <h4>Household tasks</h4><span class="plus"></span>
            </button>
            <div class="acc-panel">
              <div class="acc-panel-inner">
                <p>Captures information at the household level — livestock, crops, water usage, nutrition, income and expenditure — vital for understanding household economic activity and resource use.</p>
                <div class="tag-list">
                  <span>Milk production</span><span>Body condition &amp; weight</span><span>MUAC</span><span>rCSI</span>
                  <span>Livestock births &amp; deaths</span><span>Livestock feeds &amp; water</span>
                  <span>Crops, water, income &amp; expenditure</span><span>Conflict exposure</span><span>Migration, disease and land use task</span>
                </div>
              </div>
            </div>
          </div>
          <div class="acc-item">
            <button class="acc-trigger" onclick="toggleAcc(this)">
              <h4>Market tasks</h4><span class="plus"></span>
            </button>
            <div class="acc-panel">
              <div class="acc-panel-inner">
                <p>Monitors livestock and commodity markets, capturing information on prices, trade volumes, livestock body conditions, and market dynamics to inform market decisions, livelihood planning, and evidence-based policymaking.</p>
                <div class="tag-list">
                  <span>Livestock prices &amp; quality</span><span>Prices of index commodities</span><span>Livestock volumes</span>
                </div>
              </div>
            </div>
          </div>
          <div class="acc-item">
            <button class="acc-trigger" onclick="toggleAcc(this)">
              <h4>Rangeland tasks</h4><span class="plus"></span>
            </button>
            <div class="acc-panel">
              <div class="acc-panel-inner">
                <p>Monitors forage availability and grazing pressure to support sustainable rangeland management.</p>
                <div class="sub-block">
                  <h5>Transect forage conditions</h5>
                  <p style="margin:0;">Tracks forage availability, quality, suitability, and grazing pressure across common grazing areas, dry- and wet-season grazing zones, and livestock migration routes, helping assess seasonal pasture variations and promote sustainable grazing practices.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- DASHBOARDS -->
  <section class="dash-band">
    <div class="wrap">
      <div class="eyebrow">Dashboards</div>
      <h2 style="max-width:20ch;">A high-level view of tasks, users and trends</h2>
      <p style="max-width:60ch;">The overview highlights key metrics and performance indicators across the platform, organised into four tabs.</p>

      <div class="dash-tabs" id="dashTabs">
        <button class="dash-tab active" onclick="showDash('users', this)">Users</button>
        <button class="dash-tab" onclick="showDash('households', this)">Households</button>
        <button class="dash-tab" onclick="showDash('markets', this)">Markets</button>
        <button class="dash-tab" onclick="showDash('transect', this)">Transect pastures</button>
      </div>

      <div class="dash-panels">

        <!-- USERS -->
        <div class="dash-panel active" id="dash-users">
          <div class="dash-intro">
            <div>
              <h3 style="color:#fff;">Platform activity at a glance</h3>
              <p>Key metrics and performance indicators on tasks, users, feedback trends and system activity — a high-level pulse of the platform.</p>
            </div>
            <div class="metric-row">
              <div class="metric-pill"><b id="metricContributorsUsers" class="metric-loading">&nbsp;</b><span>Contributors</span></div>
              <div class="metric-pill"><b id="metricHouseholdsUsers" class="metric-loading">&nbsp;</b><span>Households</span></div>
            </div>
          </div>
          <div class="chart-grid single">
            <div class="chart-card">
              <h5>UAI wise — number of contributors</h5>
              <div id="uaiContributorsChart" style="width:100%;height:300px;"><?php echo $chart_loader; ?></div>
            </div>
          </div>
        </div>

        <!-- HOUSEHOLDS -->
        <div class="dash-panel" id="dash-households">
          <div class="dash-intro">
            <div>
              <h3 style="color:#fff;">Household</h3>
              <p>Completed household tasks and submissions across demographic detail and survey responses.</p>
            </div>
            <div class="metric-row">
              <div class="metric-pill"><b id="metricLocationsHH" class="metric-loading">&nbsp;</b><span>Locations</span></div>
              <div class="metric-pill"><b id="metricHouseholdsHH" class="metric-loading">&nbsp;</b><span>Households</span></div>
            </div>
          </div>
          <div class="chip-row">
            <span class="chip"><b id="chipMilkProduction" class="chip-loading">&nbsp;</b>Milk production</span>
            <span class="chip"><b id="chipBodyConditionWeight" class="chip-loading">&nbsp;</b>Body condition &amp; weight</span>
            <span class="chip"><b id="chipMuac" class="chip-loading">&nbsp;</b>MUAC</span>
            <span class="chip"><b id="chipRcsi" class="chip-loading">&nbsp;</b>rCSI</span>
            <span class="chip"><b id="chipBirthsDeaths" class="chip-loading">&nbsp;</b>Births &amp; deaths</span>
            <span class="chip"><b id="chipFeedsWater" class="chip-loading">&nbsp;</b>Feeds &amp; water</span>
            <span class="chip"><b id="chipCropsWaterIncome" class="chip-loading">&nbsp;</b>Crops, water &amp; income</span>
            <span class="chip"><b id="chipConflictExposure" class="chip-loading">&nbsp;</b>Conflict exposure</span>
          </div>

          <div class="chart-grid">
            <div class="chart-card">
              <h5>Milk production &amp; sale (in litres)</h5>
              <div id="milkProductionChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>Births &amp; deaths</h5>
              <div id="birthsDeathsChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>Livestock Composition by Sex — Camel, Goat &amp; Sheep</h5>
              <div id="livestockGender1Chart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>Livestock Composition by Sex — Cattle</h5>
              <div id="livestockGender2Chart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>Sales</h5>
              <div id="animalSalesChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>Purchases</h5>
              <div id="animalPurchasesChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>MUAC measurement distribution</h5>
              <div id="muacMeasurementChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>Women/caregivers consuming ≥5 food groups</h5>
              <div id="foodGroupsChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>
          </div>
        </div>

        <!-- MARKETS -->
        <div class="dash-panel" id="dash-markets">
          <div class="dash-intro">
            <div>
              <h3 style="color:#fff;">Market</h3>
              <p>Economic factors and trends across livestock and commodity markets — demand, supply, prices and volumes.</p>
            </div>
            <div class="metric-row">
              <div class="metric-pill"><b>24</b><span>Markets</span></div>
            </div>
          </div>
          <div class="chip-row">
            <span class="chip"><b id="chipLivestockPricesQuality" class="chip-loading">&nbsp;</b>Livestock prices &amp; quality</span>
            <span class="chip"><b id="chipIndexCommodities" class="chip-loading">&nbsp;</b>Prices of index commodities</span>
            <span class="chip"><b id="chipLivestockVolumes" class="chip-loading">&nbsp;</b>Livestock volumes</span>
          </div>

          <div class="chart-grid">
            <div class="chart-card">
              <h5>Final selling price — Camel (local currency)</h5>
              <div id="camelSellingPriceChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>Final selling price — Goats</h5>
              <div id="goatsSellingPriceChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>

            <div class="chart-card">
              <h5>Cattle milk — UAI distribution (price / month)</h5>
              <div class="heat-scroll">
                <table class="heatmap" id="cattleMilkUaiTable"><tr><td style="padding:20px;"><?php echo $chart_loader; ?></td></tr></table>
              </div>
              <div class="heat-legend"><span>Low</span><span class="heat-bar"></span><span>High</span></div>
            </div>

            <div class="chart-card">
              <h5>Wheat grain — UAI distribution (price / kg)</h5>
              <div class="heat-scroll">
                <table class="heatmap" id="wheatUaiTable"><tr><td style="padding:20px;"><?php echo $chart_loader; ?></td></tr></table>
              </div>
              <div class="heat-legend"><span>Low</span><span class="heat-bar"></span><span>High</span></div>
            </div>
          </div>
        </div>

        <!-- TRANSECT PASTURES -->
        <div class="dash-panel" id="dash-transect">
          <div class="dash-intro">
            <div>
              <h3 style="color:#fff;">Transect pastures</h3>
              <p>Forage availability, grazing pressure and protected-area status along fixed survey routes.</p>
            </div>
            <div class="metric-row">
              <div class="metric-pill"><b id="metricRangelandRegistered" class="metric-loading">&nbsp;</b><span>Transects registered</span></div>
              <div class="metric-pill"><b id="metricForageCondition" class="metric-loading">&nbsp;</b><span>Forage condition entries</span></div>
            </div>
          </div>

          <div class="chart-grid">
            <div class="chart-card">
              <h5>Animal types currently grazing</h5>
              <div id="grazingAnimalTypesChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>
            <div class="chart-card">
              <h5>Protected grazing area</h5>
              <div id="protectedGrazingChart" style="width:100%;height:260px;"><?php echo $chart_loader; ?></div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</main>

<!-- ===================== ABOUT US ===================== -->
<section id="about" class="view">
  <div class="about-hero">
    <div class="wrap">
      <div class="eyebrow light">About us</div>
      <h1 style="font-size:2.2rem;">The people and the path behind Kaznet</h1>
      <p>Kaznet is built by a small, field-tested team working directly with pastoralist communities, cluster administrators and data users.</p>
      <div class="about-tabs">
        <button class="about-tab active" onclick="showAboutTab('team')">Team Kaznet</button>
        <button class="about-tab" onclick="showAboutTab('history')">History</button>
        <button class="about-tab" onclick="showAboutTab('contact')">Contact us</button>
      </div>
    </div>
  </div>

  <div class="wrap" style="padding:56px 0;">

    <div class="about-view active" id="about-team">
      <h2 style="font-size:1.7rem;">Team Kaznet</h2>
      <p>A cross-disciplinary team spanning field operations, data engineering and rangeland science.</p>
      <div class="team-grid">
        <div class="team-card">
          <div class="avatar" style="background:#7C2237;">KS</div>
          <h4>Kelvin Mashisia Shikuku</h4><span class="role">Senior Scientist – Economist; Theme Lead, Risk Management for Vulnerable Populations</span>
          <p>Leads research on climate risk management, livestock insurance, anticipatory action and digital innovations, advancing evidence-based solutions that strengthen resilience and livelihoods among vulnerable populations across sub-Saharan Africa.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#2F6FED;">MO</div>
          <h4>Meshack Baraza Obonyo</h4><span class="role">KAZNET Initiative Coordinator | Economist</span>
          <p>Coordinates KAZNET research and implementation across the Horn of Africa and West Africa, overseeing field operations, data quality, market intelligence, partnerships and digital information dissemination to strengthen pastoral livelihoods and evidence-based decision-making.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#17C3B2;">GW</div>
          <h4>Gobu Wako</h4><span class="role">Research Project Coordinator | Ethiopia</span>
          <p>Coordinates research implementation, field operations and institutional partnerships in Ethiopia, supporting the delivery of climate resilience, pastoral livelihoods and risk management initiatives.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#D9A441;">SD</div>
          <h4>Sam Derbyshire</h4><span class="role">Postdoctoral Fellow | Triggers for Anticipatory Action</span>
          <p>Conducts research on early warning systems and triggers for anticipatory action, integrating scientific evidence and local knowledge to improve preparedness and timely responses to climate-related shocks in vulnerable communities.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#7C2237;">DG</div>
          <h4>Diba Kone Galgallo</h4><span class="role">Research Associate II | Markets and Capacity Development</span>
          <p>Supports livestock market research, digital market information systems and capacity development, strengthening data-driven decision-making, stakeholder engagement and market resilience in pastoral and dryland communities.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#2F6FED;">IO</div>
          <h4>Ibrahim Ochenje</h4><span class="role">Research Officer II | Risk Management for Vulnerable Populations</span>
          <p>Supports research on climate risk management and pastoral resilience through field coordination, data analysis, quality assurance and stakeholder engagement, contributing to evidence-based interventions across sub-Saharan Africa.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#17C3B2;">AB</div>
          <h4>Abdiaziz Bulle</h4><span class="role">Super Contributor | Kenya</span>
          <p>Coordinates livestock market data collection, supports contributors, and oversees data validation and quality checks to ensure accurate reporting of livestock prices, trade volumes, and market conditions. Also coordinates community-level dissemination of market information.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#D9A441;">PL</div>
          <h4>Peter Lesaringong'</h4><span class="role">Super Contributor | Kenya</span>
          <p>Coordinates household and rangeland data collection, supports contributors, and oversees data validation and quality checks to ensure reliable reporting on pastoral livelihoods, forage conditions, and grazing dynamics. Also coordinates community-level information dissemination activities.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#7C2237;">KT</div>
          <h4>Kiya Tulu</h4><span class="role">Super Contributor | Borena, Ethiopia</span>
          <p>Coordinates KAZNET field data collection, supports contributors, and facilitates data quality checks and community-level information dissemination.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#2F6FED;">TM</div>
          <h4>Temesgen Mengistu</h4><span class="role">Super Contributor | Borena, Ethiopia</span>
          <p>Supports KAZNET contributors in collecting and validating livestock market, rangeland, and household information, alongside community dissemination activities.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#17C3B2;">MH</div>
          <h4>Mohamed Hassan</h4><span class="role">Super Contributor | Somali Region, Ethiopia</span>
          <p>Coordinates KAZNET data collection and validation, supports field contributors, and facilitates the dissemination of livestock and livelihood information to pastoral communities.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#D9A441;">AM</div>
          <h4>Ahmed Mohammed</h4><span class="role">Super Contributor | East Hararghe, Ethiopia</span>
          <p>Coordinates KAZNET data collection and validation, supports field contributors, and facilitates the dissemination of livestock and livelihood information to pastoral communities.</p>
        </div>
        <div class="team-card">
          <div class="avatar" style="background:#7C2237;">AY</div>
          <h4>Aliyu Ismail Yaryasa</h4><span class="role">Super Contributor | Kano State, Nigeria</span>
          <p>Coordinates KAZNET data collection and validation, supports field contributors, and facilitates the dissemination of livestock and livelihood information to farmer and herder communities.</p>
        </div>
      </div>
    </div>

    <div class="about-view" id="about-history">
      <h2 style="font-size:1.7rem;">History</h2>
      <p>Kaznet grew out of a need for reliable, timely data from communities that connectivity and geography had left out of most digital systems.</p>
      <div class="timeline">
        <div class="tl-item"><div class="yr">2018</div><h4>Paper to pilot</h4><p style="margin:4px 0 0;">The first household survey pilot runs on paper forms across two clusters, surfacing the need for a faster, offline-capable tool.</p></div>
        <div class="tl-item"><div class="yr">2019</div><h4>First mobile build</h4><p style="margin:4px 0 0;">An offline-first Android app is built for household registration, replacing paper forms in three pilot clusters.</p></div>
        <div class="tl-item"><div class="yr">2021</div><h4>Approval workflow launches</h4><p style="margin:4px 0 0;">Cluster admin review is added, giving submissions a structured path from field entry to approved record.</p></div>
        <div class="tl-item"><div class="yr">2023</div><h4>Market and rangeland tasks added</h4><p style="margin:4px 0 0;">Kaznet expands beyond households to cover livestock markets and transect forage monitoring.</p></div>
        <div class="tl-item"><div class="yr">2025</div><h4>Dashboards and dissemination</h4><p style="margin:4px 0 0;">Live dashboards and a dissemination user role make Kaznet data usable for reporting and policy, not just collection.</p></div>
      </div>
    </div>

    <div class="about-view" id="about-contact">
      <h2 style="font-size:1.7rem;">Contact us</h2>
      <p>Reach out about partnerships, cluster onboarding, or technical support.</p>
      <div class="contact-grid">
        <div>
          <div class="field"><label>Name</label><input type="text" placeholder="Your full name"></div>
          <div class="field"><label>Email</label><input type="email" placeholder="you@example.com"></div>
          <div class="field"><label>Message</label><textarea placeholder="How can we help?"></textarea></div>
          <a href="#" class="btn" style="background:var(--maroon-700); color:#fff;">Send message</a>
        </div>
        <div>
          <ul class="info-list">
            <li><b>Office</b>Kaznet Programme Office, Marsabit Road, Nairobi, Kenya</li>
            <li><b>Field hub</b>Bada Arero – Guto, Ethiopia</li>
            <li><b>Email</b>hello@kaznet.org</li>
            <li><b>Phone</b>+254 700 000 000</li>
            <li><b>Support hours</b>Monday–Friday, 8:00–17:00 EAT</li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ===================== BLOG ===================== -->
<section id="blog" class="view">
  <div class="wrap" style="margin-top: -50px;">
    <div class="eyebrow light">From the field</div>
    <h1 style="font-size:2.1rem;">Blog</h1>
    <p>Notes from cluster teams, engineers and the communities Kaznet works with.</p>

    <div class="blog-grid">
<?php
$blog_gradients = array(
    'linear-gradient(135deg,#7C2237,#C15A72)',
    'linear-gradient(135deg,#D9A441,#F2C572)',
    'linear-gradient(135deg,#2F6FED,#4FC3F7)',
    'linear-gradient(135deg,#17C3B2,#7fe0d5)',
    'linear-gradient(135deg,#7C5CFC,#F48FB1)',
);
if(!empty($blog_posts)):
    foreach($blog_posts as $bkey => $post):
        $is_feature = ($bkey === 0);
        $thumb_style = !empty($post['image_name'])
            ? "background-image:url('".base_url('uploads/blog/'.$post['image_name'])."'); background-size:cover; background-position:center;"
            : "background:".$blog_gradients[$bkey % count($blog_gradients)].";";
        $post_date = !empty($post['publish_date']) ? date('j M Y', strtotime($post['publish_date'])) : '';
        $card_tag = !empty($post['external_url']) ? 'a' : 'div';
?>
      <<?php echo $card_tag; ?> class="blog-card<?php echo $is_feature ? ' feature' : ''; ?>"<?php echo !empty($post['external_url']) ? ' href="'.htmlspecialchars($post['external_url']).'" target="_blank"' : ''; ?>>
        <div class="blog-thumb" style="<?php echo $thumb_style; ?>"></div>
        <div class="blog-body">
          <?php if(!empty($post['category'])): ?><span class="blog-cat"><?php echo htmlspecialchars($post['category']); ?></span><?php endif; ?>
          <h4><?php echo htmlspecialchars($post['title']); ?></h4>
          <?php if($is_feature && !empty($post['excerpt'])): ?>
          <p style="font-size:.92rem;"><?php echo htmlspecialchars($post['excerpt']); ?></p>
          <?php endif; ?>
          <span class="blog-meta"><?php echo htmlspecialchars($post_date); ?></span>
        </div>
      </<?php echo $card_tag; ?>>
<?php
    endforeach;
else:
?>
      <p style="padding:20px 4px; color:var(--ink-soft);">No blog posts have been added yet.</p>
<?php endif; ?>
    </div>
  </div>
</section>

<!-- ===================== PUBLICATIONS ===================== -->
<section id="publications" class="view">
  <div class="wrap" style="margin-top: -50px;">
    <div class="eyebrow light">Reports &amp; data</div>
    <h1 style="font-size:2.1rem;">Publications</h1>
    <p>Reports, briefs and datasets produced from Kaznet's household, market and rangeland data.</p>

    <div class="pub-filter">
      <button class="active" onclick="filterPub('all', this)">All</button>
      <button onclick="filterPub('report', this)">Reports</button>
      <button onclick="filterPub('brief', this)">Briefs</button>
      <button onclick="filterPub('dataset', this)">Datasets</button>
    </div>

    <div class="pub-table" id="pubTable">
<?php
$pub_colors = array('report' => '#2F6FED', 'brief' => '#D9A441', 'dataset' => '#17C3B2');
if(!empty($publications)):
    foreach($publications as $pub):
        $pub_color = isset($pub_colors[$pub['category']]) ? $pub_colors[$pub['category']] : '#2F6FED';
?>
      <div class="pub-row" data-type="<?php echo $pub['category']; ?>">
        <span class="pub-tag" style="background:<?php echo $pub_color; ?>;"><?php echo ucfirst($pub['category']); ?></span>
        <div><h4><?php echo htmlspecialchars($pub['title']); ?></h4><p><?php echo htmlspecialchars($pub['description']); ?></p></div>
        <span class="pub-date"><?php echo !empty($pub['publish_date']) ? date('M Y', strtotime($pub['publish_date'])) : ''; ?></span>
<?php if(!empty($pub['file_name'])): ?>
        <a class="pub-dl" href="<?php echo base_url('uploads/publications/'.$pub['file_name']); ?>" target="_blank">Download PDF</a>
<?php elseif(!empty($pub['external_url'])): ?>
        <a class="pub-dl" href="<?php echo htmlspecialchars($pub['external_url']); ?>" target="_blank"><?php echo $pub['category'] == 'dataset' ? 'Request access' : 'View'; ?></a>
<?php else: ?>
        <span class="pub-dl" style="color:var(--ink-soft);">Coming soon</span>
<?php endif; ?>
      </div>
<?php
    endforeach;
else:
?>
      <p style="padding:20px 4px; color:var(--ink-soft);">No publications have been added yet.</p>
<?php endif; ?>
    </div>
  </div>
</section>

<!-- ===================== GALLERY ===================== -->
<section id="gallery" class="view">
  <div class="wrap" style="margin-top: -50px;">
    <div class="eyebrow light">Field photos</div>
    <h1 style="font-size:2.1rem;">Gallery</h1>
    <p>A look at the households, markets and rangelands behind every Kaznet submission.</p>

    <div class="pub-filter">
      <button class="active" onclick="filterGallery('all', this)">All</button>
      <button onclick="filterGallery('household', this)">Household</button>
      <button onclick="filterGallery('market', this)">Market</button>
      <button onclick="filterGallery('rangeland', this)">Rangeland</button>
    </div>

    <div class="gallery-grid" id="galleryGrid">
<?php
foreach($gallery_items as $item):
    $thumb_url = gallery_thumb_url($item['file']);
    $full_url = base_url('include/assets/img/gallery/'.$item['file']);
?>
      <button type="button" class="gallery-item" data-type="<?php echo $item['type']; ?>" onclick="openLightbox('<?php echo $full_url; ?>', '<?php echo htmlspecialchars($item['caption'], ENT_QUOTES); ?>')">
        <img src="<?php echo $thumb_url; ?>" alt="<?php echo htmlspecialchars($item['caption'], ENT_QUOTES); ?>" loading="lazy">
        <span class="gallery-caption"><?php echo htmlspecialchars($item['caption']); ?></span>
      </button>
<?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===================== LIGHTBOX ===================== -->
<div class="lightbox" id="lightbox" onclick="if(event.target===this) closeLightbox()">
  <div class="lightbox-inner">
    <button type="button" class="lightbox-close" onclick="closeLightbox()" aria-label="Close">&times;</button>
    <img id="lightboxImg" src="" alt="">
    <div class="lightbox-caption" id="lightboxCaption"></div>
  </div>
</div>

<!-- ===================== FOOTER ===================== -->
<footer>
  <div class="wrap footer-grid">
    <div>
      <div class="brand" style="color:#fff; margin-bottom:12px;">
        <svg class="mark" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="19" fill="#932A42"/><path d="M12 24c2-8 5-11 8-13 3 2 6 5 8 13" stroke="#D9A441" stroke-width="2" fill="none" stroke-linecap="round"/></svg>
        Kaznet
      </div>
      <p style="color:#C7B4BA; font-size:.88rem; max-width:32ch;">Field data collection and management for pastoralist communities — offline first, approval-driven, synced in real time.</p>
    </div>
    <div>
      <h5>Menu</h5>
      <ul>
        <li><a href="#" onclick="goHome(event)">Home</a></li>
        <li><a href="#" onclick="showView('about', document.querySelector('[data-view=about-nav]'))">About us</a></li>
        <li><a href="#" onclick="showView('blog', document.querySelector('[data-view=blog]'))">Blog</a></li>
        <li><a href="#" onclick="showView('publications', document.querySelector('[data-view=publications]'))">Publications</a></li>
        <li><a href="#" onclick="showView('gallery', document.querySelector('[data-view=gallery]'))">Gallery</a></li>
      </ul>
    </div>
    <div>
      <h5>About</h5>
      <ul>
        <li><a href="#" onclick="showView('about', document.querySelector('[data-view=about-nav]')); showAboutTab('team')">Team Kaznet</a></li>
        <li><a href="#" onclick="showView('about', document.querySelector('[data-view=about-nav]')); showAboutTab('history')">History</a></li>
        <li><a href="#" onclick="showView('about', document.querySelector('[data-view=about-nav]')); showAboutTab('contact')">Contact us</a></li>
      </ul>
    </div>
    <div>
      <h5>Contact</h5>
      <ul>
        <li>hello@kaznet.org</li>
        <li>+254 700 000 000</li>
        <li>Nairobi, Kenya</li>
      </ul>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <span>© 2026 Kaznet. All rights reserved.</span>
    <span>Data collected in the field, verified before it counts.</span>
  </div>
</footer>

<script src="https://code.highcharts.com/11.3.0/highcharts.js"></script>
<script src="https://code.highcharts.com/11.3.0/modules/exporting.js"></script>
<script src="https://code.highcharts.com/11.3.0/modules/export-data.js"></script>
<script src="https://code.highcharts.com/11.3.0/modules/accessibility.js"></script>
<script>
  // ---------- view switching ----------
  function showView(id, btn){
    document.querySelectorAll('.view').forEach(v=>v.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    document.querySelectorAll('.nav-link').forEach(b=>b.classList.remove('active'));
    if(btn) btn.classList.add('active');
    document.querySelectorAll('.nav-item.open').forEach(n=>n.classList.remove('open'));
    window.scrollTo({top:0, behavior:'instant'});
  }
  function goHome(e){ e.preventDefault(); showView('home', document.querySelector('[data-view=home]')); }

  function toggleSubmenu(e){
    e.stopPropagation();
    const item = document.getElementById('aboutNavItem');
    item.classList.toggle('open');
  }
  document.addEventListener('click', ()=>{
    document.querySelectorAll('.nav-item.open').forEach(n=>n.classList.remove('open'));
  });

  // ---------- about sub-tabs ----------
  function showAboutTab(tab){
    document.querySelectorAll('.about-view').forEach(v=>v.classList.remove('active'));
    document.getElementById('about-'+tab).classList.add('active');
    document.querySelectorAll('.about-tab').forEach(t=>t.classList.remove('active'));
    const idx = {team:0, history:1, contact:2}[tab];
    document.querySelectorAll('.about-tab')[idx].classList.add('active');
  }

  // ---------- accordion ----------
  function toggleAcc(btn){
    const item = btn.parentElement;
    const panel = item.querySelector('.acc-panel');
    const wasOpen = item.classList.contains('open');
    document.querySelectorAll('.acc-item').forEach(i=>{
      i.classList.remove('open');
      i.querySelector('.acc-panel').style.maxHeight = null;
    });
    if(!wasOpen){
      item.classList.add('open');
      panel.style.maxHeight = panel.scrollHeight + 'px';
    }
  }
  window.addEventListener('DOMContentLoaded', ()=>{
    const first = document.querySelector('.acc-item.open .acc-panel');
    if(first) first.style.maxHeight = first.scrollHeight + 'px';
  });

  // ---------- hero slider ----------
  let slideIdx = 0;
  const slides = document.querySelectorAll('.slide');
  const dotsWrap = document.getElementById('sliderDots');
  slides.forEach((s,i)=>{
    const d = document.createElement('button');
    d.className = 'dot' + (i===0?' active':'');
    d.onclick = ()=> setSlide(i);
    dotsWrap.appendChild(d);
  });
  function setSlide(i){
    slides[slideIdx].classList.remove('active');
    document.querySelectorAll('.dot')[slideIdx].classList.remove('active');
    slideIdx = (i+slides.length)%slides.length;
    slides[slideIdx].classList.add('active');
    document.querySelectorAll('.dot')[slideIdx].classList.add('active');
  }
  function moveSlide(dir){ setSlide(slideIdx+dir); }
  setInterval(()=> moveSlide(1), 6000);

  // ---------- dashboards ----------
  function showDash(id, btn){
    document.querySelectorAll('.dash-panel').forEach(p=>p.classList.remove('active'));
    document.getElementById('dash-'+id).classList.add('active');
    document.querySelectorAll('.dash-tab').forEach(t=>t.classList.remove('active'));
    btn.classList.add('active');
  }

  // ---------- publications filter ----------
  function filterPub(type, btn){
    btn.closest('.pub-filter').querySelectorAll('button').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.pub-row').forEach(r=>{
      r.style.display = (type==='all' || r.dataset.type===type) ? 'grid' : 'none';
    });
  }

  // ---------- gallery filter ----------
  function filterGallery(type, btn){
    btn.closest('.pub-filter').querySelectorAll('button').forEach(b=>b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.gallery-item').forEach(g=>{
      g.style.display = (type==='all' || g.dataset.type===type) ? 'block' : 'none';
    });
  }

  // ---------- lightbox ----------
  function openLightbox(src, caption){
    document.getElementById('lightboxImg').src = src;
    document.getElementById('lightboxImg').alt = caption;
    document.getElementById('lightboxCaption').textContent = caption;
    document.getElementById('lightbox').classList.add('open');
  }
  function closeLightbox(){
    document.getElementById('lightbox').classList.remove('open');
    document.getElementById('lightboxImg').src = '';
  }
  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape') closeLightbox();
  });

  // ---------- dashboard chart helpers (mirrors reports/dashboard.php Highcharts configs) ----------
  function renderCategoryBarChart(containerId, data, yAxisTitle, seriesName){
    if(!document.getElementById(containerId) || typeof Highcharts === 'undefined') return;
    var chartData = (data || []).filter(function(d){ return d.y != 0; });

    if(chartData.length === 0){
      Highcharts.chart(containerId, {
        title: { text: 'Data not available', align: 'center', verticalAlign: 'middle' },
        credits: { enabled: false },
        series: []
      });
      return;
    }

    Highcharts.chart(containerId, {
      chart: { type: 'column' },
      title: { text: '' },
      xAxis: { type: 'category' },
      yAxis: { title: { text: yAxisTitle } },
      exporting: { enabled: true },
      credits: { enabled: false },
      plotOptions: {
        series: {
          borderWidth: 0,
          showInLegend: false,
          dataLabels: { enabled: true, color: '#000', format: '{point.y}', y: -5 }
        }
      },
      tooltip: {
        headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
        pointFormat: '<span style="color:{point.color}">{point.name}</span>: <b>{point.y}</b><br/>'
      },
      series: [{ name: seriesName, colorByPoint: true, data: chartData }]
    });
  }

  function renderGroupedBarChart(containerId, categories, seriesData, yAxisTitle){
    if(!document.getElementById(containerId) || typeof Highcharts === 'undefined') return;
    var isAllZeros = (seriesData || []).every(function(s){ return (s.data || []).every(function(v){ return v === 0; }); });

    if(isAllZeros){
      Highcharts.chart(containerId, {
        title: { text: 'Data not available', align: 'center', verticalAlign: 'middle' },
        credits: { enabled: false },
        series: []
      });
      return;
    }

    Highcharts.chart(containerId, {
      chart: { type: 'column' },
      title: { text: '' },
      credits: { enabled: false },
      xAxis: { categories: categories, crosshair: true },
      yAxis: { min: 0, title: { text: yAxisTitle } },
      exporting: { enabled: true },
      tooltip: {
        headerFormat: '<span style="font-size:15px">{point.key}</span><table>',
        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
          '<td style="padding:0"><b>{point.y}</b></td></tr>',
        footerFormat: '</table>',
        shared: true,
        useHTML: true
      },
      plotOptions: {
        series: { borderWidth: 0, dataLabels: { enabled: true, format: '{point.y}' } }
      },
      series: seriesData
    });
  }

  function renderStackedBarChart(containerId, categories, data1, data2){
    if(!document.getElementById(containerId) || typeof Highcharts === 'undefined') return;

    Highcharts.chart(containerId, {
      chart: { type: 'column' },
      title: { text: '' },
      credits: { enabled: false },
      xAxis: { categories: categories },
      yAxis: {
        min: 0,
        title: { text: '' },
        stackLabels: { enabled: true, format: '{total}', style: { fontWeight: 'bold' } }
      },
      exporting: { enabled: true },
      legend: { enabled: true },
      tooltip: {
        formatter: function(){
          return '<b>' + this.x + '</b><br/>' + this.series.name + ': ' + this.y + '<br/>' +
            'Total People surveyed : ' + this.point.stackTotal;
        }
      },
      plotOptions: {
        column: { stacking: 'normal', dataLabels: { enabled: true, format: '{point.percentage:.1f} %' } }
      },
      series: [
        { name: 'People who ate <5 Food groups', color: '#F7BA1E', data: data1 },
        { name: 'People who ate >=5 Food groups', color: '#6A9F58', data: data2 }
      ]
    });
  }

  function renderHeatmapTable(tableId, chartData){
    var table = document.getElementById(tableId);
    if(!table) return;

    var months = (chartData && chartData.month_list) || [];
    var uaiList = (chartData && chartData.uai_list) || [];
    var cells = (chartData && chartData.data) || [];

    if(months.length === 0 || uaiList.length === 0){
      table.innerHTML = '<tr><td style="text-align:center; color:var(--ink-soft); padding:16px;">Data not available</td></tr>';
      return;
    }

    var maxVal = 0;
    cells.forEach(function(c){ if(c[2] > maxVal) maxVal = c[2]; });

    function cellStyle(val){
      if(!val) return 'background:#EFE7A8;';
      var ratio = maxVal > 0 ? (val / maxVal) : 0;
      if(ratio <= 0.33) return 'background:#F2C572;';
      if(ratio <= 0.66) return 'background:#E08A3C;';
      return 'background:#8C6142; color:#fff;';
    }

    var grid = {};
    cells.forEach(function(c){ grid[c[0] + '_' + c[1]] = c[2]; });

    function escapeHtml(str){
      var div = document.createElement('div');
      div.textContent = str;
      return div.innerHTML;
    }

    var html = '<tr><th></th>';
    months.forEach(function(m){
      html += '<th>' + escapeHtml(String(m).split('-')[0]) + '</th>';
    });
    html += '</tr>';

    uaiList.forEach(function(uaiName, uaiIdx){
      html += '<tr><td style="text-align:left; color:#6E5C61; font-weight:500;">' + escapeHtml(uaiName) + '</td>';
      months.forEach(function(m, monthIdx){
        var val = grid[monthIdx + '_' + uaiIdx] || 0;
        html += '<td style="' + cellStyle(val) + '">' + val + '</td>';
      });
      html += '</tr>';
    });

    table.innerHTML = html;
  }

  // ---------- homepage data is fetched lazily, after the page has painted, ----------
  // ---------- one request at a time, so the server only ever runs one of ----------
  // ---------- these heavy homepage queries at a time ----------
  var HOME_BASE_URL = <?php echo json_encode(base_url()); ?>;

  function formatNumber(n){ return Number(n || 0).toLocaleString(); }
  function fillStat(id, value){
    var el = document.getElementById(id);
    if(!el) return;
    el.classList.remove('stat-loading', 'metric-loading', 'chip-loading');
    el.textContent = formatNumber(value);
  }
  function fetchJson(path){
    return fetch(HOME_BASE_URL + path).then(function(res){ return res.json(); });
  }

  // Request 1 of 5: homepage counters (locations, contributors, survey task counts)
  var statsPromise = fetchJson('home/ajax_overview_stats')
    .then(function(data){
      var stats = data.stats || {};
      var counts = data.survey_counts || {};
      var household = counts.household || {};
      var market = counts.market || {};
      var rangeland = counts.rangeland || {};

      fillStat('statLocations', stats.locations);
      fillStat('statContributors', stats.contributors);
      fillStat('statHouseholds', stats.households);
      fillStat('statTransectPastures', stats.transect_pastures);
      fillStat('statMilkProduction', stats.milk_production);
      fillStat('statBodyConditionWeight', stats.body_condition_weight);
      fillStat('statLivestockPricesQuality', stats.livestock_prices_quality);
      fillStat('statLivestockVolumes', stats.livestock_volumes);

      fillStat('metricContributorsUsers', stats.contributors);
      fillStat('metricHouseholdsUsers', stats.households);
      fillStat('metricLocationsHH', stats.locations);
      fillStat('metricHouseholdsHH', stats.households);

      fillStat('chipMilkProduction', household[3]);
      fillStat('chipBodyConditionWeight', household[4]);
      fillStat('chipMuac', household[6]);
      fillStat('chipRcsi', household[8]);
      fillStat('chipBirthsDeaths', household[10]);
      fillStat('chipFeedsWater', household[12]);
      fillStat('chipCropsWaterIncome', household[13]);
      fillStat('chipConflictExposure', household[14]);

      fillStat('chipLivestockPricesQuality', market[5]);
      fillStat('chipIndexCommodities', market[7]);
      fillStat('chipLivestockVolumes', market[11]);

      fillStat('metricRangelandRegistered', counts.rangeland_registered);
      fillStat('metricForageCondition', rangeland[9]);
    })
    .catch(function(err){ console.error('Failed to load homepage counters', err); });

  // Requests 2-5: dashboard charts, one per tab, so each tab's charts render
  // as soon as that tab's own (smaller) set of queries is done, instead of
  // waiting for every chart on the page to finish. Still run one at a time,
  // in the order the tabs appear (Users first, since it's the open tab).
  var chartSteps = [
    {
      path: 'home/ajax_charts_users',
      label: 'users',
      render: function(data){
        renderCategoryBarChart('uaiContributorsChart', data.uai_contributors_chart, 'Location UAI wise No.of Contributors', 'Contributors');
      }
    },
    {
      path: 'home/ajax_charts_households',
      label: 'households',
      render: function(data){
        renderGroupedBarChart('milkProductionChart', ['Camel','Goat','Sheep','Cattle'], data.milk_production_chart, 'Litres');
        renderGroupedBarChart('birthsDeathsChart', ['Camel','Goat','Sheep','Cattle'], data.births_deaths_chart, 'Number');
        renderGroupedBarChart('livestockGender1Chart', ['Camel','Goat','Sheep'], data.livestock_gender_1_chart, 'Number');
        renderGroupedBarChart('livestockGender2Chart', ['Cattle'], data.livestock_gender_2_chart, 'Number');
        renderCategoryBarChart('animalSalesChart', data.animal_sales_chart, 'Animal sales', 'Sales');
        renderCategoryBarChart('animalPurchasesChart', data.animal_purchases_chart, 'Animal purchases', 'Purchases');
        renderCategoryBarChart('muacMeasurementChart', data.muac_measurement_chart, 'Number of Children', 'MUAC');
        var foodGroups = (data.food_groups_chart && data.food_groups_chart[0]) || null;
        if(foodGroups) renderStackedBarChart('foodGroupsChart', foodGroups.month_list, foodGroups.data1, foodGroups.data2);
      }
    },
    {
      path: 'home/ajax_charts_markets',
      label: 'markets',
      render: function(data){
        renderCategoryBarChart('camelSellingPriceChart', data.camel_selling_price_chart, 'in Local Currency', 'Camel');
        renderCategoryBarChart('goatsSellingPriceChart', data.goats_selling_price_chart, 'in Local Currency', 'Goats');
        renderHeatmapTable('cattleMilkUaiTable', (data.cattle_milk_uai_chart && data.cattle_milk_uai_chart[0]) || {});
        renderHeatmapTable('wheatUaiTable', (data.wheat_uai_chart && data.wheat_uai_chart[0]) || {});
      }
    },
    {
      path: 'home/ajax_charts_transect',
      label: 'transect',
      render: function(data){
        renderCategoryBarChart('grazingAnimalTypesChart', data.grazing_animal_types_chart, 'Number', 'Animal types');
        renderCategoryBarChart('protectedGrazingChart', data.protected_grazing_chart, 'Number', 'Protected status');
      }
    }
  ];

  chartSteps.reduce(function(chain, step){
    return chain.then(function(){
      return fetchJson(step.path)
        .then(step.render)
        .catch(function(err){ console.error('Failed to load ' + step.label + ' charts', err); });
    });
  }, statsPromise.catch(function(){}));
</script>
</body>
</html>
