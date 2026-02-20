// JavaScript Document
function buscaRef(l){ //l = link si "s": con link para borrar, si "n": sin link
	var sumario = document.getElementById('sumario').value;
	var sTribunal = document.getElementById('sTribunal').value;
	var parametros = "funcion=buscaRef";
	parametros += "&link=" + encodeURIComponent(l);
	parametros += "&sumario=" + encodeURIComponent(sumario);
	parametros += "&sTribunal=" + encodeURIComponent(sTribunal);
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/normativa.php";
		ajax.onreadystatechange=eBuscaRef;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}		
}

function eBuscaRef(){if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText;
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			var re = resp.split("@@");
			var cantR = re[0]; cantR = parseInt(cantR);
			var sonNormativas = re[1];
			if(cantR > 0){
				document.getElementById('sonNormativas').innerHTML = sonNormativas;
			}else{
				document.getElementById('sonNormativas').innerHTML = "";
			}								
		}
	}
}


function normativa(){
	var parametros = "funcion=normativa";
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/normativa.php";
		ajax.onreadystatechange=eNormativa;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
}

function eNormativa(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			resp = ajax.responseText;
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			if(resp!=""){
				document.getElementById('sonNormas').innerHTML = resp;
			}	
		}
	}
}

function cbiaNorma(){
	document.getElementById('numero').value="";
	document.getElementById('numero').disabled = true;
	document.getElementById('articulo').value="";
	var normat = document.getElementById('sNorma').value;	//alert(normat);
	if(normat!="0"){
		var nor = normat.split("@@");
		var norma = nor[0];
		var descripcion = nor[1];
		var num = nor[2];
		
		if(num=="0"){
			if(norma!="CON" && norma!="CONM"){
				document.getElementById('numero').disabled = false;
				document.getElementById('numero').focus();
				
			}else{
				document.getElementById('numero').value = "";
				document.getElementById('articulo').focus();	
			}
		}else{
			document.getElementById('numero').value = num;
			document.getElementById('articulo').focus();
		}			
	}//(normat!="0")
}

function valeNor(){
	var normat = document.getElementById('sNorma').value;
	if(normat=="0"){
		alert("\nERROR: Seleccionar Tipo de Norma.\n");
		document.getElementById('sNorma').focus();
		return;		
	}else{//(normat=="0")
		var nor = normat.split("@@");
		var norma = nor[0];
		var descripcion = nor[1];
		var num = nor[2];
		if(num=="0"){
			var numero=document.getElementById('numero').value;
			if(numero=="" || numero=="0"){
				if(norma!="CON" && norma!="CONM"){
					alert("\nERROR: Ingresar Número.\n");
					document.getElementById('numero').focus();
					return;
				}
			}
		}
		var articulo = document.getElementById('articulo').value;
		if(articulo==""){
			alert("\nERROR: Ingresar Artículo.\n");
			document.getElementById('articulo').focus();
			return;
		}else{grabaNor(); }				
	}//(normat=="0")	
}

function grabaNor(){
	var sumario = document.getElementById('sumario').value;
	var sTribunal = document.getElementById('sTribunal').value;
	var sNorma = document.getElementById('sNorma').value;
	var numero = document.getElementById('numero').value;
	var articulo = document.getElementById('articulo').value;
	var inciso = document.getElementById('inciso').value;
	var parametros = "funcion=grabaNor";
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	parametros+= "&sTribunal=" + encodeURIComponent(sTribunal);
	parametros+= "&sNorma=" + encodeURIComponent(sNorma);
	parametros+= "&numero=" + encodeURIComponent(numero);
	parametros+= "&articulo=" + encodeURIComponent(articulo); 
	parametros+= "&inciso=" + encodeURIComponent(inciso); 
	//alert(parametros); return;
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();	
		var url = "funciones/normativa.php";				
		ajax.onreadystatechange=eGrabaNor;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaNor(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText;		
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			if(resp=="1"){
				document.getElementById('sNorma').value= "0";
				document.getElementById('numero').value= "";
				document.getElementById('articulo').value= "";
				buscaRef('s');
			}
		}
	}
}

function eliminaRef(id,ta){
	var parametros = "funcion=eliminaRef";
	parametros+= "&id=" + encodeURIComponent(id);
	parametros+= "&ta=" + encodeURIComponent(ta); 
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();	
		var url = "funciones/normativa.php";				
		ajax.onreadystatechange=eEliminaRef;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eEliminaRef(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText;		
			resp = resp.replace(/\n/g, "");
			resp = resp.replace(/\r/g, "");
			if(resp=="1"){
				buscaRef('s');
			}else{
				alert("\nERROR al Eliminar Normativa.\n"); 
			}
		}
	}
}

	