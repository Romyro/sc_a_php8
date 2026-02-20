// JavaScript Document
function carga(elEvento){	
	document.getElementById('derecha').style.display = "block";
	document.getElementById('esCargar').style.display = "block";
	document.getElementById('esTit').style.display = "block";
	document.getElementById('lanzador').disabled = false;
	limpiar(); //fun.js
	var tipo = document.getElementById('tipo').innerHTML;
	document.getElementById('esTit').innerHTML = "CARGAR " + tipo;	
	var boton = document.getElementById('bGrabar');
	boton.value = "Grabar";
	eval('boton.onclick= function(){validar("a")}');	
	if(tipo=="DOCTRINA"){
		veDivsDoc();
		document.getElementById('titulo').focus();
	}	
	if(tipo=="FALLOS"){
		veDivsFal();
		document.getElementById('numero').focus();
	}	
	
	/*if(tipo=="MENDOZA"){
		veDivsFal();
		document.getElementById('numero').focus();
	}		*/
}

function modifica(elEvento){	
	document.getElementById('derecha').style.display = "block";
	document.getElementById('esCargar').style.display = "block";
	document.getElementById('esTit').style.display = "block";
	limpiar(); //fun.js
	ocultarDivs(); //fun.js
	var tipo = document.getElementById('tipo').innerHTML;
	document.getElementById('esTit').innerHTML = "MODIFICAR " + tipo;	
	if(ieVer > 0){
		document.getElementById('dFec').style.display = "block"; 
		document.getElementById('dBot').style.display = "block";
	}else{
		document.getElementById('dFec').style.display = "block"; 
		document.getElementById('dBot').style.display = "block"; 
	}			
	document.getElementById('lanzador').disabled = false;
	var boton = document.getElementById('bGrabar');
	boton.value = "Buscar";
	eval('boton.onclick= function(){listar("m")}');	//fun.js m:modificar b:baja mb:modificar y eliminar
}

function elimina(elEvento){	
	document.getElementById('derecha').style.display = "block";
	document.getElementById('esCargar').style.display = "block";
	document.getElementById('esTit').style.display = "block";
	limpiar(); //fun.js
	ocultarDivs(); //fun.js
	var tipo = document.getElementById('tipo').innerHTML;
	document.getElementById('esTit').innerHTML = "ELIMINAR " + tipo;	
	if(ieVer > 0){
		document.getElementById('dFec').style.display = "block"; 
		document.getElementById('dBot').style.display = "block";
	}else{
		document.getElementById('dFec').style.display = "block"; 
		document.getElementById('dBot').style.display = "block"; 
	}			
	document.getElementById('lanzador').disabled = false;
	var boton = document.getElementById('bGrabar');
	boton.value = "Buscar";
	eval('boton.onclick= function(){listar("b")}');	//fun.js m:modificar b:baja mb:modificar y eliminar
}

function consulta(elEvento){	
	document.getElementById('derecha').style.display = "block";
	document.getElementById('esCargar').style.display = "block";
	document.getElementById('esTit').style.display = "block";
	limpiar(); //fun.js
	ocultarDivs(); //fun.js
	var tipo = document.getElementById('tipo').innerHTML;
	document.getElementById('esTit').innerHTML = "CONSULTAR " + tipo;	//alert(tipo);
	if(ieVer > 0){
		document.getElementById('dFec').style.display = "block"; 
		document.getElementById('dBot').style.display = "block";
		if(tipo=="FALLOS"){
			document.getElementById('dCar').style.display = "block";
			document.getElementById('dVoc').style.display = "block";
		}//(tipo=="FALLOS")
		if(tipo=="DOCTRINA"){
			document.getElementById('dTit').style.display = "block";
			document.getElementById('dAut').style.display = "block";			
		}//(tipo=="DOCTRINA")
	}else{
		document.getElementById('dFec').style.display = "block"; 
		document.getElementById('dBot').style.display = "block"; 
		if(tipo=="FALLOS"){
			document.getElementById('dCar').style.display = "block"; 
			document.getElementById('dVoc').style.display = "block"; 
		}//(tipo=="FALLOS")
		if(tipo=="DOCTRINA"){
			document.getElementById('dTit').style.display = "block";
			document.getElementById('dAut').style.display = "block";			
		}//(tipo=="DOCTRINA")
	}	
	document.getElementById('fecha').value = "";
	document.getElementById('lanzador').disabled = false;
	var boton = document.getElementById('bGrabar');
	boton.value = "Buscar";
	eval('boton.onclick= function(){listar("mb")}');	//fun.js m:modificar b:baja mb:modificar y eliminar
}