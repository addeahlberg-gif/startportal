<?php
declare(strict_types=1);
require __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=600');
$lat=(float)($_GET['lat']??62.6323); $lon=(float)($_GET['lon']??17.9404);
if($lat < 55 || $lat > 70 || $lon < 10 || $lon > 25){ http_response_code(400); echo json_encode(['error'=>'Koordinaten ligger utanför området.']); exit; }
$url='https://opendata-download-metfcst.smhi.se/api/category/pmp3g/version/2/geotype/point/lon/'.rawurlencode((string)$lon).'/lat/'.rawurlencode((string)$lat).'/data.json';
$ctx=stream_context_create(['http'=>['timeout'=>8,'user_agent'=>'Startportal/1.0'],'ssl'=>['verify_peer'=>true,'verify_peer_name'=>true]]);
$raw=@file_get_contents($url,false,$ctx);
if($raw===false){ http_response_code(502); echo json_encode(['error'=>'Kunde inte hämta prognosen från SMHI.']); exit; }
$data=json_decode($raw,true);
$out=[];
foreach(array_slice($data['timeSeries']??[],0,24) as $row){
  $p=[]; foreach($row['parameters']??[] as $x) $p[$x['name']]=$x['values'][0]??null;
  $out[]=['time'=>$row['validTime'],'temperature'=>$p['t']??null,'wind'=>$p['ws']??null,'gust'=>$p['gust']??null,'precipitation'=>$p['pmean']??null,'symbol'=>$p['Wsymb2']??null];
}
echo json_encode(['approvedTime'=>$data['approvedTime']??null,'referenceTime'=>$data['referenceTime']??null,'forecast'=>$out],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
