<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>SUMARIOS:  CARGA - MODIFICACI&Oacute;N</title>
		
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tesauro.js"></script>

</head>
<body style="z-index:1 ">
<div id="cuerpo">
	<div id="titulo">SUMARIOS: CARGA - MODIFICACI&Oacute;N </div>
	<div id="contenedor">				
		<form action="falloCarga.php" method="get" name="f1" id="f1">
          <input name="accionS" type="hidden" id="accionS" />			
          <input name="accionF" type="hidden" id="accionF" value="buscarF" />
			<input name="fallo" type="hidden" id="fallo" />		
			<input name="sTribunal" type="hidden" id="sTribunal" readonly="" />
			<input name="sumario" type="hidden" id="sumario" readonly="" />		
		</form>
        
        <div id="esSumario"></div>
        
        <div id="elSumario">
			<div id="mensaje"></div>
			
			
			<div id="sTe" style="z-index:3; position:absolute; padding:5px 5px; right:0px; top:0px; visibility:hidden; width:40%; background-color:#6699CC; height:300px; max-height:299px; ">&nbsp;</div>
			
			<div id="tabla" style="z-index:1; ">							
			<table width="99%"  border="0" cellspacing="0" cellpadding="0">
				<tr>
					<td width="10%" class="celTit">Materia:</td>
					<td width="90%" id="sonMaterias">&nbsp;</td>
				</tr>
				
				<tr>
					<td class="celTit" width="10%" >Tesauro:</td>
					<td width="90%" ><input name="tes" type="text" id="tes" onKeyUp="busT()"></td>
				</tr>
				<tr>
					<td class="celTit">&nbsp;</td>
					<td id="elTe">&nbsp;</td>
				</tr>						
				<tr>
					<td class="celTit">Voces:</td>
					<td><input name="voces" type="text" id="voces" /></td>
				</tr>
				<tr>
					<td id="celT" class="celTit">Texto:</td>
					<td>
						<textarea name="texto" cols="" rows="" id="texto" ></textarea>
					</td>
				</tr>				
			</table>
			
			</div><!--tabla-->			
			
			
			<div id="capaFondo" style=" visibility:hidden; position:absolute; padding:0px; left:0px; top:0px; bottom:0px; background-image:url(images/trans02.gif); background-repeat:repeat; width:100%; height:300px; z-index:2; "></div>
          </div><!--elSumario-->
          
		  <div id="sonNormativas" ></div>
          
          
          <div align="center">
            <input name="bGrabar" type="button" class="boton" id="bGrabar" value="Grabar" onclick="valeS()" />
            <input name="bRef" type="button" class="boton" id="bRef" value="Agregar Normas" onclick="irSum()" />	 
            <input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onclick="cancela()" />
		  </div>
		
		 
		
	</div><!--contenedor-->

	<!--<div id="footer">- Inform&aacute;tica Documental -</div>-->

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">

var estado = leerCookie();
//alert(estado);

if(estado==false){
//	document.f1.action="../index.php";
//	document.f1.submit();
}else{
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	document.getElementById('fallo').value = fallo;
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	document.getElementById('sTribunal').value = sTribunal;
	var accionS = '<?php echo $_GET["accionS"]; ?>'; //alert(accionS);
	document.getElementById('accionS').value = accionS;
	var accionF = '<?php echo $_GET["accionF"]; ?>'; //alert(accionS);
	document.getElementById('accionF').value = accionF;
	buscaMat();	
	var ac = accionS.split('=');
	var aS = ac[0];
	if(aS=="modificarS"){
		document.getElementById('accionS').value = aS;
		document.getElementById('sumario').value = ac[1];
		setTimeout("buscaS('n')",1000);
	}

}

function cancela(){
	document.f1.action = "estaFal.php";
	document.f1.submit();
}

function irSum(){
	document.getElementById('accionS').value = "buscarS";
	document.f1.action = "estaSum.php";
	document.f1.submit();
}

</script>
