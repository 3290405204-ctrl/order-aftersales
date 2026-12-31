<?php
include('lib.php');
require_login();

$id = 0;
if(isset($_GET['id'])){
	$id = (int)$_GET['id'];
}
$res = pg_query_params($link, 'SELECT * FROM customers WHERE id=$1', array($id));
$row = pg_fetch_assoc($res);
if(!$row){
	header('Location: customers.php');
	exit();
}

$page_title = '编辑客户';
$menu = 'customers';
include('include/header.php');
?>
<div class="box form">
	<form method="post" action="customer_save.php">
		<input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
		<table>
			<tr><td class="lab">公司名称</td><td><input type="text" name="company" value="<?php echo h($row['company']); ?>"></td></tr>
			<tr><td class="lab">联系人</td><td><input type="text" name="name" value="<?php echo h($row['name']); ?>"></td></tr>
			<tr><td class="lab">电话</td><td><input type="text" name="phone" value="<?php echo h($row['phone']); ?>"></td></tr>
			<tr><td class="lab">邮箱</td><td><input type="text" name="email" value="<?php echo h($row['email']); ?>"></td></tr>
			<tr><td class="lab">地址</td><td><input type="text" name="address" value="<?php echo h($row['address']); ?>" style="width:360px;"></td></tr>
			<tr><td class="lab">等级</td><td>
				<select name="level">
					<option value="普通" <?php if($row['level']=='普通'){echo 'selected';} ?>>普通</option>
					<option value="重点" <?php if($row['level']=='重点'){echo 'selected';} ?>>重点</option>
				</select>
			</td></tr>
			<tr><td class="lab">备注</td><td><input type="text" name="remark" value="<?php echo h($row['remark']); ?>" style="width:360px;"></td></tr>
			<tr><td></td><td>
				<button class="btn" type="submit">保存</button>
				<a class="btn gray" href="customers.php">返回</a>
			</td></tr>
		</table>
	</form>
</div>
<?php include('include/footer.php'); ?>
