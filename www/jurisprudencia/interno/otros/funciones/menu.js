// JavaScript Document
day = new Date();
//miVisit = day.getTime();
//-- ARMAR MENU
function menu(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/menu.php?funcion=menu";
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eMenu;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}


function eMenu(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;			
		document.getElementById("esMenu").innerHTML = resp;
	}
}

function irModF(id_fallo){
	document.getElementById('id_fallo').value = id_fallo;
	document.getElementById('f1').action = "datosFal.php";
	document.getElementById('f1').submit();
}

function irF(a){ //alert(a);	
	//document.getElementById('accionF').value = a;
	document.getElementById('accionF').value = a;
	//alert(a);
	switch(a){		
		case "cargar":
			document.getElementById('f1').action = "datosFal.php";
			document.getElementById('f1').submit();
		break;
		case "modificar":
			document.getElementById('f1').action = "buscaFal.php";
			document.getElementById('f1').submit();
		break;		
		case "eliminar": 
			document.getElementById('f1').action = "buscaFal.php";
			document.getElementById('f1').submit();
//			eliminaF()//fallos.js
		break;
	}
}
