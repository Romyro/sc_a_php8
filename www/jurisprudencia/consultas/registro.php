<?php
$coneccion = "juris_user";
?><?php

  //    Copyright (c) Interakt Online 2001
  //    http://www.interakt.ro/

  require("./../../../adodb/adodb.inc.php");
  require("./../../../Connections/jurisprudencia.php");
?><?php
if ($accion == "buscando") {
   $Bregistrado=$jurisprudencia->Execute("SELECT *  FROM usuarios where documento='$documento'") or DIE($jurisprudencia->ErrorMsg());
   $Bregistrado_numRows=0;
   $Bregistrado__totalRows=$Bregistrado->RecordCount();
	if ($Bregistrado__totalRows == 1) {
	$usuario = $Bregistrado->Fields("documento");
	print("<html><head>
	<script>
	function salir() {
	opener.location.href='index.php?usuario=$documento';
	window.close();
	}
	</script>
	</head>	
	<body><center><h2>Usuario Encontrado</h2></center><br>
		<hr>
		<p align='center'>Bienvenido " .$Bregistrado->Fields("nombre") ."<br>
		.................................................................</p>
		<center><input type='button' value='Salir' onclick='salir()'>
		</center>");		
		exit;
		}
	if ($Bregistrado__totalRows == 0) {
	print("<html><head>
	<script>
	function salir() {
	opener.location.href='index.php';
	window.close();
	}
	</script>
	</head>
	<body><center><h2>Usuario NO Encontrado</h2></center><br>
		<hr>
		<p align='center'>Por Favor, vuelva a intentarlo.<br>
		.................................Gracias................................</p>
		<center><input type='button' value='Página de Consultas' onclick='salir()'>
		<input type='button' value='Intentarlo Nuevamente' onclick=javascript:location.href='registro.php?accion=registrado'>		
		</center>");			
		exit;
	}
} // fin del registrado
if ($accion == "registro") {

   $Busuarios=$jurisprudencia->Execute("SELECT *  FROM usuarios where documento='$documento'") or DIE($jurisprudencia->ErrorMsg());
   $Busuarios_numRows=0;
   $Busuarios__totalRows=$Busuarios->RecordCount();

if ($Busuarios__totalRows == 1) {
	print("<html><head>
	<script>
	function salir() {
	opener.location.href='index.php';
	window.close();
	}
	</script>
	</head>
	<body><center><h2>Usuario Encontrado</h2></center><br>
		<hr>
		<p align='center'>Los datos ingresados corresponden a un usuario ya ingresado al sistema.<br>
		Por favor intene nuevamente o utilice la opción USUARIOS YA REGISTRADOS.<br>
		.................................Gracias................................</p>
		<center><input type='button' value='Salir' onclick='salir()'>
		</center>");		
	$Busuarios->Close();
	exit;
	} // fin igual 1
if ($Busuarios__totalRows == 0) {
   $agrega=$jurisprudencia->Execute("INSERT INTO usuarios SET nombre='$nombre',documento='$documento'") or DIE($jurisprudencia->ErrorMsg());	
   $Busca=$jurisprudencia->Execute("SELECT *  FROM usuarios where documento='$documento'");
    $Busca_numRows=0;
   $Busca__totalRows=$Busca->RecordCount();
   if ($Busca__totalRows == 1) {
	   	print("<html><head>
	<script>
	function salir() {
	opener.location.href='index.php?usuario=$documento';
	window.close();
	}
	</script>
	</head><body><center><h2>Usuario CREADO SATISFACTORIAMENTE</h2></center><br>
			Nombre    : $nombre<br>
			Documento : $documento<br>
			<hr>
			<p align='center'>Los datos ingresados han sido agregados al banco de usuarios del sistema.<br>
			Por favor pulse sobre el botón Salir en ingrese en USUARIOS YA REGISTRADOS.<br>
			.................................Gracias................................</p>
			<center><input type='button' value='Salir' onclick='salir()'>
			</center>");		
			}
		$Busuarios->Close();
		exit;
	} // fin igual 0
}
	
?>
<html>
<head>
<title>Untitled Document</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="JavaScript">
<!--
<!--
function verifica(x) {
var estado = 0;
var msg = '';
if (x==1) {
	if (!form1.nombre.value)    {estado = 1;}
	if (!form1.documento.value) {estado = 2;}
	}
if (x==2) {
	if (!form2.documento.value)    {estado = 3;}
	}
if (estado == 0) {return true;}
else {
		if (estado==1) {msg = "El campo Nombre no puede estar vacío";}
		if (estado==2 || estado==3) {msg = "El campo Documento no puede estar vacío";}
	alert("Se han encontrado Errores al procesar la Información:\n\n" + msg);
	if (estado == 1) {form1.nombre.focus();}
	if (estado == 2) {form1.documento.focus();}
	if (estado == 3) {form2.documento.focus();}
	return false;
	}	

}
function salir() {
window.close();
}
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
// -->

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

//-->
</script>
<style type="text/css">
<!--
.ventana {  background-color: #D2CBC1; border-style: outset; border-top-width: thin; border-right-width: thin; border-bottom-width: thin; border-left-width: thin}
-->
</style>
</head>
<body bgcolor="#FFFFFF" text="#000000">
<div id="registro" style="position:absolute; left:121px; top:105px; width:379px; height:132px; z-index:1; visibility: hidden" class="ventana"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#660000">
    <tr> 
      <td height="16"> 
        <div align="center"><font color="#FFFFFF"> PARA USUARIOS YA REGISTRADOS</font></div>
      </td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td align="center"> 
        <form name="form2" method="post" action="registro.php" onSubmit="return verifica(2)">
          <font face="Verdana, Arial, Helvetica, sans-serif" size="2">Ingrese 
          su Clave de Acceso.</font> 
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td align="right" height="43">Clave de Acceso:</td>
              <td height="43"> 
                <input type="text" name="documento">
                <input type="hidden" name="accion" value="buscando">
              </td>
            </tr>
            <tr align="center"> 
              <td colspan="2"> 
                <input type="submit" name="Submit" value="Enviar">
                <input type="reset" name="Submit2" value="Borrar">
                <input type="button" name="Submit4" value="Cancelar" onclick="salir()">
              </td>
            </tr>
          </table>
        </form></td>
    </tr>
  </table>
  <p>&nbsp;</p>
</div>
<div id="nuevo" style="position:absolute; left:121px; top:35px; width:379px; height:132px; z-index:1; visibility: hidden" class="ventana"> 
  <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#660000">
    <tr> 
      <td height="16"> 
        <div align="center"><font color="#FFFFFF">NUEVO USUARIOS</font></div>
      </td>
    </tr>
  </table>
  <br>
  <table width="95%" border="1" cellspacing="0" cellpadding="0" align="center">
    <tr> 
      <td> 
        <form name="form1" method="post" action="registro.php" onSubmit="return verifica(1)">
          <p align="justify"><font face="Verdana, Arial, Helvetica, sans-serif" size="2">Ingrese 
          su <b>Nombre y Apellido</b> y su Clave de acceso. Si utiliza su <b>Documento 
          de identidad</b> NO PONGA PUNTOS. El presente sistema de registro es 
          al solo efecto de crear un sistema personalizado de consultas. En el 
          Usted podr&aacute; ver todas las consultas realizadas, repetir b&uacute;squedas, 
          etc. Tenemos como objetivo agilizar sus consultas al sistema de Jurisprudencia. 
          </font></p>
          <hr>
          <table width="100%" border="0" cellspacing="0" cellpadding="0">
            <tr> 
              <td align="right">Nombre y Apellido:</td>
              <td> 
                <input type="text" name="nombre" onBlur="MM_validateForm('documento','','R','nombre','','R');return document.MM_returnValue">
              </td>
            </tr>
            <tr> 
              <td align="right" height="39">Clave de Acceso:</td>
              <td height="39"> 
                <input type="text" name="documento">
                <input type="hidden" name="accion" value="registro">
              </td>
            </tr>
            <tr align="center"> 
              <td colspan="2"> 
                <input type="submit" name="Submit3" value="Enviar">
                <input type="reset" name="Submit22" value="Borrar">
                <input type="button" name="Submit5" value="Cancelar" onclick="salir()">
              </td>
            </tr>
          </table>
        </form></td>
    </tr>
  </table>
  <p>&nbsp;</p>
</div>
<?php
if (!$accion) {print("<script>nuevo.style.visibility='visible';form1.nombre.focus()</script>");}
if ($accion=='registrado') {print("<script>registro.style.visibility='visible';form2.documento.focus()</script>");}
?>

</body>
</html>
