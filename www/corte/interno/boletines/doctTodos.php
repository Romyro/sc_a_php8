<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="css/main.css" media="all" />-->
	<link href="css/sortableTable.css" rel="stylesheet" type="text/css" />

	

	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/doctrina.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	
	
	<title>GESTI&Oacute;N DE BOLETINES</title>
</head>

<body>
	<div id="toptabs">
	</div>

	<div id="container">
		
		<div id="navitabs">&nbsp;</div>
		<div id="desc">&nbsp;</div>
		
		<div id="main">		
			<div id="example">
				<div class="tablaOrden">
					<form id="tablaOrden" >
						<br />
						Filtrar Por: 
						<select id="sFiltro">
							<option value="doc_fecha">Fecha</option>		
							<option value="doc_titulo">Tema</option>			
							<option value="doc_autor">Autor</option>			
						</select>
						<input type="text" name="txtFiltro" id="txtFiltro"  />
						<input type="button" name="bFiltrar" id="bFiltrar" value="Filtrar" onclick="filtraDoct()" />
						<input type="button" name="bLimpiar" id="bLimpiar" value="Limpiar" onclick="limpiarDoct()" />
					</form>
					
					<!--<form id="tableFilter" onsubmit="myTable.filter(this.id); return false;">Filter: 
						<select id="column">
							<option value="1"></option>
							<option value="2">Fecha</option>		
							<option value="3">Tema</option>			
							<option value="4">Autor</option>			
						</select>
						<input type="text" id="keyword" />
						<input type="submit" value="Submit" />
						<input type="reset" value="Clear" />
					</form>-->
			  	</div>
				<div id="miTabla">table</div>
			  	
				
			</div>

		</div><!--main-->
	
		<div id="sidebar">&nbsp;</div>
		
		
		<div id="footer">Biblioteca Martín Zapata</div>
		<br />
		
	
	
	
	
	</div>
</body>
</html>

<script language="javascript" type="text/javascript">

estado = leerCookie();
//alert(estado);
if(estado==true){
	armaTopTabs();
	setTimeout('armaNavitabs(\"doctrina\")', 200);	
	setTimeout('menuDoctrina()', 500);
	setTimeout('doctTodos("id_doctrina","ASC")', 700);
}else{}
</script>


	