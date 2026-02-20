<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	
	<!----CALENDARIO---->
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-green.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<!--FIN CALENDARIO-->
	<title>FALLOS - CONSULTAR</title>

</head>

<body>
	<div id="toptabs">&nbsp;</div>

	<div id="container">
		
		<div id="navitabs">&nbsp;</div>
	
		<div id="desc">&nbsp;</div>
	
		<div id="main">
        	<br />
            <h3>CONSULTAR - FALLOS</h3>
			<hr />
            <!--CONSULTAR-->
			<div id="tabla">            
            	<table width="100%"  border="0" cellspacing="0" cellpadding="0">
                  <tr>
                    <td width="23%" valign="top" class="celTit">Fecha:</td>
                    <td width="77%" valign="top"><input name="fecha" type="text" id="fecha" readonly="readonly" />
                    <input type="button" id="lanzador" value="..." style="height:auto; width:auto" />
                    <input type="hidden" name="id" id="id"  />
                    <input type="hidden" name="hEstaDia" id="hEstaDia" />
                    <input type="hidden" name="tabla" id="tabla" value="fallos"/>
                    <input type="hidden" name="accion" id="accion" value="graba"/>
                    </td>
                  </tr>
                  <tr>
                    <td valign="top" class="celTit">N&uacute;mero:</td>
                    <td valign="top"><input name="txtNumero" id="txtNumero" type="text" class="texto" /></td>
                  </tr>
                  <tr>
                    <td valign="top" class="celTit">Car&aacute;tula:</td>
                    <td valign="top"><input name="txtCaratula" id="txtCaratula" type="text" class="texto" /></td>
                  </tr>
                  <tr>
                    <td class="celTit">Voces:</td>
                    <td><input name="txtVoces" id="txtVoces" type="text" class="texto" /></td>
                  </tr>
                  <tr>
                    <td class="celTit">Origen:</td>
                    <td><input name="txtOrigen" id="txtOrigen" type="text" class="texto" /></td>
                  </tr>
                  <tr>
                    <td class="celTit">Fuente:</td>
                    <td><input name="txtFuente" id="txtFuente" type="text" class="texto" /></td>
                  </tr>
                  <tr>
                    <td class="celTit">Texto:</td>
                    <td><input name="txtTexto" id="txtTexto" type="text" class="texto" /></td>
                  </tr>
                </table>
                <div align="center">
                    <input name="consultar" type="button" class="boton" id="consultar" onclick="consultar()" value="Buscar"   />
                    <input type="button" class="boton" name="borrar" value="Borrar" onclick="borraConsulta()" />				
			  	</div>
			  	<hr />           
            </div><!--tabla-->
            
            <div id="sonFallos" class="sonFallos" ></div>  
		 	<div align="center" id="botones"></div>      
		  	<div id="textoCompleto"></div>            
            
         </div><!--main-->
         
         <div id="sidebar"></div>    
		 <div id="footer"></div>
		 <div align="center" id="botones"></div>

	</div><!--container-->
	
</body>
</html>

<script language="javascript" type="text/javascript">

estado = leerCookie();
//alert(estado);
if(estado==true){
	armaTopTabs();
	setTimeout('armaNavitabs(\"fallo\")', 200);	
	setTimeout('menuFallos()', 500);
}
	Calendar.setup({
    inputField     :    "fecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador"   // el id del botón que lanzará el calendario
  	});
	
	
</script>

