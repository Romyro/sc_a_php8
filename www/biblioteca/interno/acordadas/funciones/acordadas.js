// JavaScript Document
var accion = "";
function hacer(o){
	limpiar();
	inicio();
	$('sonDatos').style.display = "block";
	var valor = "";
	accion = "";
	var bt = $('bAbm');
	var id="";
	$('esBot').style.display = "table";
	$('tema').style.height = "200px";
	switch(o){
		case "a": $('titu').innerHTML = "CARGAR";
			var id="";
			valor = "Grabar"; 
			accion = o;
			$('esTip').style.display = "table";
			$('esNum').style.display = "table";
			$('esFec').style.display = "table";			
			$('esTem').style.display = "table";
			$('tema').style.height = "200px";
			$('tipo').options[0].text = "Seleccionar";
			$('tipo').focus();
		break;
		case "e":  $('titu').innerHTML = "MODIFICAR";//editar
			var id="";
			accion="edita";
			valor = "Buscar";	
			$('esTip').style.display = "table";
			$('esNum').style.display = "table";
			$('esAaa').style.display = "table";
			$('tipo').options[0].text = "Seleccionar";
		break;		
		case "m": valor = "Modificar"; break;		
		case "b":  $('titu').innerHTML = "ELIMINAR";//eliminar	
			var id="";
			accion="elimina";	
			valor = "Buscar";	
			$('esTip').style.display = "table";
			$('esNum').style.display = "table";
			$('esAaa').style.display = "table";
			$('tipo').options[0].text = "Seleccionar";
		break;
		case "c":  $('titu').innerHTML = "CONSULTAR";
			var id="";
			accion="consulta";
			valor = "Buscar"; 
			$('esTip').style.display = "table";
			$('esNum').style.display = "table";
			$('esAaa').style.display = "table";			
			$('esTem').style.display = "table";
			$('tema').style.height = "100px";			
			$('tipo').options[0].text = "Todas";
			$('numero').focus();
			
			/*$('numero').onkeyup = function(event){
				var evento = window.event || event; //alert(evento);
				var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
				if(tecla==13 && accion=="consulta"){validar(id,accion); accion="";	}				
			};*/
		break;
		case "sinArc":  $('titu').innerHTML = "RESOLUCIONES SIN ARCHIVO";//sin archivo
			var id="";
			accion="noArchivos";
			valor = "Listar";
			$('esTip').style.display = "table";
			$('esAaa').style.display = "table";						
			$('tipo').options[0].text = "Todas";
			$('bAbm').focus();
		break;
	}
	
	eval('bt.onclick= function(){validar(id,accion)}');
	$('bAbm').value = valor
}

function validar(id,accion){	//alert("validar"); alert(accion);
	var tipo = $('tipo').value;
	var numero = $('numero').value.trim();
	var subnum = $('subnum').value;
	var fecha = $('fecha').value;
	var aaaa = $('aaaa').value;
	var tema = $('tema').value.trim();
	
	if(accion=="modifica" || accion=="a"){
		if(tipo=="0"){
			alert("\nSeleccionar Tipo de Resoluci\u00F3n\n");
			$('tipo').focus(); return;
		}
		if(numero==""){
			alert("\Ingresar N\u00FAmero\n");
			$('numero').focus(); return;
		}		
		if(fecha==""){
			alert("\Ingresar Fecha\n");
			$('lanzador').focus(); return;
		}
		if(tema==""){
			alert("\Ingresar Tema\n");
			$('tema').focus(); return;
		}
		
	}
	
	if(accion=="elimina" || accion=="edita"){
		if(tipo=="0" && aaaa=="0" && numero==""){
			//alert("\nSeleccionar Tipo de Resoluci\u00F3n\n");
			//$('tipo').focus(); return;
			alert("\nIngresar alg\u00FAn dato\n"); return;
		}/*else{
			if(aaaa=="0" && numero==""){
				alert("\nIngresar N\u00FAmero o A\u00F1o.\n");
				$('numero').focus();
				return;
			}
		}*/
	}
	
	if(accion=="consulta" || accion=="noArchivos" || accion=="edita" || accion=="modifica" || accion=="a" || accion=="elimina"){
		buscar(id,tipo,aaaa,fecha,numero,subnum,tema,accion);
	}	
}


function selEditar(id){
	buscar(id,"","","","","","","edita");
}

function selEliminar(id){ 
  if(confirm("\nELIMINAR\nLos Datos no podr\u00E1n recuperarse!\n")){
	buscar(id,'','','','','','','siborra');		
  }else{alert("\nNOOOOOO\n"); } 
}

