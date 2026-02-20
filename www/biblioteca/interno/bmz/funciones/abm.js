//***************************************************************
// ALTAS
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
// LEER DATOS PARA ALTAS Y MODIFICACIONES DE TEMARIOS
//***************************************************************
function actualizaTem(accion){//accion: a=alta  m=modificacion
	var parametros = "funcion=actualizaTem";
	var inv = document.getElementById('actualInv').innerHTML;
	if(inv==""){alert("ERROR: variable: inv, funcion: actualizaTem"); return; }
	else{parametros+= "&inventario=" + encodeURIComponent(inv);}
	
	switch(accion){
		case "a":			
			parametros+= "&accion=alta"; 				
		break;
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
	if(autorT!=""){
		autorT = elegidos("autorT");		
	}
		
	if(autorT!=""){
		if(apeNomT!=""){
			autorT = apeNomT + " - " + autorT;
		}
	}else{
		if(apeNomT!=""){
			autorT = apeNomT;
		}else{autorT=""; }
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
	if(paginaT!="" && paginaT > 0){
		parametros+= "&pagina=" + encodeURIComponent(paginaT);
	}else{
		alert("\nERROR: Ingresar Página.\n");
		document.getElementById('paginaT').focus();
		return;
	}

	var revistaT = document.getElementById('revistaT').value.trim();
	if(revistaT!=""){document.getElementById('revistaT').value = revistaT; }
	parametros+= "&revistaT=" + encodeURIComponent(revistaT);		
	
	var observaciones = document.getElementById('observacionesT').value;
	observaciones = observaciones.trim();
	if(observaciones!=""){
		document.getElementById('observacionesT').value = observaciones;	
	}
	parametros+= "&observaciones=" + encodeURIComponent(observaciones);		
	document.getElementById('bGraTem').disabled="disabled";	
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
	var inv="";
	var capa = "";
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
				document.getElementById('bGraTem').disabled="";
				capa = "esTemario";
			}			
		}	
		limpiaEsTemario();
		var inv = re[2]
	}else{
		if(re[0]=="0"){
			alert("\nNO SE HAN PRODUCIDO CAMBIOS.\n");
			document.getElementById('bGraTem').disabled="";
		}else{alert("\nERROR al Grabar.\nFunción: eActualizaTem\n"); }
		return;
	}
	noVe();	
	buscaU('i',inv,'true',capa);	
  }
}


//***************************************************************
// LEER DATOS DE UNIDADES Y VALIDAR
//***************************************************************
function leerDatos(tipo,hacer){//tipo: lib=libro, rev=revista; hacer: a=alta; m=modificar		
	var parametros ="";	
	switch(hacer){
		case "a": parametros = "funcion=alta"; break;
		case "m": 
			parametros = "funcion=modifica"; 
			var mfn = document.getElementById('actualMfn').innerHTML;
			parametros+= "&mfn=" + mfn;		
		break;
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
							if(paginas=="" || paginas=="0"){								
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
									var observaciones = document.getElementById('observacion').value;
									parametros+= "&observaciones=" + encodeURIComponent(observaciones);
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
	}
	procesarDatos(tipo,hacer,parametros);
}

//***************************************************************
// ENVIAR, VIA AJAX, DATOS PARA ALTAS O MODIFICACIONES DE UNIDAD
//***************************************************************
function procesarDatos(tipo,hacer,parametros){//tipo: lib=libro, rev=revista; hacer: a=alta; m=modificar
	//alert(tipo); alert(hacer); alert(parametros); //return;
	document.getElementById('esEspera').style.display = "block";
	document.getElementById('sonDatos').style.display = "none";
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
		limpiaTodo();
		noVe();
		buscaU('m',mfn,'true','')
	}else{alert(resp);}
  }
}

//***************************************************************
// RECIBIR, VIA AJAX, DATOS MODIFICACION DE UNIDAD
//***************************************************************
function eProcesa2(){
  if(ajax.readyState==4 && ajax.status==200){  
	var mfn = document.getElementById('actualMfn').innerHTML;
	var inv = document.getElementById('actualInv').innerHTML;
	resp =ajax.responseText;//alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas
	re = parseInt(re);
	var msg = "";
	
	switch(re){
		case 1:
			msg = "\nMODIFICACION EXITOSA.\n"; 
			alert(msg); 
			limpiaTodo();
			noVe();
			buscaU('i',inv,'false','');
		break;
		case 0: 
			document.getElementById('esEspera').style.display = "none";
			msg = "\nNO HA EFECTUADO MODIFICACIONES"; 
			alert(msg); 
			document.getElementById('sonDatos').style.display = "block";
		break;
		default: msg = "ERROR :" + resp; alert(msg); break;
	}  	
  }
}

