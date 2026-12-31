<?php
include('lib.php');
require_login();

$id = 0;
$sku = '';
$name = '';
$spec = '';
$unit = '件';
$price = 0;
$stock = 0;
$warn = 5;
$status = 1;
$remark = '';
if(isset($_POST['id'])){ $id = (int)$_POST['id']; }
if(isset($_POST['sku'])){ $sku = trim($_POST['sku']); }
if(isset($_POST['name'])){ $name = trim($_POST['name']); }
if(isset($_POST['spec'])){ $spec = trim($_POST['spec']); }
if(isset($_POST['unit'])){ $unit = trim($_POST['unit']); }
if(isset($_POST['price'])){ $price = (float)$_POST['price']; }
if(isset($_POST['stock'])){ $stock = (int)$_POST['stock']; }
if(isset($_POST['warn_stock'])){ $warn = (int)$_POST['warn_stock']; }
if(isset($_POST['status'])){ $status = (int)$_POST['status']; }
if(isset($_POST['remark'])){ $remark = trim($_POST['remark']); }

if($sku == '' || $name == ''){
	die('商品编码和名称不能为空');
}

if($id > 0){
	$ok = pg_query_params($link, 'UPDATE products SET sku=$1, name=$2, spec=$3, unit=$4, price=$5, stock=$6, warn_stock=$7, status=$8, remark=$9 WHERE id=$10',
		array($sku, $name, $spec, $unit, $price, $stock, $warn, $status, $remark, $id));
	if(!$ok){
		die('保存失败：'.pg_last_error($link));
	}
	write_log($link, '商品', '修改', $sku.' '.$name);
}else{
	$ok = pg_query_params($link, 'INSERT INTO products(sku, name, spec, unit, price, stock, warn_stock, status, remark) VALUES($1,$2,$3,$4,$5,$6,$7,$8,$9)',
		array($sku, $name, $spec, $unit, $price, $stock, $warn, $status, $remark));
	if(!$ok){
		die('保存失败：'.pg_last_error($link));
	}
	write_log($link, '商品', '新增', $sku.' '.$name);
}

header('Location: products.php');
exit();
?>
