// JavaScript Document
//***************************************************************
// VALIDAR
//***************************************************************
function validar(){
	var dato = document.getElementById('dato').value;
	dato = dato.trim();
	document.getElementById('dato').value = dato;
	if(dato==""){
		alert("\nERROR: Ingresar Dato.\n\n");
		document.getElementById('dato').focus();
		return;
	}else{
		var campo = document.getElementById('sBusqueda').value;
		var desde = document.getElementById('sA').value;//alert(error);
		buscar(campo,dato,desde);		
	}
}

//***************************************************************
// BUSCAR
//***************************************************************
/*function buscar(campo,dato,desde){ //método GET
	//campo: todo, autor, titulo, tema, inventario, ubicacion
	//dato: valor a buscar
	//desde: ano 1936 a la fecha
	document.getElementById('sBusqueda').value = campo;
	document.getElementById('dato').value = dato;
	document.getElementById('sA').value = desde;
	document.getElementById('esCantidad').innerHTML ="";
	if(campo=="inventario" || campo=="ubicacion"){
		document.getElementById('divAno').style.display = "none";
	}
	var parametros = "funcion=buscar";
	parametros+= "&campo=" + campo;
	parametros+= "&dato=" + dato;
	parametros+= "&desde=" + desde;
    ajax = crearInstancia();   
    if(ajax){
					document.getElementById('esRespuesta').style.display = "block";
			document.getElementById('esListado').innerHTML = "Espere...";
                ajax.abort();
                var url = "funciones/busqueda.php?" + parametros;
                ajax.onreadystatechange=eBuscar;
                ajax.open("GET",url,true);       
                ajax.send(null);       
    }else{alert("No se pudo crear la instancia");}       
}

function eBuscar(){//método GET
    if(ajax.readyState==4){
        if(ajax.status==200){
            resp= ajax.responseText;
			document.getElementById('esListado').innerHTML = resp;
        }
    }
}*/


function buscar(campo,dato,desde){
	var mostrar = 5; //la cantidad de registro que muestra por vez para hacer más rápida la carga
	var error = preparaCookie(campo,dato,desde); //cookies.js	
	if(error=="0"){return; }
	//campo: todo, autor, titulo, tema, inventario, ubicacion
	//dato: valor a buscar
	//desde: ano 1936 a la fecha
	document.getElementById('sBusqueda').value = campo;
	document.getElementById('dato').value = dato;
	document.getElementById('sA').value = desde;
	document.getElementById('esCantidad').innerHTML ="";
	if(campo=="inventario" || campo=="ubicacion"){
		document.getElementById('divAno').style.visibility = "hidden";
	}else{
		document.getElementById('divAno').style.visibility = "visible";
	}
	
	var parametros = "funcion=buscar";
	parametros+= "&campo=" + encodeURIComponent(campo);
	parametros+= "&dato=" + encodeURIComponent(dato);
	parametros+= "&desde=" + encodeURIComponent(desde); //desde el año que se indique
	parametros+= "&mostrar=" + encodeURIComponent(mostrar);
	
	document.getElementById('esRespuesta').style.display = "block";
	document.getElementById('esListado').innerHTML = "Espere...";
	
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/busqueda.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){  
		    //$lineas."@@".$query."@@".$total."@@".$mostrados
			resp =ajax.responseText; //alert(resp);	
			resp = resp.trim();
			re = resp.replace(/\n/g, "");  //reemplazar saltos de página
			re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas
			re = re.split("@@");
			var datos = re[0];
			if(datos!=""){document.getElementById('esListado').innerHTML = datos; }
			var query = re[1]; //alert(query);
			var total = re[2]; total = parseInt(total); //alert(total)
			var mostrados = re[3]; //alert(mostrados)
			if(total!=0){ //alert(mostrar)
				if(total >= mostrar){
					siguientes(query,total,mostrar,mostrados,dato,campo);					
				}//else{//(mostrar >= total)
				//}//(mostrar >= total)
			}//(total!=0)
			
			
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

function siguientes(query,total,mostrar,mostrados,dato,campo){
	//alert(query); alert(total); alert(mostrar);
	//alert("mostrados: "+mostrados); //alert(dato)
	if(total>mostrados){
		var parametros = "funcion=siguientes";
		parametros+= "&query=" + encodeURIComponent(query);
		parametros+= "&total=" + encodeURIComponent(total);
		parametros+= "&mostrar=" + encodeURIComponent(mostrar);
		parametros+= "&desde=" + encodeURIComponent(mostrados);		//alert(mostrados);
		parametros+= "&dato=" + encodeURIComponent(dato);	
		parametros+= "&campo=" + encodeURIComponent(campo);
		ajax = crearInstancia();   
		if(ajax){
		  ajax.abort();
		  var url = "funciones/busqueda.php";
		  ajax.open("POST",url,true);   
		  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
			if(ajax.readyState==4 && ajax.status==200){  
				//$lineas."@@".$query."@@".$total."@@".$mostrados
				resp =ajax.responseText; //alert(resp);	
				resp = resp.trim();
				re = resp.replace(/\n/g, "");  //reemplazar saltos de página
				re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas
				re = re.split("@@");
				var datos = re[0];
				if(datos!=""){
					document.getElementById('esListado').innerHTML+= datos; 
				}
				var query = re[1];			
				var total = re[2]; total = parseInt(total);
				var mostrados = re[3]; mostrados = parseInt(mostrados);
				//mostrados = mostrados + parseInt(mostrar);
				if(total!=0){
					if(total >= mostrar){
						siguientes(query,total,mostrar,mostrados,dato,campo);					
					}//else{//(mostrar >= total)
					//}//(mostrar >= total)
				}//(total!=0)
				
				
			}
		  }//function
		  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		  ajax.send(parametros);   
		}//(ajax)
		return;
		
	}//(total>mostrados)
	
}








