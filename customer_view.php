<?php
include('lib.php');
require_login();

$id = 0;
if(isset($_GET['id'])){
	$id = (int)$_GET['id'];
}
$res = pg_query_params($link, 'SELECT * FROM customers WHERE id=$1', array($id));
$row = pg_fetch_assoc($res);
if(!$row){
	header('Location: customers.php');
	exit();
}
$orders = pg_query_params($link, 'SELECT * FROM orders WHERE customer_id=$1 ORDER BY id DESC', array($id));
$tickets = pg_query_params($link, 'SELECT * FROM tickets WHERE customer_id=$1 ORDER BY id DESC', array($id));

$page_title = '客户详情';
$menu = 'customers';
include('include/header.php');
?>
<div class="box">
	<h3><?php echo h($row['company']); ?>　<a href="customer_edit.php?id=<?php echo (int)$row['id']; ?>">编辑</a></h3>
	<table class="list">
		<tr><th>联系人</th><td><?php echo h($row['name']); ?></td><th>电话</th><td><?php echo h($row['phone']); ?></td></tr>
		<tr><th>邮箱</th><td><?php echo h($row['email']); ?></td><th>等级</th><td><?php echo h($row['level']); ?></td></tr>
		<tr><th>地址</th><td colspan="3"><?php echo h($row['address']); ?></td></tr>
		<tr><th>备注</th><td colspan="3"><?php echo h($row['remark']); ?></td></tr>
	</table>
</div>
<div class="box">
	<h3>历史订单</h3>
	<table class="list">
		<tr><th>订单号</th><th>商品</th><th>金额</th><th>状态</th><th>时间</th></tr>
		<?php
		while($order = pg_fetch_assoc($orders)){
		?>
		<tr>
			<td><a href="order_view.php?id=<?php echo (int)$order['id']; ?>"><?php echo h($order['order_no']); ?></a></td>
			<td><?php echo h($order['product_name']); ?></td>
			<td><?php echo money($order['amount']); ?></td>
			<td><?php echo h(order_status_label($order['status'])); ?></td>
			<td><?php echo h($order['created_at']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>
<div class="box">
	<h3>售后记录</h3>
	<table class="list">
		<tr><th>工单号</th><th>标题</th><th>类型</th><th>状态</th></tr>
		<?php
		while($ticket = pg_fetch_assoc($tickets)){
		?>
		<tr>
			<td><a href="ticket_view.php?id=<?php echo (int)$ticket['id']; ?>"><?php echo h($ticket['ticket_no']); ?></a></td>
			<td><?php echo h($ticket['title']); ?></td>
			<td><?php echo h(ticket_type_label($ticket['type'])); ?></td>
			<td><?php echo h(ticket_status_label($ticket['status'])); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>
<?php include('include/footer.php'); ?>
