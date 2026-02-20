// JavaScript Document
function valeFallo(){
	var fecha = document.getElementById('fecha').value; //obligatorio
	var numero = document.getElementById('txtNumero').value; //no obligatorio
	var caratula = document.getElementById('txtCaratula').value; //obligatorio
	var voces = document.getElementById('txtVoces').value; //obligatorio
	var origen = document.getElementById('txtOrigen').value; //obligatorio
	var fuente = document.getElementById('txtFuente').value; //obligatorio
	updateRTEs();
	var texto = document.RTEDemo.rte1.value;//obligatorio
	
	if(fecha==""){
		alert("ERROR: Ingresar Fecha.\n");
		document.getElementById('fecha').focus();
		return;		
	}else{//fecha
		if(caratula==""){
			alert("ERROR: Ingresar Carátula.\n");
			document.getElementById('txtCaratula').focus();
			return;
		}else{//caratula
			if(voces==""){
				alert("ERROR: Ingresar Voces.\n");
				document.getElementById('txtVoces').focus();
				return;
			}else{//voces
				if(origen==""){
					alert("ERROR: Ingresar Origen.\n");
					document.getElementById('txtOrigen').focus();
					return;
				}else{//origen
					if(fuente==""){
						alert("ERROR: Ingresar Fuente.\n");
						document.getElementById('txtFuente').focus();
						return;
					}else{//fuente
						if(texto==""){
							alert("ERROR: Ingresar Texto del Fallo.\n");						
							return;
						}else{//texto
							buscaDiario(fecha);
							//grabaFallo(fecha,numero,caratula,voces,origen,fuente,texto);
						}//texto					
					}//fuente
				}//origen
			}//voces
		}//caratula
	}//fecha	
}//function

function grabaFallo(fecha,numero,caratula,voces,origen,fuente,texto){
	var parametros = "fecha=" + fecha;
	parametros += "&numero=" + numero;
	parametros += "&caratula=" + caratula;
	parametros += "&voces=" + voces;
	parametros += "&origen=" + origen;
	parametros += "&fuente=" + fuente;
	parametros += "&texto=" + texto;
	parametros += "&funcion=grabaFallo";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaFallo;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaFallo(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("GRABACIÓN EXITOSA.\n");
			borraFallo();
		}
		else{alert("ERROR al Grabar.\n");}
	}
}

function borraFallo(){
	//fecha,numero,caratula,voces,origen,fuente,texto
	document.getElementById('txtNumero').value = "";
	document.getElementById('txtCaratula').value = "";
	document.getElementById('txtVoces').value = "";
	document.getElementById('txtOrigen').value = "";
	document.getElementById('txtFuente').value = "";
	frames['rte1'].document.body.innerHTML = "";
}

function armaFallos(fecha){
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=armaFallos";
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eArmaFallos;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eArmaFallos(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//alert(re);
		if(re!="0"){
			document.getElementById('sonFallos').innerHTML = re;			
		}
		else{
			//alert("ERROR al Leer Tabla bol_fallos.\n");
			document.getElementById('sonFallos').innerHTML = "";
		}		
	}
}

function abrirFallo(id){
	// if(ventana_secundaria){ventana_secundaria.close();}
	 var URL = "verFallo.php?id=" + id;
	 //guardo la referencia de la ventana para poder utilizarla luego
	 ventana_secundaria = window.open(URL,"miventana","width=750,height=500,top=25,left=5,menubar=yes,directories=no,location=yes,status=no,toolbar=no,scrollbars=yes")
}

function buscaFallo(id){
	//alert("id: "+id);
	var parametros = "id=" + id;
	parametros += "&funcion=buscaFallo";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaFallo;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaFallo(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		re = re.split("@");
		var datos = re[0];
		var texto = re[1];
		var sala = re[2];
		//if(sala==1){return;}
		if(datos!=""){
			document.getElementById('sonDatos').innerHTML = datos;
			document.getElementById('esTexto').innerHTML = texto;			
		}else{//datos!=""
			document.getElementById('sonDatos').innerHTML = "";
			document.getElementById('esTexto').innerHTML = "";		
			alert("ERROR: Imposible Encontrar Fallo Citado.\n");
		}//datos!=""		
	}
}


