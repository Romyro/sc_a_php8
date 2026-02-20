// JavaScript Document
//SUMARIOS
function lneoS(idF){
	ocultaTodo();
	$('esFallo').style.display = "block";
	$('sonDatosS').style.display = "block";
	var boton = $('babmS');
	eval('boton.onclick= function(){abmS("a",idF,"")}');
	var boton = $('bcancelaS');
	eval('boton.onclick= function(){cancelaS(idF,"elige")}');
}

function abmS(o,idF,idS){// o = a:alta, m:modificacion
//alert(o); alert(idF); alert(idS);
	var parametros = "";	
	if(o=="a"){parametros+="funcion=altaS"; }	
	if(o=="m"){
		parametros+="funcion=modificaS"; 
		if(idS==""){alert("\nERROR: idS vacío. Reiniciar Navegador.\n"); return; }
		parametros+="&id_sumario=" + encodeURIComponent(idS);
	}
	if(idF==""){alert("\nERROR: idF vacío. Reiniciar Navegador.\n"); return; }		
	parametros+="&id_fallo=" + encodeURIComponent(idF);
	
	var materia = $('materia').value;
	if(materia=="0"){alert("\nERROR Seleccionar Materia.\n");
		$('materia').focus(); return;
	}else{parametros+="&materia=" + encodeURIComponent(materia);}
	
	var voces = $('lasVoces').innerHTML; voces = voces.trim();
	if(voces==""){alert("\nERROR Ingresar Voces.\n");
		$('voz').focus(); return;
	}else{var voces = leeSeleccion2(); //	alert(voces); return;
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
	//alert(parametros); //return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);  //return;
			//echo $afe."@@".$afe2."@@".$d;
			var r = resp.split("@@");
			var msg = "";
			if(r[0]==0){msg="Sumario NO Grabado.\n"; }
			if(r[1]==0){msg="cor_fallos.relacionados NO Actualizado.\n"; }
			$('esFallo').innerHTML = r[2];
			$('sonSumarios').innerHTML = r[3];
			var babmS = $('babmS');
			babmS.value = "Grabar";
			eval('babmS.onclick=function(){abmS("a","","")}');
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
		//alert(parametros); //return;		
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmS.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); //return;
				//$afe."@@".$afe2."@@".$d;
				var r = resp.split("@@"); 
				var msg = "";
				if(r[0]==0){msg="Sumario NO Eliminado.\n"; }
				if(r[1]==0){msg="cor_fallos.relacionados NO Actualizado.\n"; }
				if(r[2]!=""){
					$('esFallo').innerHTML = r[2];
					$('sonSumarios').innerHTML = r[3];
				}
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
	
	var competencia = $('competencia').value;
	if(competencia=="0"){alert("\nERROR: Seleccionar Competencia.\n"); 
		$('competencia').focus(); return;
	}  else { parametros+="&competencia=" + encodeURIComponent(competencia); }
	
	var numero = $('numero').value;
	numero = numero.trim();
	if(numero==""){alert("\nERROR: Ingresar Expediente.\n");
		$('numero').focus(); return;		
	}else{parametros+="&numero=" + encodeURIComponent(numero);}	
		
	var fecha = $('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n"); return; 
	}else{//(fecha=="")
		//validar fecha
		var hoy = new Date(); //alert(fecha);
		var Ff = fecha.split("/"); //alert(Ff);
		var ff = new Date();			
		ff.setDate(Ff[0]); 		
		ff.setMonth(Ff[1]-1);
		ff.setFullYear(Ff[2]); //alert(ff);
		if(ff>hoy){
			var h = hoy.getDate()+'/'+hoy.getMonth()+'/'+ hoy.getFullYear();
			var m = "\nERROR: Fecha Posterior al Día de Hoy:\n" + h;
			alert(m); return;
		}
	}
	parametros+="&fecha=" + encodeURIComponent(fecha);
	
	var actor = $('actor').value;
	actor = actor.trim();
	actor = actor.simple();
	actor = sinAcentos(actor);
	actor = actor.toUpperCase();	
	if(actor==""){
		alert("\nERROR: Ingresar Carátula.\n");
		$('actor').focus(); return;
	}else{
		$('actor').value = actor;
		parametros+="&actor=" + encodeURIComponent(actor);
	}	
	
	var magistrados = $('magistrados').value; juez = magistrados.trim();
	if(magistrados==""){
		alert("\nERROR: Ingresar Magistrado/s.\n");
		$('magistrados').focus(); 
		return;		
	}else{
		magistrados = magistrados.toUpperCase();
		$('magistrados').value = magistrados;
		parametros+="&magistrados=" + encodeURIComponent(magistrados);
	}
	
	var tipo = $('tipo').value;
	if(tipo=="0"){alert("\nERROR: Seleccionar Tipo de Resolución.\n");
		$('tipo').focus(); return;		
	}else{parametros+="&tipo=" + encodeURIComponent(tipo);}
	
	var libro = $('libro').value;
	libro = libro.trim();
	$('libro').value = libro;
	parametros+="&libro=" + encodeURIComponent(libro);
	
	var fojas = $('fojas').value;
	fojas = fojas.trim();
	$('fojas').value = fojas;
	parametros+="&fojas=" + encodeURIComponent(fojas);
		
	var web = $('web').value;		
	web = web.trim();
	$('web').value = web;
	parametros+="&web=" + encodeURIComponent(web);		
	//alert(parametros); //return;	
	ocultaTodo();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){						
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@"); //$esFallo."@@".$sonSumarios;
			var babmF = $('babmF');
			babmF.value = "Grabar";
			eval('babmF.onclick= function(){abmF("a","")}');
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


