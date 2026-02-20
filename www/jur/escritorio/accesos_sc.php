<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" >
   
	<title>SC Accesos</title>
    
<style>

* {
  box-sizing: border-box;
}

body {
  font-family: Arial;
  padding: 5px 30px;
  background: #f1f1f1;
}

/* Header/Blog Title */
.header {
  /*padding: 10px;
  text-align: center;
  background: white;*/
}

.header {
  overflow: hidden;
  background-color: #f1f1f1;  
  margin-bottom: 10px;
}

.header h1 {
  font-size: 30px;
}

.header a {
  float: left;
  color: black;
  text-align: center;
  padding: 12px;
  text-decoration: none;
  font-size: 18px; 
  line-height: 25px;
  border-radius: 4px;
}

.header a.logo {
  font-size: 25px;
  font-weight: bold;
  padding: 0;
}

.header a:hover {
  background-color: #ddd;
  color: black;
}

.header a.active {
  background-color: dodgerblue;
  color: white;
}

.header-right {
  float: right;
}
.header-right a{

}
@media screen and (max-width: 500px) {
  
  * {
	  font-size: 14px !important;
  }
  body,
  .card {
	  padding: 10px 1px !important; 
  }
  
  html body#esBody div.row div.leftcolumn div.card h2,
  table#myTable td:nth-child(3),
  table#myTable th:nth-child(3) {
	  display: none;
  }
  
  .header a {
    float: none;
    display: block;
    text-align: left;
  }
  
  .header-right {
    float: none;
  }

  html body#esBody div.row div.leftcolumn div.card table#myTable{
  	width: 98%;
	margin: auto;
  }
  html body#esBody div.row div.leftcolumn div.card table#myTable * {
	  font-size: 12px !important;
  }
  html body#esBody div.row div.rightcolumn div.card_img div.fakeimg a img {
	  width: 200px !important; 
  }
}
/* Style the top navigation bar */
.topnav {
  overflow: hidden;
  background-color: #333;
}

/* Style the topnav links */
.topnav a {
  float: left;
  display: block;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 30px;
  text-decoration: none;
}

/* Change color on hover */
.topnav a:hover {
  background-color: #ddd;
  color: black;
}

/* Create two unequal columns that floats next to each other */
/* Left column */
.leftcolumn {   
  float: left;
  width: 75%;
}

/* Right column */
.rightcolumn {
  float: left;
  width: 25%;
  background-color: #f1f1f1;
  padding-left: 20px;
}

/* Fake image */
.fakeimg {
 /* background-color: #aaa;*/
  width: 100%;
  max-width: 267px;
  height: auto;
  border: 1px solid #ccc;
  margin: 15px 0;
  padding: 0px !important;
}

.fakeimg:hover{border: 1px solid #777; }
/* Add a card effect for articles */
.card {
  background-color: white;
  padding: 20px;
  margin-top: 20px;
}

.card_img {
	background-color:#FFF;
	padding: 20px 10px;
	margin-top: 20px;
}

/* Clear floats after the columns */
.row::after {
  content: "";
  display: table;
  clear: both;
}


/* Footer */
.footer {
  padding: 20px;
  text-align: center;
  background: #ddd;
  margin-top: 20px;
}

/* Responsive layout - when the screen is less than 800px wide, make the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 800px) {
  .leftcolumn, .rightcolumn {   
    width: 100%;
    padding: 0;
  }
}

/* Responsive layout - when the screen is less than 400px wide, make the navigation links stack on top of each other instead of next to each other */
@media screen and (max-width: 400px) {
  .topnav a {
    float: none;
    width: 100%;
  }
}


td input {
  background-image:url(images/searchicon.png);
  background-position: 10px 10px;
  background-repeat: no-repeat;
  width: 100%;
  font-size: 15px;
  padding: 12px 20px 12px 40px;
  border: 1px solid #ddd;
  margin-bottom: 12px;
  border-radius: 4px;
}

#myTable {
  border-collapse: collapse;
  width: 100%;
  border: 1px solid #ddd;
  border-radius: 4px;
}

#myTable th, #myTable td {
  text-align: left;
  padding: 12px 5px 12px 10px;
}

