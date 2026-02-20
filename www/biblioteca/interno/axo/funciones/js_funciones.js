// JavaScript Document
function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}

function valGrabAutor(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var apellido = document.form.apellido.value;
		var nombre = document.form.nombre.value;		
		url="funciones/php_funciones.php?apellido=" + apellido + "&nombre=" + nombre + "&funcion=grabar";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=estado
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}
	
}


function valModAutor(){	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var apellido = document.form.apellido.value;
		url="funciones/php_funciones.php?apellido=" + apellido + "&funcion=modificar";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=estado;
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}
}
	
function valBuscarAutor(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var identificador = document.form.identificador.value;
		var apellido = document.form.apellido.value;
		var nombre = document.form.nombre.value;
		
		url="funciones/php_funciones.php?identificador=" + identificador +"&apellido=" + apellido + "&nombre=" + nombre + "&funcion=buscarAutor";
		//alert(url);		
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=estado;
		XMLHttp.send(null)		
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}	
}

function estado(){
	var respuesta;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		document.getElementById("respuesta").innerHTML=resp;
	}
}
