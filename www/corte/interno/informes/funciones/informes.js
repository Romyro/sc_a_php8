// JavaScript Document
function listaSum(campo,metodo){
	var parametros = "funcion=listaSum";
	parametros += "&campo=" + campo;
	parametros += "&metodo=" + metodo;
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/informes.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eListaFal;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}





function listaFal(campo,metodo){
	var parametros = "funcion=listaFal";
	parametros += "&campo=" + campo;
	parametros += "&metodo=" + metodo;
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/informes.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eListaFal;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eListaFal(){
	if(ajax.readyState==1){
		ajax.setRequestHeader('Content-Type','application/x-www-form-urlencoded;charset=UTF-8');
		document.getElementById('espera').style.visibility = "visible";
		document.getElementById('espera').style.display = "block";
	}
	
	if(ajax.readyState==4){
		document.getElementById('espera').style.visibility = "hidden";
		document.getElementById('espera').style.display = "none";		
		resp = ajax.responseText;	
		re = resp.replace(/\n/g, "");//alert(re);//re = re.split("@");var diario = re[0];
		//alert(re);		
		document.getElementById('miTablaFal').innerHTML = re;
		var fil = document.getElementById('fil').value;
		switch(fil){
			case "Fal":
				
				filtro = '<form id="tablaOrden" >';
				filtro+= 'Filtrar Por:';
				filtro+= '<select id="filtroFal">';
				filtro+= '<option value="sala">Sala</option>';
				filtro+= '<option value="fecha">Fecha</option>';
				filtro+= '<option value="expediente">Número</option>';
				filtro+= '<option value="actor">Carátula</option>';
				filtro+= '</select>';
				filtro+= '<input type="text" name="txtFiltro" id="txtFiltro" onBlur="validaFal()"  />';
				filtro+= '<input type="button" name="bFiltrar" id="bFiltrar" value="Filtrar" class="boton" onclick="filtraFal()" />';
				filtro+= '<input type="button" name="bLimpiar" id="bLimpiar" value="Limpiar" class="boton" onclick="limpiaFal()" />';
				filtro+= '</form>';
				
				
			break;
		}
	}
	
}

function filtraFal(){
	var campo = document.getElementById('filtroFal').value;
	var filtro = document.getElementById('txtFiltro').value;
	
	if(filtro==""){
		
	}else{//(filtro=="")
		var parametros = "funcion=filtraFal";	
		parametros += "&campo="+campo;
		parametros += "&filtro="+filtro;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/informes.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eListaFal;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}//(filtro=="")
}

function limpiaFal(){
	//document.getElementById('sFiltro').value="doc_fecha";
	document.getElementById('txtFiltro').value="";
	listaFal('sala','ASC');	
}


function verFal(id){
	
}


function filtraSum(){
	var campo = document.getElementById('filtroSum').value;
	var filtro = document.getElementById('txtFiltroS').value;
	
	if(filtro==""){
		
	}else{//(filtro=="")
		var parametros = "funcion=filtraSum";	
		parametros += "&campo="+campo;
		parametros += "&filtro="+filtro;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/informes.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eListaFal;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}//(filtro=="")
}

function limpiaSum(){
	//document.getElementById('sFiltro').value="doc_fecha";
	document.getElementById('txtFiltroS').value="";
	listaSum('fecha','ASC');	
}




/********/
function validaFallo(){
	var fecha = document.getElementById('fecha').value; //obligatorio
	//alert("Fecha: "+fecha);
	var tipo = document.getElementById('tipo').value; //obligatorio
	//alert("Tipo: "+tipo);
	var numero = document.getElementById('numero').value; //obligatorio
	//alert("Numero: "+numero);
	var caratula = document.getElementById('caratula').value; //obligatorio
	if(caratula!=""){
		caratula = caratula.trim();
		caratula = caratula.toUpperCase();
		document.getElementById('caratula').value = caratula;
	}
	//alert("Actor: "+actor);
	/*var demandado = document.getElementById('demandado').value;
	if(demandado!=""){
		demandado = demandado.trim();
		demandado = demandado.toUpperCase();
		document.getElementById('demandado').value = demandado;
	}
	//alert("Demandado: "+demandado);
	var objeto = document.getElementById('objeto').value;
	if(objeto!=""){
		objeto = objeto.trim();
		objeto = objeto.toUpperCase();
		document.getElementById('objeto').value = objeto;
	}
	//alert("Objeto: "+objeto);*/
	var magistrados = document.getElementById('magistrados').value; //obligatorio
	if(magistrados!=""){
		magistrados = magistrados.trim();
		magistrados = magistrados.toUpperCase();
		document.getElementById('magistrados').value = magistrados;
	}
	//alert("Magistrados: "+magistrados);
	var sala = document.getElementById('sala').value;//obligatorio
	//alert("Sala: "+sala);
	var libro = document.getElementById('libro').value;
	//alert("Libro: "+libro);
	var fojas = document.getElementById('fojas').value;
	//alert("Fojas: "+fojas);
	var id = document.getElementById('id').value;
	
	if(caratula==""){
		alert("ERROR: Ingresar Carátula.\n");
		document.getElementById('caratula').focus();
		return;
	}else{//(actor=="")		
		if(magistrados==""){
			alert("ERROR: Ingresar Magistrado/s.\n");
			document.getElementById('magistrados').focus();
			return;
		}else{//(magistrados=="")
			if(sala=="0" && tipo!="P" && tipo!="CP"){
				alert("ERROR: Ingresar Sala/s.\n");
				document.getElementById('sala').focus();
				return;
			}else{//(sala=="0")
				if(id==""){grabaFallo();}
				if(id > 0){
					//alert("MODIFICAR");
					modificaFallo();
				}
			}//(sala=="0")
		}//(magistrados=="")
	}//(actor=="")
}

function grabaFallo(){
	var fecha = document.getElementById('fecha').value; //obligatorio
	var tipo = document.getElementById('tipo').value; //obligatorio
	var numero = document.getElementById('numero').value; //obligatorio
	var caratula = document.getElementById('caratula').value; //obligatorio
	//var demandado = document.getElementById('demandado').value;
	//var objeto = document.getElementById('objeto').value;
	var magistrados = document.getElementById('magistrados').value; //obligatorio
	var sala = document.getElementById('sala').value;//obligatorio
	var libro = document.getElementById('libro').value;
	var fojas = document.getElementById('fojas').value;
	
	var parametros = "funcion=grabaFallo";
	parametros += "&fecha=" + fecha;	
	parametros += "&tipo=" + tipo;
	parametros += "&numero=" + numero;
	parametros += "&caratula=" + caratula;
	parametros += "&magistrados=" + magistrados;
	parametros += "&sala=" + sala;
	parametros += "&libro=" + libro;
	parametros += "&fojas=" + fojas;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaFallo;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaFallo(){
	if(ajax.readyState==1){
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=utf -8');
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		re = re.split("@");
		var afectados = re[0];
		var id = re[1];
		switch(afectados){
			case "0": 
				document.getElementById('fallo').value="";
				alert("ERROR: FALLO NO GRABADO.\n"); 
				break;
			case "1": 
				alert("GRABACIÓN EXITOSA.\n");
				document.getElementById('id').value=id;
				document.f2.action="falloExiste.php";
				document.f2.submit();
				break;
			default: 
				document.getElementById('fallo').value="";
				alert("ERROR.\n");
		}		
	}
}
	
function muestraFallo(){
	var id = document.getElementById('id').value;
	//alert(fallo);
	var parametros = "funcion=muestraFallo";
	parametros += "&id=" + id;	
	//alert(parametros);
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eMuestraFallo;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
	
}

function eMuestraFallo(){
	if(ajax.readyState==1){
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=utf -8');
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		document.getElementById('esFallo').innerHTML=re;
		/*
		
		re = re.split("@");
		var afectados = re[0];
		var id = re[1];
		switch(afectados){
			case "0": 
				document.getElementById('id').value="";
				alert("ERROR: FALLO NO GRABADO.\n"); 
				break;
			case "1": 
				alert("GRABACIÓN EXITOSA.\n");
				document.getElementById('id').value=id;
				document.f2.action="falloExiste.php";
				document.f2.submit();
				break;
			default: 
				document.getElementById('id').value="";
				alert("ERROR.\n");
		}		
		*/
	}
}	

function valModFal(){
	var fecha1 = document.getElementById('fecha').value;
	var tipo1 = document.getElementById('tipo').value;
	var numero1 = document.getElementById('numero').value;	
	var fecha2 = document.getElementById('fecha2').value;
	var tipo2 = document.getElementById('tipo2').value;
	var numero2 = document.getElementById('numero2').value;	
	var parametros = "fecha1=" + fecha1;
	parametros += "&fecha2=" + fecha2;
	parametros += "&numero1=" + numero1;
	parametros += "&numero2=" + numero2;
	parametros += "&tipo1=" + tipo1;	
	parametros += "&tipo2=" + tipo2;
	parametros += "&funcion=valModFal";	
		
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallo.php";	
		alert(parametros);	
		ajax.onreadystatechange=eValModFal;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eValModFal(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		alert(re);
		if(re=="1"){
			var fecha = document.getElementById('fecha').value;
			var tipo = document.getElementById('tipo').value;
			switch(tipo){
				case "A": var ti="Auto"; break;
				case "S": var ti="Sentencia"; break;
				case "P": var ti="Plenario"; break;
				case "CP": var ti="Auto"; break;
			}
			var numero = document.getElementById('numero').value;	
			var mensaje = "ERROR: Ya existe un " + ti + "\n";
			mensaje+= "correspondiente al Expte. Nº " + numero + "\n";
			mensaje+= "de Fecha: " + fecha + ".\n";
			mensaje+= "Cambie estos datos para modificar.\n\n"
			alert(mensaje);
		//re = re.split("@");
		}
		if(re=="0"){
			validaFallo();
		}
	}
}

function modificaFallo(){
	var id = document.getElementById('id').value; // alert("ID: " + id + "\n");
	var fecha = document.getElementById('fecha').value; //alert("FECHA: " + fecha + "\n");
	var tipo = document.getElementById('tipo').value; //alert("TIPO: " + tipo + "\n");
	var numero = document.getElementById('numero').value; //alert("NUMERO: " + numero + "\n");
	var caratula = document.getElementById('caratula').value; //alert("CARATULA: " + caratula + "\n");
	var magistrados = document.getElementById('magistrados').value; //alert("MAGISTRADOS: " + magistrados + "\n");
	var sala = document.getElementById('sala').value; //alert("SALA: " + sala + "\n");
	var libro = document.getElementById('libro').value; //alert("LIBRO: " + libro + "\n");
	var fojas = document.getElementById('fojas').value; //alert("FOJAS: " + fojas + "\n");
	
	var parametros = "funcion=modFal";
	parametros += "&id=" + id;
	parametros += "&fecha=" + fecha;
	parametros += "&tipo=" + tipo;
	parametros += "&numero=" + numero;
	parametros += "&caratula=" + caratula;
	parametros += "&magistrados=" + magistrados;
	parametros += "&sala=" + sala;
	parametros += "&libro=" + libro;
	parametros += "&fojas=" + fojas;
		
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallo.php";	
		alert(parametros);	
		ajax.onreadystatechange=eModFal;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eModFal(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//alert(re);
		if(re==1){
			alert("MODIFICACIÓN EXITOSA.\n");
			document.f2.action="falloExiste.php";
			document.f2.submit();
		}else{
			alert("ERROR AL MODIFICAR.\n");
		}
	}
}
function incluyeSum(sumario){
	var id = document.getElementById('id').value;
	//alert("ID: " + id);
	//alert("SUMARIO: " + sumario);
	var parametros = "funcion=incluyeSum";
	parametros += "&id=" + id;
	parametros += "&sumario=" + sumario;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eIncluyeSum;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
	//alert(ajax.onreadystatechange);
}

function eIncluyeSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//alert("Relacionados grabó:  "+re);
	}
}

function elimiFal(){
	var id = document.getElementById('id').value;
	//alert(id);
	//Consultar qué sumarios tiene relacionados
	var parametros = "funcion=buscaRelacion";
	parametros += "&id=" + id;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaRelacion;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
	//alert(ajax.onreadystatechange);
}

function eBuscaRelacion(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//alert(re);
		switch(re){
			case "0":alert("ERROR: No se econtró el fallo a borrar ¿¿ ??.\n"); break;
			case "1":
				alert("ELIMINACIÓN EXITOSA.\n");
				document.f1.action="inicio.php";
				document.f1.submit();
				break;
			case "2":
				var msg = "\nELIMINACIÓN SIN ÉXITO.\n";
				msg += "EL FALLO CONTIENE SUMARIOS ASOCIADOS.\n";
				msg += "BORRE LOS SUMARIOS Y POSTERIORMENTE EL FALLO.\n"
				msg += "   \n";
				alert(msg);			
			default:alert("\nERROR.\n");
		}//switch
	}
}

