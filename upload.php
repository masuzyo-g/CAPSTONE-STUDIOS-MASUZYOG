<?php
// Configure these environment variables on your HTTPS PHP host.
header('Content-Type: application/json');
function fail($code){http_response_code($code);echo json_encode(['error'=>'Upload unavailable or invalid']);exit;}
$dir=getenv('PROJECT_UPLOAD_DIR');$base=getenv('PROJECT_PUBLIC_URL');
if(!$dir||!is_dir($dir)||!is_writable($dir)||!$base||!filter_var($base,FILTER_VALIDATE_URL)||parse_url($base,PHP_URL_SCHEME)!=='https')fail(503);
$real=realpath($dir);$web=realpath($_SERVER['DOCUMENT_ROOT']);if(!$real||!$web||$real===$web||strpos($real,$web.DIRECTORY_SEPARATOR)===0)fail(503);
if($_SERVER['REQUEST_METHOD']!=='POST')fail(405);
$f=$_FILES['files']??null;if(!$f||!is_array($f['name'])||count($f['name'])>20)fail(400);
$total=0;foreach($f['name'] as $i=>$name){if($f['error'][$i]!==UPLOAD_ERR_OK||!is_uploaded_file($f['tmp_name'][$i]))fail(400);$total+=filesize($f['tmp_name'][$i]);}if($total>250000000)fail(413);
$links=[];$created=[];foreach($f['name'] as $i=>$name){$token=bin2hex(random_bytes(32));$path=$real.'/'.$token;$name=substr(basename(str_replace('\\','/',$name)),0,200);if(!move_uploaded_file($f['tmp_name'][$i],$path)){foreach($created as $p){@unlink($p);@unlink($p.'.json');}fail(500);} $created[]=$path;chmod($path,0600);if(file_put_contents($path.'.json',json_encode(['name'=>$name,'expires'=>time()+604800],JSON_INVALID_UTF8_SUBSTITUTE))===false){foreach($created as $p){@unlink($p);@unlink($p.'.json');}fail(500);}chmod($path.'.json',0600);$links[]=['name'=>$name,'url'=>rtrim($base,'/').'/download.php?t='.$token];}echo json_encode(['links'=>$links],JSON_INVALID_UTF8_SUBSTITUTE);
