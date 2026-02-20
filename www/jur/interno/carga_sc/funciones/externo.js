function subirFS(fallo,sumario){
	
	verificar_session();
	
	var botonsubir = "botonsubir"+sumario;
	
	$("#" + botonsubir).prop("disabled", true); // Inhabilita el botón
	
	var parametros = "funcion=subirFS";
	parametros+= "&idFa=" + encodeURIComponent(fallo);
	parametros+= "&idSu=" + encodeURIComponent(sumario);
	
	aj_subirFS = $.ajax({
		data:  parametros,
		url:  'funciones/externo.php',
		type:  'POST',
		beforeSend: function () {
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			var re = resp.split("@@");	//$fallo_externo."@@".$sumario_externo."@@".$msg."@@".$actualizaVocesSc;	
			if ( re[0] > 0 && re[1] > 0 ){
				verFS(fallo,sumario,"verFS")
			} else {
				
				var msg = "<br>Fallo: " + re[0] + " - Sumario: " + re[1];
				msg+= "<br>" + re[2] + "<br>" + re[3] + "<br>";
				alert(msg);
				$("#"+botonsubir).prop("disabled", false); // Habilita el botón
			}
		}
	});
	
}





function verificar_session(){
	
	var parametros = "funcion=verificar_session";
	aj_verificar_session = $.ajax({
		data:  parametros,
		url:  'funciones/externo.php',
		type:  'POST',
		beforeSend: function () {
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp == 0 ){
				window.location.assign("https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/index_sc.php");
			} 
		}
	});

}



//////////////////////////////////////////////////////////////////////////////////////////////////////////////////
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
	
	//$("#esMantiene").css("display","block");
	$("#esMantiene").empty();
	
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
		
	
	aj_mantieneFS = $.ajax({
		data:  parametros,
		url:  'funciones/externo.php',
		type:  'POST',
		beforeSend: function () {
			//$("#elFallo").html('<i class="fa-solid fa-rotate-right fa-spin"></i>');              
		},
		
		success: function (response){			
			var resp = $.trim(response);
			$("#esMantiene").html(resp);
		}
	});
	
	
}



function idemFS(fallo,sumario,fecha){	
	
	$("#esIdem").empty();
		
	var idem_fallo = "mf" + fallo;
	var idem_cita =  $("#" + idem_fallo).find('.m_cita').text();
	
	var idem_enlace = '<a class="menlace" target="_blank" href="/jur/sumfal/sf.php?fallo=' + btoa(fallo);
	if ( sumario > 0 ) { idem_enlace+= '&sumario=' + btoa(sumario); }
	idem_enlace+= '&tabla=' + btoa("sc")+ '">';
	idem_enlace+= idem_cita + '</a>'; //alert(idem_enlace);
	
	var boton_borrar = '<button onclick="noMantieneFS(\'' + fallo + '\',\'' + sumario + '\')" title="Eliminar Idem"><i class="fa-solid fa-trash-can"></i></button>'
	
	//var dato_idem = '<div id="dato_idem">' + idem_enlace + boton_borrar + '</div>';
	
	//$("#esIdem").append(dato_idem);
	
	var mas = '';
	mas = '<span id="mfallo">' + fallo + '</span> ';
	mas+= '<span id="msumario">' + sumario + '</span> ';
	mas+= '<span id="mfecha">' + fecha + '</span>';
	
	
	var dato_idem = '<div id="dato_idem">' + idem_enlace + boton_borrar + mas + '</div>';
	$("#esIdem").append(dato_idem);
	
	$(window).scrollTop($("#esIdem").offset().top);
}


function noMantieneFS(fallo,sumario){
	$("#esIdem").empty();
	//$("#esMantiene").css("display","block");	
}