#myTable td {
	font-size:15px; 
}
#myTable tr {
  border-bottom: 1px solid #ddd;
}

#myTable tr:hover {
  background-color:#39F; 
  color:#FFF; 
  cursor:pointer; 
}

.tarea{ width:20%; }
.descr{ width:25%; }
.web{ width:55%; }


/*.scrollNavigation, */
#bTop, #bPie {
  position: fixed;
  right: 0px;
  z-index: 99;
  font-size: 16px;
  border: none;
  outline: none;
  color: white;
  cursor: pointer;
  padding: 12px;
  border-radius: 4px;
}

#bTop {
  bottom: 80px;
  background-color:#999;
}

#bPie {
  bottom: 35px;
  background-color:#999;
}

#bTop.habilitado,
#bPie.habilitado {
	background-color:red; 

}

.accordion {
  background-color: #eee;
  color: #444;
  cursor: pointer;
  padding: 18px;
  width: 100%;
  border: none;
  text-align: left;
  outline: none;
  font-size: 15px;
  transition: 0.4s;
}

.active, .accordion:hover {
  background-color: #ccc;
}

.accordion:after {
  content: '\002B';
  color: #777;
  font-weight: bold;
  float: right;
  margin-left: 5px;
}

.active:after {
  content: "\2212";
}

.panel {
  padding: 0 18px;
  background-color: white;
  max-height: 0;
  overflow: hidden;
  transition: max-height 0.2s ease-out;
}

/* RELOJ */

.icon-large {
	width: 192px;
	height: 192px;
	border-radius: 38px;
}

.icon-clock {
	overflow: hidden;
	background: #dde1e7;
	border-radius: 50%;
	box-shadow: -5px -5px 10px #ffffff73,
	  4px 4px 7px rgba(94, 104, 121, 0.288);
}

.clock {
	width: 192px;
	height: 192px;
	border-radius: 50%;
	background: #f1f1f1;
	position: absolute;
	box-shadow: inset 3px 3px 7px #babecc,
	  inset -5px -5px 15px #ffffff73;
}
.clock ol {
	list-style-type: none;
	width: 100%;
	height: 100%;
	position: relative;
	margin: 0;
	padding: 0;
}
.clock ol li {
	counter-increment: labelCounter;
	position: absolute;
	font-size: 1.25em;
}
.clock ol li:before {
	font-family: "Helvetica";
	content: counter(labelCounter) "";
}
.clock ol li:nth-child(1) {
	right: 55px;
	top: 20px;
}
.clock ol li:nth-child(2) {
	right: 25px;
	top: 50px;
}
.clock ol li:nth-child(3) {
	right: 12px;
	top: 85px;
}
.clock ol li:nth-child(4) {
	right: 25px;
	top: 125px;
}
.clock ol li:nth-child(5) {
	right: 55px;
	top: 150px;
}
.clock ol li:nth-child(6) {
	right: 90px;
	top: 160px;
}
.clock ol li:nth-child(7) {
	right: 125px;
	top: 150px;
}
.clock ol li:nth-child(8) {
	right: 155px;
	top: 125px;
}
.clock ol li:nth-child(9) {
	right: 165px;
	top: 85px;
}
.clock ol li:nth-child(10) {
	right: 150px;
	top: 50px;
}
.clock ol li:nth-child(11) {
	right: 120px;
	top: 20px;
}
.clock ol li:nth-child(12) {
	right: 85px;
	top: 10px;
}

@-webkit-keyframes spin {
	100% {
		transform: rotate(360deg);
	}
}

@keyframes spin {
	100% {
		transform: rotate(360deg);
	}
}
#hour {
	width: 14px;
	height: 14px;
	border-radius: 50%;
	background: #303030;
	position: absolute;
	top: 50%;
	left: 50%;
	margin-top: -7px;
	margin-left: -7px;
}
#hour:before, #hour:after {
	content: "";
	display: block;
	position: absolute;
}
#hour:before {
	width: 8px;
	height: 65px;
	border-radius: 4px;
	background: #303030;
	position: absolute;
	bottom: 2px;
	left: 50%;
	transform: translate(-50%, 0);
}

