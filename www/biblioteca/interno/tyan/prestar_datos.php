<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
$inventario = $_POST[inventario];
if($inventario==""){$inventario=$_GET[inventario];}

mysql_select_db($database_juris_carga, $juris_carga);
$query_bInventario = "SELECT * FROM tyan_unidades WHERE tyan_unidades.inventario = $inventario";
$bInventario = mysql_query($query_bInventario, $juris_carga) or die(mysql_error());
$row_bInventario = mysql_fetch_assoc($bInventario);
$totalRows_bInventario = mysql_num_rows($bInventario);
$estado = $row_bInventario['estado'];

$id_ejemplar = $row_bInventario['id_ejemplar'];

mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjemplares = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
$bEjemplares = mysql_query($query_bEjemplares, $juris_carga) or die(mysql_error());
$row_bEjemplares = mysql_fetch_assoc($bEjemplares);
$totalRows_bEjemplares = mysql_num_rows($bEjemplares);

/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bUnidades = "SELECT * FROM tyan_unidades WHERE tyan_unidades.id_ejemplar = $id_ejemplar";
$bUnidades = mysql_query($query_bUnidades, $juris_carga) or die(mysql_error());
$row_bUnidades = mysql_fetch_assoc($bUnidades);
$totalRows_bUnidades = mysql_num_rows($bUnidades);
*/
?>


<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>PRESTAMOS</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_validar.js"></script>
	<!--Hoja de estilos del calendario -->
  	<link rel="stylesheet" type="text/css" media="all" href="calendario/calendar-blue.css"/>
	<!-- librería principal del calendario -->
	<script type="text/javascript" src="calendario/calendar.js"></script>
	<!-- librería para cargar el lenguaje deseado -->
	<script type="text/javascript" src="calendario/calendar-es.js"></script>
	<!-- librería que declara la función Calendar.setup, que ayuda a generar un calendario en unas pocas líneas de código -->
	<script type="text/javascript" src="calendario/calendar-setup.js"></script>
  	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
	
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
	<br>
	<input name="inventario" type="hidden" class="texto" value="<?php echo $inventario; ?>"><br>
	<input name="id_ejemplar" type="hidden" class="texto" value="<?php echo $row_bInventario['id_ejemplar']; ?>">
    <table width="100%" style="border:4px solid #EFECE0" cellpadding="0" cellspacing="0" bgcolor="#FFFCF0">
      <tr>
        <td width="18%">&nbsp;</td>
        <td width="82%">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="2"><strong class="azul">&nbsp;&nbsp;&nbsp;&nbsp;<?php echo ucwords($row_bEjemplares['tipo']); ?>:&nbsp;&nbsp;<?php echo $row_bEjemplares['titulo']; ?></strong></td>
      </tr>
      <tr>
        <td class="gris">&nbsp;</td>
        <td class="gris">&nbsp;</td>
      </tr>
      <?php if($row_bEjemplares['tomo']>0){ ?>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Tomo:</td>
        <td><?php echo $row_bEjemplares['tomo']; ?></td>
      </tr>
      <?php } ?>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Autor/es:</td>
        <td><?php echo $row_bEjemplares['autor']; ?></td>
      </tr>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Editorial:</td>
        <td><?php echo $row_bEjemplares['editorial']; ?></td>
      </tr>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Año:</td>
        <td><?php echo $row_bEjemplares['ano']; ?></td>
      </tr>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Páginas:</td>
        <td><?php echo $row_bEjemplares['paginas']; ?></td>
      </tr>
      <?php if($row_bEjemplares['isbn']!=""){ ?>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Isbn:</td>
        <td><?php echo $row_bEjemplares['isbn']; ?></td>
      </tr>
      <?php } ?>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Ubicación:</td>		
        <td><?php echo $row_bInventario['ubicacion']; ?></td>
      </tr>
      <?php if($row_bEjemplares['direccion']!=""){ ?>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Dirección:</td>
        <td><?php echo $row_bEjemplares['direccion']; ?></td>
      </tr>
      <?php } ?>
      <?php if($row_bEjemplares['coordinacion']!=""){ ?>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Coordinación:</td>
        <td><?php echo $row_bEjemplares['coordinacion']; ?></td>
      </tr>
      <?php } ?>
      <?php if($row_bEjemplares['ej_observaciones']){ ?>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Observaciones:</td>
        <td><?php echo $row_bEjemplares['ej_observaciones']; ?></td>
      </tr>
	  <?php } ?>
      <tr>
        <td class="gris">&nbsp;&nbsp;&nbsp;&nbsp;Inventario:</td>
        <td><?php echo $inventario; ?></td>
      </tr>
      
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
    </table>
    <br>
