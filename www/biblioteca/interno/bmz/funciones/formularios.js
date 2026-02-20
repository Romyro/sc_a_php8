// JavaScript Document

//***************************************************************
// COMPORTAMIENTO
//***************************************************************
function noVe(){//no ver los formularios de carga
	document.getElementById('esTitulo').innerHTML ="";	
	document.getElementById('esTitulo').style.display = "none";		
	document.getElementById('dInv').style.display = "none";		
	document.getElementById('dAut').style.display = "none";
	document.getElementById('dTit').style.display = "none";
	document.getElementById('dEdi').style.display = "none";
	document.getElementById('dEdicion').style.display = "none";
	document.getElementById('dAa').style.display = "none";
	document.getElementById('dTom').style.display = "none";
	document.getElementById('dPags').style.display = "none";
	document.getElementById('dUbi').style.display = "none";
	document.getElementById('dRev').style.display = "none";
	document.getElementById('dNumR').style.display = "none";
	document.getElementById('dIsbn').style.display = "none";	
	document.getElementById('dTemU').style.display = "none";
	document.getElementById('dObsU').style.display = "none";
	document.getElementById('dInAn').style.display = "none";
	document.getElementById('sonDatos').style.display = "none";
	//document.getElementById('dBAltas').style.display = "none";
	document.getElementById('esInventario').style.display = "none";
	document.getElementById('esEjemplar').style.display = "none";	
	document.getElementById('esTemario').style.display = "none";	
	document.getElementById('esMensaje').style.display = "none";	
	document.getElementById('losTemas').style.display = "none";	
	
	document.getElementById('esDuplicado').style.display = "none";	
	document.getElementById('esEliminable').style.display = "none";
	document.getElementById('esBaja').style.display = "none";	
	
	document.getElementById('esEspera').style.display = "none";	
	
	document.getElementById('esConocido').style.display = "none";	
	
	document.getElementById('sonBajas').style.display="none";
	return;
}

function verLibro(){	
	document.getElementById('sonDatos').style.display = "block";	
	document.getElementById('esTitulo').style.display = "block";	
	document.getElementById('dInv').style.display = "block";			
	document.getElementById('dAut').style.display = "block";
	document.getElementById('dTit').style.display = "block";
	document.getElementById('dEdi').style.display = "block";
	document.getElementById('dEdicion').style.display = "block";
	document.getElementById('nomEdi').innerHTML = "Editorial";
	document.getElementById('dAa').style.display = "block";
	document.getElementById('dUbi').style.display = "block";
	document.getElementById('ubicacion').disabled = false;
	document.getElementById('ubicacion').value = "";
	document.getElementById('dTom').style.display = "block";
	document.getElementById('dPags').style.display = "block";	
	document.getElementById('dIsbn').style.display = "block";	
	document.getElementById('dTemU').style.display = "block";	
	document.getElementById('dObsU').style.display = "block";
	return;
}

function verRevista(){
	document.getElementById('sonDatos').style.display = "block";		
	document.getElementById('esTitulo').style.display = "block";
	document.getElementById('dInv').style.display = "block";
	document.getElementById('dRev').style.display = "block";
	document.getElementById('dEdi').style.display = "block";
	document.getElementById('nomEdi').innerHTML = "Editorial:";
	document.getElementById('dAa').style.display = "block";
	document.getElementById('dUbi').style.display = "block";
	document.getElementById('ubicacion').value = "R";	
	document.getElementById('ubicacion').disabled = true;
	document.getElementById('dTom').style.display = "block";
	document.getElementById('dNumR').style.display = "block";
	document.getElementById('dIsbn').style.display = "block";	
	document.getElementById('dTemU').style.display = "block";
	document.getElementById('dObsU').style.display = "block";
	return;
}

function veBotAlta(tipo,hacer){//tipo='lib': libro; tipo='rev': revista. hacer=a:alta, hacer=m:modificar
	var boton = "";
	switch(tipo){
		case "lib":
			boton = '<input name="bAltas" type="button" id="bAltas" value="Grabar Libro" ';
			boton+= 'class="boton" onclick="leerDatos(\''+tipo+'\',\''+hacer+'\')" >';
		break;
		case "rev":
			boton = '<input name="bAltas" type="button" id="bAltas" value="Grabar Revista" ';
			boton+= 'class="boton" onclick="leerDatos(\''+tipo+'\',\''+hacer+'\')" >';
		break;			
	}//switch	
	
	boton+= '<input name="bLimpia" type="button" value="Limpiar" ';
			boton+= 'class="boton" onclick="limpiaSonDatos()" >';
			
	var esHijo = document.getElementById('bAltas');
	if(esHijo){
		//Eliminar cualquier boton que haya previamente	
		var esPadre = esHijo.parentNode;
		esPadre.removeChild(esHijo);					
	}	
	document.getElementById('dBAltas').innerHTML = boton;
	return;	
}

