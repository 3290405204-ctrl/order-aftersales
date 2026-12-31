<?php
include('lib.php');
require_login();

$id = 0;
if(isset($_GET['id'])){
	$id = (int)$_GET['id'];
}
$row = array(
	'id' => 0, 'sku' => '', 'name' => '', 'spec' => '', 'unit' => '件',
	'price' => '', 'stock' => 0, 'warn_stock' => 5, 'status' => 1, 'remark' => '',
);
if($id > 0){
	$res = pg_query_params($link, 'SELECT * FROM products WHERE id=$1', array($id));
	$found = pg_fetch_assoc($res);
	if($found){
		$row = $found;
	}
}

$page_title = '新增商品';
if($id > 0){
	$page_title = '编辑商品';
}
$menu = 'products';
include('include/header.php');
?>
<div class="box form">
	<form method="post" action="product_save.php">
		<input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
		<table>
			<tr><td class="lab">商品编码</td><td><input type="text" name="sku" value="<?php echo h($row['sku']); ?>"></td></tr>
			<tr><td class="lab">商品名称</td><td><input type="text" name="name" value="<?php echo h($row['name']); ?>"></td></tr>
			<tr><td class="lab">规格</td><td><input type="text" name="spec" value="<?php echo h($row['spec']); ?>"></td></tr>
			<tr><td class="lab">单位</td><td><input type="text" name="unit" value="<?php echo h($row['unit']); ?>"></td></tr>
			<tr><td class="lab">售价</td><td><input type="text" name="price" value="<?php echo h($row['price']); ?>"></td></tr>
			<tr><td class="lab">库存</td><td><input type="text" name="stock" value="<?php echo h($row['stock']); ?>"></td></tr>
			<tr><td class="lab">预警库存</td><td><input type="text" name="warn_stock" value="<?php echo h($row['warn_stock']); ?>"></td></tr>
			<tr><td class="lab">状态</td><td>
				<select name="status">
					<option value="1" <?php if((int)$row['status']==1){echo 'selected';} ?>>在售</option>
					<option value="0" <?php if((int)$row['status']==0){echo 'selected';} ?>>停用</option>
				</select>
			</td></tr>
			<tr><td class="lab">备注</td><td><textarea name="remark" rows="3"><?php echo h($row['remark']); ?></textarea></td></tr>
			<tr><td></td><td>
				<button class="btn" type="submit">保存</button>
				<a class="btn gray" href="products.php">返回</a>
			</td></tr>
		</table>
	</form>
</div>
<?php include('include/footer.php'); ?>
