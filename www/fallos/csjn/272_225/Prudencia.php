<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../../css/grilla.css" rel="stylesheet">
    <link href="../../css/csjn.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
<style>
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
<title>Prudencia</title></head>

<body id="esBody">


<div id="mySidenav" class="sidenav">
	
    <span id="abrir" onclick="openNav()"><i class="fa-solid fa-square-caret-right"></i></span>	
    <span id="cerrar" onclick="closeNav()"><i class="fa-solid fa-square-caret-left"></i></span>  
	
    <div id="contenido">    
    	<div class="row">
            <div class="c100"><img src="../../images/logo_inverso.png"  alt="Biblioteca"></div>
        </div>
        <div class="row">
        	<div class="c100 csjn">Corte Suprema de Justicia de la Nación</div>
        </div>
    	<div class="row">
    	  <div class="c100 datos fallos">Fallos: 272:225</div></div>
        <div class="row">
        	<div class="c100 datos mas">Prudencia Cía. Argentina de Seguros Grales. S.A. c/ Capitán y/o Propietario y/o Armador del Buque Rhone. Giralt, Agustín y otros. Visca, Andrés ­suc.­. Salvador de Otamendi, Mercedes c/ Beltrame, Italo Francisco y otro. Rodríguez, Julio c/ Kupervaser, León. Ruata, Alfredo y otros c/ Banco Central de la República Argentina.</div>
        </div>        
        <div class="row"><div class="c100 datos mas">1968</div></div>
        <div class="row">
        	<div class="c100 datos mas">
            	Info. descargada el 19/10/2023 de 
                <a href="http://sjconsulta.csjn.gov.ar/sjconsulta/fallos/consulta.html" 
                title="Corte Suprema de Justicia de la Nación" target="_blank">CSJN</a>
            </div>
        </div> 
       
        <div id="menu" class="menu">
    
    		<a title="Fallo" href="fallo.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">Fallo C.S.J.N.</a>
			<a title="Sumario" href="sumarios.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">Sumarios</a>
    
    		<!--
			<a title="Reseña" href="resena.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">Reseña</a>
			<a title="Dictamen MPF" href="dictamen.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">Dictamen MPF</a>    
            -->
			
    	</div><!--id="menu"-->
        
    </div><!--id="contenido"-->
	
</div><!-- id="mySidenav" -->

<div id="main">
  <div class="fra"><iframe src="fallo.pdf" id="frm" name="frm"></iframe></div>
</div>

<script>
function openNav() {
  document.getElementById("mySidenav").style.width = "30%";
  document.getElementById("main").style.marginLeft = "30%";
  document.getElementById("abrir").style.display = "none"; 
  document.getElementById("cerrar").style.display = "block"; 
  document.getElementById("contenido").style.display = "block";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "28px";
  document.getElementById("main").style.marginLeft= "28px";
  document.getElementById("abrir").style.display = "block"; 
  document.getElementById("cerrar").style.display = "none"; 
  document.getElementById("contenido").style.display = "none";
}
</script>
   

</body>
</html>