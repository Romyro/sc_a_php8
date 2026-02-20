// JavaScript Document
function validaInicio(){
	var fecha = document.getElementById('fecha').value;
	var numero = document.getElementById('numero').value; numero = numero.replace(/\D/ig,"");
	var tipo = document.getElementById('tipo').value;
	if(fecha==""){
		alert("ERROR: Ingresar Fecha.\n");
		return;
	}else{//fecha
		if(numero==""){
			alert("ERROR: Ingresar Número de Expediente.\n");
			document.getElementById('numero').focus();
			return;
		}else{//numero 
			numero=numero.trim();
			document.getElementById('numero').value = numero;			
			if(tipo=="0"){
				alert("ERROR: Seleccionar Tipo de Resolución.\n");
				document.getElementById('tipo').focus();
				return;
			}else{//tipo
				buscaFallo();// en archivo fallo.js
			}//else
		}//numero
	}//fecha
}

function borraInicio(){
	document.getElementById('fecha').value = "";
	document.getElementById('numero').value = "";
	document.getElementById('tipo').value = "0";
	return;
}