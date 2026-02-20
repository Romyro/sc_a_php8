// JavaScript Document 
var mostrar = 10;

function buscarFS(){		
	$('esGif').style.display = "block";
	var parametros = "funcion=armarSql";
	var estado = $('estado').value;
	parametros+= "&estado=" + encodeURIComponent(estado);
	var camara = $('camaras').value;
	parametros+= "&camara=" + encodeURIComponent(camara); 
	var expediente = $('numero').value;	
	parametros+= "&numero=" + encodeURIComponent(expediente); 
	var mes = $('mes').value;	
	parametros+= "&mes=" + encodeURIComponent(mes); 
	var aaaa = $('aaaa').value;
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	//alert(parametros); //return;	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/index.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){	
			$('esGif').style.display = "none";
			var resp = ajax.responseText; //alert(resp); return;
			var r = resp.split("@@");			
			if(r[0]==0){
				$('encontrados').innerHTML = r[0];
				$('esSql').innerHTML = "";			
				alert("\nSin Coincidencias.\n");
				$('f1').action = "index.php";
				$('f1').submit();
			}
			if(r[0]>0){
				$('encontrados').innerHTML = r[0];
				$('esSql').innerHTML = r[1];
				armaListado(1); //1 se refiere a la primera página cuando hay más de diez registros 
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}


function armaListado(next_p){//next_p: pagina siguiente		
	//$('nextP').innerHTML = next_p
	$('esGif').style.display = "block";
	//mostrarSolo($('esListado'));
	var parametros = "funcion=buscar"; 
	parametros+= "&next_p=" + encodeURIComponent(next_p); 
	parametros+= "&mostrar=" + encodeURIComponent(mostrar); 
	var sql = $('esSql').innerHTML;
	parametros+= "&sql=" + encodeURIComponent(sql); 
	var encontrados = $('encontrados').innerHTML;
	parametros+= "&encontrados=" + encodeURIComponent(encontrados); 
	//alert("son: " + parametros); // return; 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/index.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			$('esGif').style.display = "none";
			var res = ajax.responseText;
			//alert(res); return;
			$('esListado').innerHTML = res;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;	
	}else{alert("No se pudo crear la instancia"); }  	
}

function mostrarFS(idF,idS){
	var parametros = "funcion=mostrarFS";
	parametros+= "&idF=" + encodeURIComponent(idF); 
	parametros+= "&idS=" + encodeURIComponent(idS); 
	//alert(parametros);
	borraHijos($('esListado'));
	//mostrarSolo("");
	ajax = crearInstancia();   
	if(ajax){ 
		$('esGif').style.display = "block";
		ajax.abort();
		var url = "funciones/index.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			//echo utf8_encode($can)."@@".utf8_encode($sql)."@@".utf8_encode($fs);
			var resp = ajax.responseText; //alert(resp); return;
			var r = resp.split("@@");			
			if(r[0]==0){
				$('encontrados').innerHTML = r[0];
				$('esSql').innerHTML = "";
			}
			if(r[0]==1){
				//if($('esFallo')){$('esFallo').style.display = "block"; }
				//if($('sonSumarios')){$('sonSumarios').style.display = "block"; }
				if($('encontrados')){$('encontrados').innerHTML = r[0]; }
				if($('esSql')){$('esSql').innerHTML = r[1]; }
				if($('esFS')){$('esFS').innerHTML = r[2]; }
				//if($('esFallo')){$('esFallo').innerHTML = r[2]; }
				//if($('losSumarios')){$('losSumarios').innerHTML = r[3]; }
				//$('sonDatosF').style.display = "none";
				//armaListado(1);
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}

function cancelarFS(){
	limpiarFS('sonDatosF'); //index.php
	borraHijos($('esFS'));	
	buscarFS();
}