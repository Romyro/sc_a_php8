<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="css/main.css" media="all" />-->
	<link href="css/sortableTable.css" rel="stylesheet" type="text/css" />

	

	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>	
	
	<title>FALLOS - MOSTRAR TODOS</title>
</head>

<body>
	<div id="toptabs"></div>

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
                          <option value="fecha">Fecha</option>
                          <option value="voces">Voz</option>
                          <option value="caratula" selected="selected">Carátula</option>
                                                                                                </select>
					  <input type="text" name="txtFiltro" id="txtFiltro"  />
                        <input type="button" name="bFiltrar" id="bFiltrar" value="Filtrar" onclick="filtraFallo()" />						
                      <input type="button" name="bLimpiar" id="bLimpiar" value="Limpiar" onclick="limpiarFallo()" />
					</form>					
			  	</div><!--tablaOrden-->
				<div id="miTabla">table</div>				
			</div><!--example-->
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
	setTimeout('armaNavitabs(\"fallo\")', 200);	
	setTimeout('menuFallos()', 500);
	setTimeout('fallosTodos("id_fallo","ASC")', 700);
}else{}
</script>


