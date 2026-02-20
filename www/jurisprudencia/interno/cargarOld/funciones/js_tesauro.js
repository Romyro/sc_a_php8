//--MAXIMIZAR NAVEGADOR
window.resizeTo(screen.availWidth, screen.availHeight);
window.moveTo(0,0); 

//--CREAR INSTANCIA AJAX
var patronNumero =/^(0|[1-9][0-9]*)$/;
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


function validaVoz(){
	var voz = document.getElementById('tVoz').value;
	var sBusqueda = document.getElementById('sBusqueda').value;
	if(sBusqueda!="0"){
		if(voz!=""){
			buscaVoz(sBusqueda, voz);
		}else{
			alert("ERROR: Ingresar Voz.\n");
			document.getElementById('tVoz').focus();
			return;
		}
	}else{
		alert("ERROR: Seleccionar Método de Búsqueda.\n");
		document.getElementById('sBusqueda').focus();
		return;
	}
}

function buscaVoz(sBusqueda, voz){
	//alert(sBusqueda);
	//alert(voz);
	XMLHttp = crearInstancia();	
	if(XMLHttp){
		var parametros = "busqueda=" + sBusqueda;
		parametros = parametros + "&voz=" + voz;		
		//alert(parametros);
		XMLHttp.onreadystatechange=eBuscaVoz;
		url = "funciones/buscaTesauro.php";
		XMLHttp.open('POST', url, true);
		XMLHttp.send(parametros);			
	}	
}

function eBuscaVoz(){
	if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){		
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, '');
		//alert(resp);
		//$valor."@".$voz."@".$encontrado;
		var re = resp.split("@");
		var error = re[0];//1 sin error, 0 con error
		if(error==0){
			alert("ERROR: Al ejecutar la consulta.\nInténtelo más tarde.\n");
			return;
		}
		if(error==1){
			var voz = re[1];
			document.getElementById('tVoz').value = voz;
			var resultado = re[2];
			if(resultado==0){
				alert("No Existen Coincidencias.\n");
				document.getElementById('tVoz').focus();
				return;
			}else{
				document.getElementById('tesauro').innerHTML=resultado;
			}
		}		
	}	
}

function buscaSeleccion(voz){
	//alert(voz);
	//document.getElementById('tVoz').value = voz;
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/buscaTesauro.php?voz="+voz+"&funcion=busTesauro";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBusTesauro;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eBusTesauro(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);		
		//var re = resp.split("@");
		//var dId = re[0];
		document.getElementById('tesauro').innerHTML=resp;
	}
}


function terminoElegido(voz){
	alert("Elegido: " + voz);
	var elegido = document.getElementById('elegido').innerHTML;
	if(elegido==""){elegido = voz;}
	else{elegido = elegido + "-" + voz;}
	document.getElementById('elegido').innerHTML = elegido;
}