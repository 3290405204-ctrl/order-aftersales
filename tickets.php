<?php
include('lib.php');
require_login();

$page_title = '售后工单';
$menu = 'tickets';
$keyword = '';
$status = '';
$type = '';
if(isset($_GET['keyword'])){ $keyword = trim($_GET['keyword']); }
if(isset($_GET['status'])){ $status = trim($_GET['status']); }
if(isset($_GET['type'])){ $type = trim($_GET['type']); }
$page = page_no();
$size = 10;
$where = ' WHERE 1=1 ';
$params = array();

if($keyword != ''){
	$params[] = '%'.$keyword.'%';
	$where .= ' AND (t.ticket_no ILIKE $'.count($params).' OR t.title ILIKE $'.count($params).' OR c.company ILIKE $'.count($params).')';
}
if($status != ''){
	$params[] = $status;
	$where .= ' AND t.status = $'.count($params);
}
if($type != ''){
	$params[] = $type;
	$where .= ' AND t.type = $'.count($params);
}

$countRes = pg_query_params($link, 'SELECT COUNT(*) AS n FROM tickets t JOIN customers c ON c.id=t.customer_id'.$where, $params);
$total = (int)pg_fetch_assoc($countRes)['n'];
$offset = ($page - 1) * $size;
$params[] = $size;
$params[] = $offset;
$sql = "SELECT t.*, c.company, o.order_no, s.display_name AS assignee_name
	FROM tickets t
	JOIN customers c ON c.id = t.customer_id
	JOIN orders o ON o.id = t.order_id
	LEFT JOIN staff s ON s.id = t.assignee_id
	".$where."
	ORDER BY t.id DESC
	LIMIT $".(count($params)-1)." OFFSET $".count($params);
$list = pg_query_params($link, $sql, $params);

include('include/header.php');
?>
<div class="box">
	<form class="search" method="get">
		工单号/标题/客户 <input type="text" name="keyword" value="<?php echo h($keyword); ?>">
		类型
		<select name="type">
			<option value="">全部</option>
			<option value="repair" <?php if($type=='repair'){echo 'selected';} ?>>维修</option>
			<option value="refund" <?php if($type=='refund'){echo 'selected';} ?>>退款</option>
			<option value="exchange" <?php if($type=='exchange'){echo 'selected';} ?>>换货</option>
			<option value="complaint" <?php if($type=='complaint'){echo 'selected';} ?>>投诉</option>
		</select>
		状态
		<select name="status">
			<option value="">全部</option>
			<option value="open" <?php if($status=='open'){echo 'selected';} ?>>待受理</option>
			<option value="processing" <?php if($status=='processing'){echo 'selected';} ?>>处理中</option>
			<option value="resolved" <?php if($status=='resolved'){echo 'selected';} ?>>已解决</option>
			<option value="closed" <?php if($status=='closed'){echo 'selected';} ?>>已关闭</option>
		</select>
		<button class="btn" type="submit">查询</button>
		<a class="btn" href="ticket_edit.php">登记工单</a>
	</form>
	<table class="list">
		<tr>
			<th>工单号</th><th>客户 / 订单</th><th>标题</th><th>类型</th><th>优先级</th><th>处理人</th><th>状态</th><th>操作</th>
		</tr>
		<?php
		while($row = pg_fetch_assoc($list)){
		?>
		<tr>
			<td><?php echo h($row['ticket_no']); ?></td>
			<td><?php echo h($row['company']); ?><br><span class="tip"><?php echo h($row['order_no']); ?></span></td>
			<td><?php echo h($row['title']); ?></td>
			<td><?php echo h(ticket_type_label($row['type'])); ?></td>
			<td><span class="st <?php echo h($row['priority']); ?>"><?php echo h(ticket_priority_label($row['priority'])); ?></span></td>
			<td><?php echo h($row['assignee_name']); ?></td>
			<td><span class="st <?php echo h($row['status']); ?>"><?php echo h(ticket_status_label($row['status'])); ?></span></td>
			<td>
				<a href="ticket_view.php?id=<?php echo (int)$row['id']; ?>">查看</a>
				<a href="ticket_edit.php?id=<?php echo (int)$row['id']; ?>">处理</a>
			</td>
		</tr>
		<?php
		}
		?>
	</table>
	<?php echo page_html($total, $page, $size, keep_query(array('keyword','status','type'))); ?>
</div>
<?php include('include/footer.php'); ?>
