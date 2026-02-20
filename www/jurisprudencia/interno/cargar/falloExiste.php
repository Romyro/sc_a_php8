<?php session_start(); ?>
<?php if(!$usuario){header("Location: indice.php");} ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>CARGAR JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="css/cargar.css" media="screen" />	
	<script type="text/javascript" src="funciones/js_funciones.js"></script>
	<script type="text/javascript" src="funciones/idems.js"></script>
	
	<script language="javascript" type="text/javascript">
		var id = '<? echo $_GET[hId]; ?>';		
		//id= id.replace(/\n/g, "");
		//alert("id: " + id);
		var bd = '<? echo $_GET[hBd]; ?>';		
		bd=bd.replace(/\n/g, "");
		bd = bd.toUpperCase()
		//alert("bd: "+bd)
		buscarEsFallo(id,bd);
	</script>
</head>
<body>
<div id="maincontainer">	
	<div id="contentwrapper">
		<div id="contentcolumn">
			<div class="innertube">
				<div id="tribunal"><h1>DATOS DEL FALLO</h1></div><br />
				<div id="esFallo">
					<table width="100%"  border="0" cellspacing="0" cellpadding="0">			  
					  <tr>
						<td width="11%"><span class="gris">Fecha:&nbsp;</span></td>
						<td width="89%" class="dato" id="dFecha"></td>
					  </tr>
					  <tr>
						<td class="gris">Expediente:&nbsp;</td>
						<td id="dCaratula" class="dato"></td>
					  </tr>
					  <tr>
						<td class="gris">Tibunal:&nbsp;</td>
						<td  id="dTribunal" class="dato"></td>
					  </tr>					  
					  <tr>
					    <td class="gris">Magistrados:&nbsp;</td>
					    <td id="dMagistrados" class="dato"></td>
				      </tr>
					  <tr>
					  	<td class="gris">Resolución:&nbsp;</td>
						<td id="dOtros" class="dato"></td>
					  </tr>
					  <tr>
					    <td>&nbsp;</td>
					    <td id="dLink">link para ver fallo </td>
				      </tr>					  
					  <tr>
						<td colspan="2"><hr /></td>
					  </tr>						  				
					</table>					
				</div><!--esFallo-->
				
				<div id="agregaSumario">
				<form action="falloNuevo.php" method="get" name="fMenu">
					<br />
					<input name="hBd" type="hidden" id="hBd" value="" />
					<input name="hId" type="hidden" id="hId" value="" />
					<input name="hFallo" type="hidden" id="hFallo" value="" />
					<input name="bAgregaSum" type="button" class="boton" id="bAgregaSum" value="Agregar Sumario" onclick="nuevoSum()" />
					<input name="bAgregaIdem" type="button" class="boton" id="bAgregaIdem" value="Agregar Idem" onclick="idemSumario()" />
	                <input name="bMenu" type="submit" class="boton" value="Salir" />                 
				</form>
				</div>
				
				<div id="totalSumario"></div>
				
				<div id="esSumario"></div>
				
			</div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
</div><!--maincontainer-->
</body>
</html>

<script language="javascript" type="text/javascript">

document.getElementById('hBd').value=bd;
document.getElementById('hId').value=id;

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){		
		//validarFallo(tri);
		alert("DISCULPE LA MOLESTIA.\nPÁGINA EN CONSTRUCCIÓN.\n");
		return false;
   }else{return true;}
}

</script>