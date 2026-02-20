// JavaScript Document
//MENU - IZQUIERDA
function menu(){
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/menu.php";	
		ajax.open("GET",url,true);			
		ajax.onreadystatechange=eMenu;			
		ajax.send(null);		
	}else{alert("No se pudo crear la instancia");}
}

function eMenu() { 
 if (ajax.readyState==4) { 
 	resp = ajax.responseText;
	resp = resp.replace(/\n/g, "");
	resp = resp.replace(/\r/g, "");
   	document.getElementById("izquierda").innerHTML = resp;
 } 
} 