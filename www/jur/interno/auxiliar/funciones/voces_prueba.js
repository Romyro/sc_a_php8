// JavaScript Document
//$(document).ready(function(){ // (obsoleto,usar function)

$(function() {	
});

// AJAX
var aj_fixear = null;
var aj_prueba = null;

function ajax_Abortar(){
	if ( aj_fixear  && aj_fixear.readyState !== 4) { aj_fixear.abort(); }
	if ( aj_prueba  && aj_prueba.readyState !== 4) { aj_prueba.abort(); }
}



function prueba(){	
	
	var tabla = $("#tabla").val();
		if ( tabla == "" ) {
		alert("Seleccionar Tabla");
		return;
	}
	
	var parametros = "funcion=prueba";
	parametros+= "&tablaSumarios=" + encodeURIComponent(tabla);	
			
	aj_prueba = $.ajax({	
        data: parametros,
        url: 'funciones/voces_prueba.php',
        type: 'POST',
        beforeSend: function () {			
			$("#esRespuesta").text("Espere...");
        },
        success: function(response) { 
			$("#esRespuesta").html(response);
			
			
			
            // Inicializar la tabla con DataTables
			 $('#vocesTable').DataTable({
                "paging": true,       // Activa la paginación
                "searching": true,    // Activa la barra de búsqueda
                "ordering": true,     // Permite la ordenación de columnas
                "order": [[1, "desc"]],  // Ordena por la columna de "Cantidad" de forma descendente
                "pageLength": 10,     // Número de filas por página
                "language": {
                    "lengthMenu": "Mostrar _MENU_ filas por página",
                    "zeroRecords": "No se encontraron resultados",
                    "info": "Mostrando página _PAGE_ de _PAGES_",
                    "infoEmpty": "No hay registros disponibles",
                    "infoFiltered": "(filtrado de _MAX_ registros totales)",
                    "search": "Buscar:",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                }
            });
			
      

            // Crear el gráfico de torta
            var ctx = document.getElementById('tortaChart').getContext('2d');
            var labels = [];
            var dataValues = [];
            
            // Recorrer las filas de la tabla para extraer los datos
            $('#vocesTable tbody tr').each(function() {
                var voz = $(this).find('td:eq(0)').text(); // Primera columna (Voz)
                var cantidad = $(this).find('td:eq(1)').text(); // Segunda columna (Cantidad)
                
                // Agregar la voz y la cantidad a los arreglos
                labels.push(voz);
                dataValues.push(parseInt(cantidad));  // Convertir cantidad a entero
            });

            // Crear el gráfico de torta con Chart.js
            var tortaChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: labels,  // Voces como etiquetas
                    datasets: [{
                        label: 'Cantidad de veces que aparece la voz',
                        data: dataValues,  // Cantidades
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)',
                            'rgba(153, 102, 255, 0.2)',
                            'rgba(255, 159, 64, 0.2)',
                            'rgba(201, 203, 207, 0.2)'
                        ],
                        borderColor: [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(153, 102, 255, 1)',
                            'rgba(255, 159, 64, 1)',
                            'rgba(201, 203, 207, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Gráfico de Torta - Cantidad de Voces'
                        }
                    }
                }
            });	/*
                    // Procesamos la respuesta JSON
                    var labels = Object.keys(response);
                    var values = Object.values(response);

                    // Configuración del gráfico
                    var ctx = document.getElementById('myChart').getContext('2d');
                    var myChart = new Chart(ctx, {
                        type: 'bar',  // Cambia el tipo de gráfico si lo deseas
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Cantidad de veces que aparece la voz',
                                data: values,
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });*/
                }
    });

}


function fixear(){	
	
	var tabla = $("#tabla").val();
		if ( tabla == "" ) {
		alert("Seleccionar Tabla");
		return;
	}
	
	var parametros = "funcion=fixear";
	parametros+= "&tablaSumarios=" + encodeURIComponent(tabla);	
			
	aj_fixear = $.ajax({	
        data: parametros,
        url: 'funciones/voces_prueba.php',
        type: 'POST',
        beforeSend: function () {			
			$("#esRespuesta").text("Espere...");
        },
        success: function (response) {
            var resp = $.trim(response);
			$("#esRespuesta").html(resp);			
        }
    });

}


