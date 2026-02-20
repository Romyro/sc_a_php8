<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	
	<title>JURISPRUDENCIA: DATOS FALLO</title>	
    <script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cache.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>    
    <script language="javascript" type="text/javascript" src="funciones/validaciones.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cache.js"></script>
    <link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
   
</head>
<body>
<div id="cuerpo">
	<div id="header">HEADER</div>
	<div id="contenedor">
		<div id="izquierda">
			IZQUIERDA
		</div>
		
		<div id="derecha">
		  <h1 id="tribunal"></h1>
            <br />
            
           <div id="elFallo"></div>
            
            <form action="" method="get" name="form">
              <input name="hId" type="text" id="hId" /> 
              <input name="query" type="text" id="query" /> 
			  <input name="hFallo" type="text" id="hFallo" />
			  <input name="hTabla" type="text" id="hTabla">                
            </form>
			
			<div id="sonBotones">
					<input name="botNeoSum" type="button" onClick="nuevoSumario()" value="Nuevo Sumario">
					<input name="botIdeSum" type="button" onClick="idemSumario()" value="Sumario Idem">
			</div>
			
            <div id="esSumario"></div><!--esSumario-->
            
            
            
            
	  </div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">
		FOOTER
	</div>

</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">
estado = leerCookie();
//alert(estado);
if(estado==true){
	//existefallo.php?
	//query=SELECT+*+FROM+jc_fallos+WHERE+fecha+%3D+%2220081002%22+AND+expediente+LIKE+%22999%22+AND+instancia+LIKE+%22JC1%22+AND+circunscripcion+LIKE+%221%22&
	//hTabla=jc
	var query = '<? echo $_GET[query]; ?>';
	document.getElementById('query').value = query;
	var tabla = '<? echo $_GET[hTabla]; ?>';
	document.getElementById('hTabla').value = tabla;
	
	var fallo = '<? echo $_GET[fallo]; ?>';
	//alert(fallo);
	document.getElementById('hFallo').value = fallo;
	
	borraCache();
	//buscarFallo(query);
	//buscaSumario();
	
	setTimeout('buscarFallo(query)', 250);	
	setTimeout('buscarSumario()', 500);
	
}else{}
/*
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador"   // el id del botón que lanzará el calendario
});
*/
</script>

