// JavaScript Document
// JavaScript Document
var fechab;
function buscaBol(id,fecha,accion){//alert(dia)
	var parametros = "funcion=buscaBol";
	parametros+= "&id=" + encodeURIComponent(id);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&accion=" + encodeURIComponent(accion); 
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "base/funciones/boletin.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			$('esListado').innerHTML = "";
			var resp = ajax.responseText; 
			if(resp==""){
				$('esFecha').innerHTML = "No existen boletines disponibles"; 
				return;
			}
			var r = resp.split("@@");	
			$('vmenu').innerHTML+= r[0];
			$('esListado').innerHTML = r[1];
			$('esFecha').innerHTML = "BOLET&Iacute;N DEL: " + r[2];
			
			if(fechab!=""){buscaBol("",fechab,"muestra"); }
			
		}//(ajax.readyState==4 && ajax.]status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}


function verDisponibles(){
	var parametros = "funcion=verDisponibles";
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "base/funciones/boletin.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			$('esListado').innerHTML = "";
			var resp = ajax.responseText; 
			if(resp==""){
				$('esFecha').innerHTML = "No existen boletines disponibles"; 
				return;
			}
		//	var r = resp.split("@@");	
		//	$('vmenu').innerHTML+= r[0];
			$('esListado').innerHTML = resp;
		//	$('esFecha').innerHTML = "BOLET&Iacute;N DEL: " + r[2];
		}//(ajax.readyState==4 && ajax.]status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}



/*
var Meses = ["Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"];
var Mes = ["Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic"];

var Tri = ["SC:Suprema Corte", "CC:Camara en lo Civil", "CF:Camara de Apelaciones de Familia", "CT:Camara del Trabajo", "TP:Tribunal Penal Colegiado", "JC:Juzgado en lo Civil", "GC:Tribunal de Gestion Asociado Civil", "JP:Juzgado de Paz", "GP:Gestion Judicial Asociada de Paz", "JT:Juzgado Tributario", "GT:Gestion Judicial Asociada Tributaria", "JF:Juzgado de Familia"];

function buscaBol(id,fecha,accion){//alert(dia)
	var parametros = "funcion=buscaBol"
	parametros+= "&id=" + encodeURIComponent(id);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&accion=" + encodeURIComponent(accion); 
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "base/funciones/boletin.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			$('esListado').innerHTML = "";
			var resp = ajax.responseText; 
			if(resp==""){
				$('esFecha').innerHTML = "No existen boletines disponibles"; 
				return;
			}
			var r = resp.split("@@");	
			$('vmenu').innerHTML+= r[0];
			$('esListado').innerHTML = r[1];
			$('esFecha').innerHTML = "BOLET&Iacute;N DEL: " + r[2];
		}//(ajax.readyState==4 && ajax.]status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}*/