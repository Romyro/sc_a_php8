// JavaScript Document

function blurNumero(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen);
	
}
function soloNumDeci(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	//var eventReference = (typeof event !== "undefined")? event : event;
	var origen = o.id;	//alert(origen);	
	//teclas
	// -> 39; <- 37; borra hacia izquierda 8; flecha hacia abajo 40; flecha hacia arriba 38;
	// enter 13; tabulador 9; escape 27; coma 44, punto 46
	//
   if((tecla!=8 && (tecla < 48 || tecla > 57)) && tecla!=13 && tecla!=37 && tecla!=39 && tecla!=9 && tecla!=27 && tecla!=44){
        return false;
    }else{		
	}
}

function soloNumeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen);
	var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
	//teclas
	// -> 39; <- 37; borra hacia izquierda 8; flecha hacia abajo 40; flecha hacia arriba 38;
	// enter 13; tabulador 9; escape 27;
	//
   if((tecla!=8 && (tecla < 48 || tecla > 57)) && tecla!=13 && tecla!=37 && tecla!=39 && tecla!=9 && tecla!=27){
        return false;
    }else{		
		if(tecla==13){
			if(origen=='numero'){
				var n = document.getElementById('numero').value;
				if(n!=""){//n="numero="+n
					buscaI("numero="+n+"&accion=editar"); //busquedasI.js
				}//(n!="")
			}	
		}//(tecla==13)
		/*if(tecla==13){
			if(origen=='numero'){var e = document.getElementById('numero').value; }			
			if(e!= ""){
				// 1- Sacar espacios blancos demás 
				e = e.replace(/^\s+|\s+$/ig,"");
				e = e.replace(/\s{1,}/ig,"");	
				// 2- Sacar puntos o comas
				e = e.replace(/\,|\./ig,"");
				// 3- Ver si hay más de un número
				var ee = e.split("/");
				if(origen=='numero'){document.getElementById('numero').value = ee[0]; }
				if(ee.length >1){
					var mensaje = "\n" + "El número: " + ee[0] + " es correcto??.\n";
					var r = confirm(mensaje);
					if(r!=true){
						if(origen=='numero'){document.getElementById('numero').focus(); }
						return;
					}else{
						if(origen=='numero'){Editar(e); }					}
				}else{//(ee.length >1)
					if(origen=='numero'){buscarExpte(e); }		
					if(origen=='numeroI'){							
					}//(origen=='numeroI')
				}//(ee.length >1)
			}//(e != "")		
		}else{//(tecla==13)
			status="";
			return true;
		}//(tecla==13)	
		*/
	}	
}
/*
function blurFecha(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla); return;
	//var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 
	var e = document.getElementById('numero').value;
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
		var e = document.getElementById('numero').value;
		if(e!=""){
			buscarExpte(e);				
		}//(e != "")
	}
}



function soloNumerosI(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen);
	var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
    if((tecla!=8 && (tecla < 48 || tecla > 57)) && tecla!=13) {
        return false;
    }else{
		if(tecla==13){
			if(origen=='numeroI'){
				var e = document.getElementById('numeroI').value;
				if(e != ""){
					// 1- Sacar espacios blancos demás 
					e = e.replace(/^\s+|\s+$/ig,"");
					e = e.replace(/\s{1,}/ig,"");	
					// 2- Sacar puntos o comas
					e = e.replace(/\,|\./ig,"");
					// 3- Ver si hay más de un número
					var ee = e.split("/");
					document.getElementById('numeroI').value = ee[0];					
					if(ee.length >1){
						var mensaje = "\n" + "El número: " + ee[0] + " es correcto??.\n";
						var r = confirm(mensaje);
						if(r!=true){
							document.getElementById('numeroI').focus();
							return;
						}else{buscarExpteI(e);}			
					}else{buscarExpteI(e);}			
				}//(e != "")
			}//(origen.id=='numero')						
		}else{
			status="";
			return true;
		}//(tecla==13)	
	}	
}

function stopEvent(elEvento) {
    if(!elEvento){elEvento = window.event; }
    if(elEvento.stopPropagation){elEvento.stopPropagation();
    }else{limpiar("f"); elEvento.cancelBubble = true;  }
}

*/
