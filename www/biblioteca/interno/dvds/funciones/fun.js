// JavaScript Document
function verActualizar(v){
	limpiarTodo();
	noVer();
	var botonera = '<input name="bLimpiarA" type="button" id="bLimpiarA" value="Borrar" class="boton" ';
	botonera+= 'onclick="limpiarActualiza()" />';	
	document.getElementById('sonDatos').style.display = "block"; 
	document.getElementById('divTit').style.display = "block";
	document.getElementById('divAut').style.display = "block";
	document.getElementById('divUbi').style.display = "block";
	document.getElementById('divCop').style.display = "block";
	document.getElementById('divFor').style.display = "block";
	switch(v){
		case "alta":
			document.getElementById('divId').style.display = "none";
			document.getElementById('actualiza').innerHTML = "<br>&nbsp;&nbsp;&nbsp;CARGAR VIDEO";
			var boton = '<hr><input name="bCargar" type="button" id="bCargar" value="Cargar" class="boton" onclick="validaAct(\'a\')" />'; //a=alta 
			document.getElementById('tituloAct').focus();
			botonera = boton + botonera;
			document.getElementById('botActualizar').innerHTML = botonera;
			document.getElementById('sonDatos').style.display = "block"; 
			ultimaUbica();
		break;
		case "edita":		
			document.getElementById('divId').style.display = "block";
			document.getElementById('actualiza').innerHTML = "<br>&nbsp;&nbsp;&nbsp;MODIFICAR VIDEO";
			var boton = '<hr><input name="bModificar" type="button" id="bModificar" value="Modificar" class="boton" onclick="validaAct(\'m\')" />'; //a=modificar 
			document.getElementById('tituloAct').focus();
			botonera = boton; //+ botonera;
			document.getElementById('botActualizar').innerHTML = botonera;
			document.getElementById('sonDatos').style.display = "block"; 
			document.getElementById('divCop').style.display = "none";
		break;
	}	
	if(v=="n"){document.getElementById('sonDatos').style.display = "none"; }	
	return;
}

function validarId(v){
	var ubicacion = document.getElementById('identificador').value;	
	document.getElementById('esRespuesta').innerHTML = "";
	document.getElementById('identificador').disabled = false;
	ubicacion = ubicacion.trim();
	if(ubicacion==""){
		alert("\nERROR: Ingresar Ubicacion.\n");
		document.getElementById('identificador').focus();
		return;
	}else{
		if(ubicacion>0 && ubicacion < 1000000){
			document.getElementById('identificador').value = ubicacion;			
			buscarId();		
		}else{
			alert("\nERROR: Ingresar Ubicacion Valida.\n");
			document.getElementById('identificador').focus();
			return;
		}
	}	
}

function verBuscar(v){
	limpiarTodo();
	noVer();
	if(v=="s"){
		document.getElementById('esBusqueda').style.display = "block"; 
		document.getElementById('autorBus').focus();
	}
	if(v=="n"){document.getElementById('esBusqueda').style.display = "none"; }
	if(v=="todo"){
		document.getElementById('esBusqueda').style.display = "none";
		buscar();
	}
	return;
}

function noVer(){
	document.getElementById('esBusqueda').style.display = "none";
	document.getElementById('sonDatos').style.display = "none";
	document.getElementById('esPrestamo').style.display = "none";
}

