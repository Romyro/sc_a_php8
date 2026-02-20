function disponibles(){
	
	var parametros = "funcion=disponibles";
	/*
	parametros+= "&busqueda=" + encodeURIComponent(busqueda);
	*/
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/boletin.php',
		type:  'POST',
		beforeSend: function () {
			$("#esBoletin").html("Buscando, espere por favor...");
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){
			
			var resp = response; 
			var r = resp.split("@@");
			
			// https://www.nicesnippets.com/blog/jquery-ui-datepicker-on-date-change-event-example
			$("#datepicker").datepicker({minDate: -r[2]})
    		$("#datepicker").datepicker( "setDate",new Date(r[1]) ); 
			$("#esBoletin").html(resp);		
			//alert(r[0]);
			var mini = 	r[0].slice(0,4) + '/' + r[0].slice(4,6) + '/' + r[0].slice(6,8);
			document.getElementById("cal_min").innerHTML = mini
			cal_hoy();		   	
			//buscarBoletin();
			
			//scrollToAnchor('respuesta');
		},
               
    }); // response = $.ajax
}

function buscarBoletin(){	
	var fecha = $("#datepicker").val(); // alert(fecha);
	var parametros = "funcion=buscarBoletin";
	parametros+= "&fecha=" + encodeURIComponent(fecha);
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/boletin.php',
		type:  'POST',
		beforeSend: function () {
			$("#esBoletin").html("Buscando, espere por favor...");
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){			
			var resp = response; 
			var r = resp.split("@@");			
				
		    $("#esBoletin").html(resp);				
			//scrollToAnchor('respuesta');
		},
               
    }); // response = $.ajax
	
	
}

