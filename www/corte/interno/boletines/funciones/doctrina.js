// JavaScript Document
function valeDoctrina(){
	var fecha = document.getElementById('fecha').value;
	var titulo = document.getElementById('txtTitulo').value;
	var autor = document.getElementById('txtAutor').value;
	var fuente = document.getElementById('txtFuente').value;
	updateRTEs();
	var texto = document.RTEDemo.rte1.value;	
	if(fecha==""){
		alert("ERROR: Ingresar Fecha.\n");
		document.document.getElementById('fecha').focus();
		return;
	}else{
		if(titulo==""){
			alert("ERROR: Ingresar Título.\n");
			document.document.getElementById('txtTitulo').focus();
			return;
		}else{
			if(autor==""){
				alert("ERROR: Ingresar Autor.\n");
				document.document.getElementById('txtAutor').focus();
				return;
			}else{
				if(fuente==""){
					alert("ERROR: Ingresar Fuente.\n");
					document.document.getElementById('txtFuente').focus();
					return;
				}else{					
					if(texto==""){
						alert("ERROR: Ingresar Texto de Doctrina.\n");
						return;
					}else{
						buscaDiario(fecha);
					}						
				}
			}
		}
	}
}

function modificaDoctrina(id,fecha,titulo,autor,fuente,texto){
	var parametros = "id=" + id;
	parametros += "&fecha=" + fecha;
	parametros += "&titulo=" + titulo;
	parametros += "&autor=" + autor;
	parametros += "&fuente=" + fuente;
	parametros += "&texto=" + texto;
	parametros += "&funcion=modificaDoct";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eModificaDoct;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eModificaDoct(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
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
		else{alert("ERROR al Modificar en tabla bol_doctrinas.\n");}
	}
}


function grabaDoctrina(fecha,titulo,autor,fuente,texto){
	var parametros = "fecha=" + fecha;
	parametros += "&titulo=" + titulo;
	parametros += "&autor=" + autor;
	parametros += "&fuente=" + fuente;
	parametros += "&texto=" + texto;
	parametros += "&funcion=grabaDoct";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaDoct;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaDoct(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("GRABACIÓN EXITOSA.\n");
			borraDoct();
		}
		else{alert("ERROR al Grabar en tabla bol_doctrinas.\n");}
	}
}

function borraDoct(){
	document.getElementById('txtTitulo').value = "";
	document.getElementById('txtAutor').value = "";
	document.getElementById('txtFuente').value = "";
	frames['rte1'].document.body.innerHTML = "";
}

function armaDoctrina(fecha){
	//if(!fecha){var fecha = document.getElementById('fecha').value;}
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=armaDoctrina";
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eArmaDoctrina;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eArmaDoctrina(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//alert(re);
		if(re!="0"){
			document.getElementById('sonDoctrinas').innerHTML = re;
		}
		else{
			//alert(".\n");
			document.getElementById('sonDoctrinas').innerHTML = "";
		}		
	}
}

function abrirDoct(id){
	// if(ventana_secundaria){ventana_secundaria.close();}
	 var URL = "verDoct.php?id=" + id;
	 //guardo la referencia de la ventana para poder utilizarla luego
	 ventana_secundaria = window.open(URL,"miventana","width=750,height=500,top=25,left=5,menubar=yes,directories=no,location=yes,status=no,toolbar=no,scrollbars=yes")
}

function buscaDoct(id){
	//alert("id: "+id);
	var parametros = "id=" + id;
	parametros += "&funcion=buscaDoct";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaDoct;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaDoct(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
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
		
	}
}

function listBorraDocts(){
	var fecha = document.getElementById('fecha').value;
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=listBorraDocts";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eListBorraDocts;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eListBorraDocts(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//re = re.split("@");
		if(re!="0"){
			document.getElementById('sonDoctrinas').innerHTML = re;
		}else{
			document.getElementById('sonDoctrinas').innerHTML = "";
			alert("No Existe Doctrina En La Fecha Indicada.\n");
		}
	}
}

function bBorraModifica(){
	document.getElementById('sonDoctrinas').innerHTML = "";	
}


function listaDocts(){
	var fecha = document.getElementById('fecha').value;
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=listaDocts";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eListaDocts;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eListaDocts(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//re = re.split("@");
		if(re!="0"){
			document.getElementById('sonDoctrinas').innerHTML = re;
		}else{
			alert("No Existe Doctrina En La Fecha Indicada.\n");
			document.getElementById('sonDoctrinas').innerHTML = "";
		}
	}
}



function editaDoct(id){
	var parametros = "id=" + id;
	parametros += "&funcion=editaDoct";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eEditaDoct;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEditaDoct(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		//echo $id."@".$titulo."@".$autor."@".$fuente."@".$texto."@".$fecha;
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re!=""){
			re = re.split("@");
			var id = re[0];
			document.getElementById('id').value = id;
			var titulo = re[1];
			document.getElementById('txtTitulo').value = titulo;
			var autor = re[2];
			document.getElementById('txtAutor').value = autor;
			var fuente = re[3];
			document.getElementById('txtFuente').value = fuente;
			var texto = re[4];
			var iframeEl = document.getElementById('rte1');
			iframeEl.contentWindow.document.body.innerHTML = texto;					
			var fecha = re[5];
			document.getElementById('fecha').value = fecha;
		}else{		
			alert("ERROR");
		}		
	}
}

