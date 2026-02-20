<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
//$_SESSION['id_pagina'] = 9;
setcookie('Bib[id_pagina]',10,0,'/bib/');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">    
    <link href="../css/base.css" rel="stylesheet">   
    <link href="../css/grilla.css" rel="stylesheet">
    <link href="css/movimientos.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="../funciones/basicas.js"></script>   
    <script language="javascript" type="text/javascript" src="funciones/historicos.js"></script>
	<title>MOVIMIENTOS</title>
	
<style>
/*
.ordenando{color:#FFF;}
.naranja{color:#AB5343; }
.rojo{color:#F00; }
.azul{color:#2f65b1; }

.btn {
  background-color: DodgerBlue;
  border: none;
  color: white;
  padding: 5px 7px !important;
  font-size: inherit !important;
  cursor: pointer;
}


.btn:hover {
  background-color: RoyalBlue;
}

table.encabeza tr td a{cursor:pointer; }
table.encabeza tr td a:hover{color:#4366AB; }

#porFecha.tabcontent .fec div.c05.cen a{
	display:inline-block; color:#4366AB; text-decoration: none; font-size:12px; cursor:pointer; font-weight:bold;
}

#porFecha.tabcontent .fec div.c05.cen a:hover{font-size:13px; }

#porFecha.tabcontent .fec div button{
	width:100px;
	border: 1px solid #D4DDEE !important;
	background-color: #F3F5FA;
	color:#4366AB;
	
}

#porFecha.tabcontent .fec div button:hover{background-color:#D4DDEE; }

table.encabeza tbody tr td a{margin:0px 2px 0 2px; }

table.encabeza tbody tr td a i.fas.fa-caret-square-up,
table.encabeza tbody tr td a i.fas.fa-caret-square-down{color: #1E90FF; }
 
table.encabeza tbody tr td a i.fas.fa-caret-square-up:hover, 
table.encabeza tbody tr td a i.fas.fa-caret-square-down:hover{color: #4169E1; }*/

#respuesta05 #esTabla tr:hover{background-color:#F0F9FF; }

#respuesta05 #esTabla i.fa-search{
  opacity: 0.2;
  transition: 0.3s;
}
#respuesta05 #esTabla i.fa-search:hover{
	opacity: 0.8;
}
/* The Close Button */
.close {
  color: white;
  float: right;
  font-size: 16px;
  font-weight: bold;
}

.close:hover,
.close:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}

#info{padding:0px 10px 2px 0px;}

h2 {
  display: block;
  font-size: 1.5em;
  margin-top: 0.83em;
  margin-bottom: 0.83em;
  margin-left: 1%;
  margin-right: 0;
  font-weight: bold;
}

button.tablinks.informa{z-index:100; }

/* LOADER */

.espere{display:block; width:122px; margin:0px auto; text-align:center; }

.loader {
  border: 16px solid #f3f3f3;
  border-radius: 50%;
  border-top: 16px solid #3498db;
  width: 120px;
  height: 120px;
  -webkit-animation: spin 2s linear infinite; /* Safari */
  animation: spin 2s linear infinite;
}


