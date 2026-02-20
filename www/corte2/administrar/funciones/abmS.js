// JavaScript Document
/*
function lneoS(){
	limpiar("s");
	$('sonSumarios').style.display = "none";
	$('esFallo').style.display = "none";
	$('sonDatosS').style.display = "block";
	$('dIdS').style.display = "none";	
	var boton = $('babmS');
	eval('boton.onclick= function(){abmS("a")}');
}
*/
function abmS(o){// o = a:alta, b:baja, m:modificacion	
	var parametros = "";
	if(o=="a"){parametros+="funcion=alta";}		
	if(o=="m"){
		$('esGif').style.display = "block";
		parametros+="funcion=modifica";	
		var idS = $('idS').innerHTML;
		if(idS==""){
			alert("\nERROR FATAL: id_sumario no especificado.\nReiniciar Navegador.\n"); return;
		}else{
			var id = idS.split(":");
			parametros+="&id_sumario=" + encodeURIComponent(id[0]); 
			parametros+="&sumensc=" + encodeURIComponent(id[1]); 
		}		
	}//(o=="m")
				
	var id_fallo = $('idF').innerHTML;
	if(id_fallo==""){
		alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&id_fallo=" + encodeURIComponent(id_fallo); }
	
	var falloensc = $('falloensc').innerHTML;
	//if(falloensc==""){
		//alert("\nERROR FATAL: falloensc no especificado.\nReiniciar Navegador.\n"); return;
	//}else{
		parametros+="&falloensc=" + encodeURIComponent(falloensc); 
	//}
	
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
	$('babmS').disabled = true;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			var resp = ajax.responseText;// alert(resp); //return;
			$('babmS').disabled = false;
			if(resp=="" || resp=="0"){alert("\nERROR al grabar.\n"); }
			else{
				//limpiaT(); //tesauro.js
				limpiarSum();	//listado.php			
				var idF = $('idF').innerHTML;
				if(idF>0 && id[0]>0){
					mostrarSolo("");
					mostrarFS(idF,id[0]); 
				}
			}
				/*
				
				$('sonDatosS').style.display = "none";
				$('esFallo').style.display = "block";
				$('sonSumarios').style.display = "block";
				//$('losSumarios').innerHTML = resp;
				$('menuS').style.display = "block";
				$('sonDatosS').style.display = "none";	
			}		*/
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

function editarS(idF,idS){//alert(idS); return;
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
			var resp = ajax.responseText; //alert(resp); //return;
			//$id_sumario."@@".$id_fallo."@@".$todas."@@".$sumario."@@".$materia."@@".$sumensc
			var r = resp.split("@@");			
			/*$('sonSumarios').style.display = "none";
			$('esFallo').style.display = "none";
			$('sonDatosS').style.display = "block";
			$('dIdS').style.display = "block";*/
			mostrarSolo($('sonDatosS'));
			$('idS').innerHTML = r[0] + ':' + r[5];
			$('lasVoces').innerHTML = r[2];
			$('texto').value = r[3];
			$('materia').value = r[4];
			var boton = $('babmS');
			eval('boton.onclick= function(){abmS("m")}');
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}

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
}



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
}