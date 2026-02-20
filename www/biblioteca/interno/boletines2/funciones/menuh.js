// JavaScript Document
function mhSeleccion(s){
	document.getElementById('esCargar').style.display = "none";
	document.getElementById('esTit').style.display = "none";
	o = document.getElementById('esListadoD');
	borraHijos(o);
	/*document.getElementById('derecha').style.display = "block";*/
	document.getElementById('izquierda').style.display = "block";
	document.getElementById('menuv').style.display = "block";
	document.getElementById('esDiario').style.display = "none";
	var o = document.getElementById('esListado');
	borraHijos(o);
	document.getElementById('esTit').innerHTML =""
	ocultarDivs();
	switch(s){		
		case "doc": 
			document.getElementById('tipo').innerHTML = "DOCTRINA"; 
			document.getElementById('tipoenmenu').innerHTML = "DOCTRINA"; break;
		case "fal": 
			document.getElementById('tipo').innerHTML = "FALLOS"; 
			document.getElementById('tipoenmenu').innerHTML = "FALLOS"; break;
		
		/*case "mza": 
			document.getElementById('tipo').innerHTML = "EXCLUSIVO MENDOZA"; 
			document.getElementById('tipoenmenu').innerHTML = "MENDOZA"; break;
			*/
		case "ver":
			document.getElementById('tipoenmenu').innerHTML = "";
			document.getElementById('tipo').innerHTML = "VISUALIZACI&Oacute;N";
			document.getElementById('esDiario').style.display = "block";
			document.getElementById('izquierda').style.display = "none";
			document.getElementById('derecha').style.display = "none";			
		break;
	}
}

