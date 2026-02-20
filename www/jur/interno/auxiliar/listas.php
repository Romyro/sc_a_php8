<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráfico de Torta Dinámico</title>
    
    <!-- Incluir jQuery y DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    
    <!-- Incluir Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 8px;
            text-align: left; /* Alinear texto de la primera columna a la izquierda */
        }
        th {
            background-color: #f2f2f2;
        }
        /* Centrar la segunda columna (Cantidad) */
        td:nth-child(2) {
            text-align: center;
        }
        canvas {
            margin: 50px auto;
            display: block;
            width: 90%;
            height: 400px;
        }
    </style>

</head>
<body>
<h1>Tribunal 1SC1 - Lista desde el 01/01/2023 - hasta el 25/09/2024 - Total: 422 registros</h1>
<h2 style="text-align: center;">Tabla de Frecuencia de Temas</h2>

    <!-- Tabla HTML -->
    <table id="vocesTable" class="display">
        <thead>
            <tr>
                <th>Voz</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            <tr>
 <td width="513">P/ ACCIÓN PROCESAL ADMINISTRATIVA</td>
 <td width="62">100</td>
 </tr>
 <tr>
 <td>P/ D. Y P. (ACCIDENTE DE TRANSITO) </td>
 <td>42</td>
 </tr>
 <tr>
 <td>P/ CUMPLIMIENTO DE CONTRATO</td>
 <td>25</td>
 </tr>
 <tr>
 <td>P/ HONORARIOS</td>
 <td>25</td>
 </tr>
 <tr>
 <td>P/ PROCESO DE CONSUMO </td>
 <td>16</td>
 </tr>
 <tr>
 <td>P/ PRESCRIPCIÓN ADQUISITIVA </td>
 <td>13</td>
 </tr>
 <tr>
 <td>P/ ACCIÓN DE AMPARO </td>
 <td>12</td>
 </tr>
 <tr>
 <td>P/ ACCIÓN INCONSTITUCIONALIDAD</td>
 <td>12</td>
 </tr>
 <tr>
 <td>P/ CONCURSO</td>
 <td>9</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - MALA PRAXIS</td>
 <td>9</td>
 </tr>
 <tr>
 <td>P/ REIVINDICACIÓN </td>
 <td>9</td>
 </tr>
 <tr>
 <td>P/ PROCESO DE CONOCIMIENTO </td>
 <td>8</td>
 </tr>
 <tr>
 <td>P/ ALIMENTOS </td>
 <td>7</td>
 </tr>
 <tr>
 <td>P/ COBRO DE PESOS </td>
 <td>7</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - ACCIDENTE VÍA PÚBLICA</td>
 <td>7</td>
 </tr>
 <tr>
 <td>P/ QUIEBRA</td>
 <td>7</td>
 </tr>
 <tr>
 <td>P/ ACCIÓN DE NULIDAD </td>
 <td>6</td>
 </tr>
 <tr>
 <td>P/ COMPENSACIÓN ECONÓMICA</td>
 <td>6</td>
 </tr>
 <tr>
 <td>P/ ACCIÓN REALES </td>
 <td>5</td>
 </tr>
 <tr>
 <td>P/ ACCIONES SUCESORIAS </td>
 <td>5</td>
 </tr>
 <tr>
 <td>P/ EJECUCIÓN HIPOTECARIA </td>
 <td>5</td>
 </tr>
 <tr>
 <td>P/ ESCRITURACIÓN </td>
 <td>4</td>
 </tr>
 <tr>
 <td>P/ SIMULACIÓN </td>
 <td>4</td>
 </tr>
 <tr>
 <td>P/ APREMIO </td>
 <td>3</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - VIOLENCIA DE GÉNERO</td>
 <td>3</td>
 </tr>
 <tr>
 <td>P/ RESOLUCIÓN DE CONTRATO </td>
 <td>3</td>
 </tr>
 <tr>
 <td>P/ SUMARIO </td>
 <td>3</td>
 </tr>
 <tr>
 <td>P/ APELACIÓN AUTO JUSTICIA DE PAZ </td>
 <td>2</td>
 </tr>
 <tr>
 <td>P/ COSTAS</td>
 <td>2</td>
 </tr>
 <tr>
 <td>P/ DAÑOS DERIVADOS DE CONTRATOS CIVILES Y COMERCIALES </td>
 <td>2</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - FALTA DE SERVICIO</td>
 <td>2</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - VIOLENCIA FÍSICA</td>
 <td>2</td>
 </tr>
 <tr>
 <td>P/ DESALOJO</td>
 <td>2</td>
 </tr>
 <tr>
 <td>P/ EJECUCION CAMBIARIA </td>
 <td>2</td>
 </tr>
 <tr>
 <td>P/ ACCIÓN AUTONOMA DE REVISIÓN DE LA COSA JUZGADA</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ ACCIÓN DECLARATIVA </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ ACCIÓN PREVENTIVA </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ ACCIÓN SOCIETARIAS </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ APELACIÓN SENTENCIA JUSTICIA DE PAZ </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ CAMBIARIA </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ COBRO DE ALQUILERES </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ COSTAS - MENORES</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ CUEST. PATRIM. DERIV. DE LA UNIÓN CONVIVENCIAL </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - ACCIDENTE - ACTIVIDAD RIESGOSA</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - ACCIDENTE - MOTOCROSS</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - ACCIDENTE ESPECTÁCULO DEPORTIVO</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - ATAQUE DE UN PERRO</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - DESBORDE CANAL DE RIEGO</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - DETENIDO </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - DETENIDO - DDHH</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - DETENIDO FALLECIDO - INDEMNIZACION ESPOSA E HIJA</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - DETENIDO FALLECIDO - INDEMNIZACION MADRE</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - EDEMSA - COMPETENCIA FEDERAL</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - ELECTROCUCIÓN</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - INCENDIO</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - INCUMPLIMIENTO PREPAGA</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - LDC - AUTOMOTOR</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - PÉRDIDAS CULTIVO</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - POR DENUNCIA PENAL</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - RESCISIÓN DE REBELDÍA</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - RESPONSABILIDAD DEL ESTADO</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - RUINA INMUEBLE</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - VICIOS REDHIBITORIOS</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DAÑOS Y PERJUICIOS - VIOLENCIA LABORAL</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DESLINDE - MEDIDA </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DIVISIÓN DE BIENES COMUNES </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DIVORCIO VINCULAR CONSENSUADO </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ DIVORCIO VINCULAR CONTENCIOSO </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ HOMOLOGACIÓN DE CONVENIO </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ IMPUGNACION DE PATERNIDAD Y FILIACIÓN PRESUMIDA POR LEY </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ MEDIDA AUTOSATISFACTIVA </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ MEDIDA PRECAUTORIA </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ MEDIDA PREVENTIVA DE GÉNERO </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ MEGACONCURSO POR INCIDENTE VERIF. TARDIA</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ MENORES - AUTORIZACIÓN - RADICARSE FUERA DEL PAIS</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ MENORES - AUTORIZACIÓN - TRASLADO RESIDENCIA</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ MENORES - PROHIBICIÓN DE CONTACTO</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ MENORES - REG. DE VISITAS</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ ORDINARIO - DONACIÓN - ACCIÓN DE REDUCCIÓN</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ ORDINARIO - DONACIÓN - NULIDAD</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ ORDINARIO - DONACIÓN - REVOCACIÓN</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ PRIVAC. DE LA RESPONS. PARENTAL </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ RENDICIÓN DE CUENTAS </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ REPETICIÓN DE PAGO </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ RESPONSABILIDAD DE MAGISTRADO</td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ TITULO SUPLETORIO </td>
 <td>1</td>
 </tr>
 <tr>
 <td>P/ VIOLENCIA FAMILIAR LEY 6672 </td>
 <td>1</td>
 </tr>
        </tbody>
    </table>

    

    <!-- Canvas para el gráfico de torta -->
    <canvas id="tortaChart"></canvas>

