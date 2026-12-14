<?php
require_once __DIR__.'/includes.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
$items=read_json('updates.json');
foreach($items as &$item){ unset($item['internal']); if(!empty($item['media']['path'])) $item['media']['url']=$item['media']['path']; }
unset($item);
echo json_encode($items,JSON_UNESCAPED_SLASHES);
