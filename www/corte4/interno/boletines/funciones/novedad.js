// JavaScript Document
function valeNovedad(){
	var fecha = document.getElementById('fecha').value;
	updateRTEs();
	var texto = document.RTEDemo.rte1.value;	
	var accion = document.getElementById('accion').value;
	var duracion = document.getElementById('sDuracion').value;
	
	if(fecha==""){
		alert("ERROR: Ingresar Fecha.\n");
		document.document.getElementById('fecha').focus();
		return;
	}else{//fecha==""
		if(texto==""){
			alert("ERROR: Ingresar Texto.\n");
			return;
		}else{//texto==""
			if(accion=="graba"){grabaNov(fecha,duracion,texto);}
			if(accion=="modifica"){
				//alert(accion);
				var id = document.getElementById('id').value;
				modificaNov(id,fecha,texto,duracion);
			}
		}//texto==""		
	}//fecha==""
}
		
function grabaNov(fecha,duracion,texto){
	var parametros = "funcion=grabaNov"
	parametros += "&fecha=" + fecha;
	parametros += "&duracion=" + duracion;
	parametros += "&texto=" + texto;	
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/novedad.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaNov;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaNov(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		re = resp.replace(/\n/g, "");
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		if(re=="1"){
			alert("GRABACION EXITOSA.\n");
			borraNov();
		}
		else{alert("ERROR al Grabar en tabla novedades.\n");}
	}
}

function borraNov(){
	//document.getElementById('txtTitulo').value = "";
	//document.getElementById('txtFuente').value = "";
	frames['rte1'].document.body.innerHTML = "";
}

function listaNov(){	
	var fecha = document.getElementById('fecha').value;
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=listaNov";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/novedad.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eListaNov;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eListaNov(){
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
			document.getElementById('sonNovedades').innerHTML = re;
		}else{
			alert("No Existen Novedades En La Fecha Indicada.\n");
			document.getElementById('sonNovedades').innerHTML = "";
		}
	}
}
	
function editaNov(id){
	var parametros = "id=" + id;
	parametros += "&funcion=editaNov";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/novedad.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eEditaNov;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEditaNov(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		//echo $id."@".$fecha."@".$texto."@".$duracion;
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
			var texto = re[2];
			var iframeEl = document.getElementById('rte1');
			iframeEl.contentWindow.document.body.innerHTML = texto;			
			var duracion = re[3];
			document.getElementById('sDuracion').value = duracion;
		}else{		
			alert("ERROR");
		}		
	}
}

function modificaNov(id,fecha,texto,duracion){
	var parametros = "id=" + id;
	parametros += "&fecha=" + fecha;
	parametros += "&texto=" + texto;
	parametros += "&duracion=" + duracion;
	parametros += "&funcion=modificaNov";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/novedad.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eModificaNov;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eModificaNov(){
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
		else{alert("ERROR al Modificar tabla bol_novedades.\n");}
	}
}

function listBorraNov(){
	var fecha = document.getElementById('fecha').value;
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=listBorraNov";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/novedad.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eListBorraNov;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eListBorraNov(){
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
			document.getElementById('sonNovedades').innerHTML = re;
		}else{
			document.getElementById('sonNovedades').innerHTML = "";
			alert("No Existen Novedades En La Fecha Indicada.\n");
		}
	}
}

function eliminaNov(id){
	var mensaje = "Seguro que desea eliminar la novedad indicada?.\n";
	if(confirm(mensaje)){
		//alert("si");
		var parametros = "id=" + id;
		parametros += "&funcion=borraNov";		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/novedad.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eBorraNov;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}else{
		alert("NOOO!!!");
	}
}

function eBorraNov(){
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
			//verificaDiario();			
			setTimeout('listBorraNov()', 250);
		}else{
			alert("ERROR No se ha eliminado \nla Novedad Seleccionada.\n");				  
		}		
	}
}

function novTodos(campo,metodo){
	var parametros = "funcion=novTodos";	
	parametros += "&campo="+campo;
	parametros += "&metodo="+metodo;
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/novedad.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eNovTodos;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eNovTodos(){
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
			alert("No existe Novedad Cargada.\n");			
		}else{
			document.getElementById('miTabla').innerHTML = re;
		}
	}
}

