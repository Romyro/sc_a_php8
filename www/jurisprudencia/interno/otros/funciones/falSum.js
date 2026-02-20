// JavaScript Document
function busFaSu(){
	var parametros = "funcion=busFaSu";
	var circ = document.getElementById('circ').value;
	if(circ==""){alert("ERROR: circunscripción sin consignar");}
	else{parametros+="&circunscripcion=" + encodeURIComponent(circ);}
	
	var breve = document.getElementById('breve').value;
	if(breve==""){alert("ERROR: instancia sin consignar");}
	else{parametros+="&instancia=" + encodeURIComponent(breve);}
	
	var accionF = document.getElementById('accionF').value;
	if(accionF!=""){parametros+="&accionF=" + encodeURIComponent(accionF);}
	var accionS = document.getElementById('accionS').value;
	if(accionS!=""){parametros+="&accionS=" + encodeURIComponent(accionS); }
	if(numero!=""){parametros+="&expediente=" + encodeURIComponent(numero);}
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/falSum.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBusFaSu;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBusFaSu(){
	if(ajax.readyState==1){
		//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText; alert(resp);
			var re = resp.replace(/\n/g, "");
			var re = re.replace(/\r/g, "");
			re = re.split("@@");
		}
	}
}