function borrar(id){//alert(id); 
	var r=confirm("Seguro qué desea Eliminar?");
	
	if(r==false){alert("\nNOOOOOO...!\n"); }
	else{
		var tipo = document.getElementById('tipo').innerHTML; tipo = tipo.toLowerCase();
		var parametros = "funcion=baja";
		parametros+= "&id=" + encodeURIComponent(id); //alert(parametros); return;
		ajax = crearInstancia();   
    	if(ajax){
			ajax.abort();
			if(tipo=="doctrina"){var url = "funciones/doctrina.php";}
        	if(tipo=="fallos"){var url = "funciones/fallo.php";}
        	ajax.open("POST",url,true); 
	        ajax.onreadystatechange=function(){
        		if(ajax.readyState==4 && ajax.status==200){
            		var resp = ajax.responseText;
					if(resp==1){
						var nodo = document.getElementById('esListado')
						borraHijos(nodo);
						alert("\nELIMINACIÓN EXITOSA.\n");
						listar("b");						
					}else{
						var msg = "\nERROR al Eliminar.\nInténtelo Nuevamente.\n"
						alert(msg);
					}
				}//(ajax.readyState==4 && ajax.status==200)
        	}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
			ajax.send(parametros);   
			return;
    	}else{alert("No se pudo crear la instancia");}  		
	}//if(r==false)
}

function editar(id){
	document.getElementById('esListado').style.display = "none";
	document.getElementById('esCargar').style.display = "block";
	var tipo = document.getElementById('tipo').innerHTML; tipo = tipo.toLowerCase();	
	if(tipo=="doctrina"){veDivsDoc(); }
	if(tipo=="fallos"){veDivsFal(); }
	limpiar();
	var parametros = "funcion=editar";
	parametros+= "&id=" + encodeURIComponent(id);
	ajax = crearInstancia();   
    if(ajax){
		ajax.abort();
		if(tipo=="doctrina"){var url = "funciones/doctrina.php";}
        if(tipo=="fallos"){var url = "funciones/fallo.php";}
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText;
				var r = resp.split("@@");
				var cant = r[0];
				if(cant==1){
					var id = r[1];
					var boton = document.getElementById('bGrabar');
					boton.value = "Grabar";					
					eval('boton.onclick= function(){validar("m",id)}');
					document.getElementById('fecha').value = r[2];	
					document.getElementById('lanzador').disabled = true;	
					document.getElementById('rte1').contentWindow.document.body.innerHTML = r[7];			
					if(tipo=="doctrina"){
						document.getElementById('titulo').value = r[3];
						document.getElementById('autor').value = r[4];
						document.getElementById('editorial').value = r[5];
						document.getElementById('enlace').value = r[6];						
					}
					if(tipo=="fallos"){
						//$id $fecha $numero $caratula $origen $voces $texto $editorial $enlace;
						document.getElementById('numero').value = r[3];
						document.getElementById('caratula').value = r[4];
						document.getElementById('origen').value = r[5];
						document.getElementById('voces').value = r[6];		
						document.getElementById('editorial').value = r[8];
						document.getElementById('enlace').value = r[9];
					}
					
				}else{alert("\n" + cant + " Registros Encontrados.\n")};
				
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
    }else{alert("No se pudo crear la instancia");}    
	
	
}