//***************************************************************
// UNIDAD CON Nº DE INV. EN EL PAPEL SIN CARGAR EN EL SISTEMA
//***************************************************************
function busInvC(){
	var inv = document.getElementById('inv').value;
	inv = inv.trim();
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}else{
		var parametros = "funcion=busInvC";
		parametros+= "&inventario=" + inv;
		document.getElementById('esEspera').style.display = "block";
		document.getElementById('buscarInv').disabled = "disabled";
		ajax = crearInstancia();   
		if(ajax){
		  ajax.abort();
		  var url = "funciones/fun.php";
		  ajax.onreadystatechange=eBusInvC;
		  ajax.open("POST",url,true);       
		  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		  ajax.send(parametros);   
		}				
	}
}

function eBusInvC(){
  if(ajax.readyState==4 && ajax.status==200){    	
	document.getElementById('esEspera').style.display = "none";
	resp =ajax.responseText; //alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	var menor = re[0];
	var can = re[1]; can = parseInt(can,10);
	var mfn = re[2]; mfn = parseInt(mfn,10);
	
	if(menor=="false"){
		var m = "\nEl Núm. de Inventario ingresado es\n";
		m+= "Mayor o Igual que el último cargado. \n\n";
		alert(m);
		document.getElementById('buscarInv').disabled = "";
		document.getElementById('inv').focus;
		return;
	}else{//(menor=="false")	
		if(can>0){//Inventario ya está cargado, no se puede usar
			var m = "\nEl Núm. de Inventario ya está en uso.\n\n";
			alert(m);
			document.getElementById('buscarInv').disabled = "";
			buscaU('m',mfn,'true','');
		}else{//(can>0)
			document.getElementById('esConocido').style.display = "block";
			var inv = document.getElementById('inv').value;
			document.getElementById('inventarioC').value = inv;
			limpiaInv();
			document.getElementById('esInventario').style.display = "none";
			document.getElementById('inventarioC').disabled = "disabled";			
		}//(can>0)	
	}//(menor=="false")
  }
}

function grabaC(){
	var inventario = document.getElementById('inventarioC').value;
	var ubicacion = document.getElementById('ubicacionC').value;
	if(ubicacion==""){
		alert("\nERROR: Ingresar Ubicación.\n\n"),
		document.getElementById('ubicacionC').focus();
		return;		
	}
	var parametros = "funcion=grabaC";
	parametros+= "&inventario=" + inventario;
	parametros+= "&ubicacion=" + ubicacion;
	document.getElementById('bGrabaC').disabled="disabled";	
	document.getElementById('esEspera').style.display = "block";
	ajax = crearInstancia();   
	if(ajax){
	 	ajax.abort();
		var url = "funciones/fun.php";
		ajax.onreadystatechange=eGrabaC;
		ajax.open("POST",url,true);       
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
	}					
}


function eGrabaC(){
  if(ajax.readyState==4 && ajax.status==200){    	
	document.getElementById('esEspera').style.display = "none";
	resp =ajax.responseText; //alert(resp);
	var re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	var afectados = re[0]; parseInt(afectados,10);
	if(afectados>0){
		var mfn = re[1]; parseInt(mfn,10);
		if(mfn>1){
			alert("\Grabación Exitosa.\n\n");
			document.getElementById('esConocido').style.display = "none";
			buscaU('m',mfn,'true','');
		}
	}
  }
}
//***************************************************************
// UNIDADES REPETIDAS
//***************************************************************
function repetirU(){
	document.getElementById('esEjemplar').style.display = "block";
	document.getElementById('esEjemplar').innerHTML = '<span class="espere">&nbsp; &nbsp;&nbsp;&nbsp;Espere...</span>';
	document.getElementById('buscarInv').disabled="disabled";
	var inv = document.getElementById('inv').value;
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}else{	
		buscaU('i',inv,'false','esDuplicado');
	}
}

