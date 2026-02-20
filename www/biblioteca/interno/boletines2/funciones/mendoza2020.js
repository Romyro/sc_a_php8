// JavaScript Document

var Editorial = [
"Actualidad:http://www.actualidadjuridica.com.ar",
"El Dial:https://www.eldial.com",
"Erreius:https://www.erreius.com/",
"La Ley:https://informacionlegal.com.ar",
"Lejister:https://ar.lejister.com/index.php",
"Microjuris:http://ar.microjuris.com",
"Rubinzal:http://www.rubinzalonline.com.ar",
];


function validarJ(){ 
	var accion = "buscarJ";
	var origen = $('sOrigen').value; //alert(origen);
	var circ = $('sCirc').value;
	var trib = $('sTrib').value;
	var sede = $('sSede').value;
	var expte = $('expte').value;
	var msg = "\nDato Oligatorio\n";
	if(origen=="M"){
		torigen = "";
		if(trib=="0"){alert(msg); $('sTrib').style.backgroundColor = "#FFD4D4"; 
			$('sTrib').focus(); return; }
		if(trib!="SC" && trib!="GT" && trib!="OT"){
			if(sede=="0"){alert(msg); $('sSede').style.backgroundColor = "#FFD4D4"; 
			$('sSede').focus(); return; }
		}
		
		if(expte==""){alert(msg); $('expte').style.backgroundColor = "#FFD4D4"; 
			$('expte').focus(); return; }
	}//origen=="M"
	
	var parametros = "funcion=buscarJ";
	parametros+= "&accion=" + encodeURIComponent(accion); 
	parametros+= "&circ=" + encodeURIComponent(circ); 
	parametros+= "&trib=" + encodeURIComponent(trib); 	
	parametros+= "&sede=" + encodeURIComponent(sede); 
	parametros+= "&expte=" + encodeURIComponent(expte); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/mendoza2020.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
		//	if(resp=""){resp = "Sin coincidencias"; }
			if(resp!=""){
				$('modalRpta').innerHTML = resp; 
				document.getElementById('id01').style.display='block';
			}else{//alert("no");
				$('modalRpta').innerHTML = "SIN COINCIDENCIAS <br>En bases de Jurisprudencia";
				document.getElementById('id01').style.display='block';
			}
			//return;
//			var re = resp.split("@@");
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
	
}

function elegirJur(fal,sed,car,fec,www,fuero){
	//alert(fal);alert(sed); alert(car);alert(fec);alert(www);
	if(sed==""){sed="0";}
	$('sSede').value = sed;
	$('caratula').value = car;
	$('fecha2').value = fec;
	$('www').value = www;
	if(fuero=="TR"){
		$('modalRpta').innerHTML = ''; 
		document.getElementById('id01').style.display='none'
		return; 
	}
	var accion = "sumariosJ";
	var trib = $('sTrib').value;
	var parametros = "funcion=buscarJ"; 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	parametros+= "&trib=" + encodeURIComponent(trib); 	
	parametros+= "&fal=" + encodeURIComponent(fal); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/mendoza2020.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); // return;
			$('voces').value = resp; 
			
			$('modalRpta').innerHTML = ''; 
			document.getElementById('id01').style.display='none'
			//var re = resp.split("@@");
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
	
	
	
	
	
}


