
function formatoLF(input) { // libro y fojas
	// Limpiar cualquier no-número y ceros a la izquierda
	var numero = input.value.replace(/\D/g, '').replace(/^0+/, '');	
	// Completar con ceros a la izquierda hasta llegar a una longitud de tres dígitos
	while (numero.length < 3) {numero = '0' + numero; }
	// Asignar el valor formateado al input
	input.value = numero;
}
function validaMExpte(event) {
  // Evitar que se presione la tecla "Enter" en la entrada principal
  if (event.keyCode === 13) {
   	mantieneFS();
   // event.preventDefault();
  }
}

function soloNumerosGuiones(event) {
  // Obtener el valor actual del campo
  var valorCampo = document.getElementById("m_expte").value;

  // Verificar si la tecla presionada es "Enter" (código 13), si el carácter es un número o guion, o bloquear otras teclas
  if (event.keyCode === 13 || /[0-9-\/]/.test(event.key)) {
    // Permitir la entrada
    return true;
  } else {
    // Bloquear la entrada y evitar que se muestre el carácter no permitido
    event.preventDefault();
    return false;
  }
}



function mantieneFS(){
	
	$("#esMantiene").css("display","block");
	
	var m_libro = $("#m_libro").val();
	var m_fojas = $("#m_fojas").val();
	var m_expte = $("#m_expte").val();
	var accion = "mantieneFS"; 

		
	if ( (m_libro == "" || m_libro == "000" || m_fojas == "" || m_fojas == "000") && m_expte == "" ) { return; }

	var parametros = "funcion=mantieneFS";
	parametros+= "&accion=" + encodeURIComponent(accion);
	parametros+= "&m_libro=" + encodeURIComponent(m_libro);
	parametros+= "&m_fojas=" + encodeURIComponent(m_fojas);
	parametros+= "&m_expte=" + encodeURIComponent(m_expte);
	
	verificarSesion();
				
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/externo.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }    
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#esMantiene").html(resp);
		}
	});
	
	
}



function idemFS(fallo,sumario){
	$("#esIdem").css("display","block");
	$("#esMantiene").css("display","none");
	
	$("#dato_idem").empty();
	//$("#texto").val("");
	
	$("#mfallo").text(fallo);
	$("#msumario").text(sumario);
	
	var idem_fallo = "mf" + fallo;
	var idem_sumario = "ms" + sumario; //alert(idem_sumario);
	
	var idem_causa = $("#" + idem_fallo).find('.m_causa').text();
	var idem_fecha = $("#" + idem_fallo).find('.m_fecha').text();
	var idem_cita =  $("#" + idem_fallo).find('.m_cita').text();
		
	
	if ( sumario > 0 ){
		var idem_materia = $("#" + idem_sumario).find('.m_materia').text(); 
		var idem_voces = $("#" + idem_sumario).find('.m_voces').text(); 
		var idem_texto  = $("#" + idem_sumario).find('.m_texto').text(); //alert(idem_texto); 
		
		/*
		if (idem_materia != "" ) { $("#materia").val(idem_materia); } 
	
		if (idem_voces != "" ) { 
			armarVoces(idem_voces);	
		} 
		
		$("#texto").val(idem_texto);
		*/
	}
	
	
	
	var idem_enlace = '<a class="menlace" target="_blank" ';
	idem_enlace+= 'title="Idem: Sup. Corte ';
	idem_enlace+= idem_causa + ', ' + idem_fecha + '" ';
	idem_enlace+= 'href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php'; //alert(idem_enlace);
	idem_enlace+= '?fallo=' + fallo;
	if ( sumario > 0 ) { idem_enlace+= '&sumario=' + sumario; }
	idem_enlace+= '&t=SC">';
	idem_enlace+= idem_cita + '</a>.';
	
	//$("#texto").val($("#texto").val() + idem_enlace);	
	//$("#dato_idem").append(idem_cita + " "); //alert(idem_cita);
	
	$("#dato_idem").html(idem_enlace + " ");	
	
	// armar no enlace	
	var no_idem_enlace = $('<a href="javascript:void(0)" onclick=noMantieneFS(\'' + fallo +'\',\'' + sumario + '\')>Eliminar Idem</a>') 
	$("#dato_idem").append(no_idem_enlace);
		
}


function noMantieneFS(fallo,sumario){
	
	$("#esIdem").css("display","none");
	$("#dato_idem").empty();
	$("#mfallo").empty();
	$("#msumario").empty();
	$("#esMantiene").css("display","block");
	
}
