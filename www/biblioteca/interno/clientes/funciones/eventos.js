// JavaScript Document
function eligeLetra(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var te = String.fromCharCode(tecla).toUpperCase(); alert("tecla="+te); //return;
	//var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; alert(o.id);
	var L = $('lista');
	//var ele = getElementsByClass(L,"linkC","*");
	var ele = L.getElementsByTagName("A")
	//alert(ele.length);
	var i= 0;
	for(i=0;i<ele.length;i++){
		var t = ele[i].innerHTML.toUpperCase(); 
		
		if(t[0]==te){
		//	alert(t); 
			var padre = ele[i].parentNode.id; alert(padre); 
			//var x = $(padre).marginTop;
			//alert(x); return;
			var id = ele[i].id; alert(id);
			
			var x = ele[i].style.right;
			alert(x);
    		//var y = event.clientY;
			//alert(id);
			//$(id).focus();
			//$(id).;
			return;
		}
		
		
		//alert(t[0]); return;
		//alert(pos); return;
		//if(ubica===te{alert(t); return; }
		//;
		//alert(id); 
	}

}

function siguiente(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	
	//alert(origen.id);
	//var tipo = origen.nodeType; alert("Tipo: " + tipo);
	//var valor = origen.nodeValue; alert("Valor: " + valor); //return;
	//var nombre = origen.nodeName; alert("Nombre: " + nombre);
	var ide = origen.id; //alert("Id: " +ide);
	//var dato = origen.value; //alert("dato: " + dato);	return;	
	//var long = dato.length; alert(long);
	//alert("la tecla pulsada es: " + tecla);
	//var datosFallo = $
	if(tecla==13){
		switch(ide){
			case "apellido": $('nombre').focus(); return false; break;
			case "nombre": $('cargo').focus(); return false; break;
			case "categoria": $('cargo').focus(); return false; break;
			case "cargo": $('dom_lab').focus(); return false; break;
			case "dom_lab": $('tel_lab').focus(); return false; break;
			case "tel_lab": $('mail_lab').focus(); return false; break;
			case "mail_lab": $('dom_part').focus(); return false; break;
			case "dom_part": $('telf_part').focus(); return false; break;
			case "telf_part": $('telm_part').focus(); return false; break;
			case "telm_part": $('mail_part').focus(); return false; break;
			case "mail_part": $('observaciones').focus(); return false; break;
			case "observaciones": $('bABM').focus(); return false; break;
		}
	}
	return true;
}



function validarEmail(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	var valor = $(origen).value;
	if(valor!=""){
		if (/^w+([.-]?w+)*@w+([.-]?w+)*(.w{2,3})+$/.test(valor)){
			var status = "";
			return true;
		}else{
			var status = "\nERROR: E-mail NO Valido.\n"
			alert(status);
			$(origen).focus();
			return false;
		}
	}
}


function numerosyGuion(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	
	var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
    if((tecla!=8 && (tecla < 48 || tecla > 57)) && tecla!=13 && tecla!=32 && tecla!=45) {
        status = "\nERROR: Ingresar numeros, guiones y/o espacio.\n"
		alert(status);
        return false
    }else{status=""; return true; }
	
}

function evtBuscaDNI(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	
	var nodo = $('esListado');
	borraHijos(nodo);
	$('sonDatosC').innerHTML = "";
	var dni = $('dni').value;
	var longi = dni.length;
	var accion = $('accion').innerHTML;
	$('esEspera').style.display = "block";	
	if(longi>0){
		abortarAjax();//ajax.js
		var parametros = "funcion=buscaDni";
		parametros+= "&dni=" + encodeURIComponent(dni);					
	
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
		 	if(ajax.readyState==4 && ajax.status==200){
				$('esEspera').style.display = "none";	
				var resp = ajax.responseText; //alert(resp); return;
				resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar blancos al principio y final				
				if(tecla==13){
					if(resp==""){
						$('busqueda').innerHTML= "sinCoincidencias"
						if(accion=="inicio"){elige('carga'); }
						if(accion=="carga"){$('apellido').focus(); }
					}//(resp=="")
					if(resp!=""){
						$('busqueda').innerHTML = "conCoincidencias";
						if(accion=="inicio"){$('esListado').innerHTML = resp;}
						if(accion=="carga"){inicio(); buscaDni(dni);}
					}//(resp!="")
				}//(tecla==13)
				
				if(tecla==8){				
					if(resp!=""){
						$('busqueda').innerHTML = "conCoincidencias";
						if(accion=="inicio"){$('esListado').innerHTML = resp;	}
						if(accion=="carga"){
							inicio();
							$("dni").value = dni;
							$("dni").focus();
							buscaDni(dni);
						}//(accion=="carga")
					}//(resp!="")
				}//(tecla==8)
				
				if(tecla!=8 && tecla!=13){
					if(resp==""){				
						$('busqueda').innerHTML = "sinCoincidencias";
						if(accion=="inicio"){
							$('esListado').innerHTML = "SIN COINCIDENCIAS"; }
						if(accion=="carga"){}
					}//(resp=="")				
					if(resp!=""){
						$('busqueda').innerHTML = "conCoincidencias";
						if(accion=="inicio"){$('esListado').innerHTML = resp;	}
						if(accion=="carga"){
							inicio();
							buscaDni(dni);
							$("dni").value = dni;
							$("dni").focus();							
						}//(accion=="carga")
					}//(resp!="")
				}//(tecla!=8 && tecla!=13)		
		  	  }//(ajax.readyState==4 && ajax.status==200)
		    }//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");} 
	}else{
		$('busqueda').innerHTML = "";
	}//(longi>1)
}

