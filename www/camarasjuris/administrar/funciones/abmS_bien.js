// JavaScript Document
function subirFS(idF,idS){
	var parametros = "funcion=subirFS"
	if(idF!="" && idS!="" && idF>0 && idS>0){
		parametros+= "&id_fallo=" +idF + "&id_sumario=" + idS;	
	}else{
		var msg = "\nERROR funcion subirFS.";
		msg+= "\nidF= " + idF;
		msg+= "\nidS= " + idS;
		alert(msg); return;
	}
	alert(parametros); //return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/subir.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			var resp = ajax.responseText; //alert(resp); return;
//$canF."@@".$can2."@@".$m1."@@".$m2."@@".$fallo."@@".$canS."@@".$a."@@".$a2."@@".$a3."@@".sum;
//1@@0@@1@@1@@20000004875@@1@@1@@1@@1@@31342
			var msg = "";
			var r = resp.split("@@");			
			
			//Mensajes
			if(r[0]==0){
				msg+= "\nERROR al leer cam_fallos.";
				msg+= "\nRegistro cam.fallos.id_fallo = " + idF + " no encontrado.\n"
				alert(msg); return;
			}
			if(r[0]>1){
				msg+= "\nERROR en la tabla cam_fallos.";
				msg+= "\ncam.fallos.id_fallo = " + idF + " devuelve " + r[0] + " registros.\n";
				alert(msg); return;
			}
			if(r[0]==1){//$canF=1			
				if(r[1]==1){
					msg+= "\nERROR: El Fallo Existe en cc_fallos."; 
				}
				if(r[1]==0){//$can2=0 
					msg+= "\nFALLO INEXISTENTE en cc_fallos.";
					if(r[2]==0){//$m1=0 
						msg+= "\nERROR al dar de alta en cc_fallos.\n"; alert(msg); return;	}
					if(r[2]==1){//$m1=1
						msg+= "\nEXITO en Alta de fallo en cc_fallos";
						if(r[3]==0){//$m2=0
							msg+= "\nERROR al actualizar cam_fallos.falloencc.\n"; alert(msg); return; }
						if(r[3]==1){//$m2=1
							msg+= "\nEXITO en Modificacion de cam_fallos.falloencc";
							if(r[4]<1000){//$fallo<1000
								msg+= "\nERROR: cc_fallos.fallo a grabar = " + r[4] + ".\n"; alert(msg); return; }
							if(r[4]>999){//$fallo>999
								msg+= "\nINFORMACION: Alta cc_fallos.fallo = " + r[4];
								if(r[5]==0){//$canS=0
									msg+= "\nERROR al leer cam_sumarios.";
									msg+= "\nRegistro cam.sumarios.id_sumario = " + idS + " no encontrado.\n"; 
									alert(msg); return; }
								if(r[5]>1){//$canS>1
									msg+= "\nERROR en la tabla cam_sumarios.";
									msg+= "\ncam.sumarios.id_sumario = " + idS + " devuelve " + r[5] + " registros.\n";
									alert(msg); return; }
								if(r[5]==1){//$canS==1
									msg+="\nSumario inexistente en cc_sumarios.";
									if(r[6]==0){//$a=0
										msg+= "\nERROR en alta cc_sumarios.\n"; alert(msg); return; }
									if(r[6]==1){//$a=1
										msg+= "\nEXITO en Alta de sumario en cc_sumarios";										
										if(r[7]==0){//$a2=0
											msg+= "\nERROR al Modificar cam_sumario.sumencc"; }
										if(r[7]==1){//$a2=1
											msg+= "\nEXITO al Modificar cam_sumario.sumencc"; }
										if(r[8]==0){//$a3=0
											msg+= "\nERROR al Modificar cc_fallos.relacionados"; }
										if(r[8]==1){//$a3=1
											msg+= "\EXITO al Modificar cc_fallos.relacionados"; }
											
										msg+= "\nINFORMACION: Alta cc_sumarios.sumario = " + r[9];
										msg+= "'n";
										
									}//(r[6]==1)//$a=1
								}//(r[5]==1)//$canS==1
							}//(r[4]>999)//$fallo>999							
						}//(r[3]==1)//$m2=1
					}//(r[2]==1)//$m1=1
				}//(r[1]==0)//$can2=0 
			}//(r[0]==1){//$canF=1
			
			
			
			alert(msg);
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
	
}


