<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
$fechab = "";
if(isset($_GET['fecha']) && $_GET['fecha'] != ""){
	$fechab = $_GET['fecha']; 
	
}
?>
<script type="text/javascript" language="javascript">
	var fechab = '<?php echo $fechab; ?>';
</script>
<?php
	//echo $fechab; exit;
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
    <link href="../css/grilla.css" rel="stylesheet">
    <link href="../css/formulario.css" rel="stylesheet">
    <link href="../funciones/jquery_ui/jquery-ui.css" rel="stylesheet">
    <link href="css/base.css" rel="stylesheet">
    <link href="css/cal_calendar.css" rel="stylesheet">
   
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <script src="../funciones/jquery_ui/jquery-ui.js"></script>
    <script src="../funciones/jquery_ui/datepicker-es.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/index.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/boletin.js"></script>

	<title>NEO BOLETIN</title>

<style>

* {
	/*font-family: 'Font Awesome 5 Free' !important;*/
	line-height: 1.5;
}

.eti{
	color: #0072bb;
}

#picker{display:none; }

h1, h2, h3, h4, h5, h6 {
 /* font-family: 'Lato', sans-serif;
  font-weight:bolder;
  line-height:1.5;*/
}

h1{
	font-size: 2em; 		/* 32 px */
	/*margin-top: 0.67em;
	margin-bottom: 0.67em;*/
	margin-left: 0;
	margin-right: 0;
} 		

h2{
	font-size: 1.5em;		/* 24 px */ 
	margin-top: 0.83em;
/*	margin-bottom: 0.83em;
	margin-left: 0;
	margin-right: 0;*/
}

h3{
	font-size: 1.17em; 		/* 18.72 px */
	margin-top: 0.83em;
/*	margin-top: 1em;
	margin-bottom: 1em;
	margin-left: 0;
	margin-right: 0;*/
}		

h4{
	font-size: 1em;			/* 16 px */	
	margin-top: 0.83em;
/*	margin-top: 1.33em;
/*	margin-bottom: 1.33em;
	margin-left: 0;
	margin-right: 0; */
}

h5{
	font-size: .83em; 		/* 13.28 px */
/*	margin-top: 1.67em;
	margin-bottom: 1.67em;
	margin-left: 0;
	margin-right: 0;*/
}

h6{
	font-size: .67em; 		/* 10.72 px */
	margin-top: 2.33em;
/*	margin-bottom: 2.33em;
	margin-left: 0;
	margin-right: 0;*/
}	


.btn {
  /*background-color: DodgerBlue;
  border: none;
  color: white;*/
  padding: 7px 10px;
  font-size: 14px;
  cursor: pointer;
  border-radius:4px;
}

/* Darker background on mouse-over */
.btn:hover {
  /*background-color: RoyalBlue;*/
}


.btn i{font-size:14px; }


#datepicker{
	width:100px;
	text-align:center;
}

#esBoletin h2, 
#esBoletin h3, 
#esBoletin h4 {	
	line-height:1.5;
	/*border-bottom:1px dotted #000000;
	padding:20px;*/
}

#esBoletin .doctrina,
#esBoletin .fallo {
	padding: 20px 40px 10px 40px;
	border-bottom: 1px dotted #000000;	
}

#esBoletin .fallo .voces,
#esBoletin .doctrina .titulo{
	text-align:justify;
}


#esBoletin a{
	color: #306296; 
	text-decoration: none; 
	position: relative;
}

#esBoletin a::before{
  content: '';
  position: absolute;
  bottom: 0;
  right: 0;
  width: 0;
  height: 1px;
  background-color: #306296;
  transition: width 0.6s cubic-bezier(0.25, 1, 0.5, 1);
}

@media (hover: hover) and (pointer: fine) {
  #esBoletin a:hover::before{
    left: 0;
    right: auto;
    width: 100%;
  }
}


@media screen and (max-width: 600px) {
	
	#esBoletin div {font-size: 14px !important; }
	#esBoletin div a{font-size: 14px !important; }
	#calendario {
		display:none;
	}
	
	#picker {
		display:block; 
	}
	
	h1, h2, h3, h4{
		line-height:normal; 
		font-size: 16px;
	}
	
	
	#esBoletin .doctrina, 
	#esBoletin .fallo {
		 padding: 20px 20px 10px 10px;
		 line-height: normal;
		 /*font-size:16px;*/
	}
}

