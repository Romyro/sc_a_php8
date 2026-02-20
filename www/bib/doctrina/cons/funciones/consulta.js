
function rebuscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial){
	//alert(busqueda);
//	alert(formato);
//	alert(forma);
//	alert(dato);
//	alert(aaaa); 
//	alert(titulo);
//	alert(apellido);
//	alert("reb editorial: " + editorial); //return;
	limpiar();
	$('sBusqueda').value = busqueda;
	
	$('sUbica').value = formato;
	$('sForma').value = forma;
	$('dato').value = dato;
	$('sA').value = aaaa;
	$('tit').value = titulo;
	$('ape').value = apellido;
	//$('editorial').value = editorial;
	cambiaBusqueda('');
	// PARCHE busqueda bases uni_webU y uni_webT 
	//if(dato < 1000000){ } 
	//Fin Parche
	buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial);
}


function buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial){
	//alert(busqueda);
//	alert(formato);
//	alert(forma);
//	alert(dato);
//	alert(aaaa); 
//	alert(titulo);
//	alert(apellido);
//	alert("editorial: " + editorial); //return;
	$('esRespuesta').innerHTML = "Buscando...."
	var parametros = "funcion=buscar";
	parametros+= "&busqueda=" + encodeURIComponent(busqueda);
	parametros+= "&formato=" + encodeURIComponent(formato);	
	parametros+= "&forma=" + encodeURIComponent(forma);	
	parametros+= "&dato=" + encodeURIComponent(dato);
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	parametros+= "&titu=" + encodeURIComponent(titulo);
	parametros+= "&apel=" + encodeURIComponent(apellido);
	parametros+= "&edit=" + encodeURIComponent(editorial);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consulta.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			var r = resp.split("@@");	
			preparaCookie(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial,r[1]);	
			
			$('esRespuesta').innerHTML = r[0]; 
			//if(!editorial){var editorial=""; }
				
			//preparaCookie(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial,r[1]);		// consulta_ini.js	
			
			
	
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}


/*	
function armaSeleccion(inventario,pag,estado){	

	var destino = $('sonSeleccionados');
	var canSel = 0;
	
	var ids= "s" + inventario; // ids = id seleccion
	var idsp = "" // en caso que llame a una página	
	if(pag > 0){idsp = ids + "_" + pag; }
		
	var unidad = ""; 
	var pagina = "";
	

	if(estado == true){			
		if(!$(ids)){
			unidad = "";
			var txt = inventario;
			var divS = document.createElement("div");
			divS.setAttribute('id',ids);
			divS.setAttribute('class',"selu");
			
			
			
			var titu = "t" + inventario;
			if($(titu) && $(titu).innerHTML != "" ){
				var t = document.createTextNode($(titu).innerHTML);
				divS.appendChild(t); 
				//txt+= " | " + $(titu).innerHTML; 
			}
						
			var aut = "au" + inventario;
			if($(aut) && $(aut).innerText != "" ){
				var br = document.createElement("br")
				divS.appendChild(br);
				var t = document.createTextNode($(aut).innerText);
				divS.appendChild(t);
				//txt+= " | Autor : " + $(aut).innerText; 
			}
			
			var br = document.createElement("br")
			divS.appendChild(br);
			var span = document.createElement("span");
			span.setAttribute('class',"etiU");
			var t = document.createTextNode("Inv.: ");
			span.appendChild(t);	
			divS.appendChild(span);
			var t = document.createTextNode(inventario);
			divS.appendChild(t);			
			
			var ubi = "ubi" + inventario
			if($(ubi) && $(ubi).innerText != "" ){				
				var span = document.createElement("span");
				span.setAttribute('class',"etiU");
				var t = document.createTextNode(" - Ubi.: ");
				span.appendChild(t);	
				divS.appendChild(span);				
				var t = document.createTextNode($(ubi).innerText);
				divS.appendChild(t);
			}			
			destino.appendChild(divS);	
			unidad = "creada";		
		}else{unidad = "creada"; }
			
		
		if(idsp != ""){
			if(!$(idsp)){
				pagina = "";
				var txt2 = "* pág.: " + pag;
				var divP = document.createElement("div");
				divP.setAttribute('id',idsp);
				var titema = "tt" + inventario;
				if($(titema) && $(titema).innerHTML != "" ){txt2+= " - " + $(titema).innerHTML; } 				
				var auttema = "autT" + inventario;
				if($(auttema) && $(auttema).innerText != "" ){txt2+= " - " + $(auttema).innerText; }				
				var t = document.createTextNode(txt2);
				divP.appendChild(t);
				pagina = "creada";	
			}else{pagina = "creada";	}
			
			if(unidad=="creada"){
				if(pagina == "creada"){$(ids).appendChild(divP); }
			}
		}
	} // estado == true
	
	
	if(estado == false){
		if(idsp != ""){
			if($(idsp)){$(idsp).parentNode.removeChild($(idsp)); }
		}else{//idsp != ""
			if($(ids)){$(ids).parentNode.removeChild($(ids));}
		}//idsp != ""
	} // estado == false
	
	var U = destino.getElementsByTagName("div");
	
	for(var i = 0; i < U.length; i++){
		if(U[i].getAttribute("class") == "selu"){canSel++; }
	}
	
	
	var imagen = $("imgSel"); 
	
	$('canSeleccionados').innerHTML = canSel;
	
	//if(canSel > 0){
//		$('bot_selecciona').disabled = true;
//		imagen.src = "../../images/seleccion.png";
//		
//		//$('esSeleccion').style.display = "block"; 
//	}else{
//		$('bot_selecciona').disabled = false;
//		imagen.src = "../../images/seleccion2.png";
//		//$('esSeleccion').style.display = "none";
//	}
	return;
}*/


