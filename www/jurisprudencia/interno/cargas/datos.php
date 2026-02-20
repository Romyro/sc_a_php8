<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>JURISPRUDENCIA: DATOS FALLO</title>
    <script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/tribunales.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/validaciones.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
    <link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
    <!----CALENDARIO---->
    <link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue2.css" title="win2k-cold-1" />		
    <script type="text/javascript" src="../calendario/calendar.js"></script>		
    <script type="text/javascript" src="../calendario/calendar-es.js"></script>		
    <script type="text/javascript" src="../calendario/calendar-setup.js"></script>
</head>
<body>
<div id="cuerpo">
	<div id="header">HEADER</div>
	<div id="contenedor">
		<div id="izquierda">IZQUIERDA</div>
		
		<div id="derecha">
		  <h1 id="tribunal"></h1>
          <br />
		  <form action="" method="get" name="form">
                      
            <table width="96%" border="1" cellspacing="0" cellpadding="0">
              <tr>
                <td width="20%" class="izq">&nbsp;</td>
                <td width="80%" class="der">                </td>
              </tr>
              <tr>
                <td class="izq">Fecha:</td>
                <td class="der"><input name="fecha" type="text" id="fecha"  class="fec" />
                <input type="button" id="lanzador" value="..."/></td>
              </tr>
              <tr>
                <td class="izq">Tribunal:</td>
                <td class="der" id="celSTrib">&nbsp;</td>
              </tr>
              <tr>
                <td class="izq">Nº Expte.:</td>
                <td class="der"><input name="txtExpediente" type="text" class="texto" id="txtExpediente" /></td>
              </tr>
              
              <tr>
                <td colspan="2" class="alto"><hr /></td>
              </tr>
              <tr>
                <td colspan="2" align="center">
                	<input name="botBusFal" type="button" class="boton" id="botBusFal" value="Buscar" onclick="valeInicio()" />                </td>
              </tr>
              <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
            </table>
            <br />
            
            
              <input name="tabla" type="text" id="tabla" />
              <input name="hId" type="text" id="hId" />
              <input name="hJuzgado" type="text" id="hJuzgado" />
              <input name="hSala" type="text" id="hSala" />
              <input name="hCircunscripcion" type="text" id="hCircunscripcion" />
              <input name="hBreve" type="text" id="hBreve" />
              <input name="hTipTrib" type="text" id="hTipTrib" />
            
            </form>
            
            <form action="" method="get" name="f2">            	
             <input name="query" type="text" id="query" />
			 <input name="hTabla" type="text" id="hTabla" />
             <!-- <div id="query"></div>-->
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
//alert(estado);
if(estado==true){
	var bd = '<? echo $_GET[bd]; ?>';
	var tab = esTribunal(bd);
	if(tab!=""){
		document.getElementById('tabla').value = tab;
		document.getElementById('hTabla').value = tab;
		cargaTribunal(bd);
	}
	else{
		document.getElementById('tabla').value = "";
		document.getElementById('hTabla').value = "";
		alert("ERROR: No se pudo determinar la tabla de Consulta.\n");		
	}
	
}else{}

Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador"   // el id del botón que lanzará el calendario
});
</script>

