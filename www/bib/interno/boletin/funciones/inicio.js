// JavaScript Document
$(document).ready(function() {
	
	var f = esHoy();
	$('#fecha').val(f);	
	$('.content').richText();
	
	$("#noTriMza").prop( "disabled", true );
	
	ocultarFormulario();
	
	$("#sOrigen").change(function(){
		cbia_sOrigen();
	});		
		
	$("#sMendoza").change(function(){
		cbia_sMendoza();
	});
	
	
});   

var Formulario = [
"esFecha", 
"esTitulo", 
"esAutor", 
"esCaratula", 
"esFechaRes", 
"esVoces", 
"esOrigen", 
"esTribunal", 
"esRte",
"esEditorial", 
"esEnlace" 
];



function cbia_sOrigen(){
	var sO = $("#sOrigen").val();
		
	$("#fuero").css("display","none");
	$("#subfuero").css("display","none");
	$("#noMza").css("display","none");
	$("#otroMza").prop( "disabled", true );
	$("#noTriMza").prop( "disabled", true );
	
	switch ( sO ) {
		case "0":
			$("#noMza").css("display","block"); 
			break;
		case "1": 
			$("#fuero").css("display","block");
			$("#sMendoza").css("display","block");
			$("#subfuero").css("display","block");
			$("#otroMza").prop( "disabled", false );
			break;
		case "2": 
			$("#noMza").css("display","block");			
			$("#noTriMza").prop( "disabled", false ); 
			$("#noTriMza").focus();
			break;
	} //  switch
}



function cbia_sMendoza(){
	//
	$("#sSC").css("display","none");
	$("#sCC").css("display","none");
	$("#sCF").css("display","none");
	$("#sCT").css("display","none");
	$("#otroMza").css("display","none");
	
	//$("#esTribunal").css("display","block");
	var sM = $("#sMendoza").val(); alert(sM);
	
	switch( sM ) {
		case "SC": $("#sSC").css("display","block"); break;
		case "CC": $("#sCC").css("display","block"); break;
		case "CF": $("#sCF").css("display","block"); break;
		case "CT": $("#sCT").css("display","block"); break;
		case "OT": 
			$("#otroMza").css("display","block");
			$("#otroMza").focus();
			break;
	}

}


function menu(accion){
	// acciones Doctrina : doc_A - alta; doc_M - modificación; doc_B - baja; doc_C - consulta
	// acciones Fallos : fal_A - alta; fal_M - modificación; fal_B - baja; fal_C - consulta
	
	ocultarFormulario();
	
	var ti = "";
	
	var M = accion.split("_");
	
	switch ( M[1] ) {
		case "A": ti = "CARGAR "; break;
		case "M": ti = "MODIFICAR "; break;
		case "B": ti = "ELIMINAR "; break;
		case "C": ti = "CONSULTAR "; break;
	}
		
	if ( M[0] == "doc" ) { ti+= "DOCTRINA"; }	
	if ( M[0] == "fal" ) { ti+= "FALLO"; }
	
	var f = esHoy();
	$('#fecha').val(f);	
	$(".rubro").text(ti);
	verFormulario(accion);
}

function verFormulario(accion){
	
	$("#esFecha").css("display","block");
	$("#esEditorial").css("display","block");
	$("#esEnlace").css("display","block");
	$("#esRte").css("display","block");
	
	var M = accion.split("_");
	
	if ( M[0] == "doc" ) {
		if ( M[1] == "A" ) {
			$("#esTitulo").css("display","block");
			$("#esAutor").css("display","block");
			
		} else if ( M[1] == "A" ) {			
			
		}
	}
	
	
	if ( M[0] == "fal" ) {
		if ( M[1] == "A" ) {
			$("#esFechaRes").css("display","block");			
			$("#esCaratula").css("display","block");
			$("#esVoces").css("display","block");
			$("#esOrigen").css("display","block");
			$("#esTribunal").css("display","block");
		}
	}
	
}

function ocultarFormulario(){
	var i;
	for ( i = 0; i < Formulario.length; i++ ) {
		var div = "#" + Formulario[i];
		$(div).css("display","none");
	}
	$("#sMendoza").css("display","none");
	$("#sSC").css("display","none");
	$("#sCC").css("display","none");
	$("#sCF").css("display","none");
	$("#sCT").css("display","none");
}


function esHoy(){
var date = new Date();
var day = date.getDate();
var month = date.getMonth() + 1;
var year = date.getFullYear();

if (month < 10) month = "0" + month;
if (day < 10) day = "0" + day;

var today = year + "-" + month + "-" + day;
return today;
}




function vert(){
	//var t = $("#titu").val();
	var t = document.getElementById("titu").value;
	alert(t);
}


