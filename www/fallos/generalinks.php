<?php //header("Location: http://www2.jus.mendoza.gov.ar/camarasjuris/index5.php"); exit; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php 
/*
include('funciones/ip.php');
$ip = getRealIpAddr();
*/
?>
<title>GENERAR LINKS</title>
<!--<link rel="icon" href="images/escublanco155x155.png" type="image/gif" sizes="48x48">-->
<link rel="icon" href="images/logo58X80.png" type="image/gif" sizes="36x36">

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script type="text/javascript" src="funciones/ajax.js"></script>
<style type="text/css">

*{box-sizing:border-box; margin:0; padding:0; font-family:Arial, Helvetica, sans-serif;}
body{width:90%; margin:0 auto; padding:0; }

input[type=text], select, textarea {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 4px;
  resize: vertical;
}

label {
  padding: 10px 12px 10px 0;
  display: inline-block;
}

input[type=submit], input[type=button] {
  background-color: #4CAF50;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  float: right;
}

input[type=submit]:hover, input[type=button]:hover{
  background-color: #45a049;
}

.container, .container2{
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}

.container2{background-color:#FFFFFF; border:1px solid #77add7; margin:10px 0; }

.c05, .c10, .c15, .c20, .c22, .c23, .c25, .c30, .c33, .c34, .c35, .c40, .c45, .c50, .c55,
.c60, .c65, .c70, .c75, .c80, .c85, .c90, .c95 {float: left; margin-top: 3px;}
 
.c05{width:5%; } 
.c10{width:10%; } 
.c15{width:15%; }
.c20{width:20%; }
.c22{width:22%; }
.c23{width:23%; }
.c25{width:25%; }
.c30{width:30%; }
.c33{width:33%; }
.c34{width:34%; }
.c35{width:35%; }
.c40{width:40%; }
.c45{width:45%; }
.c50{width:50%; }
.c55{width:55%; }
.c60{width:60%; }
.c65{width:65%; }
.c70{width:70%; }
.c75{width:75%; }
.c80{width:80%; }
.c85{width:85%; }
.c90{width:90%; }
.c95{width:95%; }


/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}

.izq{text-align:left; }
.cen{text-align:center; }
.der{text-align:right; }
.t12{font-size:12px; }


