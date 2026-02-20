<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?>
<?php 
session_start();

$libre = $GLOBALS['libre'];
//echo "<br>libre: ".$libre."<br>";
$tesauro = $GLOBALS['tesauro'];
//echo "<br>tesauro: ".$tesauro."<br>";
$numero = $GLOBALS['numero'];
//echo "<br>numero: ".$numero."<br>";
$caratula = $GLOBALS['caratula'];
//echo "<br>caratula: ".$caratula."<br>";
$preopinante = $GLOBALS['preopinante'];
//echo "<br>preopinante: ".$preopinante."<br>";
?>
<?php require_once('../Connections/juris_carga.php'); ?>
<?php
$h_elegido = $GLOBALS['elegido'];
if($tesauro == ""){$tesauro = $GLOBALS['elegido'];}
//echo "<br>h_elegido: ".$h_elegido."<br>"; 
//echo "<br>tesauro: ".$tesauro."<br>";
$h_mat_elegida = $GLOBALS['h_mat_elegida'];
if($h_mat_elegida==""){$h_mat_elegida = 0;}
//echo "<br>h_materia: ".$h_mat_elegida."<br>";
$h_CotaTemporal= $GLOBALS['h_CotaTemporal'];
//echo "<br>CotaTemporal: ".$h_CotaTemporal."<br>";
$h_fecha01 = $GLOBALS['fecha01'];
//echo "<br>fecha01: ".$h_fecha01."<br>";
$h_fecha02 = $GLOBALS['fecha02'];
//echo "<br>fecha02: ".$h_fecha02."<br>";
$h_libro = 	$GLOBALS['libro'];
//echo "<br>h_libro: ".$h_libro."<br>";
$h_libronumero = $GLOBALS['libronumero'];
//echo "<br>h_libronumero: ".$h_libronumero."<br>";
$h_fojas = $GLOBALS['fojas'];
//echo "<br>h_fojas: ".$h_fojas."<br>";
$h_normas = $GLOBALS['normas'];
if($h_normas==""){$h_normas = 0;}
//echo "<br>h_normas: ".$h_normas."<br>";
$h_nombrenorma = $GLOBALS['h_nombrenorma'];
//echo "<br>h_nombrenorma: ".$h_nombrenorma."<br>";
$h_ley_numero = $GLOBALS['ley_numero'];
//echo "<br>h_ley_numero: ".$h_ley_numero."<br>";
$h_articulo = $GLOBALS['articulo'];
//echo "<br>h_articulo: ".$h_articulo."<br>";
?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_sql_normas = "SELECT * FROM Normas ORDER BY Normas.descripcion";
$sql_normas = mysql_query($query_sql_normas, $juris_carga) or die(mysql_error());
$row_sql_normas = mysql_fetch_assoc($sql_normas);
$totalRows_sql_normas = mysql_num_rows($sql_normas);

mysql_select_db($database_juris_carga, $juris_carga);
$query_consulta_materia = "SELECT DISTINCT * FROM materias ";
$consulta_materia = mysql_query($query_consulta_materia, $juris_carga) or die(mysql_error());
$row_consulta_materia = mysql_fetch_assoc($consulta_materia);
$totalRows_consulta_materia = mysql_num_rows($consulta_materia);


//exit;
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>CONSULTA DE JURISPRUDENCIA - SUPREMA CORTE DE JUSTICIA</title>
<!--Hoja de estilos del calendario -->
<link rel="stylesheet" type="text/css" media="all" href="Calendario/calendar-blue.css"/>
<!-- librería principal del calendario -->
<script type="text/javascript" src="Calendario/calendar.js"></script>
<!-- librería para cargar el lenguaje deseado -->
<script type="text/javascript" src="Calendario/calendar-es.js"></script>
<!-- librería que declara la función Calendar.setup, que ayuda a generar un calendario en unas pocas líneas de código -->
<script type="text/javascript" src="Calendario/calendar-setup.js"></script>
<SCRIPT language=javascript src="fun_js.js">
//estoy incluyendo el fichero "fun_js.js" 
</SCRIPT>
<style type="text/css">
<!--
.Estilo2 {
	font-size: smaller;
	font-weight: bold;
}
.Estilo3 {font-size: smaller}
.Estilo5 {
	font-size: 24px;
	color: #000000;
	font-weight: bold;
}
-->
</style>
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_preloadImages() { //v3.0
  var d=document; if(d.images){ if(!d.MM_p) d.MM_p=new Array();
    var i,j=d.MM_p.length,a=MM_preloadImages.arguments; for(i=0; i<a.length; i++)
    if (a[i].indexOf("#")!=0){ d.MM_p[j]=new Image; d.MM_p[j++].src=a[i];}}
}

