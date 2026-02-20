// JavaScript Document

//***************************************************************
// COMPORTAMIENTO
//***************************************************************
function verInformes(){
	limpiaSonInformes();
	noVe();
	document.getElementById('esTitulo').style.display = "block";
	document.getElementById('esTitulo').innerHTML = "INFORMES";	
	document.getElementById('sonInformes').style.display = "block";
	document.getElementById('desde').focus();
	return;
}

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
	document.getElementById('esInventario').style.display = "none";
	document.getElementById('esEjemplar').style.display = "none";	
	document.getElementById('esTemario').style.display = "none";	
	document.getElementById('esMensaje').style.display = "none";	
	document.getElementById('losTemas').style.display = "none";		
	document.getElementById('esDuplicado').style.display = "none";	
	document.getElementById('esBaja').style.display = "none";	
	document.getElementById('esConocido').style.display = "none";	
	document.getElementById('sonBajas').style.display = "none";	
	document.getElementById('sonInformes').style.display = "none";	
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
// COMPORTAMIENTO AUTORES
//***************************************************************
function agregaAut(tipo){//tipo: aut=autor; coo=coordinador; dir=director, tem=temario	
	var ape = ""; var nom = ""; var apenom=""; var destino="";
	var msgA=""; var msgN=""; var mas="";
	
	switch(tipo){
		case "aut":
			ape="apellidoA";
			nom="nombreA";
			destino = "autor";
			msgA = "\nIngresar, previamente,\nApellido del Autor.\n";
			msgN = "\nIngresar, previamente,\nNombre del Autor.\n";
		break;		
		case "coo":
			ape="apellidoC";
			nom="nombreC";
			mas="(Coordinador)";
			destino = "coordinador";			
			msgA = "\nIngresar, previamente,\nApellido del Coordinador.\n";
			msgN = "\nIngresar, previamente,\nNombre del Coordinador.\n";
		break;		
		case "dir":
			ape="apellidoD";			
			nom="nombreD";
			mas="(Director)";
			destino = "director";			
			msgA = "\nIngresar, previamente,\nApellido del Director.\n";			
			msgN = "\nIngresar, previamente,\nNombre del Director.\n";
		break;		
		case "tem":
			ape="apellidoT";
			nom="nombreT";
			destino = "autorT";
			msgA = "\nIngresar, previamente,\nApellido del Autor.\n";
			msgN = "\nIngresar, previamente,\nNombre del Autor.\n";
		break;		
	}	
	var apellido = document.getElementById(ape).value;
	apellido = apellido.trim();
	var nombre = document.getElementById(nom).value;
	nombre = nombre.trim();
	if(apellido!=""){
		apellido = apellido.toUpperCase();
		document.getElementById(ape).value = apellido;
		apenom+= apellido;		
		if(nombre!=""){
			nombre = nombre.capitalizar();
			document.getElementById(nom).value = nombre;
			apenom+= ", " + nombre;
			apenom+= " " + mas;
		}else{
			alert("\nIngresar Nombre.\n");
			document.getElementById(nom).focus();
			return;			
		}			
	}else{
		alert("\nIngresar Apellido.\n");
		document.getElementById(ape).focus();
		return;		
	}	
	if(apenom!=""){
		agrega(apenom, destino, tipo);	
	  	document.getElementById(ape).value="";
	  	document.getElementById(nom).value="";
		document.getElementById(ape).focus();
	}
}

function rearmarDivs(cad,tipo){//cad: cadena contiene autores, coordinadores, directores. tipo:rev  tipo:lib
	var vec = cad.split("--");
	var long = vec.length; //alert(long);
	var contiene = "";
	var autor = ""; 
	var coordinador = ""; var coo = "(Coordinador)";
	var director = ""; var dir = "(Director)";
	var estaC=""; estaD="";	//alert(long);
	for(i=0;i<long;i++){
		var contiene = vec[i]; //alert(contiene);
		estaC = contiene.search(coo); //alert("C " + estaC);
		estaD = contiene.search(dir); //alert("D " + estaD);		
		if(estaC >= 0){
			coordinador = contiene;
			coordinador = separar(contiene,'coordinador',tipo);
		}else{
			if(estaD >= 0){
				director = contiene;
				director = separar(contiene,'director',tipo);
			}else{
				if(contiene!=""){
					autor = contiene;
					autor = separar(contiene,'autor',tipo);
				}else{ return; }
			}
		}
	}
	//alert("autor: " + autor); //	alert("coordinador: " + coordinador); //	alert("director: " + director);
	return;	
}

