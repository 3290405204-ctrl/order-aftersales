<?php
include('lib.php');
require_login();

$id = 0;
$presetOrderId = 0;
if(isset($_GET['id'])){ $id = (int)$_GET['id']; }
if(isset($_GET['order_id'])){ $presetOrderId = (int)$_GET['order_id']; }
$ticket = array(
	'id' => 0,
	'order_id' => $presetOrderId,
	'type' => 'repair',
	'priority' => 'medium',
	'status' => 'open',
	'title' => '',
	'content' => '',
	'result' => '',
	'assignee_id' => '',
	'contact_name' => '',
	'contact_phone' => '',
);

if($id > 0){
	$res = pg_query_params($link, 'SELECT * FROM tickets WHERE id=$1', array($id));
	$found = pg_fetch_assoc($res);
	if($found){
		$ticket = $found;
	}
}

$orders = pg_query($link, "SELECT o.id, o.order_no, o.product_name, c.company FROM orders o JOIN customers c ON c.id=o.customer_id ORDER BY o.id DESC");
$staffs = pg_query($link, "SELECT id, display_name FROM staff WHERE status=1 AND role IN ('admin','service') ORDER BY id");

$page_title = '登记工单';
if($id > 0){
	$page_title = '处理工单';
}
$menu = 'tickets';
include('include/header.php');
?>
<div class="box form">
	<form method="post" action="ticket_save.php">
		<input type="hidden" name="id" value="<?php echo (int)$ticket['id']; ?>">
		<table>
			<tr>
				<td class="lab">关联订单</td>
				<td>
					<select name="order_id">
						<option value="">请选择订单</option>
						<?php
						while($order = pg_fetch_assoc($orders)){
						?>
						<option value="<?php echo (int)$order['id']; ?>" <?php if((string)$ticket['order_id']==(string)$order['id']){echo 'selected';} ?>>
							<?php echo h($order['order_no'].' / '.$order['company'].' / '.$order['product_name']); ?>
						</option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr><td class="lab">联系人</td><td><input type="text" name="contact_name" value="<?php echo h($ticket['contact_name']); ?>"></td></tr>
			<tr><td class="lab">联系电话</td><td><input type="text" name="contact_phone" value="<?php echo h($ticket['contact_phone']); ?>"></td></tr>
			<tr>
				<td class="lab">工单类型</td>
				<td>
					<select name="type">
						<option value="repair" <?php if($ticket['type']=='repair'){echo 'selected';} ?>>维修</option>
						<option value="refund" <?php if($ticket['type']=='refund'){echo 'selected';} ?>>退款</option>
						<option value="exchange" <?php if($ticket['type']=='exchange'){echo 'selected';} ?>>换货</option>
						<option value="complaint" <?php if($ticket['type']=='complaint'){echo 'selected';} ?>>投诉</option>
					</select>
				</td>
			</tr>
			<tr>
				<td class="lab">优先级</td>
				<td>
					<select name="priority">
						<option value="low" <?php if($ticket['priority']=='low'){echo 'selected';} ?>>低</option>
						<option value="medium" <?php if($ticket['priority']=='medium'){echo 'selected';} ?>>中</option>
						<option value="high" <?php if($ticket['priority']=='high'){echo 'selected';} ?>>高</option>
					</select>
				</td>
			</tr>
			<tr>
				<td class="lab">处理人</td>
				<td>
					<select name="assignee_id">
						<option value="">未指定</option>
						<?php
						while($s = pg_fetch_assoc($staffs)){
						?>
						<option value="<?php echo (int)$s['id']; ?>" <?php if((string)$ticket['assignee_id']==(string)$s['id']){echo 'selected';} ?>><?php echo h($s['display_name']); ?></option>
						<?php
						}
						?>
					</select>
				</td>
			</tr>
			<tr>
				<td class="lab">处理状态</td>
				<td>
					<select name="status">
						<option value="open" <?php if($ticket['status']=='open'){echo 'selected';} ?>>待受理</option>
						<option value="processing" <?php if($ticket['status']=='processing'){echo 'selected';} ?>>处理中</option>
						<option value="resolved" <?php if($ticket['status']=='resolved'){echo 'selected';} ?>>已解决</option>
						<option value="closed" <?php if($ticket['status']=='closed'){echo 'selected';} ?>>已关闭</option>
					</select>
				</td>
			</tr>
			<tr><td class="lab">标题</td><td><input type="text" name="title" value="<?php echo h($ticket['title']); ?>" style="width:420px;"></td></tr>
			<tr><td class="lab">问题描述</td><td><textarea name="content" rows="4"><?php echo h($ticket['content']); ?></textarea></td></tr>
			<tr><td class="lab">处理结果</td><td><textarea name="result" rows="4"><?php echo h($ticket['result']); ?></textarea></td></tr>
			<tr><td></td><td>
				<button class="btn" type="submit">保存工单</button>
				<a class="btn gray" href="tickets.php">返回</a>
			</td></tr>
		</table>
	</form>
</div>
<?php include('include/footer.php'); ?>