function validaAct(v){ 
	var parametros = "funcion=" + v; 
	if(v=="m"){
		var id = document.getElementById('identificador').value;
		parametros+="&id=" + encodeURIComponent(id);
	}
	var titulo = document.getElementById('tituloAct').value;
	titulo = titulo.trim();
	if(titulo==""){
		alert("\nERROR: Ingresar Titulo.\n");
		document.getElementById('tituloAct').focus();
		return;
	}else{parametros+="&titulo=" + encodeURIComponent(titulo); }
	var autor = document.getElementById('autorAct').value;
	autor = autor.trim();
	if(autor==""){
		alert("\nERROR: Ingresar Autor/es.\n");
		document.getElementById('autorAct').focus();
		return;
	}else{parametros+="&autor=" + encodeURIComponent(autor); }
	var ubicacion = document.getElementById('ubicaAct').value;
	ubicacion = ubicacion.trim();
	if(ubicacion==""){
		alert("\nERROR: Ingresar Ubicacion.\n");
		document.getElementById('ubicaAct').focus();
		return;
	}else{parametros+="&ubicacion=" + encodeURIComponent(ubicacion); } 
	var copias = document.getElementById('copiasAct').value;	
	parametros+="&copias=" + encodeURIComponent(copias);
	var formato = document.getElementById('formaAct').value;
	parametros+="&formato=" + encodeURIComponent(formato); //alert(parametros); return;
	
	ajax = crearInstancia();   
    if(ajax){
    	ajax.abort();
        var url = "funciones/abm.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
        		var resp = ajax.responseText;
				document.getElementById('sonDatos').style.display = "none";
				document.getElementById('esRespuesta').innerHTML = resp;				
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        ajax.send(parametros);   
     	return;
    }else{alert("No se pudo crear la instancia");}    	
}

function limpiarTodo(){
	document.getElementById('autorBus').value = "";
	document.getElementById('autorAct').value = "";
	document.getElementById('tituloBus').value = "";
	document.getElementById('tituloAct').value = "";
	document.getElementById('ubicacion').value = "";
	document.getElementById('ubicaAct').value = "";
	document.getElementById('copiasAct').value = "1";
	document.getElementById('formaAct').value = "D.V.D.";
	document.getElementById('actualiza').innerHTML = "";
	document.getElementById('esRespuesta').innerHTML = "";
	limpiarActualiza();
	limpiarPrestamos();
	return;
}

function limpiarPrestamos(){
	document.getElementById('apellido').value = "";
	document.getElementById('nombre').value = "";
	document.getElementById('domicilio').value = "";	
	document.getElementById('telefono').value = "";
	return;
}

function limpiarActualiza(){
	document.getElementById('identificador').value = "";
	document.getElementById('tituloAct').value = "";
	document.getElementById('autorAct').value = "";
	document.getElementById('ubicaAct').value = "";
	document.getElementById('copiasAct').value = "1";
	document.getElementById('formaAct').value = "D.V.D.";
	return;
}

function validaBus(){
	var autor = document.getElementById('autorBus').value;
	autor = autor.trim();
	if(autor!=""){document.getElementById('autorBus').value = autor; }
	
	var titulo = document.getElementById('tituloBus').value;
	titulo = titulo.trim();
	if(titulo!=""){document.getElementById('tituloBus').value = titulo; }
	
	var ubicacion = document.getElementById('ubicacion').value;
	ubicacion = ubicacion.trim();
	if(ubicacion!=""){
		if(ubicacion > 0 && ubicacion < 10000){document.getElementById('ubicacion').value = ubicacion }
		else{
			alert("\nERROR: Ingresar Ubicacion Valida\n");
			document.getElementById('ubicacion').focus();
			return;
		}
	}
		
	if(autor=="" && titulo=="" && ubicacion==""){
		validar = false;
		alert("ERROR: Ingresar Al Menos Un Dato.");
		document.getElementById('autorBus').focus();
		return;
	}else{buscar();	}
}


