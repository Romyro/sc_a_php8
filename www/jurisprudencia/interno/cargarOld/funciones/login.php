<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
if ($_GET[usuario] && $_GET[clave]){
	$usuario = $_GET[usuario];
	$clave = $_GET[clave];	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM juris_usuarios WHERE juris_usuarios.usuario LIKE '".$usuario."'  AND juris_usuarios.clave LIKE '".$clave."'";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	$filas = $result->RecordCount();
	if ($filas == 1){
		$_SESSION["usuario"]=$usuario;
		echo '1';
	}
	else{echo '0';}
}else{echo '2';}


?>
