
function reclamar(id_prestamo,id_usuario,fecha,origen,metodo){
//	alert(id_prestamo); alert(id_usuario); alert(fecha); alert(metodo); 
	$('esReclamo').style.display = "block"
	if(metodo == "email"){
		$('origen').innerHTML = origen;
		reclamos(id_prestamo,id_usuario,fecha,metodo,"porMail"); 
	}
}


function reclamos(idP,idC,hoy,metodo,accion){
	
	var parametros = "funcion=reclamos";	
	parametros+= "&idP=" + encodeURIComponent(idP);
	parametros+= "&idC=" + encodeURIComponent(idC);	
	parametros+= "&hoy=" + encodeURIComponent(hoy);	
	parametros+= "&metodo=" + encodeURIComponent(metodo);
	//parametros+= "&origen=" + encodeURIComponent(origen);
	parametros+= "&accion=" + encodeURIComponent(accion);
		
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/reclamos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText;
			$('porMail').innerHTML = resp;
			
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
		
}


function noMail(inventario,idP){			
	/*var inv_idP = inventario + "_" + idP;
	var u = $(inv_idP);
	u.parentNode.removeChild(u);
	var U = $('porMail').getElementsByClassName("inv_idP");	
	var cU = U.length;*/
	//alert(cU);
	//var iinv = "i" + inventario;
	var u = $(inventario);
	//u.remove();
	//var padre = u.parentElement; alert(padre.id); return;
	u.parentNode.removeChild(u);
	var U = $('porMail').getElementsByClassName("unidad");	
	var cU = U.length;
	$('cantRe').innerHTML = cU;
	if(cU == 0){
		borraHijos($('msgtxt'));
		$('msgtxt').innerHTML = '&nbsp;';
		$('b_armaMail').disabled = true;
	}
}


function armarMail(idC){
	
	$("b_armaMail").disabled = true;	
	var origen = $('origen').innerHTML;
	var u = $('porMail').getElementsByClassName("inv_idP");
	var inv_idP = "";
	var apenomC = "";
	var destinatario = "";
	var cuerpo = "";	
	for(var i=0; i < u.length; i++){
		var id = "";
		id = u[i].id;
		if(id && id != ""){
			if(inv_idP == ""){inv_idP = id; }
			else{inv_idP+= "#" + id; } 
		}
	}
	//alert(inv_idP); 
	if($('apenomC')){apenomC = $('apenomC').innerHTML; } //alert(apenomC);
	if($('destinatario')){destinatario = $('destinatario').value; alert(destinatario); }	
	if(destinatario == "0"){
		alert("\nSeleccionar Email\n");
		$('destinatario').focus();
		return;
	}
	//if($('cuerpomsg')){cuerpo = $('cuerpomsg').innerHTML; } 
	var msg = $('cuerpomsg').innerHTML;
	var U = $('porMail').getElementsByClassName("unidad");
	//alert(U.length); return;
	var i = 0;
	for (i=0; i < U.length; i++){
		var P = U[i].getElementsByTagName("P");
		for(var j=0; j < P.length; j++){
			cuerpo+= '<p>' + P[j].innerHTML + '</p>';
		}
	}
	
	//alert(i);
	//var P = $('porMail').getElementsByTagName("P");
	
	//for(var i=0; i < P.length; i++){
	//	cuerpo+= '<p>' + P[i].innerHTML + '</p>';
	//}
	//$('porMail').innerHTML = cuerpo;
	//return;
	
	var parametros = "funcion=armarMail";
	parametros+= "&idC=" + encodeURIComponent(idC);	
	parametros+= "&inv_idP=" + encodeURIComponent(inv_idP);		
	parametros+= "&apenomC=" + encodeURIComponent(apenomC);
	parametros+= "&destinatario=" + encodeURIComponent(destinatario);
	parametros+= "&cuerpo=" + encodeURIComponent(cuerpo);
	parametros+= "&canU=" + encodeURIComponent(i);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/reclamos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText.trim(); // $enviado."@@".$canEnviado."@@".$ipe
			var r = resp.split("@@");
			if(r[0] != 1){var msg = "ERROR al enviar el email"; alert(r[0]); }
			if(r[0] == 1){
				//alert(r[2]); return;
				var A = r[2].split("#");
				for(var i = 0; i < A.length; i++){
					var B = A[i].split("_");
					var id = B[0] + "_" + B[1]; //alert(id); 
					if(B[2]==1){$(id).innerHTML = '<div class="der"><i class="fas fa-check-square"></i></div>'; }
					else if(B[2]==0){$(id).innerHTML = '<div class="der"><i class="fas fa-exclamation-triangle"></i></div>'; }					
				}
				
				if(origen == 'porVto'){porVto(); }
				if(origen == 'prestados'){busquedas(idC,'','','','','','','eligeC'); }
				if(origen == 'prestadosAll'){verificaFechas("","",origen); }
				
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
	
}


function cancelaMail(){
	borraHijos($('porMail'));
	$('origen').innerHTML = "";
	cierraModal();
}


function busquedassss(idC,apellido,inventario,fini,ffin,campo,orden,accion){
	//alert(accion); //return;
	//if(accion == "listaApe"){$('esRespuesta').innerHTML = "Buscando...." }
	
	borraHijos($('respuesta03'));
	borraHijos($('respuesta02'));
	borraHijos($('respuesta01'));
		
	var textNode = document.createTextNode("Espere...");
	
	var loader = document.createElement("DIV");
	loader.setAttribute("class", "loader");
	
	var div = document.createElement("DIV");
	div.setAttribute("class", "espere");
	
	div.appendChild(loader);
	div.appendChild(textNode);
	
	if(accion == "veHoy"){$('respuesta03').appendChild(div); }	
	if(accion == "prestadosAll"){$('respuesta02').appendChild(div); }			
	if(accion == "listaApeCan" || accion == "eligeC"){$('respuesta01').appendChild(div);}
	
	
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
			
			if(accion == "veHoy"){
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
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}




