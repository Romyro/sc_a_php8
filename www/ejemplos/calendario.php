<!DOCTYPE html>
<html>
<head>
<style>

* { margin:0; padding:0; box-sizing: border-box;}

.cal_row::after {content: ""; display: table; clear: both; }


#calendario {
	position:relative;
	width:100%;
	background-color:#CCC;  
}



#cal_contenedor,
#cal_calendario, 
#cal_botonera {
	height: 200px;
}

#cal_contenedor {
	position: absolute;
	right:500px;	
	bottom:-200px;
	width: 243px; /*la suma del ancho de cal_calendario + cal_botonera + margen derecho de la botonera*/
	/*height: 200px;
	width: 180px;*/
	/*box-shadow: 11px 16px 4px -7px rgba(0,0,0,0.1);	*/
	z-index:10;
}

#cal_calendario,
#cal_botonera {
	float:left;
}

#cal_calendario {
	width: 180px; /* el 90% del alto, 200*90/100 = 180 */
	cursor: move;
	box-shadow: 0px 10px 15px -3px rgba(0,0,0,0.1);
}

#cal_botonera{
	/*position: absolute;	
	bottom:-200px;
	right:440px;*/
	/*height: 200px;*/
	width: 61px; /* el 34% del ancho, en este caso 180*34/100
	/*box-shadow: 0px 10px 15px -3px rgba(0,0,0,0.1);	*/
	margin-left:2px;
	padding:7px 0;
}

#cal_contenedor div img{width:100%;}




#cal_top{height: 12.8%; padding:0; }
#cal_mm {height: 15.7%; padding:0;
 background-color:#2773b5; background-color:#2889d7; text-align:center; color:#FFF; }
#cal_dd {height:42%; padding: 0; background-color:#f6f8fc; text-align:center; font-weight:bold; color: #2889d7; }
#cal_dm {font-size:60px;  line-height:1 !important;}
#cal_dn {font-size:16px; }
#cal_pie{height: 29.5%; padding:0; }

#cal_sel,
#cal_min {/*display:none; */}

.cal_btn{
	/*display:block;*/
	margin-top:5px;
	margin-left:1px;
	/*padding-left:20px;*/
	width:50%; 
	color:#2889d7;
	height:31.5%; 
	border:none;
	background-color:#f6f8fc;
	border-radius:4px;
	cursor: pointer;
	border-radius: 4px;
	box-shadow: 0px 10px 15px -3px rgba(0,0,0,0.1);		
  	transition: 0.3s;
	/*text-align:right;*/
	
}	

.cal_btn:hover{
	color: #2889d7;	 
	margin-left:0;
	padding-left:0;
	width:100%;
}


.cal_btn i{color:#2889d7; }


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
                <div id="cal_top"><img src="../bib/boletin/images/cal_top_379por54_celeste.png" alt="top"></div>
                <div id="cal_mm"></div>
                <div id="cal_dd">                    	
                    <div id="cal_dm"></div>
                    <div id="cal_dn"></div>
                </div>
                <div id="cal_pie" ><img src="../bib/boletin/images/cal_pie_379por124.png" alt="pie"></div>          
            </div><!--id="cal_calendario"-->
            
            <div id="cal_botonera">
                <button id="cal_prev" class="cal_btn" onClick='cal_mover("restar")'><i class="fas fa-angle-double-up"></i></button>
                <button id="cal_hoy" class="cal_btn" onClick="cal_hoy()" >Hoy</button>
                <button id="cal_post" class="cal_btn" onClick='cal_mover("sumar")'><i class="fas fa-angle-double-down"></i></button>
            </div><!--id="cal_botonera"-->  
     	
        </div><!--  class="cal_row" -->     
    </div><!-- id="cal_contenedor"-->    
    
    <div id="cal_sel"></div>
    <div id="cal_min">2022/09/10</div>
    
</div><!-- id=calendario -->




<script type="text/javascript" language="javascript">

cal_hoy();

function cal_formar(d){
	
	var Dias = ["Domingo","Lunes","Martes","Miércoles","Jueves","Viernes","Sábado"];
	var D = ["Dom.","Lun.","Mar.","Mié.","Jue.","Vie.","Sáb."];
	var Meses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"]
		
	//document.getElementById('cal_sel').innerHTML = d.getFullYear() + '/' + (d.getMonth() + 1) + '/' + d.getDate();
	document.getElementById('cal_sel').innerHTML = d;
	document.getElementById('cal_dm').innerHTML = d.getDate();
	document.getElementById('cal_dn').innerHTML = D[d.getDay()];	
	document.getElementById('cal_mm').innerHTML = Meses[d.getMonth()];

	
	//$( "#datepicker" ).datepicker( "setDate", d );
				
	if(d.getDay()!= 0 && 	d.getDay()!= 6){
	//	buscarBoletin()
	}
}




function cal_mover(accion){
	
	
	var d = new Date(document.getElementById('cal_sel').innerHTML);
  	var ya = new Date();
	//var h = ya.getFullYear() + '/' + (ya.getMonth() + 1) + '/' + ya.getDate(); // hoy aaaa/mm/dd
	//alert(ya);
	if(accion == "restar"){d.setDate(d.getDate() - 1); }
  	if(accion == "sumar"){d.setDate(d.getDate() + 1); }
	
	//var t = d.getFullYear() + '/' + (d.getMonth() + 1) + '/' + d.getDate(); 
	
	if(d >= ya){document.getElementById('cal_post').disabled = true; }
		 
	if(d < ya){document.getElementById('cal_post').disabled = false; }
	
	var minimo = document.getElementById('cal_min').innerHTML;
	if(minimo != ''){
		minimo = new Date(minimo); // alert(minimo);
		if (minimo >= d) {document.getElementById('cal_prev').disabled = true;}
		if (minimo < d){document.getElementById('cal_prev').disabled = false; }
		
	}
	
	cal_formar(d);
}

function cal_hoy(){
	var hoy = new Date();
	document.getElementById('cal_post').disabled = true;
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


