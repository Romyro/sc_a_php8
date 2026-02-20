// JavaScript Document
//  EVENTOS DE window load
if(window.addEventListener){
	window.addEventListener("load", armaAa); 
	window.addEventListener("load", cambiaBusqueda); 
	/*window.addEventListener("load", armaEditorial); */
}else if(window.attachEvent){
	window.attachEvent("onload", armaAa); 
	window.attachEvent("onload", cambiaBusqueda); 
	/*window.attachEvent("onload", armaEditorial); */
}

// EVENTOS de teclas para ingresar datos 
/*if($('dato').addEventListener){
	$('dato').addEventListener("keyup",function(){
	//	var evento = window.event || event; //alert(evento);
	//	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	//	if(tecla==13){alert("yo"); }
	alert($('dato').value)
	});	
	$('caratula').addEventListener("keyup",function(){$('caratula').style.backgroundColor = "#FFFFFF"; });
	$('titulo').addEventListener("keyup",function(){$('titulo').style.backgroundColor = "#FFFFFF"; });
	$('autor').addEventListener("keyup",function(){$('autor').style.backgroundColor = "#FFFFFF"; });
	$('www').addEventListener("keyup",function(){$('www').style.backgroundColor = "#FFFFFF"; });
	$('otT').addEventListener("keyup",function(){$('otT').style.backgroundColor = "#FFFFFF"; });
}else if($('dato').attachEvent){
//	$('expte').attachEvent("onkeyup",function(){$('expte').style.backgroundColor = "#FFFFFF"; });
	$('caratula').attachEvent("onkeyup",function(){$('caratula').style.backgroundColor = "#FFFFFF"; });
	$('titulo').attachEvent("onkeyup",function(){$('titulo').style.backgroundColor = "#FFFFFF"; });
	$('autor').attachEvent("onkeyup",function(){$('autor').style.backgroundColor = "#FFFFFF"; });
	$('www').attachEvent("onkeyup",function(){$('www').style.backgroundColor = "#FFFFFF"; });
	$('otT').attachEvent("onkeyup",function(){$('otT').style.backgroundColor = "#FFFFFF"; });
}

/*
// EVENTOS de seleccion
if($('sTrib').addEventListener){
	$('sTrib').addEventListener("change",cambiaTri); 
	$('sTipo').addEventListener("change",cambiaTipo); 
	$('sOrigen').addEventListener("change",cambiaOrigen); 
	$('sSede').addEventListener("change",cambiaSede);
	$('sEditorial').addEventListener("change",cambiaEditorial);

}else if($('sTrib').attachEvent){
	$('sTrib').attachEvent("onchange",cambiaTri); 
	$('sTipo').attachEvent("onchange",cambiaTipo); 
	$('sOrigen').attachEvent("onchange",cambiaOrigen); 
	$('sSede').attachEvent("onchange",cambiaSede); 
	$('sEditorial').attachEvent("onchange",cambiaEditorial); 

}


// EVENTOS de teclado - click
if($('esCargar').addEventListener){
	$('esCargar').addEventListener("click",esSeleccion);
	$('esModificar').addEventListener("click",esSeleccion);
	$('esEliminar').addEventListener("click",esSeleccion);
	$('esConsultar').addEventListener("click",esSeleccion);
	$('esVer').addEventListener("click",esSeleccion);
	$('esListar').addEventListener("click",esSeleccion);
	$('esFiltrar').addEventListener("click",esSeleccion);
	$('b_limpiar').addEventListener("click",borraFomulario);
	$('b_correo').addEventListener("click",vaEmail);
	$('b_buscarJ').addEventListener("click",validarJ);
	
}else if($('esCargar').attachEvent){
	$('esCargar').attachEvent("onclick",esSeleccion); 
	$('esModificar').attachEvent("onclick",esSeleccion); 
	$('esEliminar').attachEvent("onclick",esSeleccion); 
	$('esConsultar').attachEvent("onclick",esSeleccion);  
	$('esVer').attachEvent("onclick",esSeleccion);  
	$('esListar').attachEvent("onclick",esSeleccion);   
	$('esFiltrar').attachEvent("onclick",esSeleccion); 
	$('b_limpiar').attachEvent("onclick",borraFomulario); 
	$('b_correo').attachEvent("onclick",vaEmail); 
	$('b_buscarJ').attachEvent("onclick",validarJ); 
	
}


*/


function armaAa(){	
	var hoy = new Date();
	var aa = hoy.getFullYear();
	for(var i=aa; i>1935; i--){
		var x = document.createElement("OPTION");
		x.setAttribute("value", i);
		var t = document.createTextNode(i);
		x.appendChild(t);
		document.getElementById("sA").appendChild(x);
	}
	return;
}

