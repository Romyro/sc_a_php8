<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?><?php session_start(); ?>
<?php
$libre = $GLOBALS['libre'];
$h_CotaTemporal= $GLOBALS['h_CotaTemporal'];
if($h_CotaTemporal < 1){
   $h_CotaTemporal=0;
} 

$h_fecha01 = $GLOBALS['fecha01'];
if($h_fecha01 ==""){
   $h_fecha01 = "dd/mm/aaaa";
   $fecha_habilitado = "disabled";
}
else{$fecha_habilitado = "";}

$h_normas = $GLOBALS['normas'];
if($h_normas==""){$h_normas = 0;}

$h_nombrenorma = $GLOBALS['h_nombrenorma'];
$h_ley_numero = $GLOBALS['ley_numero'];
$h_articulo = $GLOBALS['articulo'];
?>
<?php require_once('../Connections/juris_carga.php'); ?>


<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_sql_normas = "SELECT * FROM Normas ORDER BY Normas.descripcion";
$sql_normas = mysql_query($query_sql_normas, $juris_carga) or die(mysql_error());
$row_sql_normas = mysql_fetch_assoc($sql_normas);
$totalRows_sql_normas = mysql_num_rows($sql_normas);



?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<!-Hoja de estilos del calendario -->
<link rel="stylesheet" type="text/css" media="all" href="Calendario/calendar-blue.css"/>
<!-- librería principal del calendario -->
<script type="text/javascript" src="Calendario/calendar.js"></script>
<!-- librería para cargar el lenguaje deseado -->
<script type="text/javascript" src="Calendario/calendar-es.js"></script>
<!-- librería que declara la función Calendar.setup, que ayuda a generar un calendario en unas pocas líneas de código -->
<script type="text/javascript" src="Calendario/calendar-setup.js"></script>
<title>CONSULTA DE JURISPRUDENCIA - BÚSQUEDA SIMPLE</title>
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

