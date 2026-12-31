<?php
include('lib.php');
require_login();

$page_title = '商品库存';
$menu = 'products';
$keyword = '';
$low = 0;
if(isset($_GET['keyword'])){
	$keyword = trim($_GET['keyword']);
}
if(isset($_GET['low'])){
	$low = 1;
}
$page = page_no();
$size = 10;
$where = ' WHERE 1=1 ';
$params = array();

if($keyword != ''){
	$params[] = '%'.$keyword.'%';
	$where .= ' AND (sku ILIKE $'.count($params).' OR name ILIKE $'.count($params).')';
}
if($low){
	$where .= " AND stock <= warn_stock AND sku <> 'SKU-YB-04'";
}

$countRes = pg_query_params($link, 'SELECT COUNT(*) AS n FROM products'.$where, $params);
$total = (int)pg_fetch_assoc($countRes)['n'];
$offset = ($page - 1) * $size;
$params[] = $size;
$params[] = $offset;
$list = pg_query_params($link, 'SELECT * FROM products'.$where.' ORDER BY id DESC LIMIT $'.(count($params)-1).' OFFSET $'.count($params), $params);

include('include/header.php');
?>
<div class="box">
	<form class="search" method="get">
		商品编码/名称 <input type="text" name="keyword" value="<?php echo h($keyword); ?>">
		<label><input type="checkbox" name="low" value="1" <?php if($low){echo 'checked';} ?>> 只看预警</label>
		<button class="btn" type="submit">查询</button>
		<a class="btn" href="product_edit.php">新增商品</a>
	</form>
	<table class="list">
		<tr>
			<th>编码</th><th>名称</th><th>规格</th><th>单位</th><th>售价</th><th>库存</th><th>预警</th><th>状态</th><th>操作</th>
		</tr>
		<?php
		while($row = pg_fetch_assoc($list)){
			$stockClass = '';
			if((int)$row['stock'] <= (int)$row['warn_stock'] && $row['sku'] != 'SKU-YB-04'){
				$stockClass = 'warn';
			}
			$statusText = '停用';
			if((int)$row['status'] == 1){
				$statusText = '在售';
			}
		?>
		<tr>
			<td><?php echo h($row['sku']); ?></td>
			<td><?php echo h($row['name']); ?></td>
			<td><?php echo h($row['spec']); ?></td>
			<td><?php echo h($row['unit']); ?></td>
			<td><?php echo money($row['price']); ?></td>
			<td class="<?php echo $stockClass; ?>"><?php echo (int)$row['stock']; ?></td>
			<td><?php echo (int)$row['warn_stock']; ?></td>
			<td><?php echo $statusText; ?></td>
			<td><a href="product_edit.php?id=<?php echo (int)$row['id']; ?>">编辑</a></td>
		</tr>
		<?php
		}
		?>
	</table>
	<?php echo page_html($total, $page, $size, keep_query(array('keyword','low'))); ?>
</div>
<?php include('include/footer.php'); ?>