#min {
	width: 0;
	height: 0;
	border-radius: 50%;
	background: #303030;
	position: absolute;
	top: 50%;
	left: 50%;
}
#min:before, #min:after {
	content: "";
	display: block;
	position: absolute;
}
#min:before {
	width: 6px;
	height: 90px;
	border-radius: 4px;
	background: #303030;
	position: absolute;
	bottom: 2px;
	left: 50%;
	transform: translate(-50%, 0);
}

#sec {
	width: 4px;
	height: 4px;
	border-radius: 50%;
	background: #dd3e1c;
	border: 2px solid #e13e1b;
	position: absolute;
	top: 50%;
	left: 50%;
	margin-top: -4px;
	margin-left: -4px;
}
#sec:before, #sec:after {
	content: "";
	display: block;
	position: absolute;
}
#sec:before {
	width: 2px;
	height: 105px;
	border-radius: 4px;
	background: #e13e1b;
	position: absolute;
	bottom: -12px;
	left: 50%;
	transform: translate(-50%, 0);
}
/* Fin Reloj */


</style>

</head>
<body id="esBody">
   
   <a id="bTop" href="#top"><i class="fa-solid fa-arrow-up"></i></a>
   <a id="bPie" href="#esPie" class="habilitado"><i class="fa-solid fa-arrow-down"></i></a>

  
    <a id="top"></a>
    <div class="header">
    	<a href="https://jusmendoza.gob.ar/" class="logo" title="Poder Judicial Mendoza" target="_blank">
        	<img src="images/cropped-logo-home-2-1.png"  height="60px" alt="Logo">
        </a> 
             
        <div class="header-right">
        
            <a href="https://wwwnoti.jus.mendoza.gov.ar/listas/proveidos/listas.php" title="Listas" target="_blank">
                <i class="fa-solid fa-gavel"></i> Listas Diarias
            </a>  
            <a href="https://jusmendoza.gob.ar/biblioteca-judicial/" title="Biblioteca" target="_blank">
                <i class="fa-solid fa-book-open-reader"></i> Biblioteca
            </a>
            <a href="https://wwwjuri.jus.mendoza.gov.ar/guia_judicial/" title="Guía Judicial" target="_blank">
                <i class="fa-solid fa-id-card"></i> Guía Judicial
            </a>
            
        	<!--<h1>Mis Páginas Judiciales</h1>
        	<p>Página Responsive.</p>-->
        </div>    
    </div>

    <div class="topnav">
      <a href="https://jusmendoza.gob.ar/" target="_blank">Inicio</a>
      <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/doctrina/consulta/consultar.php" target="_blank">Doctrina</a>
      <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/consultar.php" target="_blank">Jurisprudencia v 1.0</a>
      <a href="https://wwwjuri.jus.mendoza.gov.ar/bib/neojurisp/jueces.php" target="_blank">Jurisprudencia v 2.0</a>
    </div>

    <div class="row">
    
        <div class="leftcolumn">
        	
            <div class="card">
            	<h2>Accesos Directos</h2>
                <h5 id="esHoy"></h5>
                
                <!--
                <table>
                	<tr>
                    	<td class="tarea">
                        	<input type="text" id="esTarea" onkeyup="myFunction()" placeholder="Buscar Tarea..." title="Escribir Tarea">                        </td>
                    	<td class="descr">
                        	<input type="text" id="esDescr" onkeyup="myFunction()" placeholder="Buscar Descripcion..." title="Escribir Descripción">
                        </td>
                    	<td class="web">
                        	<input type="text" id="esWeb" onkeyup="myFunction()" placeholder="Buscar web..." title="Escribir web">                        </td>
                    </tr>  
                    <tr><td colspan="3" id="coincidencias"></td></tr>                  
                </table>
                -->
                
                
                <table id="myTable">
                  	<tr class="header">
                    	<th onclick="sortTable(0)" class="tarea">Tarea</th>
                        <th onclick="sortTable(1)" class="descr">Descripción</th>
                        <th onclick="sortTable(2)" class="web">Enlace</th>
                    </tr>
                   
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jur/interno/user_basico/index.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Carga Interna</td>
                        <td>https://jusmendoza.gob.ar/biblioteca-judicial/jurisprudencia/</td>
                    </tr>
                               
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/jur/neobasico/jueces.php','_blank')">
                    	<td>Jurisprudencia</td>
                        <td>Consulta Interna</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/jur/neobasico/jueces.php</td>
                    </tr>
                               
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/boletin/boletin.php','_blank')">                    	
                    	<td>Boletín Diario</td>
                        <td>Consultar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/boletin/boletin.php  </td>
                    
                    </tr>
                               
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/plenarios.php','_blank')">                    	
                    	<td>Plenarios</td>
                        <td>Consultar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/bib/jurisprudencia/plenarios.php</td>
                    
                    </tr>
                               
                    <tr onclick="window.open('https://wwwjuri.jus.mendoza.gov.ar/tesauro/index.php','_blank')">                    	
                    	<td>Tesauro</td>
                        <td>Consultar</td>
                        <td>https://wwwjuri.jus.mendoza.gov.ar/tesauro/index.php</td>
                    
                    </tr>
                </table>
          </div>
        
                
                
        	
        </div> <!-- class="leftcolumn" -->
        
        <div class="rightcolumn">        
        	<div class="card">            	
                <div style="width:210px; height:210px;  margin:5px auto; position:relative;">
                    <div class="icon-large icon-clock">
                        <div class="clock">
                            <ol>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                                <li></li>
                            </ol>
                            <div id="hour"></div>
                            <div id="min"></div>
                            
                            <div id="sec"></div>
                        </div>
                    </div>
                </div>
            </div><!--class="card"--> 
            
            <div class="card_img">
            	<h3>Editoriales</h3>
                <div class="fakeimg"><a href="https://ar.lejister.com/" target="_blank" title="Lejister"><img src="images/logos/lejister250x50.gif" width="260" height="50" alt="Lejister"></a></div>
                <div class="fakeimg"><a href="https://ar.microjuris.com/" target="_blank" tilte="Microjuris"><img src="images/logos/microjuris799x160.gif" width="260"  alt="Microjuris"></a></div>
                <div class="fakeimg" style="background-color:#0033cc; border-color:#0033cc;"><a href="https://www.rubinzalonline.com.ar/index.php" target="_blank" title="Rubinzal"><img src="images/logos/rubinzal440x100.gif" width="266" alt="Rubinzal"></a></div>
                <div class="fakeimg" style="background-color:#000000; border-color:#000000;"><a href="https://www.laleynext.com.ar/login/sp?sp=JUSM-1" target="_blank" title="La Ley"><img src="images/logos/thomson_400x100.png" width="260" alt="La Ley"></a></div>                
            </div>
            
            <div class="card_img">
            	<h3>Acceso Gratuito</h3>
                <div class="fakeimg">
                	<a href="http://www.saij.gob.ar/" target="_blank" title="SAIJ">
                    	<img src="images/logos/saij250x50.gif" width="260" alt="SAIJ">
                    </a>
                </div>
                <div class="fakeimg">
                	<a href="https://www.pensamientocivil.com.ar/" target="_blank" tilte="Pensamiento Civil">
                    	<img src="images/logos/pcivil400x80.gif" width="260" alt="Pensamiento Civil">
                    </a>
                </div>               
                <div class="fakeimg">
                	<a href="https://www.pensamientopenal.com.ar/" target="_blank" title="Pensamiento Penal">
                   		<img src="images/logos/ppenal300x60.gif" width="260" alt="Pensamiento Penal">
                	</a>
                </div>                
            </div>
            
           
        
		</div><!-- class="rightcolumn"-->


