<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once __DIR__.'/../config/database.php';
function require_login(){ if(empty($_SESSION['user_id'])){header('Location: /school_management/login.php');exit;} }
function h($v){return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');}
function csrf_token(){if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token'];}
function verify_csrf(){if(!hash_equals($_SESSION['csrf_token']??'',$_POST['csrf_token']??'')){http_response_code(403);exit('Invalid request token');}}