//***************************************************************
// BUSCAR EJEMPLAR Y TEMARIO, LUEGO DE ALTA O MODIFICACION 
//***************************************************************

/*
function eEsEjemplar(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	resp = resp.trim();
	if(resp!=""){
		document.getElementById('esEjemplar').innerHTML = resp;
		noVe();
		document.getElementById('esEjemplar').style.display="block";
		document.getElementById('esTemario').style.display="block";
		document.getElementById('botonTemario').style.display="block";
		var b='<input name="bGraTem" type="button" id="bGraTem" value="Grabar" class="boton" ';
		b+= 'onclick="actualizaTem(\'a\')" />';
		document.getElementById('botonTemario').innerHTML = b;
	}else{
		document.getElementById('esMensaje').style.display="block";
		document.getElementById('esMensaje').innerHTML="No existen coincidencias";
	}
  }
}
*/
//***************************************************************
// BUSCAR UNIDAD CONOCIENDO EL INVENTARIO (ingresado por usuario)
//***************************************************************

function buscaU(){	
	limpiaEsMensaje();
	limpiaActualInv();
	limpiaActualMfn();
	var inv =""
	document.getElementById('esMensaje').style.display="none";
	inv = document.getElementById('inv').value;
	if(inv==""){
		inv = document.getElementById('actualInv').innerHTML;
	}else{
		inv = inv.trim();
		document.getElementById('actualInv').innerHTML = inv;
	}
	
	if(inv!=""){		
		var parametros = "funcion=buscaUni";
		parametros+="&inventario=" + inv;
		ajax = crearInstancia();   
   		if(ajax){
	  		ajax.abort();
	  		var url = "funciones/fun.php";
	  		ajax.onreadystatechange=eEsEjemplar;
	  		ajax.open("POST",url,true);       
	  		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  		ajax.send(parametros);   
		}	
	}else{
		alert("\nERROR: Ingresar Número de Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}
}

//***************************************************************
// BUSCAR UNIDAD A PARTIR DE inventario SIN TEMARIO
//***************************************************************
/*
function buscaUSolo(){
	var inv = document.getElementById('inv').value;
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}else{
		var parametros = "funcion=buscaUSolo";
		parametros+= "&inventario=" + encodeURIComponent(inv);		
		ajax = crearInstancia();   
   		if(ajax){
	  		ajax.abort();
	  		var url = "funciones/fun.php";
	  		ajax.onreadystatechange=eBuscaUSolo;
	  		ajax.open("POST",url,true);       
	  		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  		ajax.send(parametros);   
		}			
	}
}

function eBuscaUSolo(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	res = resp.replace(/\n/g, "");  //reemplazar saltos de página
	res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
	re = res.split("@@");
	document.getElementById('esEjemplar').style.display = "block";
	if(re!=""){
		document.getElementById('actualMfn').innerHTML = re[0];
		document.getElementById('esEjemplar').innerHTML = re[1]; 
	}else{
		document.getElementById('actualMfn').innerHTML = "";
		document.getElementById('esEjemplar').innerHTML = "El Inventario No Existe."; 
	}
  }
}
*/
//***************************************************************
// BUSCAR UNIDAD A PARTIR DE mfn SIN TEMARIO a partir de 
// DUPLICADOS

//***************************************************************
/*function buscaD(mfn){	
	document.getElementById('esEjemplar').innerHTML = "Procesando...";
	var parametros = "funcion=buscaUni";
	parametros+= "&mfn=" + encodeURIComponent(mfn);		
	ajax = crearInstancia();   
   	if(ajax){
		ajax.abort();
	  	var url = "funciones/fun.php";
	  	ajax.onreadystatechange=eVeEjemplar;
	  	ajax.open("POST",url,true);       
	  	ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  	ajax.send(parametros);   
	}				
}
*/
//***************************************************************
// BUSCAR EJEMPLAR SIN TEMARIO A PARTIR DEL mfn
//***************************************************************
/*
function veEjemplar(mfn){
	var parametros = "funcion=buscaUni";
	parametros+="&mfn=" + mfn;
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/fun.php";
	  ajax.onreadystatechange=eVeEjemplar;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}	
}

function eVeEjemplar(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	resp = resp.trim();
	if(resp!=""){
		document.getElementById('esEjemplar').innerHTML = resp;
		noVe();
		document.getElementById('esEjemplar').style.display="block";
	}else{
		document.getElementById('esMensaje').style.display="block";
		document.getElementById('esMensaje').innerHTML="No existen coincidencias";
	}
  }
}
*/

//***************************************************************
// SOLICITAR NUMERO DE INVENTARIO
//***************************************************************
function pedirInv(n){
	//n=repite:Unidad Repetida; 
	//n=altaT:nuevo Temario; n=modT: Modificar Temario
	//n=modU: Modificar Unidad
	limpiaTodo();
	noVe();		
	//Eliminar cualquier botón previo de búsqueda
	document.getElementById('bBuscaInv').innerHTML = "";	
	document.getElementById('esInventario').style.display = "block";	
	document.getElementById('esTitulo').style.display = "block";
	
	switch(n){
		//Búsquedas
		case "consultaUn":
			document.getElementById('esTitulo').innerHTML = "BUSCAR LIBRO / REVISTA";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(repite con inv)" ';
			boton+= 'onclick="consUn()"/>';
			//var boton2 = '<input name="bGraDu" type="button" id="bGraDu" value="Grabar" class="boton"  ';
			//boton2+= 'onclick="reservaDu(\'a\')" />';
			//document.getElementById('bDuplicado').innerHTML = boton2;					
		break;
		//Fin Búsquedas
		case "altaDconInv":
			document.getElementById('esTitulo').innerHTML ="ALTA DE UNIDAD CON INVENTARIO ANTERIOR";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(repite con inv)" ';
			boton+= 'onclick="busInvC()"/>';
			var boton2 = '<input name="bGraDu" type="button" id="bGraDu" value="Grabar" class="boton"  ';
			boton2+= 'onclick="reservaDu(\'a\')" />';
			document.getElementById('bDuplicado').innerHTML = boton2;			
		break;
		case "altaD":
			document.getElementById('esTitulo').innerHTML ="ALTA DE UNIDAD DUPLICADA";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(repite)" ';
			boton+= 'onclick="repetirU()"/>';
			var boton2 = '<input name="bGraDu" type="button" id="bGraDu" value="Grabar" class="boton"  ';
			boton2+= 'onclick="actualizaDu(\'a\')" />';
			document.getElementById('bDuplicado').innerHTML = boton2;			
		break;
		case "modD":
			document.getElementById('esTitulo').innerHTML ="MODIFICAR DUPLICADO";	
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(modif)" ';
			boton+= 'onclick="editablesD(\'m\')"/>';
			var boton2 = '<input name="bGraDu" type="button" id="bGraDu" value="Grabar" class="boton"  ';
			boton2+= 'onclick="actualizaDu(\'m\')" />';
			document.getElementById('botonTemario').innerHTML = boton2;	
		break;
		case "eliD": //elimina la relación de duplicidad NO el registro
			document.getElementById('esTitulo').innerHTML ="ELIMINAR RELACION DE DUPLICIDAD";			
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(eliD)" ';
			boton+= 'onclick="actualizaDu(\'e\')"/>';
		break;
		
		case "altaT":
			document.getElementById('esTitulo').innerHTML ="ALTA DE TEMARIO";			
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(tema)" ';
			boton+= 'onclick="armaU()"/>';
			var boton2 = '<input name="bGraTem" type="button" id="bGraTem" value="Grabar" class="boton"  ';
			boton2+= 'onclick="actualizaTem(\'a\')" />';
			document.getElementById('botonTemario').innerHTML = boton2;
		break;	
		case "modT":
			document.getElementById('esTitulo').innerHTML ="MODIFICAR TEMARIO";			
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(modif)" ';
			boton+= 'onclick="editablesT(\'m\')"/>';
			var boton2 = '<input name="bGraTem" type="button" id="bGraTem" value="Grabar" class="boton"  ';
			boton2+= 'onclick="actualizaTem(\'a\')" />';
			document.getElementById('botonTemario').innerHTML = boton2;
		break;
		case "eliT":
			document.getElementById('esTitulo').innerHTML ="ELIMINAR TEMARIO";			
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar(elimi)" ';
			boton+= 'onclick="editablesT(\'e\')"/>';
			//var boton2 = '<input name="bGraTem" type="button" id="bGraTem" value="Grabar" class="boton"  ';
			//boton2+= 'onclick="actualizaTem(\'a\')" />';
			document.getElementById('botonTemario').innerHTML = boton2;			
		break;
		
		case "modU":
			document.getElementById('esTitulo').innerHTML ="MODIFICAR UNIDAD";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar (modU)" ';
			boton+= 'onclick="editarU()"/>';			
		break;
		case "eliU":
			document.getElementById('esTitulo').innerHTML ="ELIMINAR UNIDAD";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar (eliU)" ';
			boton+= 'onclick="eliminableU()"/>';
		break;
		case "bajaU":
			document.getElementById('esTitulo').innerHTML ="BAJA DE UNIDAD";
			var boton = '<input name="buscarInv" type="button" id="buscarInv" class="boton" value="Buscar (bajaU)" ';
			boton+= 'onclick="bajaU()"/>';
		break;
	}	
	//Agregar boton de búsqueda de invetario	
	document.getElementById('dInAn').style.display = "block";	
	document.getElementById('bBuscaInv').innerHTML = "" + boton;	
	document.getElementById('inv').focus();
	return;
}

//***************************************************************
// DATOS INICIALES DE inventario y mfn
//***************************************************************
function datosIni(){
	var parametros = "funcion=datosIni";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/fun.php";
	  ajax.onreadystatechange=eDatosIni;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}
}

function eDatosIni(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText;//alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	var mfn = re[0];
	document.getElementById('ultimoMfn').innerHTML = mfn;
	var inventario = re[1];
	document.getElementById('ultimoInv').innerHTML = inventario;	
  }
}


