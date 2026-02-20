// JavaScript Document
var RubrosI = new Array ("DAÑO EMERGENTE", "DAÑO ESTETICO", "DAÑO MATERIAL", "DAÑO MORAL", "DAÑO PSICOLOGICO", "GASTOS MEDICOS", "INCAPACIDAD SOBREVINIENTE", "INCAPACIDAD SOBREVINIENTE FISICA", "INCAPACIDAD SOBREVINIENTE PSIQUICA", "LUCRO CESANTE", "PERDIDA DE CHANCE", "PERDIDA DE CHANCE DE SOBREVIDA" );

var Caracteres = new Array("ACC. LAB. (IN ITINERE)", "ACCIDENTE FERROVIARIO", "ACCIDENTE LABORAL", "ACOMPAÑANTE", "ACOSO SEXUAL", "ACTOS DISCRIMINATORIOS", "AMBULANCIA", "ANIMALES", "ARMA BLANCA", "ARMA DE FUEGO", "ASCENSORES", "AUTOPISTAS", "BIENES MATERIALES", "CALUMNIAS", "CARTELES", "CICLISTA", "CLINICAS PSIQUIATRICAS", "CONTAMINACION AMBIENTAL", "CUESTIONES DE VECINDAD", "DEFENSA DEL CONSUMIDOR", "DELITO", "DESOBEDIENCIA DE MANDA JUDICIAL", "DETENCION ARBITRARIA", "DIVORCIO", "EDIFICIOS E INMUEBLES", "ELECTROCUCION", "ENFERMEDAD LABORAL", "ENTIDADES FINANCIERAS", "ESCUELAS Y ESTABLECIMIENTOS EDUCATIVOS", "ESPECTACULOS E INSTALACIONES DEPORTIVAS", "ESTABLECIMIENTOS HOSPITALARIOS, SANATORIOS", "FILIACION", "GERIATRICOS", "INCUMPLIMIENTO CONTRACTUAL", "INCUMPLIMIENTO DE UNA MANDA JUDICIAL", "INJURIAS", "INMUEBLES", "INTOXICACION ", "LOCALES COMERCIALES", "MEDIOS DE COMUNICACION", "MEDIOS DE COM. - CALUMNIAS E INJURIAS", "MEDIOS DE COM. - FOTOS - IMAGEN", "MEDIOS DE DOM. - NOTICIAS INEXACTAS", "MOTOCICLISTA", "NATATORIOS Y ASFIXIA POR INMERSION (NO EN ESCUELAS)", "OBRA EN CONTRUCCION", "OTRAS ACTIVIDADES COMERCIALES", "OTRAS CATEGORIAS", "OTRAS RESPONSABILIDADES PROFESIONALES", "OTROS ACCIDENTES", "PARQUES DE DIVERSIONES", "PARQUES Y FIESTAS INFANTILES", "ACCIDENTE VIAL - PEATON", "PRESTACIONES MEDICAS", "PRODUCTOS ELABORADOS", "PROMESA DE MATRIMONIO", "PROPIEDAD INTELECTUAL", "RESP. MEDICA", "RESP. MEDICA - AUXILIARES DE LA MEDICINA", "RESP. MEDICA - CENTROS MEDICOS", "RESP. MEDICA - CIRUGIA ESTETICA", "RESP. MEDICA - DIAGNOSTICO - TRATAMIENTO", "RESP. MEDICA - MALA PRAXIS", "RESP. MEDICA - OBLITO", "RESP. MEDICA - ODONTOLOGIA", "RESP. MEDICA - OFTALMOLOGIA", "RESP. MEDICA - OTORRINOLARINGOLOGO", "RESP. MEDICA - PARTO", "RESPONSABILIDAD PROFESIONAL", "RESTAURANTES Y BARES", "RESTOS MORTALES", "RIÑAS", "SALONES DE FIESTAS Y DISCOTECAS", "SUPERMERCADOS", "TRANSPORTE BENEVOLO", "VIA PUBLICA (CALLES, VEREDAS, POZOS, ETC)", "ACCIDENTE VIAL", "ACCIDENTE VIAL - CONDUCTOR", "ACCIDENTE VIAL - PASAJERO", "LESIONES", "VALOR VIDA");

