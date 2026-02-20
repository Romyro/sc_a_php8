<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Listado</title>
<style>

*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; }
body{width:99.4%; margin:10px auto; }
#contenido{border:1px solid #000000; margin:10px 3px; padding:0; }
h1{font-size:160%; margin:10px 3px; }
.capitalize {text-transform: capitalize; }
.menos{font-size:12px;}
#esEncabezado div.subcolumns div div{font-weight:bold; border-bottom:2px solid #efefef; border-top:2px solid #efefef; padding:7px 1px 7px 5px; font-size:81.3%;  text-align:left; }
html body div#contenido div#esListado div.subcolumns{border-bottom:1px solid #efefef; }
#esListado div.subcolumns div div{padding:7px 1px 7px 5px; font-size:81.3%; text-align:left; }
#esListado div.subcolumns div div.subr div.subtotal{text-align:right; padding-right:5px; font-weight:bold; color:#006600; font-size:100%;  }
#sonInscriptos{font-weight:bold; padding:5px 15px 15px 5px; font-size:87.5%; text-align:right; }
.rojo{color:#FF0000; }
b{font-weight:bold; font-size:inherit; }
</style>
<link rel="stylesheet" type="text/css" href="css/tablas.css">
<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>



</head>

<body>
<div id="contenido">
	<h1><br>Listado de Inscriptos para el día 29/11/2016</h1>
	<div id="sonInscriptos"></div>
	<div id="esEncabezado">
		<div class="subcolumns">
			<div class="c07l"><div class="subc">Hora</div></div>
			<div class="c10l"><div class="subc">Dni</div></div>
			<div class="c33l"><div class="subc">Apellido, Nombre</div></div>
			<!--<div class="c30l"><div class="subc">Email</div></div>-->
			<div class="c10l"><div class="subc">Cargo</div></div>
			<div class="c10l"><div class="subc">Fuero</div></div>
			<div class="c30r"><div class="subc">Oficina</div></div>
			<!--<div class="c20l"><div class="subc">Oficina</div></div>-->
		</div>
	</div>
	
	<div id="esListado"></div>
</div>

<script type="text/javascript" language="javascript">
window.onload = function (){	
	armalistar();
}	

function armalistar(){
	var parametros = "funcion=listar";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/listado.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){  
			var resp = ajax.responseText; //alert(resp);		
			resp = resp.trim();		
			var r = resp.split("@@");		
			$('esListado').innerHTML = r[1]
			$('sonInscriptos').innerHTML = "Total de Inscriptos: " + r[0];
								
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}


</script>
</body>
</html>