function separar(cont,destino,tipo){	
	var vec = cont.split("-");
	var long = vec.length;
	for (j=0;j<long;j++){
		apenom= vec[j];
		apenom = apenom.trim();
		agrega(apenom, destino, tipo);
	}
	return;
}

function agrega(apenom, destino, tipo) {	
	var ide = tipo + "_" + apenom;	
	if(document.getElementById(ide)){alert( destino  + " agregado");}
	else{
		//Agrega
		var dato = '<div id="' + ide + '">'+ apenom;
		dato+= '&nbsp;<span class="rojo"><a href="#" onclick="noelige(\''+ ide +'\')" />|X|</a></span>';		
		dato+= '</div>';
		var elige = document.getElementById(destino).innerHTML;
		if(elige==""){
			document.getElementById(destino).innerHTML = dato;
		}else{
			document.getElementById(destino).innerHTML = elige + dato;
		}
	}
	return;
}

function noelige(ide){
	 // Obtenemos el elemento
	 var el = document.getElementById(ide);
	 // Obtenemos el padre de dicho elemento
	 // con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);
}

function elegidos(elige){
	var elegidos="";
	// Obtener el elemento con id "elige"
	var el = document.getElementById(elige);	
	// Obtener todos los elementos con tag div que hayan
	var divs= el.getElementsByTagName('div');
	// Recorrer el array de elementos para tomar el valor de cada uno
	for (var i=0; i<divs.length; i++) {
		 var cadena = divs[i].innerHTML;
		 var vec = cadena.split("&nbsp;");
		 var apenom = vec[0];
		 apenom = apenom.trim(); //alert(apenom);
		 if(elegidos==""){
			 elegidos = apenom;
		 }else{elegidos+= " - " + apenom; }	 
	}		
	return elegidos;
}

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
// ALTA UNIDADES
//***************************************************************
function altaLibro(){
	limpiaTodo();
	noVe(); //Oculta todos los divs
	verLibro(); // Muestra Datos del Libro
	veBotAlta('lib','a');
	document.getElementById('esTitulo').innerHTML = "ALTA de LIBROS";
	document.getElementById('apellidoA').focus();
	return;
}

function altaRevista(){
	limpiaTodo();
	noVe(); //Oculta todos los divs
	verRevista(); // Muestra Datos del Libro	
	veBotAlta('rev','a');
	document.getElementById('esTitulo').innerHTML = "ALTA de REVISTAS";
	document.getElementById('revista').focus();
	return;	
}

//***************************************************************
// EDITAR UNIDADES
//***************************************************************
function editarU(){
	var inv = document.getElementById('inv').value;
	if(inv==""){
		alert("\ERROR: Ingresar Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}else{//(inv=="")
		var parametros = "funcion=editarU";
		parametros+= "&inventario=" + encodeURIComponent(inv);
		ajax = crearInstancia();   
    	if(ajax){
	  		ajax.abort();
	  		var url = "funciones/fun.php";
	  		ajax.onreadystatechange=eEditarU;
	  		ajax.open("POST",url,true);       
	  		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  		ajax.send(parametros);       
    	}else{alert("No se pudo crear la instancia");} 
	}//(inv=="")
}

function eEditarU(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	if(resp!=""){
		noVe();
		re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
		re = re.split("@@");
		var ubi = re[8];
		if(ubi=="R"){ verRevista(); tipo="rev"; }
		else{verLibro(); tipo="lib"; }
		var mfn = re[0]; document.getElementById('actualMfn').innerHTML = mfn;
		var inv = re[1]; document.getElementById('actualInv').innerHTML = inv;
		document.getElementById('inventario').value = inv;	
		var titulo = 'MODIFICAR UNIDAD';
		document.getElementById('esTitulo').innerHTML = titulo;
		var aut = re[2];
		rearmarDivs(aut,tipo);
		var tit = re[3];
		document.getElementById('titulo').value = tit;
		document.getElementById('revista').value = tit;
		var edi = re[4];
		document.getElementById('editorial').value = edi;		
		var aaa = re[5];
		document.getElementById('aa').value = aaa;		
		var tom = re[6];
		document.getElementById('tomo').value = tom;
		var rev = re[7];
		document.getElementById('numrevista').value = rev;
		var ubi = re[8];
		document.getElementById('ubicacion').value = ubi;
		var obs = re[9];
		document.getElementById('observacion').value = obs;
		var pag = re[10];
		document.getElementById('paginas').value = pag;
		var edicion = re[11];		
		document.getElementById('edicion').value = edicion;
		var isbn = re[12];
		document.getElementById('isbn').value = isbn;
		var origen = re[13];
		document.getElementById('sOrigen').value =origen;
		var valor = re[14];
		document.getElementById('valeDona').value = valor;
		veBotAlta(tipo,'m')			
	}//(resp!="")
  }//(ajax.readyState==4 && ajax.status==200)
}

