// JavaScript Document
function buscaFS(){	
	var accionS = document.getElementById('accionS').value;
	//var accionF = document.getElementById('accionF').value;
	var fallo = document.getElementById('fallo').value;	
	var sTribunal = document.getElementById('sTribunal').value;
	
	var parametros = "funcion=buscaFS"; 
	parametros += "&accionS=" + encodeURIComponent(accionS);
	parametros += "&accionF=" + encodeURIComponent(accionF);
	parametros += "&fallo=" + encodeURIComponent(fallo);
	parametros += "&sTribunal=" + encodeURIComponent(sTribunal);
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/falYsum.php";	
		//alert("p: "+parametros);	
		ajax.onreadystatechange=eBuscaFS;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaFS(){
	var accion = document.getElementById('accionF').value;
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){	
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp); return;		
			re = resp.split("@@");
			var cantF = re[0];
			cantF = parseInt(cantF);
			var esFallo = re[1];
			var cantS = re[2];
			//cantS = parseInt(cantS);
			var sumarios = re[3];
			document.getElementById('esFallo').innerHTML = esFallo;
			document.getElementById('cantSumarios').innerHTML = "Sumarios Encontrados: " + cantS;
			document.getElementById('sonSumarios').innerHTML = sumarios;
		}
	}
}

function buscaFal(){
	var sTribunal = document.getElementById('sTribunal').value;
	var fallo = document.getElementById('fallo').value;	
	var parametros = "funcion=buscaFal";
	parametros += "&sTribunal=" + encodeURIComponent(sTribunal);
	parametros += "&fallo=" + encodeURIComponent(fallo);
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/falYsum.php";	
		//alert("p: "+parametros);	
		ajax.onreadystatechange=eBuscaFal;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaFal(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){	
		if(ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;		
			document.getElementById('esFallo').innerHTML = resp;
		}
	}
}

function relacionFS(){
	var sTribunal = document.getElementById('sTribunal').value;
	var fallo = document.getElementById('fallo').value;	
	var sumario = document.getElementById('sumario').value;
	if(sTribunal=="" || fallo=="" || sumario==""){
		alert("ERROR");
		return;
	}else{
		var parametros = "funcion=relacionFS";
		parametros += "&fallo=" + encodeURIComponent(fallo);
		parametros += "&sTribunal=" + encodeURIComponent(sTribunal);
		parametros += "&sumario=" + encodeURIComponent(sumario);
		ajax = crearInstancia();	
		if(ajax){
			ajax.abort();
			var url = "funciones/falYsum.php";	//alert("p: "+parametros);	
			ajax.onreadystatechange=eRelacionFS;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}
}

function eRelacionFS(){
	var accion = document.getElementById('accionF').value;
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){	
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp); return;		
			re = resp.split("@@");
			var cantFS = re[0]; cantFS = parseInt(cantFS);			
			var relaciona = re[1]; relaciona = parseInt(relaciona);
			var modFallos = re[2]; modFallos = parseInt(modFallos);
			var msg = ""; var msgRel = ""; var msgFal = "";
			if(cantFS==0){//no estaban relacionados
				if(relaciona==0){
					msgRel = "ERROR: No se ha enlazado el sumario con el fallo.";
				}else{//(relaciona==0)
					msgRel = "ENLACE EXISTOSO.";
					if(modFallos==0){
						msgFal = "ERROR: No se ha actualizado el campo relacionado de Fallos.";
					}else{msgFal = "\nACTUALIZACION EXITOSA.";}					
				}				
			}else{
				msg = "EL SUMARIO YA SE ENCUENTRA ENLAZADO AL FALLO.";
			}//(cantFS==0)
			var m = "\n" + msg + "\n" + msgRel + "\n" + msgFal + "\n";
			alert(m);
		}
	}
}