function editarDu(mfn,inv,mfnMenor){
	document.getElementById('actualMfn').innerHTML = mfn;
	document.getElementById('actualInv').innerHTML = inv;
	limpiaInv();
	noVe();	
	var parametros = "funcion=editarDu";
	parametros+= "&mfn=" + mfn;
	parametros+= "&inventario=" + inv;	
	ajax = crearInstancia();   
	if(ajax){
	  ajax.abort();
	  var url = "funciones/fun.php";
	  ajax.onreadystatechange=eEditarDu;
	  ajax.open("POST",url,true);       
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}			
}

function eEditarDu(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	var unidad = re[0];
	document.getElementById('esEjemplar').style.display = "block";
	document.getElementById('esEjemplar').innerHTML = unidad;	
  }
}

function actualizaDu(hacer){
	//accion=a:alta; elimina relación de duplicidad NO el registro
	var parametros ="funcion=actualizaDu";	
	
	switch(hacer){
		case "a":
			parametros+= "&accion=alta";
			var aaaa = document.getElementById('aaaaDu').value;
			parametros+= "&aaaa=" +  encodeURIComponent(aaaa);
			
			var d = document.getElementById('duTomo').style.display;
			if(d=="block"){var tomo = document.getElementById('tomoDu').value; }
			else{tomo = ""; }			
			parametros+= "&tomo=" +  encodeURIComponent(tomo);
			
			var d = document.getElementById('duNumRev').style.display;
			if(d=="block"){var numRevDu = document.getElementById('numRevDu').value; }
			else{numRevDu=""; }
			parametros+= "&revista=" +  encodeURIComponent(numRevDu);
						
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
				
		case "e": //elimina relación de duplicidad NO el registro
			var msg= "\nSOLO eliminará la Relación de Duplicidad.\n"; 
			msg+= "NO la unidad con sus datos.\n\n";
			msg+= "...Desea Continuar?\n";
			var r=confirm(msg);
			if (r==true){
				parametros+= "&accion=elimina";
				var inv = document.getElementById('inv').value;
				if(inv==""){
					alert("\nERROR: Ingresar Inventario.\n");
					document.getElementById('inv').focus();
					return;
				}else{
					parametros+= "&inventario=" + inv;
				}
			}else{alert("\nNOOOOO.\n"); return;}
		break;
	}//switch
	//alert(parametros); return;
	document.getElementById('buscarInv').disabled="disabled";
	document.getElementById('esEspera').style.display = "block";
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
	var actualInv = re[2];
	document.getElementById('esDuplicado').style.display = "none";
	alert(msg);
	if(actualMfn!=""){document.getElementById('actualMfn').innerHTML = actualMfn; }
	else{}
	
	if(actualInv!=""){document.getElementById('actualInv').innerHTML = actualInv; }
	
	if(actualMfn!="0"){
		limpiaTodo();
		noVe();
		document.getElementById('esTitulo').style.display = "block";
		document.getElementById('esTitulo').innerHTML = '<span class="procesando">Procesando...</span>';
		buscaU('i',actualInv,'false','');		
	}	
  }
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
		document.getElementById('buscarInv').disabled="disabled";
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
  // Todos los campos de la tabla unidades:
  // mfn 0, inventario 1, autor 2, titulo 3, 
  // editorial 4, aaaa 5, observaciones 6, 
  // tomo 7, revista 8, ubicacion 9, 
  // tema_referencia 10, pagina 11, repetido 12, 
  // relaciona_a 13, paginas 14, observacion 15, 
  // edicion 16, isbn 17, origen 18, valor 19, 
  // estado 20
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	if(resp!=""){
		noVe(); 
		
		var completo = true; //si completo = true entronces no es un duplicado
		re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
		re = re.split("@@");
		
		////
		
		var mfn = re[0]; document.getElementById('actualMfn').innerHTML = mfn;
		var inv = re[1]; document.getElementById('actualInv').innerHTML = inv;
		var aut = re[2];
		var tit = re[3];
		var edi = re[4];
		var aaa = re[5];
		var obss = re[6];
		var tom = re[7];
		var rev = re[8];
		var ubi = re[9];
		var tema = re[10];
		var pag = re[11];
		var repetido = re[12];
		var relaciona_a = re[13];
		var pag = re[14];
		var obs = re[15];
		var edicion = re[16];	
		var isbn = re[17];
		var origen = re[18];
		var valor = re[19];
		//Determinar si se trata de un Duplicado
		if(repetido!="" || (relaciona_a!="" && relaciona_a!="0")){
			//alert("duplicado");
			//Determinar si es el que tiene todos los datos o no (primer registro)
			if(tit==""){//alert("no primero")
				completo=false;	
				var titulo = 'MODIFICAR INVENTARIO ' + inv;
				document.getElementById('esTitulo').style.display = "block";
				document.getElementById('esTitulo').innerHTML = titulo;
				document.getElementById('esDuplicado').style.display = "block";
				document.getElementById('aaaaDu').value = aaa;
				document.getElementById('tomoDu').value = tom;
				document.getElementById('edicionDu').value = edicion;
				document.getElementById('ubicacionDu').value = ubi;
				document.getElementById('sOrigenDu').value = origen;
				document.getElementById('valeDonaDu').value = valor;
				
				document.getElementById('bDuplicado').style.display = "block";
				var boton = '<input name="bGraDu" type="button" id="bGraDu" value="Grabar" class="boton"  ';
				boton+= 'onclick="modificaDu()" />';
				document.getElementById('bDuplicado').innerHTML = boton;								
			}
			else{alert("primero") 
			//Tratamiento idéntico a uno sin duplicados, con los datos obligatorios
				completo=true;
			}
		
		}
		
		if(completo==true){				
			ubi = ubi.trim(); ubi = ubi.toUpperCase();
			if(ubi=="R" || ubi=="R."){ verRevista(); tipo="rev"; }
			else{verLibro(); tipo="lib"; }
			document.getElementById('inventario').value = inv;	
			var titulo = 'MODIFICAR UNIDAD';
			document.getElementById('esTitulo').innerHTML = titulo;
			rearmarDivs(aut,tipo);
			document.getElementById('titulo').value = tit;
			document.getElementById('revista').value = tit;
			document.getElementById('editorial').value = edi;		
			document.getElementById('aa').value = aaa;	
			document.getElementById('tomo').value = tom;
			document.getElementById('numrevista').value = rev;
			document.getElementById('ubicacion').value = ubi;
			document.getElementById('temaU').value = tema;
			document.getElementById('observacion').value = obss;
			document.getElementById('paginas').value = pag;
			document.getElementById('edicion').value = edicion;
			document.getElementById('isbn').value = isbn;
			document.getElementById('sOrigen').value =origen;
			document.getElementById('valeDona').value = valor;
			veBotAlta(tipo,'m');
			var d = document.getElementById('sonDatos').style.display;
			if(d=="block"){document.getElementById('apellidoA').focus(); }
		}
			
		
		
		
		
		
		////
		
		
		
		
		//var ubi = re[9]; ubi = ubi.trim(); ubi = ubi.toUpperCase();//alert(ubi);
		//if(ubi=="R" || ubi=="R."){ verRevista(); tipo="rev"; }
		//else{verLibro(); tipo="lib"; } //return;
		/*var mfn = re[0]; document.getElementById('actualMfn').innerHTML = mfn;
		var inv = re[1]; document.getElementById('actualInv').innerHTML = inv;
		document.getElementById('inventario').value = inv;	
		var titulo = 'MODIFICAR UNIDAD';
		document.getElementById('esTitulo').innerHTML = titulo;*/
		//var aut = re[2];
		//rearmarDivs(aut,tipo);
		//var tit = re[3];
		//document.getElementById('titulo').value = tit;
		//document.getElementById('revista').value = tit;
		//var edi = re[4];
		//document.getElementById('editorial').value = edi;		
		//var aaa = re[5];
		//document.getElementById('aa').value = aaa;		
		//var tom = re[7];
		//document.getElementById('tomo').value = tom;
		//var rev = re[8];
		//document.getElementById('numrevista').value = rev;
		//var ubi = re[9];
		//document.getElementById('ubicacion').value = ubi;
		//var tema = re[10];
		//document.getElementById('temaU').value = tema;
		
		//var obs = re[15];
		//document.getElementById('observacion').value = obs;
		//var pag = re[14];
		//document.getElementById('paginas').value = pag;
		//var edicion = re[16];		
		//document.getElementById('edicion').value = edicion;
		//var isbn = re[17];
		//document.getElementById('isbn').value = isbn;
		//var origen = re[18];
		//document.getElementById('sOrigen').value =origen;
		//var valor = re[19];
		//document.getElementById('valeDona').value = valor;
		//veBotAlta(tipo,'m');
		//var d = document.getElementById('sonDatos').style.display;
		//if(d=="block"){document.getElementById('apellidoA').focus(); }
		
		//}
	
	}else{//(resp!="")
		alert("\nSin Coincidencias.\n");
		document.getElementById('buscarInv').disabled="";
		document.getElementById('inv').focus();
	}
  }//(ajax.readyState==4 && ajax.status==200)
}