var psiquis = new Array("Atención","Sensopercepción","Pensamiento","Memoria","Cociencia","Afectividad","Actividad","Dos o más", "Depresión", "Nuerosis", "Ansiedad", "Varios"); 
var cabeza = new Array("Cráneo","Cara","Ojos","Boca","Nariz","Orejas","Cerebro y cerebelo","Cuero cabelludo","Cuello");
var sentidos = new Array("Vista","Gusto","Olfato","Oido","Equilibrio","Tacto","Voz");
var miembro_sup = new Array("Hombro","Antebrazo","Codo","Brazo","Muñeca","Mano","Pulgar","Otros dedos","Dos o más miembros superiores");
var miembro_inf = new Array("Cadera","Muslo","Rodilla","Tibia","Perone","Tobillo","Pie","Talón","Dedos","Dos o más miembros inferiores");
var glandulas = new Array("Hipófisis","Tiroides", "Paratiroides","Timo","Mamarias","Páncreas","Vesícula biliar","Suprarenales","Sistema Inmunológico incluye SIDA","Gonadas y Procreación","Sexualidad","Dos o más") ;
var tronco = new Array("Columna vertebral","Espalda","Costilla","Clavícula","Esternón","Omóplato","Tórax","Cervical","Abdomen","Diafragma","Pelvis","Sacro y coxis","Lumbar");
var organos = new Array("Laringe","Faringe","Corazón","Pulmón","Esófago","Estómago","Intestino","Hígado","Vesícula Biliar","Aparato genito-urinarinario","Riñon y vejiga","Bazo","Dos o más");
var Vector = new Array();

function armaRubrosI(){
	var rub = document.getElementById('rubroL');
	var opt = document.createElement("option");
	opt.value = "Seleccionar";
	opt.text = "Seleccionar";	
	try{// for IE earlier than version 8
		rub.add(opt,rub.options[null]);
  	}catch(e){rub.add(opt,null); }
	longi = RubrosI.length;
	if(longi>0){
		RubrosI.sort();
		for(i=0;i<longi;i++){
			var ele = RubrosI[i];			
			opt = document.createElement("option");
			opt.value = ele;
			opt.text = ele;						
			try{rub.add(opt,rub.options[null]);// for IE earlier than version 8
  			}catch(e){rub.add(opt,null); }				
		}//for			
	}//(longi>0)		
}

function armaCaracter(){
	var s_caracter = document.getElementById('caracter');
	var opt = document.createElement("option");
	opt.value = "Seleccionar";
	opt.text = "Seleccionar";	
	try{// for IE earlier than version 8
		s_caracter.add(opt,s_caracter.options[null]);
  	}catch(e){s_caracter.add(opt,null); }
	longi = Caracteres.length; //alert(longi);
	if(longi>0){
		Caracteres.sort();
		for(i=0;i<longi;i++){
			var ele = Caracteres[i];			
			opt = document.createElement("option");
			opt.value = ele;
			opt.text = ele;						
			try{s_caracter.add(opt,s_caracter.options[null]);// for IE earlier than version 8
  			}catch(e){s_caracter.add(opt,null); }	
		}//for			
	}//(longi>0)			
}

function verEspecifico(event){
	var tipo = document.getElementById('lugar').value; tipo = tipo.toLowerCase(); //alert(tipo);	
	var especifico = document.getElementById('especifico');
	borraHijos(especifico);
	document.getElementById('secuelas').value = "";
	var opt = document.createElement("option");
	opt.value = "Seleccionar";
	opt.text = "Seleccionar";	
	try{// for IE earlier than version 8
		especifico.add(opt,especifico.options[null]);
  	}catch(e){especifico.add(opt,null); }
	var longi = 0;
	switch(tipo){
		case "psiquis": Vector = psiquis; break;
		case "cabeza": Vector = cabeza; break;
		case "sentidos": Vector = sentidos; break;
		case "miembro superior diestro": Vector = miembro_sup; break;
		case "miembro superior no diestro": Vector = miembro_sup; break;
		case "miembro inferior diestro": Vector = miembro_inf; break;
		case "miembro inferior no diestro": Vector = miembro_inf; break;
		case "glandulas": Vector = glandulas; break;
		case "tronco": Vector = tronco; break;
		case "organos": Vector = organos; break;
		default: Vector = ""; especifico.style.display = "none"; break;		
	}	
	longi = Vector.length; //alert(longi);	
	if(longi>0){
		Vector.sort();
		for(i=0;i<longi;i++){
			var ele = Vector[i];			
			opt = document.createElement("option");
			opt.value = ele;
			opt.text = ele;						
			try{especifico.add(opt,especifico.options[null]);// for IE earlier than version 8
  			}catch(e){especifico.add(opt,null); }	
		}//for			
	}//(longi>0)		
}

