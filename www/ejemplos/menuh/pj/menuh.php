<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {
  font-family: Arial, Helvetica, sans-serif;
}

.navbar {
  overflow: hidden;
  background-color: #333;
}

.navbar a {
  float: left;
  font-size: 16px;
  color: white;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
}

.dropdown {
  float: left;
  overflow: hidden;
}

.dropdown .dropbtn {
  font-size: 16px;  
  border: none;
  outline: none;
  color: white;
  padding: 14px 16px;
  background-color: inherit;
  font-family: inherit;
  margin: 0;
}

.navbar a:hover, .dropdown:hover .dropbtn {
  background-color: red;
}

.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}

.dropdown-content a {
  float: none;
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
  text-align: left;
}

.dropdown-content a:hover {
  background-color: #ddd;
}

.dropdown:hover .dropdown-content {
  display: block;
}
</style>
</head>
<body>

<div class="navbar">
	
	<div class="dropdown">
    	<button class="dropbtn"><a href="http://www.jus.mendoza.gov.ar/inicio">Inicio&nbsp;&nbsp;<i class="fa fa-caret-down"></i></a></button>
    	<div class="dropdown-content">
      		 <a href="http://www.jus.mendoza.gov.ar/organizacion">Organización</a> 
 			 <a href="http://www.jus.mendoza.gov.ar/mapa-del-sitio">Mapa del sitio</a> 
 			 <a href="http://www2.jus.mendoza.gov.ar" target="_blank">Sitio antiguo</a> 
    	</div>
  	</div> <!--dropdown-->


	<div class="dropdown">
    	<button class="dropbtn"><a href="http://www.jus.mendoza.gov.ar/expedientes">Expedientes&nbsp;&nbsp;<i class="fa fa-caret-down"></i></a></button>
    	<div class="dropdown-content">
			 <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/listas.php">Listas diarias</a> 
 <a href="http://www.jus.mendoza.gov.ar/iurix-online/public/index.xhtml" target="_blank">Iurix Online</a> 
 <a href="https://notificaciones.jus.mendoza.gov.ar/user/login" target="_blank">Notificaciones Electrónicas</a> 
 <a href="http://www2.jus.mendoza.gov.ar/siccom/expedientes/index.php" target="_blank">Movimientos</a> 
 <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/estadistica.php" target="_blank">Estadísticas de publicaciones</a> 
 <a href="http://www.jus.mendoza.gov.ar/instructivos">Instructivos</a> 
 <a href="http://www.boletinoficial.mendoza.gov.ar/">Notificación por edictos</a> 
    	</div>
  	</div> <!--dropdown-->






  <a href="#home">Home</a>
  <a href="#news">News</a>
  <div class="dropdown">
    <button class="dropbtn">
      <i class="fa fa-caret-down"></i>
    </button>
    <div class="dropdown-content">
      <a href="#">Link 1</a>
      <a href="#">Link 2</a>
      <a href="#">Link 3</a>
    </div>
  </div> 
</div>

<h3>Dropdown Menu inside a Navigation Bar</h3>
<p>Hover over the "Dropdown" link to see the dropdown menu.</p>

</body>
</html>