</div>
    <div id="esPie" class="footer">
      <!--<h2>Footer</h2>-->
    </div>
    
 


<script>
var acc = document.getElementsByClassName("accordion");
var i;

for (i = 0; i < acc.length; i++) {
  acc[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var panel = this.nextElementSibling;
    if (panel.style.maxHeight) {
      panel.style.maxHeight = null;
    } else {
      panel.style.maxHeight = panel.scrollHeight + "px";
    } 
  });
}
</script>   
<script>



var myDate = new Date();
var thisMonth = new Date(myDate.getFullYear(), myDate.getMonth(), 1);
var nextMonth = new Date(myDate.getFullYear(), myDate.getMonth() + 2, 0);

console.log("Formatted date start: " + thisMonth);
console.log("Formatted date end: " + nextMonth);

//console.log("Formatted date start: " + formatDate(thisMonth));
//console.log("Formatted date end: " + formatDate(nextMonth));

//document.getElementById("esHoy").innerHTML = formatDate(thisMonth);


function padLeft(n){
  return ("00" + n).slice(-2);
}

function formatDate(){        
	var d = new Date,
	dformat = [ padLeft(d.getDate()),
				padLeft(d.getMonth()+1),
				d.getFullYear()
			  ].join('/');
	
	dhora = [ d.getHours(),
			  d.getMinutes(),
			  d.getSeconds()
			].join(':');
  
   diaHora = [dformat,dhora].join(" ");
			  
 	return diaHora;
}


