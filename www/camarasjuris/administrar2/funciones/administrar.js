function listarFS(aaaa,tribunal,columna,metodo){	//columbna indica por cuál campo ordena, metodo es Ascendente o Descendente
	var parametros = "funcion=listarFS";
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	parametros+= "&columna=" + encodeURIComponent(columna);
	parametros+= "&metodo=" + encodeURIComponent(metodo);
	parametros+= "&tribunal=" + encodeURIComponent(tribunal);
//	alert(parametros); //return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/administrar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			//$('esEspere').style.display = "none";		
			var resp = ajax.responseText; //alert(resp); //return;
			var r = resp.split("@@");
			$('encontrados').innerHTML = "Coincidencias: " + r[0];
			$('laLista').innerHTML = r[1]; 
			//return;
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}

function buscarFS(idF,fecha,numero,caratula,idS,materia,voces,sumario,tribunal,accion){	
	//$('esEspere').style.display = "block";
	//if(accion!="editaF"){borraHijos($('sonAnteriores')); }
	var parametros = "funcion=buscarFS";
	parametros+= "&id_F=" + encodeURIComponent(idF);	
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&numero=" + encodeURIComponent(numero);
	parametros+= "&caratula=" + encodeURIComponent(caratula);
	parametros+= "&id_S=" + encodeURIComponent(idS);
	parametros+= "&materia=" + encodeURIComponent(materia);
	parametros+= "&voces=" + encodeURIComponent(voces);
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	parametros+= "&tribunal=" + encodeURIComponent(tribunal);
	parametros+= "&accion=" + encodeURIComponent(accion);
	//alert(parametros); //return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/administrar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			if(accion=="mostrarFS"){
				borraHijos($('laLista'));
				borraHijos($('encontrados'));
				$('esMostrar').innerHTML = resp;
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
	
}