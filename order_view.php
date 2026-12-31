<?php
include('lib.php');
require_login();

$id = 0;
if(isset($_GET['id'])){
	$id = (int)$_GET['id'];
}
$res = pg_query_params($link, "SELECT o.*, c.company, c.name, c.phone, s.display_name AS sales_name
	FROM orders o
	JOIN customers c ON c.id=o.customer_id
	LEFT JOIN staff s ON s.id=o.sales_id
	WHERE o.id=$1", array($id));
$order = pg_fetch_assoc($res);
if(!$order){
	header('Location: orders.php');
	exit();
}
$items = pg_query_params($link, 'SELECT * FROM order_items WHERE order_id=$1 ORDER BY id', array($id));
$pays = pg_query_params($link, 'SELECT * FROM payments WHERE order_id=$1 ORDER BY id', array($id));
$tickets = pg_query_params($link, 'SELECT * FROM tickets WHERE order_id=$1 ORDER BY id DESC', array($id));
$msg = '';
if(isset($_GET['msg'])){
	$msg = trim($_GET['msg']);
}

$page_title = '订单详情';
$menu = 'orders';
include('include/header.php');
?>
<?php if($msg != ''){ ?><div class="okmsg"><?php echo h($msg); ?></div><?php } ?>
<div class="box">
	<h3>订单 <?php echo h($order['order_no']); ?>　<span class="st <?php echo h($order['status']); ?>"><?php echo h(order_status_label($order['status'])); ?></span></h3>
	<table class="list">
		<tr><th>客户</th><td><?php echo h($order['company']); ?></td><th>联系人</th><td><?php echo h($order['name'].' / '.$order['phone']); ?></td></tr>
		<tr><th>销售员</th><td><?php echo h($order['sales_name']); ?></td><th>下单时间</th><td><?php echo h($order['created_at']); ?></td></tr>
		<tr><th>收货地址</th><td colspan="3"><?php echo h($order['address']); ?></td></tr>
		<tr><th>运费</th><td><?php echo money($order['freight']); ?></td><th>订单金额</th><td><?php echo money($order['amount']); ?></td></tr>
		<tr><th>已收金额</th><td><?php echo money($order['paid_amount']); ?></td><th>付款方式</th><td><?php echo h($order['pay_method']); ?></td></tr>
		<tr><th>物流公司</th><td><?php echo h($order['ship_company']); ?></td><th>运单号</th><td><?php echo h($order['ship_no']); ?></td></tr>
		<tr><th>备注</th><td colspan="3"><?php echo h($order['remark']); ?></td></tr>
	</table>
</div>

<div class="box">
	<h3>商品明细</h3>
	<table class="list">
		<tr><th>商品</th><th>规格</th><th>单价</th><th>数量</th><th>小计</th></tr>
		<?php
		while($item = pg_fetch_assoc($items)){
		?>
		<tr>
			<td><?php echo h($item['product_name']); ?></td>
			<td><?php echo h($item['spec']); ?></td>
			<td><?php echo money($item['price']); ?></td>
			<td><?php echo (int)$item['quantity']; ?></td>
			<td><?php echo money($item['amount']); ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>

<div class="box">
	<h3>收款记录</h3>
	<table class="list">
		<tr><th>收款单号</th><th>金额</th><th>方式</th><th>备注</th><th>时间</th></tr>
		<?php
		$hasPay = false;
		while($pay = pg_fetch_assoc($pays)){
			$hasPay = true;
		?>
		<tr>
			<td><?php echo h($pay['pay_no']); ?></td>
			<td><?php echo money($pay['amount']); ?></td>
			<td><?php echo h($pay['method']); ?></td>
			<td><?php echo h($pay['remark']); ?></td>
			<td><?php echo h($pay['created_at']); ?></td>
		</tr>
		<?php
		}
		if(!$hasPay){
			echo '<tr><td colspan="5" class="tip">还没有收款。</td></tr>';
		}
		?>
	</table>
</div>

<?php if($order['status']=='pending'){ ?>
<div class="box form">
	<h3>登记收款</h3>
	<form method="post" action="order_action.php">
		<input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
		<input type="hidden" name="act" value="pay">
		收款金额 <input type="text" name="amount" value="<?php echo h($order['amount']); ?>">
		方式
		<select name="method">
			<option value="对公转账">对公转账</option>
			<option value="微信">微信</option>
			<option value="支付宝">支付宝</option>
			<option value="现金">现金</option>
		</select>
		备注 <input type="text" name="remark">
		<button class="btn" type="submit">确认收款</button>
	</form>
	<form method="post" action="order_action.php" style="margin-top:8px;" onsubmit="return confirm('确定取消这张订单？');">
		<input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
		<input type="hidden" name="act" value="cancel">
		<button class="btn red" type="submit">取消订单</button>
		<a class="btn gray" href="order_edit.php?id=<?php echo (int)$order['id']; ?>">修改订单</a>
	</form>
</div>
<?php } ?>

<?php if($order['status']=='paid'){ ?>
<div class="box form">
	<h3>登记发货</h3>
	<form method="post" action="order_action.php">
		<input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
		<input type="hidden" name="act" value="ship">
		物流公司 <input type="text" name="ship_company" value="顺丰速运">
		运单号 <input type="text" name="ship_no">
		<button class="btn" type="submit">确认发货并扣库存</button>
	</form>
</div>
<?php } ?>

<?php if($order['status']=='shipped'){ ?>
<div class="box">
	<form method="post" action="order_action.php">
		<input type="hidden" name="id" value="<?php echo (int)$order['id']; ?>">
		<input type="hidden" name="act" value="complete">
		<button class="btn" type="submit">确认完成</button>
	</form>
</div>
<?php } ?>

<div class="box">
	<h3>关联售后　<a href="ticket_edit.php?order_id=<?php echo (int)$order['id']; ?>">发起售后</a></h3>
	<table class="list">
		<tr><th>工单号</th><th>标题</th><th>状态</th></tr>
		<?php
		$hasTicket = false;
		while($ticket = pg_fetch_assoc($tickets)){
			$hasTicket = true;
		?>
		<tr>
			<td><a href="ticket_view.php?id=<?php echo (int)$ticket['id']; ?>"><?php echo h($ticket['ticket_no']); ?></a></td>
			<td><?php echo h($ticket['title']); ?></td>
			<td><?php echo h(ticket_status_label($ticket['status'])); ?></td>
		</tr>
		<?php
		}
		if(!$hasTicket){
			echo '<tr><td colspan="3" class="tip">这张订单还没有售后工单。</td></tr>';
		}
		?>
	</table>
</div>
<p><a class="btn gray" href="orders.php">返回列表</a></p>
<?php include('include/footer.php'); ?>