function cambiaBusqueda(event){
	var busqueda = $('sBusqueda').value;
	var valor = "no";
	var inhabil = false;
	
	switch (busqueda) {
	  case "todo": valor = "igual"; inhabil = true; break;
	  case "bibli": valor = "igual"; inhabil = true; break;
	  case "sala": valor = "igual"; inhabil = true; break;
	  case "autor": valor = "no"; inhabil = false; break;
	  case "titulo": valor = "no"; inhabil = false; break;
	  case "inventario": valor = "igual"; inhabil = true; break;
	  case "ubicacion": valor = "igual"; inhabil = true; break; 
	}//switch
	
	if(busqueda=="todo" || busqueda=="sala" || busqueda=="bibli"){
		$('dato').value = "";
		$('uno').style.display = "none";
		$('dos').style.display = "block";
	}else{
		$('ape').value = "";
		$('tit').value = "";		
		$('uno').style.display = "block";
		$('dos').style.display = "none";
	}
	
	if(busqueda=="inventario" || busqueda == "ubicacion"){
		var dato = $('dato').value.trim();
		if(isNaN(dato)==true){$('dato').value = ""; }
		$('sA').value = '0';
		$('sA').disabled = true;		
	}else{
		$('sA').disabled = false;			
	}
	
	$('sForma').value = valor;
	$('sForma').disabled = inhabil;	
	$('dato').focus();

}