function MM_findObj(n, d) { //v4.01
  var p,i,x;  if(!d) d=document; if((p=n.indexOf("?"))>0&&parent.frames.length) {
    d=parent.frames[n.substring(p+1)].document; n=n.substring(0,p);}
  if(!(x=d[n])&&d.all) x=d.all[n]; for (i=0;!x&&i<d.forms.length;i++) x=d.forms[i][n];
  for(i=0;!x&&d.layers&&i<d.layers.length;i++) x=MM_findObj(n,d.layers[i].document);
  if(!x && d.getElementById) x=d.getElementById(n); return x;
}

function MM_nbGroup(event, grpName) { //v6.0
  var i,img,nbArr,args=MM_nbGroup.arguments;
  if (event == "init" && args.length > 2) {
    if ((img = MM_findObj(args[2])) != null && !img.MM_init) {
      img.MM_init = true; img.MM_up = args[3]; img.MM_dn = img.src;
      if ((nbArr = document[grpName]) == null) nbArr = document[grpName] = new Array();
      nbArr[nbArr.length] = img;
      for (i=4; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
        if (!img.MM_up) img.MM_up = img.src;
        img.src = img.MM_dn = args[i+1];
        nbArr[nbArr.length] = img;
    } }
  } else if (event == "over") {
    document.MM_nbOver = nbArr = new Array();
    for (i=1; i < args.length-1; i+=3) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = (img.MM_dn && args[i+2]) ? args[i+2] : ((args[i+1])? args[i+1] : img.MM_up);
      nbArr[nbArr.length] = img;
    }
  } else if (event == "out" ) {
    for (i=0; i < document.MM_nbOver.length; i++) {
      img = document.MM_nbOver[i]; img.src = (img.MM_dn) ? img.MM_dn : img.MM_up; }
  } else if (event == "down") {
    nbArr = document[grpName];
    if (nbArr)
      for (i=0; i < nbArr.length; i++) { img=nbArr[i]; img.src = img.MM_up; img.MM_dn = 0; }
    document[grpName] = nbArr = new Array();
    for (i=2; i < args.length-1; i+=2) if ((img = MM_findObj(args[i])) != null) {
      if (!img.MM_up) img.MM_up = img.src;
      img.src = img.MM_dn = (args[i+1])? args[i+1] : img.MM_up;
      nbArr[nbArr.length] = img;
  } }
}

function MM_swapImgRestore() { //v3.0
  var i,x,a=document.MM_sr; for(i=0;a&&i<a.length&&(x=a[i])&&x.oSrc;i++) x.src=x.oSrc;
}

