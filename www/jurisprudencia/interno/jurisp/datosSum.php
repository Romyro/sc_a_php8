<?php
header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/carga_sc.php"); exit; 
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
#contenedor{}

label{color:#333333; font-size:11px; font-weight:bold; }

#Principal{background-color:#FFFFFF; }
.cont{width:99%; margin:5px auto; border:1px solid #EEEEEE; padding:0 10px; }
.cont select{width:99%; margin:1px auto 10px 0; font-size:14px;}
.cont #sMetodo{margin: 1px auto 2px 0; }

.cont textarea, .cont input{width:99%; }
.cont textarea {overflow:auto; }
.cont select, .cont textarea{margin: 1px auto 10px 0; }

.cont textarea{height: 200px; }
#texto, .renglon{font-size:14px; }

.cont  input[type="button"]{font-size:14px; width:21%;}
.cont #sumarioM{width:80%; }
.cont #bBuscarSM{width:16%;  }

.rojo{color:#FF0000; }

#lasVoces{padding:10px 15px 20px 20px; }
#listadoV, #lasVoces{overflow:auto; }



#lasVoces div{padding:3px 0 4px 0; line-height:100%; font-weight: bold; font-size:13px; }

#lasVoces a, #lasVoces a:link, #lasVoces a:visited, #lasVoces a:hover{
font-weight: normal; color:#0000FF; cursor:pointer; text-decoration:none; font-size:11px; }
#lasVoces div a.saca {color: #990000; }
#lasVoces a:hover{text-decoration:underline; }


#mantieneS .fondo{width:99%; background-color:#E0E0E0; padding:5px 5px; }
#mantieneS .fondo #mansum{font-weight: bold; }

#esM{margin:5px auto; }
#esM .mantiene{border:1px solid #7F9DB9; padding:20px; width:99%; text-align:justify; font-size:14px; margin-bottom:50px;  }
#esM .mantiene p{font-size:inherit; }
#esM .mantiene span a, #mantieneS .fondo a{margin-left:10px; color:#0000FF; font-size:inherit; font-weight:bold; }
#esM .mantiene span a:hover, #mantieneS .fondo a:hover{color:#0066FF; }

#bRef{display:none; }

#contador, #encontrados{font-weight:bold; font-size: 12px; }
#contador{margin:10px 0; font-size:13px; }
#listadoV{padding:5px 5px 5px 5px; margin:5px 0 0 5px; height:600px; }

#listadoV a, #listadoV a:link, #listadoV a:visited, #listadoV a:hover{
font-weight: normal; color:#0000FF; cursor:pointer; text-decoration:none; font-size:13px; font-weight:bold;}
#listadoV a:hover{text-decoration:underline; }
#listadoV a.agrega {font-weight: normal; font-size:11px; }
#listadoV ul li, #listadoV div{padding:2px 3px; }
#listadoV ul.relacionado{margin-left: 40px; }
#listadoV ul li.conestilo, #listadoV div.determinado, #listadoV ul.especifico, #listadoV ul.usadopor{margin-left:20px; }
#listadoV ul.reldoc{margin-left:60px; }
ul, ul li{list-style-type:none; }


</style>

</head>
<body>
<div id="cuerpo">
	<div id="titulo">SUMARIOS: CARGA - MODIFICACI&Oacute;N 
		<span style="text-align:right; display:block; margin-right:10px; "><a style="color:#FFFFFF; font-size:14px; " href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar2/" target="_blank">Consultar</a></span>
	</div>
	<div id="contenedor">				
		<form action="falloCarga.php" method="get" name="f1" id="f1">
          <input type="hidden" id="accionS" name="accionS" />			
          <input type="hidden" id="accionF" value="buscarF" name="accionF" />
		  <input type="hidden" id="fallo" name="fallo" />		
		  <input type="hidden" id="sTribunal" readonly name="sTribunal" />
		  <input type="hidden" id="sumario" readonly name="sumario" />		
		</form>
        
        <div id="esSumario"></div>
        
        <div id="elSumario">
			<div id="mensaje"></div>	
			<div class="subcolumns" id="Principal">
				
				<div class="c60l" id="Izq">
					<div class="cont">
						<label>Materia: </label><br>
						<select id="materia">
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
							<option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option>
							<option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option>
							<option value="DERECHO PROCESAL DEL TRABAJO">DERECHO PROCESAL DEL TRABAJO</option>
							<option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option>
							<option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option>
							<option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option>
							<option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option>
							<option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option>
						</select>
						<div id="lasVoces"></div>
						<label>Texto: </label><br>
						<textarea cols="" rows="" id="texto" ></textarea>						
						
						<div class="subcolumns" id="filMan">
							<span id="idemS"></span>
							<div id="mantieneS"></div>		
						</div>					
						
						<div class="subcolumns" id="filBusS">
							<label>Mantiene: </label><br>
							<input type="text" id="sumarioM"/><!--sumario que mantiene-->
							<input type="button" id="bBuscarSM" value="Buscar" onclick="valeSM()" />	
						</div>			
						<div id="esM"></div>
						
						<div id="sonNormativas" ></div>
                    
						<div align="center">
							<input name="bGrabar" type="button" class="boton" id="bGrabar" value="Grabar" onclick="valeS()" />
							<input name="bRef" type="button" class="boton" id="bRef" value="Agregar Normas" onclick="irSum()" />	 
							<input name="bCancelar" type="button" class="boton" id="bCancelar" value="Cancelar" onclick="cancela()" />
						</div>
						
					</div><!--cont-->
				</div><!--id="Izq"-->
				
				
				
				<div class="c40r" id="Der">
					<div class="cont">
						<label>Voces:</label><br><select name="sMetodo" size="1" id="sMetodo"><option value="1">Que Comience con...</option><option value="3">Que Contenga...</option><option value="2">Que Sea Igual a...</option></select>
						<input id="voz" type="text">
						<div class="subc">
							<input onclick="buscaVoz()" value="Buscar" type="button">
							<input onclick="limpia('Der')" value="Limpiar" type="button">
						</div>
						<div id="contador"><span id="txtCanV"></span><span id="canVoces"></span></div>
						<div id="listadoV"></div>
					
					</div><!--cont-->
				</div><!--id="Der"-->
			</div><!--class="subcolumns" id="principal"-->
			
		</div><!--elSumario--> 
		
	</div><!--contenedor-->

	<!--<div id="footer">- Inform&aacute;tica Documental -</div>-->

</div><!--cuerpo-->

<script language="javascript" type="text/javascript">
var estado = leerCookie();
//estado = true;
//alert(estado);

if(estado==false){
	$('f1').action="index.php";
	$('f1').f1.submit();
}else{
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	$('fallo').value = fallo;
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	$('sTribunal').value = sTribunal;
	
	if(sTribunal!=""){
		var auxTabla = sTribunal.substring(0,2).toUpperCase();
		if(auxTabla=="SC"){
			$('filBusS').style.display = "block";
		}else{$('filBusS').style.display = "none";}
	}
	
	
	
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
$('voz').onkeyup =  function(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	if($('voz').value.trim().length>2){buscaVoz(); }	
};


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

function limpia(n){
	if(n=="Der"){
		$('txtCanV').innerHTML = "";
		$('canVoces').innerHTML = "";
		$('sMetodo').value="1";
		borraHijos($('listadoV'));
		$('voz').value="";		
		$('voz').focus();
	}
	return;			
}

</script>

</body>
</html>
