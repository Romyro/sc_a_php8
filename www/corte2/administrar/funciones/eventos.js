// JavaScript Document
function blurNumero(event){
	var e = $('expediente').value;
	if(e!=""){buscarExpte(e); }	
}


function blurTipo(event){
	var t = $('tipo').value;
	if(t=="0"){
		$('tipo').value = "S";
		//alert("\nSeleccionar Tipo de Resolución.\n");
		window.setTimeout(function(){document.getElementById('tipo').focus();}, 0);
	}
}


function blurUbica(event){
	var tipo = $('tipo').value;
	var libro = $('libro').value;
	var fojas = $('fojas').value;
	if(libro!=""){
		var l = libro.length;		
		while(l<3){libro = "0" + libro; l++; }		
	}
	if(fojas!=""){
		var l = fojas.length;		
		while(l<3){fojas = "0" + fojas; l++; }
	}
	if(tipo=="A"){u="LA"; }
	else{u="LS"; }
	
	libro = $('libro').value = libro;
	fojas = $('fojas').value = fojas;
	if(libro==""){libro="000"; }
	if(fojas==""){fojas="000"; }
	$('ubicacion').value = u + libro + "-" + fojas;	
}

function letnumsinacento(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	if(tecla==8 || tecla==37 || tecla==39 || tecla==46 || tecla==32 || tecla==9){return true; }
	if(tecla==13){
		if(origen=="voz"){buscaVoz(); }
	}else{
		patron = /^[0-9A-Za-zñÑ]+$/;
		te = String.fromCharCode(tecla);
		return patron.test(te);		
	}	
}



function letrasynumeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	if(tecla==8 || tecla==37 || tecla==39 || tecla==46 || tecla==32 || tecla==9){return true; }
	if(tecla==13 || tecla==9){
		if(origen=="caratula"){$('juez').focus(); return; }		
		if(origen=="juez"){$('ubicacion').focus(); return; }		
		if(origen=="ubicacion"){$('www').focus(); return; }		
		if(origen=="www"){$('babmF').focus(); return; }	
	}else{
		patron = /^[0-9A-Za-záÁéÉíÍóÓúÚñÑ]+$/;
		te = String.fromCharCode(tecla);
		return patron.test(te);		
	}	
}

function soloNumeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	if(tecla==8 || tecla==37 || tecla==39 || tecla==46 || tecla==32 || tecla==9){return true; }
	if(tecla==13){
		if(origen=="expediente"){$('fecha').focus(); }	
		if(origen=="libro"){$('fojas').focus(); }
		if(origen=="fojas"){$('www').focus(); }
			
			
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
		patron =/[A-Za-záÁéÉíÍóÓúÚñÑ\s]/;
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
			/*if(origen=="editorial_1"){
				var edi = $('editorial_1').value + te
				var datos = "editorial=" + edi;
				buscarEditorial(datos,"listar"); //editoriales.js
			}
			if(origen=="editorialM_1"){
				var edi = $('editorialM_1').value + te
				var datos = "editorial=" + edi;
				buscarEditorial(datos,"editar"); //editoriales.js
			}
			if(origen=="editorial_2"){
				var edi = $('editorial_2').value + te
				var datos = "editorial=" + edi;
				buscarEditorial(datos,"listar2"); //editoriales.js
			}
			if(origen=="apellido2"){
				var ape = $('apellido2').value + te;
				var datos = "apellido=" + ape;	
				buscarAutor(datos,"listar2");
			}*/
		}//(resultado==true)
		return resultado;
		//return patron.test(te);
	} 
}


function blurFecha(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla); return;
	//var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 
	var e = document.getElementById('expediente').value;
		if(e!=""){
			buscarExpte(e);				
		}//(e != "")
}

function valeFecha(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla); return;
	//var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	
    if((tecla!=8 && (tecla < 47 || tecla > 57)) && tecla!=13 && tecla!=32 && tecla!=37 && tecla!=39 &&  tecla!=45) {
        return false
    }//else{status=""; return true}	
	if(tecla==13){
		var e = document.getElementById('expediente').value;
		if(e!=""){
			buscarExpte(e);				
		}//(e != "")
	}
}

function stopEvent(elEvento) {
    if(!elEvento){elEvento = window.event; }
    if(elEvento.stopPropagation){elEvento.stopPropagation();
    }else{limpiar("f"); elEvento.cancelBubble = true;  }
}


