<?php session_start(); ?>
<?php //if(!$usuario){header("Location: indice.php");} ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>CARGAR JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="css/cargar.css" media="screen" />
	<script type="text/javascript" src="funciones/js_tesauro.js"></script>
	<style type="text/css">
	
	ul{margin-left:30px;}
	ol{margin-left:30px;}
	li{margin-left:30px; type:'none';}
	.ampliar{text-decoration:none; background-color:#CCCCCC; font-size:14px; font-weight:bold; margin:0 8px 0 5px; color:#006666;}
	a.ampliar{color:#006666;}
	a.ampliar:visited{color:#006666;}
	
#tesauro{
font-size:10px;
width:98%;
height:200px;
overflow-x:scroll;
overflow-y:scroll;
border: 1px solid #CCC;
/*background-color:#FAF9F5;*/
padding-left:10px;
padding-top:10px;
padding-bottom:10px;
padding-right:10px;
text-align:justify;
}

#elegido{
width:98%;
height:50px;
overflow-y:scroll;
overflow-x:scroll;
border: 1px solid #CCC;
background-color:#CCFFFF;
padding-left:10px;
padding-top:10px;
padding-bottom:10px;
padding-right:10px;
text-align:left;
/*float:right;*/
}

#botonera{
/*clear:right;*/
width:98%;
/*overflow-y:auto;*/
border: 1px solid #CCC;
/*background-color:#CCFFFF;*/
padding-left:10px;
padding-top:10px;
padding-bottom:10px;
padding-right:10px;
text-align:center;
height:auto;
}



	</style>
	<script language="javascript" type="text/javascript">
		/*
		var id = '<? echo $_GET[hId]; ?>';		
		//id= id.replace(/\n/g, "");
		//alert("id: " + id);
		var bd = '<? echo $_GET[hBd]; ?>';		
		bd=bd.replace(/\n/g, "");
		bd = bd.toUpperCase()
		//alert("bd: "+bd)
		buscarEsFallo(id,bd);
		*/
	</script>
</head>
<body>

<div id="maincontainer">	
	<div id="contentwrapper">
		<div id="contentcolumn">
			<div class="innertube">
				<div id="tribunal"><h1>THESAURO</h1></div>
				<br />
				<div id="datos">
					<table width="100%"  border="0" cellspacing="0" cellpadding="0">
					  <tr>
						<td width="40%"><select name="sBusqueda" id="sBusqueda" onchange="document.getElementById('tVoz').focus();" style="width:180px; ">
							  <option value="0">Seleccionar</option>
							  <option value="1" selected="selected">Que comience con...</option>
							  <option value="2">Que contenga...</option>
                          </select>
						</td>
						<td width="60%"><input name="tVoz" type="text" class="texto" id="tVoz" /></td>
					  </tr>
					  <tr>
					    <td colspan="2" style="height:25px; "><hr /></td>
				      </tr>
					  <tr>
						<td colspan="2" align="center">
							<input name="bBuscar" type="button" class="boton" id="bBuscar" value="Buscar" onclick="validaVoz()" />
							<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" />
							<input name="bCancelar"	type="button" class="boton" id="bCancelar" value="Cancelar" />
						</td>
					  </tr>
					</table>
				</div>
				<br />
				<div id="tesauro"></div>
				<div id="elegido"></div>
				<div id="botonera">
					<input name="bAceptar" type="button" class="boton" id="bAceptar" value="Aceptar" />
					
					<input name="bBorrar" type="button" class="boton" id="bBorrar" value="Borrar" />
				</div>
			</div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
</div><!--maincontainer-->


</body>
</html>

<script language="javascript" type="text/javascript">
	document.getElementById('tVoz').focus();
</script>