function editaFallo(id){
	var parametros = "id=" + id;
	parametros += "&funcion=editaFallo";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eEditaFallo;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEditaFallo(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		//echo $id."@".$fecha."@".$numero."@".$caratula."@".$origen."@".$voces."@".$texto."@".$fuente;
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re!=""){
			re = re.split("@");
			var id = re[0];
			document.getElementById('id').value = id;
			var fecha = re[1];
			document.getElementById('fecha').value = fecha;
			var numero = re[2];
			document.getElementById('txtNumero').value = numero;
			var caratula = re[3];
			document.getElementById('txtCaratula').value = caratula;
			var origen = re[4];
			document.getElementById('txtOrigen').value = origen;
			var voces = re[5];
			document.getElementById('txtVoces').value = voces;
			var texto = re[6];
			var iframeEl = document.getElementById('rte1');
			iframeEl.contentWindow.document.body.innerHTML = texto;	
			var fuente = re[7];
			document.getElementById('txtFuente').value = fuente;
		}else{		
			alert("ERROR");
		}		
	}
}

function bBorraModifica(){
	document.getElementById('sonFallos').innerHTML = "";	
}

function listaFallos(){
	var fecha = document.getElementById('fecha').value;
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=listaFallos";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eListaFallos;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eListaFallos(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//re = re.split("@");
		if(re!="0"){
			document.getElementById('sonFallos').innerHTML = re;
		}else{
			alert("No Existen Fallos En La Fecha Indicada.\n");
		}
	}
}

function modificaFallo(id,fecha,numero,caratula,voces,origen,fuente,texto){
	var parametros = "id=" + id;
	parametros += "&fecha=" + fecha;
	parametros += "&numero=" + numero;
	parametros += "&caratula=" + caratula;
	parametros += "&voces=" + voces;
	parametros += "&origen=" + origen;
	parametros += "&fuente=" + fuente;
	parametros += "&funcion=modificaFallo";
	parametros += "&texto=" + texto;
	
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eModificaFallo;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eModificaFallo(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("MODIFICACION EXITOSA.\n");
			//borraDoct();
		}
		else{alert("ERROR al Modificar en tabla bol_fallos.\n");}
	}
}

function listBorraFallos(){
	var fecha = document.getElementById('fecha').value;
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=listBorraFallos";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eListBorraFallos;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eListBorraFallos(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//re = re.split("@");
		if(re!="0"){
			document.getElementById('sonFallos').innerHTML = re;
		}else{
			document.getElementById('sonFallos').innerHTML = "";
			alert("No Existen Fallos En La Fecha Indicada.\n");
		}
	}
}

function eliminaFallo(id){
	var mensaje = "Seguro que desea eliminar el fallo indicado?.\n";
	if(confirm(mensaje)){
		//alert("si");
		var parametros = "id=" + id;
		parametros += "&funcion=borraFallo";		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/fallos.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eBorraFallo;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}else{
		alert("NOOO!!!");
	}
}

function eBorraFallo(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("ELIMINACIÓN EXITOSA");
			verificaDiario();			
			setTimeout('listBorraFallos()', 250);
		}else{
			alert("ERROR No se ha eliminado \nel Fallo Seleccionado.\n");				  
		}		
	}
}

function fallosTodos(campo,metodo){

	var parametros = "funcion=fallosTodos";	
	parametros += "&campo="+campo;
	parametros += "&metodo="+metodo;
	ajax = crearInstancia();	
	//alert(parametros);
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eFalloTodos;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
}

function eFalloTodos(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re==""){
			document.getElementById('miTabla').innerHTML = "";
			alert("No existen Fallos Cargados.\n");
		}else{
			document.getElementById('miTabla').innerHTML = re;
		}
	}
}

function filtraFallo(){
	var campo = document.getElementById('sFiltro').value;
	var filtro = document.getElementById('txtFiltro').value;
	
	if(filtro==""){
		
	}else{//(filtro=="")
		var parametros = "funcion=filtrar";	
		parametros += "&campo="+campo;
		parametros += "&filtro="+filtro;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/fallos.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eFalloTodos;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}//(filtro=="")
}



function limpiarFallo(){
	//document.getElementById('sFiltro').value="doc_fecha";
	document.getElementById('txtFiltro').value="";
	fallosTodos("id_fallo","ASC");	
}

