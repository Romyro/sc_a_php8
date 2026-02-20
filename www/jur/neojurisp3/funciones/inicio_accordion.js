function accordion_drive() {
	    
	var acc = document.getElementsByClassName("accordion");
    
    for (var i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function() {
            var panel = this.nextElementSibling;
            var isActive = this.classList.contains("active");

            // Cerrar todos los paneles y remover la clase "active" de todos los botones
            for (var j = 0; j < acc.length; j++) {
                acc[j].classList.remove("active");
                acc[j].nextElementSibling.style.display = "none";
            }

            // Si el botón no estaba activo, lo activamos y mostramos su panel
            if (!isActive) {
                this.classList.add("active");
                panel.style.display = "block";
            }
            // Si el botón estaba activo, no hacemos nada más (panel ya cerrado)

            // Enfocar el elemento con id "letra" si el botón tiene el id "botonAsociadas"
            if (this.id === "botonAsociadas") {
                $("#letra").focus();
            }
        });
    }
}


function listarJueces(){	
	var i = 0;
	for ( i = 0; i < Corte.length; i++ ) {
		var enlace = ''; 
		if ( Corte[i] != "" ){
			enlace+= '<a href="javascript:void(0)" class="panel_enlace" onclick="selJuez(\'' + Corte[i].toUpperCase() + '\')">';
			enlace+= Corte[i].toUpperCase() + '</a>';
		} else {
			enlace+= '<a class="panel_enlace inhabil">------------------------</a>';
		}
		$("#losJueces").append(enlace);
	} //  for i	
	// $('#acord_jueces .accordion').addClass('active');
}


function listarMaterias(){	
	$("#lasMaterias").empty();
	$("#can_materias").empty();
	$("#letra").val("");
	var parametros = "funcion=listarMaterias";
			
	aj_buscarMaterias = $.ajax({	
        data: parametros,
        url: 'funciones/inicio.php',
        type: 'POST',
        beforeSend: function () {			
			$("#can_materias").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
            var re = resp.split("@@");
			$("#can_materias").text(re[0])
            $("#lasMaterias").html(re[1]);
        }
    });
}