function valeS(){
	var accion = document.getElementById('accionS').value;
	var sTribunal = document.getElementById('sTribunal').value;
	var fallo = document.getElementById('fallo').value;
	var sumario = document.getElementById('sumario').value;
	var materia = document.getElementById('materia').value;
	var tesauro = document.getElementById('thesauro').value;
	var voces = document.getElementById('voces').value;
	var texto = document.getElementById('texto').value;
	
	if(accion=="" && sTribunal!="" && fallo!=""){
		alert("ERROR: Posibles datos faltantes:\naccion, sTribunal o fallo.\n");
		return;
	}else{
		if(accion=="cargarS" || accion=="modificarS"){
			if(materia=="0"){
				alert("\nERROR: Cargar Materia.\n");
				document.getElementById('materia').focus();
				return;
			}else{//(materia=="0")
				if(tesauro==""){
					alert("\nERROR: Cargar Tesauro.\n");
					document.getElementById('thesauro').focus();
					return;
				}else{//(tesauro=="")
					if(texto==""){
						alert("\nERROR: Cargar Texto del Sumario.\n");
						document.getElementById('texto').focus();
						return;
					}else{
						texto = texto.trim();
						texto = texto.guion();
						document.getElementById('texto').value = texto; alert(texto);
						if(voces!=""){
							voces = voces.toUpperCase();
							voces = voces.guion();
							document.getElementById('voces').value = voces;
						}
					}
				}//(tesauro=="")
			}//(materia=="0")
		}//else{//(accion=="cargarS")			
			var parametros = "funcion=actualizaS";
			parametros+= "&sTribunal=" + encodeURIComponent(sTribunal);
			parametros+= "&fallo=" + encodeURIComponent(fallo);
			parametros+= "&sumario=" + encodeURIComponent(sumario);
			parametros+= "&materia=" + encodeURIComponent(materia);
			parametros+= "&tesauro=" + encodeURIComponent(tesauro);
			parametros+= "&voces=" + encodeURIComponent(voces);
			parametros+= "&texto=" + encodeURIComponent(texto);
			if(sumario==""){parametros+="&accion=grabar";
			}else{parametros+="&accion=modificar";}
			ajax = crearInstancia();//ajax.abort();	
			if(ajax){				
				var url = "funciones/falYsum.php";	
				//alert(parametros);	
				ajax.onreadystatechange=eActualizaS;
				ajax.open("POST",url,true);		
				ajax.send(parametros);		
			}else{alert("No se pudo crear la instancia");}
			
		//}//(accion=="cargarS")
	}
}

function eActualizaS(){
	if(ajax.readyState==1){
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
    }
    
    if(ajax.readyState==4){
        if(ajax.status==200){
            resp= ajax.responseText; alert(resp);
			//echo $accion."@@".$afecS."@@".$sumario."@@".$relaciona."@@".$modFallos;
            re = resp.replace(/\n/g, "");
            re = re.split("@@");
			var accion = re[0];
			var afecS = re[1]; afecS = parseInt(afecS);
			var sumario = re[2]; sumario = parseInt(sumario);
			document.getElementById('sumario').value = sumario;
			var relaciona = re[3]; relaciona = parseInt(relaciona);
			var modFallo = re[4]; modFallo = parseInt(modFallo);
			
			if(accion=="modificar"){
				if(afecS==1){
					if(sumario!=""){
						document.getElementById('elSumario').innerHTML = "";
						alert("\nSUMARIO MODIFICADO EXITOSAMENTE.\n");
						document.f1.action="estaSum.php";
						document.f1.submit();
					}//(sumario!="")
				}//(afecS==1)
			}//(accion=="modificar")
			
			if(accion=="grabar"){
				if(afecS==1){
					if(sumario!=""){
						if(relaciona==1){
							if(modFallo==1){								
								//document.getElementById('lasNormas').style.display = "block";
								//document.getElementById('lasNormas').style.visibility = "visible";
								document.getElementById('elSumario').innerHTML = "";
								alert("\nSUMARIO GRABADO EXITOSAMENTE.\n");
								document.f1.action="estaSum.php";
								document.f1.submit();
							}//(modFallo==1)
						}//(relaciona==1)
					}//(sumario!="")
				}else{//(afecS==1)
					alert("\nERROR: Sumario sin grabar.\n");
				}//(afecS==1)
			}//(accion=="grabar")
        }
    }
}

