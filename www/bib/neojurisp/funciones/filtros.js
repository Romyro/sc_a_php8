function losFiltros(){
 
	var filtros = "";
		
	var materia = "";	
	if ( document.getElementById("materia") && document.getElementById("materia").innerHTML != "" ) { 
		materia = document.getElementById("materia").innerHTML;
	} 
	
//	var juez = "";	
//	if ( document.getElementById("juez") && document.getElementById("juez").innerHTML != "" ) { 
//			juez = document.getElementById("juez").innerHTML;		
//	} 
//	
//	var minoria = "";	
//	if ( document.getElementById("minoria") && document.getElementById("minoria").innerHTML != "" ) { 
//			minoria = document.getElementById("minoria").innerHTML;		
//	} 
//	
//	var adhiereP = "";
//		var adP = document.getElementById("filtroAdhiereP");
//		var sp = adP.getElementsByTagName("span");
//		for ( var ii = 0; ii < sp.length; ii++ ){
//			if ( adhiereP == "" ){ adhiereP = sp[ii].innerHTML; }
//			else { adhiereP+= "|" + sp[ii].innerHTML; }			
//		}
//	
//	var disidente = "";	
//	if ( document.getElementById("disidente") && document.getElementById("disidente").innerHTML != "" ) { 
//			disidente = document.getElementById("disidente").innerHTML;		
//	} 
//	
//	var adhiereD = "";	
//	if ( document.getElementById("adhiereD") && document.getElementById("adhiereD").innerHTML != "" ) { 
//			adhiereD = document.getElementById("adhiereD").innerHTML;		
//	} 
//	
//	var ampliatorio = "";	
//	if ( document.getElementById("ampliatorio") && document.getElementById("ampliatorio").innerHTML != "" ) { 
//			ampliatorio = document.getElementById("ampliatorio").innerHTML;		
//	}  
//	
//	var adhiereA = "";	
//	if ( document.getElementById("adhiereA") && document.getElementById("adhiereA").innerHTML != "" ) { 
//			adhiereA = document.getElementById("adhiereA").innerHTML;		
//	} 
//	
//	var otroVoto = "";	
//	if ( document.getElementById("otroVoto") && document.getElementById("otroVoto").innerHTML != "" ) { 
//			otroVoto = document.getElementById("otroVoto").innerHTML;		
//	} 
	
	var jueces = "";
	if ( document.getElementById("filtroJuez").hasChildNodes() == true ) { 
		jueces = leerJueces(); //alert(jueces); //return;
	} 	  
	
	var tipoVoto = "";
	if ( document.getElementById("tipoVoto") && document.getElementById("tipoVoto").innerHTML != "" ) { 
		tipoVoto = document.getElementById("tipoVoto").innerHTML;
	} 		
	
	
	var asociadas = "";	
	if ( document.getElementById("filtroAsociada").hasChildNodes() == true ) { 
		asociadas = leerAsociadas();
	} 	  
	
	var aaaa = "";
	if ( document.getElementById("aaaa") && document.getElementById("aaaa").innerHTML != "" ) { 
		aaaa = document.getElementById("aaaa").innerHTML;
	} 		
	
		
	filtros+= "&voz=" + encodeURIComponent(voz);
	filtros+= "&tabla=" + encodeURIComponent(tabla);
	filtros+= "&jueces=" + encodeURIComponent(jueces);
	filtros+= "&tipoVoto=" + encodeURIComponent(tipoVoto);				
	filtros+= "&materia=" + encodeURIComponent(materia);
	filtros+= "&asociadas=" + encodeURIComponent(asociadas);		
	filtros+= "&aaaa=" + encodeURIComponent(aaaa);		
	//filtros+= "&juez=" + encodeURIComponent(juez);	
	//filtros+= "&minoria=" + encodeURIComponent(minoria);			
	//filtros+= "&adhiereP=" + encodeURIComponent(adhiereP);		
	//filtros+= "&disidente=" + encodeURIComponent(disidente);
	//filtros+= "&adhiereD=" + encodeURIComponent(adhiereD);	
	//filtros+= "&ampliatorio=" + encodeURIComponent(ampliatorio);
	//filtros+= "&adhiereA=" + encodeURIComponent(adhiereA);		
	//filtros+= "&otroVoto=" + encodeURIComponent(otroVoto);	
	//alert(filtros); 
	return filtros;
}


