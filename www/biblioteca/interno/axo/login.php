<?php session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
$username = $_GET[username];
$password = $_GET[password];
if($_GET[username] && $_GET[password]){	
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_usuarios = "SELECT * FROM bib_usuarios WHERE bib_usuarios.usuario LIKE '$username' AND bib_usuarios.clave LIKE '$password'";
	//echo $query_usuarios;
	$usuarios = mysql_query($query_usuarios, $juris_carga) or die(mysql_error());
	$row_usuarios = mysql_fetch_assoc($usuarios);
	$totalRows_usuarios = mysql_num_rows($usuarios);
		//echo " ".$totalRows_usuarios;
		if($totalRows_usuarios==1){
			//session_id()= $username;
			//$usuario = $username;
			//define("usuario", $username);
			$_SESSION['usuario'] = $username;
			echo '1';
			//echo $usuario;
			//$_SESSION['test'] = 42;
			//$test = 43;
			//echo $_SESSION['test'];
			
		}
		if($totalRows_usuarios==0){echo '0';}					
	mysql_free_result($usuarios);
}	
else{echo'2';}
?>
