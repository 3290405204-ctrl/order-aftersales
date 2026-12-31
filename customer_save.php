<?php
include('lib.php');
require_login();

$id = 0;
$company = '';
$name = '';
$phone = '';
$email = '';
$address = '';
$level = '普通';
$remark = '';
if(isset($_POST['id'])){ $id = (int)$_POST['id']; }
if(isset($_POST['company'])){ $company = trim($_POST['company']); }
if(isset($_POST['name'])){ $name = trim($_POST['name']); }
if(isset($_POST['phone'])){ $phone = trim($_POST['phone']); }
if(isset($_POST['email'])){ $email = trim($_POST['email']); }
if(isset($_POST['address'])){ $address = trim($_POST['address']); }
if(isset($_POST['level'])){ $level = trim($_POST['level']); }
if(isset($_POST['remark'])){ $remark = trim($_POST['remark']); }

if($company == '' || $name == ''){
	die('公司和联系人不能为空');
}

if($id > 0){
	pg_query_params($link, 'UPDATE customers SET company=$1, name=$2, phone=$3, email=$4, address=$5, level=$6, remark=$7 WHERE id=$8',
		array($company, $name, $phone, $email, $address, $level, $remark, $id));
	write_log($link, '客户', '修改', $company);
	header('Location: customer_view.php?id='.$id);
	exit();
}

pg_query_params($link, 'INSERT INTO customers(company, name, phone, email, address, level, remark) VALUES($1,$2,$3,$4,$5,$6,$7)',
	array($company, $name, $phone, $email, $address, $level, $remark));
write_log($link, '客户', '新增', $company);
header('Location: customers.php');
exit();
?>
