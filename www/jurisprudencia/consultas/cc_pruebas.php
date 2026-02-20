<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?>
<?php include('novisible.php'); ?>
<?php require_once('../Connections/juris_carga.php'); ?>
<?php
$h_elegido = $HTTP_POST_VARS['elegido'];
//echo "<br>h_elegido: ".$h_elegido."<br>"; 
$h_CotaTemporal= $HTTP_POST_VARS['h_CotaTemporal'];
//echo "<br>CotaTemporal: ".$h_CotaTemporal."<br>";
$h_fecha01 = $HTTP_POST_VARS['fecha01'];
//echo "<br>fecha01: ".$h_fecha01."<br>";
$h_fecha02 = $HTTP_POST_VARS['fecha02'];
//echo "<br>fecha02: ".$h_fecha02."<br>";
$h_libro = 	$HTTP_POST_VARS['libro'];
//echo "<br>h_libro: ".$h_libro."<br>";
$h_libronumero = $HTTP_POST_VARS['libronumero'];
//echo "<br>h_libronumero: ".$h_libronumero."<br>";
$h_fojas = $HTTP_POST_VARS['fojas'];
//echo "<br>h_fojas: ".$h_fojas."<br>";
$h_normas = $HTTP_POST_VARS['normas'];
if($h_normas==""){$h_normas = 0;}
echo "<br>h_normas: ".$h_normas."<br>";
$h_nombrenorma = $HTTP_POST_VARS['h_nombrenorma'];
echo "<br>h_nombrenorma: ".$h_nombrenorma."<br>";
$h_ley_numero = $HTTP_POST_VARS['ley_numero'];
echo "<br>h_ley_numero: ".$h_ley_numero."<br>";
$h_articulo = $HTTP_POST_VARS['articulo'];
echo "<br>h_articulo: ".$h_articulo."<br>";

?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_sql_normas = "SELECT * FROM Normas ORDER BY Normas.descripcion";
$sql_normas = mysql_query($query_sql_normas, $juris_carga) or die(mysql_error());
$row_sql_normas = mysql_fetch_assoc($sql_normas);
$totalRows_sql_normas = mysql_num_rows($sql_normas);

mysql_select_db($database_juris_carga, $juris_carga);
$query_consulta_materia = "SELECT DISTINCT * FROM materias ORDER BY materias.materia";
$consulta_materia = mysql_query($query_consulta_materia, $juris_carga) or die(mysql_error());
$row_consulta_materia = mysql_fetch_assoc($consulta_materia);
$totalRows_consulta_materia = mysql_num_rows($consulta_materia);


//exit;
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>

<!-Hoja de estilos del calendario -->
  <link rel="stylesheet" type="text/css" media="all" href="Calendario/calendar-blue.css"/>

  <!-- librería principal del calendario -->
  <script type="text/javascript" src="Calendario/calendar.js"></script>

  <!-- librería para cargar el lenguaje deseado -->
  <script type="text/javascript" src="Calendario/calendar-es.js"></script>

  <!-- librería que declara la función Calendar.setup, que ayuda a generar un calendario en unas pocas líneas de código -->
  <script type="text/javascript" src="Calendario/calendar-setup.js"></script>






<!--    
<style type="text/css">

body,td,th {
	font-weight: bold;
	color: #EFC167;
}

</style></head>
-->

<SCRIPT language=javascript src="fun_js.js">
//estoy incluyendo el fichero "fun_js.js" 
</SCRIPT>

<body bgcolor="" onLoad="Datos(this.window)">
<form name="form" method="post" action="sc_mostrar.php">
<table width="94%"  border="1">
  <tr>
    <td><strong>&nbsp;C&Aacute;MARAS CIVILES</strong>
        <input name="h_materia" type="hidden" id="h_materia" value="sc" size="4" maxlength="2">
      <input type="hidden" name="pagina" value="cc_datos.php">
</td>
  </tr>
