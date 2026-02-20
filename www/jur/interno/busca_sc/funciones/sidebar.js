$(document).ready(function() {
    
	/*setTimeout(function() {
        if ($("header").length) { // Verifica si el header existe
            var headerHeight = $("header").outerHeight();
            console.log("Altura del header después del retraso:", headerHeight + "px");

            // Aplicar el alto del header al margen superior de otros elementos
    		$(".sidebar").css("top", headerHeight + "px");
        } else {
            console.warn("El header no se ha encontrado.");
        }
    }, 500); // Espera 500ms antes de ejecutar el código*/
   /*
	setTimeout(function() {
    if ($("header").length) {
        var headerHeight = $("header").outerHeight();
        console.log("Altura del header:", headerHeight + "px");

        // Guarda el valor del header en una variable de CSS
        document.documentElement.style.setProperty("--header-height", headerHeight + "px");
    } else {
        console.warn("El header no se ha encontrado.");
    }
}, 500);
*/

	$("#b_close").on("click", function() {
        $(".sidebar").addClass("collapsed");
        $("#b_open").show();
        $("#b_close").hide();		
    });

    $("#b_open").on("click", function() {
        $(".sidebar").removeClass("collapsed");
        $("#b_open").hide();
        $("#b_close").show(); 
    });
	
	
	
});

