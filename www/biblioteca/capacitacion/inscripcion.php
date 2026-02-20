<?php
function getRealIpAddr2(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	return $ip; //exit;
}
$ip = getRealIpAddr2(); /*echo $ip; */
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Inscripción</title>
<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif;  }
body{width:96%; margin:10px auto; }
#contenido{border:1px solid #000000; margin:40px 45px; padding:0; }
h1{font-size:160%; margin:10px 40px; }
p{text-align:justify; margin:10px 40px; }
.menos{font-size:81.3%; font-weight:normal; }
.rojo{color:#FF0000; font-size:inherit; }
#datos{background-color:#565656; padding:7px 40px; color:#FFFFFF; font-weight:bold;  }
#formulario{padding:10px 40px;  }
label{font-size:106.3%; font-weight:bold; }

input[type="text"], select{font-size:106.3%; padding:5px; margin:1px 0 30px 0; width:80%; padding-right:10px; }
input[type="text"], select{border-top:0; border-right:0; border-left:0; border-bottom:2px solid #8CA7DE;}
select{width:82.2%; 
border: none;
    border-radius: 4px;
    background-color: #f1f1f1;
	margin:5px 0 30px 0;}
	
#resulta{font-weight:bold; }

input[type=text]:focus {
    border-bottom-width: 3px;
	}
</style>
<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>



</head>

<body>
<div id="contenido">
  <h1><br><span style="color:#FF0000; " >FINALIZADO</span><br><span style="text-decoration:line-through; ">
	Formulario de Inscripci&oacute;n al Taller de La Ley y Checkpoint -Informaci&oacute;n Legal- Thomson Reuters</span></h1>
	<p class="menos">La Biblioteca Mart&iacute;n Zapata convoca a Magistrados y Funcionarios de la Primera Circunscripci&oacute;n a la siguiente Capacitaci&oacute;n de los servicios de B&uacute;squeda Jur&iacute;dica online de Thomson Reuters que brindar&aacute; la empresa el d&iacute;a 29 de Noviembre de 2016 en el Sal&oacute;n de Actos del Palacio de Justicia. <br> <br>
	
	<div id="formulario">
		<span class="rojo">* Obligatorio</span></p>
		<div id="datos">Datos Personales</div>
		<p class="menos">A continuaci&oacute;n deber&aacute; ingresar los datos personales solicitados con el fin de conformar el listado de inscriptos.<br>
    	Tenga en cuenta que los datos indicados con &quot; * &quot; (asterisco en rojo) son Obligatorios de carga, por lo que en caso de no completar los mismos, no podr&aacute; continuar con la inscripci&oacute;n. </p>
		<p>&nbsp;</p>
		
		<label>Nombre <span class="rojo">*</span></label><br>
		<input id="nombre" name="nombre" type="text" placeholder="Tu respuesta">
		<br>
		<label>Apellido <span class="rojo">*</span></label><br>
		<input id="apellido" name="apellido" type="text" placeholder="Tu respuesta">
		<br>
		<label>DNI <span class="rojo">*</span><br>
		<span class="menos">Documento Nacional de Identidad (sin puntos)</span></label><br>
		<input id="dni" name="dni" type="text" placeholder="Tu respuesta">
		<br>
		<label>Fuero al que pertenece <span class="rojo">*</span><br>
		<!--<span class="menos">Ingresar una cuenta de correo electr&oacute;nico que utilice normalmente.</span></label><br>-->
		<select name="fuero" id="fuero">
		  <option value="0" selected>Elige</option>
		  <option value="Civil">Civil</option>
		  <option value="Familia">Familia</option>
		  <option value="Laboral">Laboral</option>
		  <option value="Penal">Penal</option>
		  <option value="Otro">Otro</option>			
		</select><br>
		<label>Oficina donde presta servicios <span class="rojo">*</span></label><br>
		<input id="oficina" name="oficina" type="text" placeholder="Tu respuesta"><br>
		<label>Cargo <span class="rojo">*</span></label><br>
		<select name="cargo" id="cargo">
			<option value="0" selected>Elige</option>
			<option value="Magistrado">Magistrado</option>
			<option value="Funcionario">Funcionario</option>
		</select><br>
		<label>Correo Electr&oacute;nico <span class="rojo">*</span><br>
		<span class="menos">Ingresar una cuenta de correo electr&oacute;nico que utilice normalmente.</span></label><br>
		<input id="email" name="email" type="text" placeholder="Tu respuesta"><br>
		<label>Seleccione el turno de la Capacitaci&oacute;n <span class="rojo">*</span><br>
		<span class="menos">Se proponen las siguientes franjas horarias para realizar la Capacitaci&oacute;n.<br>Usted deber&aacute; seleccionar y asistir s&oacute;lo a una de ellas, de acuerdo <br>a su preferencia.</span> </label><br>
		<select name="hora" id="hora">
			<option value="0" selected>Elige</option>
			<option value="09">Horario de 09:00 a 10:00 hs.</option>
			<option value="10">Horario de 10:00 a 11:00 hs.</option>
			<option value="11">Horario de 11:00 a 12:00 hs.</option>
			<option value="12">Horario de 12:00 a 13:00 hs.</option>			
		</select><br>
		<div style="text-align:center;"><input id="enviar" style="width:20%;" type="button" value="Enviar" onClick="validar()" >	</div>
	</div><!--formulario-->
	
	<div id="respuesta">
		<p id="resulta"></p>
		<p id="confirma"></p>	
	</div>
</div>

<script type="text/javascript" language="javascript">
window.onload = function (){	
	
	resetea();
	
	var Inputs = document.getElementsByTagName("INPUT");
	var ii=0;
	for(ii=0;ii<Inputs.length;ii++){
		Inputs[ii].disabled = true;
	}	
	return;
	
	$('formulario').style.display="block";
	$('respuesta').style.display="none";
	$('nombre').focus();
	$('enviar').onclick = validar;
	$('dni').onkeypress = soloNumeros;
	$('dni').onkeyup = function(){
		var d = $('dni').value
		var l = d.length
		if(l>8){
			alert("DNI inválido");
			$('dni').focus(); return;
		}
	}
	
	
}	
function resetea(){
	$('nombre').value ="";
	$('apellido').value ="";
	$('dni').value ="";
	$('fuero').value ="0";
	$('oficina').value ="";
	$('cargo').value ="0";
	$('email').value ="";
	$('hora').value ="0";
}
function validar(){
	var leyenda = "Tu respuesta"; 
	var nombre = $('nombre').value.trim().toUpperCase();
	if(nombre==""|| nombre==leyenda ){
		$('nombre').style.borderColor = "#FFE3DF";
		$('nombre').focus();  return; 
	}
	var apellido = $('apellido').value.trim().toUpperCase();
	if(apellido==""|| apellido==leyenda ){$('apellido').focus(); return; }
	var dni = $('dni').value;
	if(dni==""|| dni==leyenda ){$('dni').focus(); return; }
	else{
		var d = $('dni').value
		var l = d.length
		if(l<7 || l>8){
			alert("DNI erróneo"); 
			
		}
		
	}
	var fuero = $('fuero').value;
	if(fuero=="0"){$('fuero').focus(); return; }
	var oficina = $('oficina').value.toUpperCase();
	if(oficina==""|| oficina==leyenda ){$('oficina').focus(); return; }
	var cargo = $('cargo').value;
	if(cargo=="0"){$('cargo').focus(); return; }
	var email = $('email').value;	
	if(email==""|| email==leyenda ){$('email').focus(); return; }
	var hora = $('hora').value;
	if(hora=="0"){$('hora').focus(); return; }
	
	var parametros = "funcion=incribir";
	parametros+= "&nombre=" + nombre;
	parametros+= "&apellido=" + apellido;
	parametros+= "&dni=" + dni;
	parametros+= "&fuero=" + fuero;
	parametros+= "&oficina=" + oficina;
	parametros+= "&cargo=" + cargo;
	parametros+= "&email=" + email;
	parametros+= "&hora=" + hora;
	
	//alert(parametros);				
	
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/capacitacion.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){  
			resp = ajax.responseText; //alert(resp);						
			resp = resp.trim();			
			var r = resp.split("@@");			
			$('resulta').innerHTML = r[0];
			$('confirma').innerHTML = r[1];
			//document.getElementById('esRespuesta').innerHTML = resp;
			$('formulario').style.display="none";
			$('respuesta').style.display="block";
			/*var inputs = document.getElementsByTagName("input");
			var i=0;
			for(i=0;i<inputs.lenght; i++){
				if(inputs[i].id!="enviar"){inputs[0].value=""; }
			}*/
			resetea();
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}


</script>
</body>
</html>