function sortTable(n) {
  var table, rows, switching, i, x, y, shouldSwitch, dir, switchcount = 0;
  table = document.getElementById("myTable");
  switching = true;
  //Set the sorting direction to ascending:
  dir = "asc"; 
  /*Make a loop that will continue until
  no switching has been done:*/
  while (switching) {
    //start by saying: no switching is done:
    switching = false;
    rows = table.rows;
    /*Loop through all table rows (except the
    first, which contains table headers):*/
    for (i = 1; i < (rows.length - 1); i++) {
      //start by saying there should be no switching:
      shouldSwitch = false;
      /*Get the two elements you want to compare,
      one from current row and one from the next:*/
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      /*check if the two rows should switch place,
      based on the direction, asc or desc:*/
      if (dir == "asc") {
        if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch= true;
          break;
        }
      } else if (dir == "desc") {
        if (x.innerHTML.toLowerCase() < y.innerHTML.toLowerCase()) {
          //if so, mark as a switch and break the loop:
          shouldSwitch = true;
          break;
        }
      }
    }
    if (shouldSwitch) {
      /*If a switch has been marked, make the switch
      and mark that a switch has been done:*/
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
      //Each time a switch is done, increase this count by 1:
      switchcount ++;      
    } else {
      /*If no switching has been done AND the direction is "asc",
      set the direction to "desc" and run the while loop again.*/
      if (switchcount == 0 && dir == "asc") {
        dir = "desc";
        switching = true;
      }
    }
  }
}



function myFunction() {
	
	var  i = 0; 
	var coincide = 0;
    	
	var inputTarea = document.getElementById("esTarea"); 
	var	filterTarea = inputTarea.value.toUpperCase();	
	var tdTarea = "";
	var txtValueT = "";
	var mostrarT = ""
	
	var inputDescr = document.getElementById("esDescr");
	var	filterDescr = inputDescr.value.toUpperCase();
	var tdDescr = "";
	var txtValueD = "";
	var mostrarD = "";
	
	var inputWeb = document.getElementById("esWeb"); 
	var filterWeb = inputWeb.value.toUpperCase();
	var tdWeb = "";
	var txtValueW = "";
	var mostrarW = "";

  

	var table = document.getElementById("myTable");
	var tr = table.getElementsByTagName("tr");  
  
	for (i = 0; i < tr.length; i++) {
		if ( tr[i].getElementsByTagName("td")[0] ) { 
			tdTarea = tr[i].getElementsByTagName("td")[0]; 
			txtValueT = tdTarea.textContent || tdTarea.innerText;
		}
		if ( tr[i].getElementsByTagName("td")[1] ) { 
			tdDescr = tr[i].getElementsByTagName("td")[1]; 
			txtValueD = tdDescr.textContent || tdDescr.innerText;
		}
		if ( tr[i].getElementsByTagName("td")[2] ) {
			tdWeb = tr[i].getElementsByTagName("td")[2];
			txtValueW = tdWeb.textContent || tdWeb.innerText;
		}
		
		if ( inputTarea != "" && txtValueT != "") {
			if ( txtValueT.toUpperCase().indexOf(filterTarea) > -1 ) { mostrarT = ""; }
			else { mostrarT = "none"; }
		}
		
		if ( inputDescr != "" && txtValueD != "") {
			if ( txtValueD.toUpperCase().indexOf(filterDescr) > -1 ) { mostrarD = ""; }
			else { mostrarD = "none"; }
		}
		
		if ( inputWeb != "" && txtValueW != "" ) {
			if ( txtValueW.toUpperCase().indexOf(filterWeb) > -1 ) { mostrarW = ""; }
			else { mostrarW = "none"; }
		}
	//}
	
	/**/
	
	
		if ( mostrarT !== "none" && mostrarD != "none" && mostrarW != "none") {
			 tr[i].style.display = ""; 
			 coincide++;
			
		} else { tr[i].style.display = "none"; }
	
  }
  
  if (  (coincide - 1) > 0 ) { document.getElementById('coincidencias').innerHTML = coincide - 1; }
  else { document.getElementById('coincidencias').innerHTML = ""; }
}


