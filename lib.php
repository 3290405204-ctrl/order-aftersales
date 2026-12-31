<?php
// 公共函数
include_once('conn.php');

function h($value){
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($value){
	return number_format((float)$value, 2);
}

function require_login(){
	session_start();
	if(!isset($_SESSION['staff_id']) || $_SESSION['staff_id']==''){
		header('Location: login.php');
		exit();
	}
}

function current_staff_name(){
	if(isset($_SESSION['display_name'])){
		return $_SESSION['display_name'];
	}
	return '未登录';
}

function current_staff_id(){
	if(isset($_SESSION['staff_id'])){
		return (int)$_SESSION['staff_id'];
	}
	return 0;
}

function role_label($role){
	if($role=='admin') return '管理员';
	if($role=='sales') return '销售';
	if($role=='service') return '售后';
	if($role=='finance') return '财务';
	return $role;
}

function order_status_label($status){
	if($status=='pending') return '待付款';
	if($status=='paid') return '已付款';
	if($status=='shipped') return '已发货';
	if($status=='completed') return '已完成';
	if($status=='cancelled') return '已取消';
	return $status;
}

function ticket_status_label($status){
	if($status=='open') return '待受理';
	if($status=='processing') return '处理中';
	if($status=='resolved') return '已解决';
	if($status=='closed') return '已关闭';
	return $status;
}

function ticket_type_label($type){
	if($type=='repair') return '维修';
	if($type=='refund') return '退款';
	if($type=='exchange') return '换货';
	if($type=='complaint') return '投诉';
	return $type;
}

function ticket_priority_label($priority){
	if($priority=='low') return '低';
	if($priority=='medium') return '中';
	if($priority=='high') return '高';
	return $priority;
}

function customer_level_label($level){
	if($level=='' || $level==null){
		return '普通';
	}
	return $level;
}

// 生成当天单号
function next_no($link, $prefix, $table, $column){
	$date = date('Ymd');
	$like = $prefix.$date.'%';
	$sql = "SELECT ".$column." FROM ".$table." WHERE ".$column." LIKE $1 ORDER BY ".$column." DESC LIMIT 1";
	$res = pg_query_params($link, $sql, array($like));
	$row = $res ? pg_fetch_assoc($res) : false;
	$seq = 1;
	if($row && !empty($row[$column])){
		$seq = ((int)substr($row[$column], -3)) + 1;
	}
	$no = $seq;
	if($seq < 10){
		$no = '00'.$seq;
	}else if($seq < 100){
		$no = '0'.$seq;
	}
	return $prefix.$date.$no;
}

function write_log($link, $module, $action, $detail){
	$ip = '';
	if(isset($_SERVER['REMOTE_ADDR'])){
		$ip = $_SERVER['REMOTE_ADDR'];
	}
	pg_query_params(
		$link,
		'INSERT INTO op_logs(staff_id, staff_name, module, action, detail, ip) VALUES($1,$2,$3,$4,$5,$6)',
		array(current_staff_id(), current_staff_name(), $module, $action, $detail, $ip)
	);
}

function page_no(){
	$page = 1;
	if(isset($_GET['page'])){
		$page = (int)$_GET['page'];
	}
	if($page < 1){
		$page = 1;
	}
	return $page;
}

function page_html($total, $page, $size, $keep){
	$pages = (int)ceil($total / $size);
	if($pages < 1){
		$pages = 1;
	}
	$html = '<div class="page">共 '.(int)$total.' 条，第 '.$page.' / '.$pages.' 页　';
	for($i=1; $i<=$pages; $i++){
		if($i == $page){
			$html .= '<span>'.$i.'</span>';
		}else{
			$html .= '<a href="?'.$keep.'&page='.$i.'">'.$i.'</a>';
		}
	}
	$html .= '</div>';
	return $html;
}

function keep_query($keys){
	$arr = array();
	foreach($keys as $key){
		if(isset($_GET[$key]) && $_GET[$key] !== ''){
			$arr[] = $key.'='.urlencode($_GET[$key]);
		}
	}
	return implode('&', $arr);
}
?>