//***************************************************************
// ELIMINAR UNIDAD y por ende sus temarios
//***************************************************************
function eliminableU(){
	var inv=document.getElementById('inv').value;
	var parametros="funcion=eliminableU";
	parametros+= "&inventario="+inv;
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/fun.php";
	  ajax.onreadystatechange=eEliminableU;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}	
}

function eEliminableU(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	noVe();
	limpiaTodo();
	document.getElementById('esEjemplar').style.display = "block";
	if(resp!=""){
		document.getElementById('esEjemplar').innerHTML=resp;
	}else{
		document.getElementById('esEjemplar').innerHTML="No Existen Coincidencias.";
	}
  }
}


function eliminaU(inv){
	var msg= "\nBorrará Definitivamente El Ejemplar Y Sus Temas.\n"; 
	msg+= "...Desea Continuar?\n";
	var r=confirm(msg);
	if (r==true){
		var parametros = "funcion=elimina";
		parametros+= "&inventario=" + encodeURIComponent(inv); 		
		ajax = crearInstancia();   
		if(ajax){
		  ajax.abort();
		  var url = "funciones/fun.php";
		  ajax.onreadystatechange=eEliminaU;
		  ajax.open("POST",url,true);       
		  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		  ajax.send(parametros);   
		}
	}else{alert("\nNOOOOO.\n"); }
}

function eEliminaU(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; // alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas
	re = re.split("@@");
	noVe();
	document.getElementById('esInventario').style.display = "block";
	document.getElementById('dInAn').style.display = "block";
	var r1 = re[0];
	var r2 = re[1]; r2 = parseInt(r2,10);
	if(r2>0){ r2=r2 - 1; }	
	document.getElementById('esEjemplar').style.display = "block";
	if(r1!=""){
		var m = "Se han eliminado <b>" + r1 + "</b> Unidad";
		m+= " y<b> " + r2 + "</b> temario/s."
		document.getElementById('esEjemplar').innerHTML = m;
	}
	datosIni();
  } 
}

