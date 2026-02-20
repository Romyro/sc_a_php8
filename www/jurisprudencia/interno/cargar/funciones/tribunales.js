// JavaScript Document
function esTribunal(tabla){
	//alert(tabla);
	switch(tabla){
		case "sc": tabla = "sc"; break;
		case "cci": tabla = "cc"; break;
		case "ccr": tabla = "cc"; break;
		case "tpm": tabla = "cc"; break;
		case "lab": tabla = "cc"; break;
		case "jco": tabla = "cc"; break;
		case "jci": tabla = "jc"; break; 
		default:
			alert("ERROR: Reiniciar el Navegador.\n");		
	}
	return tabla;
}

function cargaTribunal(trib){
	switch(trib){
		case "sc": 
			tr = "SUPREMA CORTE DE JUSTICIA"; 
			break;
		case "cci": 
			tr = "CÁMARAS EN LO CIVIL";
			//document.getElementById('lsc').style.background-color = "#ffffff";
			break;
		case "ccr": tr = "CÁMARAS EN LO CRIMINAL"; break;
		case "tpm": tr = "TRIBUNAL PENAL DE MENORES"; break;
		case "lab": tr = "CÁMARAS EN LO LABORAL"; break;
		case "jco": tr = "JUZGADOS CORRECCIONALES"; break;
		case "jci": tr = "JUZGADOS CIVILES"; break; 
		default:
			alert("ERROR: Reiniciar el Navegador.\n");		
	}
	document.getElementById('tribunal').innerHTML = tr;
	XMLHttp = crearInstancia();
	if(XMLHttp){		
		XMLHttp.onreadystatechange=eCargaTribunal;
		url = "funciones/tribunales.php?trib="+trib+"&funcion=listaTrib";
		XMLHttp.open('GET', url, true);
		XMLHttp.send(null);						
	}else{alert("ERROR: No se pudo crear la instancia.\n");}	
}

function eCargaTribunal(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = decodeURIComponent(resp);
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);
		if(resp!=""){
			document.getElementById('celSTrib').innerHTML = resp;
			//cargaMaterias();
		}else{alert("ERROR: Reiniciar el Navegador.\n");}
		
	}
	return;
}

function todosTribunales(){
	XMLHttp = crearInstancia();
	if(XMLHttp){		
		XMLHttp.onreadystatechange=eTodosTribunales;
		url = "funciones/tribunales.php?funcion=todosTribunales";
		XMLHttp.open('GET', url, true);
		XMLHttp.send(null);						
	}else{alert("ERROR: No se pudo crear la instancia.\n");}	
}

function eTodosTribunales(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);
		if(resp!=""){
			document.getElementById('celSTrib').innerHTML = resp;			
		}else{alert("ERROR: Reiniciar el Navegador.\n");}
	}
	return;
}

function cbiaTribunal(){
	document.getElementById('hId').value=document.getElementById('sTribunal').value;
	var id=document.getElementById('sTribunal').value;
	if(id!="0"){
		XMLHttp = crearInstancia();
		if(XMLHttp){		
			XMLHttp.onreadystatechange=eCbiaTribunal;
			url = "funciones/tribunales.php?id="+id+"&funcion=datoCompleto";
			XMLHttp.open('GET', url, true);
			XMLHttp.send(null);						
		}else{alert("ERROR: No se pudo crear la instancia.\n");}		
	}else{
		document.getElementById('hJuzgado').value= "";
		document.getElementById('hSala').value= "";
		document.getElementById('hCircunscripcion').value= "";
		document.getElementById('hBreve').value= "";
		document.getElementById('hTipTrib').value= "";
	}
}

function eCbiaTribunal(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, "");
		var re = resp.split("@");
		//$juzgado."@".$sala."@".$circunscripcion."@".$breve."@".$tipTrib."@".$tabla;
		//alert("resp:\n" + resp);
		if(resp!=""){
			document.getElementById('hJuzgado').value= re[0];
			document.getElementById('hSala').value= re[1];
			document.getElementById('hCircunscripcion').value= re[2];
			document.getElementById('hBreve').value= re[3];
			document.getElementById('hTipTrib').value= re[4];
			//document.getElementById('hTabla').value= re[5];			
		}else{
			document.getElementById('hJuzgado').value= "";
			document.getElementById('hSala').value= "";
			document.getElementById('hCircunscripcion').value= "";
			document.getElementById('hBreve').value= "";
			document.getElementById('hTipTrib').value= "";
			//document.getElementById('hTabla').value= "";		
			alert("ERROR: Reiniciar el Navegador.\n");
		}
	}
	return;
}