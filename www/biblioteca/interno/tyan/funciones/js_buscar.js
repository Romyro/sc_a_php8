// JavaScript Document
String.prototype.trim = function() {
return this.replace(/^\s+|\s+$/g,"");
}
String.prototype.ltrim = function() {
return this.replace(/^\s+/g,"");
}
String.prototype.rtrim = function() {
return this.replace(/\s+$/g,"");
}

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

function Numero(numero){
   //Sacamos los posibles puntos
   var i;
   var nume;
   nume = "";
   for(i=0;i<numero.length;i++){
		  valor = numero.charAt(i);
		  if(valor!="." && valor!=""){nume=nume+valor;}
   }//endfor(i=0;i<numero.length;i++)
   numero = nume;
   //Verificar que sea un número
   if(isNaN(numero)){numero = false;}
   return (numero);   
}


function valBuscar_01(){
	if(document.form.obra){
		var obra = document.form.obra.value;
		obra = sacarAcentos(obra);
		//alert(obra);
		
	}else{ var obra="";}
	
	var autor = document.form.autor.value;
	//alert(autor);
	if(obra=="" && autor==""){
		//validar=false;
		alert("ERROR: Ingresar algún dato.");
		document.form.obra.focus();
		return;
	}else{
		XMLHttp = crearInstancia();
		if(XMLHttp){
		url="funciones/php_buscar.php?obra=" + obra + "&autor=" + autor + "&funcion=buscar01";
				
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBuscar01;
		XMLHttp.send(null)
		
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}
	}	
}

function eBuscar01(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		//document.getElementById("respuesta").innerHTML=resp;
		var vect = new Array();
		vect = resp.split("@");
		var valor = vect[0];
		var sql = vect[1];
		if(valor==0){
			var mensaje = "NO EXISTEN COINCIDENCIAS.";				
			alert(mensaje);
			if(document.form.obra){
				document.form.obra.value="";
				document.form.autor.value="";
			}
			document.form.sql.value="";
			if(document.form.obra){document.form.obra.focus();}
		}else{
			document.form.sql.value=sql;
			document.form.action="buscar01_resultado.php";
			document.form.submit();
		}
	}
}	

function valInventario(){
	var inventario = document.form.inventario.value;
	//var id_ejemplar = form.id_ejemplar.value;
	if(inventario==""){
		//validar=false;
		alert("ERROR: Ingresar Inventario.");
		document.form.inventario.focus();
		return;
	}else{
		var esNumero = Numero(inventario);
		if(esNumero==false){
			alert("ERROR: Ingresar un Número.");
			document.form.inventario.focus();
			return;
		}else{		
			XMLHttp = crearInstancia();
			if(XMLHttp){
			url="funciones/php_buscar.php?inventario=" + inventario + "&funcion=buscarInventario";
			//alert(url);
			
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eBuscarInventario;
			XMLHttp.send(null)
			}else{alert("ERROR de Conexión - No se puede crear la instancia");}
			
		}
	}	
}
function eBuscarInventario(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		
		var vect = new Array();
		vect = resp.split("@");
		var valor = vect[0];
		//alert("valor: "+valor);
		var id_ejemplar = vect[1];
		//alert("id_ejemplar: "+id_ejemplar+"-");
		var inventario = vect[2];
		//alert("inventario: " + inventario+"-");
		var estado = vect[3];
		estado = estado.trim();
		//alert("estado: "+ estado);
		
		if(valor==0){
			alert("ERROR: Inventario Inexistente.");
			document.form.inventario.focus();
			document.getElementById("respuesta").innerHTML="";
			return;
		}
		if(valor==1){//alert("Entró");
			
			if(estado=="prestado"){alert("EJEMPLAR PRESTADO");
				bPrestamos(inventario);
			}
			if(estado=="disponible"){				
				document.form.action='prestar_datos.php';
				document.form.submit();
			}
			if(estado=="de baja"){alert("EJEMPLAR DADO DE BAJA");
				bBajas(inventario);
			}
				
			
		}
	}
}	

function bPrestamos(inventario){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		url="funciones/php_buscar.php?inventario=" + inventario + "&funcion=bPrestamos";
		//alert(url);
		XMLHttp.open("POST", url, true);
		XMLHttp.onreadystatechange=eBPrestamos;
		XMLHttp.send(null);
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}
}

function eBPrestamos(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		document.getElementById("respuesta").innerHTML=resp;
		document.form.inventario.focus();
		
	}
	return;
		
}	

function bBajas(inventario){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		url="funciones/php_buscar.php?inventario=" + inventario + "&funcion=bBajas";
		//alert(url);
		XMLHttp.open("POST", url, true);
		XMLHttp.onreadystatechange=eBPrestamos;
		XMLHttp.send(null);
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}
}

function sacarAcentos(cadena){
	//alert("cadena: " + cadena);
	/*
	cadena = cadena.replace(((á|Á)*), 'a');
	cadena = cadena.replace(((é|É)*), 'e');
	cadena = cadena.replace(((í|Í)*), 'i');
	cadena = cadena.replace(((ó|Ó)*), 'o');
	cadena = cadena.replace(((ú|Ú)*), 'u');
	*/
	//alert(cadena);
	return cadena;
	
}