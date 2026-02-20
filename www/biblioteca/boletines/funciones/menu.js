// JavaScript Document

function armaTopTabs(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=armaTopTabs";
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eArmaTopsTabs;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}


function eArmaTopsTabs(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;					
		document.getElementById("toptabs").innerHTML = resp;		
		//menuAntes("0");
	}
}


/*
function menuAntes(n){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=menuAntes&n="+n;
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eMenuAntes;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}	
}

function eMenuAntes(){
	if(XMLHttp.readyState==4){
		if(XMLHttp.status==200){
			resp = XMLHttp.responseText;		
			document.getElementById("bolAntes").innerHTML = resp;			
		}
	}
}
	
function cbiaDia(fecha){
	document.getElementById('hFecha').value = fecha;
	verDia();	
}
*/