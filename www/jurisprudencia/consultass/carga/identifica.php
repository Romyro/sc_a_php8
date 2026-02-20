<?php
if (!$SID) {
			session_start();
			$SID = session_id();
			}
if ($SID) {
			session_id($SID);
			session_start();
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
</head>
<body bgcolor="#F7F7F7" text="#000000" onload=f1.usuario.focus()>
<div id="Layer1" style="position:absolute; left:234px; top:11px; width:304px; height:21px; z-index:1"> 
  <h3 align="center"><font color="#663333">IDENTIFICACI&Oacute;N DE USUARIOS</font></h3>
</div>
<div id="Layer2" style="position:absolute; left:179px; top:94px; width:442px; height:109px; z-index:2"> 
  <form name="f1" method="post" action="../php/ingreso.php">
    <table width="75%" border="0" align="center">
      <tr bgcolor="#66CCFF"> 
        <td colspan="2"> 
          <div align="center"><b>Ingreso de Informaci&oacute;n</b></div>
        </td>
      </tr>
      <tr bgcolor="#CCCC99"> 
        <td width="39%"> 
          <div align="right">Usuario</div>
        </td>
        <td> 
          <input type="text" name="usuario">
        </td>
      </tr>
      <tr bgcolor="#CCCC99"> 
        <td width="39%"> 
          <div align="right">Clave de Acceso</div>
        </td>
        <td> 
          <input type="password" name="claves">
        </td>
      </tr>
      <tr bgcolor="#CCCC99"> 
        <td colspan="2"> 
          <div align="center">
            <input type="submit" name="Submit" value="Ingresar">
            <input type="reset" name="Submit2" value="Borrar">
            <input type="hidden" name="SID" value="<?php echo $SID;?>">
          </div>
        </td>
      </tr>
    </table>
    </form>
  <p>&nbsp;</p>
</div>
</body>
</html>

