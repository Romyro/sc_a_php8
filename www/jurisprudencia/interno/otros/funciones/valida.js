// JavaScript Document
function validaS(){
	var accionS = document.getElementById('accionS').value;
	if(accionS==""){alert("\nERROR: Variable accionF sin valor.\n"); return false;}	
	
	var id_fallo = document.getElementById('id_fallo').value;
	var sumario = document.getElementById('sumario').value;
	
	var materia = document.getElementById('sMateria').value;
	if(materia=="0"){
		document.getElementById('sMateria').style.backgroundColor = "red";
		alert("\nSeleccionar Materia.\n");
		document.getElementById('sMateria').focus();
		return false;
	}else{document.getElementById('sMateria').style.backgroundColor = "white";}
	
	var voces = document.getElementById('voces').value;	
	if(voces==""){
		document.getElementById('voces').style.backgroundColor = "red";
		alert("\Ingresar Voces.\n");
		document.getElementById('voces').focus();
		return false;
	}else{
		document.getElementById('voces').style.backgroundColor = "white";
		voces = voces.guion();
		document.getElementById('voces').value = voces;
	}
	
	var texto = document.getElementById('texto').value;	
	if(texto==""){
		document.getElementById('texto').style.backgroundColor = "red";
		alert("\Ingresar Texto del Sumario.\n");
		document.getElementById('texto').focus();
		return false;
	}else{document.getElementById('texto').style.backgroundColor = "white";}
	
	return true;
}

function valida(){
	var usuario = document.getElementById('usuario').value;
	if(usuario==""){alert("\nERROR: Usuario no especificado.\n"); return false;}
	
	var circ = document.getElementById('circ').value;
	//if(circ==""){alert("\nERROR: Variable circ sin valor.\n"); return false}
	
	var breve = document.getElementById('breve').value;
	//if(breve==""){alert("\nERROR: Variable breve sin valor.\n"); return false;}

	var accionF = document.getElementById('accionF').value;
	if(accionF==""){alert("\nERROR: Variable accionF sin valor.\n"); return false;}	
	
	var id_fallo = document.getElementById('id_fallo').value;
	
	//if(accionF!="cargar"){
		//if(id_fallo==""){alert("\nERROR: Variable id_fallo sin valor.\n"); return false;}
	//}
	
	var numero = document.getElementById('numero').value;
	if(numero==""){
		document.getElementById('numero').style.backgroundColor = "red";
		alert("\nIngresar Número del Expediente.\n");
		document.getElementById('numero').focus();
		return false;
	}else{document.getElementById('numero').style.backgroundColor = "white";}
	
	
	if(accionF=="cargar"){	
		var fecha = document.getElementById('fecha').value;	
		if(fecha==""){
			document.getElementById('fecha').style.backgroundColor = "red";
			alert("\nIngresar Fecha.\n");
			document.getElementById('fecha').focus();
			return false;			
		}else{document.getElementById('fecha').style.backgroundColor = "white";}
			
		var caratula =  document.getElementById('caratula').value;
		if(caratula==""){
			document.getElementById('caratula').style.backgroundColor = "red";
			alert("\nIngresar Carátula del Expediente.\n");
			document.getElementById('caratula').focus();
			return false;
		}else{document.getElementById('caratula').style.backgroundColor = "white";}
		
		var juez = document.getElementById('magistrados').value;
	 	if(juez==""){
			document.getElementById('magistrados').style.backgroundColor = "red";
			alert("\nIngresar Juez/Jueces.\n");
			document.getElementById('magistrados').focus();
			return false;
		}else{document.getElementById('magistrados').style.backgroundColor = "white";}
		
		var sTipo = document.getElementById('sTipo').value;
		if(sTipo=="0"){						 
			document.getElementById('sTipo').style.backgroundColor = "red";
			alert(".\nSeleccionar Tipo de Resolución.\n");
			document.getElementById('sTipo').focus();
			return false;
		}else{document.getElementById('sTipo').style.backgroundColor = "white";}
	}//(accionF=="cargar")
	
	return true;	
}

function valeDatos(){	
	var libre = document.getElementById('libre').value;	
	libre = libre.trim();
	document.getElementById('libre').value = libre;
	var voces = document.getElementById('voces').value;
	voces = voces.trim();
	document.getElementById('voces').value = voces;
	
	var materia = document.getElementById('sMateria').value;	
	
	var expediente = document.getElementById('expediente').value;
	var caratula = document.getElementById('caratula').value;
	caratula = caratula.trim();
	document.getElementById('caratula').value = caratula;
	
	if(libre=="" && voces=="" && materia=="0" && expediente=="" && caratula==""){
			alert("\nERROR: Ingresar Algún Dato.\n");
			document.getElementById('libre').focus();
			return false;
	}else{return true;}
}