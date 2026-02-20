<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
//include("funciones/sessions.php");
header('Content-Type: text/html; charset=UTF-8');

if(isset($_GET["id_usuario"])){$id_usuario = $_GET["id_usuario"]; }
else{$id_usuario = ""; }

if(isset($_GET["key"])){$key = $_GET["key"]; } 
else{$key = ""; }
	
if(isset($_GET["email"])){$email = $_GET["email"]; }
else{$email = ""; }

if(isset($_GET["action"]) && ($_GET["action"]=="reset") && !isset($_POST["action"])){
	$action = $_GET["action"]; 
}else{$action = ""; }


?> 	
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" > 
  	<link href="css/modal.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.0.0/crypto-js.min.js"></script> 
    <script src="funciones/validar.js"></script>-->




<title>Usuario</title>
	
<style>
	.row::after{content: ""; display: table; clear: both; }
	.cen {text-align:center; }
	.der {text-align:right; }
</style>
	
</head>

<body id="esbody">


<h2>Reset Password</h2>  
<!--
<div id="neoPass">
	<div class="row">
    	<div class="c20"><label for="pass1">Ingresar nueva clave</label></div>
        <div class="c40"><input type="password" id="pass1" maxlength="15" required></div>
        <div class="c20">&nbsp;</div>
    </div>
	<div class="row">
    	<div class="c20"><label for="pass2">Reingresar nueva clave</label></div>
        <div class="c40"><input type="password" id="pass2" maxlength="15" required></div>
        <div class="c20">&nbsp;</div>
    </div>
    <div class="row">
    	<div class="c20">&nbsp;</div>
        <div class="c40"><button onclick='validarNeoPass'>Reset Password</button></div>
        <div class="c20">&nbsp;</div>
    </div>
</div> 
-->


<div id="esRespuesta"></div>







<script type="text/javascript" language="javascript">
// AJAX
var aj_verificaTemporal = null;
var aj_esNeoPass = null; 

function ajax_Abortar(){		
	 if ( aj_verificaTemporal  && aj_verificaTemporal.readyState !== 4) { aj_verificaTemporal.abort(); }	
	 if ( aj_esNeoPass  && aj_esNeoPass.readyState !== 4) { aj_esNeoPass.abort(); }		
}


var id_usuario = '<?php echo $id_usuario; ?>';
var key = '<?php echo $key; ?>'; //alert(key);
var email = '<?php echo $email; ?>'; // alert(email);
var accion = '<?php echo $action; ?>';	


if ( key != "" && email != "" && accion == "reset" && id_usuario > 0 ) {
	
	var parametros = "funcion=verificaTemporal";
	parametros+= "&id_usuario=" + encodeURIComponent(id_usuario);		
	parametros+= "&key=" + encodeURIComponent(key);			
	parametros+= "&email=" + encodeURIComponent(email);	
	parametros+= "&accion=" + encodeURIComponent(accion);	

	ajax_Abortar();
	aj_verificaTemporal = $.ajax({	
		data: parametros,
		url: 'funciones/usuario.php',
		type: 'POST',
		beforeSend: function () {	
			//$("#modalTop").html("Buscando...");		
			//$("#modalBody").html(espere); 
		},
		success: function (response) {
			var resp = $.trim(response);
			
			$("#esRespuesta").html(resp)
			
			
		}
	});

} // if


function esNeoPass(id_usuario){

	var pass1 = $("#pass1").val();	
	var pass2 = $("#pass2").val();	
	
	if ( pass1 == "" ) {
		alert("\nIngresar nueva Clave.\n");
		$("#pass1").focus();
		return;		
	} else{
		if ( pass2 == "" ) {
			alert("\nReingresar nueva Clave.\n");
			$("#pass2").focus();
			return;		
		} else {
			if ( pass1 != pass2 ){
				alert("\nAmbas claves deben ser idénticas.\n");
				return;
			}
		}
	} // pass1 == ""
	
	var parametros = "funcion=esNeoPass";
	parametros+= "&id_usuario=" + encodeURIComponent(id_usuario);	
	parametros+= "&clave=" + encodeURIComponent(pass1);	
	
	ajax_Abortar();
	aj_esNeoPass = $.ajax({	
		data: parametros,
		url: 'funciones/usuario.php',
		type: 'POST',
		beforeSend: function () {	
			//$("#modalTop").html("Buscando...");		
			//$("#modalBody").html(espere); 
		},
		success: function (response) {
			var resp = $.trim(response);
			
			$("#esRespuesta").html(resp)
			
			
		}
	});
	
	
}

/*
function esNeoPass(id_usuario){
	var pass1 = $('pass1').value;	
	var pass2 = $('pass2').value;
	
	if(pass1 == ""){
		alert("\nIngresar nueva Clave.\n");
		$('pass1').focus();
		return;		
	}else{
		if(pass2 == ""){
			alert("\nReingresar nueva Clave.\n");
			$('pass2').focus();
			return;		
		}else{
			if(pass1 != pass2){
				alert("\nAmbas claves deben ser idénticas.\n");
				return;
			}
		}
	} // pass1 == ""
	
	var parametros = "funcion=esNeoPass";
	parametros+= "&id_usuario=" + encodeURIComponent(id_usuario);	
	parametros+= "&clave=" + encodeURIComponent(pass1);	
	alert(parametros);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/usuario.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText;	
			$('esRespuesta').innerHTML = resp.trim();	
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		//return;
	}//else{alert("No se pudo crear la instancia");}	

	
	
	
	
	
	
	
	
	
}
*/

</script>
<?php
?>


</div>
</body>
</html>