function verIdentificador(v){
	noVer();
	limpiarTodo();
	
	document.getElementById('sonDatos').style.display = "block";
	document.getElementById('divId').style.display = "block";
	document.getElementById('identificador').disabled = false;
	document.getElementById('divTit').style.display = "none";
	document.getElementById('divAut').style.display = "none";
	document.getElementById('divUbi').style.display = "none";
	document.getElementById('divCop').style.display = "none";
	document.getElementById('divFor').style.display = "none";
	var botonera = '<input name="bLimpiarId" type="button" id="bLimpiarId" value="Borrar" class="boton" ';
	botonera+= 'onclick="limpiarIde()" />';	
	switch(v){
		case "editar":
			var boton = '<hr><input name="bEditar" type="button" id="bEditar" value="Buscar" class="boton" ';
			boton+= 'onclick="validarId(\'edita\')" />';		
			document.getElementById('actualiza').innerHTML = "<br>&nbsp;&nbsp;&nbsp;MODIFICAR"
		break;
		case "prestar":
			var boton = '<hr><input name="bPrestamo" type="button" id="bPrestamo" value="Buscar" class="boton" ';
			boton+= 'onclick="muestra(\'p\')" />';		
			document.getElementById('actualiza').innerHTML = "<br>&nbsp;&nbsp;&nbsp;PR&Eacute;STAMOS";
		break;
		case "devolver":
			var boton = '<hr><input name="bDevolucion" type="button" id="bDevolucion" value="Devolver" class="boton" ';
			boton+= 'onclick="verActualizar(\'devuelve\')" />';		
			document.getElementById('actualiza').innerHTML = "<br>&nbsp;&nbsp;&nbsp;DEVOLUCI&Oacute;N";		
		break;
		case "copiar":
			var boton = '<hr><input name="bCopia" type="button" id="bCopia" value="Buscar" class="boton" ';
			boton+= 'onclick="muestra(\'c\')" />';		
			document.getElementById('actualiza').innerHTML = "<br>&nbsp;&nbsp;&nbsp;DUPLICAR UNIDAD";		
		break;
		case "borrarCopia":
			var boton = '<hr><input name="bCopia" type="button" id="bCopia" value="Buscar" class="boton" ';
			boton+= 'onclick="muestra(\'bc\')" />';		
			document.getElementById('actualiza').innerHTML = "<br>&nbsp;&nbsp;&nbsp;ELIMINAR COPIA";		
		break;
		case "borrar":
			var boton = '<hr><input name="bElimina" type="button" id="bElimina" value="Buscar" class="boton" ';
			boton+= 'onclick="muestra(\'e\')" />';		
			document.getElementById('actualiza').innerHTML = "<br>&nbsp;&nbsp;&nbsp;BORRAR VIDEO";		
		break;
		default:
			alert("ERROR: ");
			return;
		break;
	}
	
	botonera = boton + botonera;
	document.getElementById('botActualizar').innerHTML = botonera;
	document.getElementById('identificador').focus();			
}


function limpiarIde(){	
	document.getElementById('esRespuesta').innerHTML = "";
	document.getElementById('identificador').value = "";
	return;
}
//***************************************************************
// BUSCAR
//***************************************************************
function buscar(){
	var parametros = "funcion=buscar";
	var autor = document.getElementById('autorBus').value;	
	if(autor!=""){parametros+= "&autor=" + encodeURIComponent(autor); }
	var titulo = document.getElementById('tituloBus').value;
	if(titulo!=""){parametros+= "&titulo=" + encodeURIComponent(titulo); }
	var ubicacion = document.getElementById('ubicacion').value;
	if(ubicacion!=""){parametros+= "&ubicacion=" + encodeURIComponent(ubicacion); }
	//alert(parametros); return;
	document.getElementById('esRespuesta').innerHTML = "<h2>BUSCANDO...</h2>";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/buscar.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){  
			var resp =ajax.responseText; //alert(resp);	//return;
			if(resp!=""){ 
				document.getElementById('esRespuesta').innerHTML = resp;				
			}else{
				document.getElementById('esRespuesta').innerHTML = "Sin Coincidencias";
			}			
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}