// TOMAR DATOS DE LA MODIFICACION DE DUPLICADO Y GRABAR ACTUALIZACION
function modificaDu(){
	var parametros = "funcion=modificaDu";
	var inventario = document.getElementById('actualInv').innerHTML;
	if(inventario=="0" || inventario==""){
		alert("\nERROR: Inventario Desconocido.\nFuncion: actualizaDu - abm.js" ); return; 				
	}else{parametros+= "&inventario=" + encodeURIComponent(inventario);}
			
	var mfn = document.getElementById('actualMfn').innerHTML;
	if(mfn=="0" || mfn==""){
		alert("\nERROR: Mfn Desconocido.\nFuncion: actualizaDu - abm.js" ); return; 				
	}else{parametros+= "&mfn=" + encodeURIComponent(mfn);}		
			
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
	
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/fun.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){ 
			resp = ajax.responseText; //alert(resp);	
			resp = resp.trim();
			if(resp=="1"){
				alert("\nModificación Exitosa.\n");
				document.getElementById('esDuplicado').style.display = "none";
				limpiaEsDuplicado()
				buscaU('m',mfn,'false',"");
			}else{alert("Sin Modificaciones.\n"); return; }		
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}
	
	
	
	
	
	
	
	
	

	





//***************************************************************
// SEGUN INVENTARIO, BUSCAR TEMAS PARA MODIFICARLOS
//***************************************************************
function editablesT(accion){		
	var d = document.getElementById('esTemario').style.display;
	if(d=="block"){
		limpiaEsTemario();
		document.getElementById('esTemario').style.display = "none"; 
	}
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
		document.getElementById('buscarInv').disabled="disabled";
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
	if(resp!=""){	
		document.getElementById('losTemas').style.display = "block";	
		limpiaLosTemas();
		document.getElementById('losTemas').innerHTML = re;
	}else{	}
	var inv = document.getElementById('actualInv').innerHTML;
	buscaU('i',inv,'false',"");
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
		if(aut!=""){separar(aut,'autorT','tem'); }
		var tit = re[4]; document.getElementById('tituloT').value=tit;
		var teR = re[5]; document.getElementById('temaRef').value=teR;
		var pag = re[6]; document.getElementById('paginaT').value=pag;
		var obs = re[7]; document.getElementById('observacionesT').value=obs;
		var revT = re[8]; document.getElementById('revistaT').value=revT;
		var boton = '<input id="bGraTem" class="boton" type="button" ';
		boton+= 'onclick="actualizaTem(\'m\')" value="Grabar" name="bGraTem"/>'
		document.getElementById('botonTemario').innerHTML=boton;
		document.getElementById('apellidoT').focus();
	}
  }
}

