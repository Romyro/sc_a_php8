<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>JURISPRUDENCIA: DATOS FALLO</title>
    <script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>    
    <script language="javascript" type="text/javascript" src="funciones/validaciones.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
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
            </form>
            
            
            
            
            
            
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
alert(estado);
if(estado==true){
	var query = '<? echo $_GET[query]; ?>';
	document.getElementById('query').value = query;
	buscarFallo(query);	
}else{}
/*
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador"   // el id del botón que lanzará el calendario
});
*/
</script>