<!-- Script para inicializar DataTables y crear el gráfico de torta dinámico -->
<script>
	$(document).ready(function() {
		// Inicializar la tabla con DataTables, ordenando por la columna de cantidad en forma descendente
		var table = $('#vocesTable').DataTable({
			"paging": true,
			"searching": true,
			"ordering": true,
			"order": [[1, "desc"]],  // Ordena por la columna de "Cantidad" en forma descendente
			"pageLength": 10,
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

		// Función para actualizar el gráfico de torta con los datos de la página actual
		function actualizarGrafico() {
			var labels = [];
			var dataValues = [];

			// Recorrer las filas visibles en la página actual de la tabla para extraer los datos
			table.rows({ page: 'current' }).every(function(rowIdx, tableLoop, rowLoop) {
				var data = this.data();
				labels.push(data[0]);  // Voz (columna 1)
				dataValues.push(parseInt(data[1]));  // Cantidad (columna 2)
			});

			// Actualizar el gráfico con los nuevos datos
			tortaChart.data.labels = labels;
			tortaChart.data.datasets[0].data = dataValues;
			tortaChart.update();
		}

		// Crear el gráfico de torta inicialmente
		var ctx = document.getElementById('tortaChart').getContext('2d');
		var tortaChart = new Chart(ctx, {
			type: 'pie',
			data: {
				labels: [],  // Inicialmente vacío, se actualizará con la primera página
				datasets: [{
					label: 'Coincidencias',
					//label: 'Aparece',
					data: [],  // Inicialmente vacío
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
						text: 'Gráfico de Torta - Cantidad de Temas'
					},
					datalabels: {
						formatter: (value, context) => {
							return context.chart.data.labels[context.dataIndex]; // Mostrar el tema
						},
						color: '#fff', // Color del texto de la etiqueta
						anchor: 'end', // Posicionar la etiqueta al final del segmento
						align: 'start' // Alinear la etiqueta al inicio del segmento
					}
				}
			}
		});

		// Actualizar el gráfico cuando se cambie de página en la tabla
		$('#vocesTable').on('draw.dt', function() {
			actualizarGrafico();
		});

		// Llamar a la función para inicializar el gráfico con los datos de la primera página
		actualizarGrafico();
	});
	
</script>
</body>
</html>
