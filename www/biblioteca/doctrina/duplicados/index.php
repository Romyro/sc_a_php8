<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd" >
<html>
<head>
<title>BIBLIOTECA MART&Iacute;N ZAPATA</title>
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<!--
<script language="javascript" type="text/javascript" src="funciones/encabezado.js"></script>
-->
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
</head>
<body>
	<input name="normalizar" type="button" value="Normalizar" id="normalizar" onClick="normalizar()"><br>
	<input name="buscar" type="button" value="Buscar" id="buscar" onClick="buscar()"><br>
	<input name="paginar" type="button" value="Paginar" id="paginar" onClick="paginar()"><br>
	<!--<input name="actualizar" type="button" value="Actualizar" id="actualizar" onClick="actualizar()"><br>-->
	<br><br>
	<div id="resultado"></div>

<script language="javascript" type="text/javascript">

function buscar(){
	var parametros = "funcion=buscar";

	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/duplicados.php";
	  ajax.onreadystatechange=eBusca;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}
}

function eBusca(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp); //return;	
	document.getElementById('resultado').innerHTML = resp;
	//res = resp.replace(/\n/g, "");  //reemplazar saltos de página
	//res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
	//re = res.split("@@");
  }
}



function actualizar(){
	var parametros = "funcion=actualizar";

	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/duplicados.php";
	  ajax.onreadystatechange=eActualizar;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}
}

function eActualizar(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp); //return;	
	document.getElementById('resultado').innerHTML = resp;
	//res = resp.replace(/\n/g, "");  //reemplazar saltos de página
	//res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
	//re = res.split("@@");
  }
}



function normalizar(){
	var parametros = "funcion=normalizar";

	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/duplicados.php";
	  ajax.onreadystatechange=eNormalizar;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}
}

function eNormalizar(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp); //return;	
	document.getElementById('resultado').innerHTML = resp;
	//res = resp.replace(/\n/g, "");  //reemplazar saltos de página
	//res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
	//re = res.split("@@");
  }
}


function paginar(){
	var parametros = "funcion=paginar";

	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/duplicados.php";
	  ajax.onreadystatechange=ePaginar;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}
}

function ePaginar(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp); //return;	
	document.getElementById('resultado').innerHTML = resp;
	//res = resp.replace(/\n/g, "");  //reemplazar saltos de página
	//res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
	//re = res.split("@@");
  }
}

</script>
</body>
</html>

<!--
				
				<div id="tabla" class="subcolumns coolsubcol">
					<div class="c10l">
						<div class="subcl"><h6>Inv.</h6></div>
					</div>
					<div class="c30l">
						<div class="subcl"><h6>Autor</h6></div>
					</div>
					<div class="c30l">
						<div class="subcl"><h6>Titulo</h6></div>
					</div>
					<div class="c06l">
						<div class="subc"><h6>Tom</h6></div>
					</div>
					<div class="c10l">
						<div class="subcl"><h6>Ubica.</h6></div>
					</div>
					<div class="c03l">
						<div class="subcl"><h6>R.</h6></div>
					</div>
					<div class="c10r">
						<div class="subc"><h6>A</h6></div>
					</div>			
				</div>
				-->