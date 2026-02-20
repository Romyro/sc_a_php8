<?php header ('Content-type: text/html; charset=utf-8'); ?>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!--<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">-->
<title>BIBLIOTECA - ANEXO</title>

<link rel="stylesheet" href="css/busquedas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/modal.css" type="text/css" media="all">

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/menus.js"></script>
<script language="javascript" type="text/javascript" src="funciones/listado.js"></script>
<style>
/*http://stackoverflow.com/questions/23688025/making-a-simple-tooltip-with-only-html-css-and-js*/

.hc{text-align:center; }
.hi{text-align:justify; }
.hd{text-align:right; }

.hc, .hi, .hd{margin:0; padding:5px; }

.subcolumns{border-bottom:1px solid #000000; padding:5px 0; }

#tipo, #aaaa, #mes, #editorial, #inventario, #titulo, #autor{font-size:11px; width:99.9%; margin:0; padding:0;}

#tipo option, #aaaa option, #mes option, #editorial option, #inventario option, #titulo option, #autor option{padding:1px 0 1px 3px; font-size:11px;}

.encabezado{background-color:#D5DEE8; }
.subcolumns.encabezado div div{font-weight:bold; color:#34495E;  }

#sonFiltros.subcolumns{padding:0; margin:0; border-bottom:0; border-top:1px solid #000000; 
padding:10px 0 0 0; background-color:#D5DEE8; }
#sonFiltros.subcolumns div div.hi,
#sonFiltros.subcolumns div div.hc,
#sonFiltros.subcolumns div div.hd{padding:0 }
#sonFiltros.subcolumns div div label{margin-left:3px; }
</style>

</head>
<body> 
<div id="menuD" class="fixed"></div>
<a name="arriba" id="arriba"></a>	
<div id="top">	
	<img src="/biblioteca/interno/axo1/images/logo.png">
	<div id="menuH"></div>
</div><!--top-->

<div id="cuerpo">

<div id="contenido">	
	<div id="esListado" style="font-size:12px; "></div>		
	

<button id="myBtn">Open Modal</button>	
<!-- The Modal -->
<div id="myModal" class="modal">
  <!-- Modal content -->
  <div class="modal-content">
    <div class="modal-header">
      <span class="close">&times;</span>
      <h2>Modal Header</h2>
    </div>
    <div id='modalbody' class="modal-body">
      <p>Some text in the Modal Body</p>
      <p>Some other text...</p>
    </div>
    <div class="modal-footer">
      <h3>Modal Footer</h3>
    </div>
  </div>

</div>
	
</div><!--contenido-->

	<div id="pie"> </div>
</div><!--cuerpo-->
<a name="abajo" id="abajo"></a>

<script>
window.onload = function(){	
	menus();//menus.js
	if($('mh3')){$('mh3').className = "active";}
	filtros();
}();


// Get the modal
var modal = document.getElementById("myModal");

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal 
btn.onclick = function() {
  modal.style.display = "block";
}

// When the user clicks on <span> (x), close the modal
span.onclick = function() {
  modal.style.display = "none";
}

// When the user clicks anywhere outside of the modal, close it
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>


</body>
</html>
