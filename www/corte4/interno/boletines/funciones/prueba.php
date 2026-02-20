<?php 
include("basicas.php"); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
require("class.phpmailer.php");
header("Cache-Control: no-store, no-cache, must-revalidate"); 
//header("Content-Type: text/html; charset=iso-8859-1");
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	echo $clave." = ".$valor."\n";
}
$mail = new PHPMailer();
echo "entro";
?>