var bTop = document.getElementById("bTop");
var bPie = document.getElementById("bPie");
// When the user scrolls down 20px from the top of the document, show the button
var esBody = document.getElementById("esBody");
var y = esBody.scrollHeight;
var x = esBody.scrollWidth;

//document.getElementById ("demo").innerHTML = "Height: " + y + " Width: " + x;

var pieY = document.getElementById("esPie");
//document.getElementById ("demo").innerHTML = "Y: " + pieY.offsetTop + " Width: " + x;

window.onscroll = function() {scrollFunction()};

function scrollFunction() {
/*alert(document.body.scrollTop );
alert(document.documentElement.scrollTop);*/
	if (document.body.scrollTop > 90 || document.documentElement.scrollTop > 90) {
		//    bTop.style.display = "block";
		//  bTop.removeAttribute("class");
		bTop.setAttribute("class", "habilitado"); 	
	} else {
	//    bTop.style.display = "none";
		bTop.removeAttribute("class");
	}

	var aux_pie = esBody.scrollHeight  - 1000; //alert(aux_pie);
	
	if (document.body.scrollTop > (pieY.offsetTop-750) || document.documentElement.scrollTop > (pieY.offsetTop-750)) {
		
	bPie.removeAttribute("class");
	}else{bPie.setAttribute("class", "habilitado"); }

}





// Reloj Analógico

window.requestAnimFrame = (function(){
	return  window.requestAnimationFrame       ||
          	window.webkitRequestAnimationFrame ||
          	window.mozRequestAnimationFrame    ||
          	function( callback ){ window.setTimeout(callback, 1000 / 60); };
})();

//initialize the clock in a self-invoking function
(function clock(){ 
    var hour = document.getElementById("hour"),
        min = document.getElementById("min"),
        sec = document.getElementById("sec");
    //set up a loop
    (function loop(){
        requestAnimFrame(loop);
        draw();
    })();
    //position the hands
    function draw(){
        var now = new Date(),//now
            then = new Date(now.getFullYear(),now.getMonth(),now.getDate(),0,0,0),//midnight
            diffInMil = (now.getTime() - then.getTime()),// difference in milliseconds
            h = (diffInMil/(1000*60*60)),//hours
            m = (h*60),//minutes
            s = (m*60);//seconds
        //rotate the hands accordingly
        sec.style.webkitTransform = "rotate(" + (s * 6) + "deg)";
        hour.style.webkitTransform = "rotate(" + (h * 30 + (h / 2)) + "deg)";
        min.style.webkitTransform = "rotate(" + (m * 6) + "deg)";
    } 
})();

// Fin Reloj

</script>


<script>
obtenerFechaActualSpanish();

function obtenerFechaActualSpanish() {    
	
    const dias = [
        "Domingo", "Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"
    ];
    const meses = [
        "enero", "febrero", "marzo", "abril", "mayo", "junio",
        "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
    ];

    const fecha = new Date();
    const diaSemana = dias[fecha.getDay()];
    const dia = fecha.getDate();
    const mes = meses[fecha.getMonth()];
    const aaaa = fecha.getFullYear();

   

    document.getElementById("esHoy").innerHTML = diaSemana + ", " + dia + " de " + mes + " de " + aaaa;
}
</script>
</body>
</html>