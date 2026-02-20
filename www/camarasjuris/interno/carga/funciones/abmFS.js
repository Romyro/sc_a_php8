// JavaScript Document
//SUMARIOS
function lneoS(idF){
	ocultaTodo();
	$('esFallo').style.display = "block";
	$('sonDatosS').style.display = "block";
	var boton = $('babmS');
	//eval('boton.onclick= function(){abmS("a",idF,"")}');
	boton.onclick = eval(function(){abmS("a",idF,"")});
	var boton = $('bcancelaS');
	//eval('boton.onclick= function(){cancelaS(idF,"elige")}');
	boton.onclick = eval(function(){cancelaS(idF,"elige")});
}

function abmS(o,idF,idS){// o = a:alta, m:modificacion
//alert(o); alert(idF); alert(idS); return;
	var parametros = "";	
	if(o=="a"){parametros+="funcion=altaS"; }	
	if(o=="m"){
		parametros+="funcion=modificaS"; 
		if(idS==""){alert("\nERROR: idS vacío. Reiniciar Navegador.\n"); return; }
		parametros+="&id_sumario=" + encodeURIComponent(idS); }
	
	if(idF==""){alert("\nERROR: idF vacío. Reiniciar Navegador.\n"); return; }		
	parametros+="&id_fallo=" + encodeURIComponent(idF);
	
	var materia = $('materia').value;
	if(materia=="0"){alert("\nERROR Seleccionar Materia.\n");
		$('materia').focus(); return;
	}else{parametros+="&materia=" + encodeURIComponent(materia);}
	
	var voces = $('lasVoces').innerHTML; voces = voces.trim();
	if(voces==""){alert("\nERROR Ingresar Voces.\n");
		$('voz').focus(); return;
	}else{var voces = leeSeleccion2(); //alert(voces); return;
		if(voces==""){alert("\nERROR Ingresar Voces.\n"); $('voz').focus(); return; }
		else{//Ver Cantidad de Voces
			var auxV = voces.split("-");
			if(auxV.length<2){
				alert("\nAgregar Voces.\n"); $('voz').focus(); return; 
			}
		}				
	}
	parametros+="&voces=" + encodeURIComponent(voces);
		
	var sumario = $('texto').value;
	sumario = sumario.trim();
	//sumario = sumario.simple2();
	if(sumario==""){alert("\nERROR Ingresar Texto del Sumario.\n");
		$('texto').focus(); return;
	}else{parametros+="&sumario=" + encodeURIComponent(sumario); }	

	//alert(parametros); return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);  //return;
			//echo $afe."@@".$d;
			var r = resp.split("@@");
			var msg = "";
			if(r[0]==0){msg="Sumario NO Grabado.\n"; }
			$('esFallo').innerHTML = r[1];
			$('sonSumarios').innerHTML = r[2];
			var babmS = $('babmS');
			babmS.value = "Grabar";
			//eval('babmS.onclick=function(){abmS("a","","")}');
			babmS.onclick = eval(function(){abmS("a","","")});
			if(msg!=""){msg="\nERROR:\n"; }
			else{
				msg="\nSumario Grabado.\n";
				$('sonSumarios').style.display = "block";
				limpia("izqS");
				limpia("derS");
				$('sonDatosS').style.display = "none";
			}			
			alert(msg);			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}

function eliminaS(idF,idS){
	var msg = "";
	if(idF==""){msg = "idF vacío.\n"; }
	if(idS==""){msg = "idS vacío.\n"; }
	if(msg!=""){msg = "\nERROR GRAVE\n" + msg; alert(msg); return; }
	var mensaje = "Eliminar Sumario?.\n";	
	if(confirm(mensaje)){//alert("si"); 
		var parametros = "funcion=eliminaS";		
		parametros+="&id_fallo=" + encodeURIComponent(idF);		
		parametros+="&id_sumario=" + encodeURIComponent(idS);						
		//alert(parametros); return;		
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmS.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); //return;
				//$afe."@@".$d;
				var r = resp.split("@@"); 
				var msg = "";
				if(r[0]==0){msg="Sumario NO Eliminado.\n"; }
				$('esFallo').innerHTML = r[1];
				$('sonSumarios').innerHTML = r[2];
				if(msg!=""){msg="\nERROR:\n"; }
				else{msg="\nSumario Eliminado.\n"; }
				alert(msg);			
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  					
	}else{alert("\nNOOO!!!!\n"); return; } 
}