</style>
</head>

<body id="esbody">
	<button onclick="topFunction()" id="botonTop" title="Ir a Arriba"><i class="fas fa-angle-up"></i></button>
    

<div class="header" style="display:none;">
	<a href="http://jusmendoza.gob.ar/" title="Poder Judicial de Mendoza"><img src="../images/logo.png" alt="Poder Judicial Mendoza"></a>
</div>

<div class="navegador" style="display:none">
 	<div class="topnav" id="esTopnav"></div>    
</div>

<div class="subtop" style="display:none"></div>

<ul class="breadcrumb" style="display:none;">
    <li><a href="http://wwwjuri.jus.mendoza.gov.ar/bib/index.php">Biblioteca Martín Zapata</a></li>
    <li>Boletín</li>
</ul>

<div class="main" id="main" style="margin-top:20px;">
    
    <div class="row" id="picker">    	  
       	<div class="c50 izq"></div>
        <div class="c50"><span>Fecha: </span><input type="text" id="datepicker"></div>          
    </div>  	  
          
    <br> 
    <div id="calendario">   
        <div id="cal_contenedor">       	
            <div class="cal_row"> 
        
                <div id="cal_calendario">
                    <div id="cal_mm"></div>
                    <div id="cal_dd">                    	
                        <div id="cal_dm"></div>
                        <div id="cal_dn"></div>
                    </div>    
                </div><!--id="cal_calendario"-->
        
                <div id="cal_botonera">
                    <button id="cal_prev" class="cal_btn" onClick='cal_mover("restar")'><i class="fas fa-angle-double-left"></i></button>
                    <button id="cal_hoy" class="cal_btn" onClick="cal_hoy()" >Hoy</button>
                    <button id="cal_post" class="cal_btn" onClick='cal_mover("sumar")'><i class="fas fa-angle-double-right"></i></button>
                </div><!--id="cal_botonera"-->  
        
            </div><!--  class="cal_row" -->     
        </div><!-- id="cal_contenedor"-->    
        
        <div id="cal_sel"></div>
        <div id="cal_min"></div>
        
    </div><!-- id=calendario -->   	
        
    
    <a name="boletin" id="boletin"></a>
    <div id="esBoletin"></div> 
    
    
</div><!-- class="main" -->	  

<div id="esPie" class="pie" style="display:none"></div>

<script type="text/javascript" language="javascript">
 
$(document).ready(function() {  
	$(function() {
		$("#datepicker").datepicker({
				changeMonth: true,
				changeYear: true,					
				firstDay: 0,
				dateFormat: 'dd/mm/yy',
				minDate: '-30D',
				maxDate: '0D',	
				beforeShowDay: $.datepicker.noWeekends
		})
		$("#datepicker").datepicker( $.datepicker.regional[ "es" ] );
		
		$("#datepicker").change(
			function(){
				var fecha = $(this).val(); //alert(fecha);				
				var fe = $( "#datepicker" ).datepicker( "getDate" );
				var d = new Date(fe);
				cal_formar(d);
			}
		)	
						
	});                
});

window.onload = function(){
	menuPpal_jquery();
	armarPie_jquery();		
	if(fechab != ""){
		$("#datepicker").val(fechab);
		$("#calendario").css("display","none");
		buscarBoletin();
	}else{	
		cal_armar(200);
		disponibles();
	}
};


// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function() {
	scrollFunction();
};

function scrollFunction() {
	var bTop = document.getElementById("botonTop");
	if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){bTop.style.display = "block"; }
	else{bTop.style.display = "none"; }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}
</script>

<script type="text/javascript" language="javascript">
// Funciones para el calenadrio flotante
function cal_armar(alto){
	
	var ancho = alto * 90 / 100;	
	
	var cal_contenedor = document.getElementById('cal_contenedor');
	var cal_calendario = document.getElementById('cal_calendario');
	var cal_botonera = document.getElementById('cal_botonera');
	
	// altura
	cal_calendario.style.height = alto + "px";	
	cal_botonera.style.height = alto + "px";
	cal_contenedor.style.height = alto + "px";	
	
	// ancho	
	cal_calendario.style.width = ancho + "px";		
	cal_botonera.style.width = (ancho * 34 / 100) + "px"
	cal_contenedor.style.width = (ancho + cal_botonera.style.width) + "px";
	
	document.getElementById('cal_prev').style.marginTop = (alto * 5.5 / 100) + "px";
	document.getElementById('cal_prev').style.marginBottom = (alto * 2.6 / 100) + "px";
	
	document.getElementById('cal_post').style.marginTop = (alto * 2.7 / 100) + "px";
	document.getElementById('cal_post').style.marginBottom = (alto * 5.4 / 100) + "px";
	return;
			
}

