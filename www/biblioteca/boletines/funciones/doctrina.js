// JavaScript Document
function verDoc(){
	var fecha = document.getElementById('fecha').value;
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/doctrina.php?funcion=verDoc&fecha="+fecha;
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eVerDoc;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}

function eVerDoc(){
	if(XMLHttp.readyState==4){
		if(XMLHttp.status==200){
			ve('espera','n','0');
			resp = XMLHttp.responseText;		
			re = resp.replace(/\n/g, "");
			//alert(re);
			document.getElementById('sonDoctrinas').innerHTML = "";
			if(re!="0"){
				var tit = '<span style="font-weight:bold;text-decoration:underline;font-size:130%;">'
				tit += 'DOCTRINA</span><br><br>';
				document.getElementById('sonDoctrinas').innerHTML = tit+re;
				
			}
			//setTimeout('verFal()',500);
		}
	}
	//return;
}

function abrirDoc(id){
	// if(ventana_secundaria){ventana_secundaria.close();}
	 var URL = "doctrina.php?id=" + id;
	 //guardo la referencia de la ventana para poder utilizarla luego
	 ventana_secundaria = window.open(URL,"miventana","menubar=yes,directories=yes,location=yes,status=yes,toolbar=yes,scrollbars=yes,resizable=yes")
}

function buscaDoc(id){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/doctrina.php?funcion=buscaDoc&id="+id;
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscaDoc;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}	
}

function eBuscaDoc(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		re = resp.replace(/\n/g, "");
		re = re.split("@");
		var datos = re[0];
		var texto = re[1];
		document.getElementById('sonDatos').innerHTML = datos;
		document.getElementById('esTexto').innerHTML = texto;
	}
}
