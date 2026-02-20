// JavaScript Document
//Fallos de Primera Instancia
var breve = "jc";
function valeFalJ(){	
	var fecha = $('fecha').value;	
	var numero = $('numero').value;
	var instancia = $('sInstancia').value;
	
	if(fecha==""){
		alert("\nERROR: Ingresar Fecha.\n");
		return;
	}
	if(numero==""){
		alert("\nERROR: Ingresar Número de Expte.\n");
		$('numero').focus();
		return;			
	}
	
	if(instancia=="0"){
		alert("\nERROR: Seleccionar Tipo de Tribunal.\n");
		$('sInstancia').focus();
		return;		
	}else{//(instancia=="0")
		$tribunal = $('sTribunal').value;
		if($tribunal=="0"){
			alert("\nERROR: Seleccionar Nombre del Tribunal.\n");
			$('sTribunal').focus();
			return;		
		}else{//($tribunal=="0")
			buscaFalJ();
		}//($tribunal=="0")
	}//(instancia=="0")
		
}

function buscaFalJ(){
	var fecha = $('fecha').value;	
	var numero = $('numero').value;
	numero = numero.trim();
	//var instancia = $('sInstancia').value;
	var tribunal = $('sTribunal').value;	
	var parametros = "funcion=buscaFal"
	parametros += "&fecha=" + encodeURIComponent(fecha);
	parametros += "&numero=" + encodeURIComponent(numero);
	parametros += "&tribunal=" + encodeURIComponent(tribunal);
	//alert(parametros);	return;
	ajax = crearInstancia();	
	if(ajax){
		var url = "../funciones/fallosPI.php";	
		ajax.onreadystatechange=eBuscaFalJ;	
		ajax.open("POST",url,true);
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaFalJ(){
	var accion = $('accion').value;
	if(ajax.readyState==4){
		if(accion=="buscar"){
			resp = ajax.responseText;
			//$cant."@".$id_fallo;
			//alert(resp); return;
			re = resp.replace(/\r/g, "");
			re = re.split("@@");
			var cant = re[0];
			var id_fallo = re[1];
			$('id_fallo').value = id_fallo;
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
	var fecha = $('fecha').value;
	var tribunal = $('tri').value;
	var numero = $('numero').value;
	var caratula = $('caratula').value;
	caratula = caratula.trim(); //caratula = caratula.guion(); caratula = caratula.sinAcentos();
	caratula = caratula.toUpperCase();
	$('caratula').value = caratula;
	var juez = $('juez').value;
	juez = juez.trim(); juez = juez.toUpperCase();
	$('juez').value = juez;
	var tipo = $('tipo').value;
	var materia = $('materia').value;
	var tesauro = elegidosT();
	//var voces = $('voces').value; alert(voces); return;
	//$('voces').value = voces;
	var web = $('web').value;
	web = web.trim();
	$('web').value = web;
	
	if(caratula==""){
		alert("\nERROR: Ingresar Caratula del Expte.\n");
		$('caratula').focus();
		return;
	}
	if(juez==""){
		alert("\nERROR: Ingresar Juez.\n");
		$('juez').focus();
		return;
	}
	if(tipo=="0"){
			alert("\nERROR: Seleccionar Tipo de Resolución.\n");
			$('tipo').focus();
			return;
	}
	if(materia=="0"){
		alert("\nERROR: Seleccionar Materia.\n");
		$('materia').focus();		
		return;
	}
	if(web==""){
		alert("\nERROR: Dirección Web del Fallo.\n");
		$('web').focus();
		return;
	}
	if(tesauro==""){alert("\nERROR: Ingresar Tesauro.\n");
		$('tes').focus(); return;
	}
		
	grabaFal();
}

function grabaFal(){
	var accion = $('accion').value;
	var fecha = $('fecha').value;	
	var numero = $('numero').value;
	var caratula = $('caratula').value;
	var juez = $('juez').value;	
	var tipo = $('tipo').value;	
	var materia = $('materia').value;	
	var web = $('web').value;	
	var tesauro = elegidosT();
	if(accion=="cargar"){		
		var tribunal = $('tri').value;
		var parametros = "funcion=grabaFal";
	}
	if(accion=="modificar"){
		var id_fallo = $('id_fallo').value;	
		var tribunal = $('sTribunal').value;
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
	parametros+= "&voces=" +  encodeURIComponent(tesauro);
	parametros+= "&web=" +  encodeURIComponent(web);
	//alert(parametros); //return;
	ajax = crearInstancia();	
	if(ajax){
		var url = "../funciones/fallosPI.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaFal;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaFal(){
	var accion = $('accion').value;
	if(ajax.readyState==4){
		//if(accion=="cargar"){
		resp = ajax.responseText;		
		re = resp.split("@@");
		var afectados = re[0];
		var id_fallo = re[1];
	//	re = resp.replace(/\r/g, "");
		if(afectados==1){
			$('id_fallo').value = id_fallo;
			if(accion=="cargar"){alert("\nGRABACIÓN EXITOSA.\n")};
			if(accion=="modificar"){alert("\nMODIFICACIÓN EXITOSA.\n")};
			$('f1').action="falloExiste.php";
			$('f1').submit();
		}else{
			$('id_fallo').value = "";
			alert("\nERROR: Fallo No Grabado.\n");			
		}		
	}
}

function verFal(){
	var id_fallo = $('id_fallo').value;	
	if(id_fallo!=""){		
		var parametros = "funcion=verFal";
		parametros+= "&id_fallo=" +  id_fallo;
		ajax = crearInstancia();	
		if(ajax){
			var url = "../funciones/fallosPI.php";	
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
			$('esFallo').innerHTML = resp;
		}else{
			$('esFallo').innerHTML = "";
			alert("ERROR");
		}
	}
}

function editaFal(){
	var id_fallo = $('id_fallo').value;	
	if(id_fallo!=""){		
		var parametros = "funcion=editaFal";
		parametros+= "&id_fallo=" +  id_fallo;
		ajax = crearInstancia();	
		if(ajax){
			var url = "../funciones/fallosPI.php";	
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
		//alert(resp); return;
		//$id.$fecha.$numero.$caratula.$juez.$instancia.$circ.$materia.$voces.$tipo.$web;
		if(resp!=""){
			re = resp.split("@@");
			var id_fallo = re[0];
			$('id_fallo').value = id_fallo;
			var fecha = re[1];
			$('fecha').value = fecha;
			var numero = re[2];
			$('numero').value = numero;
			var caratula = re[3];
			$('caratula').value = caratula;
			var juez = re[4];
			$('juez').value = juez;
			var instancia = re[5]; //alert(instancia); return;			
			var circ = re[6];
			var sTri = instancia+"@"+circ;
			//$('sTri').value = sTri;
			var inst = instancia.substr(0,2);
			//var breve = inst.toLowerCase();
			switch(inst){
				case "JC": var ins = "JCI";  break;
				case "JQ": var ins = "JQU"; break;
				case "TR": var ins = "TTR"; break;
			}
			$('sInstancia').value = ins;
			buscaTri();
			//$('sTri').value = sTri+"@"+breve;
			//buscaTri();
			//$('sTribunal').value = instancia+"@@"+circ + "@@" +breve;
			//setTimeout('function(){$('sTribunal').value = instancia+"@@"+circ + "@@" +breve;}',1500);
			//setTimeout(,200);			
			//alert("instancia= "+ins);
			
			var materia = re[7];
			$('materia').value = materia;
			var voces = re[8];
			if(voces!=""){
				var Vo = voces.split("-");
				var lVo = Vo.length;
				//alert(lVo);
				for(i=0;i<lVo;i++){
					eliT(Vo[i])
				}
			}
			
			
			//breve = "jc";
			
			var tipo = re[9];
			$('tipo').value = tipo;
			var web = re[10];
			$('web').value = web;
			var nodo = $('sTribunal');
			var valor = instancia+"@@"+circ + "@@" +breve;	
			if($('sTribunal')){
				$('sTribunal').value = instancia+"@@"+circ + "@@" +breve;	
			}else{
				setTimeout(function(){$('sTribunal').value = instancia+"@@"+circ + "@@" +breve;},700);
			}
			//alert(instancia+"@@"+circ + "@@" +breve);
			setTimeout('esNombre()',800);
		}else{//(resp!="")
		}//(resp!="")		
	}
}

function buscaFallos(){	
		var fecha = $('fecha').value;
		var numero = $('numero').value;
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
				$('esFallo').innerHTML = r;
			}else{
				$('esFallo').innerHTML = "";
				alert("\nNo Existen Coincidencias.\n");
			}
		}else{			
			alert("ERROR");
		}
	}
}


function valeModiFal(){
	var fecha = $('fecha').value;
	var numero = $('numero').value;
	var tribunal = $('sTribunal').value;	
	var id_fallo = $('id_fallo').value;
	if(fecha!="" && numero!="" && tribunal!="" && id_fallo!=""){
		var parametros = "funcion=valeModiFal"
		parametros += "&fecha=" + encodeURIComponent(fecha);
		parametros += "&numero=" + encodeURIComponent(numero);
		parametros += "&tribunal=" + encodeURIComponent(tribunal);
		parametros += "&id_fallo=" + encodeURIComponent(id_fallo);
		
		ajax = crearInstancia();	
		if(ajax){
			var url = "../funciones/fallosPI.php";	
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
		var id_fallo = $('id_fallo').value;
		var parametros = "funcion=eliminaFal";		
		parametros += "&id_fallo=" + id_fallo;
		//alert(parametros);	//return;
		ajax = crearInstancia();	
		if(ajax){
			var url = "../funciones/fallosPI.php";
			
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
		//alert(resp); return;
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		if(re=="1"){
			alert("ELIMINACIÓN EXITOSA");	
			$('f1').action="falloDatos.php";
			$('f1').submit();
			
		}else{
			alert("\nERROR: Fallo sin Eliminar.\n");				  
		}		
	}
}

/*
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
	var sumario = $('sumario').value;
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
			$('materia').value = materia;
			$('voces').value = voces;
			$('texto').value = texto;
		}//(voces!="")
	}
}

function modificaSum(){
	var materia = $('materia').value;	
	var voces = $('voces').value;	
	var texto = $('texto').value;
	var sumario = $('sumario').value;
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
	var sumario = $('sumario').value;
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
		$('esSumario').innerHTML = re;		
	}
}
*/

////TESAURO

function busT(){//alert("si"); return;
	var tes = $('tes').value;
	tes = tes.trim();
	if(tes!=""){
		var long = tes.length;
		if(long>1){			
			$('sTe').style.display = "block";
			$('sTe').style.visibility = "visible";
			$('sTe').innerHTML = "...Buscando...";
			//$('tes').blur();
			var parametros = "funcion=busT";
			parametros+= "&voz=" + tes;
			abortarAjax();
			ajax = crearInstancia();	
			if(ajax){
				ajax.abort();
				var url = "../funciones/tesauro.php";	
				ajax.onreadystatechange=eBusT;	
				ajax.open("POST",url,true);			
				ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
				ajax.send(parametros);		
			}else{alert("No se pudo crear la instancia");}	
		}//(long>1)
			
	}else{//(tes!="")
		//$('sTe').style.backgroundColor = "fff";
		cierraT();
	}//(long>1)
			
	return;
}

function eBusT(){
	if(ajax.readyState==4 && ajax.status==200){
		var respuesta = ajax.responseText; 
		$('sTe').style.display = "block";
		$('sTe').innerHTML = respuesta;	
		posi();
	}
}

function posi(){/*
	//var topEsTesauro = $('esTesauro').offsetTop
	var topElTe = $('elTe').offsetTop;
	var top1 = topElTe + 5;
	$('sTe').style.top = top1 + "px";
	var top2 = $('celT').offsetTop; //alert("Top2="+top2);
	$('capaFondo').style.top = (top2 + 20) + "px";
	var heightContenedor = $('contenedor').offsetHeight; 
	$('capaFondo').style.height = heightContenedor + "px";
	var estado = $('sTe').style.display;
	if(estado=="block"){
		$('capaFondo').style.visibility = "visible";
		var ver = "hidden";
	}
	if(estado=="none"){
		$('capaFondo').style.visibility = "hidden";
		var ver = "visible";
	}	
	$('sTe').style.marginRight = "0";
	$('sTe').style.visibility = "visible";
	 
	return;*/
}

function eliT(t){//alert(t)
	//Verifica si no está agregado
	if($(t)){alert("Voz agregada");}
	else{
		//Agrega//
		var dato = '<div id="'+t+'" class="col1">&nbsp;&nbsp;' + t;
		dato+= '&nbsp;&nbsp;<span class="rojo"><a href="#" onclick="noeliT(\''+ t +'\')" />|X|</a></span>';
		dato+= '</div>';
		
		var elTe = $('elTe').innerHTML; //alert(elTe);
		if(elTe=="" || elTe==" " || elTe=="&nbsp;"){$('elTe').innerHTML = dato;
		}else{	
			$('elTe').innerHTML = elTe + dato;
			posi();
		}
	}
}

function noeliT(t){// st=sumario y tabla
	 // Obtenemos el elemento
	 var el = $(t);
	 // Obtenemos el padre de dicho elemento
	 // con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);// remueve la voz
	 posi();
	 var contenido = $('elTe').innerHTML;
	 if(contenido==""){cierraT(); }
}


function elegidosT(){
	var t = "";
	// Obtener el elemento con id "elTe"
	var el = $('elTe');
	if(el.innerHTML !=""){
		// Obtener todos los elementos con tag div que hayan
		var divs= el.getElementsByTagName('div');		
		// Recorrer el array de elementos para tomar el valor de cada uno
		for (var i=0; i<divs.length; i++) {
			 var contenido = divs[i].innerHTML;
			 var v_ts = contenido.split("&nbsp;&nbsp;");
			 var ts = v_ts[1];
			 if(t==""){t = ts;				 
			 }else{t+= "-" + ts; }
		}//alert(t);
	}//(el.innerHTML !="")
	return t;
}

function cierraT(){	
	//$('capaFondo').style.visibility = "hidden";
	$('sTe').innerHTML = "";
	$('sTe').style.visibility = "hidden";
	$('sTe').style.display="none";
	//$('tabla').style.visibility = "visible";
	
	var contenido = $('elTe').innerHTML;
	if(contenido==""){$('elTe').innerHTML = "&nbsp;"; }
	$('tes').value = "";
	$('tes').focus();
	return;	
}
