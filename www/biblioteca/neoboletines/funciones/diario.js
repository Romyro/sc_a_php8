// JavaScript Document
function disponibles(){	
	ve('espera','s','b');
	var parametros = "funcion=disponibles";
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/diario.php?funcion=disponibles";	
		ajax.onreadystatechange=eDisponibles;			
		ajax.open("GET",url,true);		
		ajax.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eDisponibles(){
	if(ajax.readyState==4){		
		if(ajax.status==200){			
			resp = ajax.responseText;		
			re = resp.replace(/\n/g, "");
			re = re.split("@@");
			var antes = re[0];
			var ultimo = re[1];
			var primero = re[2];
			if(antes!=""){
				document.getElementById("hay").value = "1";
			}else{
				document.getElementById("hay").value = "0";
				$antes = "NO EXISTEN BOLETINES DISPONIBLES";
				$ultimo = "";
				ve('espera','n','0');
			}
			document.getElementById("bolAntes").innerHTML = antes;	
			document.getElementById("ultimo").value = ultimo;	
			document.getElementById("primero").value = primero;
			busca();
		}
	}
}

function busca(){
	ve('espera','s','b');
	var h = document.getElementById('hay').value;	
	if(h=="1"){
		var f = document.getElementById('fecha').value;
		if(f==""){
			document.getElementById('fecha').value = document.getElementById('ultimo').value;
			verFecha();
			setTimeout('verDoc()',100);
			setTimeout('verFal()',2000);
		}else{
			//Verificar que la fecha este en el rango disponible
			var parametros = "funcion=disponibles";
			ajax = crearInstancia();	
			if(ajax){
				ajax.abort();
				var p = document.getElementById('primero').value;
				
				var u = document.getElementById('ultimo').value;
				var url = "funciones/diario.php?funcion=rango&fecha=" + f + "&primero=" + p + "&ultimo=" + u;
				ajax.onreadystatechange=eRango;
				ajax.open("GET",url,true);		
				ajax.send(null);		
			}else{alert("No se pudo crear la instancia");}	
		}		
	}else{}
}

function eRango(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp= ajax.responseText;//alert(resp);
			re = resp.replace(/\n/g, "");
			re = re.split("@@");
			var valor = re[0];
			var mensaje = re[1];
			if(valor=="1"){
				document.getElementById('hay').value = valor;
				verFecha();
				setTimeout('verDoc()',100);
				setTimeout('verFal()',2000);
			}else{
				ve('espera','n','0');
				document.getElementById('hay').value = valor;
				//alert(mensaje);
				//mensaje = "<h3>"+mensaje+"</h3>";
				document.getElementById('esDia').innerHTML = mensaje;
				
			}
		}
	}
}

function cbiaDia(fecha){
	ve('espera','s','b');
	document.getElementById('fecha').value = fecha;
	verFecha();
	setTimeout('verDoc()',100);
	setTimeout('verFal()',2000);
}

function verFecha(){
	var fecha = document.getElementById('fecha').value;
	//stringObject.substr(start,length)
	var aa = fecha.substr(0,4);
	var mm = fecha.substr(4,2);
	var dd = fecha.substr(6,2);
	var fe = "<h3>BOLET&Iacute;N DEL " + dd + "/" + mm + "/" + aa+"</h3>";
	document.getElementById('esDia').innerHTML = fe;
	return;
}