function agregaIncapacidad(){
	var linea = ""; 
	var anteriores =  document.getElementById('losRubrosL').innerHTML;
	var rubro = document.getElementById('rubroL').value; 
	if(rubro=="Seleccionar"){return; 
	}else{
		if(!document.getElementById(rubro)){			
			var monto = document.getElementById('monto').value; monto = monto.trim();
			var porcentaje = document.getElementById('porcentaje').value; porcentaje = porcentaje.trim();
			if(monto!=""){monto = " -  $" + monto; }
			if(porcentaje!=""){porcentaje = " - " + porcentaje + "%"; }
			linea = '<span id="'+ rubro +'" class="listado">';
			linea+= rubro + monto + porcentaje;
			linea+= ' - <a onclick="eliminaIncap(\'' +rubro+ '\')">Eliminar</a><br></span>';	
			if(anteriores==""){document.getElementById('losRubrosL').innerHTML = linea;}
			else{document.getElementById('losRubrosL').innerHTML+= linea; }			
		}
	}
}

function eliminaIncap(incap){
	var nodo = document.getElementById(incap);
	borraHijos(nodo);	
	var padre = nodo.parentNode; //buscar padre
	padre.removeChild(nodo);
	document.getElementById('observaciones').focus();
	return;
}

function leerLosRubrosL(){
	var todos = "";
	var nodo = document.getElementById('losRubrosL');	
	var RubrosL = getElementsByClass(nodo,"listado","*");
	var long = RubrosL.length;
	for(i=0;i<long;i++){
		var rubro = ""; var monto = ""; var porcentaje = "";
		var id = RubrosL[i].id;
		var contenido = document.getElementById(id).innerHTML; 
		var Contenido = contenido.split("-");
		rubro = Contenido[0].trim();
		//Buscar si hay monto
		var pesos = contenido.indexOf("$");
		if(pesos>0){
			var Monto = contenido.split("$");
			monto = Monto[1];
			var esMonto = monto.split("-"); 
			monto = esMonto[0].trim();			
		}
		//Buscar si hay porcentaje
		var porciento = contenido.indexOf("%");
		if(porciento>0){
			//vectorizar
			var Aux = contenido.split("-");
			var lAux = Aux.length;
			for(j=0;j<lAux;j++){
				var elemento = Aux[j];
				var porc = elemento.indexOf("%");
				if(porc>0){
					porcentaje=elemento.substring(0,porc); 
					porcentaje = porcentaje.trim();
				}
			}
		}
		if(todos==""){todos = rubro + "&&" + monto + "&&" + porcentaje; }
		else{todos+= "|" + rubro + "&&" + monto + "&&" + porcentaje; }
	}//for	
	return todos;
	
}


function agregaLugar(){
	var especifico = ""; var secuelas = ""; var todo = ""; var lug_esp = "";
	var lugar = document.getElementById('lugar').value;
	if(lugar=="Seleccionar"){return;
	}else{
		lug_esp = lugar;
		especifico = document.getElementById('especifico').value;
		if(especifico=="Seleccionar"){especifico=""; }
		lug_esp+= "_" + especifico;
		if(especifico!=""){especifico= ": " + especifico; }
		secuelas = document.getElementById('secuelas').value; secuelas = secuelas.trim();
		if(secuelas!=""){
			var uno = secuelas.charAt(0);
			uno = uno.toUpperCase();
			secuelas = secuelas.replace(secuelas.charAt(0),uno);
			document.getElementById('secuelas').value = secuelas;	
			secuelas = " - " + secuelas;
		}else{secuelas=""; }
	}
	if(!document.getElementById(lug_esp)){		
		var eslink = '<span id="'+ lug_esp +'" class="listado">'+lugar + especifico + secuelas;
		eslink+= ' - <a onclick="eliminaLugEsp(\'' +lug_esp+ '\')">Eliminar</a><br></span>';
		var anterior = document.getElementById('losLugares').innerHTML;
		document.getElementById('losLugares').innerHTML = anterior + eslink
	}		
}