/*
function eligeUnidad(o){
	var sel = $(o.id).checked; //alert(sel);	
	var inventario = (o.id).slice(1,(o.id).length);	
	var i = 0;
	var u = "u" + inventario;
	var Inp = $(u).getElementsByTagName("input");
	for(i=0; i < Inp.length; i++){
		if(Inp[i].type == 'checkbox'){Inp[i].checked = sel; }		
	}	
	armaSeleccion(inventario,'',sel);
	return;	
}

*/
/*function eligeTema(o){	
	var sel = $(o.id).checked; //alert(sel);	
	var ut =  o.id; // ut = unidad temapág
	
	var UT = ut.split("_");
	var pag = UT[1];
	var inventario = UT[0].slice(1,UT[0].length);
		 
	var u = "u" + inventario;
	var Inp = $(u).getElementsByTagName("input");
	
	var padre = "c" + inventario;
	
	if(Inp.length==2){$(padre).checked = sel; }
	
	if(Inp.length > 2){
		var si = 0;
		var i = 0;
		for(i=0; i < Inp.length; i++){
			if(Inp[i].type == 'checkbox'){
				if(Inp[i].className  == 'chkT ' + inventario){
					if(Inp[i].checked == true){si++; }
				}
			}	
		} // for
				
		if(si == 0){$(padre).checked = false; }
		if(si > 0){$(padre).checked = true; }		
	} // if
	
 	armaSeleccion(inventario,pag,sel);
	return;	
}
*/

function verDupli(t,inv,rel){
	alert("funcion: verDupli DESHABILITADA");
/*	
	var destino = "du_" + inv;
	$(destino).innerHTML = inv + " " + rel;	
	
	var accion = "verDu";
	var parametros = "funcion=verDupli";
	parametros+= "&inv=" + encodeURIComponent(inv);	
	parametros+= "&rel=" + encodeURIComponent(rel);	
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$(destino).innerHTML = resp;
			
			t.classList.toggle("active");
			var content = $(destino);
    		if(content.style.maxHeight){content.style.maxHeight = null; } 
     		else{content.style.maxHeight = content.scrollHeight + "px"; } 	
			
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
	*/

}




function esTemario(t,inventario){
	alert("funcion: esTemario DESHABILITADA");
/*	
	var accion = "sonTemas";
	var parametros = "funcion=verTemario";
	parametros+= "&inventario=" + encodeURIComponent(inventario);	
	parametros+= "&accion=" + encodeURIComponent(accion);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			var id = "t_" + inventario; //alert(id);return;
			$(id).innerHTML = resp;
			
			t.classList.toggle("active");
			var content = t.nextElementSibling; // alert(content); return;
			var content = $(id);
    		if(content.style.maxHeight){content.style.maxHeight = null; } 
     		else{content.style.maxHeight = content.scrollHeight + "px"; } 
	
			
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
*/

}

function elEstado(t,idC,idP){
	alert("funcion: elEstado DESHABILITADA");
/*	
	var accion = "verC";
	var parametros = "funcion=verCliente";
	parametros+= "&idC=" + encodeURIComponent(idC);	
	parametros+= "&accion=" + encodeURIComponent(accion);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$(idP).innerHTML = resp;
			
			t.classList.toggle("active");
			var content = t.nextElementSibling; // alert(content); return;
			var content = $(idP);
    		if(content.style.maxHeight){content.style.maxHeight = null; } 
     		else{content.style.maxHeight = content.scrollHeight + "px"; } 
		
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
*/  
}
