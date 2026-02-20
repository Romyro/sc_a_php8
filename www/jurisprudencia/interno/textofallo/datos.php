<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>CARGA: Texto del Fallo</title>
<script language="javascript" type="text/javascript" src="funciones/js_funciones.js"></script>
<link rel="stylesheet" type="text/css" href="css/estilo.css" >
<script language="javascript" type="text/javascript" src="richtext.js"></script>
<link rel="stylesheet" type="text/css" media="all" href="css/rte.css" >
<!----CALENDARIO---->
<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue2.css" title="win2k-cold-1" />
<script type="text/javascript" src="../calendario/calendar.js"></script>
<script type="text/javascript" src="../calendario/calendar-es.js"></script>
<script type="text/javascript" src="../calendario/calendar-setup.js"></script>
<!--FIN CALENDARIO-->
<script language="JavaScript" type="text/JavaScript">
<!--
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
//-->
</script>
<body id="cuerpo">
<div id="contenedor">

	<div id="datos" style="z-index:1; "> 
		<div id="tipoTrib">Tipo de Tribunal</div>
		  <table width="100%"  border="0" cellspacing="2" cellpadding="0">
            <tr>
              <td width="10%" class="derecha"><label>FECHA:</label>&nbsp;</td>
              <td width="90%"><input name="txtFecha" type="text" class="texto" id="txtFecha" readonly=""><input type="button" id="botLanzador" value="..." class="lanzador"/></td>
            </tr>
            <tr>
              <td class="derecha"><label>N&ordm; EXPTE.:</label>&nbsp;</td>
              <td><input name="txtNumero" type="text" class="texto" id="txtNumero"></td>
            </tr>
            <tr>
              <td id="etiquetaTrib" class="derecha"><label>TRIBUNAL:</label>&nbsp;</td>
              <td id="selecTrib">&nbsp;</td>
            </tr>
            <tr>
              <td colspan="2"><hr style="margin:6px 0 6px 0; "></td>
            </tr>
            <tr>
              <td colspan="2" align="center">
			  <input name="buscarIframes" type="button" style="boton" onClick="prueba()" value="busdcar Iframes">
                <input name="botBusca" type="button" class="boton" id="botBusca" value="Buscar" onClick="validar()">
                <input name="hidInstancia" type="hidden" id="hidInstancia">
                <input name="hidSala" type="hidden" id="hidSala">
              	<input name="hidCircunscripcion" type="hidden" id="hidCircunscripcion">
	            <input name="hidTabla" type="hidden" id="hidTabla">
	            <input name="hidIdFallo" type="hidden" id="hidIdFallo"></td>
            </tr>            
          </table>				
  	</div>
  
  
    <div id="esFallo" style="z-index:1; visibility:hidden;"></div>
	<div id="esElimina" align="center" style="z-index:2; visibility:hidden;">
		<input name="botBorra" type="button" class="boton" id="botBorra" value="Eliminar Fallo" onClick="elimina(0)">
		<input name="botOcultar" type="button" class="boton" id="botOcultar" value="Ocultar Fallo" onClick="verMotivos()">
		<select name="cboMotivos" id="cboMotivos" onChange="elimina(1)" style="visibility:hidden; ">
		  <option value="0" selected>Seleccionar Motivo...</option>
		  <option value="v">Causa Penal</option>
		  <option value="m">Causa con Menores</option>				
		</select>
	</div>
	
   	
    <div id="esTexto" style="z-index:2; visibility:hidden;"></div>
	<!--<input name="botBorra" type="button" class="boton" id="botBorra" value="Eliminar Fallo">-->
	<div id="esNuevo" style="z-index:2;">
		<script language="javascript" type="text/javascript">	
			initRTE('images/', '', '');			
			writeRichText('rte1', '', 700, 200, true, false);	
		</script>
	</div>
	
</div>
</body>

</html>
<script language="javascript" type="text/javascript">

//document.getElementById('rte1').style.display="none"

bd = '<? echo $_GET[bd]; ?>';		
//alert(bd);
//buscaTribunal(bd);

Calendar.setup({
	inputField     :    "txtFecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "botLanzador"   // el id del botón que lanzará el calendario
});

buscaTribunal(bd);

function prueba(){
var lasIframes = document.getElementsByTagName("iframe");
var longitud = lasIframes.length;
var primera = lasIframes[0];
var segunda = lasIframes[2];
var hijo = lasIframes.childNodes[1];

//var bbody = lasIframes[2].document.getElementsByTagName("body")
alert(hijo);
}

</script>