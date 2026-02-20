//--MAXIMIZAR NAVEGADOR
window.resizeTo(screen.availWidth, screen.availHeight);
window.moveTo(0,0); 

//--CREAR INSTANCIA AJAX
var patronNumero =/^(0|[1-9][0-9]*)$/;
function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}

function buscarTribunal(tri){	
	XMLHttp = crearInstancia();	
	if(XMLHttp){
		var parametros = "tri=" + tri;		
		//alert(parametros);
		XMLHttp.onreadystatechange=eTribunal;
		url = "funciones/buscaTribunal.php";
		XMLHttp.open('POST', url, true);
		XMLHttp.send(parametros);					
	}	
}

function eTribunal(){
	if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){
		//var resp="";
		resp = XMLHttp.responseText;
		//alert(resp);
		document.getElementById('tdTribunal').innerHTML = resp;		
	}	
}

function validarDatos(bd){
	var fecha = document.getElementById('tFecha').value;
	if(fecha!=""){
		var id_tribunal = document.getElementById('sTribunal').value;
		if(id_tribunal!=0){
			var expediente = document.getElementById('tExpediente').value;
			if(expediente!=""){
				var esNumero = patronNumero.test(expediente);
				if(expediente !="" && esNumero==false){
					alert("ERROR: \nExpediente Es Un Número \nSin Puntos Ni Espacios.\n");
					document.getElementById('tExpediente').focus();
					return;
				}else{buscarFallo(fecha,id_tribunal,expediente,bd);}				
			}else{
				alert("ERROR: Ingresar Número De Expediente.\n");
				document.getElementById('tExpediente').focus();
				return;
			}
		}else{
			alert("ERROR: Seleccionar Tribunal.\n");
			document.getElementById('sTribunal').focus();
			return;
		}
	}else{
		alert("ERROR: Ingresar Fecha.\n");
		document.getElementById('bLanzador').focus();
		return;
	}
}

function buscarFallo(fecha,id_tribunal,expediente,bd){
	XMLHttp = crearInstancia();	
	if(XMLHttp){
		var parametros = "fecha=" + fecha;		
		var parametros = parametros + "&id_tribunal=" + id_tribunal;
		var parametros = parametros + "&expediente=" + expediente;
		var parametros = parametros + "&bd=" + bd;
		alert("PARAMETROS:\n"+parametros);
		
		XMLHttp.onreadystatechange=eBuscarFallo;
		url = "funciones/buscaFallo.php";
		XMLHttp.open('POST', url, true);
		XMLHttp.send(parametros);					
		
	}	
}

function eBuscarFallo(){
	if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){
		var respp="";
		var resp;
		var re="";		
		respp = XMLHttp.responseText;		
		//alert(respp);
		
		var resp = respp.replace(/\n/g, '');
		var re = resp.split("@");
		var valor = re[0];		
		alert("valor: "+valor);
		var bd = re[1];
		alert("bd: "+bd);
		if(valor=='0'){
			document.getElementById('fCargar').submit();
		}else{
			if(valor=='error'){alert("ERROR: Fallo Duplicado.\nLlamar a Informática Documental.\n");}
			else{
				alert("Fallo Existente");
				document.getElementById('hId').value=valor;
				document.getElementById('hBd').value=bd;
				document.form.action= "falloExiste.php";
				document.form.submit();				
			}
		}				
	}
}

