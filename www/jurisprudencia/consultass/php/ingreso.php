<?php
//echo "SID:$SID<br>Usuario:$usuario<br>Clave:$claves";exit;
//	................................................................................
//                                  SI HAY SESSION
//	................................................................................
if ($SID) {
	session_id($SID);
	session_start();
	$coneccion = "juris_consulta";
	require("./../../../../adodb/adodb.inc.php");
	require("./../../../../Connections/jurisprudencia.php");
	$lin = " WHERE usuario='$usuario' AND clave='$claves' AND base <='1' ";
	$ingreso=$jurisprudencia->Execute("SELECT * FROM juris_usuarios $lin") or DIE($jurisprudencia->ErrorMsg());
	$ingreso_numRows=0;
	$ingreso__totalRows=$ingreso->RecordCount();
	if ($ingreso__totalRows == 1) {
					$_SESSION['Lnombre']	= $ingreso->Fields("nombre");
					$_SESSION['LSID']		= $SID;
					$control = 1;
					}
	if ($ingreso__totalRows == 0) {$control=0;}
	}
//	................................................................................
//                                  NO HAY SESSION
//	................................................................................
else {
		header("location:../carga/identifica.htm");
		exit;
		}
//	................................................................................
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
var SID = "<?php echo $SID;?>";
function Ingresar() {
location.href="../carga/principal.php?SID=" + SID;
}
function Salir() {
location.href = "../carga/identifica.htm?SID=" + SID;
return;
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>
<link rel="stylesheet" href="../../../ventanas_estilos.css" type="text/css">
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="error" style="position:absolute; left:208px; top:106px; width:380px; height:135px; z-index:1; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_Verdana_10">
    <tr> 
      <td align="center" height="23"><b>&laquo;&laquo; Error al intentar ingresar 
        al Sistema &raquo;&raquo; </b></td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
    </tr>
    <tr> 
      <td align="center">Nombre de Usuario y/o Clave de ingreso ERRONEO</td>
    </tr>
    <tr> 
      <td align="center">&nbsp;</td>
    </tr>
    <tr> 
      <td align="center">&nbsp;</td>
    </tr>
    <tr> 
      <td align="center">Por favor intente nuevamente.....</td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td align="center"> 
        <input type="submit" name="Submit" value="Atras" onclick="history.back()" class="Botton_chico">
      </td>
    </tr>
  </table>
</div>
<div id="ok" style="position:absolute; left:160px; top:129px; width:498px; height:141px; z-index:2; visibility: hidden"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" class="Letra_Verdana_10">
    <tr> 
      <td align="center" class="Letra_Verdana_12"><b>Bienvenido 
        <?php echo $ingreso->Fields("nombre");?>
        </b> </td>
    </tr>
    <tr> 
      <td align="center">&nbsp;</td>
    </tr>
    <tr> 
      <td align="center"><b><u>Activando Sistemas de Carga y Administraci&oacute;n</u></b></td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
    </tr>
    <tr> 
      <td align="center">Jurisprudencia de la Suprema Corte de Justicia - Mendoza</td>
    </tr>
    <tr> 
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
  </table>
</div>
<?php
if ($control==1) {?>
<script>
ok.style.visibility = "visible";
setTimeout("Ingresar()",5000);
</script>
<?php } ?><?php
if ($control==0) {?>
<script>
error.style.visibility = "visible";
</script>
<?php } ?>
</body>
</html>
<?php
  $ingreso->Close();
?>