function listar(n){//n=m:modificar; n=b:baja n=mb:modificar y eliminar	
	var nodo = document.getElementById('esListado');
	borraHijos(nodo);
	
	nodo.innerHTML = "Buscando...";
	nodo.style.display = "block";
	var tipo = document.getElementById('tipo').innerHTML;
	tipo = tipo.toLowerCase(); //alert(tipo);return;
	
	var parametros = "funcion=buscarTodos";
	parametros+= "&accion=" + encodeURIComponent(n);
	
	var fecha = document.getElementById('fecha').value; 
	
	if(tipo=="fallos"){
		var caratula = document.getElementById('caratula').value; caratula = caratula.trim();
		var voces = document.getElementById('voces').value; voces = voces.trim();
		if(fecha=="" && caratula=="" && voces==""){
			alert("\nERROR: Ingresar algun valor.\n");
			nodo.innerHTML = "";
			nodo.style.display = "none";
			document.getElementById('caratula').focus();
			return;
		}else{
			parametros+= "&caratula=" + encodeURIComponent(caratula);
			parametros+= "&voces=" + encodeURIComponent(voces);
		}
	}
		
	if(tipo=="doctrina"){
		var titulo = document.getElementById('titulo').value; titulo = titulo.trim();
		var autor = document.getElementById('autor').value; autor = autor.trim();
		if(fecha=="" && titulo=="" && autor==""){
			alert("\nERROR: Ingresar algun valor.\n");
			nodo.innerHTML = "";
			nodo.style.display = "none";
			document.getElementById('titulo').focus();
			return;
		}else{
			parametros+= "&titulo=" + encodeURIComponent(titulo);
			parametros+= "&autor=" + encodeURIComponent(autor);
		}
	}
	
	if(fecha=="" && n!="mb"){
		alert("\nERROR: Ingresar Fecha.\n");
		document.getElementById('lanzador').disabled = false;
		document.getElementById('lanzador').focus();	
		document.getElementById('bGrabar').disabled = false;
		document.getElementById('bLimpiar').disabled = false;
		return;
	}else{parametros+="&fecha="+encodeURIComponent(fecha);}
	//alert(parametros); //return;
	ajax = crearInstancia();   
    if(ajax){
		ajax.abort();
		if(tipo=="doctrina"){var url = "funciones/doctrina.php";}
        if(tipo=="fallos"){var url = "funciones/fallo.php";}
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText;
				var r = resp.split("@@");
				var cant = r[0];
				var texto = r[1]; //alert(texto);
				if(cant==0){
					document.getElementById('esListado').innerHTML="NO EXISTEN COINCIDENCIAS"; 
					document.getElementById('lanzador').disabled = false;
					document.getElementById('lanzador').focus();	
				}else{document.getElementById('esListado').innerHTML = texto; }
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
    }else{alert("No se pudo crear la instancia");}     	
}


