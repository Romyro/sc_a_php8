// JavaScript Document
function armaMenuH(){//return;
	//$('div#menuh').append("hola");
	//document.getElementById('menuh').innerHTML.'<ul id="navlist"></ul>';
	//$('#menuh').html('<ul id="navlist"></ul>');
	
	var mH = new Array("Inicio_/biblioteca/boletines2/index.php","Jurisprudencia_http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php","Salir_http://wwwjuri.jus.mendoza.gov.ar");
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
