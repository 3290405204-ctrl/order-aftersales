<?php
include('lib.php');
session_start();

$username = '';
$password = '';
if(isset($_POST['username'])){
	$username = trim($_POST['username']);
}
if(isset($_POST['password'])){
	$password = trim($_POST['password']);
}

$res = pg_query_params($link, 'SELECT id, display_name, password, role, status FROM staff WHERE username = $1', array($username));
$user = false;
if($res){
	$user = pg_fetch_assoc($res);
}

if($user && (int)$user['status']==1 && password_verify($password, $user['password'])){
	$_SESSION['staff_id'] = $user['id'];
	$_SESSION['display_name'] = $user['display_name'];
	$_SESSION['role'] = $user['role'];
	write_log($link, '系统', '登录', $username.' 登录成功');
	header('Location: dashboard.php');
	exit();
}

header('Location: login.php?error=1');
exit();
?>
