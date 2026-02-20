function losParametros(){
	
	var valido = false;
	
	var juez = "";
	if ( $("#filtro_juez").length > 0 ){
		 juez = $("#filtro_juez").text(); //alert(juez);
		 valido = true;
	}
	
	var materia = "";
	if ( $("#filtro_materia").length > 0 ) {
		materia = $("#filtro_materia").text();
		valido = true;
	}
		
	var tipoVoto = "v_tot";
	if ( document.getElementById("v_tot") ){ 
		var tipoVoto = $("#menuVotos a.active").attr("id"); 
		//alert(tipoVoto);
		if ( tipoVoto === undefined ) { 
			tipoVoto = "v_tot";
		}
	}
	
	var voces = "";
	//var Voces = document.getElementById("filtro_voces").getElementsByClassName("voz");
	//var Voces = $("#filtro_voces .voz");
	var Voces = $("#filtro_contenedor_voces .control .voz");
	
	for (var i = 0; i < Voces.length; i++) {
		if ( voces != "" ) { voces+= "#"; }
		voces+= Voces[i].id;
	}
	if ( voces != "" ) { valido = true; }
	
	var parametro = ""; 
	parametro+=  "&juez=" + encodeURIComponent(juez);
	parametro+=  "&materia=" + encodeURIComponent(materia);
	parametro+=  "&tipoVoto=" + encodeURIComponent(tipoVoto);
	parametro+=  "&voces=" + encodeURIComponent(voces);
	
	
	var fecha = $("#da_fecha").val();
	var causa = $("#da_causa").val().trim();
	var libro = $("#da_libro").val();
	var fojas = $("#da_fojas").val();
	var libre = $("#da_libre").val().trim();
	var compet = $("#da_compe").val();
	
	if ( fecha != "" ) { valido = true; }
	if ( causa != "" && causa.length > 3 ) { valido = true; }	
	if ( libro != "" && libro != "000" && fojas != "" && fojas != "000" ){ valido = true; } 
	if ( libre != "" && libre.length > 1 ) { valido = true; }	
	if ( compet != "" ) { valido = true; }
	
	parametro+= "&causa=" + encodeURIComponent(causa);
	parametro+= "&fecha=" + encodeURIComponent(fecha);
	parametro+= "&libro=" + encodeURIComponent(libro);
	parametro+= "&fojas=" + encodeURIComponent(fojas);
	parametro+= "&libre=" + encodeURIComponent(libre);
	parametro+= "&compet=" + encodeURIComponent(compet);
	
	
	return [valido, parametro];
}
