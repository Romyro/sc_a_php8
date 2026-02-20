function filtros(){
	var parametros = "funcion=filtros"; 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/listado.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); // return;
			//var r = resp.split("@@");
			$('esListado').innerHTML = resp;
			listar();
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
	
	
}

function listar(){	
	var tipo = $('tipo').value;
	var aaaa = $('aaaa').value;
	var mes = $('mes').value;
	var editorial = $('editorial').value;	
	var inventario = $('inventario').value;	
	var titulo = $('titulo').value;	
	var autor = $('autor').value;		
	$('menuD').style.display = "none";
	$('esListado').innerHTML = "<br>Buscando...";
	
	
	
	
	
	var parametros = "funcion=listar"; 
	parametros+= "&tipo=" + encodeURIComponent(tipo); 
	parametros+= "&aaaa=" + encodeURIComponent(aaaa); 
	parametros+= "&mes=" + encodeURIComponent(mes); 
	parametros+= "&editorial=" + encodeURIComponent(editorial); 	
	parametros+= "&inventario=" + encodeURIComponent(inventario); 
	parametros+= "&titulo=" + encodeURIComponent(titulo); 
	parametros+= "&autor=" + encodeURIComponent(autor); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/listado.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); // return;
			//var r = resp.split("@@");
			//$('menuD').style.display = "block";
			$('esListado').innerHTML = resp;
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
	
}


function destacaSelect(){
	var S = $('sonFiltros').getElementsByTagName("select");
	var i=0;
	for(i=0;i<S.length;i++){
		//var v = S[i].value; alert(v);
		if(S[i].value!="T"){S[i].style.color="red"; }
		else{S[i].style.color="#000000"; }
	}
}