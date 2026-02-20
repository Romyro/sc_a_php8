<?php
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
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">    
    <link href="../css/base.css" rel="stylesheet">   
    <link href="../css/grilla.css" rel="stylesheet">
    <link href="css/usuario.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>   
    <script language="javascript" type="text/javascript" src="funciones/usuario.js"></script>

	<title>USUARIO</title>


<title>Usuario</title>
<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
<!--<link rel='stylesheet' href='../../../ejemplos/Pass reset/css/style.css' type='text/css' media='all' />-->
</head>

<body id="esbody">


<h2>Reset Password</h2>  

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



<div id="esRespuesta"></div>







<script type="text/javascript" language="javascript">
	var id_usuario = '<?php echo $id_usuario; ?>';
	var key = '<?php echo $key; ?>'; //alert(key);
	var email = '<?php echo $email; ?>'; // alert(email);
	var accion = '<?php echo $action; ?>';	
	
	
	if(key!="" && email !="" && accion == "reset" && id_usuario > 0){
		var parametros = "funcion=verificaTemporal";
		parametros+= "&id_usuario=" + encodeURIComponent(id_usuario);		
		parametros+= "&key=" + encodeURIComponent(key);			
		parametros+= "&email=" + encodeURIComponent(email);	
		parametros+= "&accion=" + encodeURIComponent(accion);	
	
		abortarAjax();
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/usuario.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText;	
				$('neoPass').innerHTML = resp.trim();
				
				
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			//return;
		}//else{alert("No se pudo crear la instancia");}		
	}
</script>

<script type="text/javascript" language="javascript">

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
	//alert(parametros);
	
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


</script>
<?php
?>


</div>
</body>
</html>