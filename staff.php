<?php
include('lib.php');
require_login();

$page_title = '员工账号';
$menu = 'staff';
$list = pg_query($link, 'SELECT * FROM staff ORDER BY id');

include('include/header.php');
?>
<div class="box">
	<table class="list">
		<tr><th>账号</th><th>姓名</th><th>部门</th><th>角色</th><th>电话</th><th>状态</th></tr>
		<?php
		while($row = pg_fetch_assoc($list)){
			$st = '停用';
			if((int)$row['status'] == 1){
				$st = '启用';
			}
		?>
		<tr>
			<td><?php echo h($row['username']); ?></td>
			<td><?php echo h($row['display_name']); ?></td>
			<td><?php echo h($row['dept']); ?></td>
			<td><?php echo h(role_label($row['role'])); ?></td>
			<td><?php echo h($row['phone']); ?></td>
			<td><?php echo $st; ?></td>
		</tr>
		<?php
		}
		?>
	</table>
</div>
<div class="box form">
	<h3>新增员工</h3>
	<form method="post" action="staff_save.php">
		<table>
			<tr><td class="lab">登录账号</td><td><input type="text" name="username"></td></tr>
			<tr><td class="lab">初始密码</td><td><input type="password" name="password"></td></tr>
			<tr><td class="lab">姓名</td><td><input type="text" name="display_name"></td></tr>
			<tr><td class="lab">部门</td><td><input type="text" name="dept"></td></tr>
			<tr><td class="lab">电话</td><td><input type="text" name="phone"></td></tr>
			<tr><td class="lab">角色</td><td>
				<select name="role">
					<option value="sales">销售</option>
					<option value="service">售后</option>
					<option value="finance">财务</option>
					<option value="admin">管理员</option>
				</select>
			</td></tr>
			<tr><td></td><td><button class="btn" type="submit">保存账号</button></td></tr>
		</table>
	</form>
</div>
<?php include('include/footer.php'); ?>
