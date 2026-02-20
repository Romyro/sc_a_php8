// JavaScript Document
function valeFal(){		
	var accionF = document.getElementById('accionF').value;
	var fecha = document.getElementById('fecha').value;		
	var expediente = document.getElementById('expediente').value;	
	//var esValido = false;
	if(fecha==""){
		alert("\nERROR: Ingresar Fecha.\n");
		return false;		
	}else{//(fecha=="")
		if(expediente==""){
			alert("\nERROR: Ingresar Número de Expte.\n");
			document.getElementById('expediente').focus();
			return false;			
		}else{//(expediente=="")			
			if(accionF=="buscarF"){
				var sInstancia = document.getElementById('sInstancia').value;	
				if(sInstancia=="0" || sInstancia==""){
					alert("\nERROR: Seleccionar Instancia.\n");
					document.getElementById('sInstancia').focus();
					return false;
				}				
			}
			
			var sTribunal = document.getElementById('sTribunal').value;	
			if(sTribunal=="0" || sTribunal==""){
				alert("\nERROR: Seleccionar Tribunal.\n");
				document.getElementById('sTribunal').focus();
				return false;
			}else{//(sTribunal=="0" || sTribunal=="")
				//if(accionF=="buscarF"){buscaF(); } //fallos.js
				//if(accionF=="cargarF"){masDatos();}
				return true;
			}
		}
	}
}

function masDatos(){
	var actor = document.getElementById('actor').value;					
	document.getElementById('actor').value = actor;
	if(actor==""){
		alert("\nERROR: INGRESAR ACTOR.\n");
		document.getElementById('actor').focus();
		return false;
	}else{//(actor=="")
		actor = actor.trim();
		actor = actor.toUpperCase();
		var demandado = document.getElementById('demandado').value;
		demandado = demandado.trim();
		demandado = demandado.toUpperCase();
		document.getElementById('demandado').value = demandado
		var objeto = document.getElementById('objeto').value;
		objeto = objeto.trim();
		objeto = objeto.toUpperCase();
		document.getElementById('objeto').value = objeto
		var magistrados = document.getElementById('magistrados').value;
		if(magistrados==""){
			alert("\nERROR: INGRESAR MAGISTRADOS.\n");
			document.getElementById('magistrados').focus();
			return false;
		}else{//(magistrados=="")
			magistrados = magistrados.trim();
			magistrados = magistrados.toUpperCase();
			document.getElementById('magistrados').value = magistrados;
			var tipo = document.getElementById('tipo').value;
			if(tipo=="0" || tipo==""){
				alert("\nERROR: SELECCIONAR RESOLUCIÓN.\n");
				document.getElementById('tipo').focus();
				return false;
			}else{//(tipo=="0" || tipo=="")
				var libro = document.getElementById('libro').value;								
				var fojas = document.getElementById('fojas').value;
				return true;
			}//(tipo=="0" || tipo=="")
		}//(magistrados=="")						
	}//(actor=="")									
}

function actualizaF(){
	var accionF = document.getElementById('accionF').value;
	var fecha = document.getElementById('fecha').value;		
	var expediente = document.getElementById('expediente').value; //alert(expediente);
	var sTribunal = document.getElementById('sTribunal').value;	
	var actor = document.getElementById('actor').value;	
	var demandado = document.getElementById('demandado').value;	
	var objeto = document.getElementById('objeto').value;	
	var magistrados = document.getElementById('magistrados').value;	
	var tipo = document.getElementById('tipo').value;	
	var libro = document.getElementById('libro').value;	
	var fojas = document.getElementById('fojas').value;
	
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
	var accionF = document.getElementById('accionF').value;
	if(ajax.readyState==4){	
		if(ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;		
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			var re = resp.split("@@");
			var afectados = re[0];
			var fallo = re[1];
			if(afectados=="1"){
				document.getElementById('fallo').value = fallo;
				alert("\nGRABACIÓN/MODIFICACIÓN EXITOSA.\n");
				document.f1.action="estaFal.php";
				document.f1.submit();				
			}else{
				alert("\nERROR: FALLO NO GRABADO/MODIFICADO.\n");				
			}
		}
	}
}

