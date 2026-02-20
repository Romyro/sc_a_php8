// JavaScript Document
function abmH(o){//o = a:alta, m:modificacion
}

//function abmI(o,id){// o = a:alta, m:modificacion si o=mH, entonces tiene que venir el id idH
/*function abmI(o,id){ //alert(o); alert(id);
	var parametros = "";
	var idf = document.getElementById('idF').innerHTML;
	//id_fallo
	if(idf==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="id_fallo=" + encodeURIComponent(idf);}
	//tribunal	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	//funcion
	
	if(o=="mH"){
		parametros+="&funcion=modificaH"; 
		if(id && id>0){parametros+="&id_indemniza=" + id; }
			
	}
	if(o=="a"){parametros+="&funcion=alta"; }//o==a
	//¿existen los hechos?
		var elHe = document.getElementById('elHecho').innerHTML; elHe = elHe.trim();
		if(elHe=="" || o=="mH"){
			var hechos = document.getElementById('hechos').value; 
			hechos = hechos.trim();
			if(hechos!=""){
				var uno = hechos.charAt(0);
				uno = uno.toUpperCase();
				hechos = hechos.replace(hechos.charAt(0),uno);
				document.getElementById('hechos').value = hechos;		
				parametros+= "&hechos=" + encodeURIComponent(hechos);			
			}else{
				alert("\nERROR: Ingresar Hechos.\n");
				document.getElementById('hechos').focus();
				return;
			}
		}
	
	//alert(parametros);
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmI.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; // alert(resp);  return;
			if(resp==""){alert("\nERROR al grabar.\n"); }
			else{//($esH."@@".$esR)
				var r = resp.split("@@");
				if(r[0]!=""){
					document.getElementById('elHecho').style.display = "block";
					document.getElementById('elHecho').innerHTML = r[0]; 
					document.getElementById('hechos').value = "";
					document.getElementById('dHecI').style.display = "none";
					document.getElementById('botoneraI').style.display = "none";
				}
				if(r[1]!=""){
					document.getElementById('losReclamantes').style.display = "block";
					document.getElementById('losReclamantes').innerHTML = r[1]; 
					limpiarI();
					document.getElementById('sonLesiones').style.display = "none";
					document.getElementById('botoneraI').style.display = "none";
				}
			}			
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}

// Editar Hechos
function editarHechos(idH){	//alert(idH);
	var parametros = "funcion=buscarH";
	var idF = document.getElementById('idF').innerHTML; //alert(idF);
	//id_fallo
	if(idF==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&id_fallo=" + encodeURIComponent(idF);}
	parametros+="&accion=editar";
	parametros+= "&id_indemniza="+ idH;	
	//alert(parametros);
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarH.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); //return;
			if(resp!=""){
				document.getElementById('hechos').value = resp;	
				document.getElementById('elHecho').style.display = "none";
				document.getElementById('losReclamantes').style.display = "none";
				document.getElementById('botoneraI').style.display = "block";
				document.getElementById('sonHechosI').style.display = "block";
				var boton = document.getElementById('b_abm');
				boton.value = "Modificar";
				eval('boton.onclick= function(){abmI("mH",' + idH + ')}')//abmI(o)
			}//(resp!="")			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}
*/