function cal_formar(d){
	
	var Dias = ["Domingo","Lunes","Martes","Miércoles","Jueves","Viernes","Sábado"];
	var D = ["Dom.","Lun.","Mar.","Mié.","Jue.","Vie.","Sáb."];
	var Meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"]
		
	document.getElementById('cal_sel').innerHTML = d;
	document.getElementById('cal_dm').innerHTML = d.getDate();
	document.getElementById('cal_dn').innerHTML = D[d.getDay()];	
	document.getElementById('cal_mm').innerHTML = Meses[d.getMonth()];	
	
	// ddias : diferencias en días para el boton cal_post	
	var ddias = (new Date().getTime() - d.getTime()) / (1000 * 60 * 60 * 24); 	
	//alert(ddias);
	if(Math.floor(ddias) < 0){document.getElementById('cal_post').disabled = true; }
	if(Math.floor(ddias) == 0){document.getElementById('cal_post').disabled = true; }
	if(Math.floor(ddias) > 0){document.getElementById('cal_post').disabled = false; }

	var minimo = document.getElementById('cal_min').innerHTML;
	if(minimo != ""){
		var ddias2 = ( d.getTime() - new Date(minimo).getTime() ) / (1000 * 60 * 60 * 24); 	
		//alert(ddias2);	
		if(Math.floor(ddias2) < 0){document.getElementById('cal_prev').disabled = true; }
		if(Math.floor(ddias2) == 0){document.getElementById('cal_prev').disabled = true; }
		if(Math.floor(ddias2) > 0){document.getElementById('cal_prev').disabled = false; }	
	}
		
	$("#datepicker").datepicker( "setDate", d );			
	
	if(d.getDay()!= 0 && d.getDay()!= 6){
		document.getElementById('cal_dm').style.color = "#2896E4";
		document.getElementById('cal_dn').style.color = "#2896E4";
		buscarBoletin()
	}else{
		if(d.getDay()== 0 || d.getDay() == 6){
			document.getElementById('cal_dm').style.color = "#E42836";
			document.getElementById('cal_dn').style.color = "#E42836";
		}
		document.getElementById("esBoletin").innerHTML = "";
	}
		
}


function cal_mover(accion){	
	var d = new Date(document.getElementById('cal_sel').innerHTML);
	
	if(accion == "restar"){d.setDate(d.getDate() - 1); }
  	if(accion == "sumar"){d.setDate(d.getDate() + 1); }		
	cal_formar(d);
}

function cal_hoy(){
	var hoy = new Date();
	cal_formar(hoy);
}


dragElement(document.getElementById("cal_contenedor"));

function dragElement(elmnt) {
  var pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
  if (document.getElementById(elmnt.id + "header")) {
    /* if present, the header is where you move the DIV from:*/
    document.getElementById(elmnt.id + "header").onmousedown = dragMouseDown;
  } else {
    /* otherwise, move the DIV from anywhere inside the DIV:*/
    elmnt.onmousedown = dragMouseDown;
  }

  function dragMouseDown(e) {
    e = e || window.event;
    e.preventDefault();
    // get the mouse cursor position at startup:
    pos3 = e.clientX;
    pos4 = e.clientY;
    document.onmouseup = closeDragElement;
    // call a function whenever the cursor moves:
    document.onmousemove = elementDrag;
  }

  function elementDrag(e) {
    e = e || window.event;
    e.preventDefault();
    // calculate the new cursor position:
    pos1 = pos3 - e.clientX;
    pos2 = pos4 - e.clientY;
    pos3 = e.clientX;
    pos4 = e.clientY;
    // set the element's new position:
    elmnt.style.top = (elmnt.offsetTop - pos2) + "px";
    elmnt.style.left = (elmnt.offsetLeft - pos1) + "px";
  }

  function closeDragElement() {
    /* stop moving when mouse button is released:*/
    document.onmouseup = null;
    document.onmousemove = null;
  }
}

// Fin funciones de calendario

</script>




    

</body>
</html>