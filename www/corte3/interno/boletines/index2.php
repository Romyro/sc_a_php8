<?php session_start(); ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen"/>
	<!--<link rel="stylesheet" type="text/css" href="print.css" media="print" />-->	
	<script language="javascript1.2" src="funciones/js_funciones.js" type="text/javascript"></script>	
	<title>GESTI&Oacute;N DE BOLETINES</title>		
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
		
		function validarUsuario(){	
			XMLHttp = crearInstancia();
			if(XMLHttp){
				username = document.form.username.value;
				password = document.form.password.value;
				
				url="funciones/php_login.php?username=" + username + "&password=" + password;
				
				XMLHttp.open("POST",url,true);
				XMLHttp.onreadystatechange=cambiaEstado
				XMLHttp.send(null)
				
			}else{alert("NO se pudo crear la instancia");}	
		}
		
		function cambiaEstado(){	
			var respuesta;	
			if(XMLHttp.readyState==4){		
				//alert(XMLHttp.responseText);				
				if(XMLHttp.responseText=='1'){
					respuesta="Bienvenido!";
					var acceso=1;					
				}
				else if (XMLHttp.responseText=='2'){
					respuesta="Por favor complete Username y/o Password";
					var acceso="";
				}
				else{
					respuesta="Username / Password Incorrectos";
					var acceso="";
				}
				document.getElementById("respuesta").innerHTML=respuesta;
				document.form.acceso.value=acceso;
				salir();
				
			}	
		}	
		
		function salir(){
			var acceso = document.form.acceso.value;
			//alert("Acceso:"+acceso);
			if(acceso=="1"){
				document.form.action="inicio.php";
				document.form.submit();
			}
		}
		//-->	
		</script>
</head>

<body onload="armarPagina()">
<div id="toptabs"></div>

<div id="container">
	<div id="logo">&nbsp;</div>
	<div id="navitabs"></div>
	
	<div id="desc">&nbsp;</div>
	
	<div id="main">
		<table align="left" style="width:90%">
			<tr>
				<td colspan="2"><h3>Login de Usuarios</h3></td>
			</tr>
			<tr>
			<form name="form" id="form">				
				<td style="text-align:right; width:50%">						
						<br>
						<span>Username:&nbsp;&nbsp;</span><span><input type="text" name="username" id="username"></span><br>
						<span>Password:&nbsp;&nbsp;</span><span><input type="password" name="password" id="password" ></span><br><br>
						<span><input type="button" value="Aceptar" onClick="validarUsuario()" ></span><br>								
				</td>
				<td class="contenido" style="text-align:center; "><span id="respuesta" name="respuesta">&nbsp;</span><input name="acceso" type="hidden" id="acceso"/></td>
			</form>
			</tr>
			<tr>
				<td colspan="2"><span class="pie">&nbsp;</span></td>
			</tr>
		</table>
		

	</div>

	<div id="sidebar"></div>
    
	<div id="footer"></div>

</div>
</body>
</html>