.fallo, .sumario{text-align:justify; padding:15px 10px; }
.fallo{margin:10px 0 0 0; border-top:3px solid #77add7; }
.sumario{margin:1px 0 10px 0;  border-top:1px dotted #77add7; }

xmp{word-wrap:break-word; white-space:normal; padding:5px 20px; border-radius: 5px;
  background-color: #f2f2f2; font-size:14px; line-height:normal; margin:10px 0; }


/* Responsive layout - when the screen is less than 600px wide, make the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 600px) {
	.c05, .c10, .c15, .c20, .c22, .c23, .c25, .c30, .c33, .c34, .c35, .c40, .c45, .c50, .c55,
	.c60, .c65, .c70, .c75, .c80, .c85, .c90, .c95, 
	input[type=submit] {
		width: 100%;
		margin-top: 0;
	}
}

</style>
</head>

<body>


<h2>GENERAR LINKS A JURISPRUDENCIA</h2>


<div class="container">
	<div class="row">
		<div class="c10"><label for="pegado">Datos</label></div>
        <div class="c90">
          <textarea id="pegado" placeholder="Write something.." style="height:40px; "></textarea>
      </div>
	</div>
		
	<div class="row">
		<div class="c10"><label for="numero">Número</label></div>
      <div class="c90"><input id="numero" type="text"></div>
    </div>
		
	<div class="row">
		<div class="c10"><label for="caratula">Carátula</label></div>
      <div class="c90"><input id="caratula" type="text"></div>
    </div>
	
	<div class="row">
		<div class="c10"><label for="origen">Origen</label></div>
      	<div class="c90">
			<select id="origen">
                <option value="0">Seleccionar</option>
                <option value="1SC0">Suprema Corte</option>
                <option value="1CC1">Primera C&aacute;mara Civil - Primera Circ.</option>
				<option value="1CC2">Segunda C&aacute;mara Civil - Primera Circ.</option>
				<option value="1CC3">Tercera C&aacute;mara Civil - Primera Circ.</option>
				<option value="1CC4">Cuarta C&aacute;mara Civil - Primera Circ.</option>
				<option value="1CC5">Quinta C&aacute;mara Civil - Primera Circ.</option>
				<option value="1CF1">C&aacute;mara de Familia - Primera Circ.</option>
				<option value="2CC1">Primera C&aacute;mara Civil - Segunda Circ.</option>
            </select>
		</div>
    </div>
		
	<div class="row">
		<div class="c10"><label for="fecha">Fecha</label></div>
      <div class="c90"><input id="fecha" type="text"></div>
    </div>
		
	<div class="row">
		<div class="c10"><label for="ubica">Ubicación</label></div><input id="ubica" type="text" style="display:none">
     	<div class="c10"><label for="libro">Libro <span class="t12">(número)</span></label></div>
		<div class="c35"><input id="libro" type="text"></div>
		<div class="c10 der"><label for="fojas">Fojas <span class="t12">(número)</span></label></div>
		<div class="c35"><input id="fojas" type="text"></div>
    </div>
		
	<div class="row">
		<div class="c10"><label for="web">Web</label></div>
      	<div class="c90"><textarea id="web" style="height:40px; "></textarea></div>
    </div>
	<div class="row">
		<br>
		<input type="button" value="Buscar Jurisp" onClick="buscaJurisp()"><!--<br>
      <input type="button" value="Generar" onClick="generar()">-->
    </div>
</div>
<h3> </h3>
<div class="container2">
	<div class="row" id="Respuesta"></div>	
	<!--<div class="row"><textarea id="enlace" style="height:200px; "></textarea></div>-->
</div>



<script language="javascript" type="text/javascript">

function armaEnlaceF(fallo,origen){
	var parametros = "funcion=armaEnlaceF";
	parametros+= "&fallo=" + encodeURIComponent(fallo);
	parametros+= "&o=" + encodeURIComponent(origen);
	//alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/generalinks.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){	
			var resp = ajax.responseText;  	
			$('Respuesta2').innerHTML = resp;
			$('Respuesta').style.display = "none";
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
	

}

function buscaJurisp(){
	var numero =  $('numero').value.trim(); 
	/*
	if(numero == "" || numero < 100){
		$('numero').style.backgroundColor = "red";
		$('numero').focus();
	}else{$('numero').style.backgroundColor = "#FFFFFF"; }
	*/
	var origen = $('origen').value.trim();
	var tribunal = origen;
	if(origen=="0"){
		$('origen').style.backgroundColor = "#FFD4D4";
		$('origen').focus();
		return;
	}else{
		$('origen').style.backgroundColor = "#FFFFFF"; 
		if(origen=="1SC0"){origen="sc"; }
		else{origen="cc"; }
	}
	
	
	var fecha = $('fecha').value.trim();/*
	if(fecha==""){
		$('fecha').style.backgroundColor = "red";
		$('fecha').focus();
	}else{$('fecha').style.backgroundColor = "#FFFFFF"; }*/
	
	var caratula = $('caratula').value.trim();
	var libro = $('libro').value.trim();
	var fojas = $('fojas').value.trim();
	
	var parametros = "funcion=buscaJurisp";
	parametros+= "&numero=" + encodeURIComponent(numero);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&origen=" + encodeURIComponent(origen);
	parametros+= "&tribunal=" + encodeURIComponent(tribunal);
	parametros+= "&caratula=" + encodeURIComponent(caratula);
	parametros+= "&libro=" + encodeURIComponent(libro);
	parametros+= "&fojas=" + encodeURIComponent(fojas);
	//alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/generalinks.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){	
			var resp = ajax.responseText;  	
			$('Respuesta').innerHTML = resp;
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
	
	
	
	
}

</script>

</body>
</html>
