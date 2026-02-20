<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

	<title>ACRODADAS Y DECRETOS</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>	
	<!----CALENDARIO
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>---->	
	<!--FIN CALENDARIO-->
    
</head>
<body>
<div id="cuerpo">
	<div id="header"></div>
	<div id="contenedor">
		<div id="izquierda">
			<input name='busAc' type='button' value='Buscar Acordadas' onClick='buscar("a")'>
		
		</div><!--izquierda-->		
		<div id="derecha">
			<div id="cantidad"></div>
			<div id="listado"></div>
		
		
		
		</div><!--derecha-->
	</div><!--contenedor-->
	<div id="footer"></div>
</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">

function buscar(n){
	if(n=="a"){	//alert(n); return;	
		var parametros = "funcion=buscarAco";
		//parametros+= "&dato=" + encodeURIComponent(dato);
		//parametros+= "&otro=" +  encodeURIComponent(otro);
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/digesto.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){
					var resp = ajax.responseText;
					var r = resp.split("@@")
					document.getElementById("cantidad").innerHTML = "<br><br>Total: " + r[0] + "<br>Grabados: " + r[3] + "<br><br><hr><br>";
					
					document.getElementById("listado").innerHTML = r[1];
					
				}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
		  	return;
		}else{alert("No se pudo crear la instancia");}        		
	}//if(n=="a")
}
</script>
