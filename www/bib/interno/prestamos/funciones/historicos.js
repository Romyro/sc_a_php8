function busquedas(idC,apellido,inventario,fini,ffin,campo,orden,accion){
	
	borraHijos($('respuesta01'));
	borraHijos($('respuesta02'));
	borraHijos($('respuesta03'));
	borraHijos($('respuesta04'));
	borraHijos($('respuesta05'));		

	var div = document.createElement("DIV");
	div.setAttribute("class", "espere");
	
	var loader = document.createElement("DIV");
	loader.setAttribute("class", "loader");
	var textNode = document.createTextNode("Espere...");
	
	div.appendChild(loader);
	div.appendChild(textNode);

	
	if(accion == "listaApeCan" || accion == "eligeC"){$('respuesta01').appendChild(div);}
	if(accion == "prestadosAll"){$('respuesta02').appendChild(div); }
	if(accion == "veHoy"){$('respuesta03').appendChild(div); }		
	if(accion == "porTodo"){$('respuesta04').appendChild(div);}		
	if(accion == "listaApellidosH" || accion == "clienteH"){$('respuesta05').appendChild(div);}	

	var parametros = "funcion=busquedas";
	parametros+= "&idC=" + encodeURIComponent(idC);	
	parametros+= "&apellido=" + encodeURIComponent(apellido);
	parametros+= "&inventario=" + encodeURIComponent(inventario);
	parametros+= "&fini=" + encodeURIComponent(fini);
	parametros+= "&ffin=" + encodeURIComponent(ffin);	
	parametros+= "&campo=" + encodeURIComponent(campo);
	parametros+= "&orden=" + encodeURIComponent(orden);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/movimientos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			
			if(accion == "veHoy" || accion == "porVto"){
				borraHijos($('respuesta03'));
				$('respuesta03').innerHTML = resp; 
			}
			
			if(accion == "prestadosAll"){				
				borraHijos($('respuesta02'));
				$('respuesta02').innerHTML = resp; 
			}
			
			if(accion == "listaApeCan" || accion == "eligeC"){
				borraHijos($('respuesta01'));
				$('respuesta01').innerHTML = resp;
			}
			
			if(accion == "porTodo"){
				borraHijos($('respuesta04'));				
				$('respuesta04').innerHTML = resp;
			}
			
			if(accion == "listaApellidosH" || accion == "clienteH" || accion == "buscaInvH"){				
				borraHijos($('respuesta05'));				
				$('respuesta05').innerHTML = resp;
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}


function eligeCH(idC){
	var accion = "clienteH";	
	var campo = "fecp";
	var orden = "DESC";
	busquedas(idC,'','','','',campo,orden,accion)
}
/*

function eligeUni(o,inv,ubi,tit,aut,tom,rev){
	
	var id = "u" + inv;
	if($(id)){
		o.innerHTML = "Seleccionado";
		o.disabled = true;
		return;
	}
	
	var u = '';
	if(ubi > 0){u = ubi; }
	if(ubi.toUpperCase() == "R"){u = "Sala"; }	
	
	//var des = document.createTextNode(d);
	
	//var d = document.createTextNode(tit);
	
	var d = tit;
	if(aut!=""){d+= ' - Autor: ' + aut; }
	if(tom!=""){d+= ' - Tomo: ' + tom; }
	if(rev!=""){d+= ' - Rev.: ' + rev; }
	
	var des = document.createTextNode(d);
	
	var id = "u" + inv;
	var div = document.createElement("DIV");	
	div.setAttribute("id", id);
	div.setAttribute("class", "unidad row");
	
	var divi = document.createElement("DIV");
	divi.setAttribute("class", "c10 cen");
	var t = document.createTextNode(inv);
	divi.appendChild(t);
	div.appendChild(divi)
	
	var divu = document.createElement("DIV");
	divu.setAttribute("class", "c10 cen");
	var t = document.createTextNode(u);
	divu.appendChild(t);
	div.appendChild(divu)
	
	var divt = document.createElement("DIV");
	divt.setAttribute("class", "c65");
	var t = document.createTextNode(d);
	divt.appendChild(t);
	div.appendChild(divt)
	       
	var divd = document.createElement("DIV");
	divd.setAttribute("class", "c10 cen");	
	var p = document.createElement("P");
	var id = "di" + inv;
	p.setAttribute("id", id);
	p.setAttribute("class", "dias");
	p.setAttribute("contentEditable", "true");
	var t = document.createTextNode("5");
	p.appendChild(t);
	divd.appendChild(p);	
	div.appendChild(divd) 
	
	var divx = document.createElement("DIV");
	divx.setAttribute("class", "c05 cen");	
	
	var button = document.createElement("BUTTON");	
	button.setAttribute("class", "noU");	
	//button.setAttribute('id', '"b" + inv');	
	button.id = "b" + inv;
	button.onclick = function(){noeligeUn(inv); }
	
	var ii = document.createElement("i");
	ii.setAttribute("class","fas fa-window-close");  
	button.appendChild(ii);
	divx.appendChild(button)
	div.appendChild(divx);
	
	  
	$('llevaUn').appendChild(div);
	o.innerHTML = "Seleccionado";
	o.disabled = true;
	
}


function noeligeUn(inv){	
	var n = "u" + inv;
	$(n).parentNode.removeChild($(n));	
	
	var id ="s" + inv;
	if($(id)){
		$(id).innerHTML = "Seleccionar";
		$(id).disabled = false; 
	}
	return;	
}


function eligeC(idC){
	var accion = "eligeC";
	buscar(idC,"","","",accion);
}

function noEligeC(idC){
	//var id = "c" + idC;
	//$(id).parentNode.removeChild($(id));	
	
	borraHijos($('esUsuario'));
}

function validarPr(){
	var accion = "altaP";
	var usuario = "";
	var msg = "";
	var idC = "";
	var Invs = ""; // cadena de número de inventario /s
	var fecha = $('fecha').value;
	
	var F = fecha.split("/");
	var fec = new Date(Number(F[2]), Number(F[1]) - 1, Number(F[0]));
	var hoy = new Date();
	hoy = Date.now();
	if(fec > hoy){
		alert("\nError: Fecha Inválida!\nPosterior a la fecha actual.\n");
		return false;
	}
	
	
	if($('idC')){
		idC = $('idC').innerHTML;
		if(idC == ""){alert("Error: validarPr, idC"); return; }
	}else{
		msg = "\nERROR: Seleccionar Usuario.\n";
		alert(msg);
		$('apellido').focus();
		return;
	}
	
	var unidades = "";
	if($('llevaUn').hasChildNodes()){
		unidades = document.getElementsByClassName("unidad")
		var i = 0;
		for(i=0; i < unidades.length; i++) {
			var ui = "";	
			var inventario = "";
			ui = unidades[i].id;
			inventario = ui.slice(1,ui.lenght);
			
			var idpd = "di" + inventario;		
			var dias = "";
			
			if($(idpd)){dias = $(idpd).innerHTML; }
			
			if(Invs == ""){Invs+= inventario + '_' + dias; }
			else{Invs+= "#" + inventario + '_' + dias;}	
		} // for
				
	}else{
		msg = "\nERROR: Seleccionar Unidades.\n";
		alert(msg);
		return;
	}
	//alert(Invs);
	abmPr(fecha,idC,Invs,accion);
	
}


function abmPr(fecha,idC,Invs,accion){
	
	$('b_presta').disabled = true;
	
	var parametros = "funcion=abmPr";		
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&idC=" + encodeURIComponent(idC);
	parametros+= "&Invs=" + encodeURIComponent(Invs);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/prestamos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			//$('esRespuesta').innerHTML = resp;
		
			
			if(accion == "altaP"){
				
				$('b_boleta').disabled = false;
				var r = resp.split("#");
				var i = 0;
				for(i=0; i < r.length; i++){
					var IA =  r[i].split("_"); // IA = inventario alta
					var bi = "b" + IA[0].trim(); // boton inventario
					if($(bi)){
						var ii = document.createElement("i");
						if(IA[1]>1){
							ii.setAttribute("class","fas fa-check"); 
							ii.setAttribute("id",IA[1]);   
						}else{
							ii.setAttribute("class","fas fa-exclamation-triangle"); 
							
						}
						var padre = $(bi).parentNode
						padre.replaceChild(ii, padre.childNodes[0]);
						
						var dias = "di" + 	IA[0]; // texto días
						if($(dias)){$(dias).contentEditable = false; }
					} // $(bi)						
							
				} // for
				
			} // accion == "altaP"
					

			
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}


function limpiarTodo(){
	
	esHoy(); 
	$('b_presta').disabled = false;	
	$('b_boleta').disabled = true;
	
	$('apellido').value = "";
	$('inventario').value = "";
	$('ubicacion').value = "";
	borraHijos($('esRespuesta'));
	borraHijos($('esUsuario'));
	borraHijos($('llevaUn'));
	$('apellido').focus();
	return;
}


function validarIm(){
	
	var url = '/sij/doctrina/prestamos/boleta.php';
	var accion = "boleta";
	var idsP = "";
	var idC = "";
	
	var idC = $("idC").innerHTML;
	
	var I = $('llevaUn').getElementsByTagName("I");
	for(var i = 0; i < I.length; i++){
		if(I[i].className == "fas fa-check" && I[i].id > 0 ){			 
			if(idsP==""){idsP = I[i].id; }
			else{idsP+= "," + I[i].id; }
		}		
	}
	
	if(idsP!="" && idC > 0){
		url+= '?idsP=' + idsP;
		url+= '&idC=' + idC;
		//url+= '&accion=' + accion;
		var nombre = "BOLETA";
		var ventana = window.open(url,nombre);
		ventana.focus();
	}	
}
*/