// JavaScript Document
function modificaSum(sum){
	$('accionS').value = "modificarS=" + sum;
	$('f1').action = "datosSum.php";
	$('f1').submit();
}
function valeS2(){
	var enlace = "";
	var accion = $('accionS').value;
	var sTribunal = $('sTribunal').value;
	var fallo = $('fallo').value.trim(); //alert("fallo" + fallo); return;
	var sumario = $('sumario').value;
	var msg = "";
	if(fallo==""){msg+= "fallo: numero vacio\n"; }	
}

function valeS(){
	
	var enlace = "";
	var accion = $('accionS').value;
	var sTribunal = $('sTribunal').value;
	var fallo = $('fallo').value.trim(); //alert("fallo" + fallo); return;
	var sumario = $('sumario').value;
	var msg = "";
	if(fallo==""){msg+= "fallo: numero vacio\n"; }	
	//alert(msg); return;
	else{//(fallo="")
		if(accion==""){msg+= "accion: string vacio\n"; }
		else{//(accion=="")
			if(accion=="modificarS"){
				var error = 0;
				if(sumario==""){msg+= "sumario: numero vacio"; error = 1;}
				if(sumario<1){msg+= "sumario: valor no numérico"; error = 1;}
				if(error!=0){
					msg = "\nERROR en sumarios.js - function: valeS()\n" + msg;
					alert(msg); return;
				}
			}
		}//(accion=="")
	}//(fallo="")	

	var materia = $('materia').value;
	//var tesauro = elegidosT();
	var voces = ""; 
	if($('voces')){voces = $('voces').value;
		return;
	} //voces = $('voces').value;}
	else{
		if($('lasVoces')){
			voces = leeSeleccion2();//alert(voces); return;			
		}
	}
			
	var texto = $('texto').value.trim();
	var mansum = "" //sumario que mantiene
	
	if($('mantieneS') && $('mantieneS').innerHTML!=""){
		if($('esM')){
			//var mantieneS = $('mantieneS').innerHTML;
			if($('esM').childNodes.length>0){
				var idF_aux = $('esM').childNodes[0].id;
				
				enlace = '<a title="Idem" target="_blank" ';
				enlace+= 'href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php?' + idF_aux ;
				enlace+= '">Ver: ' + $('ver').innerHTML + '</a>';					
				texto+= ' - ' + enlace;
				var A = idF_aux.split("&");
				if(A.length>0){
					mansum = A[0].substr('fallo='.length); 
					mansum+= '_' + A[2].substr('sumario='.length);					
				}//return;//alert(texto); 				
			}//($('esM').childNodes.length>0)			
		}//($('esM'))		
	} //($('mantieneS') && $('mantieneS').innerHTML!="")
	
	if(accion=="" && sTribunal!="" && fallo!=""){
		alert("ERROR: Posibles datos faltantes:\naccion, sTribunal o fallo.\nFunction: valeS()\nsumarios.js\n");
		return;
	}else{
		if(accion=="cargarS" || accion=="modificarS"){
			if(materia=="0"){
				alert("\nERROR: Cargar Materia.\n");
				$('materia').focus();
				return;
			}else{//(materia=="0")
			
				if(voces==""){alert("\nIngresar Voces.\n"); return; }
				else{
					var auxV = voces.split("-");
					if(auxV.length<2){alert("\nAgregar Voces.\n"); return; }
				}
			}
			if(texto==""){
				alert("\nERROR: Cargar Texto del Sumario.\n");
				$('texto').focus();
				return;
			}else{
				texto = texto.guion();
				$('texto').value = texto; 
			}					
		}//(accion=="cargarS" || accion=="modificarS")		
		
	}//(accion=="" && sTribunal!="" && fallo!="")
		
	var parametros = "funcion=actualizaS";
	parametros+= "&sTribunal=" + encodeURIComponent(sTribunal);
	parametros+= "&fallo=" + encodeURIComponent(fallo);
	parametros+= "&sumario=" + encodeURIComponent(sumario); //alert(sumario);// return;
	parametros+= "&materia=" + encodeURIComponent(materia);
	parametros+= "&voces=" + encodeURIComponent(voces);
	parametros+= "&texto=" + encodeURIComponent(texto);
	parametros+= "&mansum=" + encodeURIComponent(mansum); 
	if(sumario==""){parametros+="&accion=grabar"; }
	else{parametros+="&accion=modificar";} 
	//alert(parametros); 	//return;
		
	ajax = crearInstancia();//ajax.abort();	
	if(ajax){				
		var url = "funciones/sumarios.php";	//alert(parametros);	
		ajax.onreadystatechange=eActualizaS;
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
	//}//(accion=="" && sTribunal!="" && fallo!="")
	
	
}

function eActualizaS(){
	if(ajax.readyState==4){
        if(ajax.status==200){
            resp= ajax.responseText;  //alert(resp); return;
			//echo $accion."@@".$afecS."@@".$sumario."@@".$relaciona."@@".$modFallos;
            resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
            re = resp.split("@@");
			var accion = re[0];
			var afecS = re[1]; afecS = parseInt(afecS);
			var sumario = re[2]; sumario = parseInt(sumario);
			$('sumario').value = sumario;
			var relaciona = re[3]; relaciona = parseInt(relaciona);
			//parche 
			relaciona=1;
			//fin parche
			var modFallo = re[4]; modFallo = parseInt(modFallo);
			
			if(accion=="modificar"){
				if(afecS==1){
					if(sumario!=""){
						$('elSumario').innerHTML = "";
						$('accionS').value = "buscarS";
						alert("\nSUMARIO MODIFICADO EXITOSAMENTE.\n");
						$('f1').action="estaSum.php";
						$('f1').submit();
					}//(sumario!="")
				}//(afecS==1)
			}//(accion=="modificar")
			
			if(accion=="grabar"){
				if(afecS==1){
					if(sumario!=""){
						if(relaciona==1){
							if(modFallo==1){								
								//$('lasNormas').style.display = "block";
								//$('lasNormas').style.visibility = "visible";
								$('elSumario').innerHTML = "";
								$('accionS').value = "buscarS";
								alert("\nSUMARIO GRABADO EXITOSAMENTE.\n");
								$('f1').action="estaSum.php";
								$('f1').submit();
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
	if($('fallo')){
		var fallo = $('fallo').value;
		parametros += "&fallo=" + fallo;
	}	
	if($('sumario')){
		var sumario = $('sumario').value;
		parametros += "&sumario=" + sumario;
	}
	if($('sTribunal')){
	   var sTribunal = $('sTribunal').value;
	   parametros += "&sTribunal=" + sTribunal;
	}
	
	if($('accionS')){
		var accionS = $('accionS').value;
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
			var accionS = $('accionS').value;
			//echo $cantS."@@".$elSum
            resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
            re = resp.split("@@");
			var cantS = re[0]; cantS = parseInt(cantS);
			var sonSumarios = re[1];
			if($('sonSumarios')){
				$('sonSumarios').innerHTML = sonSumarios;	
			}
			if($('cantSumarios')){
				$('cantSumarios').innerHTML = "Sumarios: " + 0;
			}
			if(cantS > 0){
				if($('sonSumarios')){
					$('sonSumarios').innerHTML = sonSumarios;	
				}
				if($('cantSumarios')){
					$('cantSumarios').innerHTML = "Sumarios: " + cantS;
				}
				
				if(accionS=="enlazarS"){									
					buscaRef('n');
					$('bEnlazaS').disabled = false;
				}
				
				if(accionS=="buscarS"){buscaRef('s');}
				
				
				
				if(accionS=="modificarS"){
					//$mat."@@".$todas."@@".$tex."@@".$Idem; //$Idem es opcional
					var mat = re[1];
					$('materia').value = mat;
					/*var tes = re[2];
					//tesauro
					var vt = tes.split("-") 
					var long = vt.length
					var datos = "";
					var dato="";
					if(long>0){
						var i=0;
						//Agrega//
						for(i=0;i<long-1;i++){
							var t = vt[i];
							dato = '<div id="'+t+'" class="col1">&nbsp;&nbsp;' + t;
							dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noeliT(\''+ t +'\')" />|X|</a></span>';
							dato+= '</div>';
							datos+= dato;
						}						
					}//(long>0)
					//$('elTe').innerHTML =datos;//$('voces').value = voz;
					*/
					$('lasVoces').innerHTML = re[2];
					var tex = re[3];
					$('texto').value = tex;
					
					if(re[4] && re[4]!=""){var mantieneF = re[4]; }
					
					if(re[5] && re[5]!="" && re[5]>0){						
						var n = re[3].search(' - <a title="Idem');
						if(n>0){$('texto').value = re[3].substr(0,n); }					
						$('sumarioM').value = re[5];//return;						
						$('idemS').innerHTML = '<label>Idem: </label>';
						$('mantieneS').innerHTML = '<div class="fondo"><span id="mansum">' + re[5] + '</span> - <a href="#" onclick="NoEligeSum()">Elimina</a></div>';						
						if($('p'+re[5])){$('texto').value = $('p'+re[5]).innerHTML; }
						$('sumarioM').value = "";
						$('filBusS').style.display = "none";
						if(re.length==7){$('esM').innerHTML = re[6]; } //datos del sumario mantenido
												
					}//(re[5] && re[5]!="" && re[5]>0)
					
					
					
					
					
					
					buscaRef('s');
				}
			}
		}
	}
}

function relacionFS(){
	var sTribunal = $('sTribunal').value;
	var fallo = $('fallo').value;	
	var sumario = $('sumario').value;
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
	//var accionS = $('accionS').value;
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
				//msg+="\nERROR al eliminar sumario de tabla RELACIONES.\n";
			}else{//(aRel==0)
				//msg+="\nSumario eliminado de tabla RELACIONES.\n";
				if(cFal==1){
					if(aFal==1){
						//msg = "\nOPERACIÓN EXITOSA.\n" + msg;
						//msg+="\nModificado campo relacionados tabla FALLOS.\n";
					}else{//(aFal==1)
						//msg+="\nERROR al modificar campo relacionados tabla FALLOS.\n";
					}//(aFal==1)
				}else{//(cFal==1)
					//msg+="\nERROR fallo relacionado no encontrado en tabla FALLOS.\n";
				}//(cFal==1)
				
				/*if(cRel==0){//borra en sumarios y referencias
					if(aSum==1){
						msg+="\nSumario eliminado de tabla SUMARIOS.\n";
						if(aRef > 0){
							msg+="\nNormativa eliminadas de REFERENCIAS.\n";
						}
					}else{//(aSum==1)
						msg+="\nERROR al eliminar sumario de tabla SUMARIOS.\n";
					}//(aSum==1)
				//}else{//(cRel==0)
					//msg+="\nEXISTEN otros fallos con el mismo sumario.\n";
				//}//(cRel==0)
				*/
			}//(aRel==0)
			if(aSum==1){
				msg+="\nSumario eliminado.\n";
				//if(aRef > 0){
						//msg+="\nNormativa eliminadas de REFERENCIAS.\n";	}
			}else{//(aSum==1)
				msg+="\nERROR al eliminar sumario.\n";
			}//(aSum==1)
			alert(msg);			
			buscaS('s');
		}
	}
}

function borraS(relacionados){
	var fallo = $('fallo').value;
	var sTribunal = $('sTribunal').value;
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