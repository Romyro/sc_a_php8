<?php
if (!$SID) {
			echo "<script>window.close();</script>";
			exit;
			}
if ($login=="si" && $usuario && $clave) {
	require_once('../../../../Connections/MX_Jurisprudencia.php');
	mysql_select_db($database_MX_Jurisprudencia, $MX_Jurisprudencia);
	$query_Usuarios = "SELECT nombre FROM ad_usuarios WHERE usuario='$usuario' AND clave='$clave'";
	$Usuarios = mysql_query($query_Usuarios, $MX_Jurisprudencia) or die(mysql_error());
	$row_Usuarios = mysql_fetch_assoc($Usuarios);
	$totalRows_Usuarios = mysql_num_rows($Usuarios);
	if ($totalRows_Usuarios == 0) {
			echo "<center><b>";
			echo "<br>Usuario No Autorizado </b><br><br>";
			echo "..........  Reactivando Página Inicial ....... Cerrando Ventana .....</center>";
			echo "<script>opener.location.href='index.php?SID=$SID';";
			echo "setTimeout('window.close()',500);</script>";
			exit;
			}
	if ($totalRows_Usuarios == 1) {
			session_id($SID);
			session_start();
			$NomUsu = $row_Usuarios['nombre'];
			$_SESSION['NomUsu'] = $NomUsu;
			$usr = 1;
			$_SESSION['visible'] = $usr;
			echo "<center><b>";
			echo "<br>Usuario Aceptado</b><br><br>";
			echo "..........  Reactivando Página Inicial ....... Cerrando Ventana .....</center>";
			echo "<script>opener.location.href='index.php?SID=$SID';";
			echo "setTimeout('window.close()',500);</script>";
			}
	mysql_free_result($Usuarios);
	exit;
	}
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
<link href="../../../ventanas_estilos.css" rel="stylesheet" type="text/css">
<script language="javascript">
function Enviar(x) {
if (x == 1) {
	if (form1.usuario.value && form1.clave.value) {return true;}
	else {return false;}
	}
if (x == 0) {window.close();}
}
</script>
<style type="text/css">
<!--
.Estilo6 {
	color: #000099;
	font-size: 10pt;
	font-weight: bold;
}
-->
</style>
</head>

<body class="ventana_buttonface" >
<div id="LoginUsuarios" style="position:absolute; left:24px; top:12px; width:372px; height:174px; z-index:30; visibility: visible;">
  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td align="center" class="Letra_Verdana_12">&nbsp;<span class="Estilo6">Identificaci&oacute;n de Usuarios</span> </td>
    </tr>
  </table>
  <br>
  <table width="90%" height="129"  border="1" align="center" cellpadding="0" cellspacing="0" class="Letra_10">
    <tr>
      <td height="127" align="center">
	  <form action="<?php echo $PHP_SELF;?>" name="form1" onSubmit="return Enviar(1)">
          <table width="97%"  border="0" align="center" cellpadding="0" cellspacing="0" class="Letra_10">
            <tr>
              <td width="41%" height="35" align="right">Nombre:</td>
              <td width="59%" height="35" align="center">
			  <input name="usuario" type="text" id="usuario">
              </td>
            </tr>
            <tr>
              <td height="30" align="right">Clave:</td>
              <td height="30" align="center">
			  <input name="clave" type="password" id="clave"></td>
            </tr>
            <tr valign="bottom">
              <td height="30" colspan="2" align="center">
            <input name="BB" type="submit" class="Botton_chico" value="Enviar" onclick="Enviar(1)">
            <input name="BB1" type="reset" class="Botton_chico" value="Restablecer">
            <input name="BB2" type="button" class="Botton_chico" value="Cancelar" onclick="Enviar(0)">
            <input name="login" type="hidden" id="login" value="si">
            <input name="SID" type="hidden" id="SID" value="<?php echo $SID;?>"></td>
            </tr>
          </table>
      </form></td>
    </tr>
  </table>
</div>
<script>
form1.usuario.focus();
</script>
</body>
</html>