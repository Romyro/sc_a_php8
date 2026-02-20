<?php
include("funciones/ip.php");
$ip = getRealIpAddr();
if($ip==""){header('Location: usuario.php'); exit; }
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>SUMARIOS:  CARGA - MODIFICACI&Oacute;N</title>
		
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tesauro.js"></script>
<style>
#bRef{display:none; }
.mantiene{text-align:justify; font-size:14px; }
</style>

</head>
<body style="z-index:1 ">
<div id="cuerpo">
	<div id="titulo">SUMARIOS: CARGA - MODIFICACI&Oacute;N </div>
	<div id="contenedor">				
		<form action="falloCarga.php" method="get" name="f1" id="f1">
          <input type="hidden" id="accionS" name="accionS" />			
          <input type="hidden" id="accionF" value="buscarF" name="accionF" />
		  <input type="hidden" id="fallo" name="fallo" />		
		  <input type="hidden" id="sTribunal" readonly="" name="sTribunal" />
		  <input type="hidden" id="sumario" readonly="" name="sumario" />		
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
				<tr style="display:none; ">
					<td class="celTit">Voces:</td>
					<td><input name="voces" type="text" id="voces" /></td>
				</tr>
				<tr>
					<td id="celT" class="celTit">Texto:</td>
					<td>
						<textarea name="texto" cols="" rows="" id="texto" ></textarea>
					</td>
				</tr>		
				<tr id="filMan" >
					<td class="celTit" id="idemS"></td>
					<td id="mantieneS"></td>
				</tr>	
				<tr id="filBusS">
					<td class="celTit">Mantiene:<br>&nbsp;</td>
					<td><input type="text" id="sumarioM"/><!--sumario que mantiene-->
						<input type="button" class="boton" id="bBuscarSM" value="Buscar" onclick="valeSM()" />					
					</td>
				</tr>
				<tr><td>&nbsp;</td>
					<td><div id="esM"></div><!--texto y datos del sumario que mantiene--></td>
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

<script language="javascript" type="text/javascript">
var estado = leerCookie();
//alert(estado);

if(estado==false){
	$('f1').action="index.php";
	$('f1').f1.submit();
}else{
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	$('fallo').value = fallo;
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	$('sTribunal').value = sTribunal;
	var accionS = '<?php echo $_GET["accionS"]; ?>'; //alert(accionS);
	$('accionS').value = accionS;
	var accionF = '<?php echo $_GET["accionF"]; ?>'; //alert(accionS);
	$('accionF').value = accionF;
	buscaMat();	
	var ac = accionS.split('=');
	var aS = ac[0];
	if(aS=="modificarS"){
		$('accionS').value = aS;
		$('sumario').value = ac[1];
		setTimeout("buscaS('n')",1000);
	}
}

function cancela(){
	$('f1').action = "estaFal.php";
	$('f1').submit();
}

function irSum(){
	$('accionS').value = "buscarS";
	$('f1').action = "estaSum.php";
	$('f1').submit();
}

function valeSM(){
	var sumM = $('sumarioM').value.trim();
	if(sumM>0){
		var parametros = "funcion=buscaSM";		
		parametros+= "&sumarioM=" + encodeURIComponent(sumM);							
		
		borraHijos($('esM'));
		ajax = crearInstancia();   
		
  		if(ajax){
			ajax.abort();
			var url = "funciones/sumarios.php";
			ajax.open("POST",url,true); 
	    	ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){
            		var resp = ajax.responseText; //alert(resp);
					if(resp==""){
						alert("Sin Coincidencias"); 
					}
					else{$('esM').innerHTML = resp; }
				}//(ajax.readyState==4 && ajax.status==200)
        	}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
    	}else{alert("No se pudo crear la instancia");}  		
	
	}//if(sumM>0)
	
}

function EligeSum(s){//alert(s); 	
	
	$('idemS').innerHTML = '<label>Idem: </label>';
	$('mantieneS').innerHTML = '<b id="mansum">' + s + '</b> - <a href="#" onclick="NoEligeSum()">Elimina</a>';
	
	if($('p'+s)){$('texto').value = $('p'+s).innerHTML; }
	$('sumarioM').value = "";
	$('filBusS').style.display = "none";
	var n = 'a'+s;
	var nodo = $(n);
	nodo.parentNode.removeChild(nodo);
	
	
}
function NoEligeSum(){
	borraHijos($('idemS'));
	borraHijos($('mantieneS'));
	borraHijos($('esM'));
	$('filBusS').style.display = "table-row";
	
}

/*<tr id="filMan" >
					<td class="celTit"></td>
					<td id="mantieneS"></td>
				</tr>	
				<tr id="filBusS">
					<td class="celTit">Mantiene:</td>
					<td><input type="text" id="sumarioM"/><!--sumario que mantiene-->
						<input type="button" class="boton" id="bBuscarSM" value="Buscar" onclick="valeSM()" />					
					</td>
				</tr>
				*/

</script>

</body>
</html>
