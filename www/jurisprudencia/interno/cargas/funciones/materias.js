// JavaScript Document


function cargaMaterias(){
	XMLHttp = crearInstancia();
	if(XMLHttp){		
		XMLHttp.onreadystatechange=eCargaMaterias;
		url = "funciones/materias.php?funcion=listaMaterias";
		XMLHttp.open('GET', url, true);
		XMLHttp.send(null);						
	}else{alert("ERROR: No se pudo crear la instancia.\n");}	
}

function eCargaMaterias(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);
		if(resp!=""){
			document.getElementById('celSMat').innerHTML = resp;
//			document.getElementById('botBusca').style.visibility = true;
//			document.getElementById('botBorra').style.visibility = true;
		}else{alert("ERROR: Reiniciar el Navegador.\n");}
		//cargaNormas();
	}
	return;
}
