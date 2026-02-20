// JavaScript Document
//Fallos de Primera Instancia
function valeFal(){	
	var fecha = document.getElementById('fecha').value;	
	var numero = document.getElementById('numero').value;
	var instancia = document.getElementById('sInstancia').value;
	
	if(fecha==""){
		alert("\nERROR: Ingresar Fecha.\n");
		return;
	}else{//(fecha=="")
		if(numero==""){
			alert("\nERROR: Ingresar Número de Expte.\n");
			document.getElementById('numero').focus();
			return;			
		}else{//(numero=="")
			if(instancia=="0"){
				alert("\nERROR: Seleccionar Tipo de Tribunal.\n");
				document.getElementById('sInstancia').focus();
				return;		
			}else{//(instancia=="0")
				$tribunal = document.getElementById('sTribunal').value;
				if($tribunal=="0"){
					alert("\nERROR: Seleccionar Nombre del Tribunal.\n");
					document.getElementById('sTribunal').focus();
					return;		
				}else{//($tribunal=="0")
					buscaFal();
				}//($tribunal=="0")
			}//(instancia=="0")
		}//(numero=="")
	}//(fecha=="")
}

function buscaFal(){
	var fecha = document.getElementById('fecha').value;	
	var numero = document.getElementById('numero').value;
	numero = numero.trim();
	//var instancia = document.getElementById('sInstancia').value;
	var tribunal = document.getElementById('sTribunal').value;	
	var parametros = "funcion=buscaFal"
	parametros += "&fecha=" + encodeURIComponent(fecha);
	parametros += "&numero=" + encodeURIComponent(numero);
	parametros += "&tribunal=" + encodeURIComponent(tribunal);
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallosPI.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaFal;	
		ajax.open("POST",url,true);
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaFal(){
	var accion = document.getElementById('accion').value;
	if(ajax.readyState==4){
		if(accion=="buscar"){
			resp = ajax.responseText;
			//$cant."@".$query;
			//alert(resp);		
			re = resp.replace(/\r/g, "");
			re = re.split("@");
			var cant = re[0];
			var id_fallo = re[1];
			document.getElementById('id_fallo').value = id_fallo;
			switch(cant){
				case "0":
					document.f1.action="falloCarga.php";
					document.f1.submit();
					break;
				case "1":
					document.f1.action="falloExiste.php";
					document.f1.submit();
					break;
				default:
					alert("\nERROR: Existe más de un fallo \ncon los datos indicados.\n");
					break;			
			}//switch		
		}else{//(accion=="buscar")
			if(accion=="modificar"){
				//alert("modificar");
			}//(accion=="modificar")
		}//(accion=="buscar")
	}
}

function valeFalGrab(){
	var fecha = document.getElementById('fecha').value;
	var tribunal = document.getElementById('tri').value;
	var numero = document.getElementById('numero').value;
	var caratula = document.getElementById('caratula').value;
	caratula = caratula.trim(); caratula = caratula.guion(); caratula = caratula.sinAcentos();
	caratula = caratula.toUpperCase();
	document.getElementById('caratula').value = caratula;
	var juez = document.getElementById('juez').value;
	juez = juez.trim(); juez = juez.toUpperCase();
	document.getElementById('juez').value = juez;
	var tipo = document.getElementById('tipo').value;
	//var libro = document.getElementById('libro').value;
	//var fojas = document.getElementById('fojas').value;
	var materia = document.getElementById('materia').value;
	var voces = document.getElementById('voces').value;
	voces = voces.trim();
	voces = voces.guion();
	voces = voces.sinAcentos();
	voces = voces.toUpperCase();
	document.getElementById('voces').value = voces;
	var web = document.getElementById('web').value;
	web = web.trim();
	document.getElementById('web').value = web;
	
	if(caratula==""){
		alert("\nERROR: Ingresar Caratula del Expte.\n");
		document.getElementById('caratula').focus();
		return;
	}else{//(caratula=="")
		if(juez==""){
			alert("\nERROR: Ingresar Juez.\n");
			document.getElementById('juez').focus();
			return;
		}else{//(juez=="")
			if(tipo=="0"){
				alert("\nERROR: Seleccionar Tipo de Resolución.\n");
				document.getElementById('tipo').focus();
				return;
			}else{//(tipo=="0")
				if(materia=="0"){
					alert("\nERROR: Seleccionar Materia.\n");
					document.getElementById('materia').focus();
					return;
				}else{//(materia=="0")
					if(voces==""){
						alert("\nERROR: Ingresar Voces.\n");
						document.getElementById('voces').focus();
						return;
					}else{//(voces=="")
						if(web==""){
							alert("\nERROR: Dirección Web del Fallo.\n");
							document.getElementById('web').focus();
							return;
						}else{//(web=="")
							grabaFal();
						}//(web=="")
					}//(voces=="")
				}//(materia=="0")
			}//(tipo=="0")
		}//(juez=="")
	}//(caratula=="")
}

function grabaFal(){
	var accion = document.getElementById('accion').value;
	var fecha = document.getElementById('fecha').value;	
	var numero = document.getElementById('numero').value;
	var caratula = document.getElementById('caratula').value;
	var juez = document.getElementById('juez').value;	
	var tipo = document.getElementById('tipo').value;	
	var materia = document.getElementById('materia').value;
	var voces = document.getElementById('voces').value;
	var web = document.getElementById('web').value;	
	if(accion=="cargar"){		
		var tribunal = document.getElementById('tri').value;
		var parametros = "funcion=grabaFal";
	}
	if(accion=="modificar"){
		var id_fallo = document.getElementById('id_fallo').value;	
		var tribunal = document.getElementById('sTribunal').value;
		var parametros = "funcion=modificaFal";
		parametros+= "&id_fallo=" +  encodeURIComponent(id_fallo);
	}
	parametros+= "&fecha=" +  encodeURIComponent(fecha);
	parametros+= "&tribunal=" +  encodeURIComponent(tribunal);
	parametros+= "&numero=" +  encodeURIComponent(numero);
	parametros+= "&caratula=" +  encodeURIComponent(caratula);
	parametros+= "&juez=" +  encodeURIComponent(juez);
	parametros+= "&tipo=" +  encodeURIComponent(tipo);
	parametros+= "&materia=" +  encodeURIComponent(materia);
	//var vo = UTF8.decode(voces);
	//parametros+="&voces=" + vo;
	parametros+= "&voces=" +  encodeURIComponent(voces);
	parametros+= "&web=" +  encodeURIComponent(web);
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallosPI.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaFal;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaFal(){
	var accion = document.getElementById('accion').value;
	if(ajax.readyState==4){
		//if(accion=="cargar"){
		resp = ajax.responseText;		
		re = resp.split("@");
		var afectados = re[0];
		var id_fallo = re[1];
	//	re = resp.replace(/\r/g, "");
		if(afectados==1){
			document.getElementById('id_fallo').value = id_fallo;
			if(accion=="cargar"){alert("\nGRABACIÓN EXITOSA.\n")};
			if(accion=="modificar"){alert("\nMODIFICACIÓN EXITOSA.\n")};
			document.f1.action="falloExiste.php";
			document.f1.submit();
		}else{
			document.getElementById('id_fallo').value = "";
			alert("\nERROR: Fallo No Grabado.\n");			
		}		
	}
}

function verFal(){
	var id_fallo = document.getElementById('id_fallo').value;	
	if(id_fallo!=""){		
		var parametros = "funcion=verFal";
		parametros+= "&id_fallo=" +  id_fallo;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/fallosPI.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eVerFal;	
			ajax.open("POST",url,true);	
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}
}

function eVerFal(){
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//alert(resp);
		if(resp!=""){
			document.getElementById('esFallo').innerHTML = resp;
		}else{
			document.getElementById('esFallo').innerHTML = "";
			alert("ERROR");
		}
	}
}

function editaFal(){
	var id_fallo = document.getElementById('id_fallo').value;	
	if(id_fallo!=""){		
		var parametros = "funcion=editaFal";
		parametros+= "&id_fallo=" +  id_fallo;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/fallosPI.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eEditaFal;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}
}

function eEditaFal(){
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//alert(resp);
		//$id.$fecha.$numero.$caratula.$juez.$instancia.$circ.$materia.$voces.$tipo.$web;
		if(resp!=""){
			re = resp.split("@");
			var id_fallo = re[0];
			document.getElementById('id_fallo').value = id_fallo;
			var fecha = re[1];
			document.getElementById('fecha').value = fecha;
			var numero = re[2];
			document.getElementById('numero').value = numero;
			var caratula = re[3];
			document.getElementById('caratula').value = caratula;
			var juez = re[4];
			document.getElementById('juez').value = juez;
			var instancia = re[5]; //alert(instancia); return;
			var circ = re[6];
			var sTri = instancia+"@"+circ;
			document.getElementById('sTri').value = sTri;
			var inst = instancia.substr(0,2);
			switch(inst){
				case "JC": var ins = "JCI"; break;
				case "JQ": var ins = "JQU"; break;
				case "TR": var ins = "TTR"; break;
			}
			document.getElementById('sInstancia').value = ins;
			//buscaTri();
			//setTimeout('function(){document.getElementById('sTribunal').value = sTribunal;}',500);
			//setTimeout(,200);			
			//alert("instancia= "+ins);
			
			var materia = re[7];
			document.getElementById('materia').value = materia;
			var voces = re[8];
			document.getElementById('voces').value = voces;
			var tipo = re[9];
			document.getElementById('tipo').value = tipo;
			var web = re[10];
			document.getElementById('web').value = web;
			buscaTri();			
		}else{//(resp!="")
		}//(resp!="")		
	}
}