function MM_swapImage() { //v3.0
  var i,j=0,x,a=MM_swapImage.arguments; document.MM_sr=new Array; for(i=0;i<(a.length-2);i+=3)
   if ((x=MM_findObj(a[i]))!=null){document.MM_sr[j++]=x; if(!x.oSrc) x.oSrc=x.src; x.src=a[i+2];}
}
//-->
</script>
<body background="Imagenes/fondo.png" onLoad="Datos(this.window);MM_preloadImages('Imagenes/cc_03.png','Imagenes/cp_03.png','Imagenes/cl_03.png','Imagenes/jco_03.png','Imagenes/simple_03.png','Imagenes/home_00.png','Imagenes/ayuda_00.png','Imagenes/mail_00.png')">
<!-- bgcolor="#F0F1EB" -->
<form name="form" method="get" action="sc_mostrar.php">


  <table width="100%"  border="0">
  <tr>
    <td colspan="2" align="left" valign="top">
      <img src="Imagenes/sc_02.png" alt="Página Actual" name="sc" width="126" height="24" border="0" onload=""></a><a href="cc_datos.php" target="_top" onClick="MM_nbGroup('down','group1','cc','',1)" onMouseOver="MM_nbGroup('over','cc','Imagenes/cc_03.png','',1)" onMouseOut="MM_nbGroup('out')"><img src="Imagenes/cc_01.png" alt="Cámaras Civiles" name="cc" width="126" height="24" border="0" onload=""></a><a href="cp_datos.php" target="_top" onClick="MM_nbGroup('down','group1','cp','',1)" onMouseOver="MM_nbGroup('over','cp','Imagenes/cp_03.png','',1)" onMouseOut="MM_nbGroup('out')"><img src="Imagenes/cp_01.png" alt="Cámaras Penales" name="cp" width="126" height="24" border="0" onload=""></a><a href="cl_datos.php" target="_top" onClick="MM_nbGroup('down','group1','cl','',1)" onMouseOver="MM_nbGroup('over','cl','Imagenes/cl_03.png','',1)" onMouseOut="MM_nbGroup('out')"><img src="Imagenes/cl_01.png" alt="Cámaras Laborales" name="cl" width="126" height="24" border="0" onload=""></a><a href="jco_datos.php" target="_top" onClick="MM_nbGroup('down','group1','jco','',1)" onMouseOver="MM_nbGroup('over','jco','Imagenes/jco_03.png','',1)" onMouseOut="MM_nbGroup('out')"><img src="Imagenes/jco_01.png" alt="Juzgados Correccionales" name="jco" width="126" height="24" border="0" onload=""></a><a href="simple_datos.php" target="_top" onClick="MM_nbGroup('down','group1','simple','',1)" onMouseOver="MM_nbGroup('over','simple','Imagenes/simple_03.png','',1)" onMouseOut="MM_nbGroup('out')"><img src="Imagenes/simple_01.png" alt="Búsqueda Simple" name="simple" width="126" height="24" border="0" onload=""><hr color="#637B8C"></a>	
	</td>
  </tr>
  <tr>
    <td width="70%" align="left" valign="top"><span class="Estilo5">&nbsp;SUPREMA CORTE DE JUSTICIA</span>
      <input name="h_materia" type="hidden" id="h_materia" value="sc" size="4" maxlength="2">
      <input type="hidden" name="pagina" value="sc_datos.php"></td>
    <td width="30%" align="left" valign="top"><div align="right"><a href="../../../../" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image8','','Imagenes/home_00.png',1)"><img src="Imagenes/home_01.png" alt="Inicio" name="Image8" width="26" height="26" border="0"></a><a href="javascript:ventanaSecundaria('enconstruccion.php')" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image9','','Imagenes/ayuda_00.png',1)"><img src="Imagenes/ayuda_01.png" alt="Ayuda" name="Image9" width="26" height="26" border="0"></a><a href="mailto:aeluani@jus.mendoza.gov.ar" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image10','','Imagenes/mail_00.png',1)"><img src="Imagenes/mail_01.png" alt="Correo Electrónico" name="Image10" width="26" height="26" border="0"></a>&nbsp;</div></td>
  </tr>
</table>
<hr color="#637B8C">



  
  <DIV align="center"><table width="100%"  border="0">
    <tr align="left" valign="top">
      <td width="22%" rowspan="10" align="center" valign="middle"><div align="center"><img src="Imagenes/estatua1.gif" width="122" height="297"></div></td>
      <td align="right"><span class="Estilo2">&nbsp;Libre:</span></td>
      <td width="67%">
	      <input name="libre" type="text" id="libre" value="<?php echo $libre; ?>" size="76"  onBlur="ReemplazarEspacios_libre(this.form)">
		  <!--<input name="libre" type="text" id="libre" value="<?php echo $libre; ?>" size="76" onFocus="CargarDatos(this.form)" onBlur="ReemplazarEspacios_libre(this.form)"> -->
      </td>
      <td width="1%"><input name="borrar_libre" type="button" value="X" size="1" onClick="form.libre.value = '', form.libre.focus()"></td>
    </tr>
    <tr align="left" valign="top">
      <td width="10%" align="right"><span class="Estilo2">&nbsp;Thesauro:</span></td>
      <td>
	    <textarea name="tesauro" cols="46" rows="2" readonly><?php echo $tesauro ?></textarea> 
		<input name="thesauro" type="button" value="Thesauro" size="18" onClick="VerTesauro(this.form)"> 
		<input name="h_elegido" type="hidden" value="<?php echo $h_elegido; ?>">
      </td>
      <td><input name="borrar_tesauro" type="button" value="X" alt="12" onClick="BorrarTesauro(this.form)"></td>
    </tr>
    <tr align="left" valign="top">
      <td align="right"><span class="Estilo2">&nbsp;Materia:</span></td>
      <td>
        <select name="materia" style="width:482px" onChange="h_mat_elegida.value = materia.options[form.materia.selectedIndex].text;">
          <option value="0" <?php if (!(strcmp(0, strtoupper($row_consulta_materia['materia'])))) {echo "SELECTED";} ?>>Seleccionar</option>
          <?php
