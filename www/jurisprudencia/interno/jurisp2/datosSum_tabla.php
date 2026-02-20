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
		
<!--	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>-->
	
	<link href="css/tabla.css" rel="stylesheet" type="text/css" media="all">
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/normativa.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tesauro.js"></script>


<style>

*{font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; box-sizing:border-box; }

body{width:100%; background-color:#8F8F8F; }
#cuerpo{background-color:#FFFFFF; width:99%; margin:10px auto; }
#titulo{padding:5px 5px 5px 15px; color:#FFFFFF; background-color:#081847; text-align:left; font-weight:bold; font-size:100%; }
#contenedor{margin:15px; padding:15px; }

label{color:#333333; font-size:75%; font-weight:bold; }
input[type="button"]{font-size:93.8%; }
.rojo{color:#FF0000; }
#materia, #tes, #texto, #sumarioM, #sMetodo{width:90%; font-size:87.5%; padding-left:2px; 
border:1px solid #7F9DB9; box-shadow:0 0 4px #eeeeee inset; height:22px; }
#tes{width:70%; }
#sMetodo{width:19.9%; }
#texto{height:10em; }
#sumarioM{width:80%; }
#bBuscarSM{width:10%; }
.boton{width:20%; }

#mantieneS .fondo{width:90%; background-color:#E0E0E0; padding:5px 10px; }
#mantieneS .fondo #mansum{font-weight:bold; }

#esM .mantiene{border:1px solid #7F9DB9; padding:20px; width:90%; text-align:justify; font-size:14px; margin-bottom:50px;  }
#esM .mantiene p{font-size:inherit; }
#esM .mantiene span a, #mantieneS .fondo a{margin-left:10px; color:#0000FF; font-size:inherit; font-weight:bold; }
#esM .mantiene span a:hover, #mantieneS .fondo a:hover{color:#0066FF; }

#bRef{display:none; }


/* TESAURO */
#sTe{position:absolute; padding:0; top:0; width:60%; background-color:#E5E6E8; background-color:#fff; height:400px; right:2%; visibility:visible; border:2px solid #E0E0E0; }
#sTe .arribaT{padding:10px 16px; text-align:right; color:#1540B9; height:10%;  border-bottom:2px solid #E0E0E0; }
#sTe .arribaT .rojo a{color:#CC88A8; font-weight:bold; text-decoration:none; }
#sTe .cuadroT{height:89%; overflow:auto; padding:5px; }
#sTe .cuadroT {padding:5px 0; }
#sTe .cuadroT  a{font-size:13px; text-decoration:none; font-weight:normal; padding:4px 5px 1px 5px; color:#0000FF; display:block;border-left:2px solid #FFFFFF; }
#sTe .cuadroT  a:hover{color:#1540B9; border-left:2px solid #58BE32;  }

#elTe .col1{font-size:13px; padding:3px 0 ; font-weight:bold;}
#elTe .col1 .rojo a{color:#FF0000; font-size:14px; text-decoration:none; }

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
			
			<!--<div id="sTe" style="z-index:3; position:absolute; padding:5px 5px;  top:0px;  width:40%; background-color:#D3DDFA; height:350px; right:2%; visibility:hidden; visibility:visible;">&nbsp;</div>-->
			
			<div id="sTe">&nbsp;</div>					
									
			<div class="subcolumns">
				<div class="c10l"><div class="subcr"><label>Materia: </label></div></div>
				<div class="c90r"><div class="subcl">
					<select id="materia" onchange="cbiaMat()">
						<option value="0">Seleccionar...</option>
						<option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option>
						<option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>
						<option value="DERECHO CIVIL">DERECHO CIVIL</option>
						<option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option>
						<option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option>
						<option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option>
						<option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option>
						<option value="DERECHO MINERO">DERECHO MINERO</option>
						<option value="DERECHO PENAL">DERECHO PENAL</option>
						<option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option>
						<option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option>
						<option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>
						<option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option
						><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option>
						<option value="DERECHO PROCESAL DEL TRABAJO">DERECHO PROCESAL DEL TRABAJO</option>
						<option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option>
						<option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option>
						<option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option>
						<option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option>
						<option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option>
					</select>				
				</div></div>			
			</div>					
			
			<div class="subcolumns">
				<div class="c10l"><div class="subcr"><label>Tesauro: </label></div></div>
				<div class="c90r"><div class="subcl"><!--<input type="text" id="tes" onKeyUp="busT()">--><input type="text" id="tes"><select name="sMetodo" id="sMetodo"><option value="1">Que Comience con...</option><option value="3">Que Contenga...</option><option value="2">Que Sea Igual a...</option></select><input onclick="buscaVoz()" value="Buscar" type="button"></div></div>			
			</div>				
			
			<div class="subcolumns">
				<div class="c10l"><div class="subcr">&nbsp;</div></div>
				<div class="c90r"><div class="subcl" id="elTe"></div></div>			
			</div>			
			
			<div class="subcolumns">
				<div class="c10l" id="celT" ><div class="subcr"><label>Texto: </label></div></div>
				<div class="c90r"><div class="subcl"><textarea cols="" rows="" id="texto" ></textarea></div></div>			
			</div>					
			
			<div class="subcolumns" id="filMan">
				<div class="c10l"><div class="subcr" id="idemS"></div></div>
				<div class="c90r"><div class="subcl" id="mantieneS"></div></div>			
			</div>					
			
			<div class="subcolumns" id="filBusS">
				<div class="c10l"><div class="subcr"><label>Mantiene: </label></div></div>
				<div class="c90r"><div class="subcl">
					<input type="text" id="sumarioM"/><!--sumario que mantiene-->
					<input type="button" id="bBuscarSM" value="Buscar" onclick="valeSM()" />	
				</div></div>			
			</div>				
			
			<div class="subcolumns">
				<div class="c10l"><div class="subcr">&nbsp;</div></div>
				<div class="c90r"><div class="subcl" id="esM"></div></div><!--texto y datos del sumario que mantiene-->
			</div>								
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
estado = true;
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
	//buscaMat();	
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
	$('mantieneS').innerHTML = '<div class="fondo"><span id="mansum">' + s + '</span> - <a href="#" onclick="NoEligeSum()">Elimina</a></div>';
	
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
	$('filBusS').style.display = "block";
	
}

function cbiaMat(){document.getElementById('tes').focus(); }


</script>

</body>
</html>
