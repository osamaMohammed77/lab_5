<?php require 'db.php';if($_SERVER['REQUEST_METHOD']!=='POST'){http_response_code(405);exit;}check();session_unset();session_destroy();go('index.php');
