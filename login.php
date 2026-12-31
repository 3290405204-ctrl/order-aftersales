<?php
include_once('lib.php');
session_start();
if(!empty($_SESSION['staff_id'])){
	header('Location: dashboard.php');
	exit();
}
$error = '';
if(isset($_GET['error'])){
	$error = '用户名或密码不对';
}
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>登录 - 订单售后管理系统</title>
	<link rel="stylesheet" type="text/css" href="css/admin.css">
	<link rel="stylesheet" type="text/css" href="css/login.css">
</head>
<body class="loginpage">
<table class="logintable" cellpadding="0" cellspacing="0">
	<tr>
		<td class="loginleft">
			<div class="lefttitle">订单售后管理系统</div>
			<div class="leftline"></div>
			<p>销售订单、收款发货、售后工单在这里处理。</p>
			<p>今天是 <?php echo date('Y年m月d日'); ?></p>
		</td>
		<td class="loginright">
			<form method="post" action="login_check.php">
				<div class="formtitle">用户登录</div>
				<?php if($error != ''){ ?>
				<div class="loginerr"><?php echo h($error); ?></div>
				<?php } ?>
				<table width="100%" cellpadding="0" cellspacing="0">
					<tr>
						<td class="lab">用户名</td>
						<td><input type="text" name="username"></td>
					</tr>
					<tr>
						<td class="lab">密码</td>
						<td><input type="password" name="password"></td>
					</tr>
					<tr>
						<td></td>
						<td><input type="submit" class="loginbtn" value="登录"></td>
					</tr>
				</table>
			</form>
		</td>
	</tr>
</table>
</body>
</html>
