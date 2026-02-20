<?php
include('funciones/ip.php'); 
$vale=0;
$nivel="";
$msg="";
if (isset($_POST['clave']) AND $_POST['clave']!="") {
    $clave = $_POST['clave'];
    $Vale = array();
	$Vale = verificaIp($db,$clave); 
	//print_r($Vale); 
	$vale = $Vale[0];//echo $vale."<br>";
	$nivel = $Vale[1];// echo $nivel. "<br>";
	$msg = $Vale[2]; //echo $Vale[2]. "<br>";//exit;
	//if($vale==0){header("Location: http://www2.jus.mendoza.gov.ar"); exit; }
	//if($nivel==""){header("Location: http://www2.jus.mendoza.gov.ar"); exit; }
   //exit;
  	if($vale==0 OR $nivel==""){
		$msg = '<div style="text-align:center; color:#FF0000; font-size:16px; font-weight:bold; ">';
		$msg.= '<hr>ERROR: NO TIENE PERMISOS DE ACCESO<br>';
		$msg.= '<a href="claves.php" title="reintentar" target="_self">Reintentar</a> <hr>';
		$msg.= '</div>';
	}else{ echo $msg; exit;
		$msg = '<div style="text-align:left; color:#FFFFFF; font-size:16px; font-weight:bold; ">';
		$msg.= 'Bienvenido '.$Vale[2].'</div>';
	}	
}

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Gestion de Claves</title>
</head>

<body>

<div id="contenedor">

<?php 
	if (!isset($_POST['clave']) OR $_POST['clave']=="") { ?>
		<form action="claves.php" method="post">
			<input name="clave" id="clave" type="text">
			<input type="submit" value="aceptar">
		</form>

<?php }else{ ?>
	<div><?php echo $msg; ?></div>

<?php } ?>

</div>


</body>
</html>
