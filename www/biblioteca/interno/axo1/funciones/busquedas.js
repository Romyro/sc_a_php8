
/*
function buscarUn(inv,ubi,aut,tit,accion){//buscar Unidad
	borraHijos($('esRespuesta'));
	$('buscando').style.display = "block";
	var parametros = "funcion=buscarUn";
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	parametros+= "&ubicacion=" + encodeURIComponent(ubi); 
	parametros+= "&autor=" + encodeURIComponent(aut); 
	parametros+= "&titulo=" + encodeURIComponent(tit); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busquedas.php";
		//if(accion=="listar"){var url = "funciones/unidades.php";}
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('buscando').style.display = "none";
			var resp = ajax.responseText; //alert(resp); // return;
			var r = resp.replace(/\n/ig,"");				
			if(r==""){r = "Sin Coincidencias"; }
			else{
				if(r==0){r="La Unidad NO existe"; }
				else{r=resp; }
			}
				
			
			if(accion=="verEstado" || accion=="habilitaDev"){
				$('esRespuesta').innerHTML = r;
			}
						
			if(accion=="paraDevolver"){
				var r = resp.replace(/\n/ig,"");	
				if(r==""){resp="Ejemplar No Prestado.\n"; }
				$('esRespuesta').innerHTML = resp;
			}
			
			if(accion=="paraPrestar" && r!=""){
				$('esRespuesta').innerHTML = '<div class="listado">'+r+'</div>'; //return;			
				var As = $('esRespuesta').getElementsByTagName("a");
				var lA = As.length;
				$('esRespuesta').innerHTML = '<span class="registros"><label>REGISTROS: ' + lA +  '</label></span>' + $('esRespuesta').innerHTML;
				if(lA>0){
					for(var i=0;i<lA;i++){
						var aa = As[i].id;
						if(aa!=""){
							var inve = aa.slice(1);
							var ee = "e"+inve;
							if($(ee)){	
								$(aa).innerHTML = "<label>Seleccionado</label>";
							}
						}
					}
				}
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}

function buscarUs(idUs,ape,nom,dni,accion){//buscar Usuario
	$('buscando').style.display = "block";
	$('esRespuesta').innerHTML = "";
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
		var url = "funciones/busquedas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('buscando').style.display = "none";
			var resp = ajax.responseText; //alert(resp); // return;
			var r = resp.replace(/\n/ig,"");	
			if(r=="" && (accion=="neoA" || accion=="neoD")){
				borraHijos($('esRespuesta')); return;
			}
			if(r==""){r = "Sin Coincidencias"; }
			else{r=resp; }
			$('esRespuesta').innerHTML = r; //return;
			if(accion=="paraPrestar"){
			}//(accion=="listarUs")
			//var r = resp.split("@@");			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}


function buscarPr(idPr,idUs,fec,inv,accion){
	//var m = "idPr= " + idPr + "\n";
	//m+= "idUs= " + idUs + "\n";
	//m+= "fec= " + fec + "\n";
	//m+= "inv= " + inv + "\n";
	//m+= "accion= " + accion + "\n";
	//alert(m); return;	
	$('buscando').style.display = "block";	
	$('esRespuesta').innerHTML = "";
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

function buscarHis(idHi,idUs,inv,accion){
	var parametros = "funcion=buscarHis";
	parametros+= "&id_historico=" + encodeURIComponent(idHi); 
	parametros+= "&id_usuario=" + encodeURIComponent(idUs); 	
	parametros+= "&inventario=" + encodeURIComponent(inv); 
	parametros+= "&accion=" + encodeURIComponent(accion);
	$('buscando').style.display = "block";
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
			if(r==""){r = "Sin Coincidencias"; }
			else{r=resp; }
			$('esRespuesta').innerHTML = r; //return;			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}



function buscarRango(ini,fin,accion){
	$('buscando').style.display = "block";	
	$('esRespuesta').innerHTML = "";
	var parametros = "funcion=buscarRango";	
	parametros+= "&ini=" + encodeURIComponent(ini); 
	parametros+= "&fin=" + encodeURIComponent(fin); 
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
			$('esRespuesta').innerHTML = r; 
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}


*/