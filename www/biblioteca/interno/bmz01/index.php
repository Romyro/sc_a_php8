<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Loguin | Datos de Usuario</title>
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
</head>

<body>
<form action="" method="post" name="f1" id="f1">
	<table width="100%"  border="1" cellspacing="1" cellpadding="1">
	  <tr>
		<td width="9%">&nbsp;</td>
		<td width="91%">&nbsp;</td>
	  </tr>
	  <tr>
		<td>Usuario:</td>
		<td><input name="usuario" type="text" id="usuario"></td>
	  </tr>
	  <tr>
		<td>Clave:</td>
		<td><input name="clave" type="password" id="clave"></td>
	  </tr>
	  <tr>
		<td>&nbsp;</td>
		<td>
			<input name="bAceptar" type="button" id="bAceptar" value="Aceptar" onClick="validar()">
			<input name="bBorrar" type="button" id="bBorrar" value="Borrar">
		</td>
	  </tr>
	  <tr>
		<td id="esRespuesta">&nbsp;</td>
		<td>&nbsp;</td>
	  </tr>
	</table>
</form>
</body>
</html>

<script language="javascript" type="text/javascript">
var name = "usuario";
//var estado = getCookie(name);
//if(estado==null){
	document.getElementById('usuario').focus();
//}

function validar(){
	var usuario = document.getElementById('usuario').value;
	usuario = usuario.trim();
	if(usuario==""){
		alert("\nERROR: Ingresar Usuario.\n");
		document.getElementById('usuario').focus();
		return;
	}else{
		var clave = document.getElementById('clave').value;
		if(clave==""){
			alert("\nERROR: Ingresar Clave.\n");
			document.getElementById('clave').focus();
			return;
		}else{loguear(usuario,clave); }		
	}
}

function loguear(usuario,clave){
	var parametros = "funcion=loguear";
	parametros+= "&usuario=" + encodeURIComponent(usuario);
	parametros+= "&clave=" + encodeURIComponent(clave);
	document.getElementById('esRespuesta').innerHTML = "Espere...";
	
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/loguin.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){  
			resp =ajax.responseText; //alert(resp);			
			resp = resp.trim();			
			document.getElementById('esRespuesta').innerHTML = resp;
			alert(resp);
			/*
			re = resp.replace(/\n/g, "");  //reemplazar saltos de página
			re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas
			re = re.split("@@");	
			var datos = re[0];
			var cant =  re[1]; parseInt(cant,10);
			document.getElementById('esListado').innerHTML = datos;
			document.getElementById('esCantidad').innerHTML = "Registros Encontrados: " + cant;
			if(campo=="inventario" || campo=="ubicacion"){
				document.getElementById('esCantidad').style.display = "none";
			}else{
				document.getElementById('esCantidad').style.display = "block";
			}
			*/
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

</script>