function buscarEsFallo(id,bd){
	//alert("id: "+id);
	//alert("bd: "+bd);
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/buscaFallo.php?id="+id+"&bd="+bd+"&funcion=busFallo";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscarEsFallo;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}
	
function eBuscarEsFallo(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert("resp:\n" + resp);		
		var bd = document.getElementById('hBd').value;				
		var aux
		switch(bd){
			case "SC": aux = "SC"; break
			case "CC": aux = "CCI"; break;
			case "CCI": aux = "CCI"; break;
			case "LAB": aux = "CCI"; break;
			case "CCR": aux = "CCI"; break;
			case "TPM": aux = "CCI"; break;
			case "JCO": aux = "CCI"; break;
			case "JCI": aux = "JC"; break;
			case "JC": aux = "JC"; break;
		}
		bd=aux;  
		var re = resp.split("@");
		var dId = re[0];
		dId = dId.replace(/\n/g, "");
		//alert("dId:"+dId);
		//document.getElementById('dId').innerHTML = "<span class='gris'>Id:&nbsp;</span>"+ dId;
		var dFallo = re[1];	
		//document.getElementById('dFallo').innerHTML = "<span class='gris'>Fallo:&nbsp;</span>"+ dFallo;
		var dFecha = re[2];
		document.getElementById('dFecha').innerHTML = dFecha;
		
		var dExpediente = re[3];	
		var dActor = re[4];
		var dDemandado = re[5];
		var dObjeto = re[6];
		var dCaratula = dExpediente + " - " + dActor;
		if(dDemandado!=""){dCaratula = dCaratula + "  " + dDemandado;}
		if(dObjeto!=""){dCaratula = dCaratula + "  " + dObjeto;}
		document.getElementById('dCaratula').innerHTML = dCaratula;
		
		var dMagistrados = re[7];
		document.getElementById('dMagistrados').innerHTML = dMagistrados;
		
		var dTribunal = re[8];		
		document.getElementById('dTribunal').innerHTML = dTribunal;
		
		var dTipo = re[9];
		alert("dTipo: "+dTipo);
		//document.getElementById('dTipo').innerHTML = "<span class='gris'>Resolución:&nbsp;</span>" + dTipo;
		var dLibro = re[10];
		var dFojas = re[11];
		if(dLibro!="A000" && dLibro!="S000"){
			var dUbicacion = "<span class='gris'>Ubicación:&nbsp;</span>&nbsp;Libro:&nbsp;" + dLibro + "-" + dFojas;
		}else{
			var dUbicacion = "<span class='gris'>Ubicación:&nbsp;</span>&nbsp;No Informada por el Tribunal de Origen.&nbsp;";		
		}
		var dOtros;
		dOtros = dTipo;
		dOtros = dOtros + "&nbsp;&nbsp;" + dUbicacion;
		var dOtros = dOtros + "&nbsp;&nbsp;<span class='gris'>Id:&nbsp;</span>"+ dId;
		dOtros = dOtros + "&nbsp;&nbsp;<span class='gris'>Fallo:&nbsp;</span>"+ dFallo;
		
		document.getElementById('dOtros').innerHTML = dOtros;
		var dLink = re[12];
		//alert(dLink);
		if(dLink==0){
			var parametros = 'javascript:cargaFallo('+dId + ',' + '"' + bd + '")';
			var mostrar = "<a href='" + parametros +"' style='text-decoration:underline; font-weight:bold;'>Cargar Fallo Completo</a>&nbsp;&nbsp;&nbsp;";			
		}
		else{
			if(dLink==1){ 
				var parametros = 'javascript:verFallo('+dId + ',' + '"' + bd + '")';
				var mostrar = "<a href='" + parametros +"' style='text-decoration:underline; font-weight:bold;'>Fallo Completo</a>&nbsp;&nbsp;&nbsp;";
			}
		}
		
		//var linkModificaFallo = 'javascript:modificaFallo('+dId + ',' + '"' + bd + '")';
		var linkModificaFallo = "<a href='falloModifica.php?id="+dId+"&bd="+bd+"' style='text-decoration:underline; font-weight:bold;'>Modificar Datos Fallo</a>&nbsp;&nbsp;&nbsp;";
		document.getElementById('dLink').innerHTML = linkModificaFallo + "&nbsp;&nbsp;&nbsp;&nbsp;" +mostrar;	
		//Mandar fallo para buscar sumario/s
		//var dFallo=re[13];
		//alert("fallo: "+dFallo);
		document.getElementById('hFallo').value = dFallo;
		buscaSumario(dFallo);
	}
}

function buscaSumario(dFallo){	
	var bd = document.getElementById('hBd').value;
	//alert(dFallo + " - " + bd);
	XMLHttp = crearInstancia();	
	if(XMLHttp){
		var parametros = "fallo=" + dFallo;		
		var parametros = parametros + "&bd=" + bd;		
		//alert(parametros);
		XMLHttp.onreadystatechange=eBuscaSumario;
		url = "funciones/buscaSumario.php";
		XMLHttp.open('POST', url, true);
		XMLHttp.send(parametros);							
	}	
}

function eBuscaSumario(){
	if(XMLHttp.readyState == 1){XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){
		resp = XMLHttp.responseText;
		//alert(resp);		
		var re = resp.split("@");
		//var resp = respp.replace(/\n/g, '');
		var totalSumario = re[0];		
		var sumarios = re[1];
		document.getElementById('totalSumario').innerHTML = "Sumarios Encontrados: " + totalSumario;
		document.getElementById('esSumario').innerHTML = sumarios;
	}		
}

