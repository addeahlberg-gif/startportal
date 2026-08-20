<?php
declare(strict_types=1);
require __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
$id=(int)($_GET['id']??0);
$stmt=db()->prepare('SELECT * FROM rss_feeds WHERE id=? AND active=1'); $stmt->execute([$id]); $feed=$stmt->fetch();
if(!$feed){ http_response_code(404); echo json_encode(['error'=>'Flödet finns inte']); exit; }
if(!filter_var($feed['feed_url'],FILTER_VALIDATE_URL) || !in_array(parse_url($feed['feed_url'],PHP_URL_SCHEME),['http','https'],true)){ http_response_code(400); echo json_encode(['error'=>'Ogiltig flödesadress']); exit; }
$ctx=stream_context_create(['http'=>['timeout'=>8,'user_agent'=>'Startportal/1.0']]); $raw=@file_get_contents($feed['feed_url'],false,$ctx);
if($raw===false){ http_response_code(502); echo json_encode(['error'=>'Flödet kunde inte hämtas']); exit; }
libxml_use_internal_errors(true); $xml=simplexml_load_string($raw,'SimpleXMLElement',LIBXML_NOCDATA|LIBXML_NONET);
$items=[];
if($xml){ $nodes=isset($xml->channel->item)?$xml->channel->item:$xml->entry; foreach($nodes as $n){
  $link=(string)$n->link; if(isset($n->link['href'])) $link=(string)$n->link['href'];
  if(!filter_var($link,FILTER_VALIDATE_URL)) continue;
  $items[]=['title'=>trim((string)$n->title),'url'=>$link,'date'=>(string)($n->pubDate?:$n->updated)]; if(count($items)>=(int)$feed['max_items']) break;
}}
echo json_encode(['title'=>$feed['title'],'items'=>$items],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