function buscaFallos(){	
		var fecha = document.getElementById('fecha').value;
		var numero = document.getElementById('numero').value;
		numero = numero.trim();
		
	var parametros = "funcion=buscaFallos";
	//alert(parametros);
	
	if(fecha!=""){parametros+= "&fecha="+fecha;}
	if(numero!=""){parametros+= "&numero="+numero;}
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/fallosPI.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eVerResp;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eVerResp(){
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//alert(resp);
		if(resp!=""){
			re = resp.split("@");
			var cantidad = re[0];
			var fallos = re[1];
			if(cantidad > 0){		
				var r = "Fallos Encontrados: "+cantidad + "<br>" + fallos;			
				document.getElementById('esFallo').innerHTML = r;
			}else{
				document.getElementById('esFallo').innerHTML = "";
				alert("\nNo Existen Coincidencias.\n");
			}
		}else{			
			alert("ERROR");
		}
	}
}


function valeModiFal(){
	var fecha = document.getElementById('fecha').value;
	var numero = document.getElementById('numero').value;
	var tribunal = document.getElementById('sTribunal').value;	
	var id_fallo = document.getElementById('id_fallo').value;
	if(fecha!="" && numero!="" && tribunal!="" && id_fallo!=""){
		var parametros = "funcion=valeModiFal"
		parametros += "&fecha=" + encodeURIComponent(fecha);
		parametros += "&numero=" + encodeURIComponent(numero);
		parametros += "&tribunal=" + encodeURIComponent(tribunal);
		parametros += "&id_fallo=" + encodeURIComponent(id_fallo);
		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/fallosPI.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eValeModiFal;	
			ajax.open("POST",url,true);
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}else{alert("Error");}
}

