// JavaScript Document
function valeFal(){		
	var accionF = $('accionF').value;// alert(accionF);
	var fecha = $('fecha').value;		
	var expediente = $('expediente').value;	
	//var esValido = false;
	if(fecha==""){
		alert("\nERROR: Ingresar Fecha.\n");
		return;		
	}
	if(expediente==""){
		alert("\nERROR: Ingresar Número de Expte.\n");
		$('expediente').focus();
		return;			
	}
	if(accionF=="buscarF"){
		var sInstancia = $('sInstancia').value;	
		if(sInstancia=="0" || sInstancia==""){
			alert("\nERROR: Seleccionar Instancia.\n");
			$('sInstancia').focus();
			return;
		}				
	}
			
	var sTribunal = $('sTribunal').value;	
	if(sTribunal=="0" || sTribunal==""){
		alert("\nERROR: Seleccionar Tribunal.\n");
		$('sTribunal').focus();
		return false;
	}else{//(sTribunal=="0" || sTribunal=="")
				//if(accionF=="buscarF"){buscaF(); } //fallos.js
				//if(accionF=="cargarF"){masDatos();}
		return true;
	}
		//}
	//}
}

function masDatos(){
	var actor = $('actor').value;					
	$('actor').value = actor;
	if(actor==""){
		alert("\nERROR: INGRESAR ACTOR.\n");
		$('actor').focus();
		return false;
	}else{//(actor=="")
		actor = actor.trim();
		actor = actor.toUpperCase();
		var demandado = $('demandado').value;
		demandado = demandado.trim();
		demandado = demandado.toUpperCase();
		$('demandado').value = demandado
		var objeto = $('objeto').value;
		objeto = objeto.trim();
		objeto = objeto.toUpperCase();
		$('objeto').value = objeto
		var magistrados = $('magistrados').value;
		if(magistrados==""){
			alert("\nERROR: INGRESAR MAGISTRADOS.\n");
			$('magistrados').focus();
			return false;
		}else{//(magistrados=="")
			magistrados = magistrados.trim();
			magistrados = magistrados.toUpperCase();
			$('magistrados').value = magistrados;
			var tipo = $('tipo').value;
			if(tipo=="0" || tipo==""){
				alert("\nERROR: SELECCIONAR RESOLUCIÓN.\n");
				$('tipo').focus();
				return false;
			}else{//(tipo=="0" || tipo=="")
				var libro = $('libro').value;								
				var fojas = $('fojas').value;
				return true;
			}//(tipo=="0" || tipo=="")
		}//(magistrados=="")						
	}//(actor=="")									
}