//***************************************************************
// LEER DATOS DE UNIDADES Y VALIDAR
//***************************************************************
function leerDatos(tipo,hacer){//tipo: lib=libro, rev=revista; hacer: a=alta; m=modificar		
	var parametros ="";	
	switch(hacer){
		case "a": parametros = "funcion=alta"; break;
		case "m": parametros = "funcion=modifica"; break;
	}		
	parametros+= "&tipo=" + tipo;	
	var inventario = document.getElementById('inventario').value;
	parametros+= "&inventario=" +  encodeURIComponent(inventario);	
	switch(tipo){
//* LIBROS
	case "lib":
			var autor = document.getElementById('autor').innerHTML; //lib
			var director = document.getElementById('director').innerHTML;//lib
			var coordinador = document.getElementById('coordinador').innerHTML;
			var adc=""; //autor director coordinador
			if(autor=="" && director=="" && coordinador==""){
				var m = "\nERROR: Ingresar Autor y/o Director y/o Coordinador.\n";
				alert(m);
				document.getElementById('apellidoA').focus;
				return;
			}else{//(autor=="" && director=="" && coordinador=="")
				if(autor!=""){autor = elegidos("autor"); }
				if(director!=""){director=elegidos("director");	}
				if(coordinador!=""){coordinador=elegidos("coordinador"); }				
				adc="";
				if(autor!=""){
					adc+= autor
					if(director!=""){adc+= " -- " +director; }
					if(coordinador!=""){adc+= " -- " +	coordinador; }
				}else{//(autor!="")
					if(director!=""){
						adc+= director;
						if(coordinador!=""){adc+= " -- " +	coordinador; }
					}else{//(director!="")
						adc+= coordinador;
					}//(director!="")
				}//(autor!="")
				
				//alert(adc);
				parametros+= "&autor=" +  encodeURIComponent(adc);
				
				var titulo = document.getElementById('titulo').value;
				titulo = titulo.trim();
				if(titulo==""){
					alert("\nERROR: Ingresar Título.\n");
					document.getElementById('titulo').focus();
					return;
				}else{//(titulo=="")
					titulo = titulo.toUpperCase();
					parametros+= "&titulo=" +  encodeURIComponent(titulo);
					document.getElementById('titulo').value = titulo;
					var editorial = document.getElementById('editorial').value;
					editorial = editorial.trim();
					if(editorial == ""){
						alert("\nERROR: Ingresar Editorial.\n");
						document.getElementById('editorial').focus();
						return;
					}else{//(editorial == "")
						editorial = editorial.capitalizar();
						document.getElementById('editorial').value = editorial;
						parametros+= "&editorial=" +  encodeURIComponent(editorial);						
						var edicion = document.getElementById('edicion').value;
						parametros+= "&edicion=" +  encodeURIComponent(edicion);
						var aa = document.getElementById('aa').value;
						aa = aa.trim();
						if(aa==""){
							alert("\nERROR: Ingresar Ano.\n");
							document.getElementById('aa').focus();
							return;
						}else{//(aa=="")
							parametros+= "&aaaa=" +  encodeURIComponent(aa);
							var tomo = document.getElementById('tomo').value;
							tomo = tomo.trim();
							parametros+= "&tomo=" +  encodeURIComponent(tomo);
							document.getElementById('tomo').value = tomo;
							var paginas = document.getElementById('paginas').value;
							if(paginas==""){								
								alert("\nERROR: Ingresar Páginas.\n");
								document.getElementById('paginas').focus();
								return;
							}else{
								parametros+= "&paginas=" +  encodeURIComponent(paginas);
								var ubicacion = document.getElementById('ubicacion').value;
								ubicacion = ubicacion.trim();
								if(ubicacion==""){
									alert("\nERROR: Ingresar Ubicación.\n");
									document.getElementById('ubicacion').focus();
									return;
								}else{ 
									document.getElementById('ubicacion').value=ubicacion;
									parametros+= "&ubicacion=" +  encodeURIComponent(ubicacion);	
									var isbn = document.getElementById('isbn').value;
									parametros+= "&isbn=" + encodeURIComponent(isbn);	
									var observacion = document.getElementById('observacion').value;
									parametros+= "&observacion=" + encodeURIComponent(observacion);
									var sOrigen = document.getElementById('sOrigen').value;
									if(sOrigen=="0"){sOrigen=""; }
									parametros+= "&origen=" +  encodeURIComponent(sOrigen);
									var valeDona = document.getElementById('valeDona').value;
									parametros+= "&valor=" +  encodeURIComponent(valeDona);
									var temaU = document.getElementById('temaU').value;	
									temaU = temaU.trim();
									temaU = temaU.toUpperCase();
									parametros+= "&tema_referencia=" +  encodeURIComponent(temaU);									
									
								}
							}								
						}//(aa=="")
					}//(editorial == "")				
				}//(titulo=="")						
			}//(autor=="")			
		break; //lib		
//*REVISTAS		
		case "rev":
			var revista = document.getElementById('revista').value;
			revista = revista.trim();
			if(revista==""){
				alert("\nERROR: Ingresar Título de la Revista.\n");
				document.getElementById('revista').focus();
				return;
			}else{//(revista=="")
				revista = revista.capitalizar();
				document.getElementById('revista').value = revista;	
				parametros+= "&titulo=" +  encodeURIComponent(revista);
				var editorial = document.getElementById('editorial').value;
				editorial = editorial.trim();
				if(editorial == ""){
					alert("\nERROR: Ingresar Editorial.\n");
					document.getElementById('editorial').focus();
					return;
				}else{//(editorial == "")
					editorial = editorial.capitalizar();
					parametros+= "&editorial=" +  encodeURIComponent(editorial);
					document.getElementById('editorial').value = editorial;
					var aa = document.getElementById('aa').value;
					aa = aa.trim();
					if(aa==""){
						alert("\nERROR: Ingresar Ano.\n");
						document.getElementById('aa').focus();
						return;
					}else{//(aa=="")
						parametros+= "&aaaa=" +  encodeURIComponent(aa);
						var tomo = document.getElementById('tomo').value;
						tomo = tomo.trim();
						document.getElementById('tomo').value = tomo;
						parametros+= "&tomo=" +  encodeURIComponent(tomo);
						var ubicacion = "R";
						parametros+= "&ubicacion=" + encodeURIComponent(ubicacion);
						var numrevista = document.getElementById('numrevista').value;
						numrevista = numrevista.trim();
						parametros+= "&revista=" +  encodeURIComponent(numrevista);							
						var isbn = document.getElementById('isbn').value;
						parametros+= "&isbn=" + encodeURIComponent(isbn);						
						var sOrigen = document.getElementById('sOrigen').value;	
						if(sOrigen=="0"){sOrigen=""; }
						var observacion = document.getElementById('observacion').value;
						parametros+= "&observacion=" + encodeURIComponent(observacion);
						parametros+= "&origen=" +  encodeURIComponent(sOrigen);
						var valeDona = document.getElementById('valeDona').value;
						parametros+= "&valor=" +  encodeURIComponent(valeDona);
						var temaU = document.getElementById('temaU').value;		
						temaU = temaU.trim();
						temaU = temaU.toUpperCase();
						parametros+= "&tema_referencia=" +  encodeURIComponent(temaU);													
					}//(aa=="")				
				}//(editorial == "")			
			}//(revista=="")		
		break; //rev
	}//alert(parametros); return;	
	procesarDatos(tipo,hacer,parametros);
}

