// JavaScript Document

function resetear(){
	$("#sFuero").val('SC');
	
	$("#sSC").val('SC');
	$("#sSC").css("display","block");
	
	$("#sCC").val('CC');
	$("#sCC").css("display","none");
	
	$("#sCF").val('1CF1');
	$("#sCF").css("display","none");
	
	$("#sCT").val('CT');
	$("#sCT").css("display","none");
	
	$("#sEstado").val("0");
	
	$("#expediente").val("");
	$("#sMes").val("0");
	
	var yyyy = new Date().getFullYear();
	
	$("#aaaa").val(yyyy);
	$("#esRespuesta").empty();
	
	$("#abm").empty();
	return;
}


function validarDatos(ms,accion){
	if ( ms === "0" ) { $( "#abm" ).empty(); 	}
	
	
	var fuero = "";
	var tribunal = "";
	$("esRespuesta").empty();	
	fuero = $("#sFuero").val();
	
	switch (fuero) {
		case "SC": tribunal = $("#sSC").val(); break;
		case "CC": tribunal = $("#sCC").val(); break;
		case "CF": tribunal = $("#sCF").val(); break;
		case "CT": tribunal = $("#sCT").val(); break;
		
	} // switch
	
	var estado = $("#sEstado").val();
	var expediente = $("#expediente").val();
	var mes = $("#sMes").val();
	var aaaa = $("#aaaa").val();
	
	
	var parametros = "funcion=armarSql";
	parametros+= "&fuero=" + encodeURIComponent(fuero);		
	parametros+= "&tribunal=" + encodeURIComponent(tribunal);		
	parametros+= "&expediente=" + encodeURIComponent(expediente);		
	parametros+= "&mes=" + encodeURIComponent(mes);		
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	parametros+= "&estado=" + encodeURIComponent(estado);				
	parametros+= "&accion=" + encodeURIComponent(accion);	
	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/consultar.php',
		type:  'POST',
		beforeSend: function () {
			$("#esRespuesta").html("Espere...");	
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){			
			var resp = response; 			
			$("#esRespuesta").html(resp);
		},               
    });	
}


function subirFS(fuero,idF,idS,accion){
	
	var parametros = "funcion=armarSql";
	parametros+= "&fuero=" + encodeURIComponent(fuero);
	parametros+= "&idFa=" + encodeURIComponent(idF);		
	parametros+= "&idSu=" + encodeURIComponent(idS);			
	parametros+= "&accion=" + encodeURIComponent(accion);	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/consultar.php',
		type:  'POST',
		beforeSend: function () {
			$("#abm").html("Espere...");
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){		
			var resp = response; 
			resp = $.trim(resp);		
			$("#abm").html(resp);	 
			validarDatos("1","listado");
		},               
    });	
}