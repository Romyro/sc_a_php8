// UNIDADES
/*
function buscarUn(inv,ubi,aut,tit,accion){//buscar Unidad
	var parametros = "funcion=buscarUn";
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	//parametros+= "&ubicacion=" + encodeURIComponent(ubi); 
	parametros+= "&autor=" + encodeURIComponent(aut); 
	parametros+= "&titulo=" + encodeURIComponent(tit); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/unidades.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; alert(resp); return;
			
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}
/**/

/*
function validaUn(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; 
	if( tecla==13){
		var inv = $('inventario').value;
		//var ubi = $('ubicacion').value;
		var ubi="";
		if(inv!=""){
			var accion = "verEstado";
			buscarUn(inv,ubi,"","",accion);		
		}else{return; }
	}
}
*/


// USUARIOS
/*
function buscarUs(idUs,ape,nom,dni,accion){//buscar Usuario
	var parametros = "funcion=buscarUs";
	parametros+= "&id_usuario=" + encodeURIComponent(idUs); 	
	parametros+= "&apellido=" + encodeURIComponent(ape); 
	parametros+= "&nombre=" + encodeURIComponent(nom); 
	parametros+= "&dni=" + encodeURIComponent(dni); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/usuarios.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$('buscando').style.display = "none";
			var resp = ajax.responseText;
			$('esRespuesta').innerHTML = resp;
			//listarDevolver
						
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}
*/

// PRESTAMOS



function buscarPr(idPr,idUs,fec,inv,accion){
	//var m = "idPr= " + idPr + "\n";
	//m+= "idUs= " + idUs + "\n";
	//m+= "fec= " + fec + "\n";
	//m+= "inv= " + inv + "\n";
	//m+= "accion= " + accion + "\n";
	//alert(m); return;	
	//$('buscando').style.display = "block";	
	//$('esRespuesta').innerHTML = "";
	var parametros = "funcion=buscarPr";	
	parametros+= "&id_prestamo=" + encodeURIComponent(idPr); 
	parametros+= "&id_usuario=" + encodeURIComponent(idUs); 
	parametros+= "&fecha=" + encodeURIComponent(fec); 
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('buscando').style.display = "none";
			var resp = ajax.responseText; //alert(resp); // return;			
			var r = resp.replace(/\n/ig,"");	
			if(r==""){r="Sin Coincidencias"; }
			if(accion=="todos"){$('todos').innerHTML = r; }
			else{
				$('esRespuesta').innerHTML = r; 
			}//return;
			if(accion=="listarUs"){
			}//(accion=="listarUs")
			//var r = resp.split("@@");			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}//buscar Prestados
