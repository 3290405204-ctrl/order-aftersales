<?php
if(!isset($page_title)){
	$page_title = '工作台';
}
if(!isset($menu)){
	$menu = '';
}
?>
<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title><?php echo h($page_title); ?> - 订单售后管理系统</title>
	<link rel="stylesheet" type="text/css" href="css/admin.css">
</head>
<body>
<div class="top">
	<span class="sysname">订单售后管理系统</span>
	<span class="userinfo">
		<?php echo h(current_staff_name()); ?>
		（<?php echo h(role_label(isset($_SESSION['role']) ? $_SESSION['role'] : 'admin')); ?>）
		<a href="logout.php">退出</a>
	</span>
</div>
<div class="wrap">
<?php include('left.php'); ?>
<div class="main">
	<div class="crumb">当前位置：<?php echo h($page_title); ?></div>
