// JavaScript Document

function verFal(){
	var fecha = document.getElementById('fecha').value; 
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/fallos.php?funcion=verFal&fecha="+fecha;
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eVerFal;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}
}

function eVerFal(){
	if(XMLHttp.readyState==4){
		if(XMLHttp.status==200){
			ve('espera','n','0');
			resp = XMLHttp.responseText;		
			re = resp.replace(/\n/g, "");
			document.getElementById('sonFallos').innerHTML = "";
			if(re!="0"){
				var tit = '<span style="font-weight:bold;text-decoration:underline;font-size:130%;">'
				tit += 'JURISPRUDENCIA</span><br><br>';
				document.getElementById('sonFallos').innerHTML = tit+re;
			}
		}
	}
	return;
}

function abrirFal(id){
	 var URL = "fallo.php?id=" + id;
	 //guardo la referencia de la ventana para poder utilizarla luego
	 ventana_secundaria = window.open(URL,"miventana","menubar=yes,directories=yes,location=yes,status=yes,toolbar=yes,scrollbars=yes,resizable=yes")
}

function buscaFal(id){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/fallos.php?funcion=buscaFal&id="+id;
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscaFal;
		XMLHttp.send(null);
	}else{alert("No se pudo crear la instancia");}	
}

function eBuscaFal(){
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