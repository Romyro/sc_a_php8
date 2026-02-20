// JavaScript Document
function modificaSum(sum){
	document.getElementById('accionS').value = "modificarS=" + sum;
	document.f1.action = "datosSum.php";
	document.f1.submit();
}

function valeS(){
	var accion = document.getElementById('accionS').value;
	var sTribunal = document.getElementById('sTribunal').value;
	var fallo = document.getElementById('fallo').value;
	var sumario = document.getElementById('sumario').value; //alert(sumario); return;
	var materia = document.getElementById('materia').value;
	var tesauro = elegidosT();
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
						document.getElementById('texto').value = texto; //alert(texto);
						if(voces!=""){
							voces = voces.toUpperCase();
							voces = voces.guion();
							document.getElementById('voces').value = voces;
						}
					}
				}//(tesauro=="")
			}//(materia=="0")
		}//(accion=="cargarS" || accion=="modificarS")		
		var parametros = "funcion=actualizaS";
		parametros+= "&sTribunal=" + encodeURIComponent(sTribunal);
		parametros+= "&fallo=" + encodeURIComponent(fallo);
		parametros+= "&sumario=" + encodeURIComponent(sumario);
		parametros+= "&materia=" + encodeURIComponent(materia);
		parametros+= "&tesauro=" + encodeURIComponent(tesauro);
		parametros+= "&voces=" + encodeURIComponent(voces);
		parametros+= "&texto=" + encodeURIComponent(texto);
		if(sumario==""){parametros+="&accion=grabar";
		}else{parametros+="&accion=modificar";}//alert(parametros);return
		ajax = crearInstancia();//ajax.abort();	
		if(ajax){				
			var url = "funciones/sumarios.php";	//alert(parametros);	
			ajax.onreadystatechange=eActualizaS;
			ajax.open("POST",url,true);		
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}//(accion=="" && sTribunal!="" && fallo!="")
}

