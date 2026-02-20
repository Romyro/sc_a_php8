// JavaScript Document

function buscaE(idE,inv,tit,aut,edi,aaa,pag,isb,obs,accion){
	if(accion=="paraPrestar"){var parametros = "funcion=buscaEP"}
	else{var parametros = "funcion=buscaE"; }//alert(accion);
	parametros+= "&idE=" + idE;
	parametros+= "&inv=" + inv;
	parametros+= "&tit=" + encodeURIComponent(tit);
	parametros+= "&aut=" + encodeURIComponent(aut);
	parametros+= "&edi=" + encodeURIComponent(edi);
	parametros+= "&aaa=" + aaa;
	parametros+= "&pag=" + pag;
	parametros+= "&isb=" + encodeURIComponent(isb);
	parametros+= "&obs=" + encodeURIComponent(obs);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	if(accion=="paraPrestar"){$('sonEjemplares').innerHTML = "Buscando..."; }
	//alert(parametros); return;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		//if(accion=="paraPrestar"){var url = "funciones/prestamos.php"; }
		var url = "funciones/abm.php"; 
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		  if(ajax.readyState==4 && ajax.status==200){	
		  		
			var resp = ajax.responseText;  //alert(resp); return;
			//var r = resp.trim();
			
			if(accion=="paraPrestar"){
				$('sonEjemplares').innerHTML = resp;
			}//(accion=="paraPrestar")
			
			
			if(accion=="info"){
				$('infoInv').innerHTML = resp; 
			}
			if(accion=="bajaE"){
				limpiaE();
				$('esRespuesta').innerHTML = resp;
				
					
			}//(accion=="bajaE")
			
			if(accion=="editaE"){// $id."##".$in."##".$ti."##".$au."##".$ed."##".$ob."##".$aa."##".$pa."##".$is.##.$msg;
				var r = resp.split("##");	
				if(r[0]!=0){
					var idE = r[0];
					$('inventario').value = r[1];
					$('titulo').value = r[2];
					$('sAutor').innerHTML = r[3];
					$('editorial').value = r[4];
					$('obs').value = r[5];
					$('aaaa').value = r[6];
					$('paginas').value = r[7];
					$('isbn').value = r[8];
					$('tomo').value = r[9];
					var boton = $('abmE');	
					var a = "modificaE";
					eval('boton.onclick= function(){validaE(idE,a)}'); 	
					$('sonDatos').style.display = "block";	
				}else{alert(r[9]);}
				
			}//modificaE
			
			
			
		  }//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 		
	
}
	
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
		
	var tom = $('tomo').value.trim();	
	//if(idE==""){}
	if(accion=="modificaE" || accion=="borraE"){
		if(idE==""){alert("ERROR"); return;}
	}
	abmE(idE,inv,tit,aut,edi,aaa,pag,isb,obs,tom,accion);
	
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

function limpiaE(){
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
	
	borraHijos($('sEditorial'));
	//borraHijos($('listaAutorD'));
	//borraHijos($('listaAutorC'));
	borraHijos($('listaAutor'));
	//borraHijos($('sAutorD'));
	borraHijos($('sAutor'));
	//borraHijos($('listaAutorI'));
	esAaa();
	return;
}

function cancelaE(){
	limpiaE();
	borraHijos($('esRespuesta'));
	$('sonDatos').style.display = "none";	
	$('datoInventario').focus();
}

function esAaa(){//listas años y meses
	//Listar Años 
	hoy = new Date();
	var aa = hoy.getYear();
	if(aa < 1000){aa+=1900; }
	var aaa = ''; //'<option value="0"> </option>';
	
	for(i=aa;i>1944;i--){
		aaa+= '<option value="' + i + '">' + i + '</option>';
	}
	
	$('aaaa').innerHTML = aaa;

	return; //fe;
}