</table>



  
  <table width="94%"  border="1">
    <tr>
      <td>&nbsp;Sumario:</td>
      <td>
	      <input name="libre" type="text" id="libre" value="<?php echo $libre; ?>" size="76" onFocus="CargarDatos(this.form)" onBlur="ReemplazarEspacios_libre(this.form)">
		  <input name="borrar_libre" type="button" value="X" size="1" onClick="form.libre.value = '', form.libre.focus()">
      </td>
    </tr>
    <tr>
      <td width="23%">&nbsp;Thesauro:</td>
      <td width="77%">
	    <textarea name="tesauro" cols="46" rows="2" readonly><?php echo $tesauro ?></textarea> 
		<input name="thesauro" type="button" value="Thesauro" size="18" onClick="VerTesauro(this.form)"> 
	    <input name="borrar_tesauro" type="button" value="X" alt="12" onClick="BorrarTesauro(this.form)">
		<input name="h_elegido" type="text" value="<?php echo $h_elegido; ?>">
      </td>
    </tr>
    <tr>
      <td>Tribunal:</td>
      <td>&nbsp;Circunscripci&oacute;n:
        <select name="circ" id="circ" onChange="cbia_circ(this.form)" style="width:185px" >
          <option value="0">Seleccionar</option>
          <option value="1">Primera</option>
          <option value="2">Segunda</option>
        </select>
        &nbsp;
        <select name="tribunal" id="tribunal" style="width:185px">
          <option value="00">Seleccionar</option>
        </select>
        <input name="borrar_tribunal" value="X" type="button" onClick="BorrarTribunal(this.form)">	
	  </td>
    </tr>
    <tr>
      <td>&nbsp;N&ordm; de Expte.:</td>
      <td><input name="numero" type="text" id="numero" value="<?php echo $numero; ?>" size="76" onKeyPress="return acceptNum(event)"> <input name="borrar_numero" value="X" type="button" onClick="form.numero.value = '', form.numero.focus()">
      </td></tr>
    <tr>
      <td>&nbsp;Car&aacute;tula:</td>
      <td>
	      <input name="caratula" type="text" id="caratula" value="<?php echo $caratula; ?>" size="76">
		  <input name="borrar_caratula" type="button" onClick="form.caratula.value = '', form.caratula.focus()" value="X">
	  </td>
	</tr>
    <tr>
      <td>&nbsp;Preopinante:</td>
      <td>
	      <input name="preopinante" type="text" id="preopinante" value="<?php echo $preopinante; ?>" size="76" onBlur="ReemplazarEspacios_preopinante(this.form)">
		  <input name="borrar_preopinante" type="button" onClick="form.preopinante.value = '', form.preopinante.focus()" value="X">
	  </td>
	</tr>
    <tr>
      <td>&nbsp;Acotaci&oacute;n Temporal:</td>
      <td><select name="select_fecha" onChange="verfecha(this.form)" style="width:245px">
            <option value="0">Seleccionar</option>
            <option value="1">igual:</option>
            <option value="2">entre:</option>
            <option value="3">anterior a:</option>
            <option value="4">posterior a:</option>
          </select>     
          <input name="fecha01" type="text" size="10" maxlength="10" value="dd/mm/aaaa" id="campo_fecha"disabled onChange="h_fecha01.value = fecha01.value">
		  		  <input type="button" id="lanzador" value="..." disabled>&nbsp;y&nbsp;    
          <input name="fecha02" type="text" value="dd/mm/aaaa" size="10" maxlength="10" id="campo_fecha2"disabled onChange="form.h_fecha02.value = form.fecha02.value">
          <input type="button" id="lanzador2" value="..." disabled>
		  <input name="borrar_select_fecha" type="button" onClick="BorrarAcotacionTemporal(this.form)" value="X">
		  <input name="h_CotaTemporal" type="text" value="<?php echo $h_CotaTemporal; ?>" size="5">
		  <input name="h_fecha01" type="text" value="<?php echo $h_fecha01; ?>" size="5">
		  <input name="h_fecha02" type="text" value="<?php echo $h_fecha02; ?>" size="5">		  
		  
      </td>
	</tr>
    <tr>
      <td>&nbsp;Normativa:</td>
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
      &nbsp;N&uacute;m.:&nbsp;
     
		<input name="ley_numero" type="text" disabled="true" size="7" maxlength="6" value="<?php echo $row_sql_normas['numero'];?>">
		&nbsp;Art.:&nbsp;&nbsp;
		<input name="articulo" type="text" size="7" maxlength="5">
		<input name="Borrar_Normativa" type="button" onClick="BorrarNormativa(this.form)" value="X">

		<input name="h_normas" type="text" value="<?php echo $h_normas;?>">
		<input name="h_nombrenorma"type="text" value="<?php echo $h_nombrenorma;?>" >
		<input name="h_ley_numero" type="text" value="<?php echo $h_ley_numero;?>">
		<input name="h_articulo" type="text" value="<?php echo $h_articulo;?>">

		

</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>
        <input type="button" value="Buscar" onClick="validar_enviar_sc() "> 
		<input name="bot_Borrar" type="button" value="Borrar" onClick="BorrarFormulario(this.form)">
      </td>
    </tr>
  </table>
</form>
<!-- script que define y configura el calendario-->

</body>
</html>
<?php
mysql_free_result($sql_normas);

mysql_free_result($consulta_materia);




?>
<!-- script que define y configura el calendario-->
<script type="text/javascript">
    Calendar.setup({
        inputField     :    "campo_fecha",      // id del campo de texto
        ifFormat       :    "%d/%m/%Y",       // formato de la fecha, cuando se escriba en el campo de texto
        button         :    "lanzador"   // el id del botón que lanzará el calendario
    });
</script>

<script type="text/javascript">
    Calendar.setup({
        inputField     :    "campo_fecha2",      // id del campo de texto
        ifFormat       :    "%d/%m/%Y",       // formato de la fecha, cuando se escriba en el campo de texto
        button         :    "lanzador2"   // el id del botón que lanzará el calendario
    });
</script>