//FALLOS
function abmF(o,idF){// o = a:alta, m:modificacion
//	alert(o); alert(idF); return;

	var parametros = "";
	if(o=="a"){parametros+="funcion=altaF"; }		
	if(o=="m"){
		parametros+="funcion=modificaF"; 
		if(idF>0){parametros+="&idF=" + encodeURIComponent(idF); }
		else{alert("\nERROR: idF vacío.\nReiniciar Navegador.\n"); return; }
	}
	var tribunal = $('tribunal').innerHTML;
	if(tribunal==""){
		alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	var numero = $('numero').value;
	numero = numero.trim();
	if(numero==""){alert("\nERROR: Ingresar Expediente.\n");
		$('numero').focus(); return;		
	}else{parametros+="&numero=" + encodeURIComponent(numero);}	
		
	var fecha = $('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n"); return; 
	}else{//(fecha=="")
		//validar fecha
		var patron = /^(0?[1-9]|[12][0-9]|3[01])[\/](0?[1-9]|1[012])[\/](19|20)\d{2}$/; 
		var v = patron.test(fecha); 
		if(v==true){//esta en el formato correcto
			//Comparar que no sea posterior a la fecha de hoy
			var hoy = new Date();
			hoy = new Date(hoy.getFullYear(),hoy.getMonth(),hoy.getDate()); //alert(hoy);
			var F = fecha.split("/");
			var fec = new Date(F[2],F[1]-1,F[0]); //alert(fec);
			if(hoy<fec){
				var msg = "\nERROR: Fecha del fallo\n";
				msg+= "NO DEBE ser posterior a la actual:\n";
				msg+= hoy.getDate() + "/" + (hoy.getMonth()+1) + "/" +hoy.getFullYear();
				msg+= "\n";
				alert(msg);
				$('fecha').focus();
				return;
			}
		}else{
			var msg = "\nERROR en la Fecha.\n";
			msg+= "El formato debe ser: \"dd/mm/aaaa\"\n";
			alert(msg);
			$('fecha').focus();
			return;
		}//(v==true)			
	}//(fecha=="")
	parametros+="&fecha=" + encodeURIComponent(fecha);
	
	var caratula = $('caratula').value;
	caratula = caratula.trim();
	caratula = caratula.simple();
	caratula = sinAcentos(caratula);
	caratula = caratula.toUpperCase();	
	if(caratula==""){
		alert("\nERROR: Ingresar Carátula.\n");
		$('caratula').focus(); return;
	}else{
		$('caratula').value = caratula;
		parametros+="&caratula=" + encodeURIComponent(caratula);
	}	
	
	var juez = $('juez').value; juez = juez.trim();
	if(juez==""){
		alert("\nERROR: Ingresar Magistrado/s.\n");
		$('juez').focus(); 
		return;		
	}else{
		juez = juez.toUpperCase();
		$('juez').value = juez;
		parametros+="&juez=" + encodeURIComponent(juez);
	}
	
	var ubicacion = $('ubicacion').value;
	ubicacion = ubicacion.trim();
	$('ubicacion').value = ubicacion;
	parametros+="&ubicacion=" + encodeURIComponent(ubicacion);
		
	var www = $('www').value;		
	www = www.trim();
	$('www').value = www;
	parametros+="&www=" + encodeURIComponent(www);		
	//alert(parametros); //return;	
	ocultaTodo();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){						
			var resp = ajax.responseText;//alert(resp); return;
			var r = resp.split("@@"); //$esFallo."@@".$sonSumarios;
			var babmF = $('babmF');
			babmF.value = "Grabar";
			//eval('babmF.onclick= function(){abmF("a","")}');
			babmF.onclick = eval(function(){abmF("a","")});
			limpia("sonDatosF");
			$('esFallo').style.display = "block";					
			$('esFallo').innerHTML = r[0];
			$('sonSumarios').innerHTML = r[1];
			$('esFallo').style.display = "block";	
			$('sonSumarios').style.display = "block";				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia"); }  			
}


function eliminaF(idF){
	var mensaje = "Eliminar Fallo?.\n";	
	if(confirm(mensaje)){//alert("si");
		ocultaTodo();
		var parametros = "funcion=eliminaF";		
		if(idF>0){parametros+="&id_fallo=" + encodeURIComponent(idF);		
		}else{alert("\nERROR GRAVE: id_fallo sin valor.\n"); return; }				
		//alert(parametros); //return;		
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmF.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				//$cS."@@".$afe; $cS=cantidad de sumarios asociados al fallo
				var resp = ajax.responseText; //alert(resp); return;
				var r = resp.split("@@");
				var msg = "";
				if(r[0]>0){
					msg+="\nADVERTENCIA\nPrevio Elimine Sumarios.\n"; 
					$('esFallo').style.display = "block";
					$('sonSumarios').style.display = "block";
				}
				else{
					if(r[0]==0){
						if(r[1]==0){
							msg+="\nERROR al Eliminar el Fallo.\n"; 
							$('esFallo').sylte.display = "block";
							$('sonSumarios').sylte.display = "block";
						}else{
							msg+= "\nFallo Eliminado Exitosamente.\n";		
							alert(msg);
							$('f1').action = "carga.php"; 
							$('f1').submit();			
						}
					}
				}
				alert(msg);
				//$('f1').action = "index.php"; //$('f1').submit();			
						
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  					
	}else{alert("\nNOOO!!!!\n"); return; } 
}


