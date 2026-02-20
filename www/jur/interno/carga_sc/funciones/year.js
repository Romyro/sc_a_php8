$( function() {	
   
// Listar años
	var currentYear = new Date().getFullYear();
	var startYear = Math.max(1950, currentYear - 4);
	var endYear = currentYear;

	var $yearMenu = $("#yearMenu");

	function updateYearMenu() {
		$yearMenu.empty();	
		// Agregar botón "Anterior"
		var $prevButton = $("<button>").html("<i class=\'fa-solid fa-angles-left\'></i>").on("click", function () {
			startYear = Math.max(1980, startYear - 5); 
			endYear = Math.max(1989, endYear - 5);
			updateYearMenu();
		});
		$yearMenu.append($prevButton);
	   
		for (var i = startYear; i <= endYear; i++) {
			var $link = $("<button>").text(i);

			$link.on("click", function () {
				$("#lista-causas").empty();
				var clickedYear = parseInt($(this).text(), 10); //alert(clickedYear)
				$("#year").text(clickedYear);
				listar_causas(clickedYear,"fechA","yearListar"); // listar.js
			});
			
			$yearMenu.append($link);
		}

// Agregar botón "Siguiente"
		var $nextButton = $("<button>").html("<i class=\'fa-solid fa-angles-right\'></i>").on("click", function () {
			startYear = Math.min(currentYear - 4, startYear + 5);
			endYear = Math.min(currentYear, endYear + 5);
			updateYearMenu();
		});
		$yearMenu.append($nextButton);
	}

	updateYearMenu();
	
	//$("#cierraYear").on("click", function() { noListaYear(); });
	
} );