function buscaF(){
	var parametros = "funcion=buscaF"; 
	
	if(document.getElementById('accionF')){
		var accionF = document.getElementById('accionF').value;
		parametros += "&accion=" + encodeURIComponent(accionF);
	}
	
	if(document.getElementById('fallo')){
		var fallo = document.getElementById('fallo').value;	
		if(fallo!=""){parametros += "&fallo=" + encodeURIComponent(fallo);}
	}
	
	if(document.getElementById('fecha')){
		var fecha = document.getElementById('fecha').value;		
		if(fecha!=""){parametros += "&fecha=" + encodeURIComponent(fecha);}
	}
	
	if(document.getElementById('expediente')){
		var expediente = document.getElementById('expediente').value; //alert(expediente);
		if(expediente!=""){parametros += "&expediente=" + encodeURIComponent(expediente);}
	}
	
	if(document.getElementById('sTribunal')){
		var sTribunal = document.getElementById('sTribunal').value;	
		if(sTribunal!=""){parametros += "&sTribunal=" + encodeURIComponent(sTribunal);}
	}	
	//alert(parametros); return;
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/fallos.php";	
		//alert("p: "+parametros);	
		ajax.onreadystatechange=eBuscaF;	
		ajax.open("POST",url,true);	
		ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8')
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaF(){
	var accion = document.getElementById('accionF').value;
	if(ajax.readyState==4){	
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp); return;	
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			re = resp.split("@@");
			var accion = document.getElementById('accionF').value;
			
			if(accion=="editarF"){
				//cantF fec exp act dem obj mag tip lib foj;
				var cantF = re[0];
				document.getElementById('fecha').value = re[1];
				fecIni = re[1];
				document.getElementById('expediente').value = re[2];
				expIni = re[2];
				document.getElementById('actor').value = re[3];
				document.getElementById('demandado').value = re[4];
				document.getElementById('objeto').value = re[5];
				document.getElementById('magistrados').value = re[6];
				document.getElementById('tipo').value = re[7];
				document.getElementById('libro').value = re[8];
				document.getElementById('li').value = parseInt(re[8].slice(1));
				document.getElementById('fojas').value = re[9];		
				document.getElementById('fo').value = parseInt(re[9]);
				taIni = re[10];
				document.getElementById('accionF').value = "modificarF";
			}
			
			if(accion=="buscarFS"){
				//$cantF."@@".$esFallo."@@".$cantS."@@".$sonSumarios;
				var cantF = re[0];
				var esFallo = re[1]; 
				var cantS = re[2];
				var sonSumarios = re[3];
				document.getElementById('esFallo').innerHTML = esFallo;
				document.getElementById('sonSumarios').innerHTML = sonSumarios;
				document.getElementById('cantSumarios').innerHTML = "Sumarios: " + cantS;
			}
			
			
			if(accion=="buscarF"){
				var cantidad = re[0]; 	cantidad = parseInt(cantidad);
				var fallo = re[1];
				if(cantidad==1){
					document.getElementById('fallo').value = fallo;
					document.f1.action="estaFal.php";
					document.f1.submit();
				}else{//cantidad==1)
					if(cantidad==0){
						document.getElementById('accionF').value = "cargarF";
						document.f1.action="datosFal.php";
						document.f1.submit();
					}
				}//cantidad==1)
			}else{//(accion=="buscarF")
				if(accion=="mostrarF" || accion=="acotarF"){
					var cantidad = re[0]; 	cantidad = parseInt(cantidad);
					var esFallo = re[1];
					document.getElementById('esFallo').innerHTML = esFallo;
				}
			}//(accion=="buscarF")
		}
	}
}

function verificaFal(){
	var fecha = document.getElementById('fecha').value;
	var expediente = document.getElementById('expediente').value;
	var sTribunal = document.getElementById('sTribunal').value;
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
	//var accion = document.getElementById('accionF').value;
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
				var nomT = document.getElementById('nomTri').value;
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
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";
	if(confirm(mensaje)){//alert("si");		
		var fallo = document.getElementById('fallo').value;
		var sTribunal = document.getElementById('sTribunal').value;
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
	//var accion = document.getElementById('accionF').value;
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
			
			if(cantF==1){
				
				if(afecRel>0){
					msg+= "Eliminación Exitosa de Tabla Relaciones.\n";
					if(relacionados!=""){
						setTimeout('borraS(relacionados)',100);//sumarios.js;
					}
				}else{
					if(relacionados!=""){
						msg+= "Error: fallo NO ELIMINADO de Tabla Relaciones.\n";
					}
				}
				
				if(afecFal == 1){
					msg+= "Eliminación Exitosa de Tabla Fallos.\n";
					alert(msg);
					document.f1.action="datosIni.php";
					document.f1.submit();	
				}
				else{msg+= "Error al Eliminar de Tabla Fallos.\n";}
				
			}else{//(cantF==1)
				if(cantF==0){
				}else{//(cantF==0)
					if(cantF>1){
					}else{//(cantF>1)
					}//(cantF>1)
				}//(cantF==0)
			}//(cantF==1)
			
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
	//var accion = document.getElementById('accionF').value;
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