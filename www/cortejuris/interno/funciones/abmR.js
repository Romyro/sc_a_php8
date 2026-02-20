// JavaScript Document
function cargarR(){
	document.getElementById('sonLesiones').style.display = "block";
	document.getElementById('botoneraI').style.display = "block";
	document.getElementById('caracter').focus();
	var boton = document.getElementById('b_abm');
	boton.value = "GRABAR RECLAMANTE";
	eval('boton.onclick= function(){abmR("a")}');	
}

function abmR(o,idR){//o = a:alta, m:modificacion; idR=id_reclamante tabla reclamantes. Si o="m"; entonces sii idR > 0 //
	//alert(o); alert(idR); return;
	var parametros = "";
	if(o=="a"){parametros+="funcion=alta"; }
	if(o=="m"){parametros+="funcion=modifica"; }
	//id_fallo
	var idf = document.getElementById('idF').innerHTML;
		if(idf==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&id_fallo=" + encodeURIComponent(idf);}
	//tribunal	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	var caracter = document.getElementById('caracter').value;
	if(caracter=="Seleccionar"){
		alert("\nERROR: Seleccionar Caracter.\n");
		document.getElementById('caracter').focus();
		return;
	}else{parametros+="&caracter=" + encodeURIComponent(caracter);}
	
	var reclamante = document.getElementById('reclamante').value; reclamante = reclamante.trim();
	if(reclamante==""){
		alert("\nERROR: Ingresar Reclamante.\n");
		document.getElementById('reclamante').focus();
		return;		
	}else{	   
	   	var uno = reclamante.charAt(0);
		uno = uno.toUpperCase();
		reclamante = reclamante.replace(reclamante.charAt(0),uno);
		document.getElementById('reclamante').value = reclamante;		
		parametros+= "&reclamante=" + encodeURIComponent(reclamante);	
	}
	
	var edad = document.getElementById('edad').value;
	parametros+= "&edad=" + encodeURIComponent(edad);	
	
	var sexo = document.getElementById('sexo').value;
	if(sexo=="Seleccionar"){sexo=""; }
	parametros+= "&sexo=" + encodeURIComponent(sexo);	
	
	var capacitacion = document.getElementById('capacitacion').value;
	if(capacitacion=="Seleccionar"){capacitacion=""; }
	parametros+= "&capacitacion=" + encodeURIComponent(capacitacion);
	
	var estadocivil = document.getElementById('estadocivil').value;
	if(estadocivil=="Seleccionar"){estadocivil=""; }
	parametros+= "&e_civil=" + encodeURIComponent(estadocivil);
	
	var ocupacion = document.getElementById('ocupacion').value; ocupacion = ocupacion.trim();
	if(ocupacion!=""){
		var uno = ocupacion.charAt(0);
		uno = uno.toUpperCase();
		ocupacion = ocupacion.replace(ocupacion.charAt(0),uno);
		document.getElementById('ocupacion').value = ocupacion;		
	}
	parametros+= "&ocupacion=" + encodeURIComponent(ocupacion);	
	
	var tipolesion = document.getElementById('tipolesion').value;
	if(tipolesion=="Seleccionar"){tipolesion=""; }
	parametros+= "&lesion=" + encodeURIComponent(tipolesion);
	
	var lugar = leerLosLugares(); alert(lugar); return;
	parametros+= "&lugar=" + encodeURIComponent(lugar);	
	
	var rubroL = leerLosRubrosL();	
	parametros+= "&rubroL=" + encodeURIComponent(rubroL);
	
	var observaciones = document.getElementById('observaciones').value; 
	observaciones = observaciones.trim();
	if(observaciones!=""){
		var uno = observaciones.charAt(0);
		uno = uno.toUpperCase();
		observaciones = observaciones.replace(observaciones.charAt(0),uno);
		document.getElementById('observaciones').value = observaciones;		
	}
	parametros+= "&observaciones=" + encodeURIComponent(observaciones);	
	
	if(o=="m"){
		if(idH>0){parametros+= "&id_reclamante=" + encodeURIComponent(idR); }
		else{
			alert("\nERROR GRAVE: id_reclamante no especificado.\n");
			return;
		}
	}//alert(parametros); //return;
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmR.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText;  alert(resp); // return;
			if(resp==""){alert("\nERROR: El Reclamante NO se ha grabado.\n"); }
			else{				
				limpiarI();
				document.getElementById('losReclamantes').style.display = "block";
				document.getElementById('losReclamantes').innerHTML = resp;
				var boton = document.getElementById('b_agregarI');
				boton.value = "Agregar Reclamantes";
				eval('boton.onclick= function(){abmR("a")}');	
			}				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}

function editaRe(idR){//idR = id_reclamante, tabla reclamantes
	var parametros = "funcion=buscarR";
	//id_fallo
	var idF = document.getElementById('idF').innerHTML; 	
	if(idF==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&id_fallo=" + encodeURIComponent(idF);}
	parametros+="&accion=editar";
	parametros+= "&id_reclamante="+ idR;	
	//alert(parametros);
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarR.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); //return;
			//$car."@@".$rec."@@".$eda."@@".$sex."@@".$cap."@@".$ocu."@@".$eci. "@@".$les."@@".$lug."@@".$rub."@@".$obs;				
			if(resp!=""){
				var r = resp.split("@@");
				document.getElementById('caracter').value = r[0];	
				document.getElementById('reclamante').value = r[1];
				document.getElementById('edad').value = r[2];	
				document.getElementById('sexo').value = r[3];
				document.getElementById('capacitacion').value = r[4];	
				document.getElementById('ocupacion').value = r[5];
				document.getElementById('estadocivil').value = r[6];	
				document.getElementById('tipolesion').value = r[7];	//alert(r[7]);
				if(r[8]!=""){//Vectorizar
					var Aux = r[8].split("|"); var lAux = Aux.length;
					for(i=0;i<lAux;i++){
						var linea = Aux[i];
						var L = linea.split("&&"); var lug_esp = L[0] + "_" + L[1];
						if(L[1]!=""){var esp = ": " + L[1]; }
						else{var esp = ""; }
						if(L[2]!=""){var sec = " - " + L[2]; }
						var esLink = '<span id="'+ lug_esp +'" class="listado">'+ L[0] + esp + sec;
						esLink+= ' - <a onclick="eliminaLugEsp(\'' +lug_esp+ '\')">Eliminar</a><br></span>';
						var anterior = document.getElementById('losLugares').innerHTML;
						document.getElementById('losLugares').innerHTML = anterior + esLink;
					}
				}
				if(r[9]!=""){
					var Aux = r[9].split("|"); var lAux = Aux.length;
					for(i=0;i<lAux;i++){
						var linea = Aux[i];
						var L = linea.split("&&"); 
						var ru = L[0]; var mo = L[1]; var po = L[2];						
						
						if(mo!=""){mo = " -  $" + mo; }
						if(po!=""){po = " - " + po + "%"; }
						var esLinea = '<span id="'+ ru +'" class="listado">';
						esLinea+= ru + mo + po;
						esLinea+= ' - <a onclick="eliminaIncap(\'' +ru+ '\')">Eliminar</a><br></span>';	
						var anteriores = document.getElementById('losRubrosL').innerHTML;
						if(anteriores==""){document.getElementById('losRubrosL').innerHTML = esLinea;}
						else{document.getElementById('losRubrosL').innerHTML+= esLinea; }							
					}
				}
				document.getElementById('observaciones').value = r[10];
				document.getElementById('sonLesiones').style.display = "block";
				document.getElementById('botoneraI').style.display = "block";				
				var boton = document.getElementById('b_abm');
				boton.value = "GRABAR MODIFICACIÓN";
				eval('boton.onclick= function(){abmR("m",' + idR + ')}');	
			}//(resp!="")			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}
