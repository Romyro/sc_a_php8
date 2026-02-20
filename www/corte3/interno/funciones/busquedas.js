// JavaScript Document
function buscarExpte(e){
	e = e.trim();
	var parametros = "funcion=buscaFS";
	parametros+= "&numero=" + encodeURIComponent(e);
	var tribunal= document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR GRAVE: no existe tribunal.\n"); return;	}
	else{parametros+= "&tribunal=" + encodeURIComponent(tribunal); }
	var fecha = document.getElementById('fecha').value;
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	//alert(parametros); //return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@");
			if(r[0]!=""){
				document.getElementById('sonDatosF').style.display = "none";
				document.getElementById('esFallo').style.display = "block";
				document.getElementById('sonSumarios').style.display = "block";
				document.getElementById('elFallo').innerHTML = r[0];
				posicion();
				document.getElementById('losSumarios').innerHTML = r[1];
			}else{
				var f = document.getElementById('fecha').value;
				if(f==""){document.getElementById('fecha').focus(); }
				else{
					document.getElementById('caratula').focus();
					return true; 
				}
			}			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}


function buscartodos(){
	var parametros = "funcion=buscaFS";	
	var mes =  $('mes').value;
	parametros+= "&mes=" + mes; alert(parametros);
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@");
			if(r[0]!=""){
				document.getElementById('sonDatosF').style.display = "none";
				document.getElementById('esFallo').style.display = "block";
				document.getElementById('sonSumarios').style.display = "block";
				document.getElementById('elFallo').innerHTML = r[0];
				posicion();
				document.getElementById('losSumarios').innerHTML = r[1];
			}else{
				var f = document.getElementById('fecha').value;
				if(f==""){document.getElementById('fecha').focus(); }
				else{
					document.getElementById('caratula').focus();
					return true; 
				}
			}			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}