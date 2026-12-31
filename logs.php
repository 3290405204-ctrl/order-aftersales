<?php
include('lib.php');
require_login();

$page_title = '操作日志';
$menu = 'logs';
$page = page_no();
$size = 15;
$total = (int)pg_fetch_assoc(pg_query($link, 'SELECT COUNT(*) AS n FROM op_logs'))['n'];
$offset = ($page - 1) * $size;
$list = pg_query_params($link, 'SELECT * FROM op_logs ORDER BY id DESC LIMIT $1 OFFSET $2', array($size, $offset));

include('include/header.php');
?>
<div class="box">
	<table class="list">
		<tr><th>时间</th><th>人员</th><th>模块</th><th>动作</th><th>说明</th><th>IP</th></tr>
		<?php
		while($row = pg_fetch_assoc($list)){
		?>
		<tr>
			<td><?php echo h($row['created_at']); ?></td>
			<td><?php echo h($row['staff_name']); ?></td>
			<td><?php echo h($row['module']); ?></td>
			<td><?php echo h($row['action']); ?></td>
			<td><?php echo h($row['detail']); ?></td>
			<td><?php echo h($row['ip']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
	<?php echo page_html($total, $page, $size, ''); ?>
</div>
<?php include('include/footer.php'); ?>
