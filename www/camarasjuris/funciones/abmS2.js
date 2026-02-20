// JavaScript Document
function lneoS(){
	limpiar("s");
	document.getElementById('menuS').style.display = "none";
	document.getElementById('esFallo').style.display = "none";
	document.getElementById('sonDatosS').style.display = "block";
	document.getElementById('dSum').style.display = "block";
	document.getElementById('dMantiene').style.display = "none";
	document.getElementById('dModifica').style.display = "none";
	var boton = document.getElementById('babmS');
	eval('boton.onclick= function(){abmS("a")}');
	document.getElementById('tes').focus();
	document.getElementById('dIdS').style.display = "none";	
}

function abmS(o){// o = a:alta, b:baja, m:modificacion	
	var parametros = "";
	if(o=="a"){parametros+="funcion=alta";}
		
	if(o=="m"){
		parametros+="funcion=modifica";	
		var idS = document.getElementById('idS').innerHTML;
		if(idS==""){
			alert("\nERROR FATAL: id_sumario no especificado.\nReiniciar Navegador.\n"); return;
		}else{parametros+="&id_sumario=" + encodeURIComponent(idS); }		
	}//(o=="m")
				
	var id_fallo = document.getElementById('idF').innerHTML;
	if(id_fallo==""){
		alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&id_fallo=" + encodeURIComponent(id_fallo); }
	
	var falloencc = document.getElementById('falloencc').innerHTML;
	//if(falloencc==""){
		//alert("\nERROR FATAL: falloencc no especificado.\nReiniciar Navegador.\n"); return;
	//}else{
		parametros+="&falloencc=" + encodeURIComponent(falloencc);//}
	
	var materia = document.getElementById('materia').value;
	if(materia=="0"){alert("\nERROR Seleccionar Materia.\n");
		document.getElementById('materia').focus(); return;
	}else{parametros+="&materia=" + encodeURIComponent(materia);}
	
	var voces = elegidosT(); //alert(voces); return;
	if(voces==""){alert("\nERROR Ingresar Voces.\n");
		document.getElementById('tes').focus(); return;
	}else{parametros+="&voces=" + encodeURIComponent(voces);}
		
	var sumario = document.getElementById('texto').value;
	sumario = sumario.trim();
	if(sumario==""){alert("\nERROR Ingresar Texto del Sumario.\n");
		document.getElementById('texto').focus(); return;
	}else{parametros+="&sumario=" + encodeURIComponent(sumario); }
		
	var mantiene = document.getElementById('id_mantiene').value;
	parametros+="&mantiene=" + encodeURIComponent(mantiene);
	var modifica = document.getElementById('id_modifica').value;
	parametros+="&modifica=" + encodeURIComponent(modifica);			
	//alert(parametros); //return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS2.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); // return;
			if(resp=="" || resp=="0"){alert("\nERROR al grabar.\n"); }
			else{
				cierraT(); //tesauro.js
				limpiar("s");
				document.getElementById('losSumarios').style.display = "block";
				document.getElementById('losSumarios').innerHTML = resp;
				document.getElementById('menuS').style.display = "block";
				document.getElementById('esFallo').style.display = "block";
				document.getElementById('sonDatosS').style.display = "none";	
			}			
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
		

}

function borrarS(idS){
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";	
	if(confirm(mensaje)){//alert("si"); 
		var parametros = "funcion=borrar";
		
		if(idS==""){alert("\nERROR FATAL: id_sumario no especificado.\nReiniciar Navegador.\n");
			return;
		}else{parametros+="&id_sumario=" + encodeURIComponent(idS);}	
		
		var id_fallo = document.getElementById('idF').innerHTML;
		if(id_fallo==""){
			alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
		}else{parametros+="&id_fallo=" + encodeURIComponent(id_fallo); }
		
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmS2.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; // alert(resp);
				if(resp=="s"){alert("\nERROR: No se pudo eliminar el sumario.\n"); }
				else{
					alert("\nSumario eliminado exitosamente.\n");
					if(resp=="a"){resp=""; }
					document.getElementById('losSumarios').innerHTML = resp;
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  	
	}else{alert("\nNOOO!!!!\n"); return; } 
		
}


function editarS(idS){	//alert(idS); return;
	var parametros = "funcion=editarS";
	//var idS = document.getElementById('idS').innerHTML;
	if(idS==""){alert("\nERROR FATAL: id_sumario no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&id_sumario=" + encodeURIComponent(idS);}	
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS2.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			//$id."@@".$id_fallo."@@".$voces."@@".$sumario."@@".$mantiene."@@".$modifica."@@".$materia;	
			var r = resp.split("@@");
			document.getElementById('elTe').innerHTML = r[2];
			document.getElementById('texto').value = r[3];
			document.getElementById('id_mantiene').value = r[4];
			document.getElementById('id_modifica').value = r[5];
			document.getElementById('materia').value = r[6];
			
			document.getElementById('losSumarios').style.display = "none";
			document.getElementById('menuS').style.display = "none";
			document.getElementById('esFallo').style.display = "none";
			document.getElementById('sonDatosS').style.display = "block";
			var boton = document.getElementById('babmS');
			eval('boton.onclick= function(){abmS("m")}');
			document.getElementById('idS').innerHTML = idS;
			document.getElementById('dIdS').style.display = "block";
			document.getElementById('dSum').style.display = "block";
			document.getElementById('dMantiene').style.display = "block";
			document.getElementById('dModifica').style.display = "block";
			//document.getElementById('tes').focus();
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}

function mantieneS(){
	document.getElementById('menuS').style.display = "none";
	document.getElementById('esFallo').style.display = "block";
	document.getElementById('sonDatosS').style.display = "block";
	document.getElementById('dVoces').style.display = "none";
	document.getElementById('dSum').style.display = "none";
	document.getElementById('dMantiene').style.display = "block";
	document.getElementById('dModifica').style.display = "none";
	document.getElementById('delTe').style.display = "none";
	document.getElementById('dIdS').style.display = "none";
	document.getElementById('botoneraS').style.display = "none";
	document.getElementById('id_mantiene').focus();
}



function buscaS(id_sumario){	
	var opcion = ""; var arriba = 10;
	if(!id_sumario){
		opcion = "s"; //solo sumario
		var parametros = "funcion=buscaS";
		var id_sumario = document.getElementById('id_mantiene').value;
		if(id_sumario==""){
			alert("\nERROR: Ingresar Número de Sumario.\n");
			document.getElementById('id_mantiene').focus();
			return;		
		}		
	}else{
		opcion = "sf"; //sumario y fallo
		var parametros = "funcion=buscaSF";
		var i = "s" + id_sumario; 
		//alert(i);
		var arriba = document.getElementById(i).style.marginTop;
		
	}
	
	parametros+= "&id_sumario=" + encodeURIComponent(id_sumario);
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS2.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 			
			if(resp==""){
				alert("\nNO EXISTEN COINCIDENCIAS.\n");
				document.getElementById('id_mantiene').focus();
			}else{
				if(opcion=="s"){
					//$id."@@".$id_fallo."@@".$todas."@@".$sumario."@@".$mantiene."@@".$modifica;
					var r = resp.split("@@");
					document.getElementById('dSum').style.display = "block";
					document.getElementById('botoneraS').style.display = "block";
					document.getElementById('delTe').style.display = "block";
					document.getElementById('elTe').innerHTML = r[2];
					document.getElementById('texto').value = r[3];
					var boton = document.getElementById('babmS');
					eval('boton.onclick= function(){abmS("a")}');
				}//(opcion=="s")
				if(opcion=="sf"){
					document.getElementById('esFSasociado').style.top = arriba; //alert(arriba);
					document.getElementById('esFSasociado').style.display = "block";
					document.getElementById('esFSasociado').style.visibility = "visible";
					document.getElementById('esAsociado').innerHTML = resp;	
				}//(opcion=="sf")
			}
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  			
}