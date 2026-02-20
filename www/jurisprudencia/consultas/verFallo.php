<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />	
	
	
	<title>BOLETINES</title>
	<link rel="stylesheet" type="text/css" href="css/ventana.css" media="screen"/>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	
</head>

<body>
<div id="cuerpo">
	<div id="contenedor">
		<div id="texto" style="margin:2% 5% 2% 5%; "></div>
	</div><!--contenedor-->	
</div><!--cuerpo-->

	
</body>

</html>

<script language="javascript" type="text/javascript">
var fallo = "<?php echo $_GET['fallo']; ?>"
var ta = "<?php echo $_GET['ta']; ?>"; //alert(ta);
//alert(id);
if(fallo!="" && ta!=""){
	var parametros = "funcion=falloTexto";
	parametros+= "&fallo="+ fallo;		
	parametros+= "&ta="+ ta;		
	ajax = crearInstancia();			
	if(ajax){
		ajax.abort();
		var url = "funciones/consulta.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eFalloTexto;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
}

function eFalloTexto(){
	if(ajax.readyState==1){
		ajax.setRequestHeader('Content-Type','application/x-www-form-urlencoded;charset=UTF-8');
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		re = resp.replace(/\r/g, ""); //alert(re);
		if(re!=""){
			document.getElementById('texto').innerHTML = re;
		}else{alert("ERROR, el fallo no está disponible");}		
	}
}

</script>
