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
          
          <div id="sonDatos">
          
          	<table width="98%" border="1" cellspacing="0" cellpadding="0">
              <tr>
                <td width="16%" class="izq">Fecha: </td>
                <td width="84%" class="der">
                	<input name="txtFecha" type="text" class="texto" id="txtFecha" disabled="disabled" />                </td>
              </tr>
              <tr>
                <td class="izq" id="tdTribunal">Tribunal: </td>
                <td class="der">
                	<input name="txtTribunal" type="text" class="texto" id="txtTribunal" disabled="disabled" />                </td>
              </tr>
              <tr>
                <td class="izq">Expediente: </td>
                <td class="der">
                	<input name="txtExpediente" type="text" class="texto" id="txtExpediente" disabled="disabled"/>                </td>
              </tr>
              <tr>
                <td class="izq">Actor: </td>
                <td class="der"><input name="txtActor" type="text" class="texto" id="txtActor" /></td>
              </tr>
              <tr>
                <td class="izq">Demandado: </td>
                <td class="der"><input name="txtDemandado" type="text" class="texto" id="txtDemandado" /></td>
              </tr>
              <tr>
                <td class="izq">Objeto: </td>
                <td class="der"><input name="txtObjeto" type="text" class="texto" id="txtObjeto" /></td>
              </tr>
              <tr>
                <td class="izq">Magistrados: </td>
                <td class="der"><input name="txtMagistrados" type="text" class="texto" id="txtMagistrados" /></td>
              </tr>              
              <tr>
                <td class="izq">Tipo: </td>
                <td class="der" id="tdSTipo">
                	<select name="sTipo" class="texto" id="sTipo">
                	  <option value="0" selected="selected">Seleccionar</option>
                	  <option value="A">Auto</option>
                	  <option value="S">Sentencia</option>
                	  <option value="P">Plenario</option>
                	  <option value="CP">Corte en Pleno</option>
                    </select>                </td>
              </tr>
              <tr>
                <td class="izq">Libro: </td>
                <td class="der"><input name="txtLibro" type="text" class="texto" id="txtLibro" /></td>
              </tr>
              <tr>
                <td class="izq">Fojas: </td>
                <td class="der"><input name="txtFojas" type="text" class="texto" id="txtFojas" /></td>
              </tr>
              <tr>
                <td colspan="2" class="alto"><hr /></td>
              </tr>
              <tr>
                <td colspan="2" align="center">
                	<input name="botGrabaFallo" type="button" class="boton" id="botGrabaFallo" value="Grabar Fallo" onclick="validaFallo()" />
                    <input name="botBorraFallo" type="button" class="boton" id="botBorraFallo" value="Borrar" />
                    <input name="botCancelaFallo" type="button" class="boton" id="botCancelaFallo" value="Cancelar" />
                </td>
              </tr>
              <tr>
                <td class="izq">&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td class="izq">&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td class="izq">&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td class="izq">&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td class="izq">&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
              <tr>
                <td class="izq">&nbsp;</td>
                <td>&nbsp;</td>
              </tr>
            </table>

          	
          
          
          </div>  
            
                       
          <div id="elFallo"></div>
            
            <form action="" method="get" name="f1">
              <input name="tabla" type="text" id="tabla" />
              <input name="hId" type="text" id="hId" />
              <input name="hJuzgado" type="text" id="hJuzgado" />
              <input name="hSala" type="text" id="hSala" />
              <input name="hCircunscripcion" type="text" id="hCircunscripcion" />
              <input name="hBreve" type="text" id="hBreve" />
              <input name="hTipTrib" type="text" id="hTipTrib" />
              <input name="query" type="text" id="query" />  
            </form>            
           
	  </div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">FOOTER</div>

</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">
//nuevofallo.php?fecha=30%2F09%2F2008&sTribunal=3&txtExpediente=1001&tabla=jc&hId=3&hJuzgado=+Primer+Juzgado+Civil&hSala=0&hCircunscripcion=1&hBreve=JC1&hTipTrib=
estado = leerCookie();
//alert(estado);
if(estado==true){
	var fecha = '<? echo $_GET[fecha]; ?>';
	fecha = decodeURIComponent(fecha);
	document.getElementById('txtFecha').value = fecha;
	//alert(fecha);
	var expediente = '<? echo $_GET[txtExpediente]; ?>';
	document.getElementById('txtExpediente').value = expediente;
	//alert(expediente);
	var tabla = '<? echo $_GET[tabla]; ?>';
	//alert(tabla);
	document.getElementById('tabla').value = tabla;
	var id = '<? echo $_GET[hId]; ?>';
	document.getElementById('hId').value = id;
	var juzgado = '<? echo $_GET[hJuzgado]; ?>';
	document.getElementById('hJuzgado').value = juzgado;
	document.getElementById('txtTribunal').value = juzgado;
	var sala = '<? echo $_GET[hSala]; ?>';
	document.getElementById('hSala').value = sala;
	var circunscripcion = '<? echo $_GET[hCircunscripcion]; ?>';
	document.getElementById('hCircunscripcion').value = circunscripcion;
	var breve = '<? echo $_GET[hBreve]; ?>';
	document.getElementById('hBreve').value = breve;
	armaTipo(tabla);
	//document.getElementById('query').value = query;
	//buscarFallo(query);	
}else{}



/*
Calendar.setup({
	inputField     :    "fecha",      // id del campo de texto
    ifFormat       :    "%d/%m/%Y",  // formato de la fecha, cuando se escriba en el campo de texto
    button         :    "lanzador"   // el id del botón que lanzará el calendario
});
*/
</script>