do {  
?>
          <option value="<?php echo $row_consulta_materia['id_materia']?>"<?php if (!(strcmp($row_consulta_materia['id_materia'], strtoupper($row_consulta_materia['materia'])))) {echo "SELECTED";} ?>><?php echo $row_consulta_materia['materia']?></option>
          <?php
} while ($row_consulta_materia = mysql_fetch_assoc($consulta_materia));
  $rows = mysql_num_rows($consulta_materia);
  if($rows > 0) {
      mysql_data_seek($consulta_materia, 0);
	  $row_consulta_materia = mysql_fetch_assoc($consulta_materia);
  }
?>
        </select>        
        <input name="h_mat_elegida" type="hidden" value="<?php echo $h_mat_elegida; ?>"></td>
      <td><input name="borrar_materia" type="button" value="X" onClick="form.materia.options[0].selected =true, form.h_mat_elegida.value = ''"></td>
    </tr>
    <tr align="left" valign="top">
      <td align="right"><span class="Estilo2">&nbsp;N&ordm; de Expte.:</span></td>
      <td><input name="numero" type="text" id="numero" value="<?php echo $numero; ?>" size="76" onKeyPress="return acceptNum(event)"> 
    </td>
      <td><input name="borrar_numero" value="X" type="button" onClick="form.numero.value = '', form.numero.focus()"></td>
    </tr>
    <tr align="left" valign="top">
      <td align="right"><span class="Estilo2">&nbsp;Car&aacute;tula:</span></td>
      <td>
	      <input name="caratula" type="text" id="caratula" value="<?php echo $caratula; ?>" size="76">
	  </td>
	  <td><input name="borrar_caratula" type="button" onClick="form.caratula.value = '', form.caratula.focus()" value="X"></td>
    </tr>
    <tr align="left" valign="top">
      <td align="right"><span class="Estilo2">&nbsp;Preopinante:</span></td>
      <td>
	      <input name="preopinante" type="text" id="preopinante" value="<?php echo $preopinante; ?>" size="76" onBlur="ReemplazarEspacios_preopinante(this.form)">
	  </td>
	  <td><input name="borrar_preopinante" type="button" onClick="form.preopinante.value = '', form.preopinante.focus()" value="X"></td>
    </tr>
    <tr align="left" valign="top">
      <td align="right"><span class="Estilo2">&nbsp;Acotaci&oacute;n Temporal:</span></td>
      <td><select name="select_fecha" onChange="verfecha(this.form)" style="width:245px">
            <option value="0">Seleccionar</option>
            <option value="1">igual:</option>
            <option value="2">entre:</option>
            <option value="3">anterior a:</option>
            <option value="4">posterior a:</option>
          </select>     
          <input name="fecha01" type="text" size="10" maxlength="10" value="dd/mm/aaaa" id="campo_fecha"disabled onChange="h_fecha01.value = fecha01.value">
		  		  <input type="button" id="lanzador" value="..." disabled>&nbsp;<span class="Estilo3"><strong>y</strong></span>&nbsp;    
          <input name="fecha02" type="text" value="dd/mm/aaaa" size="10" maxlength="10" id="campo_fecha2"disabled onChange="form.h_fecha02.value = form.fecha02.value">
          <input type="button" id="lanzador2" value="..." disabled>
		  <input name="h_CotaTemporal" id="h_CotaTemporal" type="hidden" value="<?php echo $h_CotaTemporal; ?>" size="5">
		  <input name="h_fecha01" type="hidden" value="<?php echo $h_fecha01; ?>" size="5">
		  <input name="h_fecha02" type="hidden" value="<?php echo $h_fecha02; ?>" size="5">		  
		  
      </td>
	  <td><input name="borrar_select_fecha" type="button" onClick="BorrarAcotacionTemporal(this.form)" value="X"></td>
    </tr>
    <tr align="left" valign="top">
      <td align="right"><span class="Estilo2">&nbsp;Ubicaci&oacute;n:</span></td>
      <td><select name="libro" id="libro"  onChange="HabiDeshabi(this.form)" style="width:245px">
              <option value="00" selected>Seleccionar</option>
              <option value="LA">Libro de Autos - L.A.</option>
              <option value="LS">Libro de Sentencias - L.S.</option>
            </select>
      &nbsp;<span class="Estilo3"><strong>Libro:</strong></span>&nbsp;
          <input name="libronumero" type="text" id="libronumero" size="8" maxlength="3" onKeyPress="return acceptNum(event)" disabled value="<?php echo $h_libronumero; ?>" onBlur="h_libronumero.value = libronumero.value;">&nbsp; 
          <span class="Estilo3"><strong>Fojas:</strong></span>          <input name="fojas" type="text" id="fojas" size="7" maxlength="3" onKeyPress="return acceptNum(event)" disabled value="<?php echo $h_fojas; ?>">
		  <input name="h_libro" type="hidden" value="<?php echo $h_libro;?>">
		  <input name="h_libronumero" type="hidden" value="<?php echo $h_libronumero;?>">
		  <input name="h_fojas" type="hidden" value="<?php echo $h_fojas;?>">
		  
		  
      </td>
	  <td><input name="borrar_ubicacion" type="button" value="X" onClick="BorrarUbicacion(this.form)"></td>
    </tr>
    <tr align="left" valign="top">
      <td align="right"><span class="Estilo2">&nbsp;Normativa:</span></td>
      <td><select name="normas" onChange="Normas_HabiDeshabi(this.form)" style="width:245px">
        <option value="0" <?php if (!(strcmp(0, $row_sql_normas['descripcion']))) {echo "SELECTED";} ?>>Seleccionar</option>
        <?php