function eliminableU(){
	var inv=document.getElementById('inv').value;
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}else{		
		buscaU('i',inv,'true','');
		setTimeout('eliminaU()',2500);		
	}
}


//***************************************************************
// BAJA UNIDAD
//***************************************************************
function bajaU(){
	var inv = document.getElementById('inv').value;
	if(inv==""){
			alert("\nERROR: Ingresar Inventario.\n");
			document.getElementById('inv').focus();
			return;
	}else{
		document.getElementById('buscarInv').disabled="disabled";
		buscaU('i',inv,'true','esBaja');		
	}
}


function daBajaU(){
	var motivos = document.getElementById('motivos').value;
	motivos = motivos.trim();
	if(motivos==""){
		alert("\nERROR: Ingresar Motivo de la Baja.\n");
		document.getElementById('motivos').focus();
		return;
	}else{
		var mfn = document.getElementById('actualMfn').innerHTML;
		var inventario = document.getElementById('actualInv').innerHTML;
		if(mfn==""){alert("ERROR"); return; }
		var parametros = "funcion=bajaU";
		parametros+= "&mfn=" + mfn;
		parametros+= "&inventario=" + inventario;
		parametros+= "&motivos=" + motivos;
		document.getElementById('bBajas').disabled="disabled";
		ajax = crearInstancia();   
		if(ajax){
		  ajax.abort();
		  var url = "funciones/fun.php";
		  ajax.onreadystatechange=eDaBajaU;
		  ajax.open("POST",url,true);       
		  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		  ajax.send(parametros);   
		}		
	}
}

