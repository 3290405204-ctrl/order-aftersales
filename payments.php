<?php
include('lib.php');
require_login();

$page_title = '收款记录';
$menu = 'payments';
$keyword = '';
if(isset($_GET['keyword'])){
	$keyword = trim($_GET['keyword']);
}
$page = page_no();
$size = 10;
$where = ' WHERE 1=1 ';
$params = array();
if($keyword != ''){
	$params[] = '%'.$keyword.'%';
	$where .= ' AND (p.pay_no ILIKE $'.count($params).' OR o.order_no ILIKE $'.count($params).' OR c.company ILIKE $'.count($params).')';
}
$countRes = pg_query_params($link, 'SELECT COUNT(*) AS n FROM payments p JOIN orders o ON o.id=p.order_id JOIN customers c ON c.id=o.customer_id'.$where, $params);
$total = (int)pg_fetch_assoc($countRes)['n'];
$offset = ($page - 1) * $size;
$params[] = $size;
$params[] = $offset;
$sql = "SELECT p.*, o.order_no, c.company, s.display_name
	FROM payments p
	JOIN orders o ON o.id = p.order_id
	JOIN customers c ON c.id = o.customer_id
	LEFT JOIN staff s ON s.id = p.staff_id
	".$where."
	ORDER BY p.id DESC
	LIMIT $".(count($params)-1)." OFFSET $".count($params);
$list = pg_query_params($link, $sql, $params);

include('include/header.php');
?>
<div class="box">
	<form class="search" method="get">
		收款单/订单/客户 <input type="text" name="keyword" value="<?php echo h($keyword); ?>">
		<button class="btn" type="submit">查询</button>
	</form>
	<table class="list">
		<tr><th>收款单号</th><th>订单号</th><th>客户</th><th>金额</th><th>方式</th><th>经办人</th><th>时间</th><th>备注</th></tr>
		<?php
		while($row = pg_fetch_assoc($list)){
		?>
		<tr>
			<td><?php echo h($row['pay_no']); ?></td>
			<td><a href="order_view.php?id=<?php echo (int)$row['order_id']; ?>"><?php echo h($row['order_no']); ?></a></td>
			<td><?php echo h($row['company']); ?></td>
			<td><?php echo money($row['amount']); ?></td>
			<td><?php echo h($row['method']); ?></td>
			<td><?php echo h($row['display_name']); ?></td>
			<td><?php echo h($row['created_at']); ?></td>
			<td><?php echo h($row['remark']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
	<?php echo page_html($total, $page, $size, keep_query(array('keyword'))); ?>
</div>
<?php include('include/footer.php'); ?>