function filtraMateria(tabla,materia){
	//var voz = $("#laVoz").text();	
	$("#filtroMateria").empty();		
	var materia = '<span>Materia: </span><span id="materia">' + materia + '</span> ';
	$("#filtroMateria").append(materia);
	var bo_materia = '<button id="f_materia" onclick="noFiltro(this,\''+tabla+'\')" class="btn"><i class="fa fa-close"></i></button>';
	$("#filtroMateria").append(bo_materia);
	buscar(voz,tabla)
}



function filtraAaaa(tabla,aaa){	
	//var voz = $("#laVoz").text();
	$("#filtroAaaa").empty();	
	var aaaa = '<span>Año: </span><span id="aaaa">' + aaa + '</span> ';
	$("#filtroAaaa").append(aaaa);
	var bo_aaaa = '<button id="f_aaaa" class="btn" onclick="noFiltro(this,\''+tabla+'\')"><i class="fa fa-close"></i></button>';
	$("#filtroAaaa").append(bo_aaaa);	
	buscar(voz,tabla);	
}


function noFiltro(o,tabla){
	var voz = $("#laVoz").text();
	//alert(o.id);
	switch(o.id){
		//case "f_juez": $("#filtroPreopinante").empty(); break;
		//case "f_minoria": $("#filtroMinoria").empty(); break;
		//case "f_disidente": $("#filtroDisidente").empty(); break;
		//case "f_adhiereD": $("#filtroAdhiereD").empty(); break;
		//case "f_ampliatorio": $("#filtroAmpliatorio").empty(); break;
		//case "f_adhiereA": $("#filtroAdhiereA").empty(); break;
		//case "f_otroVoto": $("#filtroOtroVoto").empty(); break;
		//case "f_adhiereP": $("#filtroAdhiereP").empty(); break;
		case "f_materia": $("#filtroMateria").empty(); break;
		case "f_aaaa": $("#filtroAaaa").empty(); break;
		case "f_causa": $("#filtroCausa").empty(); break;
	}
	
	buscar(voz,tabla);
}


function filtraAsociada(tabla,asociada){	
	//var voz = $("#laVoz").text();
	if ( !document.getElementById(asociada) ){
		var aux = '<div id="div_' + asociada + '">';
			aux+= '<span class="asociada" id="'+asociada+'">' + asociada + '</span> '
			aux+= '<button class="btn_asociada" onclick="noAsociada(\''+asociada+'\',\''+tabla+'\')"><i class="fa fa-close"></i></button>';
			aux+= '<button class="btn_asociada" onclick="elegirVoz(\''+asociada+'\',\''+tabla+'\')"><i class="fa fa-search"></i></button>';
		aux+= '</div>'; 
		$("#filtroAsociada").append(aux);
		buscar(voz,tabla);		
	}
}


function filtraJuez(tabla,juez){	 
	//var voz = $("#laVoz").text();
	if ( !document.getElementById(juez) ){
		var aux = '<div id="div_' + juez + '">';
			aux+= '<span class="juez" id="'+juez+'">' + juez + '</span> '
			aux+= '<button class="btn_juez" onclick="noJuez(\''+juez+'\',\''+tabla+'\')"><i class="fa fa-close"></i></button>';
			//aux+= '<button class="btn_juez" onclick="elegirJuez(\''+juez+'\',\''+tabla+'\')"><i class="fa fa-search"></i></button>';
		aux+= '</div>'; 
		$("#filtroJuez").append(aux);
		buscar(juez,tabla);		
	}
}


function filtraV(tabla,juez,filtro){
	/*var o = "#"+filtro;
	var jue = "#"+juez;
	var existe = 0;
	var aux = document.getElementById(filtro).getElementsByTagName("span");
	for ( var i = 0; i < aux.length; i++ ) {
		var j_antes = aux[i].getAttribute('data-adhiere-preopinante');
		if (j_antes == juez){ existe++; }
	} // for
	
	if ( existe == 0 ){
		var div = '<div id="'+juez+'" class="vo">';
		div+= '<span class="voto adhiereP" data-adhiere-preopinante="' + juez + '">' + juez + '</span> ';		
		div+= '</div>';
		var div2 = $(div);
		$(o).append(div2);
		
		var boton = $('<button class="btn"><i class="fa fa-close"></i></button>');
		boton.on ("click",function(){ $(this).parent().remove(); } );
		div2.append(boton);	
	}
	buscar(voz,tabla)*/
}