function eDaBajaU(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	re = re.split("@@");
	actualizaEstado = re[0]; actualizaEstado=parseInt(actualizaEstado);
	insertaBaja = re[1]; insertaBaja=parseInt(insertaBaja);
	mfn = re[2];
	document.getElementById('bBajas').disabled="";
	if(actualizaEstado>0 && insertaBaja>0){
		limpiaTodo();
		noVe();
		buscaU('m',mfn,'true','');
	}
  }
}

function eliminaU(){
	var inventario = document.getElementById('actualInv').innerHTML;
	var estado = document.getElementById('actualEst').innerHTML;
	var ms = "";
	if(estado==""){
		ms = "\nERROR: No se conoce el estado de la unidad\n";
		ms+= "ver arriba Estado Actual\n\n";	
		alert(ms);
		return;
	}//(estado=="")
	if(estado=="b"){
		ms = "\nUnidad DADA DE BAJA.\n";
		ms+= "No puede ser borrada.\n\n";
		alert(ms);
		return;		
	}
	if(estado=="p"){
		ms = "\nUnidada PRESTADA.\n";
		ms+= "No puede ser borrada.\n\n";
		alert(ms);
		return;
	}

	if(inventario==""){return; }
	var msg = "Eliminará definitivamente  \n";  
	msg+= "la unidad y los temas asociados\n"
	msg+= "\nCONTINUA ?\n";
	var r=confirm(msg);
	if (r==true){		
		var parametros = "funcion=eliminaU";
		parametros+= "&invent=" + inventario;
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
	re = re.split("@@"); //$count."@@".$invent."@@".$afectados;
	var duplicados = re[0]; duplicados = parseInt(duplicados);
	var inventario = re[1]; inventario = parseInt(inventario);
	var afectados = re[2]; afectados = parseInt(afectados);
	if(duplicados>0){
		var msg = "\nLa unidad tiene una relación de duplicidad.\n";
		msg+= "No podrá borrar la unidad hasta que elimine\n";
		msg+= "dicha relación\n";
		alert(msg);
		pedirInv('eliD');
		document.getElementById('inv').value = inventario;
	}else{
		if(duplicados==0 && afectados>0){
			alert("\nEliminación Exitosa.\n");
			noVe();
			datosIni();
		}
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


function armaU(){
	var inv = document.getElementById('inv').value;
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		document.getElementById('inv').focus();
		return;
	}else{
		document.getElementById('buscarInv').disabled = "disabled";
		buscaU('i',inv,'true','esTemario');
	}
}

//***************************************************************
// CONSULTAS
//***************************************************************
function consUn(){
	var inv = document.getElementById('inv').value;
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n\n");
		document.getElementById('inv').focus();
		return;
	}else{
		buscaU('i',inv,'true','');
	}
}

function consBa(){
	limpiaTodo();
	noVe();
	document.getElementById('esTitulo').style.display = "block";
	document.getElementById('sonBajas').style.display = "block";
	document.getElementById('esTitulo').innerHTML = '<span class="rojo"><u>UNIDADES DADAS DE BAJAS</u></span>';
	document.getElementById('sonBajas').innerHTML = "&nbsp;<br>Buscando...<br>&nbsp;";
	var parametros="funcion=consBa";
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/fun.php";
		ajax.onreadystatechange=eConsBa;
		ajax.open("POST",url,true);       
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
	}	
}

function eConsBa(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; // alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	re = re.replace(/\\/g, ""); //reemplazar shash delante de comillas	
	/*re = re.split("@@"); //$count."@@".$invent."@@".$afectados;
	var duplicados = re[0]; duplicados = parseInt(duplicados);
	var inventario = re[1]; inventario = parseInt(inventario);
	var afectados = re[2]; afectados = parseInt(afectados);*/
	document.getElementById('sonBajas').innerHTML = re;
  }
}




