// JavaScript Document
/*var formularios = "alta,baja,modifica,consulta";
var forms = formularios.split(",");
var longF = forms.length; */

function elige(opcion){
	//alert(opcion); 
	selecciona(opcion);
	switch(opcion){
		case "carga": 
			//$('sonDatos').style.display = "block";
			displayCampos('b');
			$('nav').style.display = "block";
			var esListado = $('esListado');
			borraHijos(esListado);
			$('dni').focus();
			$('dB1').style.display = "none";
		break;
		case "modifica": 
			//$('sonDatos').style.display = "block";
			//displayCampos('b');
			//$('nav').style.display = "block";
			//var esListado = $('esListado');
			//borraHijos(esListado);
			//$('menuSub').style.display = "none";
			//$('dni').focus();
		break;
	}	
}


function ve(o){
	$('esEspera').style.display = "block";	
	normaliza();
	limpiaDatos();
	$('esListado').style.display = "block";	
	$('sonDatos').style.display = "none";
	var il = "l_" + o;
	$(il).style.backgroundColor = "#FFCC00";
	
	var parametros = "funcion=ve";
	parametros+= "&categoria=" + encodeURIComponent(o);		
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		  if(ajax.readyState==4 && ajax.status==200){
			  $('esEspera').style.display = "none";	
			  var resp = ajax.responseText;
			  resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar espacios en blanco inicio y final
			  re = resp.split("@@");
			  $('esCantidad').innerHTML = "Encontrados: " + re[0];
			  $('esListado').innerHTML = re[1];	
			  
			  if(re[0]>3){
				  alert("mas 3");
				  $('lista').onkeypress=eligeLetra;
				  $('lista').focus();
				 // eval('Lista.onkeypress = function(){eligeLetra(event)}')
			  }
		  }//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}      
}

function selecciona(opcion){	
	$('accion').innerHTML = opcion
	var boton = $('bABM');
	switch(opcion){
		case "carga":
			var nodo = $('esListado');
			borraHijos(nodo);
			$('sonDatos').style.display = "block";
			$('dni').focus();
			boton.value = "Grabar";
		break;
		case "modifica": boton.value = "Modificar";	break;
		case "baja":
			$('sonDatos').style.display = "block";
			boton.value = "Eliminar";
		break;
		case "consulta": break;
	}
	eval('boton.onclick= function(){abm(opcion)}')
	return;
	
}

function normaliza(){	
	var lis = $("nav").getElementsByTagName('li');
	var longL = lis.length;
	for(i=0;i<longL;i++){lis[i].style.backgroundColor = "#B7C6AC"; }
	return;	
}

