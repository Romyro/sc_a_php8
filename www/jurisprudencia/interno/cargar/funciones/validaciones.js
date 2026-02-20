// JavaScript Document
var patronNumero =/^(0|[1-9][0-9]*)$/;

function valeInicio(){	
	var tabla=document.getElementById('tabla').value;
	var fecha=document.getElementById('fecha').value;
	if(tabla!="sc"){var sTribunal=document.getElementById('sTribunal').value;}
	var expediente=document.getElementById('txtExpediente').value;
	//alert("expte.: "+expediente);
	if(fecha==""){
		alert("ERROR: Ingresar Fecha.\n");
		document.getElementById('lanzador').focus();
		return;
	}else{
		if(tabla!="sc" && sTribunal=="0"){
			alert("ERROR: Seleccionar Tribunal.\n");
			document.getElementById('sTribunal').focus();
			return;
		}else{
			if(expediente==""){
				alert("ERROR: Ingresar Número de Expediente.\n");
				document.getElementById('txtExpediente').focus();
				return;
			}else{						
				var esNumero = patronNumero.test(expediente);
				if(expediente !="" && esNumero==false){
					alert("ERROR: \nExpediente Es Un Número \nSin Puntos Ni Espacios.\n");
					document.getElementById('expediente').focus();
					return;
				}else{
					estaFallo();
					//buscarFallo();
				}						
			}
		}			
	}	
}

function armaTipo(tabla){
	if(tabla=="sc"){		
		var inicio='<select name="sTipo" class="texto" id="sTipo">';		
		var cuerpo='<option value="0" selected="selected">Seleccionar</option>';
		cuerpo += '<option value="A">Auto</option>';
		cuerpo += '<option value="S">Sentencia</option>';
		cuerpo += '<option value="P">Plenario</option>';
		cuerpo += '<option value="CP">Corte en Pleno</option>';
		var fin = '</select>';
		var selector = inicio + cuerpo + fin;
		document.getElementById('tdSTipo').innerHTML = selector;
		
		//Designa nombre de Tribunal
		document.getElementById('tdTribunal').innerHTML="Tribunal:";
		return;
	}else{
		var inicio='<select name="sTipo" class="texto" id="sTipo">';		
		var cuerpo='<option value="0" selected="selected">Seleccionar</option>';
		cuerpo += '<option value="A">Auto</option>';
		cuerpo += '<option value="S">Sentencia</option>';
		var fin = '</select>';
		var selector = inicio + cuerpo + fin;
		document.getElementById('tdSTipo').innerHTML = selector;
		document.getElementById('tdTribunal').innerHTML="Tribunal:";
		//Designa nombre de Tribunal
		if(tabla=="jc"){
			document.getElementById('tdTribunal').innerHTML="Juzgado:";
		}
		
		return;
	}
}

