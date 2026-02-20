
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráfico con datos dinámicos</title>
    
    <!-- Incluir jQuery y DataTables -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    
    <!-- Incluir Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	
	<script src="funciones/voces_prueba.js"></script> 

<style>
table {
	width: 90%; 
	margin: 10px auto;
	border-collapse: collapse;
}

th {
	text-align:center; 
}

th, td { 
	padding: 10px;
	border-bottom: 1px solid #DDD;
    text-align: center;
}

td {
	text-align:justify; 
}
      
        
th {
	background-color: #f2f2f2;
}

canvas {
            margin: 50px auto;
            display: block;
            width: 60%;
            height: 400px;
        }
.botonera{
	text-align:center;
	padding:20px 0;
}

button{
	padding:10px 20px;
	text-align:center;
	
}
</style>

</head>

<body id="esbody">
<!--
    <div style="width: 90%; margin: auto;">
        <canvas id="myChart"></canvas>
    </div>
	-->
    <div class="contenedor">
        <div class="info">
            <h1>Qué hace esta página ?</h1>
            <h2>En tablas <b>sc_sumarios</b> o <b>cc_sumarios</b> o <b>cor_base_sumarios</b> o <b>cor_sumario</b></h2>
            <ul>
                <ol>fixea que en campo voces los guiones sean del tipo "VOZ1 - VOZ2"</ol>
            </ul>
            
            
            //lee en cor_base_sumarios todas las voces usuadas y las pasa a la tabla cor_base_voces <br> 
        </div>
        
        
        <div class="row">
            <div class="c50">
                <select id="tabla">
                    <option value="">Seleccionar</option>
                    <!--<option value="cor_base_sumarios">cor_base_sumarios</option>
                    <option value="cor_sumarios">cor_sumarios</option>
                    <option value="cc_sumarios">cc_sumarios</option>-->
                    <option value="sc_sumarios">sc_sumarios</option>                
                </select>
            </div>
        </div>
        
        
        <div class="botonera"><button onClick="prueba()">Ejecutar</button></div>    
        <div id="esRespuesta"></div>
        <canvas id="tortaChart"></canvas>
    </div><!-- class="contenedor"-->    

    <script>
	
    </script>
</body>
</html>
