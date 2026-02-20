// JavaScript Document
function buscarSumario(){
	//Busca Sumarios de UN fallo según el id de tabla fallos
	var tabla = document.getElementById('hTabla').value;
	//var id = document.getElementById('hId').value;
	var fallo = document.getElementById('hFallo').value;
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/sumarios.php?fallo="+fallo+"&tabla="+tabla+"&funcion=buscaSumario";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscaSumario;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}
	
function eBuscaSumario(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		document.getElementById('esSumario').innerHTML = resp;
	}
}

function nuevoSumario(){
	document.form.action = "sumarioNuevo.php";
	document.form.submit();
}

function idemSumario(){
}

function validarSum(){
	var tabla = document.getElementById('hTabla').value;
	var id = document.getElementById('hId').value;
	var fallo = document.getElementById('hFallo').value;
	var materia = document.getElementById('sMateria').value; //obligatorio
	var tesauro  = document.getElementById('txtTesauro').value; //obligatorio
	var voces = document.getElementById('txtVoces').value; 
	var texto = document.getElementById('txtTexto').value; //obligatorio
	
	if(materia==0){
		alert("ERROR: Seleccionar Materia.\n");
		document.getElementById('sMateria').focus();
		return;
	}else{
		if(tesauro==""){
			alert("ERROR: Agregar Voces del Teshauro.\n");			
			return;			
		}else{
			if(texto==""){
				alert("ERROR: Ingresar Texto del Sumario.\n");
				document.getElementById('txtTexto').focus();
				return;				
			}else{
				var parametros = "tabla=" + tabla;
				parametros += "&id=" + id;
				parametros += "&fallo=" + fallo;
				parametros += "&materia=" + materia;
				parametros += "&tesauro=" + tesauro;
				parametros += "&texto=" + texto;					
				grabaSum(parametros);
			}
		}
	}	
}

function grabaSum(parametros){				
	parametros += "&funcion=grabaSum";
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumarios.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaSum;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		re = re.replace(/\n/g, "");
		//alert("resp:\n" + resp);
		var re = re.split("@");
		var valor = re[0];
		var mensaje = re[1];
		if(valor="1"){
			alert("GRABACION EXITOSA.\n");
			document.f1.action = "existefallo.php";
			document.f1.submit();
		}else{
			alert(mensaje);
//			document.getElementById('query').value ="";
		}	
	}
}

function buscaIdem(){
	var idem = document.getElementById('txtIdem').value;
	var tabla = document.getElementById('hTabla').value;
	if(idem==""){
		alert("ERROR: Ingresar Número de Sumario.\n");
		document.getElementById('txtIdem').focus();
		return;
	}else{		
		XMLHttp = crearInstancia();
		if(XMLHttp){
			var url = "funciones/sumarios.php?idem="+idem+"&tabla="+tabla+"&funcion=buscaIdem";		
			XMLHttp.open("GET",url,true);
			XMLHttp.onreadystatechange=eBuscaSumario;
			XMLHttp.send(null);		
		}else{alert("No se pudo crear la instancia");}		
	}
}

function eBuscaIdem(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		alert(resp);
		//document.getElementById('esSumario').innerHTML = resp;
	}
}


function muestraTes(){
	document.getElementById('esTesauro').style.visibility = 'visible';
	document.getElementById('esTesauro').style.display = 'block';
	document.getElementById('botTesauro').style.visibility = 'hidden'
	var elegido = document.getElementById('txtTesauro').value;
}

function ocultaTes(){
	document.getElementById('esTesauro').style.visibility = 'hidden';
	document.getElementById('esTesauro').style.display = 'none';
	document.getElementById('botTesauro').style.visibility = 'visible'
}