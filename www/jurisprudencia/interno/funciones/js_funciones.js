//--CREAR INSTANCIA AJAX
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

function cambiarLibro(){
	var libro = document.getElementById('sFallo').value;
	var ubica;	
	switch(libro){
		case "0": ubica = "";			
		break;
		case "1": ubica = "Libro de Autos";
		break;
		case "2": ubica = "Libro de Sentencias";
		break;
		case "3": ubica = "Libro de Sentencias";
		break;
		case "4": ubica = "Libro de Sentencias";
		break;			
	}	
	document.getElementById('lLibre').innerHTML= ubica;
	//return;
}

function validarFallo(bd){
	var patronNumero =/^(0|[1-9][0-9]*)$/;
	
	if(bd=="sc"){
		var sSala = document.getElementById('sSala').value;
		if(sSala==0){
			alert("ERROR: Seleccionar Sala.\n");
			document.getElementById('sSala').focus();
			return;		
		}
	}
	
	var sFallo = document.getElementById('sFallo').value;
	if(sFallo==0){
		alert("ERROR: Seleccionar Tipo de Fallo.\n");
		document.getElementById('sFallo').focus();
		return;		 
	}	
	
	var tFecha = document.getElementById('tFecha').value;
	if(tFecha==""){
		alert("ERROR: Ingresar Fecha.\n");
		document.getElementById('bLanzador').focus();
		return;		 
	}	
		
	var tExpediente = document.getElementById('tExpediente').value;
	if(tExpediente==""){
		alert("ERROR: Ingresar Expediente.\n");
		document.getElementById('tExpediente').focus();
		return;		 
	}else{
		var esNumero = patronNumero.test(tExpediente);	
		if(tExpediente !="" && esNumero==false){
			alert("ERROR: Expediente Es Un Número Sin Puntos.\n");
			document.getElementById('tExpediente').focus();
			return;
		}
	}	
		
	var tActor = document.getElementById('tActor').value;
	if(tActor==""){
		alert("ERROR: Ingresar Actor.\n");
		document.getElementById('tActor').focus();
		return;		
	}
	
	var tDemandado = document.getElementById('tDemandado').value;
	var tObjeto = document.getElementById('tObjeto').value;
	var tMagistrados = document.getElementById('tMagistrados').value;
	if(tMagistrados==""){
		alert("ERROR: Ingresar Magistrados.\n");
		document.getElementById('tMagistrados').focus();
		return;		
	}
		
	var tLibro = document.getElementById('tLibro').value;
	if(tLibro==""){
		alert("ERROR: Ingresar Libro.\n");
		document.getElementById('tLibro').focus();
		return;		
	}else{
		var esNumero = patronNumero.test(tLibro);	
		if(tLibro !="" && esNumero==false){
			alert("ERROR: Libro Es Un Número Sin Puntos.\n");
			document.getElementById('tLibro').focus();
			return;
		}
	}	
	var tFojas = document.getElementById('tFojas').value;
	if(tFojas==""){
		alert("ERROR: Ingresar Fojas.\n");
		document.getElementById('tFojas').focus();
		return;		
	}else{
		var esNumero = patronNumero.test(tFojas);	
		if(tFojas !="" && esNumero==false){
			alert("ERROR: Fojas Es Un Número Sin Puntos.\n");
			document.getElementById('tFojas').focus();
			return;
		}
	}	
	
	if(sSala==0 && sFallo==0 && tFecha=="" && tExpediente=="" && tActor=="" && tMagistrados=="" && tLibro=="" && tFojas==""){
		alert("ERROR: Ingresar Datos Del Fallo.\n");
		document.getElementById('sSala').focus();
		return;		
	}else{
		XMLHttp = crearInstancia();
		if(XMLHttp){
			var parametros = "sSala=" + sSala;
			parametros = parametros + "&sFallo=" + sFallo ;
			parametros = parametros + "&tFecha=" + tFecha;
			parametros = parametros + "&tExpediente=" + tExpediente;
			parametros = parametros + "&tActor=" + tActor;
			parametros = parametros + "&tDemandado=" + tDemandado;
			parametros = parametros + "&tObjeto=" + tObjeto;
			parametros = parametros + "&tMagistrados=" + tMagistrados;
			parametros = parametros + "&tLibro=" + tLibro;
			parametros = parametros + "&tFojas=" + tFojas;
			parametros = parametros + "&tBd=" + bd;
			XMLHttp.onreadystatechange=eGrabFallo;
			url = "funciones/grabFallo.php";
			XMLHttp.open('POST', url, true);
			XMLHttp.send(parametros);		
		}else{alert("No se pudo crear la instancia");}	
	}	
}

function eGrabFallo() {
    if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}

	if (XMLHttp.readyState == 4){
		resp = XMLHttp.responseText;
		//alert("resp: "+ resp);		
		var respuesta="";
		var re = resp.split("@");
		var valor = re[0];		
		var mensaje = re[1];
		alert(mensaje);
		if(valor==1){
			document.getElementById('sSala').value = "0";
			document.getElementById('sFallo').value = "0";
			document.getElementById('tFecha').value = "";
			document.getElementById('tExpediente').value = "";
			document.getElementById('tActor').value = "";
			document.getElementById('tDemandado').value = "";
			document.getElementById('tObjeto').value = "";
			document.getElementById('tMagistrados').value = "";
			document.getElementById('tLibro').value = "";
			document.getElementById('tFojas').value = "";			
		}		
	}
}