//***************************************************************
// ENVIAR, VIA AJAX, DATOS PARA ALTAS O MODIFICACIONES DE UNIDAD
//***************************************************************
function procesarDatos(tipo,hacer,parametros){//tipo: lib=libro, rev=revista; hacer: a=alta; m=modificar
	 //alert(tipo); alert(hacer); alert(parametros);
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/fun.php";
	  if(hacer=="a"){ajax.onreadystatechange=eProcesa;} //ALTAS
	  if(hacer=="m"){ajax.onreadystatechange=eProcesa2;} //MODIFICACIONES
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);       
    }else{alert("No se pudo crear la instancia");}   
}

//***************************************************************
// RECIBIR, VIA AJAX, DATOS ALTA DE UNIDAD
//***************************************************************
function eProcesa(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText;//alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas
	re = parseInt(re);
	if(re==1){
		alert("\nALTA EXITOSA.\n");
		var mfn = document.getElementById('ultimoMfn').innerHTML; 
		mfn = parseInt(mfn) + 1;
		document.getElementById('ultimoMfn').innerHTML = mfn;
		document.getElementById('actualMfn').innerHTML = mfn;
		var inventario = document.getElementById('ultimoInv').innerHTML;
		inventario = parseInt(inventario) + 1;
		document.getElementById('ultimoInv').innerHTML = inventario;
		document.getElementById('actualInv').innerHTML = inventario;
		esEjemplar(mfn);
	}else{alert(resp);}
  }
}

//***************************************************************
// RECIBIR, VIA AJAX, DATOS MODIFICACION DE UNIDAD
//***************************************************************
function eProcesa2(){
  if(ajax.readyState==4 && ajax.status==200){  
	var mfn = document.getElementById('actualMfn').innerHTML;
	resp =ajax.responseText;//alert(resp);
	//resp =respuesta;
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas
	re = parseInt(re);
	var msg = "";	
	switch(re){
		case 1: msg = "\nMODIFICACION EXITOSA.\n"; alert(msg); esEjemplar(mfn); break;
		case 0: msg = "\nNO HA EFECTUADO MODIFICACIONES"; alert(msg); break;
		default: msg = "ERROR :" + resp; alert(msg); break;
	}  	
  }
}

//***************************************************************
// BUSCAR EJEMPLAR Y TEMARIO, LUEGO DE ALTA O MODIFICACION 
//***************************************************************
function esEjemplar(mfn){
	var parametros = "funcion=buscaUni";
	parametros+="&mfn=" + mfn;
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/fun.php";
	  ajax.onreadystatechange=eEsEjemplar;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}	
}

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