function verFallo(id, baseDatos){
	//window.open(URL,nombre_de_la_ventana,forma_de_la_ventana) 
	var URL = "verFallo.php?id="+ id +"&bd="+baseDatos;
	var ventana = "verFallo"; //nombre_de_la_ventana
	var ancho = screen.width;	//Width
	var alto = screen.height;   //Height
	var arriba = 0;             //Top
	var izq = 0;                //Left  
	var barras = "yes"; //Scrollbars "NO" "YES"
	var ajuste = "yes"; //Resizable. Puede o no modificar el tamaño de la ventana. 
	var directorios = "0" //Directories 
	var ubicacion = "1" //Location (barra direcciones)
	var menu = "0" //Menubar(barra de menús)
	var estado = "0" //Status(barra de estado)
	var titulo = "0" //Titlebar(barra del título)
	var herramientas = "0" //Toolbar(barra de herramientas)
	var forma = "width="+ancho;
	forma = forma + "height="+alto;
	forma = forma + ",top="+arriba;
	forma = forma + ",left="+izq;
	forma = forma + ",scrollbars="+barras;
	forma = forma + ",resizable="+ajuste;
	forma = forma + ",directories="+directorios;
	forma = forma + ",location="+ubicacion;
	forma = forma + ",menubar="+menu;
	forma = forma + ",status="+estado;
	forma = forma + ",titlebar="+titulo;
	forma = forma + ",toolbar="+herramientas;	
	ventanaFallo = window.open(URL, ventana, forma);
}

function cargaFallo(id, baseDatos){
}

function busFallo(id,bd){// ya existe el fallo, busca datos para modificarlos
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/buscaFallo.php?id="+id+"&bd="+bd+"&funcion=busFallo";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBusFallo;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}
	
function eBusFallo(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		alert("resp:\n" + resp);		
		var re = resp.split("@");
		var dId = re[0];
		dId = dId.replace(/\n/g, "");
		var dFallo = re[1];	
		var dFecha = re[2];
		document.getElementById('tFecha').value = dFecha;
		var dExpediente = re[3];	
		document.getElementById('tExpediente').value = dExpediente;
		var dActor = re[4];
		document.getElementById('tActor').value = dActor;
		var dDemandado = re[5];
		document.getElementById('tDemandado').value = dDemandado;
		var dObjeto = re[6];
		document.getElementById('tObjeto').value = dObjeto;
		
		var dMagistrados = re[7];
		document.getElementById('tMagistrados').value = dMagistrados;
		
		var dTribunal = re[8];		
		document.getElementById('tTribunal').value = dTribunal;
		
		var dTipo = re[9];		
		var aux; var li;
		switch(dTipo){
			case "Auto": aux = "1"; li="Libro de Autos"; break
			case "Sentencia": aux = "2"; li="Libro de Sentencias"; break;
			case "Plenario": aux = "3"; li="Libro de Sentencias"; break;
			case "Corte en Pleno": aux = "4"; li="Libro de Sentencias"; break;			
		}	
		document.getElementById('sTipo').value = aux;		
		document.getElementById('lLibro').innerHTML = li;
				
		var dLibro = re[10];		
		dLibro = dLibro.substr(1);		
		document.getElementById('tLibro').value = dLibro;
		
		var dFojas = re[11];
		document.getElementById('tFojas').value = dFojas;	
		var dLink = re[12];//no nos interesa en esta etapa
		var dInstancia =re[13];
		document.getElementById('hInstancia').value = dInstancia;		
		var dSala = re[14];
		document.getElementById('hSala').value = dSala;
		var dCircunscripcion = re[15];
		document.getElementById('hCircunscripcion').value = dCircunscripcion;
		var bd = re[16];
		alert("bd: "+bd);
		buscarTribunal(bd);		
	}
}


function cbiaTribunal(){	
	var id = document.getElementById('sTribunal').value;
	var tipo = document.getElementById('sTipo').value;
	//alert("tipo: "+tipo);
	nombreTribunal(id);
	//alert(id);
	switch(tipo){
		case "0": aux = ""; break;
		case "1": aux = "A";  break
		case "2": aux = "S";  break;
		case "3": aux = "S";  break;
		case "4": aux = "S";  break;	
	}	
	//alert("aux: "+aux);
	document.getElementById('sTipo').value = aux;	
}

function nuevoSum(){
	document.fMenu.action= "SumarioNuevo.php";
	document.fMenu.submit();			
}

function listarMaterias(){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/buscaMateria.php";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eListarMaterias;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}

function eListarMaterias(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		re = resp.replace(/\n/g, "");
		//alert(re);	
		document.getElementById('tdMateria').innerHTML = re;
	}
}

