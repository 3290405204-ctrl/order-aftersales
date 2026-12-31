<?php
include('lib.php');
require_login();

$page_title = '客户档案';
$menu = 'customers';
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
	$where .= ' AND (c.company ILIKE $'.count($params).' OR c.name ILIKE $'.count($params).' OR c.phone ILIKE $'.count($params).')';
}
$countRes = pg_query_params($link, 'SELECT COUNT(*) AS n FROM customers c'.$where, $params);
$total = (int)pg_fetch_assoc($countRes)['n'];
$offset = ($page - 1) * $size;
$params[] = $size;
$params[] = $offset;
$sql = "SELECT c.*, COUNT(o.id) AS order_count, COALESCE(SUM(o.amount),0) AS total_amount
	FROM customers c
	LEFT JOIN orders o ON o.customer_id = c.id
	".$where."
	GROUP BY c.id
	ORDER BY c.id DESC
	LIMIT $".(count($params)-1)." OFFSET $".count($params);
$list = pg_query_params($link, $sql, $params);

include('include/header.php');
?>
<div class="box">
	<form class="search" method="get">
		客户/联系人/电话 <input type="text" name="keyword" value="<?php echo h($keyword); ?>">
		<button class="btn" type="submit">查询</button>
	</form>
	<table class="list">
		<tr><th>公司</th><th>联系人</th><th>电话</th><th>等级</th><th>订单数</th><th>累计金额</th><th>操作</th></tr>
		<?php
		while($row = pg_fetch_assoc($list)){
		?>
		<tr>
			<td><?php echo h($row['company']); ?></td>
			<td><?php echo h($row['name']); ?></td>
			<td><?php echo h($row['phone']); ?></td>
			<td><?php echo h(customer_level_label($row['level'])); ?></td>
			<td><?php echo (int)$row['order_count']; ?></td>
			<td><?php echo money($row['total_amount']); ?></td>
			<td>
				<a href="customer_view.php?id=<?php echo (int)$row['id']; ?>">详情</a>
				<a href="customer_edit.php?id=<?php echo (int)$row['id']; ?>">编辑</a>
			</td>
		</tr>
		<?php
		}
		?>
	</table>
	<?php echo page_html($total, $page, $size, keep_query(array('keyword'))); ?>
</div>

<div class="box form">
	<h3>新增客户</h3>
	<form method="post" action="customer_save.php">
		<table>
			<tr><td class="lab">公司名称</td><td><input type="text" name="company"></td></tr>
			<tr><td class="lab">联系人</td><td><input type="text" name="name"></td></tr>
			<tr><td class="lab">电话</td><td><input type="text" name="phone"></td></tr>
			<tr><td class="lab">邮箱</td><td><input type="text" name="email"></td></tr>
			<tr><td class="lab">地址</td><td><input type="text" name="address" style="width:360px;"></td></tr>
			<tr><td class="lab">等级</td><td>
				<select name="level"><option value="普通">普通</option><option value="重点">重点</option></select>
			</td></tr>
			<tr><td class="lab">备注</td><td><input type="text" name="remark" style="width:360px;"></td></tr>
			<tr><td></td><td><button class="btn" type="submit">保存客户</button></td></tr>
		</table>
	</form>
</div>
<?php include('include/footer.php'); ?>