//***************************************************************
// BUSCAR EJEMPLAR
// Parametros de la funcion(campo,vale,temas,ver)
// campo: puede ser i=inventario, m=mfn;
// vale: valor del campo seleccionado;
// tema: true=muestra el temario; false=no muestra el temario
// ver: id del div a mostrar o vacio=no muestra nada.
//***************************************************************
function buscaU(campo,vale,tema,ver){	
    var d = document.getElementById('sonDatos').style.display;
	if(d=="block"){document.getElementById('sonDatos').style.display = "none"; }
		
	document.getElementById('esEjemplar').style.display = "block";
	document.getElementById('esEjemplar').innerHTML = '<span class="buscando">&nbsp;<br>&nbsp;&nbsp;&nbsp;Buscando...<br>&nbsp;</span>';
	var parametros = "funcion=buscaU";
	switch(campo){
		case "i": parametros+= "&inventario=" + vale; break;
		case "m": parametros+= "&mfn=" + vale; break;
		default:
			var msg = "\nERROR: falta el inventario o el mfn.\n";
			alert(msg);
			return;
	}	
	parametros+= "&temario=" + tema; 
	
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/abm.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
		   if(ajax.readyState==4 && ajax.status==200){  		   	  
			  var t = document.getElementById('esTitulo').innerHTML;
			  if(t=='<span class="procesando">Procesando...</span>'){document.getElementById('esTitulo').innerHTML="";}
			  resp =ajax.responseText; //alert(resp);
			  resp = resp.trim();
			  re = resp.replace(/\n/g, "");  //reemplazar saltos de página
			  re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas
			  re = re.split("@@");
			  var r = re[0];
			  var m = re[1];
			  var i = re[2];
			  var u = re[3]; if(u!=""){u=u.toUpperCase(); u=u.trim();}//ubicacion	
			  var e = re[4]; //estado
			  if(r!=""){
				  document.getElementById('esTitulo').innerHTML = "";
				  document.getElementById('esTitulo').style.display = "none";
				  document.getElementById('esEjemplar').innerHTML = r;
				  if(ver!=""){
					  document.getElementById(ver).style.display = "block";
					  if(ver=="esDuplicado"){
					  	//var u = re[3]; u=u.toUpperCase(); u=u.trim();//ubicacion						
					  	if(u=="R." || u=="R"){
							document.getElementById('duNumRev').style.display = "block";
							document.getElementById('duTomo').style.display = "none";
							document.getElementById('ubicacionDu').value = "R";
							
							
						}else{
							document.getElementById('duTomo').style.display = "block";
							document.getElementById('duNumRev').style.display = "none";
						}
						var d = document.getElementById('esDuplicado').style.display;
						if(d=="block"){document.getElementById('aaaaDu').focus(); }
						
					  }//(ver=="esDuplicado")
					  
					  if(ver=="esTemario"){
						  var d = document.getElementById('esTemario').style.display;
						  if(d=="block"){document.getElementById('apellidoT').focus(); }
					  }//(ver=="esTemario")
					  
					  if(ver=="esBaja"){
						  var e = re[4]; //estado;
						  if(e!="b"){
						  	document.getElementById('esBaja').style.display = "block";
						  	document.getElementById('motivos').focus(); 
						  }else{
							  if(e=="b"){document.getElementById('esBaja').style.display = "none"; }
						  }						  
					  }//(ver=="esTemario")				
				  }else{//(ver!="")
				  	var d = document.getElementById('esBaja').style.display;
					if(d=="block"){document.getElementById('esBaja').style.display = "none"; }
				  }//(ver!="")
				  
				  var d = document.getElementById('esInventario').style.display;
				  if(d=="block"){document.getElementById('esInventario').style.display = "none"; }
				  
				 // var d = document.getElementById('esTitulo').style.display;
				  //if(d=="block"){document.getElementById('esTitulo').style.display = "none"; }
				  var contenidoTitulo = document.getElementById('esTitulo').innerHTML;	
				  if(contenidoTitulo==""){document.getElementById('esTitulo').style.display="none"; }
				  else{document.getElementById('esTitulo').style.display="block"; }
	
				  var d = document.getElementById('sonDatos').style.display;
				  if(d=="block"){document.getElementById('sonDatos').style.display = "none"; }
				  
				  document.getElementById('actualMfn').innerHTML = m;
				  document.getElementById('actualInv').innerHTML = i;
				  document.getElementById('actualEst').innerHTML = e;
				  datosIni();
			  }else{
				if(ver=="esBaja"){document.getElementById('esInventario').style.display="block"; }
				var d = document.getElementById('esInventario').style.display;
				if(d=="block"){document.getElementById('buscarInv').disabled="";}
			  	document.getElementById('esEjemplar').innerHTML = '<span class="noexiste">&nbsp;<br>&nbsp;&nbsp;&nbsp;&nbsp;El inventario NO existe<br>&nbsp;</span>';
			  }
		   }		   
	  }	      
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}	
}
