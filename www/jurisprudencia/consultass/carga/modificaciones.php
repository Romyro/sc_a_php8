<?php
/**
		.................. VARIABLES DE INGRESO .....................
		$SID = sesion activa
		$menu= si/no
		.............................................................
**/
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			echo "<script>window.close();</script>";
			exit;
			}
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<frameset cols="364,*" frameborder="NO" border="0" framespacing="0" rows="*"> 
  <frame name="izquierdo" scrolling="NO" noresize src="modifica_fallo.php?menu=<?php echo $menu;?>&SID=<?php echo $SID;?>&voz=<?php echo $voz;?>&archivo=<?php echo $archivo;?>&indice=<?php echo $index;?>&id=<?php echo $id;?>">
  <frame name="derecho" src="modifica_sumarios.php?menu=<?php echo $menu;?>&SID=<?php echo $SID;?>&accion=<?php echo $accion;?>&nfallo=<?php echo $nfallo;?>">
</frameset>
<noframes> 
<body bgcolor="#FFFFFF" text="#000000">
</body>
</noframes> 
</html>
