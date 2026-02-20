// JavaScript Document
/*var formularios = "alta,baja,modifica,consulta";
var forms = formularios.split(",");
var longF = forms.length; */

function elige(opcion){
	//alert(opcion); 
	selecciona(opcion);
	switch(opcion){
		case "carga": 
			//document.getElementById('sonDatos').style.display = "block";
			displayCampos('b');
			document.getElementById('nav').style.display = "block";
			var esListado = document.getElementById('esListado');
			borraHijosRecursiva(esListado);
			document.getElementById('dni').focus();
			document.getElementById('dB1').style.display = "none";
		break;
		case "modifica": 
			//document.getElementById('sonDatos').style.display = "block";
			//displayCampos('b');
			//document.getElementById('nav').style.display = "block";
			//var esListado = document.getElementById('esListado');
			//borraHijosRecursiva(esListado);
			//document.getElementById('menuSub').style.display = "none";
			//document.getElementById('dni').focus();
		break;
	}	
}


function ve(o){
	document.getElementById('esEspera').style.display = "block";	
	normaliza();
	limpiaDatos();
	document.getElementById('esListado').style.display = "block";	
	document.getElementById('sonDatos').style.display = "none";
	var il = "l_" + o;
	document.getElementById(il).style.backgroundColor = "#FFCC00";
	
	var parametros = "funcion=ve";
	parametros+= "&categoria=" + encodeURIComponent(o);		
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		  if(ajax.readyState==4 && ajax.status==200){
			  document.getElementById('esEspera').style.display = "none";	
			  var resp = ajax.responseText;
			  resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar espacios en blanco inicio y final
			  re = resp.split("@@");
			  document.getElementById('esCantidad').innerHTML = "Encontrados: " + re[0];
			  document.getElementById('esListado').innerHTML = re[1];				
		  }//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}      
}

function selecciona(opcion){	
	document.getElementById('accion').innerHTML = opcion
	var boton = document.getElementById('bABM');
	switch(opcion){
		case "carga":
			var nodo = document.getElementById('esListado');
			borraHijosRecursiva(nodo);
			document.getElementById('sonDatos').style.display = "block";
			document.getElementById('dni').focus();
			boton.value = "Grabar";
		break;
		case "modifica": boton.value = "Modificar";	break;
		case "baja":
			document.getElementById('sonDatos').style.display = "block";
			boton.value = "Eliminar";
		break;
		case "consulta": break;
	}
	eval('boton.onclick= function(){abm(opcion)}')
	return;
	
}

function normaliza(){	
	var lis = document.getElementById("nav").getElementsByTagName('li');
	var longL = lis.length;
	for(i=0;i<longL;i++){lis[i].style.backgroundColor = "#B7C6AC"; }
	return;	
}

