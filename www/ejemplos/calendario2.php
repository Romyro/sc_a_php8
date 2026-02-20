<!DOCTYPE html>
<html>
<head>
<style>

* { margin:0; padding:0; box-sizing: border-box;}

#calendario {
	position:relative;
	width:100%;
	background-color:#CCC;  
}

#cal_contenedor, #cal_calendario, #cal_botonera {
	/*height: 200px;*/
}

#cal_contenedor {
	position: absolute;
	/*right:500px;*/
	right:1%;
	bottom:-200px;
	/*width: 243px; /*la suma del ancho de cal_calendario + cal_botonera + margen derecho de la botonera*/
	/* box-shadow: 11px 16px 4px -7px rgba(0,0,0,0.1);	*/
	z-index:10;
}

.cal_row::after {content: ""; display: table; clear: both; }

#cal_calendario, #cal_botonera {
	float:left;
}

#cal_calendario {
	/*width: 180px; /* el 90% del alto, 200*90/100 = 180 */
	background-image:url(../bib/boletin/images/cal_dd.png); 
	background-position:left top; 
	background-size:contain;
	cursor: move;
	box-shadow: 0px 10px 15px -3px rgba(0,0,0,0.1);
}

#cal_botonera{
	padding:0;
	/*margin-top: 6.33%;
	width: 61px; /* el 34% del ancho, en este caso 180*34/100
	/*box-shadow: 0px 10px 15px -3px rgba(0,0,0,0.1);	
	margin-left:2px;
	padding:7px 0;*/
}

#cal_contenedor div img{width:100%;}

/*#cal_top{height: 12.8%; padding:0; }*/
#cal_mm {
	/*margin-top:12.8%;*/
	padding:0;
	padding-top:16%;
	background-color:transparent;
	/*height: 15.7%;
	background-color:#2773b5; background-color:#2889d7;*/
	text-align:center; 
	color:#FFF; 
}

#cal_dd {margin-top:17%;/* padding: 0; background-color:#f6f8fc;*/ text-align:center; font-weight:bold; color: #2889d7; }
#cal_dm {font-size:60px;  line-height:1 !important;}
#cal_dn {font-size:16px; }
/*#cal_pie{height: 29.5%; padding:0; }*/

#cal_sel, #cal_min {/*display:none; */}

.cal_btn{
	/*display:block;
	margin-top:5px;*/
	margin-left:1px;
	width:50%; 
	color:#2889d7;
	/*height:31.5%;*/ 
	height:28.8%;
	border:none;
	background-color:#f6f8fc;
	border-radius:4px;
	cursor: pointer;
	border-radius: 4px;
	box-shadow: 0px 10px 15px -3px rgba(0,0,0,0.1);		
  	transition: 0.3s;
}	

.cal_btn:hover{
	color: #2889d7;	 
	margin-left:0;
	padding-left:0;
	width:100%;
} 

.cal_btn i{color:#2889d7; }

.cal_btn[disabled] i {color:#CCCCCC; }


</style>
</head>
<body>

<h1>CALENDARIO</h1>
<!--olute">This div element has position: absolute;</div>
</div>-->
<h2>PRUEBA</h2>
<p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p><p>&nbsp;</p>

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
                <button id="cal_prev" class="cal_btn" onClick='cal_mover("restar")'><i class="fas fa-angle-double-up"></i></button>
                <button id="cal_hoy" class="cal_btn" onClick="cal_hoy()" >Hoy</button>
                <button id="cal_post" class="cal_btn" onClick='cal_mover("sumar")'><i class="fas fa-angle-double-down"></i></button>
            </div><!--id="cal_botonera"-->  
    
    	</div><!--  class="cal_row" -->     
    </div><!-- id="cal_contenedor"-->    
    
    <div id="cal_sel"></div>
    <div id="cal_min"></div>
    
</div><!-- id=calendario -->





<script type="text/javascript" language="javascript">

cal_armar(200);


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
			
}




cal_hoy();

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
	
	//$( "#datepicker" ).datepicker( "setDate", d );
	//$("#datepicker").datepicker( "setDate", d );			
	if(d.getDay()!= 0 && d.getDay()!= 6){
		document.getElementById('cal_dm').style.color = "#2896E4";
		document.getElementById('cal_dn').style.color = "#2896E4";
	 //	buscarBoletin()
	}else{
		if(d.getDay()== 0 || d.getDay() == 6){
			document.getElementById('cal_dm').style.color = "#E42836";
			document.getElementById('cal_dn').style.color = "#E42836";
		}
	}
	
	
}


function cal_mover(accion){
	
	
	var d = new Date(document.getElementById('cal_sel').innerHTML);
	
	if(accion == "restar"){d.setDate(d.getDate() - 1); }
  	if(accion == "sumar"){d.setDate(d.getDate() + 1); }	
	/*var minimo = document.getElementById('cal_min').innerHTML;
	if(minimo != ''){
		minimo = new Date(minimo); // alert(minimo);
		if (minimo >= d) {document.getElementById('cal_prev').disabled = true;}
		if (minimo < d){document.getElementById('cal_prev').disabled = false; }
		
	}*/
	
	cal_formar(d);
}

function cal_hoy(){
	var hoy = new Date();
	/*document.getElementById('cal_prev').disabled = false;
	document.getElementById('cal_post').disabled = true;*/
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


</script>




</body>
</html>


