<?php
include('lib.php');
require_login();

$id = 0;
$orderId = 0;
$type = 'repair';
$priority = 'medium';
$status = 'open';
$title = '';
$content = '';
$result = '';
$assigneeId = 0;
$contactName = '';
$contactPhone = '';
if(isset($_POST['id'])){ $id = (int)$_POST['id']; }
if(isset($_POST['order_id'])){ $orderId = (int)$_POST['order_id']; }
if(isset($_POST['type'])){ $type = trim($_POST['type']); }
if(isset($_POST['priority'])){ $priority = trim($_POST['priority']); }
if(isset($_POST['status'])){ $status = trim($_POST['status']); }
if(isset($_POST['title'])){ $title = trim($_POST['title']); }
if(isset($_POST['content'])){ $content = trim($_POST['content']); }
if(isset($_POST['result'])){ $result = trim($_POST['result']); }
if(isset($_POST['assignee_id'])){ $assigneeId = (int)$_POST['assignee_id']; }
if(isset($_POST['contact_name'])){ $contactName = trim($_POST['contact_name']); }
if(isset($_POST['contact_phone'])){ $contactPhone = trim($_POST['contact_phone']); }

$orderRes = pg_query_params($link, 'SELECT customer_id FROM orders WHERE id=$1', array($orderId));
$order = pg_fetch_assoc($orderRes);
if(!$order){
	die('关联订单不存在');
}
if($title == ''){
	die('请填写标题');
}
$customerId = (int)$order['customer_id'];
if($contactName == '' || $contactPhone == ''){
	$cust = pg_fetch_assoc(pg_query_params($link, 'SELECT name, phone FROM customers WHERE id=$1', array($customerId)));
	if($contactName == ''){
		$contactName = $cust['name'];
	}
	if($contactPhone == ''){
		$contactPhone = $cust['phone'];
	}
}

$assigneeSql = null;
if($assigneeId > 0){
	$assigneeSql = $assigneeId;
}

if($id > 0){
	$ok = pg_query_params($link, 'UPDATE tickets SET order_id=$1, customer_id=$2, type=$3, priority=$4, status=$5, title=$6, content=$7, result=$8, assignee_id=$9, contact_name=$10, contact_phone=$11, updated_at=NOW() WHERE id=$12',
		array($orderId, $customerId, $type, $priority, $status, $title, $content, $result, $assigneeSql, $contactName, $contactPhone, $id));
	if(!$ok){
		die('保存失败：'.pg_last_error($link));
	}
	$logText = '更新了工单信息';
	if($result != ''){
		$logText = $result;
	}
	pg_query_params($link, 'INSERT INTO ticket_logs(ticket_id, staff_id, staff_name, action, content) VALUES($1,$2,$3,$4,$5)',
		array($id, current_staff_id(), current_staff_name(), ticket_status_label($status), $logText));
	write_log($link, '售后', '处理', '工单ID '.$id);
	header('Location: ticket_view.php?id='.$id);
	exit();
}

$ticketNo = next_no($link, 'AS', 'tickets', 'ticket_no');
$res = pg_query_params($link, 'INSERT INTO tickets(ticket_no, order_id, customer_id, type, priority, status, title, content, result, assignee_id, contact_name, contact_phone) VALUES($1,$2,$3,$4,$5,$6,$7,$8,$9,$10,$11,$12) RETURNING id',
	array($ticketNo, $orderId, $customerId, $type, $priority, $status, $title, $content, $result, $assigneeSql, $contactName, $contactPhone));
if(!$res){
	die('工单保存失败：'.pg_last_error($link));
}
$newId = (int)pg_fetch_assoc($res)['id'];
$logContent = '新建售后工单';
if($content != ''){
	$logContent = $content;
}
pg_query_params($link, 'INSERT INTO ticket_logs(ticket_id, staff_id, staff_name, action, content) VALUES($1,$2,$3,$4,$5)',
	array($newId, current_staff_id(), current_staff_name(), '登记', $logContent));
write_log($link, '售后', '登记', $ticketNo);
header('Location: ticket_view.php?id='.$newId);
exit();
?>
