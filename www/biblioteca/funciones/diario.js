
function verBoletines(){
	var parametros = "funcion=verBoletines";
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/diario.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			var resp = ajax.responseText; //alert(resp); //return;
			resp = resp.trim();
			var r = resp.split("@@");	
			$('diario').innerHTML = r[0];	
			$('datos').innerHTML = r[1];
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	
}

function muestraDia(dia){
	document.getElementById('datos').style.display = "block";
	document.getElementById('ifr').style.display = "none";
	var parametros = "funcion=muestraDia";
	parametros+= "&dia=" + dia; //alert(parametros);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/diario.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){//$can."@@".$e			
			var resp = ajax.responseText; //alert(resp); //return;
			$('datos').innerHTML =resp;
//			resp = resp.trim();
//			var r = resp.split("@@");			
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	
}
