<?php
include('lib.php');
require_login();

$page_title = '工作台';
$menu = 'dashboard';

$pendingPay = pg_fetch_assoc(pg_query($link, "SELECT COUNT(*) AS n FROM orders WHERE status='pending'"));
$pendingShip = pg_fetch_assoc(pg_query($link, "SELECT COUNT(*) AS n FROM orders WHERE status='paid'"));
$openTicket = pg_fetch_assoc(pg_query($link, "SELECT COUNT(*) AS n FROM tickets WHERE status IN ('open','processing')"));
$lowStock = pg_fetch_assoc(pg_query($link, "SELECT COUNT(*) AS n FROM products WHERE status=1 AND stock <= warn_stock AND sku <> 'SKU-YB-04'"));
$monthMoney = pg_fetch_assoc(pg_query($link, "SELECT COALESCE(SUM(amount),0) AS n FROM payments WHERE created_at >= date_trunc('month', NOW())"));

$orders = pg_query($link, "SELECT o.id, o.order_no, o.amount, o.status, o.created_at, c.company
	FROM orders o JOIN customers c ON c.id=o.customer_id
	ORDER BY o.id DESC LIMIT 8");
$tickets = pg_query($link, "SELECT t.id, t.ticket_no, t.title, t.status, t.priority, c.company
	FROM tickets t JOIN customers c ON c.id=t.customer_id
	ORDER BY t.id DESC LIMIT 8");
$stocks = pg_query($link, "SELECT id, sku, name, stock, warn_stock FROM products WHERE status=1 AND stock <= warn_stock AND sku <> 'SKU-YB-04' ORDER BY stock ASC");

include('include/header.php');
?>
<div class="box">
	<h3>今日待办</h3>
	<table class="list todo">
		<tr>
			<th>待付款订单</th>
			<th>待发货订单</th>
			<th>未结售后</th>
			<th>库存预警</th>
			<th>本月收款</th>
		</tr>
		<tr>
			<td><a class="num" href="orders.php?status=pending"><?php echo (int)$pendingPay['n']; ?></a></td>
			<td><a class="num" href="orders.php?status=paid"><?php echo (int)$pendingShip['n']; ?></a></td>
			<td><a class="num" href="tickets.php"><?php echo (int)$openTicket['n']; ?></a></td>
			<td><a class="num" href="products.php?low=1"><?php echo (int)$lowStock['n']; ?></a></td>
			<td class="num"><?php echo money($monthMoney['n']); ?></td>
		</tr>
	</table>
</div>

<div class="box">
	<h3>最近订单　<a href="order_edit.php" class="btn">新建订单</a></h3>
	<table class="list">
		<tr><th>订单号</th><th>客户</th><th>金额</th><th>状态</th><th>下单时间</th><th>操作</th></tr>
		<?php
		while($row = pg_fetch_assoc($orders)){
		?>
		<tr>
			<td><?php echo h($row['order_no']); ?></td>
			<td><?php echo h($row['company']); ?></td>
			<td><?php echo money($row['amount']); ?></td>
			<td><span class="st <?php echo h($row['status']); ?>"><?php echo h(order_status_label($row['status'])); ?></span></td>
			<td><?php echo h($row['created_at']); ?></td>
			<td><a href="order_view.php?id=<?php echo (int)$row['id']; ?>">查看</a></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>

<div class="box">
	<h3>售后跟进　<a href="ticket_edit.php" class="btn">登记工单</a></h3>
	<table class="list">
		<tr><th>工单号</th><th>客户</th><th>标题</th><th>优先级</th><th>状态</th><th>操作</th></tr>
		<?php
		while($row = pg_fetch_assoc($tickets)){
		?>
		<tr>
			<td><?php echo h($row['ticket_no']); ?></td>
			<td><?php echo h($row['company']); ?></td>
			<td><?php echo h($row['title']); ?></td>
			<td><span class="st <?php echo h($row['priority']); ?>"><?php echo h(ticket_priority_label($row['priority'])); ?></span></td>
			<td><span class="st <?php echo h($row['status']); ?>"><?php echo h(ticket_status_label($row['status'])); ?></span></td>
			<td><a href="ticket_view.php?id=<?php echo (int)$row['id']; ?>">处理</a></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>

<div class="box">
	<h3>库存预警</h3>
	<table class="list">
		<tr><th>编码</th><th>商品</th><th>当前库存</th><th>预警值</th></tr>
		<?php
		$hasLow = false;
		while($row = pg_fetch_assoc($stocks)){
			$hasLow = true;
		?>
		<tr>
			<td><?php echo h($row['sku']); ?></td>
			<td><a href="product_edit.php?id=<?php echo (int)$row['id']; ?>"><?php echo h($row['name']); ?></a></td>
			<td class="warn"><?php echo (int)$row['stock']; ?></td>
			<td><?php echo (int)$row['warn_stock']; ?></td>
		</tr>
		<?php
		}
		if(!$hasLow){
			echo '<tr><td colspan="4" class="tip">目前没有低于预警的商品。</td></tr>';
		}
		?>
	</table>
</div>
<?php include('include/footer.php'); ?>
