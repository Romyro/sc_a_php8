<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
require '../../../sij/doctrina/funciones/pie.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="../../../sij/doctrina/css/base.css" rel="stylesheet">
    <link href="../../../sij/doctrina/css/grilla.css" rel="stylesheet">
	<title>Minera San Jorge</title>
	
<style>

.imagen{height:60px; border:0; }
.col-container {
  display: table;
  width: 100%;
  
}
.col {
  display: table-cell;
  padding: 0px;
}



#menu a{display:block; padding:7px; margin-left:30px; text-decoration: none;  transition: 0.3s; color:#246ab7; font-weight:normal; }

#menu a:hover{color:#069; background-color:#F1F1F1; }

#btn{background-color:#fff;}

#btn a{color:#000; }

iframe{height:100%; width:100%; border:none; }

#fder{display:none; }

a.closebtn{text-decoration:none; transition: 0.3s;}

@media only screen and (max-width: 600px) {
  .col { 
    display: block;
    width: 100%;
  }
}

</style>

	
<script type="text/javascript">

function $(element) {
	var element = document.getElementById(element);
  	return element;
}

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


<body id="esbody" style="overflow:hidden; padding-bottom:25px;">
<div id="top"></div>
<div class="col-container">
  <div id="menu" class="col" style="width:19%; vertical-align:top; ">
  	<img class="imagen" src="../../../sij/doctrina/consulta/images/logo_biblio.png">
    <p>&nbsp;</p>
    <p>&nbsp;</p>
    
    <a href="FALLO CSJ 000916_2018_RH001.pdf" title="Corte Suprema de Justicia de la Nación" target="frm" onClick="return changeIframeSrc('frm', this.href)">C.S.J.N. - Fallo: 28/10/2021</a>
    
    <a href="DICTAMEN MPF CSJ 000916_2018_RH001.pdf" title="Ministeio Público Fiscal de la Nación" target="frm" onClick="return changeIframeSrc('frm', this.href)">M.P.F.N. - Dictamen: 08/11/2019</a></a>
    <a href="170418_Minera_sc.php" title="Suprema Corte de Justicia - Mendoza" target="frm" onClick="return changeIframeSrc('frm', this.href)">S.C.J.Mza. - Sentencia: 18/04/2017</a>
  </div>

  <div  id="btn" class="col" style="width:1%; vertical-align:middle; border-right:1px dotted #666; border-left:1px dotted #666;">
    <a href="javascript:void(0)" class="closebtn" onclick="manejarMenu()"><i class="fas fa-angle-double-right" id="fder"></i><i class="fas fa-angle-double-left" id="fizq"></i></a>
  </div>

  <div id="main" class="col" style="width:70%;">
    <iframe src="FALLO CSJ 000916_2018_RH001.pdf" id="frm" name="frm"></iframe>
    
  </div>
</div>

<div id="foot"><p>&nbsp;</p></div>
<script type="text/javascript">




if($('menu')){$('menu').style.display = "table-cell"; }

function manejarMenu(){
	var estado = $('menu').style.display;
	if(estado == "none"){
		$('menu').style.display = "table-cell"; 
		$('main').style.width = "70%";
		$('fder').style.display = "none";		
		$('fizq').style.display = "block";
	
	}
	else{
		$('menu').style.display = "none"; 
		$('main').style.width = "99%";
		$('fder').style.display = "block";		
		$('fizq').style.display = "none";
	}	
	
	
}


var v = tamVentana();
var a = document.getElementById('top').offsetHeight;
var b = document.getElementById('foot').offsetHeight;
var c =  v[1] - (a + b - 20 ); // alert(c);
document.getElementById('frm').style.height = c + "px";

//alert(v[1]);
//var c =

function tamVentana() {
  var tam = [0, 0];
  if (typeof window.innerWidth != 'undefined')
  {
    tam = [window.innerWidth,window.innerHeight];
  }
  else if (typeof document.documentElement != 'undefined'
      && typeof document.documentElement.clientWidth !=
      'undefined' && document.documentElement.clientWidth != 0)
  {
    tam = [
        document.documentElement.clientWidth,
        document.documentElement.clientHeight
    ];
  }
  else   {
    tam = [
        document.getElementsByTagName('body')[0].clientWidth,
        document.getElementsByTagName('body')[0].clientHeight
    ];
  }
  return tam;
}
</script>
</body>
</html>
