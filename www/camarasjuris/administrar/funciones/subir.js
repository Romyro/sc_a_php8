// JavaScript Document
function subirFS(idF,idS){
	mostrarSolo("");
	$('esGif').style.display = "block";
	if(idF=="" || idS==""){alert("\nERROR: PARAMETROS DESCONOCIDOS.\n"); return; }
	var parametros = "funcion=subirFS&idF="+idF+"&idS="+idS;
	//alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){		
		ajax.abort();
		var url = "funciones/subir.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			if($('esFallo')){$('esFallo').style.display = "block"; }
			if($('sonSumarios')){$('sonSumarios').style.display = "block"; }
			var res = ajax.responseText;
			//alert(res); return;					
			//$estadoF."@@".$estadoS."@@".$actualizaCorF."@@".$actualizaCorS
			var msg = "";
			var r = res.split("@@");		
			mostrarFS(idF,idS);
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;	
	}else{alert("No se pudo crear la instancia"); }  	
}

function rechazarFS(idF,idS){	
	verRechazados(idF,idS,"0"); //return;
	mostrarSolo("");
	$('esGif').style.display = "block";
	if(idF=="" || idS==""){alert("\nERROR: PARAMETROS DESCONOCIDOS.\n"); return; }
	var parametros = "funcion=rechazarFS&idF="+idF+"&idS="+idS;	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/subir.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){	
			$('esGif').style.display = "none";
			if($('esFallo')){$('esFallo').style.display = "block"; }
			if($('sonSumarios')){$('sonSumarios').style.display = "block"; }
			var res = ajax.responseText;
			if($('esFallo') && $('sonSumarios')){mostrarFS(idF,idS); } 
			else{verRechazados(idF,idS,"1"); }
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;	
	}else{alert("No se pudo crear la instancia"); }  	
	
}