// JavaScript Document
function buscaS(id_fallo){
	var parametros = "funcion=buscaS";
	if(document.getElementById('sumario')){
		var sumario = document.getElementById('sumario').value;
		if(sumario!=""){
			parametros+= "&sumario=" + encodeURIComponent(sumario);
		}
	}
	var accionS = document.getElementById('accionS').value;
	if(accionS==""){alert("\nERROR: Variable accionS sin valor.\n"); return false;}	
	else{parametros+= "&accionS=" + encodeURIComponent(accionS);}
	
	parametros+= "&id_fallo=" + encodeURIComponent(id_fallo);
		
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaS;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaS(){
	if(ajax.readyState==1){
		//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			var resp = resp.replace(/\n/g, "");
			var re = resp.replace(/\r/g, "");
			var accionF = document.getElementById('accionF').value;
			var accionS = document.getElementById('accionS').value;
			if(accionS=="buscar" || accionS=="borrar" || accionS=="modificar"){
				var re = re.split("@@");
				var regs = re[0];
				document.getElementById('sonSumarios').innerHTML = regs;
				if("0"==re[1]){
					document.getElementById('bSupS').disabled = true;	
					document.getElementById('bModS').disabled = true;
				}
				var cant = "Sumarios Encontrados: " + re[1];
				document.getElementById('cantS').innerHTML = cant;
			}//(accionS=="buscar" || accionS=="borrar")
			
			if(accionS=="editar"){
				var re = re.split("@@");
				var mat = re[0];
				var voz = re[1];
				var tex = re[2];
				document.getElementById('sMateria').value = mat;
				document.getElementById('voces').value = voz;
				document.getElementById('texto').value = tex;
			}//(accionS=="editar")
		}
	}
}

function actualizaS(){		
	var parametros = "funcion=actualizaS";
	var accionS = document.getElementById('accionS').value;
	parametros+= "&accionS=" + encodeURIComponent(accionS);
	
	if(document.getElementById('id_fallo')){
		var id_fallo = document.getElementById('id_fallo').value;
		parametros+= "&id_fallo=" + encodeURIComponent(id_fallo);
	}
	
	if(document.getElementById('sMateria')){
		var materia = document.getElementById('sMateria').value;
		parametros+= "&materia=" + encodeURIComponent(materia);
	}
	if(document.getElementById('voces')){
		var voces = document.getElementById('voces').value;	
		parametros+= "&voces=" + encodeURIComponent(voces);
	}
	
	if(document.getElementById('texto')){
		var texto = document.getElementById('texto').value;
		parametros+= "&texto=" + encodeURIComponent(texto);
	}	
	
	if(document.getElementById('sumario')){
		var sumario = document.getElementById('sumario').value;
		parametros+= "&sumario=" + encodeURIComponent(sumario);
	}
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eActulizaS;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eActulizaS(){
	if(ajax.readyState==1){
		//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText; // alert(resp);
			var re = resp.replace(/\n/g, "");
			re = re.split("@@");
			var afectados = re[0]; parseInt(afectados);
			var sumario = re[1];
			
			var id_fallo = document.getElementById('id_fallo').value;
			var accionS = document.getElementById('accionS').value;
			
			if(afectados==1){				
				if(accionS == "cargar" || accionS=="editar"){
					var msg = "\nSumario Grabado Exitosamente.\n"
					if(id_fallo!="" && sumario!=""){
						var relaciona = relacionaSF(id_fallo,sumario); //fallo.js
						if(relaciona==false){
							msg+= "ERROR al grabar en tabla ot_fallos.\n";
							msg+= "No se agregó el sumario: " + sumario + " ";
							msg+= "al campo relacionados.\n";
							msg+= "COMUNICAR A ING. AMIRA ELUANI TEL 4493202.\n";
							alert(msg);
						}else{//(relaciona==false)
							//alert(msg);
							document.getElementById('f1').action = "datosFS.php";
							document.getElementById('f1').submit();
							return;
						}//(relaciona==false)
					}//id_fallo!="" && sumario!=""					
				}//(accionS == "cargar")
				
				if(accionS=="borrar"){
					//Eliminar de la tabla fallos, campo relacionados
					if(id_fallo!="" && sumario!=""){
						var relaciona = desRelacionaSF(id_fallo,sumario); //fallo.js
						if(relaciona==false){
							msg+= "ERROR al modificar en tabla ot_fallos.\n";
							msg+= "No se quito el sumario: " + sumario + " ";
							msg+= "del campo relacionados.\n";
							msg+= "COMUNICAR A ING. AMIRA ELUANI TEL 4493202.\n";
							alert(msg);
						}else{//(relaciona==false)
							document.getElementById('sumario').value = "";
							buscaS(id_fallo);
						}//(relaciona==false)
					}//(id_fallo!="" && sumario!="")					
				}
			}else{//(afectados==1)
				var msg = msg+= "\nERROR: Sumario sin grabar\n";
				msg+= "COMUNICAR A ING. AMIRA ELUANI TEL 4493202.\n";
				alert(msg);
			}//(afectados==1)
		}
	}
}

function elimina(sum){
	document.getElementById('sumario').value = sum;
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";
	if(confirm(mensaje)){
		actualizaS();
	}else{alert("NOOO...");}
}

function modifica(sum){
	document.getElementById('sumario').value = sum;
	document.getElementById('accionS').value = "editar";
	//actualizaS();
	document.getElementById('f1').action = "datosSum.php";
	document.getElementById('f1').submit();
}

function edita(id_fallo){
	if(accionS=="editar"){buscaS(id_fallo)}
	document.getElementById('sMateria').focus();	
}


function irS(acc){
	document.getElementById('accionF').value = "modificar";
	document.getElementById('accionS').value = acc;
	switch(acc){
		case "cargar":
			document.getElementById('f1').action = "buscaFal.php";
			document.getElementById('f1').submit();
		break;
	}//switch
}

function irActS(id_fallo){
	document.getElementById('id_fallo').value = id_fallo;
	document.getElementById('accionF').value = "buscar";
	document.getElementById('f1').action = "datosSum.php";
	document.getElementById('f1').submit();
}