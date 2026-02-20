<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd"> 
<html>
<head>
<meta http-equiv="Content-Type" content="text/html;  charset=utf-8">
<title>B&uacute;squeda Por Rangos</title>

<link href="css/informes.css" rel="stylesheet" type="text/css" >
<script language="javascript" type="text/javascript" src="funciones/encabezado.js"></script>
<script language="javascript" type="text/javascript" src="funciones/tabla.js"></script>
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/informes.js"></script>



</head>

<body>
<div class="pagina">
    <div class="header">
        <div id="bloque">
            <div class="fechaTop">
              <div class="dia" id="dia">4</div>
              <div class="mes" id="mes">Mar/09</div>
            </div><!--fechaTop-->
            <h2>Biblioteca Mart&iacute;n Zapata | Doctrina</h2>
            <p class="details">Poder Judicial de la Provincia de Mendoza</p>
        </div><!--bloque-->
    </div><!--header-->
    
    <div class="content">
		<div id="sonDatos">
			<label>Acotar por: </label>
			<select name="sCampo" onChange="cbiaCampo()" id="sCampo">
			  <option value="inventario">Inventario</option>
			  <option value="ubicacion">Ubicaci&oacute;n</option>	
			  <option value="faltan">Faltantes</option>	
			</select>
			<label>Desde: </label>
			<input name="desde" type="text" id="desde">
			<label>Hasta: </label>
			<input name="hasta" type="text" id="hasta">
			<br><br>
			<input name="bBuscar" type="button" value="Buscar" onClick="validar()" id="bBuscar">
		</div>
	
		<div id="listado">
		</div>
		
		<div id="esBusqueda">
			<div class="arriba">class=arriba</div>
			<div class="abajo" id="contenido">class=abajo; id=contenido</div>
		</div>
			
	</div><!--content-->
	
	<div class="footer">
		   Dise&ntilde;o y Programaci&oacute;n: Ing. Amira Eluani&nbsp;
	</div>          	
    
</div><!--pagina-->
	
<script type="text/javascript">
fecha();
//initTableWidget('myTable',670,100,Array('N','S','S','S','S','N'));
</script>
</body>
</html>
