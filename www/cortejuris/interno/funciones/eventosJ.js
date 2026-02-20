// JavaScript Document

function esDecimal(event){
	//teclas 
	// "."=46, ","=44, 
	// "<-"=37, "->"=39,
	// "0"=48, "1"=49, "2"=50, "3"=51, "4"=52, "5"=53, "6"=54, "7"=55, "8"=56, "9"=57
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen);
    if((tecla!=8 && (tecla < 48 || tecla > 57)) && tecla!=13 &&  tecla!=44 && tecla!=37 && tecla!=39) {
        return false;
    }else{
		if(tecla==13){
			if(origen=="monto"){document.getElementById('porcentaje').focus(); }
			if(origen=="porcentaje"){document.getElementById('observaciones').focus(); }
		}
	}
}

function aMiles(event){
	var evento = window.event || event; //alert(evento);
	//var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen);
	var acumulador = ""; var final = ""; var nn =""; 
	if(origen=="monto"){		
		var numero = document.getElementById(origen).value;
		if(numero!=""){
			//Buscar punto de mil
			var pto = /\./g;
			var haypto = pto.test(numero); // alert(haypto); //return;
			if(haypto==true){return; }
			else{
				var miles = numero.split(","); //alert(miles[0]); alert(miles[1]); return;
				var entero = miles[0]; entero = parseInt(entero,10);
				entero = entero.formatNum();   
				entero = entero.toString(); //alert(entero); return;
				var decimal = "00";
				if(miles[1]){decimal = miles[1];}
				var final = entero + "," + decimal;
				document.getElementById(origen).value = final;
			}
		}//(numero!="")
	}//(origen=="monto")
}

function blurNumero(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var num = document.getElementById('numero').value; //alert(num);
	//var visibles = "";
	//alert(ieVer);
	//if(ieVer>0){visibles = document.getElementById('esFallo').style.visibility; }
	//else{visibles = document.getElementById('esFallo').style.display; }
	//alert(visibles);
	//if(visibles!="block") && e!=""){
	if(num!=""){
		var tribunal = document.getElementById('tribunal').innerHTML; //alert(tribunal);
		if(tribunal==""){alert("\nERROR GRAVE: Tribunal no definido.\n"); return; }
		var datos = "tribunal=" + tribunal + "&numero=" + num + "&accion=verFS"; //alert(datos);
		buscaJ(datos);  //buscarJ.js		
	}
}

function soloNumeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen);
	//var eventReference = (typeof event !== "undefined")? event : event;
    if((tecla!=8 && (tecla < 48 || tecla > 57)) && tecla!=13) {
        return false;
    }else{
		if(tecla==13){
			document.getElementById('fecha').focus(); 
		}else{//(tecla==13)
			status="";
			return true;
		}//(tecla==13)	
	}	
}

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

