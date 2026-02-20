<?php
error_reporting(E_ALL);
$coneccion = "juris_consulta";
?> 
<html>
<head>
<title>Usuarios Externos</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
function verifica() {
var usu = form1.usuario.value;
var cla = form1.clave.value;
var estado = 0;
var men = "";

if (!usu) {
			estado = 1;
			men = "..... ERROR .....\n\n El Nombre de USUARIO no puede estar vacío.-";
			}
if (!cla) {
			estado = 2;
			men = "..... ERROR .....\n\n El campo CLAVE no puede estar vacío.-";			
			}
if (estado == 0) {return true;}
else {
		alert(men);
		return false;
		}

}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->
</script>

<link rel="stylesheet" href="/documental/ventanas_estilos.css" type="text/css">

</head>
<body bgcolor="#FFFFFF" text="#000000" onload="form1.usuario.focus()">
<div id="barrita" style="position:absolute; left:277px; top:78px; width:399px; height:15px; z-index:10"><img src="/imagenes/viejas/separ.gif" width="398" height="17"></div>
<div id="titulos" style="position:absolute; left:190px; top:4px; width:574px; height:37px; z-index:9"> 
  <p align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><font size="4"> 
    <font color="#660000">INFORMATICA DOCUMENTAL</font></font><b><font size="4"><br>
    PODER JUDICIAL, MENDOZA</font></b><br>
    <font size="2"><b>Jurisprudencia de Corte y C&aacute;maras</b></font></font></p>
</div>
<div id="titulo2" style="position:absolute; left:30px; top:62px; width:127px; height:15px; z-index:8"> 
  <div align="center"><font face="Verdana, Arial, Helvetica, sans-serif"><b><font size="2">Poder 
    Judicial</font></b></font></div>
</div>
<div id="pais" style="position:absolute; left:9px; top:75px; width:171px; height:22px; z-index:5"> 
  <h3 align="center"><img src="/imagenes/bandera.gif" width="150" height="26"></h3>
</div>
<div id="logo" style="position:absolute; left:-9px; top:4px; width:186px; height:70px; z-index:7"><img src="/imagenes/escu_mediano.gif" width="200" height="68"></div>
<div id="pregunta" style="position:absolute; left:216px; top:187px; width:408px; height:201px; z-index:11" class="ventana_marcos"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr> 
      <td> 
        <div align="center"><font face="Arial, Helvetica, sans-serif" size="2"><b><font color="#660000">Por 
          favor ingrese su Nombre de Usuario y Clave de Acceso</font></b></font></div>
      </td>
    </tr>
  </table>
  <br>
  <table width="90%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <form name="form1" method="post" action="/jurisprudencia/interno/saij/ingreso.php" onsubmit="return verifica()">
          <br>
          <table width="79%" border="0" cellspacing="0" cellpadding="0" align="center">
            <tr> 
              <td height="33" width="49%" align="right"><font face="Arial, Helvetica, sans-serif" size="2">Nombre 
                Usuario:</font></td>
              <td height="33" width="51%"> 
                <input type="text" name="usuario">
              </td>
            </tr>
            <tr> 
              <td width="49%" align="right"><font face="Arial, Helvetica, sans-serif" size="2">Clave 
                Ingreso:</font></td>
              <td width="51%"> 
                <input type="password" name="clave">
              </td>
            </tr>
            <tr> 
              <td colspan="2" align="right">&nbsp;</td>
            </tr>
            <tr align="center"> 
              <td colspan="2"> 
<input type="submit" name="Submit" value="Ingresar">                
<input type="reset" name="Submit2" value="Borrar">
              </td>
            </tr>
          </table>
        </form>
      </td>
    </tr>
  </table>
</div>
</body>
</html>

