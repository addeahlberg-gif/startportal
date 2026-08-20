<?php
require __DIR__.'/config.php';
$categories=db()->query('SELECT * FROM categories ORDER BY sort_order,name')->fetchAll();
$bookmarks=db()->query('SELECT * FROM bookmarks ORDER BY sort_order,title')->fetchAll();
$feeds=db()->query('SELECT id,title FROM rss_feeds WHERE active=1 ORDER BY id')->fetchAll();
$settings=[]; foreach(db()->query('SELECT `key`,`value` FROM settings') as $s) $settings[$s['key']]=$s['value'];
$byCat=[]; foreach($bookmarks as $b) $byCat[$b['category_id']??0][]=$b;
?><!doctype html><html lang="sv"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light dark"><link rel="stylesheet" href="assets/style.css"><title><?=e(APP_NAME)?></title></head><body>
<header><div><strong><?=e(APP_NAME)?></strong><small id="date"></small></div><nav><button id="theme" class="ghost">◐ Tema</button><a class="button" href="admin.php">Hantera</a></nav></header>
<main><form class="search" action="https://www.google.com/search" method="get" target="_blank"><input aria-label="Sök" name="q" placeholder="Sök på webben…" autofocus><button>Sök</button></form>
<div class="dashboard"><section class="card weather"><div class="card-head"><div><small>SMHI</small><h2><?=e($settings['weather_place']??'Härnösand')?></h2></div><strong id="temp">…</strong></div><div id="weather">Hämtar riktig prognos från SMHI…</div></section>
<?php foreach($categories as $cat):?><section class="card"><div class="card-head"><h2><?=e($cat['name'])?></h2><span class="dot" style="background:<?=e($cat['color'])?>"></span></div><div class="links"><?php foreach($byCat[$cat['id']]??[] as $b):?><a href="<?=e($b['url'])?>" target="_blank" rel="noopener noreferrer"><span><?=e($b['title'])?></span><small><?=e($b['description']??'')?></small></a><?php endforeach?></div></section><?php endforeach?>
<?php foreach($feeds as $f):?><section class="card rss" data-feed="<?=$f['id']?>"><div class="card-head"><h2><?=e($f['title'])?></h2><span>RSS</span></div><div class="rss-items">Hämtar flöde…</div></section><?php endforeach?>
<section class="card notes"><div class="card-head"><h2>Snabbanteckning</h2><small>Sparas i webbläsaren</small></div><textarea id="notes" placeholder="Skriv något du vill komma ihåg…"></textarea></section></div></main>
<script>window.PORTAL={lat:<?=json_encode((float)($settings['weather_lat']??62.6323))?>,lon:<?=json_encode((float)($settings['weather_lon']??17.9404))?>};</script><script src="assets/app.js"></script></body></html>
