<?php session_start(); ?>
<?php if(!$username){header("Location: indice.php");} ?>
<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_bTribunal = "SELECT * FROM tribunales WHERE tribunales.tipo_trib LIKE 'TPM' ORDER BY tribunales.orden";
$bTribunal = mysql_query($query_bTribunal, $juris_carga) or die(mysql_error());
$row_bTribunal = mysql_fetch_assoc($bTribunal);
$totalRows_bTribunal = mysql_num_rows($bTribunal);
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>TRIBUNALES PENALES DE MENORES - CARGAR JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="../css/estilo.css" media="screen" />	
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<script type="text/javascript" src="../funciones/texto_cargar.js"></script>
	<script language="JavaScript" type="text/javascript" src="richtext.js"></script>

</head>
<body>
<div id="maincontainer">

	<div id="topsection">
	</div><!--topsection-->
	
	
	<div id="contentwrapper">
		<div id="contentcolumn">
		  <div class="innertube">
		  		<form name="f1" id="f1" method="post">
				<div id="datos">
					<table width="100%"  border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td width="33%">
						 <select name="sTribunal" id="sTribunal">
						 <option value="0">Seleccionar Tribunal</option>
						  <?php do {  ?>
							    <option value="<?php echo $row_bTribunal['id_tribunal']?>"><?php echo $row_bTribunal['juzgado']." - ".$row_bTribunal['circ']?></option>
						  <?php } while ($row_bTribunal = mysql_fetch_assoc($bTribunal));
						  		$rows = mysql_num_rows($bTribunal);
								if($rows > 0) {      
									mysql_data_seek($bTribunal, 0);
									$row_bTribunal = mysql_fetch_assoc($bTribunal);
								}
						  ?>
						 </select>
						 <input name="hBd" type="hidden" id="hBd" value="cc" />
						</td>
						<td width="33%"><label>Expediente: </label>
						  <input name="tExpediente" type="text" class="fec" id="tExpediente" /></td>
						<td width="33%"><label>Fecha: </label> 
						  <input name="tFecha" type="text" class="fec" id="tFecha" /><input type="button" id="bLanzador" value="..." class="lanzador"/></td>
					  </tr>
					  <tr>
						  <td colspan="3"><hr /></td>
					  </tr>
					  <tr align="center">
					    <td colspan="3">&nbsp;</td>
				      </tr>
					  <tr align="center">
					    <td colspan="3">
							<input name="bBusFallo" type="button" class="boton" id="bBusFallo" value="Buscar" onclick="validarFallo('cc');"  />			              
							<input name="bBorFallo" type="button" class="boton" value="Borrar" onclick="borrarFallo('cc');" />
							<input name="bMenu" type="button" class="boton" value="Menú" onclick="document.f1.action='indice.php'; document.f1.submit();"/>
						</td>
					  </tr>					  
					</table>
				</div><!--datos-->
                		
              <div id="esFallo"></div><!--esFallo-->
			  <input name="hId" type="hidden" value="" id="hId"/>
			  
			  <br />			
		  </form>    
		  </div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
</div><!--maincontainer-->
</body>
</html>
<?php
mysql_free_result($bTribunal);
?>

<script language="javascript" type="text/javascript">
Calendar.setup({
	inputField     :    "tFecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "bLanzador"   // el id del botón que lanzará el calendario
});

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){		
		validarFallo('cc');
		//alert("DISCULPE LA MOLESTIA.\nPÁGINA EN CONSTRUCCIÓN.\n");
		return false;
   }else{return true;}
}

document.getElementById('tExpediente').focus();





</script>