do {  
?>
        <option value="<?php echo $row_sql_normas['id_norma']?>"<?php if (!(strcmp($row_sql_normas['id_norma'], $row_sql_normas['descripcion']))) {echo "SELECTED";}?>><?php echo $row_sql_normas['descripcion']?></option>
        <?php
} while ($row_sql_normas = mysql_fetch_assoc($sql_normas));
  $rows = mysql_num_rows($sql_normas);
  if($rows > 0) {
      mysql_data_seek($sql_normas, 0);
	  $row_sql_normas = mysql_fetch_assoc($sql_normas);
  }
?>
      </select>
      &nbsp;<span class="Estilo3"><strong>N&uacute;m.:</strong></span>&nbsp;
     
		<input name="ley_numero" type="text" disabled="true" size="8" maxlength="6" value="<?php echo $row_sql_normas['numero'];?>">
		&nbsp;<span class="Estilo2">Art.:&nbsp;</span>&nbsp;
		<input name="articulo" type="text" size="7" maxlength="5">
		<input name="h_normas" type="hidden" value="<?php echo $h_normas;?>">
		<input name="h_nombrenorma"type="hidden" value="<?php echo $h_nombrenorma;?>" >
		<input name="h_ley_numero" type="hidden" value="<?php echo $h_ley_numero;?>">
		<input name="h_articulo" type="hidden" value="<?php echo $h_articulo;?>">

		

</td>
      <td><input name="Borrar_Normativa" type="button" onClick="BorrarNormativa(this.form)" value="X"></td>
    </tr>
    <tr align="left" valign="top">
      <td><span class="Estilo3"></span></td>
      <td colspan="2">
        <input type="button" value="Buscar" onClick="validar_enviar_sc() "> 
		<input name="bot_Borrar" type="button" value="Borrar" onClick="BorrarFormulario(this.form)">
      </td>
    </tr>
  </table>
  </DIV>
</form>
<!-- script que define y configura el calendario-->

</body>
</html>
<?php
mysql_free_result($sql_normas);

mysql_free_result($consulta_materia);

session_unset();


?>
<!-- script que define y configura el calendario-->
<script type="text/javascript">
    Calendar.setup({
        inputField     :    "campo_fecha",      // id del campo de texto
        ifFormat       :    "%d/%m/%Y",       // formato de la fecha, cuando se escriba en el campo de texto
        button         :    "lanzador"   // el id del botón que lanzará el calendario
    });
</script>