@-webkit-keyframes spin {/* Safari */
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
/* Fin Loader */

</style>
	
</head>

<body id="esbody">

<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Subir"><i class="fas fa-caret-square-up"></i></button>

<div class="header row" ><a href="#"><img class="imagen" src="../consulta/images/logo_biblio.png"></a></div>

<div id="navbar">
	<div id="menuH"></div>     
    <div class="dropdown derecha">
        <button id="lUser" class="dropbtn" ><i class="fas fa-user"></i>&nbsp;</button>  		
        <div class="dropdown-content" id="elUser"></div>
    </div>       
</div><!-- id="navbar"-->


<div id="content" class="content">			  
	
    <ul class="breadcrumb">
		<li><a href="http://wwwjuri.jus.mendoza.gov.ar/bib/interno/index.php">Biblioteca</a></li>
		<li>Movimientos</li>
	</ul>
    
    <h2>Unidades Prestadas</h2>
    <div class="der" id="info"></div>
    
	<div class="tab">    	
        <button class="tablinks" onclick="openMovimiento(event, 'porHistorico')">Histórico</button>
    </div>   
    <div id="porHistorico" class="tabcontent">
    	<h3>Histórico de unidades prestadas</h3>
        <div class="row">
        	<div class="c50">
            	<div class="row">
                	<div class="c20 der"><label for="apellidoC">Apellido</label></div>
           			<div class="c70"><input id="apellidoC" type="text"  placeholder="Apellido"></div>
            		<div class="c10"></div>
                </div>            
            </div>
            
            <div class="c50">
            	<div class="row">
                	<div class="c20 der"><label for="inventarioH">Inventario</label></div>
           			<div class="c70"><input id="inventarioH" type="text"  placeholder="Inventario"></div>
            		<div class="c10"></div>
                </div>           
            
            </div>
        </div>        
        <br>&nbsp;<br>
        <div id="respuesta05"></div>
    </div>
    
    
  	<div id="esRespuesta"></div>
    

<!--	<div id="pie"> <?php // echo $pie; ?> </div>-->			
	<a id="abajo" name="abajo"></a> 
</div><!--content-->



<script type="text/javascript" language="javascript">
	var uname = '<?php 
					if(!isset($_COOKIE['Bib']['uname'])){echo 0; }
					else{echo $_COOKIE['Bib']['uname']; } 
				 ?>';
	if(uname == 0 || uname == ""){window.location.assign(iniWeb); }
	else{existeUsuario(uname); }					
</script>

<?php
echo '<div id="pie">';
echo '<p style="font-size:10px; padding:0px 20px 0px 0px; text-align:right;">Ip: '. $_COOKIE['Bib']['ip'].'</p>';
echo '</div>';
?>
<script>


window.onclick = function(event) {
 // if(event.target == $('esReclamo')){$('esReclamo').style.display = "none"; }
 
}
</script>

<script type="text/javascript">
/*
var Mm = ["Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic"];
window.onload = function(){	
	losAa('aaI');
	losAa('aaF');
	losAa('aaV');
	losMm('mmI');
	losMm('mmF');
	losMm('mmV');
	losDd('ddI');
	losDd('ddF');
	losDd('ddV');
	insertaFechas();
	//totales();
}*/

window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");

function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}

function menufijo(){
	if(window.pageYOffset >= sticky){navbar.classList.add("sticky"); }
	else{navbar.classList.remove("sticky"); }	
	//BOTON IR ARRIBA
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){mybutton.style.display = "block"; } 
    else{mybutton.style.display = "none"; }
}



function openMovimiento(evt, movimientoName) {
	borraHijos($('esRespuesta'));
	var i, tabcontent, tablinks;
	tabcontent = document.getElementsByClassName("tabcontent");
	for (i = 0; i < tabcontent.length; i++) {
		tabcontent[i].style.display = "none";
	}
	tablinks = document.getElementsByClassName("tablinks");
	for (i = 0; i < tablinks.length; i++) {
		tablinks[i].className = tablinks[i].className.replace(" active", "");
	}
	$(movimientoName).style.display = "block";
	evt.currentTarget.className += " active";
	
	if(movimientoName === "venceHoy"){vtoHoy(); }
	if(movimientoName === "porTodos"){verTodos(); }
	
}

// Get the element with id="defaultOpen" and click on it
//$("defaultOpen").click();
/*
function limpia01(){
	borraHijos($('respuesta01'));
	$('apellido').value = "";
	$('apellido').focus();	
}

function limpia02(){
	borraHijos($('respuesta02'));
	now();
}


function fIgual(){	
	$('ddF').value = $('ddI').value;	
	$('mmF').value = $('mmI').value;	
	$('aaF').value = $('aaI').value;
	$('fecFin').innerHTML = $('fecIni').innerHTML;
}


function now(){	
	var hoy = "";
	var h = new Date(); // h = hoy
	
	var d = h.getDate();
	$('ddI').value = d;
	$('ddF').value = d;
	
	var m = h.getMonth();
	$('mmI').value = m;
	$('mmF').value = m;
	
	var a = h.getFullYear();	
	$('aaI').value = a;
	$('aaF').value = a;
	
	if(d < 10){hoy+= "0"; }
	hoy+= d + "/";
	if(parseInt(m+1) < 10){hoy+="0"; }
	hoy+= parseInt(m+1)  + "/";
	hoy+= a;
	
	$('fecIni').innerHTML = hoy;
	$('fecFin').innerHTML = hoy;	
}

function verTodos(){
	busquedas('','','','','','','','porTodo'); // busquedas(idC,apellido,inventario,fini,ffin,campo,orden,accion)
}


function vtoHoy(){
	//var accion = 'veHoy';
	var accion = 'porVto';
	var hoy = "";
	var h = new Date(); // h = hoy
	
	var d = h.getDate();
	$('ddV').value = d;
	if(d < 10){hoy = "0"; }
	hoy+= d + "/";
	
	var m = h.getMonth() + 1;
	$('mmV').value = h.getMonth();
	if(m < 10){hoy+= "0"; } 
	hoy+= m + "/";
	
	var a = h.getFullYear();
	$('aaV').value = a;
	hoy+= a;
	$('fecVto').innerHTML = hoy;
	busquedas('','','',hoy,'','','',accion); // busquedas(idC,apellido,inventario,fini,ffin,campo,orden,accion),
	
}

*/
if($('apellidoC').addEventListener){	
	$('apellidoC').addEventListener("keypress",soloLetras);
	$('apellidoC').addEventListener("keyup",listaApellidosH);
	$('inventarioH').addEventListener("keypress",soloNumeros);
	$('inventarioH').addEventListener("keyup",buscaInvH);	
}else if($('apellidoC').attachEvent){	
	$('apellidoC').attachEvent("onkeypress",soloLetras);	
	$('apellidoC').attachEvent("onkeyup",listaApellidosH);
	$('inventarioH').attachEvent("onkeypress",soloNumeros);	
	$('inventarioH').attachEvent("onkeyup",buscaInvH);
}