function eliminaLugEsp(lug_esp){
	var nodo = document.getElementById(lug_esp);
	borraHijos(nodo);	
	var padre = nodo.parentNode; //buscar padre
	padre.removeChild(nodo);
	document.getElementById('rubroL').focus();
	return;
}

function leerLosLugares(){
	var nodo = document.getElementById('losLugares');	
	var n = nodo.innerHTML;
	if(n==""){return ""; }
	var Todo = getElementsByClass(nodo,"listado","*");
	var long = Todo.length;
	var todos = "";
	for(i=0;i<long;i++){
		var lug = ""; var esp = ""; var sec = "";
		var ide = Todo[i].id;
		var contenido = document.getElementById(ide).innerHTML;
		var dospuntos = contenido.indexOf(":");
		if(dospuntos>0){//hay especifico
			var Contenido = contenido.split(":");
			lug = Contenido[0];
			esp = Contenido[1].trim();
			//Buscar si hay secuelas
			var guion = esp.indexOf("-");
			if(guion>1){//hay secuelas
				var primerguion = esp.search("-");
				var esEsp = esp.substring(0,primerguion);
				sec = esp.substring(primerguion+1); sec = sec.trim();
				var Sec = sec.split("<"); sec = Sec[0].trim();
				esp = esEsp.trim();
			}else{//(guion>1) no hay secuelas
				var Esp = esp.split("<"); esp = Esp[0].trim();
			}//(guion>1)		
		}else{//(dospuntos>0) NO hay especifico
			//Buscar si hay secuelas
			var Parche = contenido.split("-");
			var lParche = Parche.length;
			if(lParche>2){
				var guion = contenido.indexOf("-");
				if(guion>0){//hay secuelas
					var primerguion = contenido.search("-");
					var esLug = contenido.substring(0,primerguion);
					sec = contenido.substring(primerguion+1); sec = sec.trim();
					var Sec = sec.split("- <"); sec = Sec[0].trim();
					lug = esLug.trim();				
				}//(guion>0)			
			}else{//(lParche>2 )NO hay secuelas
				var Lug = contenido.split("<"); 
				sec = ""; esp = "";
				lug = Lug[0].trim();
			}
		}//(dospuntos>0)
		var listo = lug + "&&" + esp + "&&" + sec; listo = listo = listo.trim();
		var longl = listo.length;
		var fin = listo.lastIndexOf("-");
		//alert("Fin " + fin);
		//alert("long " + longl); 
		var resta = listo.length - listo.lastIndexOf("-");
		if(resta==1){listo = listo.substring(0,fin); }
		if(todos==""){todos = listo; }
		else{todos+= "|" + listo; }
	}//for		
	return todos;
}

function verTribunal(t){
	var nombre = ""
	var tri = "";
	switch(t){
		case "1SC1": nombre = "SUPREMA CORTE DE JUSTICIA - SALA UNO"; break;
		case "1SC2": nombre = "SUPREMA CORTE DE JUSTICIA - SALA DOS"; break;
		default: nombre = "SUPREMA CORTE DE JUSTICIA" ; break;		
	}
	document.getElementById('nombreTri').innerHTML = nombre;
	document.getElementById('tribunal').innerHTML = t;
	return;
}


function verCarga(event){
	/*var evento = window.event || event; alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	*/
	var valor = document.getElementById('caracter').value; //alert(valor);
	switch (valor){		
		case "Seleccionar": 
			alert("\nSeleccionar Caracter\n"); 
			document.getElementById('caracter').focus(); 
		break
		case "VALOR VIDA": document.getElementById('lasLesiones').style.display = "none"; break;
		default: document.getElementById('lasLesiones').style.display = "block"; break;
	}
	return;
}