function actualizaF(){
	var accionF = $('accionF').value;
	var fecha = $('fecha').value;		
	var expediente = $('expediente').value; //alert(expediente);
	var sTribunal = $('sTribunal').value;	
	var actor = $('actor').value;	
	var demandado = $('demandado').value;	
	var objeto = $('objeto').value;	
	var magistrados = $('magistrados').value;	
	var tipo = $('tipo').value;	
	var libro = $('libro').value;	
	var fojas = $('fojas').value;
	
	if(accionF=="cargarF"){
		var parametros = "funcion=cargaF";
	}else{
		if(accionF=="modificarF"){
			var parametros = "funcion=modificaF";
			parametros+= "&fallo=" +encodeURIComponent(fallo);
		}
	}
		
	parametros += "&fecha=" + encodeURIComponent(fecha);
	parametros += "&expediente=" + encodeURIComponent(expediente);
	parametros += "&sTribunal=" + encodeURIComponent(sTribunal);
	parametros += "&actor=" + encodeURIComponent(actor);	
	parametros += "&demandado=" + encodeURIComponent(demandado);
	parametros += "&objeto=" + encodeURIComponent(objeto);
	parametros += "&magistrados=" + encodeURIComponent(magistrados);
	parametros += "&tipo=" + encodeURIComponent(tipo);
	parametros += "&libro=" + encodeURIComponent(libro);
	parametros += "&fojas=" + encodeURIComponent(fojas); //alert("p: "+parametros);	
	
	ajax = crearInstancia();	
	if(ajax){
		//ajax.abort();
		var url = "funciones/fallos.php";	
		ajax.onreadystatechange=eActualizaF; 
		ajax.open("POST",url,true);		
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eActualizaF(){
	var accionF = $('accionF').value;
	if(ajax.readyState==4){	
		if(ajax.status==200){
			if($('bAceptar')){$('bAceptar').disabled = false; }
			var resp = ajax.responseText; //alert(resp); return;		
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			var re = resp.split("@@");
			var afectados = re[0];
			var fallo = re[1];
			if(afectados=="1"){
				$('fallo').value = fallo;
				alert("\nGRABACIÓN/MODIFICACIÓN EXITOSA.\n");
				$('f1').action="estaFal.php";
				$('f1').submit();				
			}else{
				alert("\nERROR: FALLO NO GRABADO/MODIFICADO.\n");				
			}
		}
	}
}

function buscaF(){
	var parametros = "funcion=buscaF"; 	
	if($('accionF')){
		var accionF = $('accionF').value;
		parametros += "&accion=" + encodeURIComponent(accionF);
	}
	
	if($('fallo')){
		var fallo = $('fallo').value;	//alert(fallo); return;
		if(fallo!=""){parametros += "&fallo=" + encodeURIComponent(fallo);}
	}
	
	if($('fecha')){
		var fecha = $('fecha').value;		
		if(fecha!=""){parametros += "&fecha=" + encodeURIComponent(fecha);}
	}
	
	if($('expediente')){
		var expediente = $('expediente').value; //alert(expediente);
		if(expediente!=""){parametros += "&expediente=" + encodeURIComponent(expediente);}
	}
	
	if($('sTribunal')){
		var sTribunal = $('sTribunal').value;	
		if(sTribunal!=""){parametros += "&sTribunal=" + encodeURIComponent(sTribunal);}
	}	
//	alert(parametros); //return;
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/fallos.php";	
//		alert("p: "+parametros);	
		ajax.onreadystatechange=eBuscaF;	
		ajax.open("POST",url,true);	
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaF(){
	var accion = $('accionF').value;
	if(ajax.readyState==4){	
		if(ajax.status==200){
	
			if($('bAceptar')){$('bAceptar').disabled = false; }
			resp = ajax.responseText; //alert(resp); return;	
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			re = resp.split("@@");
			var accion = $('accionF').value;
			
			if(accion=="editarF"){
				//cantF fec exp act dem obj mag tip lib foj;
				var cantF = re[0];
				$('fecha').value = re[1];
				fecIni = re[1];
				$('expediente').value = re[2];
				expIni = re[2];
				$('actor').value = re[3];
				$('demandado').value = re[4];
				$('objeto').value = re[5];
				$('magistrados').value = re[6];
				$('tipo').value = re[7];
				$('libro').value = re[8];
				$('li').value = parseInt(re[8].slice(1));
				$('fojas').value = re[9];		
				$('fo').value = parseInt(re[9]);
				taIni = re[10];
				$('accionF').value = "modificarF";
			}
			
			if(accion=="buscarFS"){
				//$cantF."@@".$esFallo."@@".$cantS."@@".$sonSumarios;
				var cantF = re[0];
				var esFallo = re[1]; 
				var cantS = re[2];
				var sonSumarios = re[3];
				var permiso = re[4];
				$('esFallo').innerHTML = esFallo;
				$('sonSumarios').innerHTML = sonSumarios;
				$('cantSumarios').innerHTML = "Sumarios: " + cantS;
				
				if(permiso!=""){
					$('menu1').innerHTML = '<li style="width:80%;"><a id="parcheOrigen">Fallo Cargado por el Tribunal de Origen</a></li> ' + '<li><a href="#" onclick="cancela()" ><b>Volver al Inicio</b></a></li>';
					$('bNeoSum').disabled = true;
				//alert(permiso);
				/*	var A = $('menu1').getElementsByTagName("A");
					for(var i=0; i< A.length; i++){
						A[i].disabled = true;
						//A[i].style.color = "#999";
						
						 //var aux = A[i].innerHTML; alert(aux);
					}//for
				*/
				
				
				}
				
			}
			
			
			if(accion=="buscarF"){
				var cantidad = re[0]; 	cantidad = parseInt(cantidad);
				var fallo = re[1];
				var permiso = re[2];
				
				if(cantidad==1){//alert(".");
					$('fallo').value = fallo;
					$('f1').action="estaFal.php?fallo=" +fallo;
					$('f1').submit();
				}
				if(cantidad==0){
					$('accionF').value = "cargarF";
					$('f1').action="datosFal.php";
					$('f1').submit();
				}				
			}else{//(accion=="buscarF")
				if(accion=="mostrarF" || accion=="acotarF"){
					var cantidad = re[0]; 	cantidad = parseInt(cantidad);
					var esFallo = re[1];
					$('esFallo').innerHTML = esFallo;
				}
			}//(accion=="buscarF")
		}
	}
}

function verificaFal(){
	var fecha = $('fecha').value;
	var expediente = $('expediente').value;
	var sTribunal = $('sTribunal').value;
	var parametros = "funcion=verificaFal";
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&expediente=" + encodeURIComponent(expediente);
	parametros+= "&sTribunal=" + encodeURIComponent(sTribunal);
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/fallos.php";	
		//alert("p: "+parametros);	
		ajax.onreadystatechange=eVerificaF;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
	
}

function eVerificaF(){
	//var accion = $('accionF').value;
	if(ajax.readyState==4){	
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp); return;					
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			re = resp.split("@@");
			var cantF = re[0]; cantF = parseInt(cantF);
			if(cantF==0){
				//var n = true;
				//return true;
				modificacion = true;
			}//SI PUEDE MODIFICAR
			if(cantF==1){//NO PUEDE MODIFICAR
				var expte = re[1];
				var fecha = re[2];
				var fallo = re[3];
				var nomT = $('nomTri').value;
				var msg = "\nDATOS INCORRECTOS\n";
				msg += "\nYa existe la causa del " + fecha;
				msg += "\n "+ expte;
				msg += "\n" + nomT ;
				msg += "\nFallo: " + fallo + "\n";
				alert(msg);		
				//var n = false;
				//return false;
				modificacion = false;
			}
			if(cantF > 1){
				alert("\nERROR GRAVE: Existen dos o más \nfallos con los mismos datos.\n");
				//var n = false;
				//return false;
				modificacion = false;
			}//ERROR GRAVE MAS DE UN FALLO DEL MISMO TRIBUNAL CON MISMA FECHA Y NUMERO			
		}
	}	
}


function borraFal(){
	var mensaje = "Seguro qué desea eliminar el Fallo ?.\n";
	if(confirm(mensaje)){//alert("si");		
		$('espere').style.display = "block";
		var fallo = $('fallo').value;
		var sTribunal = $('sTribunal').value;
		var parametros = "funcion=borraF";
		parametros += "&fallo=" + encodeURIComponent(fallo);
		parametros += "&sTribunal=" + encodeURIComponent(sTribunal);
		ajax = crearInstancia();	
		if(ajax){
			ajax.abort();
			var url = "funciones/fallos.php";	
			//alert("p: "+parametros);	
			ajax.onreadystatechange=eBorraFal;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}else{
		alert("\nNOOO!!!!\n");
	}	
}

function eBorraFal(){
	//var accion = $('accionF').value;
	if(ajax.readyState==4){	
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp); return;				
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			re = resp.split("@@");
			//$cantF."@@".$relacionados."@@".$afecRel."@@".$afecFal;
			var cantF = re[0]; cantF=parseInt(cantF);
			var relacionados = re[1]; 
			var afecRel = re[2]; afecRel = parseInt(afecRel);
			var afecFal = re[3]; afecFal = parseInt(afecFal);
			var msg="\n";
			//if(relacionados!=""){setTimeout('borraS(relacionados)',100);}//sumarios.js;
			//if(relacionados!=""){
				//msg+= "Error: fallo NO ELIMINADO de Tabla Relaciones.\n";	}
			if(afecFal == 1){
				msg+= "Eliminación Exitosa de Tabla Fallos.\n"; 
				//if(relacionados!=""){setTimeout('borraS(relacionados)',100); }//sumarios.js;
				borraS(relacionados);
				$('espere').style.display = "none"
				alert(msg);
				
				$('f1').action="datosIni.php";
				$('f1').submit();	
			}else{msg+= "Error al Eliminar de Tabla Fallos.\n"; alert(msg);}
				
		}
	}
}

function grabResolu(fallo,ta){
	alert(fallo);
	alert(ta);
}

function borraResolu(fallo,ta){
	if(fallo!="" && ta!=""){
		var parametros = "funcion=borraResolu";	
		parametros+= "&fallo=" + encodeURIComponent(fallo);
		parametros+= "&ta=" + encodeURIComponent(ta);
		ajax = crearInstancia();	
		if(ajax){
			ajax.abort();
			var url = "funciones/fallos.php";	
			//alert("p: "+parametros);	
			ajax.onreadystatechange=eBorraResolu;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}
	
}

function eBorraResolu(){
	//var accion = $('accionF').value;
	if(ajax.readyState==4){	
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp); return;					
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			//re = resp.split("@@");
			buscaF();
		}
	}
}

function abrirFallo(fallo,ta){
	
}

function ventanaSecundaria (URL){
   window.open(URL,"ventana1","width=120,height=300,scrollbars=NO")
} 


function soloNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var patron = /^[0-9]+$/;	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
	return patron.test(te);	
}