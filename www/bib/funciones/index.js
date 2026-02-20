// MENU PRINCIPAL
var Menu = new Array(
	"INSTITUCIONAL_http://jusmendoza.gob.ar/",
	"DEPENDENCIAS_1",
	"FUEROS_1",
	"INFORMACION_1",
	"PROFESIONALES_1",
	"LINKS DE INTERES_http://jusmendoza.gob.ar/linksdeinteres/",
	"DATOS ABIERTOS_http://jusmendoza.gob.ar/portal-datos-abiertos/",
	"INTRANET_http://www.jus.mendoza.gov.ar/inicio?p_p_state=maximized&p_p_mode=view&saveLastPath=false&_58_struts_action=%2Flogin%2Flogin&p_p_id=58&p_p_lifecycle=0&_58_redirect=%2Fusuario"			  
);
	
var DEPENDENCIAS = new Array(
	"Oficinas Administrativas|http://supremacorte.jusmendoza.gob.ar/",
	"Registros Públicos y Archivo Judicial|http://jusmendoza.gob.ar/direccion-de-registros-publicos-y-archivo-judicial/",
	"Consejo de la Magistratura|http://consejomagistratura.jusmendoza.gob.ar/",
	"Junta Electoral|#",
	"Jury de Enjuiciamiento|#"
);
								 
var FUEROS = new Array("Civil|#",
	"Concursal|#",
	"Contravencional y de Paz|#",
	"Familia|#",
	"Laboral|http://jusmendoza.gob.ar/fuero-laboral-%c2%b7-inicio-micrositio/",
	"Paz|#",
	"Penal Colegiado|http://jusmendoza.gob.ar/fuero-penal-inicio/",
	"Penal Juvenil|#",
	"Tributario|#"
);	



function menuPpal_jquery(){
	var i = 0;
	var j = 0;		
	
	for(i=0; i < Menu.length; i++){
		var M = Menu[i].split("_");
		if(isNaN(M[1])){			
			var a = $("<a>");
			a.attr("href", M[1]);
			a.attr("target", "_self");	
			a.text(M[0]);			
			$('#esTopnav').append(a);
		}else{	
			var div = $("<div>");
			div.addClass("dropdown");
			
			var button = $("<button>");
			button.addClass("dropbtn");
			button.text(M[0]);
			div.append(button);	
			
			div2 = $("<div>");
			div2.addClass("dropdown-content");
			
			var S = new Array(); // S=submenu
			switch(M[0]){
				case "DEPENDENCIAS": S = DEPENDENCIAS; break;
				case "FUEROS": S = FUEROS; break;
				default: var S = new Array(); break;
			}
			
			for(j=0; j < S.length; j++){
				var Sub = S[j].split("|");
				var a2 =  $("<a>");
				a2.attr('href', Sub[1]);
				a2.text(Sub[0]);				
				div2.append(a2);
			} // for j
			
			div.append(div2);							
			$('#esTopnav').append(div);
		}
	} // for i
	var a = $("<a>");
	a.attr('href','javascript:void(0)');
	a.addClass('icon');	
//	a.onclick = function(){menuResponsive_jquery();}
	a.click(function(){menuResponsive();});
	var ii = $("<i>");
	ii.addClass('fas fa-bars');
	a.append(ii);
	$('#esTopnav').append(a);
	return;
}


function menuPpal(){								 
	var i = 0;
	var j = 0;					
	for(i=0; i < Menu.length; i++){
		var M = Menu[i].split("_");
		if(isNaN(M[1])){
			var a = document.createElement("a");
			a.setAttribute('href', M[1]);
			a.setAttribute('target', '_self');	
			var t = document.createTextNode(M[0]); 	
			a.appendChild(t); //agrego nombre
			$('esTopnav').appendChild(a);
		}else{	
			var div = document.createElement("div");
			div.setAttribute('class','dropdown');	
			var button = document.createElement("button");
			button.setAttribute('class','dropbtn');
			var t = document.createTextNode(M[0]); 
			button.appendChild(t);
			div.appendChild(button);			
			
			div2 = document.createElement("div");
			div2.setAttribute('class','dropdown-content');
			
			var S = new Array(); // S=submenu
			switch(M[0]){
				case "DEPENDENCIAS": S = DEPENDENCIAS; break;
				case "FUEROS": S = FUEROS; break;
				default: var S = new Array(); break;
			}
			
			for(j=0; j < S.length; j++){
				var Sub = S[j].split("|");
				var a2 = document.createElement("a");
				a2.setAttribute('href', Sub[1]);
				var t2 = document.createTextNode(Sub[0]);
				a2.appendChild(t2);
				div2.appendChild(a2);
			} // for j
			
			div.appendChild(div2);	
						
			$('esTopnav').appendChild(div);
		}
	} // for i
	var a = document.createElement("a");
	a.setAttribute('href','javascript:void(0)');
	a.setAttribute('class','icon');
	a.onclick = function(){menuResponsive();}
	var ii = document.createElement("i");
	ii.setAttribute('class','fas fa-bars');
	a.appendChild(ii);
	$('esTopnav').appendChild(a);
	return;
}