function validar(accion,id){	
	var tipo = $('sTipo').value; //alert(tipo); return;
	var fecha = $('fecha').value;
	var caratula = $('caratula').value.trim().signos(); //alert(caratula);
	var fecha2 = $('fecha2').value; //fecha resolución
	var origen = $('sOrigen').value; //alert(origen);
	var circ = $('sCirc').value;
	var trib = $('sTrib').value;
	var sede = $('sSede').value;
	var otT = $('otT').value.trim().signos();
	var torigen = $('torigen').value.trim().signos();
	var voces = $('voces').value.trim().signos(); 
	var enlace = $('www').value.trim();	
	var titulo  = $('titulo').value.trim().signos();
	var autor = $('autor').value.trim();
	
	var editorial = $('sEditorial').value;
	var cita = $("cita").value.trim();
	var edi_fe = $("edi_fe").value;
	
	var texto = document.getElementById('rte1').contentWindow.document.body.innerHTML;
	var expte = $('expte').value.trim().signos();
	var observa = $('observa').value.trim().signos();
	
	var msg = "\nDato Oligatorio\n";
	if(accion!="b"){
		if(tipo=="F"){		
			titulo=""; autor=""; texto= ""; //editorial="";
			if(caratula==""){alert(msg); $('caratula').style.backgroundColor = "#FFD4D4"; 
				$('caratula').focus(); return; 
			}else{$('caratula').value = caratula.trim(); }
			if(origen=="M"){
				torigen = "";
				if(trib=="0"){alert(msg); $('sTrib').style.backgroundColor = "#FFD4D4"; 
					$('sTrib').focus(); return; }
				if(trib!="SC" && trib!="GT" && trib!="OT"){
					if(sede=="0"){alert(msg); $('sSede').style.backgroundColor = "#FFD4D4"; 
					$('sSede').focus(); return; }
				}
				if(trib=="OT"){
					if(otT==""){alert(msg); $('otT').style.backgroundColor = "#FFD4D4"; 
					$('otT').focus(); return; }
				}
			}else{ //origen=="M"
				circ=""; trib="";  sede="";
				if(torigen==""){alert(msg); $('torigen').style.backgroundColor = "#FFD4D4"; 
					$('torigen').focus(); return; 
				}else{$('torigen').value = torigen.trim(); }
			} //origen=="M"
			if(voces==""){alert(msg); $('voces').style.backgroundColor = "#FFD4D4"; 
				$('voces').focus(); return; 
			}else{$('voces').value = voces.trim(); }
			
			if(enlace==""){alert(msg); $('www').style.backgroundColor = "#FFD4D4";
				$('www').focus(); return;  
			}else{$('www').value = enlace.trim(); }
			
			if(editorial!="0"){
				if(cita==""){
					alert(msg); $('cita').style.backgroundColor = "#FFD4D4";
					$('cita').focus(); return; 
				} 					
			}
		
		}// (tipo=="F")
		
		
		if(tipo=="D"){
			fecha2=""; caratula=""; origen=""; circ=""; trib=""; sede=""; torigen=""; voces="";
			if(titulo==""){alert(msg); $('titulo').style.backgroundColor = "#FFD4D4";
				$('titulo').focus(); return;  
			}else{$('titulo').value = titulo.trim(); }
			if(autor==""){alert(msg); $('autor').style.backgroundColor = "#FFD4D4";
				$('autor').focus(); return; 
			}else{$('autor').value = autor.trim(); }
			
			if(texto!="" && texto!="<br>"){
				texto = texto.signos();
				document.getElementById('rte1').contentWindow.document.body.innerHTML = texto;
			}else{
				if(enlace==""){
					alert("\nERROR Ingresar Texto o Enlace.\n"); 
					$('www').style.backgroundColor = "#FFD4D4";
					return;
				}
			}		
			
		} // (tipo=="D")
	}else{
		if(id==="" || id===0){
			alert("\nERROR: id Desconocido.\n");
			return;
		}
	}//accion!="b"
	
	if(accion=="a"){var parametros = "funcion=grabarB"; }
	if(accion=="m"){var parametros = "funcion=modificarB"; }
	if(accion=="b"){var parametros = "funcion=eliminarB"; }
	
	parametros+= "&accion=" + encodeURIComponent(accion); 
	parametros+= "&idM=" + encodeURIComponent(id); 
	parametros+= "&tipo=" + encodeURIComponent(tipo); 
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	parametros+= "&caratula=" + encodeURIComponent(caratula); 	
	parametros+= "&fecha2=" + encodeURIComponent(fecha2); 
	parametros+= "&origen=" + encodeURIComponent(origen); 
	parametros+= "&circ=" + encodeURIComponent(circ); 
	parametros+= "&trib=" + encodeURIComponent(trib); 	
	parametros+= "&sede=" + encodeURIComponent(sede); 
	parametros+= "&torigen=" + encodeURIComponent(torigen); 
	parametros+= "&voces=" + encodeURIComponent(voces); 
	parametros+= "&enlace=" + encodeURIComponent(enlace); 
	parametros+= "&titulo=" + encodeURIComponent(titulo); 
	parametros+= "&autor=" + encodeURIComponent(autor); 
	parametros+= "&texto=" + encodeURIComponent(texto); 
	parametros+= "&expte=" + encodeURIComponent(expte); 
	parametros+= "&otT=" + encodeURIComponent(otT); 
	parametros+= "&observa=" + encodeURIComponent(observa); 
	parametros+= "&editorial=" + encodeURIComponent(editorial); 
	parametros+= "&cita=" + encodeURIComponent(cita); 
	parametros+= "&edi_fe=" + encodeURIComponent(edi_fe); 
	//alert(parametros); //exit;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/mendoza2020.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); // return;
			//$('esRespuesta').innerHTML = resp; return;
			var re = resp.split("@@");
			
			if(accion=="a" || accion=="m" || accion=="b"){//$afe."@@".$can."@@".$salida
				$('esRespuesta').innerHTML = re[2];
				if(re[0]>0){
					borraFomulario();
					$('sonDatos').style.display = "none";
				}
			} // accion=="a"
			
			//$('esRespuesta').innerHTML = resp;
			//var r = resp.replace(/\n/ig,"");
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}


function listarB(campo,orden){
	var parametros = "funcion=listarB";
	parametros+= "&campo=" + encodeURIComponent(campo); 
	parametros+= "&orden=" + encodeURIComponent(orden); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/mendoza2020.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
		//	var re = resp.split("@@");
			$('esRespuesta').innerHTML = resp; //return;
			
			
			if($('esListado')){
				var ca = campo.substr(0, 1);
				var or = orden.substr(0, 1);
				var fle = "i" + ca + or; //alert(ne);	
				fle = fle.toLowerCase();
				var tabla = $('esListado');
				var I = tabla.querySelectorAll("i.fas");
				for(var i=0; i<I.length; i++){
					I[i].style.color="#5480b9"; 
				}
				$(fle).style.color="#000"; /**/
			}

			
			//var r = resp.replace(/\n/ig,"");
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}