function validar(n,id){//n=a:alta; n=m:modificar; n=b:baja id:para los casos de modificar y borrar
	//alert(n); return;
	var x = document.characterSet; 
//	alert(x);
	document.normalize();
	document.getElementById('bGrabar').disabled = true;
	document.getElementById('bLimpiar').disabled = true;
	var parametros="";
	switch(n){
		case "a": parametros="funcion=alta"; break;
		case "m": parametros="funcion=modifica"; break;
		case "b": parametros="funcion=baja"; break;
		default: parametros = "???";  break;
	}
		
	var tipo = document.getElementById('tipo').innerHTML;
	if(tipo!=""){
		tipo = tipo.toLowerCase();
		parametros+="&tipo="+tipo;
	}
	
	if(parametros=="???" || tipo==""){
		var msg = "\nERROR en el navegador.\n";
		msg+= "variable parametros: funcion = " + parametros +"\n";
		msg+= "variable tipo= " + tipo +"\n";		
		document.getElementById('bGrabar').disabled = false;
		document.getElementById('bLimpiar').disabled = false;
		alert(msg);
		return; 
	}
		
	if(tipo=="doctrina"){
		var fecha = document.getElementById('fecha').value; 
		if(fecha==""){
			alert("\nERROR: Ingresar Fecha.\n");
			document.getElementById('lanzador').focus();	
			document.getElementById('bGrabar').disabled = false;
			document.getElementById('bLimpiar').disabled = false;
			return;
		}else{parametros+="&fecha="+encodeURIComponent(fecha);}
		
		var titulo = document.getElementById('titulo').value.comillas(); 
		if(titulo==""){
			alert("\nERROR: Ingresar Título.\n");
			document.getElementById('bGrabar').disabled = false;
			document.getElementById('bLimpiar').disabled = false;
			document.getElementById('titulo').focus();
			return;
		}else{
			//titulo = titulo.comillas();
			document.getElementById('titulo').value = titulo;
			parametros+="&titulo="+encodeURIComponent(titulo);
		}
		
		var autor = document.getElementById('autor').value.trim().comillas(); 
		if(autor==""){
			alert("\nERROR: Ingresar Autor.\n");
			document.getElementById('bGrabar').disabled = false;
			document.getElementById('bLimpiar').disabled = false;
			document.getElementById('autor').focus();
			return;
		}else{parametros+="&autor="+encodeURIComponent(autor);}		
		
		var editorial = document.getElementById('editorial').value; 
		if(editorial==""){
			alert("\nERROR: Ingresar Editorial.\n");
			document.getElementById('bGrabar').disabled = false;
			document.getElementById('bLimpiar').disabled = false;
			document.getElementById('editorial').focus();
			return;
		}else{parametros+="&editorial="+encodeURIComponent(editorial);}		
		
		var enlace = document.getElementById('enlace').value; enlace = enlace.trim();
		parametros+="&enlace="+encodeURIComponent(enlace);		
		
	}
	
	if(tipo=="fallos"){
		var fecha = document.getElementById('fecha').value; 
		if(fecha==""){
			alert("\nERROR: Ingresar Fecha.\n");
			document.getElementById('bGrabar').disabled = false;
			document.getElementById('bLimpiar').disabled = false;
			document.getElementById('lanzador').focus();
			return;
		}else{parametros+="&fecha="+encodeURIComponent(fecha);}
		
		var numero = document.getElementById('numero').value.trim().comillas();
		parametros+="&numero="+encodeURIComponent(numero);
		
		var caratula = document.getElementById('caratula').value.trim().comillas(); 
		if(caratula==""){
			alert("\nERROR: Ingresar Carátula.\n");
			document.getElementById('bGrabar').disabled = false;
			document.getElementById('bLimpiar').disabled = false;
			document.getElementById('caratula').focus();
			return;
		}else{
			
			
			document.getElementById('caratula').value = caratula;
			parametros+="&caratula="+encodeURIComponent(caratula);}
		
		var voces = document.getElementById('voces').value.trim().comillas(); 
		if(voces==""){
			alert("\nERROR: Ingresar Voces.\n");
			document.getElementById('bGrabar').disabled = false;
			document.getElementById('bLimpiar').disabled = false;
			document.getElementById('voces').focus();
			return;
		}else{parametros+="&voces="+encodeURIComponent(voces);}
		
		var origen = document.getElementById('origen').value; 
		parametros+="&origen="+encodeURIComponent(origen);
		
		var editorial = document.getElementById('editorial').value; 
		if(editorial==""){
			alert("\nERROR: Ingresar Editorial.\n");
			document.getElementById('bGrabar').disabled = false;
			document.getElementById('bLimpiar').disabled = false;
			document.getElementById('editorial').focus();
			return;
		}else{parametros+="&editorial="+encodeURIComponent(editorial);}
		
		var enlace = document.getElementById('enlace').value; //enlace = enlace.trim();
		parametros+="&enlace="+ encodeURIComponent(enlace);
	}
	
	var texto = document.getElementById('rte1').contentWindow.document.body.innerHTML;
	if(enlace=="" && (texto=="" || texto=="<br>")){
		alert("\nERROR Ingresar Texto.\n"); 
		document.getElementById('bGrabar').disabled = false;
		document.getElementById('bLimpiar').disabled = false;
		return;
	}else{
		var esIframe = document.getElementById('conFrm');
		var t = esIframe.getElementsByTagName('*');
		//var t = $('ori').textContent;
		//sinEstilos(t);
		//document.getElementById('rte1').contentWindow.document.body.innerHTML = document.getElementById('rte1').contentWindow.document.body.innerHTML.sincomillas();
		var texto = document.getElementById('rte1').contentWindow.document.body.innerHTML;
		texto = texto.comillas();
		document.getElementById('rte1').contentWindow.document.body.innerHTML = texto;
		parametros+="&texto="+encodeURIComponent(texto); 
	}
	//alert(rte1); return;
	if(id > 0 &&(n=="m" || n=="b")){parametros+="&id="+encodeURIComponent(id); }
	
	abm(parametros,tipo,n);	
}