/*

function borraFomulario(elEvento){
	var p = $('sonDatos');
	var A = p.getElementsByTagName("textarea");
	var T = p.getElementsByTagName("input");
	var S = p.getElementsByTagName("select");
	
		
	for(var i=0;i<A.length; i++){A[i].value=""; A[i].style.backgroundColor = "#FFFFFF"; }
		
	for(var i=0; i<T.length; i++){
		if(T[i].type==="text"){T[i].value = ""; T[i].style.backgroundColor = "#FFFFFF"; }
	}
	for(var i=0; i<S.length; i++){
		S[i].style.backgroundColor = "#FFFFFF"; 
		var O = S[i].querySelectorAll("option");
		if(O[0]){S[i].value = O[0].value; }
	}
	cambiaTipo(event);
	cambiaOrigen(event);
	
	document.getElementById('rte1').contentWindow.document.body.innerHTML = "";
	
	$("sSede").style.display = "block";
	
	$("otT").style.display = "none";
	$("esPub").style.display = "none";
	
	$('fecha').value = proximoB("Vie");

}



function esSeleccion(elEvento){

	borraFomulario(elEvento);
	borraHijos($('esRespuesta'));	
	$('b_correo').style.display = "none"; 
	
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = origen.id;
	var boton = $('b_hacer');
	
	$('sonDatos').style.display = "block";		
	if($('dFec')){$('dFec').style.display = "block";		}
	if($('dDat')){$('dDat').style.display = "block";	}	
	if($('dBot')){$('dBot').style.display = "block";	}
	
	document.getElementById('rte1').contentWindow.document.body.innerHTML = "";
	
	switch (id) {
		case "esCargar": 
			boton.innerHTML = "Grabar";					
			eval('boton.onclick= function(){validar("a","")}');

		break;
		case "esModificar":
			$('dDat').style.display = "none";	
			var fecha = $('fecha').value;
			boton.innerHTML = "Buscar";	
			eval('boton.onclick = function(){buscar("paraEditar","",fecha,"","","","","","","","","","","","")}');
		break;
		case "esVer":
			$('dDat').style.display = "none";	
			var fecha = $('fecha').value;
			boton.innerHTML = "Buscar Boletín";	
			eval('boton.onclick = function(){buscar("paraVer","",fecha,"","","","","","","","","","","","")}');
			$('b_correo').style.display = "inline-block"; 
		break;
	  case "esEliminar":		
			$('dDat').style.display = "none";	
			var fecha = $('fecha').value;
			boton.innerHTML = "Buscar";	
			eval('boton.onclick = function(){buscar("paraBorrar","",fecha,"","","","","","","","","","","","")}');
		break;
	  case "esConsultar":		
			$('dDat').style.display = "none";	
			boton.innerHTML =  "ll";
			$('fecha').value = "";
		break;
	  case "esListar":		
			$('sonDatos').style.display = "none";
			listarB("fecha","ASC");
		break;
	  case "esFiltrar":
	  
	  	break;
	}//switch
	
}


function cambiaOrigen(elEvento){
	var o = $('sOrigen').value;
	var M = document.querySelectorAll("div.mza");
	var O = document.querySelectorAll("div.otro");
	
	if(o==="M"){
		for(var i=0; i<M.length; i++){M[i].style.display = "block"; }
		for(var i=0; i<O.length; i++){O[i].style.display = "none"; }		
	}
	if(o==="OT"){
		for(var i=0; i<M.length; i++){M[i].style.display = "none"; }
		for(var i=0; i<O.length; i++){O[i].style.display = "block"; }		
	}
	
}


function ocultaOt(elEvento){
	var O = document.querySelectorAll("div.otro");
	for(var i=0; i<O.length; i++){O[i].style.display = "none"; }
}


function ocultaD(elEvento){
	var D = document.querySelectorAll("div.doctrina");
	for(var i=0; i<D.length; i++){D[i].style.display = "none"; }
}


function cambiaTipo(elEvento){
	var t =  $('sTipo').value;
	var F = document.querySelectorAll("div.fallo");
	var D = document.querySelectorAll("div.doctrina");

	if(t==="F"){
		for(var i=0; i<F.length; i++){F[i].style.display = "block"; }
		for(var i=0; i<D.length; i++){D[i].style.display = "none"; 	}
	}

	if(t==="D"){
		for(var i=0; i<D.length; i++){D[i].style.display = "block"; }
		for(var i=0; i<F.length; i++){F[i].style.display = "none"; 	}
	}

}

function ordenAsc(campo){	
	listarB(campo,"ASC"); // funciones\mendoza.js
}

function ordenDesc(campo){
	listarB(campo,"DESC");
}



function cambiaTri(elEvento){
	var t = $('sTrib').value;
	$('sTrib').style.backgroundColor = "#FFFFFF";
	borraHijos($('sSede'));
	$("otT").value = "";
	//alert(t);
	if(t=="SC"){for(var j=0; j<SC.length; j++){armaSede(j,SC); } }
	if(t=="CC"){for(var j=0; j<6; j++){armaSede(j,Feme); } }
	if(t=="CF"){for(var j=1; j<2; j++){armaSede(j,Feme); } }
	if(t=="CT"){for(var j=0; j<8; j++){armaSede(j,Feme); } }
	if(t=="TP"){for(var j=0; j<3; j++){armaSede(j,Masc); } }
	if(t=="GC"){for(var j=0; j<5; j++){armaSede(j,Masc); } }
	if(t=="GP"){for(var j=0; j<2; j++){armaSede(j,Masc); } }
	if(t=="GT"){/*for(var j=0; j<1; j++){armaSede(j,Masc); } }
	if(t=="JT"){for(var j=0; j<4; j++){armaSede(j,Masc); } }
	if(t=="JC"){armaSede(25,"");  }
	if(t=="JP"){armaSede(9,"");  }
	if(t=="JF"){armaSede(8,"");  }
	if(t=="OT"){
		$("sSede").style.display = "none";
		$("otT").style.display = "block";
		$("otT").focus();
		return;
	}else{
		$("sSede").style.display = "block";
		$("otT").style.display = "none";
		
	}
	
	var x = document.createElement("OPTION");
	x.setAttribute("value", "FE");
	var t = document.createTextNode("Feria Enero");
	x.appendChild(t);
	document.getElementById("sSede").appendChild(x);
	
	var x = document.createElement("OPTION");
	x.setAttribute("value", "FJ");
	var t = document.createTextNode("Feria Julio");
	x.appendChild(t);
	document.getElementById("sSede").appendChild(x);
	
	
}


function cambiaSede(elEvento){
	$('sSede').style.backgroundColor = "#FFFFFF";
}


function armaSede(i,V){
	if(V!=""){
		var v = V[i].split("|");
		var x = document.createElement("OPTION");
		x.setAttribute("value", v[0]);
		var t = document.createTextNode(v[1]);
		x.appendChild(t);
		document.getElementById("sSede").appendChild(x);
	}
	else{
		for(var k=0; k<i; k++){
			var x = document.createElement("OPTION");
			var aux = k.toString();		
			x.setAttribute("value", aux);
			if(k==0){var t = document.createTextNode("Seleccionar"); }
			else{var t = document.createTextNode(aux); }
			x.appendChild(t);
			document.getElementById("sSede").appendChild(x);		
		}
	}
	
		
}


function armaEditorial(){
	
	for(var i=0; i<Editorial.length; i++){
		var E = Editorial[i].split(":");
		var x = document.createElement("OPTION");
		x.setAttribute("value", E[0]);
		var t = document.createTextNode(E[0]);
		x.appendChild(t);
		document.getElementById("sEditorial").appendChild(x);
	
	}
	
}


function cambiaEditorial(){
	var e = $("sEditorial").value;
	if(e=="0"){$("esPub").style.display = "none"; }
	else{
		$("esPub").style.display = "block"; 
		$("cita").focus();
	}
	
}

function proximoB(d){
	var D = new Array(); //día de la semana de Dom = 0 a Sáb = 6
	D = ["Dom", "Lun", "Mar", "Mie", "Jue", "Vie", "Sab"];
	
	var hoy = new Date();
	
	var sale = D.indexOf(d);
	var falta = sale - hoy.getDay(); //alert(falta);
	
	var prox = new Date();
	prox.setDate(hoy.getDate() + falta); //	alert(prox)
	
	var dd = prox.getDate();
	if(dd < 10 && dd > 0){dd = "0" + dd; }
	var mm = prox.getMonth() + 1;
	if(mm < 10 && mm > 0){mm = "0" + mm; } 
	var aa = prox.getFullYear();
	
	return  dd + "/" + mm + "/" + aa;
}


//parche();

function parche(){
	var parametros = "funcion=parche";
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/parche.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('esRespuesta').innerHTML = resp; return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}
*/
