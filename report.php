<?php
include('lib.php');
require_login();

$page_title = '经营统计';
$menu = 'report';

$orderStat = pg_query($link, "SELECT status, COUNT(*) AS n, COALESCE(SUM(amount),0) AS money FROM orders GROUP BY status ORDER BY status");
$payMonth = pg_query($link, "SELECT to_char(created_at, 'YYYY-MM') AS ym, COUNT(*) AS n, COALESCE(SUM(amount),0) AS money
	FROM payments GROUP BY to_char(created_at, 'YYYY-MM') ORDER BY ym DESC");
$ticketStat = pg_query($link, "SELECT type, status, COUNT(*) AS n FROM tickets GROUP BY type, status ORDER BY type, status");
$topCustomer = pg_query($link, "SELECT c.company, COUNT(o.id) AS n, COALESCE(SUM(o.amount),0) AS money
	FROM customers c LEFT JOIN orders o ON o.customer_id=c.id AND o.status <> 'cancelled'
	GROUP BY c.id, c.company ORDER BY money DESC LIMIT 8");
$topProduct = pg_query($link, "SELECT product_name, SUM(quantity) AS qty, SUM(amount) AS money
	FROM order_items GROUP BY product_name ORDER BY money DESC LIMIT 8");

include('include/header.php');
?>
<div class="box">
	<h3>订单状态汇总</h3>
	<table class="list">
		<tr><th>状态</th><th>单数</th><th>金额</th></tr>
		<?php
		while($row = pg_fetch_assoc($orderStat)){
		?>
		<tr>
			<td><?php echo h(order_status_label($row['status'])); ?></td>
			<td><?php echo (int)$row['n']; ?></td>
			<td><?php echo money($row['money']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>
<div class="box">
	<h3>按月收款</h3>
	<table class="list">
		<tr><th>月份</th><th>笔数</th><th>金额</th></tr>
		<?php
		while($row = pg_fetch_assoc($payMonth)){
		?>
		<tr>
			<td><?php echo h($row['ym']); ?></td>
			<td><?php echo (int)$row['n']; ?></td>
			<td><?php echo money($row['money']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>
<div class="box">
	<h3>售后类型</h3>
	<table class="list">
		<tr><th>类型</th><th>状态</th><th>数量</th></tr>
		<?php
		while($row = pg_fetch_assoc($ticketStat)){
		?>
		<tr>
			<td><?php echo h(ticket_type_label($row['type'])); ?></td>
			<td><?php echo h(ticket_status_label($row['status'])); ?></td>
			<td><?php echo (int)$row['n']; ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>
<div class="box">
	<h3>客户成交</h3>
	<table class="list">
		<tr><th>客户</th><th>订单数</th><th>金额</th></tr>
		<?php
		while($row = pg_fetch_assoc($topCustomer)){
		?>
		<tr>
			<td><?php echo h($row['company']); ?></td>
			<td><?php echo (int)$row['n']; ?></td>
			<td><?php echo money($row['money']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>
<div class="box">
	<h3>商品销量</h3>
	<table class="list">
		<tr><th>商品</th><th>数量</th><th>金额</th></tr>
		<?php
		while($row = pg_fetch_assoc($topProduct)){
		?>
		<tr>
			<td><?php echo h($row['product_name']); ?></td>
			<td><?php echo (int)$row['qty']; ?></td>
			<td><?php echo money($row['money']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>
<?php include('include/footer.php'); ?>