function abm(parametros,tipo,n){//n=a:alta; n=m:modificar; n=b:baja
	var msg = "";
	switch(n){
		case "a": msg = "GRABACION "; break;
		case "m": msg = "MODIFICACION "; break;
		case "b": msg = "ELIMINACION "; break;
	}
	//alert(parametros); //return;
    ajax = crearInstancia();   
    if(ajax){
		ajax.abort();
		if(tipo=="doctrina"){var url = "funciones/doctrina.php";}
        if(tipo=="fallos"){var url = "funciones/fallo.php";}
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
            	var o = document.getElementById('esListado')
				borraHijos(o)
				document.getElementById('bGrabar').disabled = false;
				document.getElementById('bLimpiar').disabled = false;
				var resp = ajax.responseText;			
				//alert(resp);					
				var r = resp.split("@@");
				var cant = r[0];
				var texto = r[1];
				if(cant==1){
					msg = "\n" + msg + "EXITOSA.\n";
				}else{
					msg = "\nERROR: " + msg + "DEFECTUOSA.\n";
				}
				if(n=="a"){//caso de alta
					document.getElementById('esCargar').style.display = "block";
					o.style.display = "none";
					limpiar();
					//o.innerHTML = texto;
					//alert(msg);
				}
				if(n=="m"){//caso de modificacion
					document.getElementById('esCargar').style.display = "none";
					o.style.display = "block";
					o.innerHTML = texto;
				}
				alert(msg);
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
    }else{alert("No se pudo crear la instancia");}       
}

function esHoy(){
	//Poner Fecha Automáticamente
	var hoy = new Date();
	var dd = hoy.getDate();
	var mm = hoy.getMonth();
	var mm = mm + 1;
	//alert(mm);
	var aa = hoy.getYear();
	if(aa < 2000){aa += 1900;}
	
	if(dd<10){dd="0"+dd;}
	if(mm<10){mm="0"+mm;}	
	var fe= dd + "/" + mm + "/" + aa;	
	//document.getElementById('fecha').value = fe;
	return fe;
}

function limpiar(){
	document.getElementById('fecha').value = "";
	document.getElementById('titulo').value = "";
	document.getElementById('autor').value = "";
	document.getElementById('numero').value = "";
	document.getElementById('caratula').value = "";
	document.getElementById('voces').value = "";
	document.getElementById('origen').value = "";
	document.getElementById('editorial').value = "";
	document.getElementById('enlace').value = "";
	document.getElementById('rte1').contentWindow.document.body.innerHTML=""; //borra en iframe		
	var ver = document.getElementById('dFec').style.display; 
	if(ver!="none"){
		var tipo = document.getElementById('tipo');
		if(tipo=="DOCTRINA"){document.getElementById('titulo').focus(); }
		if(tipo=="FALLOS"){document.getElementById('numero').focus(); }
	}
	var listado = document.getElementById('esListado');
	if(document.getElementById('esTit').innerHTML != "CONSULTAR FALLOS"){
		document.getElementById('fecha').value = esHoy(); 
	}
	borraHijos(listado);	
	return;
}

