function accordion_drive2(){
	
	var acc = document.getElementsByClassName("accordion");	
	var i;
	for (i = 0; i < acc.length; i++) {
		
		acc[i].addEventListener("click", function() {
			//alert(this.classList);
			this.classList.toggle("active");
			var panel = this.nextElementSibling;
			if ( panel.style.display == "block" ) { panel.style.display = "none"; }
			else { panel.style.display = "block"; }
				
			
			var bo_id = null;
			bo_id = this.id;
			if (bo_id != null && bo_id === "botonAsociadas") {
			  $("#letra").focus();
			}
	
		});
	} // for;
	
	
	//$("#acord_jueces #panel_jueces").css("display","block");
	//$("#acord_jueces button.accordion").addClass("active");
}

function accordion_drive3() {
    var acc = document.getElementsByClassName("accordion");
    
    for (var i = 0; i < acc.length; i++) {
        acc[i].addEventListener("click", function() {
            // Primero, cerrar todos los paneles y remover la clase "active" de todos los botones
            for (var j = 0; j < acc.length; j++) {
                acc[j].classList.remove("active");
                var panel = acc[j].nextElementSibling;
                if (panel.style.display === "block") {
                    panel.style.display = "none";
                }
            }

            // Luego, alternar la clase "active" en el botón clicado
            this.classList.toggle("active");

            // Y manejar la visibilidad del panel asociado
            var panel = this.nextElementSibling;
            if (this.classList.contains("active")) {
                panel.style.display = "block";
            } else {
                panel.style.display = "none";
            }

            // Enfocar el elemento con id "letra" si el botón tiene el id "botonAsociadas"
            if (this.id === "botonAsociadas") {
                $("#letra").focus();
            }
        });
    }
}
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