function buscar(accion,idM,fecha,tipo,caratula,fecha2,origen,circ,trib,sede,torigen,voces,enlace,titulo,autor){
	//alert(accion);
	//alert(fecha);
	if(accion=="paraEditar" || accion=="paraVer" || accion=="paraBorrar"){fecha=$('fecha').value; }
	var parametros = "funcion=buscarB";
	
	parametros+= "&accion=" + encodeURIComponent(accion); 
	parametros+= "&id_Mza=" + encodeURIComponent(idM); 
	parametros+= "&tipo=" + encodeURIComponent(tipo); 
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	parametros+= "&caratula=" + encodeURIComponent(caratula); 	
	parametros+= "&fecha2=" + encodeURIComponent(fecha2); 
	parametros+= "&origen=" + encodeURIComponent(origen); 
	parametros+= "&circ=" + encodeURIComponent(circ); 
	parametros+= "&trib=" + encodeURIComponent(trib); 	
	parametros+= "&sede=" + encodeURIComponent(sede); 
	parametros+= "&torigen=" + encodeURIComponent(torigen); 
	parametros+= "&voces=" + encodeURIComponent(voces); 
	parametros+= "&enlace=" + encodeURIComponent(enlace); 
	parametros+= "&titulo=" + encodeURIComponent(titulo); 
	parametros+= "&autor=" + encodeURIComponent(autor); 
	//parametros+= "&editorial=" + encodeURIComponent(editorial); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/mendoza2020.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			
			//$('esRespuesta').innerHTML = resp; //return;
			
			if(accion=="a"){//$afe."@@".$can."@@".$salida
				var re = resp.split("@@");
				$('esRespuesta').innerHTML = re[2];
				if(re[0]>0){
					borraFomulario();
					$('sonDatos').style.display = "none";
				}
			} // accion=="a"
			
			if(accion=="paraEditar" || accion=="paraVer" || accion=="texto" || accion=="paraBorrar"){$('esRespuesta').innerHTML = resp;}
			
			if(accion=="editar"){
				// $idM."@@".$fec."@@".$tip."@@".$num."@@".$car."@@".$voc."@@".$tex."@@".$enl."@@".$tor."@@".$cir."@@".$tri."@@".$sed."@@".$tit."@@".$aut."@@".$leg."@@".$obs;
				//  $edi."@@".$cit."@@".$efe
				$('dDat').style.display = "block";
				var re = resp.split("@@");
				$('fecha').value = re[1];
				$('sTipo').value = re[2];
				cambiaTipo();
				$('fecha2').value = re[3];
				$('caratula').value = re[4];
				
				if(re[10]!="" && re[10]!="0"){
					$('sOrigen').value = "M"; 
					
				}else{$('sOrigen').value = "OT"; }
				cambiaOrigen();
				
				if($('sOrigen').value = "M"){
					$('sCirc').value = re[9];
					$('sTrib').value = re[10];
					cambiaTri();
					if(re[10]=="OT"){
						$("otT").value = re[8];
					}
					if(re[11]!=""){
						$('sSede').value = re[11];
					}
				}
				
				$('voces').value = re[5];
				document.getElementById('rte1').contentWindow.document.body.innerHTML = re[6];				
				$('www').value = re[7];
				$('titulo').value = re[12];
				$('autor').value = re[13];
				
				$('expte').value = re[14];
				$('observa').value = re[15];
				$('sEditorial').value = re[16];
				cambiaEditorial();
				$('cita').value = re[17];
				$('edi_fe').value = re[18];
				
				borraHijos($('esRespuesta'));
				var boton = $('b_hacer');
				boton.innerHTML = "Modificar";
				eval('boton.onclick= function(){validar("m",re[0])}');
				
			} // accion=="editar"
			
			
			if(accion=="email"){
				var msg="";
				if(resp==="1"){var msg = "\nCorreo Enviado Exitosamente\n"; }//alert(resp);
				if(resp==="0"){var msg = "\nERROR al enviar Correo\n"; }//alert(resp);
				alert(msg);
			}
			//$('esRespuesta').innerHTML = resp;
			//var r = resp.replace(/\n/ig,"");
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}

function editar(id,accion){//alert(id); alert(accion); //return;
//	buscar(accion,id,"","","","","","","","","","","","","","");
	buscar(accion,id,"","","","","","","","","","","","","");
}

function eliminar(id,accion){
	//alert(accion);
	var r=confirm("Seguro qué desea Eliminar?");
	if(r==false){alert("\nNOOOOOO...!\n"); }
	else{
		validar(accion,id);
	}	
}
	
function vertxt(idM){
	var ir = 'http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/texto.php?id=' + idM;
	window.open(ir);
	//alert(ir);
}

function vaEmail(){
	var fec = $('fecha').value;
	if(fec==""){
		alert("\nIngresar Fecha");
		 $('lanzador').focus();
		 return;
	}
	if($('esRespuesta').innerHTML == ""){return; }
	
	buscar("email","",fec,"","","","","","","","","","","","");
 
}