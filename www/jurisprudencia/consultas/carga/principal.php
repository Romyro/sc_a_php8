<?php
/**
	................ VARIABLE DE INGRESO .........................
			$SID : sesion activa;
	..............................................................
**/
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {
			header("location:index.htm");
			exit;
			}
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>
<style type="text/css">
<!--
-->
</style>
<link rel="stylesheet" href="../../setup/titulos.css" type="text/css">
<link rel="stylesheet" href="../../setup/parrafos.css" type="text/css">
</head>

<body bgcolor="#F7F7F7" text="#000000" onLoad="parent.superior.location.href='../../bordes/borde_carga.php?SID=<?php echo $SID;?>'">
<div id="Layer1" style="position:absolute; left:162px; top:18px; width:477px; height:75px; z-index:1"> 
  <p style="margin-top: 0; margin-bottom: 0" align="center"><font face="Verdana, Arial, Helvetica, sans-serif"> 
    <b><font size="4">SISTEMA DE CARGA Y ADMINISTRACION</font></b></font></p>
  <p style="margin-top: 0; margin-bottom: 0" align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">JURISPRUDENCIA 
    DE LA SUPREMA CORTE DE JUSTICIA</font></p>
  <p style="margin-top: 0; margin-bottom: 0" align="center"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">PODER 
    JUDICIAL, MENDOZA</font></p>
  </div>
<div id="Layer2" style="position:absolute; left:38px; top:166px; width:719px; height:132px; z-index:2; background-color: #ECECDF; layer-background-color: #ECECDF; border: 1px none #000000"> 
  <p align="center"><font size="3"><b>En el marco superior dispone de botones 
    de acci&oacute;n:</b></font></p>
  <p align="left"><font size="2"><i><b>Crear Registro:</b></i> Nos permite crear 
    un nuevo registro de jurisprudencia previo cheque autom&aacute;tico que realiza 
    el sistema para determinar fallos y/o sumarios repetidos.</font></p>
  <p align="left"><font size="2"><b><i>Modificar Registros:</i></b> Con esta opci&oacute;n 
    Ud. podr&aacute; seleccionar un registro determinado y realizar modificaciones 
    en su contenido. Existen campos donde <b>NO SE PERMITEN CAMBIOS</b> por parte 
    de los usuarios.-</font></p>
  </div>
</body>
</html>