function consultar(){
	document.getElementById('textoCompleto').innerHTML = "";
	
	var fecha = document.getElementById('fecha').value;
	var numero = document.getElementById('txtNumero').value;
	if(numero!=""){
		numero = numero.trim();
		document.getElementById('txtNumero').value = numero;
	}
	
	var caratula = document.getElementById('txtCaratula').value;
	if(caratula!=""){
		caratula = caratula.trim();
		document.getElementById('txtCaratula').value = caratula;
	}
	
	var origen = document.getElementById('txtOrigen').value;
	if(origen!=""){
		origen = origen.trim();
		document.getElementById('txtOrigen').value = origen;
	}
	
	var fuente = document.getElementById('txtFuente').value;
	if(fuente!=""){
		fuente = fuente.trim();
		document.getElementById('txtFuente').value = fuente;
	}
	
	var texto = document.getElementById('txtTexto').value;
	if(texto!=""){
		texto = texto.trim();
		document.getElementById('txtTexto').value = texto;
	}
	
	var voces = document.getElementById('txtVoces').value;
	if(voces!=""){
		voces = voces.trim();
		document.getElementById('txtVoces').value = voces;
	}
	
	if(fecha==""){
			if(numero==""){
				if(caratula==""){
					if(origen==""){
						if(fuente==""){
							if(texto==""){
								if(voces==""){
									alert("ERROR: Ingresar algún dato.\n");
									return;
								}//voces
							}//texto
						}//fuente
					}//origen
				}//caratula
			}//numero		
	}//fecha
	
	
	if(fecha!="" || numero!="" || caratula!="" || origen!="" || fuente!="" || voces!="" || texto!=""){
		
		var parametros = "funcion=consultar";	
		parametros += "&fecha="+fecha;
		parametros += "&numero="+numero;
		parametros += "&caratula="+caratula;
		parametros += "&origen="+origen;
		parametros += "&fuente="+fuente;
		parametros += "&texto="+texto;
		parametros += "&voces="+voces;
		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/fallos.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eConsultar;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}			
	}	
}

function eConsultar(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		document.getElementById('sonFallos').style.display="block";
		document.getElementById('sonFallos').innerHTML = re;
		//alert(re);
		/*
		re = re.split("@");
		var datos = re[0];
		var texto = re[1];
		
		if(datos!=""){
			document.getElementById('sonDatos').innerHTML = datos;
			document.getElementById('esTexto').innerHTML = texto;			
		}else{//datos!=""
			document.getElementById('sonDatos').innerHTML = "";
			document.getElementById('esTexto').innerHTML = "";		
			alert("ERROR: Imposible Encontrar Doctrina Citada.\n");
		}//datos!=""
		*/
		
	}
}


function verTexto(id){
	//consultar texto
	var texto = document.getElementById('txtTexto').value;
	var parametros = "funcion=consultarTexto";	
	parametros += "&texto="+texto;
	parametros += "&id="+id;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eConsultarTexto;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}			
}

function eConsultarTexto(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		re = resp.replace(/\n/g, "");
		if(re!=""){
			if(re=="0"){
				alert("ERROR: Fallo Citado Sin Texto.\n");
				document.getElementById('textoCompleto').innerHTML ="";	
				document.getElementById('botones').innerHTML = "";
			}else{//re=="0"
				if(re=="2"){
					alert("ERROR: se repite el id para el texto.\n");
					document.getElementById('textoCompleto').innerHTML =""
					document.getElementById('botones').innerHTML = "";
					//abrirVentana();
				}else{//re=="2"
					var botones = '<div align="center">'
					botones+='<input name="veLista" type="button" class="boton" id="veLista" value="Cerrar" onclick="veLista()" />'
					botones+='<input name="veTabla" type="button" class="boton" id="veTabla" value="Nueva Búsqueda" onclick="veTabla()" />'
					botones+='</div><hr>';			
					document.getElementById('botones').style.display="block";
					document.getElementById('botones').innerHTML = botones;
					document.getElementById('textoCompleto').style.display="block";
					document.getElementById('textoCompleto').innerHTML = re;
					document.getElementById('sonFallos').style.display="none";
					document.getElementById('tabla').style.display="none";
				}//re=="2"
			}//re=="0"
		}//re!=""
	}
}


function veLista(){
	document.getElementById('sonFallos').style.display="block";
	document.getElementById('tabla').style.display="block";
	document.getElementById('textoCompleto').style.display="none";
	document.getElementById('textoCompleto').innerHTML = "";
	document.getElementById('botones').style.display="none";
}

function veTabla(){
	document.getElementById('sonFallos').style.display="none";
	document.getElementById('tabla').style.display="block";
	document.getElementById('textoCompleto').style.display="none";
	document.getElementById('textoCompleto').innerHTML = "";
	document.getElementById('botones').style.display="none";
}

function borraConsulta(){
	document.getElementById('textoCompleto').innerHTML = ""	
	document.getElementById('sonFallos').innerHTML = ""	
	document.getElementById('fecha').value = "";
	document.getElementById('txtNumero').value = "";
	document.getElementById('txtCaratula').value = "";
	document.getElementById('txtOrigen').value = "";
	document.getElementById('txtVoces').value = "";
	document.getElementById('txtTexto').value = "";
	document.getElementById('txtFuente').value = "";
	
}