//***************************************************************
// LIMPIAR FORMULARIOS
//***************************************************************
function limpiaTodo(){
	limpiaSonDatos();
	limpiaEsTemario();
	limpiaEsEjemplar();
	limpiaEsTitulo();
	limpiaInv();
	limpiaEsMensaje();
	limpiaLosTemas();
	limpiaActualInv();
	limpiaActualMfn();
	limpiaActualEst();
	limpiaEsDuplicado();
	limpiaEsEliminable();
	limpiaEsBaja();
	limpiaEsConocido();
	limpiaSonBajas();
}

function limpiaSonDatos(){
	//libro y revista
	//document.getElementById('inventario').value = "";
	document.getElementById('revista').value = "";
	document.getElementById('apellidoA').value = "";
	document.getElementById('nombreA').value = "";
	document.getElementById('autor').innerHTML = "";
	document.getElementById('apellidoC').value = "";
	document.getElementById('nombreC').value = "";
	document.getElementById('coordinador').innerHTML = "";
	document.getElementById('apellidoD').value = "";
	document.getElementById('nombreD').value = "";
	document.getElementById('director').innerHTML = "";
	document.getElementById('titulo').value = "";
	document.getElementById('editorial').value = "";
	document.getElementById('aa').value = "";
	document.getElementById('tomo').value = "";
	document.getElementById('paginas').value = "";
	var visible = document.getElementById('dNumR').style.display;
	if(visible=="none"){
		document.getElementById('ubicacion').value = "";
	}
	document.getElementById('numrevista').value = "";
	document.getElementById('sOrigen').value = "0";
	document.getElementById('valeDona').value = "";
	document.getElementById('edicion').value = "";
	document.getElementById('isbn').value = "";
	document.getElementById('temaU').value = "";
	document.getElementById('observacion').value = "";	
	document.getElementById('sOrigen').value = "0";
	document.getElementById('valeDona').value = ""
}

