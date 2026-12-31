<?php
include('lib.php');
require_login();

$id = 0;
if(isset($_GET['id'])){
	$id = (int)$_GET['id'];
}
$res = pg_query_params($link, "SELECT t.*, c.company, c.name, c.phone, o.order_no, o.product_name, s.display_name AS assignee_name
	FROM tickets t
	JOIN customers c ON c.id = t.customer_id
	JOIN orders o ON o.id = t.order_id
	LEFT JOIN staff s ON s.id = t.assignee_id
	WHERE t.id=$1", array($id));
$ticket = pg_fetch_assoc($res);
if(!$ticket){
	header('Location: tickets.php');
	exit();
}
$logs = pg_query_params($link, 'SELECT * FROM ticket_logs WHERE ticket_id=$1 ORDER BY id', array($id));

$page_title = '工单详情';
$menu = 'tickets';
include('include/header.php');
?>
<div class="box">
	<h3><?php echo h($ticket['ticket_no']); ?>　<?php echo h($ticket['title']); ?></h3>
	<table class="list">
		<tr><th>客户</th><td><?php echo h($ticket['company']); ?></td><th>联系人</th><td><?php echo h($ticket['contact_name'].' / '.$ticket['contact_phone']); ?></td></tr>
		<tr><th>订单</th><td><a href="order_view.php?id=<?php echo (int)$ticket['order_id']; ?>"><?php echo h($ticket['order_no']); ?></a></td><th>商品</th><td><?php echo h($ticket['product_name']); ?></td></tr>
		<tr><th>类型</th><td><?php echo h(ticket_type_label($ticket['type'])); ?></td><th>优先级</th><td><?php echo h(ticket_priority_label($ticket['priority'])); ?></td></tr>
		<tr><th>处理人</th><td><?php echo h($ticket['assignee_name']); ?></td><th>状态</th><td><span class="st <?php echo h($ticket['status']); ?>"><?php echo h(ticket_status_label($ticket['status'])); ?></span></td></tr>
		<tr><th>问题描述</th><td colspan="3"><?php echo nl2br(h($ticket['content'])); ?></td></tr>
		<tr><th>处理结果</th><td colspan="3"><?php echo nl2br(h($ticket['result'] ? $ticket['result'] : '尚未填写')); ?></td></tr>
	</table>
	<p>
		<a class="btn" href="ticket_edit.php?id=<?php echo (int)$ticket['id']; ?>">继续处理</a>
		<a class="btn gray" href="tickets.php">返回列表</a>
	</p>
</div>

<div class="box">
	<h3>处理记录</h3>
	<table class="list">
		<tr><th>时间</th><th>人员</th><th>动作</th><th>说明</th></tr>
		<?php
		while($log = pg_fetch_assoc($logs)){
		?>
		<tr>
			<td><?php echo h($log['created_at']); ?></td>
			<td><?php echo h($log['staff_name']); ?></td>
			<td><?php echo h($log['action']); ?></td>
			<td><?php echo h($log['content']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>

<div class="box form">
	<h3>追加跟进</h3>
	<form method="post" action="ticket_log.php">
		<input type="hidden" name="ticket_id" value="<?php echo (int)$ticket['id']; ?>">
		<p><textarea name="content" rows="3"></textarea></p>
		<button class="btn" type="submit">提交跟进</button>
	</form>
</div>
<?php include('include/footer.php'); ?>