function completaMail(elEvento){
	var evento = window.event || elEvento;
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 
	var ide = origen.id; //alert(ide);
	var valor = $(ide).value; //alert(valor);
	if(valor!=""){
		valor = valor.toLowerCase();
		var mail = valor + "@jus.mendoza.gov.ar";
		$(ide).value = mail;
	}
	
}

function soloNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var patron = /^[0-9]+$/;	
	if(tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
	return patron.test(te);	
}
///////////////////////

function evtBusca(event){
	var busca = "";
	var longi = 0;
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	
	//alert(id); return;
	if(id=="dni"){		
		var dni = $('dni').value;
		longi= dni.length;
		busca = "D"
		if(tecla==13){
		var masD = $('masDatos').style.display		
		if(masD=="block"){$('apellido').focus(); return; }
	}
		
	}//(id=="dni")
	
	if(id=="ape"){
		var ape = $('ape').value;
		longi= ape.length;
		busca = "A";
	}//(id=="ape")
	
	if(longi<1){
		borraHijos($('esCantidad'));
		borraHijos($('esListado'));
		if(busca=="D"){$('masDatos').style.display = "block"; }
		return;
	}
	
	var parametros = "funcion=buscaEvt";
	
	if(longi>0){
		parametros+= "&busca=" + encodeURIComponent(busca)
		if(busca=="A"){parametros+= "&ape=" + encodeURIComponent(ape); }
		if(busca=="D"){parametros+= "&dni=" + encodeURIComponent(dni); }
		$('esCantidad').innerHTML = "Buscando...";
	
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText;
				resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar espacios en blanco inicio y final
				r = resp.split("@@");
				if(r[0]>0){
					$('esCantidad').innerHTML = "Encontrados: " + r[0];
					$('esListado').innerHTML = r[1];	
					if(busca=="D"){$('masDatos').style.display = "none";	}
					if(r[0]>12){altura(); }
					$('esCantidad').innerHTML = "Encontrados: " + r[0];
					$('esListado').innerHTML = r[1];	
				}
				
				if(r[0]==0){
					borraHijos($('esCantidad'));
					borraHijos($('esListado'));
					if(busca=="D"){$('masDatos').style.display = "block"; }
				}
				
				
				
			  }//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}    
	
	}//(longi>0)
	
	
	
}


function evtBuscaApe(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	
	//alert(id); return;
	var ape = $('ape').value;
	var longi= ape.length;
	if(longi==0){
		borraHijos($('esCantidad'));
		borraHijos($('esListado'));
	}
	if(longi>0){
		$('esCantidad').innerHTML = "Buscando...";
		abortarAjax();//ajax.js
		var parametros = "funcion=buscaApe";
		parametros+= "&ape=" + encodeURIComponent(ape);		//alert(parametros); return;
		ajax = crearInstancia(); 		  
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
			  	var resp = ajax.responseText;
				resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar espacios en blanco inicio y final
				r = resp.split("@@");
				if(r[0]>0){
					$('esCantidad').innerHTML = "Encontrados: " + r[0];
					$('esListado').innerHTML = r[1];	
					if(r[0]>12){ altura(); }
				}
				if(r[0]==0){
					borraHijos($('esCantidad'));
					borraHijos($('esListado'));
				}
				  
			  }//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}    
	}//(longi>0)
	
	
	
}




function evtBuscaDNI(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	

	var dni = $('dni').value;
	var longi = dni.length;
	if(tecla==13){
		var masD = $('masDatos').style.display		
		if(masD=="block"){$('apellido').focus(); return; }
	}
	if(longi<=1){
		borraHijos($('esCantidad'));
		borraHijos($('esListado'));
		$('masDatos').style.display = "block";
	}
	if(longi>0){
		//$('esEspera').style.display = "block";	
		$('esCantidad').innerHTML = "Buscando...";
		abortarAjax();//ajax.js
		var parametros = "funcion=buscaDni";
		parametros+= "&dni=" + encodeURIComponent(dni);		
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				 // $('esEspera').style.display = "none";	
				  var resp = ajax.responseText;				  
				  resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar espacios en blanco inicio y final
				  r = resp.split("@@");				  
				  if(r[0]==0){
				 	 borraHijos($('esCantidad'));
				  	 borraHijos($('esListado'));
					 $('masDatos').style.display = "block";
				  }
				  if(r[0]>0){
				 	 $('esCantidad').innerHTML = "Encontrados: " + r[0];
				  	 $('esListado').innerHTML = r[1];	
					 $('masDatos').style.display = "none";					
				  }
				  
			  }//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}      
				
	}//if(longi>0)	
}
