<?php
$configFile = dirname(__FILE__).'/config.php';
if(!file_exists($configFile)){
	die('请先复制 config.example.php 为 config.php，并填写数据库信息');
}
$cfg = include($configFile);
$connStr = 'host='.$cfg['host'].' port='.$cfg['port'].' dbname='.$cfg['dbname'].' user='.$cfg['user'].' password='.$cfg['password'];
$link = pg_connect($connStr) or die('数据库连接失败：'.pg_last_error());
pg_query($link, "SET client_encoding TO 'UTF8'");
?>