//***************************************************************
// BUSCAR UNIDAD A PARTIR DE mfn SIN TEMARIO a partir de 
// DUPLICADOS
//***************************************************************
function buscaD(mfn){	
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

//***************************************************************
// LEER DATOS PARA ALTAS Y MODIFICACIONES DE TEMARIOS
//***************************************************************
function actualizaTem(accion){//accion: a=alta  m=modificacion
	var parametros = "funcion=actualizaTem";
	var inv = document.getElementById('actualInv').innerHTML;
	if(inv==""){alert("ERROR: variable: inv, funcion: actualizaTem"); return; }
	else{parametros+= "&inventario=" + encodeURIComponent(inv);}
	
	switch(accion){
		case "a": parametros+= "&accion=alta"; break;
		case "m": 
			parametros+= "&accion=modifica"; 
			var mfn = document.getElementById('actualMfn').innerHTML;
			parametros+= "&mfn=" + mfn;
		break;
		default: alert("ERROR: variable: acción. función: actualizaTem.\n"); return; break;
	}
	
	var apeNomT = "";
	var apellidoT = document.getElementById('apellidoT').value;
	apellidoT = apellidoT.trim();
	if(apellidoT!=""){
		apellidoT = apellidoT.toUpperCase();
		var nombreT = document.getElementById('nombreT').value;
		nombreT = nombreT.trim();
		if(nombreT!=""){
			nombreT = nombreT.capitalizar();
			apeNomT = apellidoT + ", " + nombreT;
		}
	}
		
	var autorT = document.getElementById('autorT').innerHTML;
	if(autorT!=""){autorT = elegidos("autorT"); }
		
	if(autorT!=""){
		if(apeNomT!=""){autorT = apeNomT + " - " + autorT; }
	}else{
		if(apeNomT!=""){autorT = apeNomT;}
		else{autorT=""; }
	}
	
	parametros+="&autor=" + encodeURIComponent(autorT);
	
	var tituloT = document.getElementById('tituloT').value;
	tituloT = tituloT.trim();
	if(tituloT!=""){		
		tituloT = tituloT.toUpperCase();
		document.getElementById('tituloT').value = tituloT;
		parametros+= "&titulo=" + encodeURIComponent(tituloT);
	}else{
		alert("\nERROR: Ingresar Tema.\n");
		document.getElementById('tituloT').focus();
		return;
	}
	
	var temaRef = document.getElementById('temaRef').value;
	temaRef = temaRef.trim();
	if(temaRef!=""){
		temaRef = temaRef.toUpperCase();
		document.getElementById('temaRef').value = temaRef;	
	}
	parametros+= "&temaRef=" + encodeURIComponent(temaRef);	
	
	var paginaT = document.getElementById('paginaT').value;
	if(paginaT!=""){
		parametros+= "&pagina=" + encodeURIComponent(paginaT);
	}else{
		alert("\nERROR: Ingresar Página.\n");
		document.getElementById('paginaT').focus();
		return;
	}
	
	var observaciones = document.getElementById('observacionesT').value;
	observaciones = observaciones.trim();
	if(observaciones!=""){
		document.getElementById('observacionesT').value = observaciones;	
	}
	parametros+= "&observaciones=" + encodeURIComponent(observaciones);	
	document.getElementById('bGraTem').style.display = "none";//alert(parametros);	
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/temario.php";
	  ajax.onreadystatechange=eActualizaTem;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}
}

function eActualizaTem(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp); //return;	
	res = resp.replace(/\n/g, "");  //reemplazar saltos de página
	res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
	re = res.split("@@");
	if(re[0]=="1"){
		alert("\nTRANSACCIÓN EXITOSA.\n");
		if(re[1]=="e"){
			var mfn = document.getElementById('ultimoMfn').innerHTML;
			mfn = parseInt(mfn);
			mfn = mfn - 1;
			document.getElementById('ultimoMfn').innerHTML = mfn;
		}else{
			var mfn = parseInt(re[1],10);
			if(mfn>0){
				document.getElementById('ultimoMfn').innerHTML = mfn;
				document.getElementById('actualMfn').innerHTML = mfn;
			}
		}	
		limpiaEsTemario();
	}else{
		if(re[0]=="0"){
			alert("\nNO SE HAN PRODUCIDO CAMBIOS.\n");
		}else{alert("\nERROR al Grabar.\nFunción: eActualizaTem\n"); }
	}	
	buscaU();
  }
}