/*function abm(id,tipo,fecha,numero,subnum,tema,accion){	
	alert(accion);
	alert("abm");
	return; 
}
*/
function buscar(id,tipo,aaaa,fecha,numero,subnum,tema,accion){
	borraHijos($('Respuesta'));
	$('Respuesta').innerHTML = '<div class="coincid">ESPERE...</div>';
	if(accion=="modifica" || accion=="siborra"){var parametros = "funcion=abm"; }
	else{var parametros = "funcion=buscar";}	
	
	parametros+= "&id=" + encodeURIComponent(id);
	parametros+= "&tipo=" + encodeURIComponent(tipo); 
	parametros+= "&aaaa=" + encodeURIComponent(aaaa); 
	parametros+= "&numero=" + encodeURIComponent(numero);
	parametros+= "&subnum=" + encodeURIComponent(subnum);
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	parametros+= "&tema=" + encodeURIComponent(tema);
	parametros+= "&accion=" + encodeURIComponent(accion); 

	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/acordadas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){		
			$('Respuesta').innerHTML = "";
			var resp = ajax.responseText;  
			
			if(accion=="a" || accion=="elimina" || accion=="consulta" || accion=="noArchivos"){
				//$can."@@".$reg."@@".$resultado;
				var r = resp.split("@@");
			}
// ALTA			
			if(accion=="a"){
				if(r[1]==1){
					limpiar();
					$('sonDatos').style.display = "none";
				}
				$('Respuesta').innerHTML = r[2];									
			}//(accion=="a")
			
//ELIMINA			
			if(accion=="elimina" || accion=="consulta" || accion=="noArchivos"){
					var r = resp.split("@@");
					$('Respuesta').innerHTML = r[2];	
			}
				
			
//SIBORRA
			if(accion=="siborra"){//alert(resp);				
				if(resp=="1"){
					limpiar();
					$('Respuesta').innerHTML = '<div class="coincid">Eliminaci\u00F3n Exitosa</div>';
				}
				if(resp=="0"){alert("\nERROR: No se completo la eliminaci\u00F3n.\n"); }
				
			}
//MODIFICA			
			if(accion=="modifica"){
				limpiar();
				$('Respuesta').innerHTML = resp;	
				$('sonDatos').style.display = "none";
			}//(accion=="modifica")
//EDITA			
			if(accion=="edita"){
				var r = resp.split("@@");	
				if(r[0]!=1){//$can."@@".$reg."@@".$resultado;
					$('Respuesta').innerHTML = r[2];
					return;
				}
				//$can."@@".$reg."@@"$id."@@".$num."@@".$sub."@@".$tip."@@".$fec."@@".$tem;	
				var id = r[2];
				$('numero').value = r[3];
				$('subnum').value = r[3];
				$('tipo').value = r[5];
				$('fecha').value = r[6];
				$('tema').value = r[7];
				
				
				$('esTip').style.display = "table";
				$('esNum').style.display = "table";
				$('esAaa').style.display = "none";
				$('esFec').style.display = "table";
				$('esTem').style.display = "table";
				$('esBot').style.display = "table";
				
				var bt = $('bAbm');
				bt.value = "Modificar";
				accion = "modifica";
				eval('bt.onclick= function(){validar(id,accion)}');
				
			}//(accion=="edita")
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
	
}


function losAa(){	
	var parametros = "funcion=losAa";
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/acordadas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			$('aaaa').innerHTML = ajax.responseText; 
		 }//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 			
}


function soloNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	patron = /^[0123456789]+$/;
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8 || tecla==32){return true; }
	return patron.test(te);
}


function selTipo(){selTipo2(); return;
	borraHijos($('subnum'));
	var x = document.createElement("OPTION");
	x.setAttribute("value", "0");
	var t = document.createTextNode(" ");
	x.appendChild(t);
 	$("subnum").appendChild(x);	
	
	switch($('tipo').value){
		case "ACO":
			for(var i=0; i< Aco.length; i++){
				x = document.createElement("OPTION");
				x.setAttribute("value", Aco[i]);
				t = document.createTextNode(Aco[i]);
				x.appendChild(t);
				$("subnum").appendChild(x);
			}
			break;
		case "RES":
			for(var i=0; i< Res.length; i++){
				var R = Res[i].split("|");
				x = document.createElement("OPTION");
				x.setAttribute("value", R[0]);				
				t = document.createTextNode("Ley " + R[0] + " - " + R[1]);
				x.appendChild(t);
				$("subnum").appendChild(x);
			
			}		
			break; 
			
		case "MPF": break;
		case "MPD": break;
		case "GCI": break;
		
		case "FPC":
				x = document.createElement("OPTION");
				x.setAttribute("value", "9040");				
				t = document.createTextNode("Ley 9040 - C.P.Penal");
				x.appendChild(t);
				$("subnum").appendChild(x);
				$("subnum").selectedIndex = "1";
			//}
			break;
		
		case "PJJ":
				x = document.createElement("OPTION");
				x.setAttribute("value", "9106");				
				t = document.createTextNode("Ley 9106 - Juicios por Jurados");
				x.appendChild(t);
				$("subnum").appendChild(x);
				$("subnum").selectedIndex = "1";
			
			break;
		
		case "GPE": break;
		
		case "GFA": break;
	}//switch
	
	if($('tipo').value== "FPC"){
		var vv = "9040";
		var tt = "Ley 9040 - C.P.Penal"
	}
	if($('tipo').value== "PJJ"){
		var vv = "9106";
		var tt = "Ley 9106 - Juicios por Jurados";
	}
	
	if($('tipo').value== "FPC" || $('tipo').value== "PJJ"){
		x = document.createElement("OPTION");
		x.setAttribute("value", vv);	
		t = document.createTextNode(tt);
		x.appendChild(t);
		$("subnum").appendChild(x);
		$("subnum").selectedIndex = "1";		
	}				
	return;
}

