<?php
include('lib.php');
require_login();

$id = 0;
$act = '';
if(isset($_POST['id'])){ $id = (int)$_POST['id']; }
if(isset($_POST['act'])){ $act = trim($_POST['act']); }
$res = pg_query_params($link, 'SELECT * FROM orders WHERE id=$1', array($id));
$order = pg_fetch_assoc($res);
if(!$order){
	die('订单不存在');
}

if($act == 'pay'){
	if($order['status'] != 'pending'){
		die('当前状态不能收款');
	}
	$amount = 0;
	$method = '对公转账';
	$remark = '';
	if(isset($_POST['amount'])){ $amount = (float)$_POST['amount']; }
	if(isset($_POST['method'])){ $method = trim($_POST['method']); }
	if(isset($_POST['remark'])){ $remark = trim($_POST['remark']); }
	if($amount <= 0){
		die('收款金额不对');
	}
	$payNo = next_no($link, 'SK', 'payments', 'pay_no');
	pg_query($link, 'BEGIN');
	$ok = pg_query_params($link, 'INSERT INTO payments(pay_no, order_id, amount, method, remark, staff_id) VALUES($1,$2,$3,$4,$5,$6)',
		array($payNo, $id, $amount, $method, $remark, current_staff_id()));
	$paid = (float)$order['paid_amount'] + $amount;
	$status = 'pending';
	if($paid + 0.001 >= (float)$order['amount']){
		$status = 'paid';
	}
	$ok2 = pg_query_params($link, 'UPDATE orders SET paid_amount=$1, pay_method=$2, status=$3, updated_at=NOW() WHERE id=$4',
		array($paid, $method, $status, $id));
	if(!$ok || !$ok2){
		pg_query($link, 'ROLLBACK');
		die('收款失败：'.pg_last_error($link));
	}
	pg_query($link, 'COMMIT');
	write_log($link, '订单', '收款', $order['order_no'].' 收款 '.$amount);
	header('Location: order_view.php?id='.$id.'&msg='.urlencode('收款已登记'));
	exit();
}

if($act == 'ship'){
	if($order['status'] != 'paid'){
		die('只有已付款订单可以发货');
	}
	$company = '';
	$shipNo = '';
	if(isset($_POST['ship_company'])){ $company = trim($_POST['ship_company']); }
	if(isset($_POST['ship_no'])){ $shipNo = trim($_POST['ship_no']); }
	if($shipNo == ''){
		die('请填写运单号');
	}
	$items = pg_query_params($link, 'SELECT * FROM order_items WHERE order_id=$1', array($id));
	pg_query($link, 'BEGIN');
	while($item = pg_fetch_assoc($items)){
		if(empty($item['product_id'])){
			continue;
		}
		$prod = pg_fetch_assoc(pg_query_params($link, 'SELECT * FROM products WHERE id=$1 FOR UPDATE', array($item['product_id'])));
		if(!$prod){
			continue;
		}
		// 服务类商品不扣库存
		if($prod['sku'] == 'SKU-YB-04'){
			continue;
		}
		if((int)$prod['stock'] < (int)$item['quantity']){
			pg_query($link, 'ROLLBACK');
			die($prod['name'].' 库存不足，当前 '.$prod['stock']);
		}
		$ok = pg_query_params($link, 'UPDATE products SET stock = stock - $1 WHERE id=$2', array($item['quantity'], $item['product_id']));
		if(!$ok){
			pg_query($link, 'ROLLBACK');
			die('扣库存失败');
		}
	}
	$ok = pg_query_params($link, "UPDATE orders SET status='shipped', ship_company=$1, ship_no=$2, shipped_at=NOW(), updated_at=NOW() WHERE id=$3",
		array($company, $shipNo, $id));
	if(!$ok){
		pg_query($link, 'ROLLBACK');
		die('发货失败：'.pg_last_error($link));
	}
	pg_query($link, 'COMMIT');
	write_log($link, '订单', '发货', $order['order_no'].' '.$shipNo);
	header('Location: order_view.php?id='.$id.'&msg='.urlencode('已发货，库存已扣减'));
	exit();
}

if($act == 'complete'){
	if($order['status'] != 'shipped'){
		die('只有已发货订单可以完成');
	}
	pg_query_params($link, "UPDATE orders SET status='completed', updated_at=NOW() WHERE id=$1", array($id));
	write_log($link, '订单', '完成', $order['order_no']);
	header('Location: order_view.php?id='.$id.'&msg='.urlencode('订单已完成'));
	exit();
}

if($act == 'cancel'){
	if($order['status'] != 'pending'){
		die('只有待付款订单可以取消');
	}
	pg_query_params($link, "UPDATE orders SET status='cancelled', updated_at=NOW() WHERE id=$1", array($id));
	write_log($link, '订单', '取消', $order['order_no']);
	header('Location: order_view.php?id='.$id.'&msg='.urlencode('订单已取消'));
	exit();
}

die('未知操作');
?>