function validaFallo(){
	var fecha = document.getElementById('txtFecha').value;
	var expediente = document.getElementById('txtExpediente').value;
	var actor = document.getElementById('txtActor').value;
	var demandado = document.getElementById('txtDemandado').value;
	var objeto = document.getElementById('txtObjeto').value;
	var magistrados = document.getElementById('txtMagistrados').value;
	var instancia = document.getElementById('hBreve').value;
	var sala = document.getElementById('hSala').value;
	var circunscripcion = document.getElementById('hCircunscripcion').value;
	var tipo = document.getElementById('sTipo').value;
	var libro = document.getElementById('txtLibro').value;
	var fojas = document.getElementById('txtFojas').value;	
	
	if(fecha==""){
		alert("ERROR: Fecha Incompleta.\nReiniciar Navegador.\n");
		return;
	}else{
		if(expediente==""){
			alert("ERROR: Número de Expediente Ausente.\nReiniciar Navegador.\n");
			return;
		}else{
			if(actor==""){
				alert("ERROR: Ingresar Actor.\n");
				document.getElementById('txtActor').focus();
				return;
			}else{
				if(magistrados==""){
					alert("ERROR: Ingresar Magistrados.\n");
					document.getElementById('txtMagistrados').focus(); 
					return;
				}else{
					if(instancia==""){
						alert("ERROR Al Cargar Tribunal.\nInstancia - Reiniciar Navegador.\n");
						return;
					}else{
						if(sala==""){
							alert("ERROR Al Cargar Tribunal.\nSala - Reiniciar Navegador.\n");
							return;
						}else{
							if(circunscripcion=="" || circunscripcion < 1){
								alert("ERROR Al Cargar Tribunal.\nCircunscripcion - Reiniciar Navegador.\n");
								return;
							}else{
								if(tipo==0){
									alert("ERROR Seleccionar Tipo de Resolución.\n");
									document.getElementById('sTipo').focus();
									return;									
								}else{
									grabaFallo();
								}
							}
						}
					}
				}
			}
		}
	}
}
/*

function esTribunal(tabla){
	//alert(tabla);
	switch(tabla){
		case "sc": tabla = "sc"; break;
		case "cci": tabla = "cc"; break;
		case "ccr": tabla = "cc"; break;
		case "tpm": tabla = "cc"; break;
		case "lab": tabla = "cc"; break;
		case "jco": tabla = "cc"; break;
		case "jci": tabla = "jc"; break; 
		default:
			alert("ERROR: Reiniciar el Navegador.\n");		
	}
	return tabla;
}

function cargaTribunal(trib){
	switch(trib){
		case "sc": 
			tr = "SUPREMA CORTE DE JUSTICIA"; 
			break;
		case "cci": 
			tr = "CÁMARAS EN LO CIVIL";
			//document.getElementById('lsc').style.background-color = "#ffffff";
			break;
		case "ccr": tr = "CÁMARAS EN LO CRIMINAL"; break;
		case "tpm": tr = "TRIBUNAL PENAL DE MENORES"; break;
		case "lab": tr = "CÁMARAS EN LO LABORAL"; break;
		case "jco": tr = "JUZGADOS CORRECCIONALES"; break;
		case "jci": tr = "JUZGADOS CIVILES"; break; 
		default:
			alert("ERROR: Reiniciar el Navegador.\n");		
	}
	document.getElementById('tribunal').innerHTML = tr;
	XMLHttp = crearInstancia();
	if(XMLHttp){		
		XMLHttp.onreadystatechange=eCargaTribunal;
		url = "funciones/tribunales.php?trib="+trib+"&funcion=listaTrib";
		XMLHttp.open('GET', url, true);
		XMLHttp.send(null);						
	}else{alert("ERROR: No se pudo crear la instancia.\n");}	
}

function eCargaTribunal(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = decodeURIComponent(resp);
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);
		if(resp!=""){
			document.getElementById('celSTrib').innerHTML = resp;
			//cargaMaterias();
		}else{alert("ERROR: Reiniciar el Navegador.\n");}
		
	}
	return;
}

function todosTribunales(){
	XMLHttp = crearInstancia();
	if(XMLHttp){		
		XMLHttp.onreadystatechange=eTodosTribunales;
		url = "funciones/tribunales.php?funcion=todosTribunales";
		XMLHttp.open('GET', url, true);
		XMLHttp.send(null);						
	}else{alert("ERROR: No se pudo crear la instancia.\n");}	
}

function eTodosTribunales(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);
		if(resp!=""){
			document.getElementById('celSTrib').innerHTML = resp;			
		}else{alert("ERROR: Reiniciar el Navegador.\n");}
	}
	return;
}

function cbiaTribunal(){
	document.getElementById('hId').value=document.getElementById('sTribunal').value;
	var id=document.getElementById('sTribunal').value;
	if(id!=""){
		XMLHttp = crearInstancia();
		if(XMLHttp){		
			XMLHttp.onreadystatechange=eCbiaTribunal;
			url = "funciones/tribunales.php?id="+id+"&funcion=datoCompleto";
			XMLHttp.open('GET', url, true);
			XMLHttp.send(null);						
		}else{alert("ERROR: No se pudo crear la instancia.\n");}		
	}	
}

function eCbiaTribunal(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, "");
		var re = resp.split("@");
		//$juzgado."@".$sala."@".$circunscripcion."@".$breve."@".$tipTrib."@".$tabla;
		//alert("resp:\n" + resp);
		if(resp!=""){
			document.getElementById('hJuzgado').value= re[0];
			document.getElementById('hSala').value= re[1];
			document.getElementById('hCircunscripcion').value= re[2];
			document.getElementById('hBreve').value= re[3];
			document.getElementById('hTipTrib').value= re[4];
			//document.getElementById('hTabla').value= re[5];			
		}else{
			document.getElementById('hJuzgado').value= "";
			document.getElementById('hSala').value= "";
			document.getElementById('hCircunscripcion').value= "";
			document.getElementById('hBreve').value= "";
			document.getElementById('hTipTrib').value= "";
			//document.getElementById('hTabla').value= "";		
			alert("ERROR: Reiniciar el Navegador.\n");
		}
	}
	return;
}
*/