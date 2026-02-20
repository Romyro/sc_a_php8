<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js" ></script>
</head>

<body>
<div id="sonInventarios">
	<p>SELECT DISTINCT axo_ejemplares.inventario FROM axo_ejemplares</p>
	<div id="subSonInventarios"></div>
</div><!--sonInventarios-->


<script language="javascript" type="text/javascript">
sonInventarios();



function sonInventarios(){
	var parametros = "funcion=sonRelaciones";
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/fun.php";
		ajax.open("POST",url,true);  
		ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; 
				document.getElementById('subSonInventarios').innerHTML = resp;
			}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);  
	}//ajax	
}

</script>

</body>
</html>
