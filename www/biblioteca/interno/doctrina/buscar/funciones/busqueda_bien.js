// JavaScript Document
//***************************************************************
// VALIDAR
//***************************************************************
var mostrar = 70; // cantidad de registro que muestra por vez para hacer más rápida la carga

function validar(){
	borraHijos($('esListado'));	
	var dato = $('dato').value;
	dato = dato.fulltrim();	
	if(dato==""){
		alert("\nERROR: Ingresar Dato.\n\n");
		$('dato').focus();
		return;
	}else{
		ld = dato.length;
		if(ld<3){
			$('dato').focus();
			return false; 
		}		
		var campo = $('sBusqueda').value;
		var cota = $('sA').value;
		var fila = 0;
		var contador = 0;
		buscar(campo,dato,cota,fila,contador);		
	}	
}

//***************************************************************
// BUSCAR
//***************************************************************

function buscar(campo,dato,cota,fila,contador){
	if(fila==0){limpiar(); }
	if(campo=="" || dato==""){
		alert("\nERROR: valor de campo o dato vacío.\n");
		return;
	}else{		
		dato = dato.toUpperCase();
		$('dato').value = dato; //return;
		$('sBusqueda').value = campo;		
	}	
	var error = preparaCookie(campo,dato,cota); //cookies.js	
	if(error=="0"){return; }
	if(campo=="inventario" || campo=="ubicacion"){$('divAno').style.display = "none"; }		
	else{$('divAno').style.display = "block"; }	
	var parametros = "funcion=buscar";
	parametros+= "&campo=" + encodeURIComponent(campo);
	parametros+= "&dato=" + encodeURIComponent(dato);
	parametros+= "&cota=" + encodeURIComponent(cota); //desde el año que se indique
	parametros+= "&mostrar=" + encodeURIComponent(mostrar);  //Registros por vez. Limite Select
	parametros+= "&fila=" + encodeURIComponent(fila);
	parametros+= "&contador=" + encodeURIComponent(contador);//alert(parametros); return;
	$('esRespuesta').style.display = "block";
	$('esEspera').innerHTML = '<div class="dato negrita">Buscando...</div>';
	abortarAjax();
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/busqueda.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  //$doc $contador $cang $sql $bus $D $invant $fila;
			  $('esEspera').innerHTML = '';
			  var resp = ajax.responseText;  //alert(resp); return
			  var r = resp.split("@@");
			  $('esListado').innerHTML= resp; //return;
			  var cang=0;
			  var doc = r[0];		
			  var contador=r[1];
			  if(r[2]){
			  	if(r[2]==""){var cang=0; }
			  	else{var cang = r[2]; cang = parseInt(cang); }
			  }			
			  var sql = r[3];
			  var bus = r[4];
			  var D = r[5];
			  var invant = r[6];
			  var fila = r[7];
			  $('esListado').innerHTML = doc;
			  if(cang<mostrar){
				  $('esEspera').innerHTML = '<div class="dato negrita">B&uacute;squeda Finalizada</div>';
				  if(cang==0){$('esEspera').innerHTML = '<div class="dato">&nbsp;</div>'; }
				  return;
			  }//(can<mostrar)
			  if(fila<cang){
				  $('esEspera').innerHTML = '<div class="dato negrita">Buscando...</div>';
				  buscarSgte(contador,cang,sql,bus,D,invant,fila);
			  }else{
				  $('esEspera').innerHTML = '<div class="dato negrita">B&uacute;squeda Finalizada</div>';
				  return;
			  }			  
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)
}

function buscarSgte(contador,cang,sql,bus,D,invant,fila){ 
	fila = parseInt(fila) + parseInt(mostrar);
	var parametros = "funcion=buscarSgte";
	parametros+=  "&mostrar=" + encodeURIComponent(mostrar);	
	parametros+=  "&contador=" + encodeURIComponent(contador);	
	parametros+=  "&cang=" + encodeURIComponent(cang);
	sql = sql.replace(/\\/g,"");//reemplazar slash delante de comillas	
	parametros+=  "&sql=" + encodeURIComponent(sql);
	parametros+=  "&bus=" + encodeURIComponent(bus);
	parametros+=  "&D=" + encodeURIComponent(D);
	parametros+=  "&invant=" + encodeURIComponent(invant);	
	parametros+=  "&fila=" + encodeURIComponent(fila);	//alert(parametros); return;
	abortarAjax();
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/busqueda.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  //$doc $contador $cang utf8_encode($sql) $bus utf8_encode($dato) $invant $fila;
			  var antes = $('esListado').innerHTML
			  var resp = ajax.responseText; // alert(resp); return			  
			  $('esListado').innerHTML = antes + resp; 	 
			  var r = resp.split("@@"); 
			  var doc = r[0];		
			  var contador=r[1];
			  var cang = r[2]; cang = parseInt(cang); //alert(cang); return;
			  var sql = r[3];
			  var bus = r[4];
			  var D = r[5];
			  var invant = r[6];
			  var fila = r[7];
			  $('esListado').innerHTML = antes + doc;
			  if(cang<mostrar){				  
				  $('esEspera').innerHTML = '<div class="dato negrita">B&uacute;squeda Finalizada</div>';
				  return;
			  }//(can<mostrar)
			  if(contador<cang){
				  $('esEspera').innerHTML = '<div class="dato negrita">Buscando...</div>';				
				  buscarSgte(contador,cang,sql,bus,D,invant,fila);
			  }else{abortarAjax();
				  $('esEspera').innerHTML = '<div class="dato negrita">B&uacute;squeda Finalizada</div>';
				  return;
			  }
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)
}

function limpiar(){
	 if(ajax){abortarAjax(); }
	$('esRespuesta').style.display = "none";
	$('esListado').innerHTML = "";
	$('esEspera').innerHTML = "";
	$('sBusqueda').value = "todo";
	$('divAno').style.display = "block";
	$('sA').value = "1936";
	$('dato').value = "";
	$('dato').focus();
	return;   
}



function ano(){
	var hoy = new Date();
	var aa = hoy.getFullYear();
	var year = '';
	for(i=aa;i>1936;i--){year+= '<option value="' + i + '">' + i + '</option>';	}	
	y = '<select id="sA">';
	y+= '<option value="1936" selected >Todos</option>';	
	y+= year;	
	y+= '</select>';
	$('ano').innerHTML = y;
	return;	
}