function listaApellidosH(){  // H de historico 
	var apellido = $('apellidoC').value; //alert(apellido);
	var accion = "listaApellidosH";
	if(apellido.trim().length > 0){	
		busquedas('',apellido,'','','','','',accion);
	}
}


function buscaInvH(){
	var inventario = $('inventarioH').value;
	var accion = "buscaInvH";
	var campo = "fecp";
	var orden = "DESC";
	if(inventario > 0){ 
		busquedas('','',inventario,'','',campo,orden,accion);
	}
}

/*
function losDeudores(){
	$('apellido').value = "";
	var accion = "listaApeCan";
	busquedas('','','','','','','',accion); // busquedas('','','','','',accion);
}

*/
function soloLetras(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key);
    var patron = /^[A-Za-záÁéÉíÍóÓúÚñÑ@]+$/;
	if(patron.test(tecla)==false){e.preventDefault(); }
}


function soloNumeros(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key);
    var patron = /^[0-9]+$/;
	if(patron.test(tecla)==false){e.preventDefault(); }
}
/*

function losAa(id){
	var hoy = new Date();
	var aai = hoy.getFullYear();	
	var aaf = 1999;
	var i;
	for (i=aai; i > aaf; i--){
		var o = document.createElement("option");
		o.setAttribute("value", i);
		var t = document.createTextNode(i);
		if(aai == i){o.setAttribute("selected", "true");}
  		o.appendChild(t);
		$(id).appendChild(o);
	}
}


function losMm(id){
	var hoy = new Date();
	var hm = hoy.getMonth();
	var i	
	for(i=0; i < Mm.length; i++){
		var o = document.createElement("option");
		o.setAttribute("value", i);
		if(hm == i){o.setAttribute("selected", "true");}
		var t = document.createTextNode(Mm[i]);
  		o.appendChild(t);
		$(id).appendChild(o);
	}
}

function losDd(id){
	var hoy = new Date();
	var hd = hoy.getDate();
	var i;	
	var ii;
	for(i=1; i < 32; i++){
		var o = document.createElement("option");
		o.setAttribute("value", i);
		if(i<10){ii = "0" + i; }
		else{ii = i; }		
		var t = document.createTextNode(ii);		
  		o.appendChild(t);
		if(i == hd){o.setAttribute("selected", "true"); }
		$(id).appendChild(o);
	}
}


function allP(){
	var accion = "prestadosAll";
	var desde = "01/01/2000";
	
	$('ddI').value = "1";
	$('mmI').value = "0";
	$('aaI').value = "2000";
	$('fecIni').innerHTML = desde;
	
	var hoy = "";
	var h = new Date();
	$('ddF').value = h.getDate();
	$('mmF').value = h.getMonth();
	$('aaF').value = h.getFullYear();	
	
	if(h.getDate()<10){hoy+="0"; }
	hoy+= h.getDate() + "/";
	if(parseInt(h.getMonth() + 1) < 10){hoy+="0"; }
	hoy+= parseInt(h.getMonth() + 1) + "/";
	hoy+= h.getFullYear();
	$('fecFin').innerHTML = hoy;
	
	busquedas('','','',desde,'','','',accion);
	
}

// Modal

function cierraModal(){
	$('esReclamo').style.display = "none";
}

*/

</script>

</body>
</html>