//***************************************************************
// SEGUN INVENTARIO, BUSCAR TEMAS PARA MODIFICARLOS
//***************************************************************
function editablesT(accion){
	var inv = document.getElementById('inv').value;
	document.getElementById('actualInv').innerHTML = inv;
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}else{
		switch(accion){
			case "a": var titulo = 'ALTA TEMARIO'; break;
			case "m": var titulo = 'MODIFICAR TEMARIO'; break;
			case "e": var titulo = 'ELIMINAR TEMARIO'; break;
		}		
		document.getElementById('esTitulo').innerHTML = titulo;
		var parametros = "funcion=editablesT";
		parametros+= "&inventario=" + inv;
		parametros+= "&conLink=" + encodeURIComponent(accion); //conLink=m:modificar; conLink=e:eliminar
		ajax = crearInstancia();   
		if(ajax){
		  ajax.abort();
		  var url = "funciones/temario.php";
		  ajax.onreadystatechange=eEditablesT;
		  ajax.open("POST",url,true);       
		  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		  ajax.send(parametros);   
		}		
	}
}

function eEditablesT(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	document.getElementById('losTemas').style.display = "block";	
	limpiaLosTemas();
	if(resp!=""){		
		document.getElementById('losTemas').innerHTML = re;
	}else{document.getElementById('losTemas').innerHTML ="No hay Temarios Cargados"; }
	buscaUSolo();
  }
}

//***************************************************************
// EDITAR UN TEMARIO A PARTIR DE LA FUNCION EDITABLE
//***************************************************************
function editaT(mfn){
  var inv = document.getElementById('actualInv').innerHTML;
  var parametros = "funcion=editarT";
  parametros+= "&inventario=" + encodeURIComponent(inv);
  parametros+= "&mfn=" + encodeURIComponent(mfn);
 
  ajax = crearInstancia();   
  if(ajax){
	ajax.abort();
	var url = "funciones/temario.php";
	ajax.onreadystatechange=eEditaT;
	ajax.open("POST",url,true);       
	ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	ajax.send(parametros);   
  }			 
}

function eEditaT(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	limpiaLosTemas();
    ocultaLosTemas(); 
	document.getElementById('botonTemario').innerHTML="";  
	var can = re[0]; can = parseInt(can);
	if(can==1){
		var titulo = 'MODIFICAR TEMARIO';
		document.getElementById('esTitulo').innerHTML = titulo;		
		document.getElementById('esTemario').style.display = 'block';
		var mfn = re[1];
		document.getElementById('actualMfn').innerHTML = mfn;
		var inv = re[2];
		document.getElementById('actualInv').innerHTML = inv;
		var aut = re[3];
		separar(aut,'autorT','tem'); 
		var tit = re[4]; document.getElementById('tituloT').value=tit;
		var teR = re[5]; document.getElementById('temaRef').value=teR;
		var pag = re[6]; document.getElementById('paginaT').value=pag;
		var obs = re[7]; document.getElementById('observacionesT').value=obs;
		var boton = '<input id="bGraTem" class="boton" type="button" ';
		boton+= 'onclick="actualizaTem(\'m\')" value="Grabar" name="bGraTem"/>'
		document.getElementById('botonTemario').innerHTML=boton;
	}
  }
}

function eliminaT(mfn){
	var msg = "Eliminará definitivamente  \n";  
	msg+= "el temario con mfn " + mfn + "\nCONTINUA ?\n";
	var r=confirm(msg);
	if (r==true){
		var parametros = "funcion=actualizaTem";
		parametros+= "&mfn=" + encodeURIComponent(mfn); 
		parametros+= "&accion=" + "elimina";
		ajax = crearInstancia();   
		if(ajax){
		  ajax.abort();
		  var url = "funciones/temario.php";
		  ajax.onreadystatechange=eActualizaTem;
		  ajax.open("POST",url,true);       
		  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		  ajax.send(parametros);   
		}
	}else{alert("\nNOOOOO.\n"); }
}

//***************************************************************
// UNIDADES REPETIDAS
//***************************************************************
function repetirU(){
	document.getElementById('esEjemplar').style.display = "block";
	document.getElementById('esEjemplar').innerHTML = "Espere...";
	var inv = document.getElementById('inv').value;
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}else{
		document.getElementById('esInventario').style.display = "none";	
		document.getElementById('actualInv').innerHTML = inv;
		var parametros = "funcion=repetirU";
		parametros+= "&inventario=" + inv;
		ajax = crearInstancia();   
		if(ajax){
		  ajax.abort();
		  var url = "funciones/fun.php";
		  ajax.onreadystatechange=eRepetirU;
		  ajax.open("POST",url,true);       
		  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		  ajax.send(parametros);   
		}		
	}
}