function eActualizaS(){
	if(ajax.readyState==4){
        if(ajax.status==200){
            resp= ajax.responseText; // alert(resp);
			//echo $accion."@@".$afecS."@@".$sumario."@@".$relaciona."@@".$modFallos;
            resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
            re = resp.split("@@");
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
						document.getElementById('accionS').value = "buscarS";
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
								document.getElementById('accionS').value = "buscarS";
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

function buscaS(li){//li = link si "s": con link para borrar, si "n": sin link
	var parametros = "funcion=buscaS";
	parametros += "&link=" + li;
	if(document.getElementById('fallo')){
		var fallo = document.getElementById('fallo').value;
		parametros += "&fallo=" + fallo;
	}	
	if(document.getElementById('sumario')){
		var sumario = document.getElementById('sumario').value;
		parametros += "&sumario=" + sumario;
	}
	if(document.getElementById('sTribunal')){
	   var sTribunal = document.getElementById('sTribunal').value;
	   parametros += "&sTribunal=" + sTribunal;
	}
	
	if(document.getElementById('accionS')){
		var accionS = document.getElementById('accionS').value;
		parametros += "&accionS=" + accionS;
	}
	//alert(parametros);return;
	ajax = crearInstancia();	
	if(ajax){		
		ajax.abort();			
		var url = "funciones/sumarios.php";	//alert(parametros);	
		ajax.onreadystatechange=eBuscaS;
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaS(){
	if(ajax.readyState==4){
        if(ajax.status==200){
            resp= ajax.responseText; // alert(resp);
			var accionS = document.getElementById('accionS').value;
			//echo $cantS."@@".$elSum
            resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
            re = resp.split("@@");
			var cantS = re[0]; cantS = parseInt(cantS);
			var sonSumarios = re[1];
			if(cantS > 0){
				if(document.getElementById('sonSumarios')){
					document.getElementById('sonSumarios').innerHTML = sonSumarios;	
				}
				if(document.getElementById('cantSumarios')){
					document.getElementById('cantSumarios').innerHTML = "Sumarios: " + cantS;
				}
				
				if(accionS=="enlazarS"){									
					buscaRef('n');
					document.getElementById('bEnlazaS').disabled = false;
				}
				
				if(accionS=="buscarS"){buscaRef('s');}
				
				
				
				if(accionS=="modificarS"){
					//$mat."@@".$tes."-".$voz."@@".$tex;
					var mat = re[1];
					document.getElementById('materia').value = mat;
					var tes = re[2];
					//tesauro
					var vt = tes.split("-") 
					var long = vt.length
					var datos = "";
					if(long>0){
						//Agrega//
						for(i=0;i<long;i++){
							var t = vt[i];
							var dato = '<div id="'+t+'" class="col1">&nbsp;&nbsp;' + t;
							dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noeliT(\''+ t +'\')" />|X|</a></span>';
							dato+= '</div>';
							datos+= dato;
						}						
					}
					
					//document.getElementById('thesauro').value = tes;
					/*
					var voz = re[3];
					var vV = voz.split("-") 
					var lv = vV.length
					if(voz !="" && lv>0){
						//Agrega//
						for(i=1;i<lv;i++){
							var v = vV[i];
							var dato = '<div id="'+v+'" class="col1">&nbsp;&nbsp;' +v;
							dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noeliT(\''+ v +'\')" />|X|</a></span>';
							dato+= '</div>';
							datos+= dato;
						}						
					}
					*/
					
					document.getElementById('elTe').innerHTML =datos;//document.getElementById('voces').value = voz;
					var tex = re[3];
					document.getElementById('texto').value = tex;
					buscaRef('s');
				}
			}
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
			var url = "funciones/sumarios.php";	//alert("p: "+parametros);	
			ajax.onreadystatechange=eRelacionFS;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}
}

function eRelacionFS(){
	//var accionS = document.getElementById('accionS').value;
	if(ajax.readyState==4){	
		if(ajax.status==200){
			resp = ajax.responseText; //alert(resp); return;	
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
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

function eliminaSum(sumario,fallo,ta){
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";
	if(confirm(mensaje)){//alert("si");		
		var parametros = "sumario=" + sumario;
		parametros+= "&fallo=" + fallo;
		parametros+= "&ta=" + ta;
		parametros+= "&funcion=eliminaSum";		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/sumarios.php";	//alert(parametros);	
			ajax.onreadystatechange=eEliminaSum;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}else{
		alert("NOOO!!!");
	}
}

function eEliminaSum(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp = ajax.responseText;
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			re = resp.split("@@"); 
			//$afecRel."@@".$cantRel."@@".$afecSum."@@".$afecRef."@@".$cantFal."@@".$afecFal
			var aRel = re[0]; //filas eliminadas de Relaciones
			var cRel = re[1]; //cantidad en Relaciones
			var aSum = re[2]; //filas eliminadas de Sumarios
			var aRef = re[3]; //filas eliminadas de Referencias
			var cFal = re[4]; //cantidad en Fallos
			var aFal = re[5]; //filas modificadas de Fallos
			var msg = "";
			//var eliminado = false;
			if(aRel==0){
				msg+="\nERROR al eliminar sumario de tabla RELACIONES.\n";
			}else{//(aRel==0)
				msg+="\nSumario eliminado de tabla RELACIONES.\n";
				if(cFal==1){
					if(aFal==1){
						msg = "\nOPERACIÓN EXITOSA.\n" + msg;
						msg+="\nModificado campo relacionados tabla FALLOS.\n";
					}else{//(aFal==1)
						msg+="\nERROR al modificar campo relacionados tabla FALLOS.\n";
					}//(aFal==1)
				}else{//(cFal==1)
					msg+="\nERROR fallo relacionado no encontrado en tabla FALLOS.\n";
				}//(cFal==1)
				
				if(cRel==0){//borra en sumarios y referencias
					if(aSum==1){
						msg+="\nSumario eliminado de tabla SUMARIOS.\n";
						if(aRef > 0){
							msg+="\nNormativa eliminadas de REFERENCIAS.\n";
						}
					}else{//(aSum==1)
						msg+="\nERROR al eliminar sumario de tabla SUMARIOS.\n";
					}//(aSum==1)
				}else{//(cRel==0)
					msg+="\nEXISTEN otros fallos con el mismo sumario.\n";
				}//(cRel==0)
			}//(aRel==0)
			alert(msg);			
			buscaS('s');
		}
	}
}

function borraS(relacionados){
	var fallo = document.getElementById('fallo').value;
	var sTribunal = document.getElementById('sTribunal').value;
	var parametros = "funcion=borraS";
	parametros+= "&fallo=" + encodeURIComponent(fallo);
	parametros+= "&sTribunal=" + encodeURIComponent(sTribunal);
	parametros+="&relacionados=" + encodeURIComponent(relacionados);
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumarios.php";	//alert(parametros);	
		ajax.onreadystatechange=eBorraS;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}		
}

function eBorraS(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp = ajax.responseText; // alert(resp);
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			//re = resp.split("@@"); 
		}
	}
}