function verTesauro(){
	document.getElementById('esTesauro').style.visibility = 'visible';
	document.getElementById('elSumario').style.top = '-2000px';
	var altura = document.getElementById('elSumario').offsetHeight;
	altura = parseInt(altura);
	document.getElementById('esTesauro').style.top="-"+altura+"px";	
}

function buscaT(){
	cadena = document.getElementById('txtPalabra').value;
	var largo = cadena.length;
	//alert(largo);
	if(largo > 0){buscaTesauro(cadena);}
	else{
		document.getElementById('esResultado').innerHTML ="";
		return;
	}
}

function buscaTesauro(letra){	
	document.getElementById('esResultado').innerHTML = "Buscando...";
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/buscaTesauro.php?letra="+letra+"&funcion=buscaTesauro";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscaTesauro;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaTesauro(){
	
	if(XMLHttp.readyState!=4){
		document.getElementById('esResultado').innerHTML = "Buscando...";
	}
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		re = resp.replace(/\n/g, "");
		//alert(re);	
		document.getElementById('esResultado').innerHTML = re;
	}
}

function selTesauro(termino,i){
	//alert(termino);
	//alert(i);
	v='<div id="div'+i+'" class="fila"><div style="padding-left:10px; padding-right:5px;float:left; font-weight:bold; font-size:11px; width:80%; ">'+termino+'&nbsp;</div>';
	v+=	'<input name="botTerBor" type="button" class="botoncito" id="'+i+'" value="Eliminar"></div>';
	document.getElementById('esPrevio').innerHTML += v;
	//alert(v);
	
}


function aceptaTesauro(){
	nodo = document.getElementById('esPrevio');
	hijos = document.getElementById("esPrevio").childNodes;
	long = hijos.length;
	//alert(long);
	var tesauro = "";
	var val = "";
	for(i=0;i<long;i++){
		tipo = hijos[i].nodeType;
		//alert(tipo);
		if(tipo==1){
			
			valor = hijos[i].getElementsByTagName('div')[0].innerHTML;
			//alert(valor);
			val = valor.replace(/&nbsp;/g, '');
			if(i<(long-1)){tesauro += val + " - ";}
			else{tesauro += val;}
		}
	}
	document.getElementById('txtVoces').innerHTML = tesauro;	
	document.getElementById('esTesauro').style.visibility = 'hidden';
	document.getElementById('elSumario').style.top = '5px';
	//var altura = document.getElementById('elSumario').offsetHeight;
	//altura = parseInt(altura);
	//document.getElementById('esTesauro').style.top="-"+altura+"px";	
	
}

function validaSumario(){	
	var materia = document.getElementById('sMateria').value;
	var voces = document.getElementById('txtVoces').value;
	var texto = document.getElementById('txtTexto').value;
	if(materia==0){
		alert("ERROR: Seleccionar Materia.\n");
		document.getElementById('sMateria').focus();
		return;		
	}else{
		if(voces==""){
			alert("ERROR: Ingresar Voces.\n");
			document.getElementById('txtVoces').focus();
			return;		
		}else{
			if(texto==""){
				alert("ERROR: Ingresar Texto del Sumario.\n");
				document.getElementById('txtTexto').focus();
				return;		
			}else{
				grabaSumario();
			}
		}		
	}	
}

function grabaSumario(){
	var materia = document.getElementById('sMateria').value;
	var voces = document.getElementById('txtVoces').value;
	var texto = document.getElementById('txtTexto').value;
	var bd = document.getElementById('hBd').value;
	var id = document.getElementById('hId').value;
	var fallo = document.getElementById('hFallo').value;
	var parametros="materia="+materia;
	parametros+="&voces="+voces;
	parametros+="&texto="+texto;
	parametros+="&bd="+bd;
	parametros+="&id="+id;
	parametros+="&fallo="+fallo;
	parametros+="&funcion=grabaSumario";
	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/grabaSumario.php?" + parametros;		
		//alert(url);
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eGrabaSumario;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaSumario(){
	
	if(XMLHttp.readyState!=4){
		//document.getElementById('esResultado').innerHTML = "Grabando...";
	}
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		resp = resp.replace(/\n/g, "");
		re = resp.split("@");
		valor = re[0];
		mensaje = re[1];
		if(valor==1){		
			alert(mensaje);
			document.f1.action = "falloExiste.php";
			document.f1.submit();
		}else{alert(mensaje);}
		
		
	}
}
	