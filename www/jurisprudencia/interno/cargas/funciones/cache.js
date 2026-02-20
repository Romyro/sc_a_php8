// JavaScript Document
function borraCache(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/cache.php";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBorraCache;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}

function eBorraCache(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		//if(resp==1)
		//document.getElementById('esSumario').innerHTML = resp;
	}
}
