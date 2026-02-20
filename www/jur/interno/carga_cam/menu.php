<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("funciones/sessions.php");
////print_r($_SESSION);


?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/base.css" rel="stylesheet">
    <link href="css/grilla.css" rel="stylesheet">
	<title>CÁMARAS</title>

<style>

.header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 20px 10px 0px;
    background-color: #f0f0f0;
    border-bottom: 1px solid #ccc;
    flex-wrap: wrap;
}

.navbar {
  overflow: hidden;
  background-color: #0062A9;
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
  background-color: #33b9eb;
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

iframe{  
	width: 100%;
	border: none;
	height:99.5vh; 
}

</style>




<script type="text/javascript">

function loadIframe(iframeName, url) {
    if ( window.frames[iframeName] ) {
        window.frames[iframeName].location = url;   
        return false;
    }
    return true;
}

// assign new url to iframe element's src property
function changeIframeSrc(id, url) {
	
    if (!document.getElementById) return;
    var el = document.getElementById(id);
    if (el && el.src) {
        el.src = url;
        return false;
    }
		
    return true;
}


</script>

</head>

<body id="esbody">


	<div class="header">
    	<a href="https://jusmendoza.gob.ar/" class="logo" title="Poder Judicial Mendoza" target="_blank">
        	<img src="images/cropped-logo-home-2-1.png" height="60px" alt="Logo">
    	</a>
    </div>
    
    <div class="navbar">
      <a href="https://jusmendoza.gob.ar/">Inicio</a>
        
      <div class="dropdown">
        <button class="dropbtn">Carga C&aacute;m. Civiles
          <i class="fa fa-caret-down"></i>
        </button>
        <div class="dropdown-content">
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"primera","1CC1")'>Primera - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"segunda","1CC2")'>Segunda - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"tercera","1CC3")'>Tercera - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"cuarta","1CC4")'>Cuarta - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"quinta","1CC5")'>Quinta - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"primera2","2CC1")'>Primera - Circ. 2</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"segunda2","2CC2")'>Segunda - Circ. 2</a>
        </div>
      </div> 
      
      <div class="dropdown">
      	<button class="dropbtn">Carga C&aacute;m. Familia
          <i class="fa fa-caret-down"></i>
        </button>
        <div class="dropdown-content">
        	<a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"primera","1CF1")'>Primera - Circ. 1</a>
        </div>       
      </div>
      
      <div class="dropdown">
        <button class="dropbtn">Carga C&aacute;m. Trabajo
          <i class="fa fa-caret-down"></i>
        </button>
        <div class="dropdown-content">
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"primera","1CT1")'>Primera - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"segunda","1CT2")'>Segunda - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"tercera","1CT3")'>Tercera - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"cuarta","1CT4")'>Cuarta - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"quinta","1CT5")'>Quinta - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"sexta","1CT6")'>Sexta - Circ. 1</a>
          <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"septima","1CT7")'>Séptima - Circ. 1</a>
         <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"bibpritra2","2CT1")'>Primera - Circ. 2</a>
         <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"bibpritra3","3CT1")'>Primera - Circ. 3</a>
         <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"bibsegtra3","3CT2")'>Segunda - Circ. 3</a>
         <a href='../../../camarasjuris/interno/carga/carga.php' onClick='return parche_usuario("frm",this.href,"bibpritra4","4CT1")'>Primera - Circ. 4</a>
        </div>
      </div> 
      
      <a href='subir_cam.php' onClick='return parche_usuario("frm",this.href,"","")'>Base Externa</a>
      
    </div>



	<div class="fra">
    	<iframe src="" id="frm" name="frm"></iframe>
    </div>

<script>


function parche_usuario(id,url,usr,trb){
	
	if ( usr != "" && trb != "" ){
		var parche = "usuario" +"=usuario=" + usr + "|tribunal=" + trb + "; path=/camarasjuris/interno/carga";		
		document.cookie = parche; 
	} else {
		document.cookie = "usuario=; path=/camarasjuris/interno/carga; expires=Thu, 01 Jan 1970 00:00:00 UTC";
	}
	
	if (!document.getElementById) return;
    var el = document.getElementById(id);
    if (el && el.src) {
        el.src = url;
        return false;
    }
		
    return true;
}

</script>
</body>
</html>