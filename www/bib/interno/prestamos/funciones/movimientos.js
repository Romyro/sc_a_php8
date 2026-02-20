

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

	if(accion == "porTodo"){$('respuesta04').appendChild(div);}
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

function eligeC(idC){
	var accion = "eligeC";
	busquedas(idC,"","","","","","",accion);
}


function eligeCH(idC){ // Hitórico
	var accion = "clienteH";	
	var campo = "fecp";
	var orden = "DESC";
	busquedas(idC,'','','','',campo,orden,accion)
}

function verificaFechas(campo,orden,accion){	
	var h = new Date(); // h = hoy
	var hoy = new Date(h.getFullYear(), h.getMonth(), h.getDate()); 
	
	var di = $('ddI').value; 
	var mi = $('mmI').value;
	var ai = $('aaI').value;  
	var ini = new Date(ai,mi,di);
	
	var df = $('ddF').value;
	var mf = $('mmF').value;
	var af = $('aaF').value;
	var fin = new Date(af,mf,df);
	
	var msg = "\nERROR:\n";	
	
	if(ini > hoy || fin > hoy || ini > fin){	
		  if(ini > hoy){
			  msg+= "\nFecha Desde Incorrecta\n";
			  $('ddI').value = h.getDate();
			  $('mmI').value = h.getMonth();
			  $('aaI').value = h.getFullYear();			  
			 // $('fecIni').innerHTML = esHoy;
		  }	
		  if(fin > hoy){
			  msg+= "\nFecha Hasta Incorrecta\n";
			  $('ddF').value = h.getDate();
			  $('mmF').value = h.getMonth();
			  $('aaF').value = h.getFullYear();				  
			//  $('fecFin').innerHTML = esHoy;
		  }	
		  if(ini > fin){
			  msg+= "\nFecha Desde Mayor a Hasta\n";
			  $('ddI').value = h.getDate();
			  $('mmI').value = h.getMonth();
			  $('aaI').value = h.getFullYear();	
			  $('ddF').value = h.getDate();
			  $('mmF').value = h.getMonth();
			  $('aaF').value = h.getFullYear();	
		  }	//		  
		  alert(msg); return;
	} // ini > hoy || fin > hoy || ini > fin
	
	var fini = $('fecIni').innerHTML;
	var ffin = $('fecFin').innerHTML;
	busquedas('','','',fini,ffin,campo,orden,accion);	
}


function insertaFechas(destino){
	var h = new Date(); // h = hoy
	var hoy = new Date(h.getFullYear(), h.getMonth(), h.getDate()); 
	
	var di = $('ddI').value; 
	var mi = $('mmI').value;
	var mi_1 = parseInt(mi) + 1; //alert(mi_1); return;
	var ai = $('aaI').value;  
	
	var df = $('ddF').value;
	var mf = $('mmF').value;
	var mf_1 = parseInt(mf) + 1; //alert(mi_1); return;
	var af = $('aaF').value;
	
	var dv = $('ddV').value;
	var mv = $('mmV').value;
	var mv_1 = parseInt(mv) + 1; //alert(mv_1); return;
	var av = $('aaV').value;
		
	var fi="";;	// fecha inicial desde
	if(di<10){fi+= "0";}
	fi+= di + "/";	
	if(mi_1 < 10){fi+= "0";  } 
	fi+= mi_1 + "/" + ai; 
	$('fecIni').innerHTML = fi;
		
	var ff="";	// fecha final hasta
	if(df<10){ff+= "0";}
	ff+= df + "/";	
	if(mf_1 < 10){ff+= "0";   } 
	ff+= mf_1 + "/" + af; 
	$('fecFin').innerHTML = ff;	
		
	var fv="";	// fecha vencimiento
	if(dv<10){fv+= "0";}
	fv+= dv + "/";	
	if(mv_1 < 10){fv+= "0";   } 
	fv+= mv_1 + "/" + av; 
	$('fecVto').innerHTML = fv;	
}


function reordena(campo,orden,accion){
	verificaFechas(campo,orden,accion);
	//busquedas('','','',fini,ffin,campo,orden,accion)
}

function porVto(){
	// idC,apellido,inventario,fini,ffin,campo,orden,accion
	
	var accion = "porVto";
	var fini = $('fecVto').innerHTML;
	busquedas('','','',fini,'','','',accion);
	
}


function ordena(cf){
	
	//$('esTabla').style.display="none";
	/*
	var div = document.createElement("DIV");
	div.setAttribute("class", "espere");
	
	var loader = document.createElement("DIV");
	loader.setAttribute("class", "loader");
	var textNode = document.createTextNode("Espere...");
	
	div.appendChild(loader);
	div.appendChild(textNode);
	$('ordenando').appendChild(div); */
	//alert('Ordenando...');
	//$('ordenando').innerHTML = "eSPERE";
	ordenafinal(cf);
	//setTimeout(ordenafinal(cf),5000);
// setTimeout(borraHijos,7000);
	 // $('esTabla').style.display="block";
}

function ordenafinal(cf){
	  var campo, forma;
	  var table, rows, switching, i, x, y, shouldSwitch;
	  var f1, f2, ini;  	
	  switch(cf){
		  case "recasc": campo = "freclamo"; forma="asc"; break;
		  case "recdes": campo = "freclamo"; forma="desc"; break;
	  }//switch(cf)
	  
		  
	  if(campo=="freclamo"){
		  f1 = new Date();
		  f2 = new Date();
		  ini = 5;
	  }//campo=="freclamo"	  
	  
	  table = $("esTabla");
	  switching = true;	

	  while(switching){
		  
		  switching = false;
		  rows = table.getElementsByTagName("TR");
		  for (i = 0; i < (rows.length - 1); i++) {
			  shouldSwitch = false;
			  x = rows[i].getElementsByTagName("TD")[ini]; //alert(x.innerHTML.toLowerCase()); 
		  
			  y = rows[i + 1].getElementsByTagName("TD")[ini]; //alert(y);      
			  
			  if(campo=="freclamo"){ // FECHA y otra cosa después
			  		
				
				  
				  var xx = x.innerHTML.trim();
				  if(xx==""){xx="01/01/2000";}
				  else{xx = xx.slice(0,10); }
				  
				  var yy = y.innerHTML.trim();
				  if(yy==""){yy="01/01/2000";}
				  else{yy = yy.slice(0,10); }
				  
				  
				  //var F1 = x.innerHTML.split("/");
				  //var F2 = y.innerHTML.split("/");	
				  var F1 = xx.split("/");
				  var F2 = yy.split("/");	  
				  f1.setFullYear(F1[2]);	  
				  f1.setMonth(F1[1]-1);
				  f1.setDate(F1[0]);		  
				  f2.setFullYear(F2[2]);	  
				  f2.setMonth(F2[1]-1);
				  f2.setDate(F2[0]);		 
			  }//(campo=="freclamo")	 
		  
			  if(campo=="expte"){
				  f1= x.innerHTML.toLowerCase(); //alert(f1); return;
				  f2= y.innerHTML.toLowerCase();	
			  }//(campo=="expte")
			  if(forma=="asc"){if(f1 > f2){shouldSwitch= true; break; } }
			  if(forma=="desc"){if(f2 > f1){shouldSwitch= true; break; } }  	
		  }//FOR
		  
		  if(shouldSwitch){
			  rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
			  switching = true;
			 
		  }
	  }//while (switching)
	//$('esTabla').style.display = "block";
	return;
}
