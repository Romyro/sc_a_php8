<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>BUSCAR POR INVENTARIO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_validar.js"></script>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<p class="titulo">BUSCAR POR INVENTARIO</p><br><br>
		<label>Inventario</label><input name="inventario" type="text" class="texto" id="inventario" onKeyPress="return submitenter(this,event)"><br>
		<br>
	  <div align="center">			
			<input name="buscar" type="button" class="boton" id="buscar" value="Buscar" onClick="vInventario()">			
		</div>
		<div id="respuesta" class="scrol4"> </div>
		
	</form>
</div>


</body>
</html>

<script type="text/javascript" language="javascript">
form.inventario.focus();

function submitenter(myfield,e){
	var keycode;
	if (window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if (keycode == 13){
		vInventario();
		//myfield.form.submit();
		return false;
   }else{return true;}
}

function vInventario(){
	var inventario = form.inventario.value;
	if(inventario==""){
		validar=false;
		alert("ERROR: Ingresar Inventario.");
		form.inventario.focus();
		return;
	}else{		
		esNum=Numero(inventario);
		//alert(esNum);
		if(esNum==false){
			validar=false;
			alert("ERROR: Inventario Debe Ser Igual o Mayor a 1.");
			form.inventario.focus();
			return;
		}else{
			XMLHttp = crearInstancia();
			if(XMLHttp){
				url="funciones/php_funciones.php?inventario="+inventario+"&funcion=buscarInventario";
				//alert(url);				
				XMLHttp.open("POST", url, true)
				XMLHttp.onreadystatechange=eBuscarInventario;
				XMLHttp.send(null)
			}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
		}
	}
}

function eBuscarInventario(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		//alert(resp);
		var vect = new Array();
		vect = resp.split("@");
		var valor = vect[0];
		var inventario = vect[1];		
		if(valor==0){			
			document.getElementById("respuesta").innerHTML="";
			alert("NÚMERO DE INVENTARIO INEXISTENTE.");
		}
		if(valor==1){
			alert("OBRA DISPONIBLE.");
			XMLHttp = crearInstancia();
			if(XMLHttp){
				url="funciones/php_funciones.php?inventario=" + inventario + "&funcion=buscarDisponible";
				//alert(url);
				XMLHttp.open("POST", url, true);
				XMLHttp.onreadystatechange=eBuscarDisponible;
				XMLHttp.send(null);
			}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
			
		}
		if(valor==2){
			alert("OBRA PRESTADA.");
			if(XMLHttp){
				url="funciones/php_funciones.php?inventario="+inventario+"&funcion=buscarPrestado";
				XMLHttp.open("POST", url, true);
				XMLHttp.onreadystatechange=eBuscarDisponible;
				XMLHttp.send(null);				
			}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
			
		}
		if(valor==3){
			alert("OBRA DADA DE BAJA.");
			if(XMLHttp){
				url="funciones/php_funciones.php?inventario="+inventario+"&funcion=buscarBaja";
				XMLHttp.open("POST", url, true);
				XMLHttp.onreadystatechange=eBuscarDisponible;
				XMLHttp.send(null);				
			}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
		}
	}
}	

function eBuscarDisponible(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		document.getElementById("respuesta").innerHTML=resp;
	}
}	

</script>