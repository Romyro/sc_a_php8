<!DOCTYPE html>
<html>
<head>
<title>grilla</title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>


#elFallo .case-card {
	background-color: #f8f9fa; /* Blanco muy claro para las tarjetas */
	background-color: #FFFFFF;
	border: 1px solid #dee2e6; /* Borde gris claro para las tarjetas */
	/*margin: 2rem auto;*/
	margin: auto;
	padding: 1.5rem;
	border-radius: 12px;
	box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

#elFallo .case-card .rojo { color:#F00; } 

#elFallo .case-card h2 {
	font-size: 1.6em;
	margin-top: 0;
	margin-bottom: 20px;
	color: #000;
	border-bottom: 1px solid #e0e0e0;
	padding-bottom: 5px; 
}

#elFallo .case-card h3{
	font-size: 1.3em;
	font-weight: normal;
}

#elFallo .case-card .dato {
	margin-top: 1rem;
	padding: 0.3rem 0.3rem 0.3rem 0;	
}

#elFallo .case-card .info-grid {
	display: grid;
	/*grid-template-columns: 1fr 1fr;
	grid-template-columns: 1fr 1fr 1fr;*/
	gap: 0.5rem 1rem;
	margin: 0.5rem 0;
}

.info-grid.col_01 {grid-template-columns: 1fr; }
.info-grid.col_02 {grid-template-columns: 1fr 1fr; }
.info-grid.col_03 {grid-template-columns: 1fr 1fr 1fr; }
.info-grid.col_04 {grid-template-columns: 1fr 1fr 1fr 1fr; }

#elFallo .case-card .info-grid .grilla {
	background-color: #E1E8EE;
	background-color: #DCE3F1;
	padding: 0.5rem 0.5rem 0.5rem 0.5em;
	border-radius: 4px;
	display: flex;
	gap: 5px;
}

#elFallo .case-card .eti,
#elFallo .case-card .info-grid .grilla .eti_izq,
#elFallo .case-card .info-grid .grilla .eti_der {
	font-size:small;
	color:#666;
	display: inline-block; /* Cambia el comportamiento predeterminado del span para permitir especificar ancho */
	padding-right: 5px;
}


</style>
</head>
<body>
<div id="elFallo">
	<i class="fa-solid fa-xmark cerrarIcono" onclick="resetear()"></i>
    
    <div class="case-card">
    	<h2>13-05146243-7/2</h2>
        <h3>TOHME ALFREDO FEDERICO ADMINISTRADOR DEFINITIVO EN SUCESION DE TOHME ROBERTO EN J° 13-05146243-7 TOHME, ROBERTO C/NATALIA SILVANA CRUZ VILLAFAÑE Y OTS. S/ DILIGENCIAS PRELIMINARES P/ RECURSO EXTRAORDINARIO PROVINCIAL</h3>
        
        
        <div class="info-grid col_01">
        	<div class="grilla">
            	<span class="eti_izq">Jueces:</span><span id="firmantesF">Day - Llorente - Gomez</span>
            </div>
        </div>
        
        <div class="info-grid col_03">
        	<div class="grilla">
            	<span class="eti_izq">Fecha:</span>03/02/2025
            </div>
            <div class="grilla">
            	<span class="eti_der">Competencia:</span>Sala Primera
            </div>
            <div class="grilla">
            	<span class="eti_izq">Tipo:</span>Sentencia<span class="eti_der">Ubicación:</span>
            </div>
            <div class="grilla">
            	<span class="eti_izq">Fallo:</span> <span id="fallo">4571</span>
            </div>
           
            <div class="grilla">
            	<span class="eti_der">Enlace:</span><a class="fallo-link" target="_blank" href="https://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=10962523592"><i class="fa-solid fa-file-lines"></i> Texto Completo</a>
            </div>
            <div class="grilla">
            	<a href="#" class="historialF" onclick="historial_fallo('4571')"><i class="fa-solid fa-clock"></i></a><span class="subido">Subido a Base Externa: 17/02/2025</span>
            </div>
    	</div>
            
        <div class="info-grid col_02">
        </div> 
	</div>
</div>
</body>
</html>