function buscarId(){
	var parametros = "funcion=buscarId";
	var ubicacion = document.getElementById('identificador').value;	
	parametros+= "&ubicacion=" + encodeURIComponent(ubicacion); 
	//alert(parametros); return;
	document.getElementById('esRespuesta').innerHTML = "<h2>BUSCANDO...</h2>";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/buscar.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){  
			var resp =ajax.responseText; //alert(resp);	//return;
			//resp = decodeURIComponent(resp);
			res = resp.replace(/\n/g, "");  //reemplazar saltos de página
			res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
			re = res.split("@@");
			//$id_dvd."@@".$tit."@@".$aut."@@".$ubi."@@".$cop."@@".$for)
			var id = re[0];
			var ti = re[1];
			if(id > 0){				
				var au = re[2];
				var ub = re[3];
				var co = re[4];
				var fo = re[5];
				verActualizar("edita");
				document.getElementById('identificador').value = id;
				document.getElementById('identificador').disabled = true;
				document.getElementById('tituloAct').value = ti;
				document.getElementById('autorAct').value = au;
				document.getElementById('ubicaAct').value = ub;
				document.getElementById('copiasAct').value = co;
			}else{//(id > 0)
				document.getElementById('esRespuesta').innerHTML = "<h2>"+ti+"</h2>";
			}//(id > 0)
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

function muestra(a){//a='e':elimina; a='p':presta; a='c':agregar copia; a='bc':borrar copia,
	var ubicacion = document.getElementById('identificador').value;	
	ubicacion = ubicacion.trim(); 		
	var esPrestamo = document.getElementById('esPrestamo');
	if(esPrestamo){
		esPrestamo.style.display = "none";
	}
	if(ubicacion > 0 && ubicacion < 1000000){		
		var parametros = "funcion=buscarId";
		parametros+= "&ubicacion=" + encodeURIComponent(ubicacion); 
		document.getElementById('esRespuesta').innerHTML = "<h2>BUSCANDO...</h2>";
		ajax = crearInstancia();   
    	if(ajax){
        	ajax.abort();
            var url = "funciones/buscar.php";
            ajax.open("POST",url,true); 
            ajax.onreadystatechange=function(){
            	if(ajax.readyState==4 && ajax.status==200){
                    var resp = ajax.responseText;					
					res = resp.replace(/\n/g, "");  //reemplazar saltos de página
					res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
					re = res.split("@@");
					//$id_dvd."@@".$tit."@@".$aut."@@".$ubi."@@".$cop."@@".$for)
					var id = re[0];
					var ti = re[1];
					if(id > 0){				
						var au = re[2];
						var ub = re[3];
						var co = re[4];
						var fo = re[5];
					
						if(a=="e"){var fila = '<br><h2>&nbsp;&nbsp;ELIMINAR</h2>'; }
						if(a=="c"){var fila = '<br><h2>&nbsp;&nbsp;DUPLICAR</h2>'; }
						if(a=="bc" || a=="p"){var fila = '<hr>'; }
						fila+= '<div class="subcolumns coolsubcol">';
						//fila+= '<div class="c08l"><div class="subc"><h5>Id.</h5></div></div>';
						fila+= '<div class="c08l"><div class="subc"><h5>Ubica.</h5></div></div>';
						fila+= '<div class="c38l"><div class="subc"><h5>T&iacute;tulo</h5></div></div>';
						fila+= '<div class="c38l"><div class="subc"><h5>Autor</h5></div></div>';
						fila+= '<div class="c08l"><div class="subc"><h5>Forma</h5></div></div>';
						fila+= '<div class="c08l"><div class="subc"><h5>Copias</h5></div></div>';
						fila+= '</div>';		
						fila+= '<div class="subcolumns filas">';
						//fila+= '<div class="c08l"><div class="subcs"><h5>' + id + '</h5></div></div>';
						fila+= '<div class="c08l"><div class="subcs"><h5>' + ub + '</h5></div></div>';
						fila+= '<div class="c38l"><div class="subcf"><h5>' + ti + '</h5></div></div>';
						fila+= '<div class="c38l"><div class="subcf"><h5>' + au + '</h5></div></div>';
						fila+= '<div class="c08l"><div class="subcs"><h5>' + fo + '</h5></div></div>';
						fila+= '<div class="c08l"><div class="subcs"><h5>' + co + '</h5></div></div>';
						fila+= '</div>';					
						fila+= '<br>';
						fila+= '<div id="enlace" style="text-align:right; padding:5px; display:block; ">';
						if(a=="e"){fila+= '<a href="#" onclick="borrar(' + id + ')">ELIMINAR</a>'; }
						if(a=="c"){fila+= '<a href="#" onclick="duplicar(' + id + ',' + co + ',' + ub + ')">DUPLICAR</a>'; }						
						fila+= '</div>';		
					}else{
						fila = "<h1>&nbsp;&nbsp;REGISTRO INEXISTENTE.</h1>";
						document.getElementById('identificador').focus();
					}
					
					document.getElementById('esRespuesta').innerHTML = fila;						
					if(a=="bc"){verCopias(id,'bc'); }
					if(a=="p"){verCopias(id,'p'); }					
					
                }//(ajax.readyState==4 && ajax.status==200)
            }//function()
            ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
            ajax.send(parametros);   
      		return;
    	}else{alert("No se pudo crear la instancia");}       
		
	}else{//(ide > 0 && ide < 1000000)
		alert("\nERROR: Ingresar un Identificador Valido.\n");
		document.getElementById('identificador').focus();
		return;
	} //(ide > 0 && ide < 1000000)
}

function verCopias(id,a){//a='bc':borra copia
	var parametros = "funcion=verCopias";
	parametros+= "&id=" + encodeURIComponent(id); 
	parametros+= "&enlace=" + encodeURIComponent(a);	
	var respuesta = document.getElementById('esRespuesta').innerHTML;
	ajax = crearInstancia();   
    if(ajax){
        ajax.abort();
        var url = "funciones/buscar.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
             	var resp = ajax.responseText;
				respuesta+= resp;
				document.getElementById('esRespuesta').innerHTML = respuesta;				
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}


function eliminarCopia(id_dvd, id_unidad){
	var mensaje = "\nSEGURO QUE DESEA ELIMINAR?\n";	
	var r = confirm(mensaje)
		if(r==true){
			var parametros = "funcion=ec";
			parametros+= "&id_dvd=" + encodeURIComponent(id_dvd); 	
			parametros+= "&id_unidad=" + encodeURIComponent(id_unidad); 	
			ajax = crearInstancia();   
			if(ajax){
				ajax.abort();
				var url = "funciones/abm.php";
				ajax.open("POST",url,true); 
				ajax.onreadystatechange=function(){
					if(ajax.readyState==4 && ajax.status==200){
						//$co"@@".$afectados."@@".$afe;
						var resp = ajax.responseText;							
						res = resp.replace(/\n/g, "");  //reemplazar saltos de página
						res = res.replace(/\\/g, ""); //reemplazar slash delante de comillas
						re = res.split("@@");
						var co = re[0];
						var afectados = re[1];
						var afe = re[2];
						var mensaje = "";
						if(co==0){
							if(afectados==1){
								if(afe==1){mensaje = "ELIMINACION EXITOSA";  }
								else{mensaje = "ERROR AL ELIMINAR DE LA TABLA dvds"; }
								document.getElementById('esRespuesta').innerHTML = '<b>&nbsp;&nbsp;&nbsp;' + mensaje + '</b>';
							}else{mensaje = "ERROR EL REGISTRO NO HA SIDO ELIMINADO"; }
						}else{
							if(co>0){
								if(afectados==1){
									if(afe==1){
										mensaje = "ELIMINACION EXITOSA"; 
										muestra('bc');
									}
									else{mensaje = "ERROR AL MODIFICAR DE LA TABLA dvds"; }
								}else{mensaje = "ERROR EL REGISTRO NO HA SIDO ELIMINADO"; }
							}
						}						
					}//(ajax.readyState==4 && ajax.status==200)
				}//function()
				ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
				ajax.send(parametros);   
				return;
			}else{alert("No se pudo crear la instancia");} 
		}else{alert("\nNOOOOOOO.\n"); }
}



function borrar(id){
	var mensaje = "\nSEGURO QUE DESEA BORRAR?\n";
	mensaje+= "SI HUBIESEN COPIAS TAMBIEN SERAN ELIMINADAS\n";
	var r = confirm(mensaje)
	if(r==true){
		var parametros = "funcion=b";
		parametros+= "&ide=" + encodeURIComponent(id); 
		document.getElementById('esRespuesta').innerHTML = "<h2>ESPERE...</h2>";
		ajax = crearInstancia();   
    	if(ajax){
        	ajax.abort();
            var url = "funciones/abm.php";
            ajax.open("POST",url,true); 
            ajax.onreadystatechange=function(){
            	if(ajax.readyState==4 && ajax.status==200){
                	var resp = ajax.responseText;
					if(resp==1){						
						document.getElementById("esRespuesta").innerHTML = "";
						document.getElementById("sonDatos").style.display = "none";
						alert("\nELIMINACION EXITOSA.\n");
						verIdentificador('borrar');
					}
                }//(ajax.readyState==4 && ajax.status==200)
            }//function()
            ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
            ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  
	}else{alert("\nNOOOOOOO.\n"); }
}


function prestar(id_dvd, id_unidad){
	// alert(id_dvd); alert(id_unidad); return;
	var apellido = document.getElementById('apellido').value;
	var nombre = document.getElementById('nombre').value;
	var domicilio = document.getElementById('domicilio').value;
	var telefono = document.getElementById('telefono').value;
	
	
	
	var parametros = "funcion=p";
	parametros+= "&ide=" + encodeURIComponent(id); 
	document.getElementById('esRespuesta').innerHTML = "<h2>ESPERE...</h2>";
	ajax = crearInstancia();   
    if(ajax){
        ajax.abort();
        var url = "funciones/prestamos.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
             	var resp = ajax.responseText;
				
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}

function ultimaUbica(){
	var parametros = "funcion=ultimaUbica";	
	ajax = crearInstancia();   
    if(ajax){
        ajax.abort();
        var url = "funciones/buscar.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
             	var resp = ajax.responseText;
				document.getElementById('ubicaAct').value = resp;
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}


function duplicar(id,co,ub){
	document.getElementById('enlace').innerHTML = "";
	var parametros = "funcion=duplicar";	
	parametros+= "&id=" + encodeURIComponent(id); 
	co = co + 1;
	parametros+= "&copias=" + encodeURIComponent(co); 
	parametros+= "&ubicacion=" + encodeURIComponent(ub);
	//alert(parametros); return;
	document.getElementById('esRespuesta').innerHTML = "<h2>ESPERE...</h2>";
	ajax = crearInstancia();   
    if(ajax){
        ajax.abort();
        var url = "funciones/abm.php";
        ajax.open("POST",url,true); 
        ajax.onreadystatechange=function(){
        	if(ajax.readyState==4 && ajax.status==200){
             	var resp = ajax.responseText;
				document.getElementById('esRespuesta').innerHTML = resp;
            }//(ajax.readyState==4 && ajax.status==200)
        }//function()
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
        ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}

function verPrestar(id_dvd, id_unidad, unidad){
	//alert(id_dvd); alert(id_unidad);
	document.getElementById('esPrestamo').style.display = "block";
	document.getElementById('sonCopias').innerHTML = "<b>&nbsp;&nbsp;&nbsp;Unidad:&nbsp;&nbsp;" + unidad + "</b><br>&nbsp;<br>";
	document.getElementById('apellido').focus();
	var bPrestar = document.getElementById('bPrestar');
	eval('bPrestar.onclick = function(){prestar(' + id_dvd + ',' + id_unidad +')}')
	
}