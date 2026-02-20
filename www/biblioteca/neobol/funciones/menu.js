// JavaScript Document
function armaMenuH(){
	//$('div#menuh').append("hola");
	$('#menuh').html('<ul id="navlist"></ul>');
	
	var mH = new Array("Inicio_#","Jurisprudencia_#","Fallos Judiciales_#","Salir_http://www.jus.mendoza.gov.ar");
	$.each(mH, function(i,v){
		var e = v.split("_");		
		var n = e[0]; //nombre 
		var w = e[1]; //direccion web		
		//alert(n + " " + w);
		var A = '<a + href="' + w + '">' + n + '</a>';
		var Li = '<li>'+A+'</li>'; //alert(Li);
		$('#navlist').append(Li);
						
	})
}
	/*
	
	
	$.each( { name: "John", lang: "JS" }, function(k, v){
   alert( "Key: " + k + ", Value: " + v );
 });
	
	var longH = mH.length;
	var Ul = new Element("ul", {"id": "navlist"});
	var Li = new Element("li", {});
	var A = new Element("a", {"class": "vacio_ini"}).update("&nbsp;");//inserto un primer link vacio
	Li.appendChild(A);
	Ul.appendChild(Li);
	for(i=0; i<longH; i++){
		var e = mH[i].split("_"); //elemento del vector mH
		var n = e[0]; //nombre 
		var w = e[1]; //direccion web		
		var Li = new Element('li',{});
		var A = new Element('a', {'target': '_blank', 'href': w}).update(n); 
		Li.appendChild(A);
		Ul.appendChild(Li);
	}
	var Li = new Element('li',{});
	var A = new Element('a', { 'class': 'vacio_fin' }).update("&nbsp;");//inserto un link final vacio
	Li.appendChild(A);
	Ul.appendChild(Li);
	$('menuh').appendChild(Ul);*/
//}

/*
function creaMenuH(){
	
	var longH = v_menuH.length;
	var Ul = new Element('ul', {});
	var Li = new Element('li',{});
	var A = new Element('a', { 'class': 'vacio_ini' }).update("&nbsp;");
	Li.appendChild(A);
	Ul.appendChild(Li);
	for(i=0; i<longH; i++){
		var Li = new Element('li',{});
		if(i!=3){var A=new Element('a', {'target': '_self', 'href': v_menuH_2[i]}).update(v_menuH[i]); }
		else{//para abrir plenarios, solamente en una página en blanco
			var A = new Element('a', {'target': '_blank', 'href': v_menuH_2[i]}).update(v_menuH[i]); 
		}
		Li.appendChild(A);
		Ul.appendChild(Li);
	}	
	var Li = new Element('li',{});
	var A = new Element('a', { 'class': 'vacio_fin' }).update("&nbsp;");
	Li.appendChild(A);
	Ul.appendChild(Li);
	$('menuHorizontal').appendChild(Ul);
}

function sMenu(t){//t:tabla
	nuevaConsulta();
	if(t!=""){
		// Obtenemos el elemento con id "menu"
		var el = $('menu'); //alert(el); return;
		// Elemento con tag A que hay dentro de 'el'
		var as = el.getElementsByTagName('a');
		//alert(as.length); return;
		// Recorrer el array de elementos para deseleccionar a cada uno
		for (var i=0; i<as.length; i++) {
			  as[i].style.color = '#003366'; 
			  as[i].style.backgroundColor = '#FAFAFA'; 
			  as[i].style.fontWeight = 'normal';
		}
	  	//Finalmente seleccionamos cambiando el estilo
		var as = $(t); //alert(as); return;
		as.style.color = '#FFF'; 
		as.style.backgroundColor = '#6699CC'; 
		as.style.fontWeight = 'bold';		
	}else{alert("ERROR");}//(tabla!="")	
	listTribunales(t); //listados.js
	verFormulario(t); //formulario.js
	return;
}

function nuevaConsulta(){	
	if($('esSql')){$('esSql').innerHTML = ""; }
	if($('botNav1')){$('botNav1').innerHTML = ""; }
	if($('botNav2')){$('botNav2').innerHTML = ""; }
	if($('botNeo1')){$('botNeo1').innerHTML = ""; }	
	if($('botNeo2')){$('botNeo2').innerHTML = ""; }	
	if($('info1')){$('info1').innerHTML = ""; }
	if($('info2')){$('info2').innerHTML = ""; }	
	if($('sonFichas')){$('sonFichas').innerHTML = ""; }
	if($('encontrados')){$('encontrados').innerHTML = ""; }	
	$('esRespuesta').style.display = "none";
	$('sonDatos').style.display = "block";
	$('bBusca').disabled = false;
}
*/