<?php
header ('Content-type: text/html; charset=utf-8');
include("../../fallos/funciones/ip.php");

$Ip = getRealIpAddr(); // echo $Ip; $Ip = '';
if($Ip==""){header("Location: http://www.jus.mendoza.gov.ar/inicio"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
<style>
html, body {
  height: 100%;
  margin: 0;
}


body{
  margin:0 auto;
  /*font-family: "Lato", sans-serif;*/
  font-family:Arial, Helvetica, sans-serif;
  width:98%;	
  
}
body *{margin:0; }

#top{height:10%; margin:0; background-color:#fff; min-height:10%; /*border-bottom:1px solid */
background-image:url(../interno/anexo/images/logo_biblio2.png); background-position:0px 2px; background-repeat:no-repeat; background-size:contain; }

.separa{height:2%; min-height:2%; background-color:#fff; }

.sidebar {
  margin: 0;
  padding: 0;
  width: 300px;
  background-color:#F5FAFE;
/*  background-color: #fff;*/
  position: fixed;
  height: 87%;
  min-height:87%;
  overflow: auto;
}

.sidebar a {
  display: block;
  color: black;
  padding: 15px 15px;
  text-decoration: none;
  font-size:15px;
}
 
.sidebar a.active {
  background-color:#2c8bc5;
  color: white;
  margin:0px 0px 10px 0; 
  padding: 15px;
}

.sidebar a:hover:not(.active) {
  
  /*background-color:#F1F1F1;
  color: white;*/
  border-bottom:1px solid #115c7b;
   border-top:1px solid #115c7b;
   background-color:#FFFFFF;
   color:#000000; font-weight:bold;
}

div.content {
  margin-left: 300px;
  padding: 0px 16px;
  /*height: 1000px;*/
  height:87%;
}
#pie{height:1%; max-height:1%; background-color:#115c7b; clear:both; }

iframe{width:100%; height:80%; border: outset #f1f1f1; }
.alto{height:19%; min-height:19%; }

.caratula{border-top:2px solid lightgrey; padding:15px 5px 1px 5px; font-weight:bold; font-size:17px; }

.ficha{padding:10px 5px 0 5px; }

.ficha p{padding:3px 0 2px 0; font-size:15px;  }

.eti{font-weight:bold; font-size:14px; color:#666666; }







@media screen and (max-width: 700px) {
  .sidebar {
    width: 100%;
    height: auto;
    position: relative;
  }
  .sidebar a {float: left;}
  div.content {margin-left: 0;}
}

@media screen and (max-width: 400px) {
  .sidebar a {
    text-align: center;
    float: none;
  }
}
</style>
<script type="text/javascript">
/* Free code from dyn-web.com */

// Two choices for loading new pages into the iframe 

// dom0 frames referencing 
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

<title>LATERAL</title>

</head>
<body id="esBody">

<div id="top"></div>
<div class="separa"></div>

<div class="sidebar">
  <a class="active" href="">Fallo Destacado</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7108164374" target="frm" onClick="return changeIframeSrc('frm', this.href)">Tercera Cámara en lo Civil</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6592381448" target="frm" onClick="return changeIframeSrc('frm', this.href)">Tribunal de Gestión Asociada</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/fallos/01CC03/53718_CFJ.php" target="frm" onClick="return changeIframeSrc('frm', this.href)">Microjuris</a>
  <a href="http://wwwjuri.jus.mendoza.gov.ar/fallos/01CC03/53718_CFJ.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">La Ley - Nota a Fallo: Twitter.  Contenidos  que  generan  daño.  El  rol  de  los  influencers.  El  impacto  del  twibel,  los  retuits y el “escrache” o linchamiento virtual - Pág. 5</a>
</div>

<div class="content">
 <div class="alto">
 	<p class="caratula">C. F. J. Y R. F. C/ C. M. V. P/ ACCIÓN PREVENTIVA</p>
	<div class="ficha">
		<p><span class="eti">Segunda Instancia: </span> 09/09/2019 - Tercera Cámara en lo Civil - Jueces: Colotto, Márquez Lamená, Ambrozini Roccuzzo</p>
		<p><span  class="eti">Primera Instancia: </span> 13/02/2019 - Primer Tribunal de Gestión Asociada - Juez: Penisse</p>
		<p><span  class="eti">Voces: </span> DAÑO - REDES SOCIALES - TWITTER</p>
	</div>
 </div>
 <iframe src="http://wwwjuri.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7108164374" id="frm" name="frm"></iframe>
 
 
 
 
</div>

<div id="pie"></div>
</body>
</html>
