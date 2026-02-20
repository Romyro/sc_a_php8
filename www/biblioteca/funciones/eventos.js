// JavaScript Document
// teclas: 
// 8=Borra Uno Hacia Atr·s; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atr·s; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo

function soloLetras(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;*/	
	var patron = /^[A-Za-z·¡È…ÌÕÛ”˙⁄nN@'\.]+$/;	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8 || tecla==32){return true; }
	return patron.test(te);
}

function letrasyNumeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	if(tecla==8 || tecla==37 || tecla==39 || tecla==46 || tecla==32 || tecla==9){return true; }
	if(tecla==13 || tecla==9){
		//if(origen=="domicilio"){document.getElementById('telefono').focus(); return; }		
	}else{
		patron = /^[0-9A-Za-z·¡È…ÌÕÛ”˙⁄\u00f1\u00d1]+$/; // \u00f1 y \u00d1 equivalentes para n y N https://es.stackoverflow.com/questions/81041/expresion-regular-para-validar-letras-con-acentos-y-%C3%B1
		te = String.fromCharCode(tecla);
		return patron.test(te);		
	}	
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

function maxiLargo(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var largo = o.value.length;
	var dif = 250 - largo;
	$('c_intitulo').innerHTML = dif;
	
}


/*
function correo(event){
	var mail = document.getElementById('email').value;
	var valido = false;
	if(mail!=""){
		var patron = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,4}$/;  
		valido = patron.test(mail);
		if(valido==false){			
			alert("\nERROR e_mail no v·lido.\n");
			document.getElementById('email').focus();// 
			//return false;
		}
		else{return true; }
	}  
}

*/
/*
function salto(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;	
	if(tecla==13){
		if(origen=="email"){document.getElementById('b_abmC').focus();}
	}
}
*/
/*

*/
/*

function numeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	if(tecla==8 || tecla==37 || tecla==39 || tecla==46 || tecla==32 || tecla==9){return true; }
	if(tecla==13 || tecla==9){
		if(origen=="aaaa"){$('paginas').focus();}
		if(origen=="paginas"){$('ubicacion').focus();}
		if(origen=="ubicacion"){$('unidades').focus();}
		if(origen=="unidades"){$('isbn').focus();}
		if(origen=="paginaInd"){$('autorInd').focus();}
	}else{
		patron = /^[0123456789]+$/;
		te = String.fromCharCode(tecla);
		return patron.test(te);
	} 
}

function letras(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 
	var origen = o.id;	//alert(origen); return;
	if(tecla==37 || tecla==39 || tecla==46 || tecla==32 || tecla==9){return true; }
	
	if(tecla==8){
		if(origen=="editorial"){
			var edi = $('editorial').value; 
			edi = edi.substring(0,edi.length-1); 
			if(edi!=""){var datos = "editorial=" + edi;}
			else{var datos = "editorial=xyz"; }
			buscarEditorial(datos,"busca");
		}
		
		if(origen=="edi"){//viene de carga de ejemplar		
			var edi = $('edi').value; 
			edi = edi.substring(0,edi.length-1); 
			if(edi!=""){var datos = "editorial=" + edi;}
			else{var datos = "editorial=xyz"; }
			MostrarE(datos,"listar");
		}
		
		if(origen=="apellido"){
			var ape = $('apellido').value; 
			ape = ape.substring(0,ape.length-1); 
			if(ape!=""){var datos = "apellido=" + ape + "&nombre=" + $('nombre').value;}
			else{
				if($('nombre').value==""){var datos = "apellido=xyz&nombre=xyz" } 
				else{var datos = "nombre=" + $('nombre').value; }
			}
			//alert(datos);return;
			buscarAutor(datos,"busca");
		}
		
		if(origen=="nombre"){
			var nom = $('nombre').value; 
			nom = nom.substring(0,nom.length-1); 
			if(nom!=""){var datos = "nombre=" + nom + "&apellido=" + $('apellido').value;}
			else{
				if($('apellido').value==""){var datos = "apellido=xyz&nombre=xyz" } 
				else{var datos = "apellido=" + $('apellido').value; }
			}
			buscarAutor(datos,"busca");
		}
		
		
		if(origen=="ape"){ //viene de carga de ejemplar			
			var ap = $('ape').value; 
			ap = ap.substring(0,ap.length-1); 
			if(ap!=""){var datos = "apellido=" + ap;}
			else{var datos = "apellido=xyz"; }
			MostrarA(datos,"listar"); //ejemplares.js
		}
		
		
		return true;
	}
	
	
	
	
	
	if(tecla==13 || tecla==9){
		if(origen=="autor"){buscarU(); }		
		if(origen=="apellido"){$('nombre').focus(); }		
		if(origen=="nombre"){$('abmAutor').focus();}
		if(origen=="editorial"){$('abmEditorial').focus();}
		
	}else{
		patron =/[A-Za-z·¡È…ÌÕÛ”˙⁄Ò—\s]/;
		te = String.fromCharCode(tecla); 
		var resultado = patron.test(te);
		if(resultado==true){
			if(origen=="apellido"){
				var ape = $('apellido').value + te;
				var datos = "apellido=" + ape + "&nombre=" + $('nombre').value;
			}
			if(origen=="nombre"){
				var nom = $('nombre').value + te;
				var datos = "nombre=" + nom + "&apellido=" + $('apellido').value;
			}
			if(origen=="apellido" || origen=="nombre"){buscarAutor(datos,"busca"); }
			
			if(origen=="editorial"){
				var datos = "editorial=" + ($('editorial').value + te); 
				buscarEditorial(datos,"busca");
			}
			
			if(origen=="ape"){ //viene de carga de ejemplar			
				var datos = "apellido=" + ($('ape').value + te); 				
				MostrarA(datos,"listar"); //ejemplares.js
			}
			
			if(origen=="edi"){ //viene de carga de ejemplar			
				var datos = "editorial=" + ($('edi').value + te); 				
				MostrarE(datos,"listar"); //ejemplares.js
			}

		}//(resultado==true)
		return resultado;
		//return patron.test(te);
	} 
}

function solamenteNumeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen);
	//var eventReference = (typeof event !== "undefined")? event : event;
    if((tecla!=8 && (tecla < 48 || tecla > 57)) && tecla!=13 && tecla!=9) {
        return false;
    }else{
		if(tecla==13 || tecla==9){
			if(origen=="telefono"){document.getElementById('email').focus(); }
			//if(origen=="inventario"){
				//if(o.value!=""){buscarL();}
				//else{return false; }				
			//}
			if(origen=="ubicacion"){
				if(o.value!=""){buscarL();}
				else{return false; }				
			}
			if(origen=="inventarioMZ"){				
				//Busca en la tabla unidades de  Bib. MartÌn Zapata
				var inv = $('inventarioMZ').value;
				if(inv!=""){buscaMZ(inv); } //bmz.js
					
			}
			
		}else{return true; }	
	}	
}
*/