function eRepetirU(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp); 
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	var actualMfn = re[0]; //alert(actualMfn);
	var actualInv = re[1]; //alert(actualInv);
	var esEjemplar = re[2]; //alert(esEjemplar); return;
	if(esEjemplar==""){
		document.getElementById('actualMfn').innerHTML = "";
		document.getElementById('actualInv').innerHTML = "";
		document.getElementById('esEjemplar').innerHTML = "NO EXISTEN COINCIDENCIAS";
		document.getElementById('esDuplicado').style.display = "none";
	}else{
		document.getElementById('actualMfn').innerHTML = actualMfn;
		document.getElementById('actualInv').innerHTML = actualInv;
		document.getElementById('esEjemplar').innerHTML = esEjemplar;		
		document.getElementById('esDuplicado').style.display = "block";	
	}	
  }
}

function actualizaDu(hacer){//accion=a:alta	
	var parametros ="funcion=actualizaDu";	
	switch(hacer){
		case "a":
			parametros+= "&accion=alta";
			var aaaa = document.getElementById('aaaaDu').value;
			parametros+= "&aaaa=" +  encodeURIComponent(aaaa);
			var tomo = document.getElementById('tomoDu').value;
			parametros+= "&tomo=" +  encodeURIComponent(tomo);
			var edicion = document.getElementById('edicionDu').value;
			parametros+= "&edicion=" +  encodeURIComponent(edicion);
			var ubicacion = document.getElementById('ubicacionDu').value;
			if(ubicacion==""){
				alert("\nERROR: Ingresar Ubicación.\n");
				document.getElementById('ubicacionDu').focus();
				return;
			}else{				
				parametros+= "&ubicacion=" +  encodeURIComponent(ubicacion);
			}
			var sOrigen = document.getElementById('sOrigenDu').value;
			if(sOrigen=="0"){sOrigen=""; }
			parametros+= "&origen=" +  encodeURIComponent(sOrigen);
			var valeDona = document.getElementById('valeDonaDu').value;
			parametros+= "&valor=" +  encodeURIComponent(valeDona);
			var relaciona_a = document.getElementById('actualInv').innerHTML;
			if(relaciona_a==""){alert("\nERROR: Inventario del Original Desconocido.\n"); return; }
			else{parametros+= "&relaciona_a=" +  encodeURIComponent(relaciona_a);}
			var originalMfn = document.getElementById('actualMfn').innerHTML;
			if(originalMfn==""){alert("\nERROR: mfn del Original Desconocido.\n"); return; }
			else{parametros+= "&originalMfn=" +  encodeURIComponent(originalMfn);}
		break;
	}//switch //alert(parametros); return;	
	ajax = crearInstancia();   
	if(ajax){
	  ajax.abort();
	  var url = "funciones/fun.php";
	  ajax.onreadystatechange=eActualizaDu;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}		
}
	
function eActualizaDu(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; 
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	var msg = re[0];
	var actualMfn = re[1];
	//limpiaTodo();
	document.getElementById('esDuplicado').style.display = "none";
	alert(msg);
	document.getElementById('actualMfn').innerHTML = actualMfn;
	if(actualMfn!="0"){
		limpiaTodo();
		noVe();
		document.getElementById('esTitulo').style.display = "block";
		document.getElementById('esTitulo').innerHTML = "Procesando...";
		veEjemplar(actualMfn);		
	}
  }
}

//***************************************************************
// BUSCAR EJEMPLAR SIN TEMARIO A PARTIR DEL mfn
//***************************************************************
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
	limpiaEsDuplicado();
	limpiaEsBaja();
	limpiaSonBajas();
	limpiaEsConocido();
	limpiaSonInformes();
	return;
}

function limpiaSonDatos(){//libro y revista
	document.getElementById('inventario').value = "";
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


function limpiaSonInformes(){
	document.getElementById('sCampo').value = "inventario";
	document.getElementById('desde').value = "";
	document.getElementById('hasta').value = "";
	document.getElementById('esContenidoI').innerHTML = "";
	document.getElementById('esListadoI').innerHTML = "";
	return;
}