<table width="80%"  border="0" align="center" cellpadding="0" cellspacing="0">
  <tr>
    <td class="negrita">Fecha:</td>
    <td><input name="fecha" type="text" class="textito" id="fecha" readonly=""><input name="bfecha" type="button" class="botoncito" value=".." id="lanzador"></td>
  </tr>
  <tr>
    <td width="20%" class="negrita">Apellido:</td>
    <td width="80%"><input name="apellido" type="text" class="texto" id="apellido" onKeyPress="return submitenter(this,event)"></td>
  </tr>
  <tr>
    <td class="negrita">Nombre:</td>
    <td><input name="nombre" type="text" class="texto" id="nombre" onKeyPress="return submitenter(this,event)"></td>
  </tr>
  <tr> 
    <td class="negrita">Cargo:</td>
    <td><input name="cargo" type="text" class="texto" id="cargo" onKeyPress="return submitenter(this,event)" ></td>
  </tr>
  <tr>
    <td class="negrita">Tel&eacute;fono:</td>
    <td><input name="telefono" type="text" class="texto" id="telefono" onKeyPress="return submitenter(this,event)"></td>
  </tr>
  <tr>
    <td class="negrita">Domicilio:</td>
    <td><input name="domicilio" type="text" class="texto" id="domicilio" onKeyPress="return submitenter(this,event)"></td>
  </tr>
  <tr>
  	<td colspan="2">
		<div align="center">
		  <input name="aceptar" type="button" class="boton" value="Aceptar" onClick="valAceptar();" id="aceptar">
		  <input name="cancelar" type="button" class="boton" value="Cancelar" id="cancelar" onClick="form.action='prestar.php'; form.submit();">
		  <!--<input type="button" name="menu" value="Atrás" onClick="form.action='javascript:history.back(1)';form.submit();" class="boton">-->
	      </div></td>
  </tr>
</table>
		<br>
		<div id="respuesta" class="mensaje" align="center">
		
		</div>


	
	</form>
</div>


</body>
</html>
<?php
mysql_free_result($bInventario);
mysql_free_result($bEjemplares);

?>

<script type="text/javascript" language="javascript">
form.apellido.focus();

ff = new Date();
//alert(ff);
dd = ff.getDate();
if(dd<10){dd="0"+dd}
mm = ff.getMonth()+1;
//alert(mm);
if(mm<10){mm="0"+mm}
aa = ff.getFullYear();
fff=dd+"/"+mm+"/"+aa;
form.fecha.value=fff;

<!-- script que define y configura el calendario-->
    Calendar.setup({
        inputField     :    "fecha",      // id del campo de texto
        ifFormat       :    "%d/%m/%Y",       // formato de la fecha, cuando se escriba en el campo de texto
        button         :    "lanzador"   // el id del botón que lanzará el calendario
    });
	
function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){
		valAceptar();
		//myfield.form.submit();
		return false;
   }else{return true;}
}
</script>

<?php
if($estado=="prestado"){
?>

<script language="javascript" type="text/javascript">
alert("ERROR....");
form.action="prestar.php";
form.submit();




</script>
<?php } ?>