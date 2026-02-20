<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
   	
    <link href="css/base.css" rel="stylesheet">
	<link href="css/grilla.css" rel="stylesheet">
    <link href="css/formulario.css" rel="stylesheet">
    <!--
   
    <link href="css/voces.css" rel="stylesheet">
    <link href="css/voces_sidebar.css" rel="stylesheet">
    <link href="css/voces_accordion.css" rel="stylesheet">
    -->
    
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>  
	<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    
    
 	<script src="funciones/eventos.js"></script>
    <!--
    <script src="funciones/filtros.js"></script>
    <script src="funciones/buscador.js"></script>
    -->
	<title>PROTOCOLOS</title>

<style>

nav {
  overflow: hidden;
  background-color: #333;
}

nav a {
  float: left;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

nav a:hover {
  background-color: #ddd;
  color: black;
}

nav a.active {
  background-color: #04AA6D;
  color: white;
}


#b_Top {
  display: none;
  position: fixed;
  bottom: 20px;
  left: 30px;
  z-index: 99;
  font-size: 18px;
  border: none;
  outline: none;
  background-color: red;
  color: white;
  cursor: pointer;
  padding: 15px;
  border-radius: 4px;
}

#b_Top:hover {
  background-color: #555;
}


</style>

<script>
	
</script>


</head>

<body id="esbody">

	<button onclick="topFunction()" id="b_Top" title="Ir a arriba">Top</button>	
    <header>
    </header>
	<nav>    	
        <a href="#" class="active">Inicio</a>
        <a href="#">Cargar</a>
        <a href="#">Consultar</a>
        <a href="#">Pautas</a>    
    </nav>
    
    <div class="formulario">
    	
        <div class="row">
        	<div class="c15 der"></div>
            <div class="c80"></div>
            <div class="c10 izq"></div>
        </div>
    	
        <div class="row">
        	<div class="c10 izq"></div>        
            <div class="c40">
            	<select id="tipo">
                	<option value="">Tipo de Resolución</option>
                    <option value="A">Auto</option>
                    <option value="S">Sentencia</option>
                    <option value="CP">Corte en Pleno</option>
                    <option value="P">Plenario</option>
                </select>
            </div>      
            <div class="c40">
            	<select id="competencia">
                	<option value="">Competencia</option>
                    <option value="0">Originaria</option>
                    <option value="1">Sala Primera</option>
                    <option value="2">Sala Segunda</option>
                </select>
            </div>
           
            <div class="c10 izq"></div>
        </div>
        
        <div class="row">
        	<div class="c10 izq"></div>
        	<div class="c37"><input type="date" id="fecha" name="fecha"></div>
            <div class="c03 izq" style="background-color:#093"> b</div>
            <div class="c37"><input type="text" id="cuij" name="cuij" placeholder="CUIJ" ></div>
            <div class="c03 izq" style="background-color:#093">b</div>
            <div class="c10 izq"></div>
        </div>
        
        <div class="row">
        	<div class="c10 izq"></div>
            <div class="c77"><textarea id="caratula" rows="3" placeholder="Carátula"></textarea></div>
            <div class="c03 izq" style="background-color:#093">b</div>
            <div class="c10 izq"></div>
        </div>        
        
        <div class="row" id="jueces_1">
        	<div class="c10"></div>
            <div class="c27" id="j1"><select id="juez_1"><option value="">Juez 1</option></select></div>
            <div class="c26"><select id="juez_2"><option value="">Juez 2</option></select></div>
            <div class="c27"><select id="juez_3"><option value="">Juez 3</option></select></div>
            <div class="c10 izq"></div>
        </div>       
        
        <div class="row" id="jueces_2">
        	<div class="c10"></div>
            <div class="c27"><select id="juez_4"><option value="">Juez 4</option></select></div>
            <div class="c26"><select id="juez_5"><option value="">Juez 5</option></select></div>
            <div class="c27"><select id="juez_6"><option value="">Juez 6</option></select></div>
            <div class="c10 izq"></div>
        </div>      
        
        <div class="row" id="jueces_3">
        	<div class="c10"></div>
            <div class="c27"><select id="juez_7"><option value="">Juez 7</option></select></div>
            <div class="c26"></div>
            <div class="c27"></div>
            <div class="c10 izq"></div>
        </div>
        
        
    </div>
</body>
</html>