function buscaS(){
	var sumario = document.getElementById('sumario').value;
	var sTribunal = document.getElementById('sTribunal').value;
	var parametros = "funcion=buscaS";
	parametros += "&sumario=" + sumario;
	parametros += "&sTribunal=" + sTribunal;
	
	ajax = crearInstancia();
	
	if(ajax){		
		ajax.abort();			
		var url = "funciones/falYsum.php";	//alert(parametros);	
		ajax.onreadystatechange=eBuscaS;
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaS(){
	if(ajax.readyState==1){
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
    }
    
    if(ajax.readyState==4){
        if(ajax.status==200){
            resp= ajax.responseText; // alert(resp);
			//echo $cantS."@@".$elSum
            re = resp.replace(/\n/g, "");
            re = re.split("@@");
			var cantS = re[0]; cantS = parseInt(cantS);
			var esSumario = re[1];
			if(cantS==1){
				document.getElementById('esSumario').innerHTML = esSumario;
				buscaRef('s');
			}
		}
	}
}

function modificaSum(sum){
	document.getElementById('accionS').value = "modificarS=" + sum;
	document.f1.action = "datosSum.php";
	document.f1.submit();
}

function editaS(){
	var sumario = document.getElementById('sumario').value;
	var sTribunal = document.getElementById('sTribunal').value;
	var parametros = "funcion=editaS";
	parametros += "&sumario=" + sumario;
	parametros += "&sTribunal=" + sTribunal;	
	ajax = crearInstancia();	
	if(ajax){		
		ajax.abort();			
		var url = "funciones/falYsum.php";	//alert(parametros);	
		ajax.onreadystatechange=eEditaS;
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEditaS(){
	if(ajax.readyState==1){
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
    }
    
    if(ajax.readyState==4){
        if(ajax.status==200){
            var resp= ajax.responseText;
			//$cant;$mat;$materia;$thesauro;$voces;$texto;	
			var re = resp.split("@@");
			var cant = re[0]; cant = parseInt(cant);
			if(cant==1){
				var materia = re[1];
				document.getElementById('materia').value = materia;
				var mat = document.getElementById('materia').value;
				if(mat=="0"){
					var msg = "<br>Anteriormente Usó: " + materia + ".<br>";
					msg += "Ya no se encuentra en el listado de Materias.<hr /><br>";
					document.getElementById('mensaje').innerHTML = msg;
					document.getElementById('materia').focus();
				}		
				var tesauro = re[2];
				document.getElementById('thesauro').value = tesauro;
				var voces = re[3];
				document.getElementById('voces').value = voces;
				var texto = re[4];
				document.getElementById('texto').value = texto;
				buscaRef('s')//normativa.js
				setTimeout('buscaFRel()',2000); //falYsum.js
				
			}else{//(cant==1)
				alert("ERROR");
			}//(cant==1)
		}
	}
}

function buscaFRel(){
	var sumario = document.getElementById('sumario').value;
	var sTribunal = document.getElementById('sTribunal').value;

	var parametros = "funcion=buscaFRel";
	parametros += "&sumario=" + sumario;
	parametros += "&sTribunal=" + sTribunal;
	ajax = crearInstancia();
	if(ajax){		
		ajax.abort();			
		var url = "funciones/falYsum.php";	//alert(parametros);	
		ajax.onreadystatechange=eBuscaFRel;
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaFRel(){
	if(ajax.readyState==1){
        ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
    }
    
    if(ajax.readyState==4){
        if(ajax.status==200){
            resp= ajax.responseText; //alert(resp);
			//echo $cantF."@@".$todosF
			//re = resp.replace(/\n/g, "");
            re = resp.split("@@");
			var cantF = re[0]; cantF = parseInt(cantF);
			var sonFallos = re[1];			
			if(cantF != 0){
				var msg = "<br>FALLOS A LOS QUE PERTENECE EL SUMARIO <hr /><br><hr />";
			}else{
				var msg = "<br>NO EXISTEN FALLOS RELACIONADOS AL SUMARIO <hr /><br><hr />";
			}
			document.getElementById('esFallo').innerHTML = msg + sonFallos;
		}
	}
}


/*function eliminaSum(sumario,fallo,bd){
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";
	if(confirm(mensaje)){
		//alert("si");
		var parametros = "sumario=" + sumario;
		parametros+= "&fallo=" + fallo;
		parametros+= "&bd=" + bd;
		parametros+= "&funcion=eliminaSum";		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/sumarios.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eEliminaSum;	
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}else{
		alert("NOOO!!!");
	}
}

function eEliminaSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		re = resp.split("@"); //$registros."@".$cant."@".$reg;
		var registros = re[0]; //cantidad eliminada de la tabla relaciones
		//alert(afectado);
		var cant = re[1];// cantidad de registros con el sumario que quedan en relaciones
		var reg = re[2];// cantidad eliminada de sumarios en caso de que cant > 0
		if(registros=="1"){
			alert("ELIMINACIÓN EXITOSA");					
			if(cant==0){//no existe ningún otro fallo con el mismo sumario
				if(reg!=1){alert("\nERROR: Al Borrar Sumario - Tabla Sumarios.\n")}
			}				
			verSumarios();
		}else{alert("\nERROR: Al Borrar Sumario - Tabla Relaciones.\n");}			
	}
}*/