function eValeModiFal(){
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//alert(resp);
		if(resp==0){
			valeFalGrab();
		}else{//(resp==0)
		}//(resp==0)
	}
}

function eliminaFal(){
	//alert("sumario: "+sumario);
	var mensaje = "Seguro Que Desea Eliminar El Fallo Indicado?.\n";
	if(confirm(mensaje)){
		//alert("si");
		var id_fallo = document.getElementById('id_fallo').value;
		var parametros = "funcion=eliminaFal";		
		parametros += "&id_fallo=" + id_fallo;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/fallosPI.php";
			//alert(parametros);	
			ajax.onreadystatechange=eEliminaFal;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}		
	}else{
		alert("NOOO!!!");
	}
}

function eEliminaFal(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("ELIMINACIÓN EXITOSA");	
			document.f1.action="falloDatos.php";
			document.f1.submit();
			
		}else{
			alert("\nERROR: Fallo sin Eliminar.\n");				  
		}		
	}
}

function eGrabaSum(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		re = re.split("@");
		var afectados = re[0];
		var sumario = re[1];
		if(afectados==1){
			if(sumario!=""){
			
			//actualizar el campo relacionados de 
			//la tabla cor_fallos agregando el id del sumario agregado
			incluyeSum(sumario);//Incluir nuevo sumario en tabla fallos
			alert("GRABACIÓN EXITOSA.\n");
			//alert(incluyo);
			document.f1.action="falloExiste.php";
			document.f1.submit();
			}else{alert("ERROR.\n");}
		}else{
			alert("ERROR AL GRABAR SUMARIO.\n");
		}
	}
}

function editaSum(){
	var sumario = document.getElementById('sumario').value;
	var parametros = "funcion=editaSum";
	parametros+= "&sumario="+sumario;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eEditaSum;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEditaSum(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//$materia."@".$voces."@".$texto;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		re = re.split("@");		
		var materia = re[0];
		var voces = re[1];
		var texto = re[2];
		if(voces!=""){
			document.getElementById('materia').value = materia;
			document.getElementById('voces').value = voces;
			document.getElementById('texto').value = texto;
		}//(voces!="")
	}
}

function modificaSum(){
	var materia = document.getElementById('materia').value;	
	var voces = document.getElementById('voces').value;	
	var texto = document.getElementById('texto').value;
	var sumario = document.getElementById('sumario').value;
	var parametros = "funcion=modificaSum";
	parametros+= "&materia="+materia;
	parametros+= "&voces="+voces;
	parametros+= "&texto="+texto;
	parametros+= "&sumario="+sumario;

	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eModificaSum;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eModificaSum(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//$materia."@".$voces."@".$texto;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		if(re==1){
			alert("\nMODIFICACIÓN EXISTOSA.\n");
			document.f1.action="falloExiste.php";
			document.f1.submit();			
		}else{
			alert("\nERROR: Sumario no Modificado.\n");
		}
	}
}

function eliminaSum(sumario,id){
	//alert("sumario: "+sumario);
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";
	if(confirm(mensaje)){
		//alert("si");
		var parametros = "sumario=" + sumario;
		parametros += "&id=" + id;
		parametros += "&funcion=eliminaSum";		
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/sumario.php";	
			//alert(parametros);	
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
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("ELIMINACIÓN EXITOSA");			
			buscaSum();
		}else{
			alert("\nERROR: Sumario sin Eliminar.\n");				  
		}		
	}
}

function esSumario(){
	var sumario = document.getElementById('sumario').value;
	var parametros = "funcion=esSumario";
	parametros+= "&sumario="+sumario;
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/sumario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eEsSumario;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEsSumario(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		re = resp.replace(/\r/g, "");
		document.getElementById('esSumario').innerHTML = re;		
	}
}

