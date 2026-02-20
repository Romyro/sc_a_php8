<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");

		
   

    // Obtener el año seleccionado del formulario, si está presente
    $selectedYear = isset($_GET['year']) ? intval($_GET['year']) : 2024; // Valor por defecto

    // Definir el rango de fechas basado en el año seleccionado
    $startDate = $selectedYear . '0101'; // Primer día del año
    $endDate = ($selectedYear + 1) . '0101'; // Primer día del siguiente año

    $sql = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS vo 
            FROM sc_fallos AS f 
            INNER JOIN sc_sumarios AS s ON f.fallo = s.fallo
            WHERE f.sala LIKE '1'
            AND f.fecha >= '$startDate' 
            AND f.fecha < '$endDate'";

    $res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
    $can = $res->RecordCount();	

    if ($can == 1) {
        $vo = $res->fields['vo']; 
        $vo = trim($vo);
        $vo = str_replace('  ', ' ', $vo);	
        $vo = str_replace(' -', '-', $vo);	
        $vo = str_replace('- ', '-', $vo);	
        $vo = str_replace('  ', ' ', $vo);
	
        $Vo = explode("-", $vo);
        $data = array_count_values($Vo);
        arsort($data);
        
        // Mostrar los resultados
      /*  echo "<h2>Resultados para el año $selectedYear</h2>";
        echo "<pre>";
        print_r($data);
        echo "</pre>";*/
    }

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
            width: 60%;
            height: 400px;
        }
    </style>
</head>
<body>

    <h2 style="text-align: center;">Tabla de Frecuencia de Voces</h2>
    <form method="GET" id="yearForm">
        <label for="year">Selecciona el año:</label>
        <select name="year" id="year">
            <option value="2022">2022</option>
            <option value="2023">2023</option>
            <option value="2024">2024</option>
            <option value="2025">2025</option>
            <!-- Agregar más años según sea necesario -->
        </select>
        <button type="submit">Buscar</button>
    </form>
    <!-- Tabla HTML -->
    <table id="vocesTable" class="display">
        <thead>
            <tr>
                <th>Voz</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data as $voz => $cantidad): ?>
                <tr>
                    <td><?php echo utf8_encode($voz); ?></td>
                    <td><?php echo $cantidad; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Canvas para el gráfico de torta -->
    <canvas id="tortaChart"></canvas>
    
    <!-- Canvas para el gráfico de torta multiple-->
    <canvas id="tortaChartMul"></canvas>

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
			type: 'bar',
			data: {
				labels: [],  // Inicialmente vacío, se actualizará con la primera página
				datasets: [{
					label: 'Cantidad de veces usada',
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
						text: 'Gráfico de Torta - Cantidad de Voces'
					},
					datalabels: {
						formatter: (value, context) => {
							return context.chart.data.labels[context.dataIndex]; // Mostrar la voz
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
