<?php
include('lib.php');
require_login();

$username = '';
$password = '';
$name = '';
$dept = '';
$phone = '';
$role = 'sales';
if(isset($_POST['username'])){ $username = trim($_POST['username']); }
if(isset($_POST['password'])){ $password = trim($_POST['password']); }
if(isset($_POST['display_name'])){ $name = trim($_POST['display_name']); }
if(isset($_POST['dept'])){ $dept = trim($_POST['dept']); }
if(isset($_POST['phone'])){ $phone = trim($_POST['phone']); }
if(isset($_POST['role'])){ $role = trim($_POST['role']); }

if($username == '' || $password == '' || $name == ''){
	die('账号、密码、姓名都要填');
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$ok = pg_query_params($link, 'INSERT INTO staff(username, password, display_name, role, dept, phone, status) VALUES($1,$2,$3,$4,$5,$6,1)',
	array($username, $passwordHash, $name, $role, $dept, $phone));
if(!$ok){
	die('保存失败：'.pg_last_error($link));
}
write_log($link, '系统', '新增员工', $username);
header('Location: staff.php');
exit();
?>