function limpiaEsTemario(){
	document.getElementById('apellidoT').value = "";
	document.getElementById('nombreT').value = "";
	document.getElementById('autorT').innerHTML = "";
	document.getElementById('tituloT').value = "";
	document.getElementById('temaRef').value = "";
	document.getElementById('paginaT').value = "";
	document.getElementById('revistaT').value = "";
	document.getElementById('observacionesT').value = "";
	return;
}

function limpiaEsEjemplar(){
	document.getElementById('esEjemplar').innerHTML="";
}

function limpiaEsTitulo(){
	document.getElementById('esTitulo').innerHTML="";
}

function limpiaEsDuplicado(){
	document.getElementById('aaaaDu').value = "";
	document.getElementById('tomoDu').value = "";
	document.getElementById('edicionDu').value = "";
	document.getElementById('ubicacionDu').value = "";
	document.getElementById('sOrigenDu').value = "0";
	document.getElementById('valeDonaDu').value = "";
	return;
	
}

function limpiaInv(){
	document.getElementById('inv').value = "";
}

function limpiaEsMensaje(){
	document.getElementById('esMensaje').innerHTML = "";
}

function limpiaLosTemas(){
	document.getElementById('losTemas').innerHTML = "";	
}

function ocultaLosTemas(){
	document.getElementById('losTemas').style.display = "none";
}

function limpiaActualInv(){
	document.getElementById('actualInv').innerHTML="";
}

function limpiaActualMfn(){
	document.getElementById('actualMfn').innerHTML="";
}

function limpiaActualEst(){
	document.getElementById('actualEst').innerHTML="";
}

function limpiaEsEliminable(){
	document.getElementById('esEliminable').innerHTML="";	
}

function limpiaEsBaja(){
	document.getElementById('motivos').value = "";
}

function limpiaEsConocido(){
	document.getElementById('inventarioC').value = "";
	document.getElementById('sTipoC').value = "r";
	document.getElementById('ubicacionC').value = "R";
}

function limpiaSonBajas(){
	document.getElementById('sonBajas').innerHTML = "";
}