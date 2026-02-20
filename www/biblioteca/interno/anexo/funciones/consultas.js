// JavaScript Document

function verEditoriales(){
	var parametros = "funcion=bEditorial";
	parametros+= "&accion=seleccion"
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/consultas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$can."@@".$e
			var resp = ajax.responseText; //alert(resp); //return;
			//resp = resp.trim();
			$('sonEditoriales').innerHTML = resp.trim();			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	

}

function cbiaBusqueda(){
	var campo = $('sBusqueda').value;
	campo = campo.toLowerCase();	
	$('dato').focus();	
	return;	
}

function validarB(){
	var dato = $('dato').value;
	dato = dato.trim();	
	var editorial = $('sEditorial').value;
	
	if(dato=="" && editorial=="0"){
		alert("\nERROR: Ingresar Dato.\n\n");
		$('dato').focus();
		return;
	}else{		
		//ld = dato.length;
		//if(ld<0){
			//$('dato').focus();
			//return false; 
		//}
		var campo = $('sBusqueda').value;
		var tipo = $('sTipo').value;
		var fila = 0;
		var contador = 0;
		var accion = "doctrina";
		buscar(accion,tipo,campo,dato,fila,contador,editorial);		
	}	
}


function desdeLink(campo,dato){
	$('sTipo').value = "all";
	$('sBusqueda').value = campo;
	$('dato').value = dato;
	$('sEditorial').value = "0";
	//Sacar coma que separa apellido de nombre
	if(campo=="autor"){dato = dato.replace(/,/g, ""); }
	borraHijos($('esRespuesta'));	
	validarB();
}

function limpiarBus(){
	$('menuD').style.display = "none";
	borraHijos($('esRespuesta'));	
	$('dato').value = "";
	$('sTipo').value = "all";
	$('sBusqueda').value = "todo";
	$('sEditorial').value = "0";
	$('dato').focus();
}
var mostrar = 70;

function buscar(accion,tipo,campo,dato,fila,contador,editorial){
	if(tipo==""){tipo="all"; }
	var parametros = "funcion=buscar"
	parametros+= "&accion=" + accion;
	parametros+= "&tipo=" + tipo;
	parametros+= "&campo=" + campo;
	parametros+= "&dato=" + dato;
	parametros+= "&fila=" + fila;
	parametros+= "&contador=" + contador;
	parametros+= "&editorial=" + editorial;
	//if(accion=="encardex"){alert(parametros); return; }
	//if(accion!="info" && accion!="enCardex" ){$('esRespuesta').innerHTML = ""; }
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/consultas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText;  //alert(resp); return;
			resp = resp.trim();
			var r = resp.split("@@");	
			$('esRespuesta').innerHTML = resp;			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}

function verTodo(inventario){
	var accion = "verTodo";	
	buscar(accion,'','inventario',inventario,'','','');	
}