function ocultarDivs(){
	document.getElementById('dDiv').style.display = "none";
	document.getElementById('dFec').style.display = "none";
	document.getElementById('dTit').style.display = "none";
	document.getElementById('dAut').style.display = "none";
	document.getElementById('dNum').style.display = "none";
	document.getElementById('dCar').style.display = "none";
	document.getElementById('dVocB').style.display = "none";
	document.getElementById('dVoc').style.display = "none";
	document.getElementById('dOri').style.display = "none";
	document.getElementById('dEdi').style.display = "none";
	document.getElementById('dEnl').style.display = "none";
	document.getElementById('dTex').style.display = "none";
	document.getElementById('dBot').style.display = "none";
	return;
	
}

function veDivsDoc(){
	document.getElementById('dFec').style.display = "block";
	document.getElementById('dTit').style.display = "block";
	document.getElementById('dAut').style.display = "block";
	document.getElementById('dEdi').style.display = "block";
	document.getElementById('dEnl').style.display = "block";
	document.getElementById('dTex').style.display = "block";
	if(ieVer > 0){
		document.getElementById('dDiv').style.display = "block"; 
		document.getElementById('dBot').style.display = "block";
	}else{
		document.getElementById('dDiv').style.display = "block"; 
		document.getElementById('dBot').style.display = "block"; 
	}		
	document.getElementById('bGrabar').disabled = false;
	document.getElementById('bLimpiar').disabled = false;
	return;
}

function veDivsFal(){
	document.getElementById('dFec').style.display = "block";
	document.getElementById('dNum').style.display = "block";
	document.getElementById('dCar').style.display = "block";
	document.getElementById('dVocB').style.display = "block";
	document.getElementById('dVoc').style.display = "block";
	document.getElementById('dOri').style.display = "block";
	document.getElementById('dEdi').style.display = "block";
	document.getElementById('dEnl').style.display = "block";
	document.getElementById('dTex').style.display = "block";
	if(ieVer > 0){
		document.getElementById('dDiv').style.display = "block"; 
		document.getElementById('dBot').style.display = "block";
	}else{
		document.getElementById('dDiv').style.display = "block"; 
		document.getElementById('dBot').style.display = "block"; 
	}	
	document.getElementById('bGrabar').disabled = false;
	document.getElementById('bLimpiar').disabled = false;
	return;
}

function borra(id){
	document.getElementById(id).value = "";
	document.getElementById(id).focus();
}


function cancela(){
	document.getElementById('fecha').value = esHoy(); //fun.js
	document.getElementById('fecha2').value = esHoy(); //fun.js
	var nodo = document.getElementById('esListadoD');
	borraHijos(nodo);
	nodo.style.display = "none";
	document.getElementById('esDiario').style.display = "none";
	limpiar();
	document.getElementById('esTit').style.display = "none";
	document.getElementById('esCargar').style.display = "none";
	nodo = document.getElementById('esListado');
	borraHijos(nodo);
	nodo.style.display = "none";
	document.getElementById('menuv').style.display = "none";
	document.getElementById('tipo').innerHTML = "&nbsp;";
	document.getElementById('derecha').style.display = "none";
}

function sinEstilos(todo){
  var i = todo.length;
  var j, is_hidden;

  // Presentational attributes.
  var attr = [
    'align',
    'background',
    'bgcolor',
    'border',
    'cellpadding',
    'cellspacing',
    'color',
    'face',
    'height',
    'hspace',
    'marginheight',
    'marginwidth',
    'noshade',
    'nowrap',
    'valign',
    'vspace',
    'width',
    'vlink',
    'alink',
    'text',
    'link',
    'frame',
    'frameborder',
    'clear',
    'scrolling',
    'style',
    'class'
  ];

  var attr_len = attr.length;

  while (i--) {//alert(todo[100]); return;
    is_hidden = (todo[i].style.display === 'none');

    j = attr_len;

    while (j--) {
      todo[i].removeAttribute(attr[j]);
    }

    // Re-hide display:none elements,
    // so they can be toggled via JS.
    if (is_hidden) {
      todo[i].style.display = 'none';
      is_hidden = false;
    }
  }
}
