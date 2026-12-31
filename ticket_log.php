<?php
include('lib.php');
require_login();

$ticketId = 0;
$content = '';
if(isset($_POST['ticket_id'])){ $ticketId = (int)$_POST['ticket_id']; }
if(isset($_POST['content'])){ $content = trim($_POST['content']); }
if($ticketId <= 0 || $content == ''){
	die('跟进内容不能为空');
}

pg_query_params($link, 'INSERT INTO ticket_logs(ticket_id, staff_id, staff_name, action, content) VALUES($1,$2,$3,$4,$5)',
	array($ticketId, current_staff_id(), current_staff_name(), '跟进', $content));
pg_query_params($link, "UPDATE tickets SET status = CASE WHEN status='open' THEN 'processing' ELSE status END, updated_at=NOW() WHERE id=$1", array($ticketId));
write_log($link, '售后', '跟进', '工单ID '.$ticketId);
header('Location: ticket_view.php?id='.$ticketId);
exit();
?>
