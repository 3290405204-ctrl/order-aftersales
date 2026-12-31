<?php
include('lib.php');
require_login();

$id = 0;
$customerId = 0;
$salesId = 0;
$address = '';
$freight = 0;
$remark = '';
$productIds = array();
$qtys = array();
if(isset($_POST['id'])){ $id = (int)$_POST['id']; }
if(isset($_POST['customer_id'])){ $customerId = (int)$_POST['customer_id']; }
if(isset($_POST['sales_id'])){ $salesId = (int)$_POST['sales_id']; }
if(isset($_POST['address'])){ $address = trim($_POST['address']); }
if(isset($_POST['freight'])){ $freight = (float)$_POST['freight']; }
if(isset($_POST['remark'])){ $remark = trim($_POST['remark']); }
if(isset($_POST['product_id'])){ $productIds = $_POST['product_id']; }
if(isset($_POST['quantity'])){ $qtys = $_POST['quantity']; }

if($customerId <= 0){
	die('请选择客户');
}

$lines = array();
$goodsAmount = 0;
$totalQty = 0;
$names = array();

for($i=0; $i<count($productIds); $i++){
	$pid = (int)$productIds[$i];
	$qty = (int)$qtys[$i];
	if($pid <= 0 || $qty <= 0){
		continue;
	}
	$res = pg_query_params($link, 'SELECT * FROM products WHERE id=$1 AND status=1', array($pid));
	$product = pg_fetch_assoc($res);
	if(!$product){
		die('商品不存在或已停用');
	}
	$lineAmount = round(((float)$product['price']) * $qty, 2);
	$lines[] = array(
		'product_id' => $pid,
		'product_name' => $product['name'],
		'spec' => $product['spec'],
		'price' => $product['price'],
		'quantity' => $qty,
		'amount' => $lineAmount,
	);
	$goodsAmount = $goodsAmount + $lineAmount;
	$totalQty = $totalQty + $qty;
	$names[] = $product['name'];
}

if(count($lines) == 0){
	die('请至少填写一行商品明细');
}

$summary = $names[0];
if(count($names) > 1){
	$summary .= ' 等'.count($names).'种';
}
$amount = $goodsAmount + $freight;

pg_query($link, 'BEGIN');

if($id > 0){
	$old = pg_fetch_assoc(pg_query_params($link, 'SELECT status FROM orders WHERE id=$1', array($id)));
	if(!$old || $old['status'] != 'pending'){
		pg_query($link, 'ROLLBACK');
		die('只有待付款订单可以修改');
	}
	$ok = pg_query_params($link, 'UPDATE orders SET customer_id=$1, sales_id=$2, address=$3, freight=$4, remark=$5, product_name=$6, quantity=$7, amount=$8, updated_at=NOW() WHERE id=$9',
		array($customerId, $salesId, $address, $freight, $remark, $summary, $totalQty, $amount, $id));
	if(!$ok){
		pg_query($link, 'ROLLBACK');
		die('保存失败：'.pg_last_error($link));
	}
	pg_query_params($link, 'DELETE FROM order_items WHERE order_id=$1', array($id));
	$orderId = $id;
	write_log($link, '订单', '修改', '订单ID '.$id);
}else{
	$orderNo = next_no($link, 'SO', 'orders', 'order_no');
	$res = pg_query_params($link, "INSERT INTO orders(order_no, customer_id, sales_id, product_name, quantity, amount, status, remark, address, freight, paid_amount) VALUES($1,$2,$3,$4,$5,$6,'pending',$7,$8,$9,0) RETURNING id",
		array($orderNo, $customerId, $salesId, $summary, $totalQty, $amount, $remark, $address, $freight));
	if(!$res){
		pg_query($link, 'ROLLBACK');
		die('保存失败：'.pg_last_error($link));
	}
	$orderId = (int)pg_fetch_assoc($res)['id'];
	write_log($link, '订单', '新建', $orderNo);
}

foreach($lines as $line){
	$ok = pg_query_params($link, 'INSERT INTO order_items(order_id, product_id, product_name, spec, price, quantity, amount) VALUES($1,$2,$3,$4,$5,$6,$7)',
		array($orderId, $line['product_id'], $line['product_name'], $line['spec'], $line['price'], $line['quantity'], $line['amount']));
	if(!$ok){
		pg_query($link, 'ROLLBACK');
		die('明细保存失败：'.pg_last_error($link));
	}
}

pg_query($link, 'COMMIT');
header('Location: order_view.php?id='.$orderId);
exit();
?>
