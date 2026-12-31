<?php
include('lib.php');
require_login();

$page_title = '销售订单';
$menu = 'orders';
$keyword = '';
$status = '';
if(isset($_GET['keyword'])){
	$keyword = trim($_GET['keyword']);
}
if(isset($_GET['status'])){
	$status = trim($_GET['status']);
}
$page = page_no();
$size = 10;
$where = ' WHERE 1=1 ';
$params = array();

if($keyword != ''){
	$params[] = '%'.$keyword.'%';
	$where .= ' AND (o.order_no ILIKE $'.count($params).' OR o.product_name ILIKE $'.count($params).' OR c.company ILIKE $'.count($params).')';
}
if($status != ''){
	$params[] = $status;
	$where .= ' AND o.status = $'.count($params);
}

$countRes = pg_query_params($link, 'SELECT COUNT(*) AS n FROM orders o JOIN customers c ON c.id=o.customer_id'.$where, $params);
$total = (int)pg_fetch_assoc($countRes)['n'];
$offset = ($page - 1) * $size;
$params[] = $size;
$params[] = $offset;
$sql = "SELECT o.*, c.company, c.name, s.display_name AS sales_name
	FROM orders o
	JOIN customers c ON c.id = o.customer_id
	LEFT JOIN staff s ON s.id = o.sales_id
	".$where."
	ORDER BY o.id DESC
	LIMIT $".(count($params)-1)." OFFSET $".count($params);
$list = pg_query_params($link, $sql, $params);

include('include/header.php');
?>
<div class="box">
	<form class="search" method="get">
		订单号/商品/客户 <input type="text" name="keyword" value="<?php echo h($keyword); ?>">
		状态
		<select name="status">
			<option value="">全部</option>
			<option value="pending" <?php if($status=='pending'){echo 'selected';} ?>>待付款</option>
			<option value="paid" <?php if($status=='paid'){echo 'selected';} ?>>已付款</option>
			<option value="shipped" <?php if($status=='shipped'){echo 'selected';} ?>>已发货</option>
			<option value="completed" <?php if($status=='completed'){echo 'selected';} ?>>已完成</option>
			<option value="cancelled" <?php if($status=='cancelled'){echo 'selected';} ?>>已取消</option>
		</select>
		<button class="btn" type="submit">查询</button>
		<a class="btn" href="order_edit.php">新建订单</a>
	</form>
	<table class="list">
		<tr>
			<th>订单号</th><th>客户</th><th>商品摘要</th><th>金额</th><th>已收</th><th>销售</th><th>状态</th><th>下单时间</th><th>操作</th>
		</tr>
		<?php
		while($row = pg_fetch_assoc($list)){
		?>
		<tr>
			<td><?php echo h($row['order_no']); ?></td>
			<td><?php echo h($row['company']); ?><br><span class="tip"><?php echo h($row['name']); ?></span></td>
			<td><?php echo h($row['product_name']); ?></td>
			<td><?php echo money($row['amount']); ?></td>
			<td><?php echo money($row['paid_amount']); ?></td>
			<td><?php echo h($row['sales_name']); ?></td>
			<td><span class="st <?php echo h($row['status']); ?>"><?php echo h(order_status_label($row['status'])); ?></span></td>
			<td><?php echo h($row['created_at']); ?></td>
			<td>
				<a href="order_view.php?id=<?php echo (int)$row['id']; ?>">查看</a>
				<?php if($row['status']=='pending'){ ?>
				<a href="order_edit.php?id=<?php echo (int)$row['id']; ?>">修改</a>
				<?php } ?>
			</td>
		</tr>
		<?php
		}
		?>
	</table>
	<?php echo page_html($total, $page, $size, keep_query(array('keyword','status'))); ?>
</div>
<?php include('include/footer.php'); ?>
