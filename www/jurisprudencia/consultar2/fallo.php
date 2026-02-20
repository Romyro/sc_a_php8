<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />	
	
	
	<title>Fallo</title>
	<link rel="stylesheet" type="text/css" href="css/ventana.css" media="screen"/>
	<script language="javascript" src="funciones/prototype.js"></script>
	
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
var fallo = '<?php echo $_GET["fallo"]; ?>';
var ta = '<?php echo $_GET["ta"]; ?>'; //alert(ta);
//alert(id);
if(fallo!="" && ta!=""){
	var parametros = "funcion=falloTexto";
	parametros+= "&fallo="+ fallo;		
	parametros+= "&ta="+ ta;		
	var url = 'funciones/buscar.php';
  	var esFallo = new Ajax.Request(url,
	{	
		method: 'post',
		postBody: parametros, 						
		onSuccess: function(ajax){ 
			var res = ajax.responseText;
			if(res!=""){
				var r = res.split("@@");
				$('texto').innerHTML = r[0];
				document.title = "Expte." + r[1];
			}else{alert("ERROR, el fallo no está disponible");}					
		}, //onSuccess
		onFailure: function(){alert('Se ha producido un error'); }
	});	
	/*ajax = crearInstancia();			
	if(ajax){
		ajax.abort();
		var url = "funciones/consulta.php";	
		
		//alert(parametros);	
		ajax.onreadystatechange=eFalloTexto;	
		ajax.open("POST",url,true);	
		ajax.setRequestHeader('Content-Type','application/x-www-form-urlencoded;charset=UTF-8');	
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
	*/
}

/*function eFalloTexto(){	
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		re = resp.replace(/\r/g, ""); //alert(re);
		if(re!=""){
			document.getElementById('texto').innerHTML = re;
		}else{alert("ERROR, el fallo no está disponible");}		
	}
}*/

</script>
