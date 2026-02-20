// JavaScript Document
// JavaScript Document
// teclas: 
// 8=Borra Uno Hacia Atrás; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atrás; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo;
// 46=Supr 47=Barra / 
// if(tecla==8 || tecla==9 || tecla==13 || tecla==32 || tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==46){return true; }	



function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(tecla==13){valida(t);
		//$('bBuscar').onclick
		/*if(id=="libre"){$('materia').focus();  }
		if(id=="materia"){$('numero').focus();  }
		if(id=="numero"){$('actor').focus();  }
		if(id=="actor"){$('cota').focus();  }		
		if(id=="cota"){$('lanzador').focus();  }				
		if(id=="magistrados"){$('tipo').focus();  }			
		if(id=="tipo"){$('sala').focus();  }			
		if(id=="sala"){$('mostrar').focus();  }
		if(id=="mostrar"){$('bBusca').focus(); }*/
	}
}
	


function soloNumeros(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
//	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
//	var origen = o.id;	
//	var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
    if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
    patron = /\d/; // Solo acepta números
    te = String.fromCharCode(tecla); 
	var a = patron.test(te); 
	//if(a==false){alert("\nError: Ingresar Solo Números.\n"); }
    return patron.test(te); 
}

function cbiaCota(elEvento){
	var evento = window.event || elEvento;
	var c = $F('cota');
	if(c!="0"){
		$('lanzador').disabled = false; $('lanzador').focus(); }
	else{
		$('fecha').value = ""; $('lanzador').disabled = true; }
}

function veLanzador(elEvento){
	var cota = $F('cota');	
	if(cota!="0"){
		var f = $F('fecha');
		if(f==""){
			$('cota').value="0"; $('lanzador').disabled = true;	}
		else{$('lanzador').disabled = false; }
	}else{$('lanzador').disabled = true; }
}

function cbiaUbica(elEvento) {
	var u = $F('ubica');
	if(u=="0"){ 
		$('libro').value = ""; $('libro').disabled = true;  
		$('fojas').value = ""; $('fojas').disabled = true;
	}else{
		$('libro').disabled = false; $('fojas').disabled = false;
		$('libro').focus();
	}  
}

function dejaLibro(elEvento){	
	var l = $F('libro');	
	if(l==0){$('libro').value = ""; }	
}

function cbiaNorma(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	
	var nor = $('norma').value; //alert(nor);
	var n = nor.split("_");
	var sigla = n[0];
	var nomb = n[1];	
	var nume = n[2];
	
	if(sigla!=0){$('articulo').value = ""; $('articulo').disabled = false; }
	
	if(sigla==0){		
		$('numero').value = ""; $('numero').disabled = true;
		$('articulo').value = ""; $('articulo').disabled = true; 		
	}
	
	if(nume==0 && sigla != "LEY"){
		$('numero').value = ""; $('numero').disabled = false; 
		$('articulo').value = ""; $('articulo').disabled = false; $('numero').focus();
	}else{
		if(nume==0 && sigla=="LEY"){ $('numero').value = ""; $('numero').disabled = false; $('numero').focus(); }
		if(nume>0){$('numero').value = nume; $('numero').disabled = true; $('articulo').focus(); }
	}
	
	if(sigla=="CON" || sigla=="CONM"){
		$('numero').value = ""; $('numero').disabled = true;		
		$('articulo').value = ""; $('articulo').focus();
	}		
}

function soloLetras(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; 
    if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
 	patron =/[A-Za-zñÑ\s]/; //acepta letras, espacios y letras ñ y Ñ;     
    te = String.fromCharCode(tecla);
    return patron.test(te); 
}

function soloLetYNum(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; 
  if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
 	patron = /[ñÑ,\s\w]/ //acepta letras, espacios, numeros y ñ y Ñ;     
    te = String.fromCharCode(tecla);
    return patron.test(te); 
}

function copiaFallo(f){
	alert(f);
	//$('copiar').innerHTML='';
	if(f!=""){
		$('copiar').innerHTML = f;
		//$('copiar').select();
		//document.execCommand("copy");
	}
}
function SoloCopiar(){
if(!document.queryCommandSupported('copy')){alert('NO'); }
else{alert('SI'); }
//boton.addEventListener('click', function(event) {
  // seleccionar el texto de la dirección de email
  var email = document.querySelector('.email');
  var copiar = $('copiar');
  var range = document.createRange();
  range.selectNode(copiar);
  window.getSelection().addRange(range);
 document.execCommand('copy');
  //try {
    // intentar copiar el contenido seleccionado
 /*   var resultado = document.execCommand('copy');
    console.log(resultado ? 'Email copiado' : 'No se pudo copiar el email');
  } catch(err) {
    console.log('ERROR al intentar copiar el email');
  }
 
  // eliminar el texto seleccionado
  window.getSelection().removeAllRanges();
  // cuando los navegadores lo soporten, habría
  // que utilizar: removeRange(range)*/
}