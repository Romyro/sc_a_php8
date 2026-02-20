function validar(idF,accion){

	if(accion=="alta" || accion=="modifica"){	
		var cir = 1;
		var tipo = "";
		var msg = ""; 
		
		var instancia = $('instancia').value;
		var tribunal = $('tribunal').value;	
		if(instancia == "0"){
			msg+= "Seleccionar Tipo de Tribunal\n"; 
			alert(msg); $('instancia').focus(); return;
		}
		if(tribunal=="0"){
			msg+= "Seleccionar Tribunal\n"; 
			alert(msg); $('tribunal').focus(); return;
		}	
		if(instancia!="0" && tribunal != "0"){instancia = instancia + tribunal;	}
		
		
		var expediente = $('expediente').value.trim();
		var patron = /^13\-[0123456789]{8}\-[0123456789]{1,2}$/;
		if(patron.test(expediente)===false){
			msg+= "Ingresar Expediente Válido\n"; 
			alert(msg); $('expediente').focus(); return;
		}		
		
		var caratula = $('caratula').value.trim();
		if(caratula==""){
			msg+= "Ingresar Carátula\n"; 
			alert(msg); $('caratula').focus(); return;
		
		}
		
		var fecha = $('fecha').value.trim();
		var patron =/^(?:(?:(?:0?[1-9]|1\d|2[0-8])[/](?:0?[1-9]|1[0-2])|(?:29|30)[/](?:0?[13-9]|1[0-2])|31[/](?:0?[13578]|1[02]))[/](?:0{2,3}[1-9]|0{1,2}[1-9]\d|0?[1-9]\d{2}|[1-9]\d{3})|29[/]0?2[/](?:\d{1,2}(?:0[48]|[2468][048]|[13579][26])|(?:0?[48]|[13579][26]|[2468][048])00))$/;
		if(patron.test(fecha)===false){
			msg+= "Ingresar Fecha Válida\n"; 
			alert(msg); $('fecha').focus(); return;	
		}
			
		var juez = $('juez').value.trim();
		if(juez==""){
			msg+= "Ingresar Apellido del Juez\n"; 
			alert(msg); $('juez').focus(); return;	
		}
		
		var web = $('web').value.trim();
		//var patron = /(https?:\/\/(?:www?\.|(?!wwwjuri?))[a-zA-Z0-9][a-zA-Z0-9-]+[a-zA-Z0-9]\.[^\s]{2,}|www\.[a-zA-Z0-9][a-zA-Z0-9-]+[a-zA-Z0-9]\.[^\s]{2,}|https?:\/\/(?:www\.|(?!www))[a-zA-Z0-9]+\.[^\s]{2,}|www\.[a-zA-Z0-9]+\.[^\s]{2,})/gi
		var patron = /^https?:\/\/(wwwjuri?\.)?[-a-zA-Z0-9@:%._\+~#=]{2,256}\.[a-z]{2,4}\b([-a-zA-Z0-9@:%_\+.~#?&//=]*)/gi;
		if(patron.test(web)===false){
			msg+= "Ingresar Web Válida\n";
			alert(msg); $('web').focus(); return;	
		}	
		
		var materia = $('materia').value;
		if(materia=="0"){
			msg+= "Seleccionar Materia\n" ; 
			alert(msg); $('materia').focus(); return;	
		}
		
		var texto = $('texto').value.trim();
		if(texto==""){msg+= "Ingresar Resumen\n"; 		
			alert(msg); $('texto').focus(); return;	
		}
			
		var voces = leeSeleccion2();
		if(voces==""){
			msg+= "Ingresar Voces\n"; 
			alert(msg); $('voz').focus(); return;	
		}
		
	} // acccion = "alta"
	
	
	if(accion=="libre"){
		var libre = $('libre').value.trim();
		var lib = "";
		if(libre!=""){
			var expediente = "";
			var Libre = libre.split(" ");
			var i = 0;
			for(i=0; i < Libre.length; i++){
				var patron = /^13\-[0123456789]{8}\-[0123456789]{1,2}$/;
				if(patron.test(Libre[i])!==false){
					expediente = Libre[i];
				}else{lib+=Libre[i]+ " "; }
			}
			
			buscaF('','',expediente,'','','','','','','','','',lib,accion);
		}
	}
	
	
	if(accion == "alta"){ // 
		// verificar que no exista previamente
	}
	
	if(accion == "alta" || accion == "modifica"){
		
		abmF(idF,fecha,expediente,caratula,juez,instancia,cir,tipo,materia,voces,texto,web,accion);
	} // accion == alta
	
		
}

function borrarF(idF){
	if(idF<1){alert("ERROR"); return; }
	var msg = "\nEliminar Fallo?.\n";	
	if(confirm(msg) == true){
		var accion = "borra";
		abmF(idF,'','','','','','','','','','','',accion);
	}else{
     	var text = "\nNoooooooooo!!!!!";
		alert(text); return;
  	}

}


function editarF(idF){
	var accion = "edita";
	buscaF(idF,'','','','','','','','','','','','',accion);

}

function verF(idF){
	var accion = "busca"
	buscaF(idF,'','','','','','','','','','','','',accion);
}


function buscaF(idF,fecha,expediente,caratula,juez,instancia,cir,tipo,materia,voces,texto,web,libre,accion){
	var parametros;
	
	parametros = "funcion=buscaF";	 
	parametros+= "&idF=" + encodeURIComponent(idF);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&expediente=" + encodeURIComponent(expediente);	
	parametros+= "&caratula=" + encodeURIComponent(caratula);	
	parametros+= "&juez=" + encodeURIComponent(juez);	
	parametros+= "&instancia=" + encodeURIComponent(instancia);
	parametros+= "&cir=" + encodeURIComponent(cir);	
	parametros+= "&tipo=" + encodeURIComponent(tipo);	
	parametros+= "&materia=" + encodeURIComponent(materia);	
	parametros+= "&voces=" + encodeURIComponent(voces);
	parametros+= "&texto=" + encodeURIComponent(texto);	
	parametros+= "&web=" + encodeURIComponent(web);	
	parametros+= "&libre=" + encodeURIComponent(libre);	
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/inicio.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
		//		
			if(accion=="edita"){
				//$idF,$materia,$voces,$texto,$numero,$caratula,$fecha,$tipo,$instancia,$cir,$juez,$web,$accion
				borraHijos($('esRespuesta'));
				var r = resp.split("@@");
				
				$('materia').value = r[1];
				$('lasVoces').innerHTML = r[2]
				$('texto').value = r[3];
				$('expediente').value = r[4];
				$('caratula').value = r[5];
				$('fecha').value = r[6];
				
				$('instancia').value = r[8].substr(0,2);
				$('tribunal').value = r[8].substr(2);
				$('juez').value = r[10];
				$('web').value = r[11];
				
				var babmF = $('babmF');
				babmF.innerHTML  = "Modificar";
				//eval('babmF.onclick= function(){abmF("m",idF)}');
				babmF.onclick = eval(function(){validar(idF,"modifica")});
				$('busLibre').style.display = "none";
				$('losDatosF').style.display = "block";
				var b = $('bcancela');
				b.disabled = false;
				b.onclick = eval(function(){hacer("libre")});
				
				$('datos').style.display = "block";
				
			}
			
			if(accion=="listAll" || accion=="subidos"){
				$('esTabla').innerHTML = resp;
				cuentaTr();
			}
			
			if(accion == "libre" || accion == "busca"){
				$('listados').style.display = "none";
				$('esRespuesta').innerHTML = resp;					
			}
			
			if(accion == "antes"){
				$('caratula').value = "";
				if(resp.trim()!=""){$('caratula').value = resp.trim(); }
				$('caratula').focus();
			}
			
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}



function abmF(idF,fecha,expediente,caratula,juez,instancia,cir,tipo,materia,voces,texto,web,accion){
	var parametros;
	
	parametros = "funcion=abmF";	 
	parametros+= "&idF=" + encodeURIComponent(idF);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&expediente=" + encodeURIComponent(expediente);	
	parametros+= "&caratula=" + encodeURIComponent(caratula);	
	parametros+= "&juez=" + encodeURIComponent(juez);	
	parametros+= "&instancia=" + encodeURIComponent(instancia);
	parametros+= "&cir=" + encodeURIComponent(cir);	
	parametros+= "&tipo=" + encodeURIComponent(tipo);	
	parametros+= "&materia=" + encodeURIComponent(materia);	
	parametros+= "&voces=" + encodeURIComponent(voces);
	parametros+= "&texto=" + encodeURIComponent(texto);	
	parametros+= "&web=" + encodeURIComponent(web);	
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/inicio.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
		//	var r = resp.split("@@");	
			if(accion == "alta" || accion == "modifica"){
				if(resp.trim()==""){
				}else{
					limpiar();
					//$('losDatosF').style.display = "none";
					//$('botonera').style.display = "none";
					$('datos').style.display = "none";
				}				
			} // accion == "alta" || accion == "modifica"
			
			if(accion=="borra"){
				if(resp.trim() == ""){
					resp = '<div class="linea">ERROR al intentar borrar</div>';
				}else{
				}
			}
			$('esRespuesta').innerHTML = resp; 			
			
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}



// ORDENAR


function ordena(cf){
	var campo, forma;
	var table, rows, switching, i, x, y, shouldSwitch;
	var f1, f2, ini;  	
	switch(cf){
		case "ta": campo = "tribunal"; forma = "asc"; ini = 0; break;
		case "td": campo = "tribunal"; forma = "desc"; ini = 0; break;
		case "fa": campo = "fecha"; forma="asc"; ini = 1; break;
		case "fd": campo = "fecha"; forma="desc"; ini = 1; break;
		case "ea": campo = "expte"; forma="asc"; ini = 2; break;
		case "ed": campo = "expte"; forma="desc"; ini = 2; break;
		case "ca": campo = "caratula"; forma="asc"; ini = 3; break;
		case "cd": campo = "caratula"; forma="desc"; ini = 3; break;
		case "sa": campo = "subido"; forma="asc"; ini = 5; break;
		case "sd": campo = "subido"; forma="desc"; ini = 5; break;
		case "ua": campo = "usuario"; forma="asc"; ini = 6; break;
		case "ud": campo = "usuario"; forma="desc"; ini = 6; break;
		default: campo=""; forma=""; break; 
	}//switch(cf)
		
	if(campo=="fecha"){
		f1 = new Date();
		f2 = new Date();		
	}//campo=="fecha"	
	  
		  
	table = document.getElementById("esTabla");
	switching = true;	
	while(switching){
    	switching = false;
    	rows = table.getElementsByTagName("TR");
    	for (i = 0; i < (rows.length - 1); i++) {
      		shouldSwitch = false;
      		x = rows[i].getElementsByTagName("TD")[ini]; //alert(x.innerHTML.toLowerCase());
      		y = rows[i + 1].getElementsByTagName("TD")[ini]; //alert(y);      
  	  		if(campo=="fecha"){ // FECHA 
		  		var F1 = x.innerHTML.split("/");
		  		var F2 = y.innerHTML.split("/");		  
				f1.setFullYear(F1[2]);	  
				f1.setMonth(F1[1]-1);
				f1.setDate(F1[0]);		  
				f2.setFullYear(F2[2]);	  
				f2.setMonth(F2[1]-1);
				f2.setDate(F2[0]);		 
			}//(campo=="fecha")	 
		
			else{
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
}

function filtrar(input,or) { // o = objeto que llamo la funcion or = orden de la celda en la fila, comenzando por cero
	
	var I = $('tcampos').getElementsByTagName("INPUT");
	var k = 0;
	for(k=0; k < I.length; k++){
		if(I[k].id != input.id){I[k].value = ""; }
	}
	
	var j=0;
	
	var filter, table, tr, td, i, txtValue;
  	filter = input.value.toUpperCase();
  	table = $("esTabla");
  	tr = table.getElementsByTagName("tr");

  	// Loop through all table rows, and hide those who don't match the search query
  	for (i = 0; i < tr.length; i++) {
    	td = tr[i].getElementsByTagName("td")[or];
    	if (td) {
      		txtValue = td.textContent || td.innerText;
      		if(txtValue.toUpperCase().indexOf(filter) > -1) {tr[i].style.display = ""; j++ }
        	else{tr[i].style.display = "none"; }
		}
    } // for
	//cuentaTr();
	$("esCoin").innerHTML = j + "&nbsp;/&nbsp;"; 
	//else{$("esCoin").innerHTML = ""; }
}


function cuentaTr(){
	var table = $("esTabla");
	var tr = table.getElementsByTagName("tr"); 
	var cant = tr.length; 
	$("canF").innerHTML = cant;	
	return;	
}