function abrirEsp(id){
	// if(ventana_secundaria){ventana_secundaria.close();}
	 var URL = "verEsp.php?id=" + id;
	 //guardo la referencia de la ventana para poder utilizarla luego
	 ventana_secundaria = window.open(URL,"miventana","width=750,height=500,top=25,left=5,menubar=yes,directories=no,location=yes,status=no,toolbar=no,scrollbars=yes")
}

function buscaEsp(id){
	//alert("id: "+id);
	var parametros = "id=" + id;
	parametros += "&funcion=buscaEsp";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/especial.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaEsp;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaEsp(){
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
		if(datos!=""){
			document.getElementById('sonDatos').innerHTML = datos;
			document.getElementById('esTexto').innerHTML = texto;			
		}else{//datos!=""
			document.getElementById('sonDatos').innerHTML = "";
			document.getElementById('esTexto').innerHTML = "";		
			alert("ERROR: Imposible Encontrar Especial Citado.\n");
		}//datos!=""		
	}
}

function filtraNov(){
	var campo = document.getElementById('sFiltro').value;
	var filtro = document.getElementById('txtFiltro').value;
	
	if(filtro==""){
		
	}else{//(filtro=="")
		var parametros = "funcion=filtrar";	
		parametros += "&campo="+campo;
		parametros += "&filtro="+filtro;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/novedad.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eNovTodos;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}//(filtro=="")
}

function limpiarNov(){
	//document.getElementById('sFiltro').value="doc_fecha";
	document.getElementById('txtFiltro').value="";
	novTodos("id_novedad","ASC");	
}

function consultar(){
	document.getElementById('textoCompleto').innerHTML = ""
	//document.getElementById('tabla').style.display="none";
	var fecha = document.getElementById('fecha').value;
	var tema = document.getElementById('txtTema').value;
	if(tema!=""){
		tema = tema.trim();
		document.getElementById('txtTema').value = tema;
	}
	var titulo = document.getElementById('txtTitulo').value;
	if(titulo!=""){
		titulo = titulo.trim();
		document.getElementById('txtTitulo').value = titulo;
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
		if(tema==""){
			if(titulo==""){
				if(texto==""){
					if(fuente==""){
						alert("ERROR: Ingresar algún dato.\n");
						return;
					}//(fuente=="")
				}//(texto=="")
			}//(autor=="")
		}//(titulo==")
	}//(fecha=="")
	
	
	if(fecha!="" || tema!="" || titulo!="" || texto!="" || fuente!=""){
		
		var parametros = "funcion=consultar";	
		parametros += "&fecha="+fecha;
		parametros += "&tema="+tema;
		parametros += "&titulo="+titulo;
		parametros += "&texto="+texto;
		parametros += "&fuente="+fuente;
		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/especial.php";	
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
		document.getElementById('sonEspeciales').style.display="block";
		document.getElementById('sonEspeciales').innerHTML = re;
		//alert(re);				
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
		var url = "funciones/especial.php";	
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
				alert("ERROR: Especial citado sin Texto.\n");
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
					document.getElementById('sonEspeciales').style.display="none";
					document.getElementById('tabla').style.display="none";
				}//re=="2"
			}//re=="0"
		}//re!=""
	}
}

function veLista(){
	document.getElementById('sonEspeciales').style.display="block";
	document.getElementById('tabla').style.display="block";
	document.getElementById('textoCompleto').style.display="none";
	document.getElementById('textoCompleto').innerHTML = "";
	document.getElementById('botones').style.display="none";
}

function veTabla(){
	document.getElementById('sonEspeciales').style.display="none";
	document.getElementById('tabla').style.display="block";
	document.getElementById('textoCompleto').style.display="none";
	document.getElementById('textoCompleto').innerHTML = "";
	document.getElementById('botones').style.display="none";
}

function borraConsulta(){
	document.getElementById('textoCompleto').innerHTML = ""	
	document.getElementById('sonEspeciales').innerHTML = ""	
	document.getElementById('fecha').value = "";
	document.getElementById('txtTema').value = "";
	document.getElementById('txtTitulo').value = "";
	document.getElementById('txtTexto').value = "";
	document.getElementById('txtFuente').value = "";	
}

