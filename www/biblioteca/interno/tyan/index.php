<?php session_start(); ?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>LOGIN DE USUARIOS</title>
<link href="css/style.css" rel="stylesheet" type="text/css">
<script type="text/javascript">
<!--

function crearInstancia(){	
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
		var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP.5.0", "Microsoft.XMLHTTP"];
		for(var i=0;i<versiones.length;i++){
			try{
				XMLHttp = new ActiveXObject(versiones[i]);
				if(XMLHttp){
					return XMLHttp;
					break;
				}
			}catch(e){};
		}
	}	
}

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){
		validarUsuario();
		//myfield.form.submit();
		return false;
   }else{return true;}
}

function validarUsuario(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		username = document.form.username.value;
		password = document.form.password.value;
		
		url="login.php?username=" + username + "&password=" + password;
		
		XMLHttp.open("POST",url,true);
		XMLHttp.onreadystatechange=cambiaEstado
		XMLHttp.send(null)
		
	}else{alert("NO se pudo crear la instancia");}	
}

function cambiaEstado(){	
	var respuesta;	
	if(XMLHttp.readyState==4){		
		//alert(XMLHttp.responseText);
		if(XMLHttp.responseText=='1'){respuesta="Bienvenido!";
			document.form.action = 'inicio.php';
			document.form.submit();
		}
		else if (XMLHttp.responseText=='2'){respuesta="Por favor complete Username y/o Password";}
		else{respuesta="Username / Password Incorrectos";}
		document.getElementById("respuesta").innerHTML=respuesta;
	}	
}

//-->

</script>
</head>
<body>
	<table align="center">
		<tr>
			<td colspan="2"><span class="top">Login de Usuarios</span></td>
		</tr>
		<tr>
		
			<td class="lateral">
				<form name="form" id="form" method="get">
					<br>
					<span>Username:</span><br>
					<span><input type="text" name="username" id="username" onKeyPress="return submitenter(this,event)"></span><br>
					<span>Password:</span><br>
					<span><input type="password" name="password" id="password" onKeyPress="return submitenter(this,event)"></span><br><br>
					<span><input type="button" value="Enviar" onClick="validarUsuario()" ></span><br>				
				</form>			
			</td>
			<td class="contenido"><span id="respuesta" name="respuesta">&nbsp;</span></td>
		
		</tr>
		<tr>
			<td colspan="2"><span class="pie">&nbsp;</span></td>
		</tr>
	</table>
</body>
</html>
<script type="text/javascript">
document.getElementById('username').focus();
/* Movemos la ventana */
self.moveTo(0,0)
/* Maximizamos la ventana según la resolución de pantalla */
self.resizeTo(screen.availWidth,screen.availHeight)
</script>