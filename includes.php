<?php
// Shared secure helpers for the church website administration area.
function start_session(){ if(session_status()!==PHP_SESSION_ACTIVE){ ini_set('session.use_strict_mode','1'); session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off','samesite'=>'Lax']); session_start(); } }
function data_dir(){ $d=__DIR__.'/data'; if(!is_dir($d)) mkdir($d,0750,true); return $d; }
function read_json($name){ $p=data_dir().'/'.$name; if(!is_file($p)) return []; $v=json_decode(file_get_contents($p),true); return is_array($v)?$v:[]; }
function write_json($name,$value){ $p=data_dir().'/'.$name; $tmp=$p.'.tmp'; file_put_contents($tmp,json_encode($value,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES),LOCK_EX); chmod($tmp,0640); rename($tmp,$p); }
function load_admin(){ $a=read_json('admin.json'); return $a ?: null; }
function admin_exists(){ return load_admin()!==null; }
function save_admin($a){ write_json('admin.json',$a); }
function logged_in(){ return !empty($_SESSION['admin']); }
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function csrf_check(){ if(!isset($_POST['csrf'],$_SESSION['csrf'])||!hash_equals($_SESSION['csrf'],$_POST['csrf'])){ http_response_code(403); exit('Invalid or expired form token. Please go back and try again.'); } }
function store_upload($f){
 if(!$f || ($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
 if(($f['error']??UPLOAD_ERR_OK)!==UPLOAD_ERR_OK) return ['error'=>'The file could not be uploaded. Please try again.'];
 if(($f['size']??0)>25*1024*1024) return ['error'=>'The selected file is larger than 25 MB.'];
 $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
 $types=['image/jpeg'=>['jpg','image'],'image/png'=>['png','image'],'image/webp'=>['webp','image'],'image/gif'=>['gif','image'],'video/mp4'=>['mp4','video'],'video/webm'=>['webm','video'],'video/quicktime'=>['mov','video']];
 if(!isset($types[$mime])) return ['error'=>'Unsupported file type. Please choose a JPG, PNG, WEBP, GIF, MP4, WEBM or MOV file.'];
 $dir=__DIR__.'/uploads'; if(!is_dir($dir)) mkdir($dir,0755,true);
 $name=bin2hex(random_bytes(16)).'.'.$types[$mime][0];
 if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$name)) return ['error'=>'The server could not save the uploaded file. Check hosting folder permissions.'];
 return ['path'=>'uploads/'.$name,'kind'=>$types[$mime][1],'mime'=>$mime,'name'=>basename($f['name'])];
}