<style type="text/css">
<!--
.Estilo4 {color: #1A50B8}
.Estilo6 {color: #000000}
.Estilo7 {font-size: smaller; font-weight: bold; color: #000000; }
.Estilo8 {font-size: smaller}
.Estilo9 {font-size: 24px}
-->
</style>

</head>
<SCRIPT language=javascript src="simple_fun.js"></SCRIPT>

<body background="Imagenes/fondo.png" bgcolor="#ECE8D4" onload="form.select_fecha.options[<?php echo $h_CotaTemporal; ?>].selected = true; form.normas.options[<?php echo $h_normas; ?>].selected = true; form.ley_numero.value = form.h_ley_numero.value; form.articulo.value = form.h_articulo.value; MM_preloadImages('Imagenes/sc_03.png','Imagenes/cc_03.png','Imagenes/cp_03.png','Imagenes/cl_03.png','Imagenes/jco_03.png','Imagenes/home_00.png','Imagenes/ayuda_00.png','Imagenes/mail_00.png'); form.libre.focus()">
<form name="form" id="form" method="get" action="simple_mostrar.php">
  <table width="100%"  border="0" >
    <tr >
      <td colspan="4" ><a href="sc_datos.php" target="_top" onclick="MM_nbGroup('down','group1','sc','',1)" onmouseover="MM_nbGroup('over','sc','Imagenes/sc_03.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/sc_01.png" alt="Suprema Corte" name="sc" width="126" height="24" border="0" id="sc" onload="" /></a><a href="cc_datos.php" target="_top" onclick="MM_nbGroup('down','group1','cc','',1)" onmouseover="MM_nbGroup('over','cc','Imagenes/cc_03.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/cc_01.png" alt="Cámaras Civiles" name="cc" width="126" height="24" border="0" id="cc" onload="" /></a><a href="cp_datos.php" target="_top" onclick="MM_nbGroup('down','group1','cp','',1)" onmouseover="MM_nbGroup('over','cp','Imagenes/cp_03.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/cp_01.png" alt="Cámaras Penales" name="cp" width="126" height="24" border="0" id="cp" onload="" /></a><a href="cl_datos.php" target="_top" onclick="MM_nbGroup('down','group1','cl','',1)" onmouseover="MM_nbGroup('over','cl','Imagenes/cl_03.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/cl_01.png" alt="Cámaras Laborales" name="cl" width="126" height="24" border="0" id="cl" onload="" /></a><a href="jco_datos.php" target="_top" onclick="MM_nbGroup('down','group1','jco','',1)" onmouseover="MM_nbGroup('over','jco','Imagenes/jco_03.png','',1)" onmouseout="MM_nbGroup('out')"><img src="Imagenes/jco_01.png" alt="Juzgados Correccionales" name="jco" width="126" height="24" border="0" id="jco" onload="" /></a><img src="Imagenes/simple_02.png" alt="Selección Actual" name="simple" width="126" height="24" border="0" id="simple" onload="" /></td>
    </tr>
    <tr>
      <td colspan="4"><hr color="#637B8C"/></td>
    </tr>
    <tr>
      <td colspan="2"><span class="Estilo9">&nbsp;<strong>BÚSQUEDA SIMPLE</strong> </span></td>
      <td>
      <div align="right"><a href="../../../../" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image8','','Imagenes/home_00.png',1)"><img src="Imagenes/home_01.png" alt="Inicio" name="Image8" width="26" height="26" border="0"></a><a href="javascript:ventanaSecundaria('enconstruccion.php')"  onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image9','','Imagenes/ayuda_00.png',1)"><img src="Imagenes/ayuda_01.png" alt="Ayuda" name="Image9" width="26" height="26" border="0"></a><a href="mailto:aeluani@jus.mendoza.gov.ar" onMouseOut="MM_swapImgRestore()" onMouseOver="MM_swapImage('Image10','','Imagenes/mail_00.png',1)"><img src="Imagenes/mail_01.png" alt="Correo Electrónico" name="Image10" width="26" height="26" border="0"></a></div></td>
      <td></td>
    </tr>
    <tr>
      <td colspan="4"><hr color="#637B8C"/> </td>
    </tr>
	 
    
    <tr>
      <td width="16%" rowspan="10" align="center" valign="middle" td><img src="Imagenes/estatua1.gif" width="122" height="297" /></td>
      <td width="16%" align="right" valign="bottom"><span class="Estilo7">Libre:</span></td>
      <td width="64%" valign="bottom"><span class="Estilo4">
        </span>
        <span class="Estilo4">
        <input name="libre" type="text"  style="width:482px" value="<?php echo $libre;?>" size="76" onBlur="ReemplazarEspacios_libre(this.form)" />
        </span></td>
      <td width="4%" valign="bottom"><input name="Borrar_libre" type="button" id="Borrar_libre" value="X" onclick="libre.value='';" /></td>
    </tr>
    <tr>
      <td align="right" valign="middle"><span class="Estilo7">Acotaci&oacute;n Temporal:</span></td>
      <td valign="middle"><span class="Estilo4">
        <select name="select_fecha" onChange="verfecha(this.form)" style="width:245px">
            <option value="0">Seleccionar</option>            
            <option value="1">anterior a:</option>
            <option value="2">posterior a:</option>
        </select>     
          <input name="fecha01" id="campo_fecha" type="text" size="10" maxlength="10" value="<?php echo $h_fecha01; ?>" <?php echo $fecha_habilitado; ?> onChange="h_fecha01.value = fecha01.value">
		  		  <input type="button" id="lanzador" value="..." disabled>
&nbsp;
          <input name="h_CotaTemporal" type="hidden" value="<?php echo $h_CotaTemporal; ?>" size="25">
          <input name="h_fecha01" type="hidden" value="<?php echo $h_fecha01; ?>" size="25">
	  </span></td>
      <td valign="middle"><span class="Estilo4">
        <input name="borrar_select_fecha" type="button" onclick="fecha01.value = ''; form.select_fecha.options[0].selected = true; h_fecha01.value = ''; h_CotaTemporal.value = ''" value="X" />
      </span></td>
    </tr>
    <tr>
      <td align="right" valign="top"><span class="Estilo7">Normativa:</span></td>
      <td valign="top"><span class="Estilo4">
        <select name="normas" onchange="Normas_HabiDeshabi(this.form)" style="width:245px">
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
        <span class="Estilo6">&nbsp;<span class="Estilo8"><strong>N&uacute;m.:</strong></span></span><span class="Estilo8"><strong>&nbsp;</strong></span>
        <input name="ley_numero" type="text" disabled="true" size="7" maxlength="6" value="<?php echo $row_sql_normas['numero'];?>" />        
        <span class="Estilo6">&nbsp;<span class="Estilo8"><strong>Art.:</strong></span>&nbsp;</span>&nbsp;
        <input name="articulo" type="text" size="7" maxlength="5">		
        <input name="h_normas" type="hidden" value="<?php echo $h_normas;?>">
		<input name="h_nombrenorma"type="hidden" value="<?php echo $h_nombrenorma;?>" >
		<input name="h_ley_numero" type="hidden" value="<?php echo $h_ley_numero;?>">
		<input name="h_articulo" type="hidden" value="<?php echo $h_articulo;?>">
      </span></td>
      <td valign="top"><span class="Estilo4">
        <input name="Borrar_Normativa" type="button" onclick="form.normas.options[0].selected = true; ley_numero.value =''; articulo.value =''; h_normas.value=''; h_nombrenorma.value=''; h_ley_numero.value =''; h_articulo.value=''" value="X" />
      </span></td>
    </tr>
    <tr>
      <td align="right" valign="middle"><span class="Estilo6"></span></td>
      <td colspan="2" valign="middle"><span class="Estilo4">&nbsp;
        <input type="button" value="Buscar" onClick="validar_enviar() ">
&nbsp;<input name="reset" type="button" value="Borrar" onclick="libre.value=''; fecha01.value = ''; form.select_fecha.options[0].selected = true; h_fecha01.value = ''; h_CotaTemporal.value = ''; form.normas.options[0].selected = true; ley_numero.value =''; articulo.value =''; h_normas.value=''; h_nombrenorma.value=''; h_ley_numero.value =''; h_articulo.value=''" onblur="<?php session_unset(); ?>" />
</span></td>
    </tr>
  </table>
</form>
</body>
</html>

<?php mysql_free_result($sql_normas); ?>
<?php session_unset(); ?>



<!-- script que define y configura el calendario-->
<script type="text/javascript">
    Calendar.setup({
        inputField     :    "campo_fecha",      // id del campo de texto
        ifFormat       :    "%d/%m/%Y",       // formato de la fecha, cuando se escriba en el campo de texto
        button         :    "lanzador"   // el id del botón que lanzará el calendario
    });
</script>