function filtraVoto(tabla,filtro){
	$("#filtroVoto").empty();

			
	var tipoVoto = '<span id="tipoVoto">' + filtro + '</span> ';
	$("#filtroVoto").append(tipoVoto);
	//var boton = '<button id="f_voto" onclick="noFiltro(this,\''+tabla+'\')" class="btn"><i class="fa fa-close"></i></button>';
	var boton = $('<button class="btn"><i class="fa fa-close"></i></button>');
		boton.on ("click",function(){ $(this).parent().empty(); buscar(voz,tabla);} );
	$("#filtroVoto").append(boton);
	buscar(voz,tabla)
		
	
	
	
	
	/*
	var voz = $("#laVoz").text();
	var o = "#"+filtro;
	$(o).empty();
	var Votos = $('.voto');
	var i = 0;
	for ( i = 0; i < Votos.length; i++ ){
		var v = $(Votos[i]).html();
		if( v == juez){
			var p = $(Votos[i]).parent().empty();			
		}
	}
	
	var boton = $('<button class="btn"><i class="fa fa-close"></i></button>');
		boton.on ("click",function(){ $(this).parent().empty(); } );
		
	switch(filtro){
		case "filtroPreopinante": 
			$(o).append('<span id="juez" class="voto">' + juez + '</span> <span> - Preopinante </span>');
			boton.attr("id","f_juez");
			$("#filtroMinoria").empty();
		break;
		
		case "filtroMinoria": 
			$("#filtroPreopinante").empty();
			$(o).append('<span id="minoria" class="voto">' + juez + '</span> <span> - Preopinante en Minoría </span>');
			boton.attr("id","f_minoria");
		break;
		
		case "filtroDisidente": 
			$(o).append('<span id="disidente" class="voto">' + juez + '</span> <span> - Disidencia </span> ');
			boton.attr("id","f_disidente");
		break;
		
		case "filtroAdhiereD":
			$(o).append('<span id="adhiereD" class="voto">' + juez + '</span> <span> - Adhiere a Disidencia </span>');
			boton.attr("id","f_adhiereD");	
		break;	
		
		case "filtroAmpliatorio":
			$(o).append('<span id="ampliatorio" class="voto">' + juez + '</span> <span> - Voto Ampliatorio </span>');
			boton.attr("id","f_ampliatorio");	
		break;	
		
		case "filtroAdhiereA":
			$(o).append('<span id="adhiereA" class="voto">' + juez + '</span> <span>Adhiere a Voto Ampliatorio </span>');
			boton.attr("id","f_adhiereA");	
		break;		
		
		case "filtroOtroVoto":
			$(o).append('<span id="otroVoto" class="voto">' + juez + '</span> <span> - Por Su Voto </span>');
			boton.attr("id","f_otroVoto");	
		break;		
		
		case "filtroAdhiereP":
			$(o).append('<span id="adhiereP" class="voto">' + juez + '</span> <span> - Adhiere al Preopinante </span>');
			boton.attr("id","f_adhiereP");	
		break;	
		
	}
	
	$(o).append(boton);
		
	buscar(voz,tabla);	
	*/
}

function noJuez(juez,tabla){
	var jid = "div_" + juez;	
	document.getElementById(jid).remove();
	buscar(voz,tabla);
}

function noAsociada(asociada,tabla){
	//var voz = $("#laVoz").text();
	var aid = "div_" + asociada;	
	document.getElementById(aid).remove();
	buscar(voz,tabla);
}

function limpiarFiltros(){
//	
//	$("#filtroPreopinante").empty();
//	$("#filtroMinoria").empty();
//	$("#filtroAdhiereP").empty();
//	
//	$("#filtroDisidente").empty();
//	$("#filtroAdhiereD").empty();
//	
//	$("#filtroAmpliatorio").empty();
//	$("#filtroAdhiereA").empty();
//	
	
	
	$("#filtroMateria").empty();
	$("#filtroAsociada").empty();
	$("#filtroAaaa").empty();
	$("#filtroCausa").empty();

	return;
}


