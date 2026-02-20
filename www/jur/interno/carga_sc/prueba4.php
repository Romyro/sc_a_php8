<!DOCTYPE html>
<html>
<head>
<title>grilla</title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
.buscador-avanzado {
    display: flex;
    justify-content: center; /* Centra los elementos */
    align-items: center;
    width: 70%;
    padding: 20px;
    background: #f8f9fa; /* Fondo claro */
    border-radius: 8px;
	border: 1px solid #ccc;
}

.contenedor-columnas {
    display: flex;
    gap: 10px; /* Espaciado entre columnas */
    width: 100%;
    justify-content: space-between; /* Separa izquierda y derecha */
}

.columna-izquierda {
    flex: 0 0 30%; /* Ocupa el 30% del ancho */
    display: flex;
    align-items: center;
    gap: 5px;
    flex-wrap: nowrap;
}

.columna-derecha {
    flex: 0 0 70%; /* Ocupa el 70% del ancho */
    display: flex;
    align-items: center;
    gap: 5px;
    flex-wrap: nowrap;
}

.columna input,
.columna select {
    flex: 1; /* Ocupa el espacio restante */
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.columna button {
    width: 30px; /* Ancho fijo */
    height: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

/* Responsive */
@media (max-width: 768px) {
    .contenedor-columnas {
        flex-direction: column;
        align-items: center;
        gap: 15px;
    }

    .columna-izquierda,
    .columna-derecha {
        width: 100%;
        justify-content: center;
    }
}

</style>
</head>
<body>
<div id="masBuscador" class="buscador-avanzado">            
	<div class="contenedor-columnas">
            <div class="columna columna-izquierda">
                <input type="date" id="da_fecha">
                <button id="borraFec"><i class="fa fa-close"></i></button>
            </div>
        <div class="columna columna-derecha">
            <input type="text" id="da_libre" placeholder="Libre">
            <button id="borraLib"><i class="fa fa-close"></i></button>
        </div>
    </div><!-- class="contenedor-columnas"-->
    
    
    <div class="contenedor-columnas">
                    <div class="columna columna-izquierda">
                        <input type="text" id="da_libro" placeholder="Libro" oninput="formatoLF(this)">
                        <input type="text" id="da_fojas" placeholder="Fojas" oninput="formatoLF(this)">
                        <button id="borraUbi" class="button is-white borra"><i class="fa fa-close"></i></button>
                    </div>
                    <div class="columna columna-derecha">
                        <input type="text" id="da_causa" placeholder="Expediente / Carátula">
                        <button id="borraCau" class="button is-white borra"><i class="fa fa-close"></i></button>
                        
                        <select id="da_compe">
                        <option value="">Competencia</option>
                        <option value="S1">Sala Primera</option>
                        <option value="S2">Sala Segunda</option>
                        <option value="ORI">Competencia Originaria</option>
                        </select>
                        <button id="borraComp"><i class="fa fa-close"></i></button>
                    </div>
                </div><!-- class="contenedor-columnas"-->
</div>
</body>
</html>