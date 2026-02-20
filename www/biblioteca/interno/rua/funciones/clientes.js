function buscaCli(idC,ape,nom,tip,dni,tra,loc,dop,dol,accion){
	var parametros = "funcion=buscaCli";
	parametros+= "&idC=" + idC;
	
	parametros+= "&ape=" + encodeURIComponent(ape);
	parametros+= "&nom=" + encodeURIComponent(nom);
	parametros+= "&tip=" + encodeURIComponent(tip);
	parametros+= "&dni=" + encodeURIComponent(dni);
	parametros+= "&tra=" + encodeURIComponent(tra);
	parametros+= "&loc=" + encodeURIComponent(loc);
	parametros+= "&dop=" + encodeURIComponent(dop);
	parametros+= "&dol=" + encodeURIComponent(dol);
	parametros+= "&accion=" + encodeURIComponent(accion);//alert(parametros);
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/clientes.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			
			
			if(accion=="listaCliPre"){//listado de clientes en prestamos.php
				$('sonClientes').innerHTML = resp;
			}
			
			if(accion=="listaCli" || accion=="veCli"){
				$('esRespuesta').innerHTML = resp.trim();
				
			}
			if(accion=="editaCli"){//alert(resp);
				//$id."@@".$ap."@@".$no."@@".$ti."@@".$dn."@@".$origen."@@".$na."@@".$dp."@@".$lo."@@".$tp."@@".$cp."@@".$ma."@@".$tr."@@".$dl."@@".$tl."@@".$ob;
				var r = resp.split("@@");
				if(r[0]>0){$('sonDatos').style.display = "block"; }
				$('apellido').value = r[1];
				$('nombre').value = r[2];
				$('tipo').value = r[3];
				$('dni').value = r[4];
				$('nacionalidad').value = r[5];
				$('nacimiento').value = r[6];
				$('dom_part').value = r[7];
				$('localidad').value = r[8];
				$('tel_part').value = r[9];
				$('cel_part').value = r[10];
				$('mail').value = r[11];
				$('trabajo').value = r[12];
				$('dom_lab').value = r[13];
				$('tel_lab').value = r[14];
				$('observaciones').value = r[15];
			}
			
		
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
	
}



function SabmC(a){
	limpiaCli();
	borraHijos($('esRespuesta'));
	
	
	if(a=="altaCli"){
		$('sonDatos').style.display = "none";
		$('busCli').style.display = "block";
		$('apellido').focus();
		
	}//(a=="altaCli")
}

/*
function Sabm(a){
	var accion=a; 
	//alert(a);
	borraHijos($('esRespuesta'));
	limpiaE();
	$('busInv').style.display = "none";
	$('sonDatos').style.display = "none";	
	var idE="";
	var boton = $('abmE');		
	if(accion=="altaE"){	
		$('sonDatos').style.display = "block";	
		eval('boton.onclick= function(){validaE(idE,a)}');
		$('titulo').focus();
		
	}
		
	if(accion=="bajaE" || accion=="editaE"){	
		$('busInv').style.display = "block";			
		var bo = $('botBus');
		eval('bo.onclick= function(){validaInv(a)}');
		var dI = $('datoInventario'); 
		dI.onkeyup = function(event){
			var e = window.event || event; 
			var t = e.charCode || e.keyCode;
			if(t==13){validaInv(a); }					
		};
		$('datoInventario').focus();		
	
	}
	
		
}

function validaInv(accion){//alert(accion);
	var inv =  $('datoInventario').value; 
	if(inv==""){
		alert("\nERROR: Ingresar Inventario.\n");
		$('datoInventario').focus();
		return;
	}	
	buscaE('',inv,'','','','','','','',accion);	
}

function validaE(idE,accion){	
	borraHijos($('listaAutor'));	
	var inv = $('inventario').value;	
	var tit = $('titulo').value.trim();	//obligatorio
	tit = sinAcentos(tit).toUpperCase();	
	$('titulo').value = tit;	
	if(tit==""){
		alert("\nERROR: ingresar Título\n");
		$('titulo').focus();
	}
		
	var aut = leerAutores("sAutor"); 	//obligatorio
	if(aut==""){
		alert("\nERROR: ingresar Autor\n");
		$('autor').focus(); return;
	}
	var edi = $('editorial').value;	//obligatorio
	if(edi==""){
		alert("\nERROR: ingresar Editorial\n");
		$('editorial').focus(); return;
	}
	
	var aaa = $('aaaa').value;	
	var pag = $('paginas').value; //obligatorio
	if(pag==""){
		alert("\nERROR: ingresar Páginas\n");
		$('paginas').focus(); return;
	}
	var isb = $('isbn').value.trim();	
	$('isbn').value = isb;
	var obs = $('obs').value.trim();
	$('obs').value = obs;
		
	
	//if(idE==""){}
	if(accion=="modificaE" || accion=="borraE"){
		if(idE==""){alert("ERROR"); return;}
	}
	abmE(idE,inv,tit,aut,edi,aaa,pag,isb,obs,accion)
	
}




function abmE(idE,inv,tit,aut,edi,aaa,pag,isb,obs,accion){
	var parametros = "funcion=abmE";
	parametros+= "&accion=" + accion; 
	parametros+= "&idE=" + idE; 
	parametros+= "&inventario=" + inv;
	parametros+= "&titulo=" + encodeURIComponent(tit);
	parametros+= "&autor=" + encodeURIComponent(aut);
	parametros+= "&editorial=" + encodeURIComponent(edi);
	parametros+= "&aaaa=" + aaa;
	parametros+= "&paginas=" + encodeURIComponent(pag);
	parametros+= "&isbn=" + encodeURIComponent(isb);
	parametros+= "&observaciones=" + encodeURIComponent(obs);
	
	//alert(parametros); //return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/abm.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		  if(ajax.readyState==4 && ajax.status==200){	
		  		
			var resp = ajax.responseText;  //alert(resp); return;
			resp = resp.trim(); 	
			
			if(accion=="altaE" || accion=="siBorra"){
				var r = resp.split("@@");	
				$('esRespuesta').innerHTML = r[0];
				
				if(r[1]>0){
					$('infoInv').innerHTML = r[1];
					limpiaE();
					$('sonDatos').style.display = "none";
				}
			}//(accion=="altaE" || accion=="siBorra")
			
			
			
			if(accion=="modificaE"){
				$('esRespuesta').innerHTML = resp;
				limpiaE();
				$('sonDatos').style.display = "none";					
			}//(accion=="modificaE" || accion=="altaE")
			
		
			
		  }//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 
}
*/
function limpiaCli(){
	var i=0;
	var inputs = document.getElementsByTagName("input");
	var longI = inputs.length; 
	for(i=0;i<longI;i++){
		var ele = inputs[i];
		var ide = ele.id;// alert(ide)
		if(ide && ide!=""){
			var tipo = document.getElementById(ide).type;
			if(tipo=="text"){document.getElementById(ide).value = ""; }			
		}		
	}	
	//var selects = document.getElementsByTagName("select-one");
	var selects = document.getElementsByTagName("select");
	var longS = selects.length;
	for(i=0;i<longS;i++){
		var ele = selects[i];
		var id = ele.id;
		if(id && id!=""){$(id).value = "0"; }
	}
	
	var areas = document.getElementsByTagName("textarea");
	var longA = areas.length;
	for(i=0;i<longA;i++){
		var ele = areas[i];
		var id = ele.id;
		if(id && id!=""){$(id).value = ""; }
	}
	
	
	return;
}
