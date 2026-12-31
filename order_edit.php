<?php
include('lib.php');
require_login();

$id = 0;
if(isset($_GET['id'])){
	$id = (int)$_GET['id'];
}
$order = array(
	'id' => 0,
	'customer_id' => '',
	'sales_id' => current_staff_id(),
	'address' => '',
	'freight' => 0,
	'remark' => '',
	'status' => 'pending',
);
$items = array();

if($id > 0){
	$res = pg_query_params($link, 'SELECT * FROM orders WHERE id=$1', array($id));
	$found = pg_fetch_assoc($res);
	if(!$found){
		header('Location: orders.php');
		exit();
	}
	if($found['status'] != 'pending'){
		header('Location: order_view.php?id='.$id);
		exit();
	}
	$order = $found;
	$itemRes = pg_query_params($link, 'SELECT * FROM order_items WHERE order_id=$1 ORDER BY id', array($id));
	while($item = pg_fetch_assoc($itemRes)){
		$items[] = $item;
	}
}

// 先留5行空明细
while(count($items) < 5){
	$items[] = array('product_id' => '', 'quantity' => '');
}

$customers = pg_query($link, 'SELECT id, company, name, address FROM customers ORDER BY id DESC');
$sales = pg_query($link, "SELECT id, display_name FROM staff WHERE status=1 AND role IN ('admin','sales') ORDER BY id");
$products = pg_query($link, 'SELECT id, sku, name, spec, price, stock FROM products WHERE status=1 ORDER BY id');
$productRows = array();
while($p = pg_fetch_assoc($products)){
	$productRows[] = $p;
}

$page_title = '新建订单';
if($id > 0){
	$page_title = '修改订单';
}
$menu = 'orders';
include('include/header.php');
?>
<div class="box form">
	<form method="post" action="order_save.php">
		<input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
		<table>
			<tr>
				<td class="lab">客户</td>
				<td>
					<select name="customer_id">
						<option value="">请选择</option>
						<?php
						while($c = pg_fetch_assoc($customers)){
						?>
						<option value="<?php echo (int)$c['id']; ?>" <?php if((string)$order['customer_id']==(string)$c['id']){echo 'selected';} ?>>
							<?php echo h($c['company'].' / '.$c['name']); ?>
						</option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td class="lab">销售员</td>
				<td>
					<select name="sales_id">
						<?php
						while($s = pg_fetch_assoc($sales)){
						?>
						<option value="<?php echo (int)$s['id']; ?>" <?php if((string)$order['sales_id']==(string)$s['id']){echo 'selected';} ?>><?php echo h($s['display_name']); ?></option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td class="lab">收货地址</td>
				<td><input type="text" name="address" value="<?php echo h($order['address']); ?>" style="width:420px;"></td>
			</tr>
			<tr>
				<td class="lab">运费</td>
				<td><input type="text" name="freight" value="<?php echo h($order['freight']); ?>"></td>
			</tr>
			<tr>
				<td class="lab">备注</td>
				<td><textarea name="remark" rows="3"><?php echo h($order['remark']); ?></textarea></td>
			</tr>
		</table>

		<h3>订单明细</h3>
		<p class="tip">空行可以不填。金额按商品当前售价自动计算。</p>
		<table class="list">
			<tr><th>商品</th><th>数量</th></tr>
			<?php
			foreach($items as $item){
			?>
			<tr>
				<td>
					<select name="product_id[]">
						<option value="">请选择商品</option>
						<?php
						foreach($productRows as $p){
						?>
						<option value="<?php echo (int)$p['id']; ?>" <?php if((string)$item['product_id']==(string)$p['id']){echo 'selected';} ?>>
							<?php echo h($p['sku'].' '.$p['name'].' / '.$p['spec'].' / ￥'.money($p['price']).' / 库存'.$p['stock']); ?>
						</option>
						<?php
						}
						?>
					</select>
				</td>
				<td><input type="text" name="quantity[]" value="<?php echo h($item['quantity']); ?>" style="width:80px;"></td>
			</tr>
			<?php
			}
			?>
		</table>
		<p>
			<button class="btn" type="submit">保存订单</button>
			<a class="btn gray" href="orders.php">返回</a>
		</p>
	</form>
</div>
<?php include('include/footer.php'); ?>
