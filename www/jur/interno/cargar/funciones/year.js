$( function() {
	
// Botones para ordenar el listado de años	
	$(".accion-btn").on("click", function() {
    	var aaa = $("#year").text();
    	var id = $(this).attr("id");
    	yearListar(aaa, id);
	});
				
// Listar años
	var currentYear = new Date().getFullYear();
	var startYear = Math.max(1950, currentYear - 9);
	var endYear = currentYear;

	var $yearMenu = $("#yearMenu");

	function updateYearMenu() {
		$yearMenu.empty();
		var $titulo = $("<a class=\'nolink\'>").text("Años ");
		$yearMenu.append($titulo);
		// Agregar botón "Anterior"
		var $prevButton = $("<a class=\'mas\'>").html("<i class=\'fa-solid fa-angles-left\'></i> Anterior").on("click", function () {
			startYear = Math.max(1980, startYear - 10);
			endYear = Math.max(1989, endYear - 10);
			updateYearMenu();
		});
		$yearMenu.append($prevButton);
	   
		for (var i = startYear; i <= endYear; i++) {
			var $link = $("<a>").attr("href", "#").text(i);

			$link.on("click", function () {
				$("#yearFiltros").empty();
				var clickedYear = parseInt($(this).text(), 10); 
				$("#year").text(clickedYear); 
				yearListar(clickedYear,"fechA");
			});
			
			$yearMenu.append($link);
		}

// Agregar botón "Siguiente"
		var $nextButton = $("<a>").html("Siguiente <i class=\'fa-solid fa-angles-right\'></i>").on("click", function () {
			startYear = Math.min(currentYear - 9, startYear + 10);
			endYear = Math.min(currentYear, endYear + 10);
			updateYearMenu();
		});
		$yearMenu.append($nextButton);
	}

	updateYearMenu();
	
	$("#cierraYear").on("click", function() { noListaYear(); });
} );

	
function noFiltrar(aa,orden) {
	yearListar(aa,orden); 
}


function leerFiltros(){
	var parame = "";
	
	var filtroCompetencia = "";	
	if ( document.getElementById("filtroCompetencia") ) { filtroCompetencia = $("#filtroCompetencia").val(); } 
	
	var filtroTipo = "";
	if ( document.getElementById("filtroTipo") ) { filtroTipo = $("#filtroTipo").val(); }	
	
	var filtroFecha = "";
	if ( document.getElementById("filtroFecha") ) { filtroFecha = $("#filtroFecha").val(); }
	
	var filtroExpediente = "";
	if ( document.getElementById("filtroExpediente") ) { filtroExpediente = $("#filtroExpediente").val(); }	
	
	var filtroCaratula = "";
	if ( document.getElementById("filtroCaratula") ) { filtroCaratula = $("#filtroCaratula").val(); }
	
	
	parame+= "&filtroCompetencia=" + encodeURIComponent(filtroCompetencia);	
	parame+= "&filtroTipo=" + encodeURIComponent(filtroTipo);		
	parame+= "&filtroFecha=" + encodeURIComponent(filtroFecha);	
	parame+= "&filtroExpediente=" + encodeURIComponent(filtroExpediente);	
	parame+= "&filtroCaratula=" + encodeURIComponent(filtroCaratula);		
	
	return parame;
}


function yearListar(aa,orden) {
	resetear();
	$("#listadoYear").css("display","block");
	$("#canLista").empty();
	$("#yearLista tbody").empty();
	
	var parametros = "funcion=yearListar";	
	parametros+= "&aaaa=" + encodeURIComponent(aa);
	parametros+= "&orden=" + encodeURIComponent(orden);		
	parametros+= "&accion=" + encodeURIComponent("yearListar");	
	parametros+= leerFiltros();
	// alert(parametros);
		
	verificarSesion(); // inicio.js
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/year.php',
		type:  'POST',
		beforeSend: function () {
			if (response !== null) {response.abort(); }   
		},
		
		success: function (response){			
			var resp = $.trim(response);
			if ( resp != "" ) {
				var re = resp.split("@@");
				$("#yearFiltros").empty();
				$("#canLista").html(re[0]);
				$("#yearFiltros").append(re[1]); 
				$("#yearLista tbody").append(re[2]);
			}			
		}
	})
}


function noListaYear(){
	$("#canLista").empty();
	$("#yearLista tbody").empty();
	$("#listadoYear").css("display","none");
}