function eliminaDoct(id){
	var mensaje = "Seguro que desea eliminar la doctrina indicada?.\n";
	if(confirm(mensaje)){
		//alert("si");
		var parametros = "id=" + id;
		parametros += "&funcion=borraDoct";		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/doctrina.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eBorraDoct;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}else{
		alert("NOOO!!!");
	}
}

function eBorraDoct(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("ELIMINACIÓN EXITOSA");
			verificaDiario();			
			setTimeout('listBorraDocts()', 250);
		}else{
			alert("ERROR No se ha eliminado \nla Doctrina Seleccionada.\n");				  
		}		
	}
}


function doctTodos(campo,metodo){
	var parametros = "funcion=doctTodos";	
	parametros += "&campo="+campo;
	parametros += "&metodo="+metodo;
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eDoctTodos;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eDoctTodos(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re==""){
			document.getElementById('miTabla').innerHTML = "";
			alert("No existe Doctrina Cargada.\n");			
		}else{
			document.getElementById('miTabla').innerHTML = re;
		}
	}
}

function filtraDoct(){
	var campo = document.getElementById('sFiltro').value;
	var filtro = document.getElementById('txtFiltro').value;
	
	if(filtro==""){
		
	}else{//(filtro=="")
		var parametros = "funcion=filtrar";	
		parametros += "&campo="+campo;
		parametros += "&filtro="+filtro;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/doctrina.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eDoctTodos;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}//(filtro=="")
}

function eFiltrar(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		alert(re);
	}
}

function limpiarDoct(){
	//document.getElementById('sFiltro').value="doc_fecha";
	document.getElementById('txtFiltro').value="";
	doctTodos("id_doctrina","ASC");	
}

function consultar(){
	document.getElementById('textoCompleto').innerHTML = ""
	//document.getElementById('tabla').style.display="none";
	var fecha = document.getElementById('fecha').value;
	var titulo = document.getElementById('txtTitulo').value;
	if(titulo!=""){
		titulo = titulo.trim();
		document.getElementById('txtTitulo').value = titulo;
	}
	var autor = document.getElementById('txtAutor').value;
	if(autor!=""){
		autor = autor.trim();
		document.getElementById('txtAutor').value = autor;
	}
	var texto = document.getElementById('txtTexto').value;
	if(texto!=""){
		texto = texto.trim();
		document.getElementById('txtTexto').value = texto;
	}
	var fuente = document.getElementById('txtFuente').value;
	if(fuente!=""){
		fuente = fuente.trim();
		document.getElementById('txtFuente').value = fuente;
	}
	
	if(fecha==""){
		if(titulo==""){
			if(autor==""){
				if(texto==""){
					if(fuente==""){
						alert("ERROR: Ingresar algún dato.\n");
						return;
					}//(fuente=="")
				}//(texto=="")
			}//(autor=="")
		}//(titulo==")
	}//(fecha=="")
	
	
	if(fecha!="" || titulo!="" || autor!="" || texto!="" || fuente!=""){
		
		var parametros = "funcion=consultar";	
		parametros += "&fecha="+fecha;
		parametros += "&titulo="+titulo;
		parametros += "&autor="+autor;
		parametros += "&texto="+texto;
		parametros += "&fuente="+fuente;
		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/doctrina.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eConsultar;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}			
	}	
}

function eConsultar(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		document.getElementById('sonDoctrinas').style.display="block";
		document.getElementById('sonDoctrinas').innerHTML = re;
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
		var url = "funciones/doctrina.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eConsultarTexto;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}			
}

function eConsultarTexto(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		re = resp.replace(/\n/g, "");
		if(re!=""){
			if(re=="0"){
				alert("ERROR: Doctrina citada sin Texto.\n");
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
					document.getElementById('sonDoctrinas').style.display="none";
					document.getElementById('tabla').style.display="none";
				}//re=="2"
			}//re=="0"
		}//re!=""
	}
}

function borraConsulta(){
	document.getElementById('textoCompleto').innerHTML = ""	
	document.getElementById('sonDoctrinas').innerHTML = ""	
	document.getElementById('fecha').value = "";
	document.getElementById('txtTitulo').value = "";
	document.getElementById('txtAutor').value = "";
	document.getElementById('txtTexto').value = "";
	document.getElementById('txtFuente').value = "";
	
}

function veLista(){
	document.getElementById('sonDoctrinas').style.display="block";
	document.getElementById('tabla').style.display="block";
	document.getElementById('textoCompleto').style.display="none";
	document.getElementById('textoCompleto').innerHTML = "";
	document.getElementById('botones').style.display="none";
}

function veTabla(){
	document.getElementById('sonDoctrinas').style.display="none";
	document.getElementById('tabla').style.display="block";
	document.getElementById('textoCompleto').style.display="none";
	document.getElementById('textoCompleto').innerHTML = "";
	document.getElementById('botones').style.display="none";
}