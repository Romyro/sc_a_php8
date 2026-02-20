// PIE
function armarPie(){

	var pie = document.createElement("div");
	pie.setAttribute('class','pie_interno');
	
	var row = document.createElement("div");
	row.setAttribute('class','row');
	
	var div1 = document.createElement("div");
	div1.setAttribute('class','c33 izq');
	
	var img = document.createElement('img');
	img.src = 'images/logo2.png';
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
	//var p = document.createElement('p');
//	var t = document.createTextNode('&#xA0;'); 
//	p.appendChild(t);	
//	div3.appendChild(p);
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
	//var p = document.createElement('p');
//	var t = document.createTextNode('&#160;'); 
//	p.appendChild(t);	
//	div3.appendChild(p);	

	var br = document.createElement('br');
	div3.appendChild(br);
	var br = document.createElement('br');
	div3.appendChild(br);
	row.appendChild(div3);
	
	pie.appendChild(row);
	
	$('esPie').appendChild(pie);
	return;
	
}


