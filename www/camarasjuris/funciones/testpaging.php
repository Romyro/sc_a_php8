<?php

error_reporting(E_ALL);


include_once('../../adodb/adodb.inc.php');
include_once('adodb-pager.inc.php');
include('../../Connections/bibli.php');

$driver = 'mysql';
$sql = 'select * from cam_fallos where tribunal LIKE "1CC1"';


if (empty($driver) or $driver == 'mysql') {
	$db = NewADOConnection('mysql');
	$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
}


//$db->pageExecuteCountRows = false;

$db->debug = true;

if (0) {
$rs = &$db->Execute($sql);
include_once('../../adodb/toexport.inc.php');
print "<pre>";
print rs2csv($rs); # return a string

print '<hr />';
$rs->MoveFirst(); # note, some databases do not support MoveFirst
print rs2tab($rs); # return a string

print '<hr />';
$rs->MoveFirst();
rs2tabout($rs); # send to stdout directly
print "</pre>";
}

$pager = new ADODB_Pager($db,$sql);
$pager->showPageLinks = true;
$pager->linksPerPage = 10;
$pager->cache = 60;
$pager->Render($rows=7);
?>