function menuResponsive(){
	var x = document.getElementById("esTopnav");
  	if(x.className === "topnav") {x.className += " responsive"; } 
	else{x.className = "topnav"; }
}

// PIE

function armarPie_jquery(){

	var pie = $("<div>");
	pie.attr('class','pie_interno');
	
	var row = $("<div>");
	row.attr('class','row');
	
	var div1 = $("<div>");
	div1.addClass('c33 izq');
	
	var img = $('<img>');
	img.attr('width', 320);
    img.attr('height', 'auto');
    img.attr('src', '/../bib/images/logo2.png');
	
	//img.src = '/../bib/images/logo2.png';
//	img.setAttribute('width', '320');
//	img.setAttribute('height', 'auto');
	img.alt = 'Poder Judicial';
	div1.append(img);
	
	var p = $('<p>');
	//var t = document.createTextNode('Avda. España 480 - Ciudad de Mendoza\u00A0República Argentina'); 
	p.text('Avda. España 480 - Ciudad de Mendoza\u00A0República Argentina');	
	div1.append(p);	
	row.append(div1);
	
	var div2 = $("<div>");
	div2.attr('class','c33 cen');
	var p = $('<p>');
	p.attr('class','telefono');
	p.text('0800-666-5878'); 
	div2.append(p);
	var p = $('<p>');	
	//var t = document.createTextNode('Lunes a Viernes de 8 a 21 hs.'); 
	p.text('Lunes a Viernes de 8 a 21 hs.');	
	div2.append(p);
	row.append(div2);
	
	var div3 = $("<div>");
	div3.attr('class','c34 bordVert');
	var p = $('<p>');
	//var t = document.createTextNode('Contacto con la Ciudadanía'); 
	p.text('Contacto con la Ciudadanía');	
	div3.append(p);
	var br = $('<br>');
	div3.append(br);
	var a = $("<a>");
	a.attr('class','correobib');
	a.attr('href','mailto:biblioteca@jus.mendoza.gov.ar');
	var ii = $('<i>');
	ii.attr('class','far fa-envelope icon');
	a.append(ii);	
	var span = $("<span>");
	span.attr('class','correotxt');
	//var t = document.createTextNode('biblioteca@jus.mendoza.gov.ar'); 
	span.text('biblioteca@jus.mendoza.gov.ar');
	a.append(span);	
	div3.append(a);	
	var br = $('<br>');
	div3.append(br);
	var br = $('<br>');
	div3.append(br);
	row.append(div3);
	
	pie.append(row);
	
	$('#esPie').append(pie);
	return;
	
}

function armarPie(){

	var pie = document.createElement("div");
	pie.setAttribute('class','pie_interno');
	
	var row = document.createElement("div");
	row.setAttribute('class','row');
	
	var div1 = document.createElement("div");
	div1.setAttribute('class','c33 izq');
	
	var img = document.createElement('img');
	img.src = '/../bib/images/logo2.png';
	img.setAttribute('width', '320');
	img.setAttribute('height', 'auto');
	img.alt = 'Poder Judicial';
	div1.appendChild(img);
	
	var p = document.createElement('p');
	var t = document.createTextNode('Avda. España 480 - Ciudad de Mendoza\u00A0República Argentina'); 
	p.appendChild(t);	
	div1.appendChild(p);	
	row.appendChild(div1);
	
	var div2 = document.createElement("div");
	div2.setAttribute('class','c33 cen');
	var p = document.createElement('p');
	p.setAttribute('class','telefono');
	var t = document.createTextNode('0800-666-5878'); 
	p.appendChild(t);	
	div2.appendChild(p);
	var p = document.createElement('p');
	var t = document.createTextNode('Lunes a Viernes de 8 a 21 hs.'); 
	p.appendChild(t);	
	div2.appendChild(p);
	row.appendChild(div2);
	
	var div3 = document.createElement("div");
	div3.setAttribute('class','c34 bordVert');
	var p = document.createElement('p');
	var t = document.createTextNode('Contacto con la Ciudadanía'); 
	p.appendChild(t);	
	div3.appendChild(p);
	var br = document.createElement('br');
	div3.appendChild(br);
	var a = document.createElement("a");
	a.setAttribute('class','correobib');
	a.setAttribute('href','mailto:biblioteca@jus.mendoza.gov.ar');
	var ii = document.createElement('i');
	ii.setAttribute('class','far fa-envelope icon');
	a.appendChild(ii);	
	var span = document.createElement("span");
	span.setAttribute('class','correotxt');
	var t = document.createTextNode('biblioteca@jus.mendoza.gov.ar'); 
	span.appendChild(t);
	a.appendChild(span);	
	div3.appendChild(a);	
	var br = document.createElement('br');
	div3.appendChild(br);
	var br = document.createElement('br');
	div3.appendChild(br);
	row.appendChild(div3);
	
	pie.appendChild(row);
	
	$('esPie').appendChild(pie);
	return;
	
}