function editarS(idF,idS){//alert(idS + " "+ idF); return;
	if(idF==0 || idS==0){alert("\nERROR FATAL.\nReiniciar Navegador.\n"); return; }		
	$('esGif').style.display = "block";
	var parametros = "funcion=editarS&id_fallo=" +idF + "&id_sumario=" + idS;	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			var resp = ajax.responseText; //alert(resp); return;
			//$id_sumario."@@".$materia."@@".$voces."@@".$texto."@@" $sumencc."@@".$estado."@@".$id_fallo;			
			var r = resp.split("@@");			
			/*$('sonSumarios').style.display = "none";
			$('esFallo').style.display = "none";
			
			$('dIdS').style.display = "block";*/
			//mostrarSolo($('sonDatosS'));
			if(r[4]!=0 && r[4]!=""){
				$('esFS').innerHTML = '<p>SUMARIO SUBIDO A BASE EXTERNA. NO SE PUEDE MODIFICAR</p>';
			}else{
				$('sonDatosS').style.display = "block";
				var idS = r[0];
				var sumencc = r[4];
				var idF = r[6];
				$('idS').innerHTML = r[0] + ':' + r[4];
				$('materia').value = r[1];
				$('lasVoces').innerHTML = r[2];
				$('texto').value = r[3];
				var babmS = $('babmS');
				babmS.value = "Grabar Modificacion";
				eval('babmS.onclick= function(){modificarS(idS,sumencc,idF)}');
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}

function modificarS(idS,sumencc,idF){
	var parametros = "";
	if(idS==0 || idS=="" || idS<0){
		var msg = "\nERROR idS = id_sumario Desconocido";
		alert(msg); return;
	}
	if(sumencc>0){
		var msg = "\nEL SUMARIO NO SE MODIFICARÁ.\n";
		msg+= "EXISTE EN LA BASE DE DATOS EXTERNA.\n";
		alert(msg); return;
	}
	
	if(idF==0 || idF=="" || idF<0){
		var msg = "\nERROR idF = id_fallo Desconocido";
		alert(msg); return;
	}
	
	if(idS>0 && (sumencc==0 || sumencc=="") && idF>0){
		parametros+="funcion=modificarS";	
		parametros+="&id_sumario=" + encodeURIComponent(idS);
		parametros+="&sumencc=" + encodeURIComponent(sumencc);	
		parametros+="&id_fallo=" + encodeURIComponent(idF);
		
	}else{
		alert("\nERROR en funcion modificarS.\n"); return;
	}//(idS>0 && (sumencc==0 || sumencc=="") && idF>0)
	
	var materia = $('materia').value;
	if(materia=="0"){alert("\nERROR Seleccionar Materia.\n");
		$('materia').focus(); return;
	}else{parametros+="&materia=" + encodeURIComponent(materia);}
	
	var voces = $('lasVoces').innerHTML; voces = voces.trim();
	if(voces==""){alert("\nERROR Ingresar Voces.\n");
		$('voz').focus(); return;
	}else{var voces = leeSeleccion(); //alert(voces); return;
		if(voces==""){alert("\nERROR Ingresar Voces.\n"); $('voz').focus(); return; }
	}
	parametros+="&voces=" + encodeURIComponent(voces);
		
	var sumario = $('texto').value;
	sumario = sumario.trim();
	if(sumario==""){alert("\nERROR Ingresar Texto del Sumario.\n");
		$('texto').focus(); return;
	}else{parametros+="&sumario=" + encodeURIComponent(sumario); }	
	//alert(parametros); return;
	//$('babmS').disabled = true;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			var resp = ajax.responseText; //alert(resp); return;
//			$('babmS').disabled = false;
			if(resp=="" || resp=="0"){alert("\nERROR al grabar.\n"); }
			else{
				borraHijos($('losSumarios'));
				$('losSumarios').innerHTML = resp;				
				cancelarS();
			}	
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}

/*
function borrarS(idS){
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";	
	if(confirm(mensaje)){//alert("si"); 
		var parametros = "funcion=borrar";		
		if(idS==""){alert("\nERROR FATAL: id_sumario no especificado.\nReiniciar Navegador.\n");
			return;
		}else{parametros+="&id_sumario=" + encodeURIComponent(idS);}	
		
		var id_fallo = $('idF').innerHTML;
		if(id_fallo==""){
			alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
		}else{parametros+="&id_fallo=" + encodeURIComponent(id_fallo); }
		//alert(parametros); //return;
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmS.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; // alert(resp);
				if(resp=="s"){alert("\nERROR: No se pudo eliminar el sumario.\n"); }
				else{
					alert("\nSumario eliminado exitosamente.\n");
					if(resp=="a"){resp=""; }
					$('losSumarios').innerHTML = resp;
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  	
	}else{alert("\nNOOO!!!!\n"); return; } 
		
}
*/


/*
function mantieneS(){
/*	$('menuS').style.display = "none";
	$('esFallo').style.display = "block";
	$('sonDatosS').style.display = "block";
	$('dVoces').style.display = "none";
	$('dSum').style.display = "none";
	$('dMantiene').style.display = "block";
	$('dModifica').style.display = "none";
	$('delTe').style.display = "none";
	$('dIdS').style.display = "none";
	$('botoneraS').style.display = "none";
	$('id_mantiene').focus();
	*/
//}


/*
function buscaS(id_sumario){	
/*	var opcion = ""; var arriba = 10;
	if(!id_sumario){
		opcion = "s"; //solo sumario
		var parametros = "funcion=buscaS";
		var id_sumario = $('id_mantiene').value;
		if(id_sumario==""){
			alert("\nERROR: Ingresar Número de Sumario.\n");
			$('id_mantiene').focus();
			return;		
		}		
	}else{
		opcion = "sf"; //sumario y fallo
		var parametros = "funcion=buscaSF";
		var i = "s" + id_sumario; 
		//alert(i);
		var arriba = $(i).style.marginTop;
		
	}
	
	parametros+= "&id_sumario=" + encodeURIComponent(id_sumario);
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 			
			if(resp==""){
				alert("\nNO EXISTEN COINCIDENCIAS.\n");
				$('id_mantiene').focus();
			}else{
				if(opcion=="s"){
					//$id."@@".$id_fallo."@@".$todas."@@".$sumario."@@".$mantiene."@@".$modifica;
					var r = resp.split("@@");
					$('dSum').style.display = "block";
					$('botoneraS').style.display = "block";
					$('delTe').style.display = "block";
					$('elTe').innerHTML = r[2];
					$('texto').value = r[3];
					var boton = $('babmS');
					eval('boton.onclick= function(){abmS("a")}');
				}//(opcion=="s")
				if(opcion=="sf"){
					$('esFSasociado').style.top = arriba; //alert(arriba);
					$('esFSasociado').style.display = "block";
					$('esFSasociado').style.visibility = "visible";
					$('esAsociado').innerHTML = resp;	
				}//(opcion=="sf")
			}
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  			
	*/
//}
