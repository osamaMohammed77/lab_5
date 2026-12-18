<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$db = new mysqli('localhost','root','','store_db');
$db->set_charset('utf8mb4');
function e($v){return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');}
function go($p){header('Location: '.$p);exit;}
function auth($admin=false){if(!isset($_SESSION['role']))go('index.php');if($admin && $_SESSION['role']!=='admin'){http_response_code(403);exit('غير مصرح');}}
function token(){return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));}
function check(){if(!hash_equals(token(),$_POST['csrf']??'')){http_response_code(403);exit('طلب غير صالح');}}
function csrf(){echo '<input type="hidden" name="csrf" value="'.e(token()).'">';}
function headpage($title){echo '<!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).'</title><link rel="stylesheet" href="style.css"><body><header>تطوير ويب PHP<br>تكليف المحاضرة الخامسة</header><main><h2>'.e($title).'</h2>';}
function foot(){echo '</main></body></html>';}
function back(){echo '<p><a href="dashboard.php">العودة إلى لوحة التحكم</a></p>';}
function uploadImage($old=''){if(($_FILES['image']['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return $old;if($_FILES['image']['error']!==UPLOAD_ERR_OK || $_FILES['image']['size']>5000000)throw new Exception('الصورة غير صالحة أو أكبر من 5 MB');$types=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];$mime=(new finfo(FILEINFO_MIME_TYPE))->file($_FILES['image']['tmp_name']);if(!isset($types[$mime]))throw new Exception('اختر صورة صالحة');$name=bin2hex(random_bytes(16)).'.'.$types[$mime];if(!move_uploaded_file($_FILES['image']['tmp_name'],__DIR__.'/uploads/'.$name))throw new Exception('تعذر رفع الصورة');return $name;}