function colocarUT(mfn,inventario,divR,divV){
	//var divR = "d" + i; //div registro
	//var divV = "liV" + i;
	
	var parametros = "funcion=buscarUT";
	parametros+= "&mfnT=" + encodeURIComponent(mfn); //mfnT=mfn del Tema
	parametros+= "&invT=" + encodeURIComponent(inventario);//inventario de la unidad del Tema
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busqueda.php";
		ajax.open("POST",url,true);   
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){  
			resp =ajax.responseText; //alert(resp);			
			resp = resp.trim();
			re = resp.replace(/\n/g, "");  //reemplazar saltos de página
			re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas
			
			
			if(re!=""){
				//mostrarVentana(div);		
				var contenido = document.getElementById(divR).innerHTML;
				contenido2 = re;
				contenido2+= contenido;
						
				document.getElementById(divR).innerHTML = contenido2;
				document.getElementById(divV).innerHTML = "Menos";
				document.getElementById(divV).focus();				
			}//(re!="")
		}//(ajax.readyState==4 && ajax.status==200)
		}//function
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
	}//(ajax)			
}

function sacarUT(uni,divV){
	var parametros = "funcion=nada";		
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/busqueda.php";
		ajax.open("POST",url,true);   
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			resp =ajax.responseText; //alert(resp);			
			resp = resp.trim();
			re = resp.replace(/\n/g, "");  //reemplazar saltos de página
			re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas
			if(re==""){
				
		
				var el = document.getElementById(uni);
				// Obtener el padre de dicho elemento con "parentNode"
				var padre = el.parentNode; //alert(padre); return;
				// Eliminamos el hijo (el) del elemento padre
				padre.removeChild(el);
				document.getElementById(divV).innerHTML = "M&aacute;s";
				document.getElementById(divV).focus(); 			
				}
		}
		}
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
	}
	
}

function buscarUT(mfn,inventario,i){
	var divR = "d" + i; //div registro
	var divV = "liV" + i;
	var uni = "divU" + i; //alert(uni); //return;
	var uni = "U_" + inventario;
	var idd = "";
	
	if(document.getElementById(uni)){
		idd = document.getElementById(uni).parentNode.id 
		if(idd == divR){sacarUT(uni,divV); }
		else{colocarUT(mfn,inventario,divR,divV); }//(idd == divR)
	}else{colocarUT(mfn,inventario,divR,divV); }//(document.getElementById(uni))								 
}
	
function mostrarVentana(div){	
	var top = document.getElementById(div).offsetTop;
	document.getElementById('esVentana').style.top = top + "px";
	//alert(top);
	document.getElementById('esVentana').style.display="block";
	return;
}

