<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
//$_SESSION['id_pagina'] = 9;
setcookie('Bib[id_pagina]',9,0,'/bib/');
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
    <script language="javascript" type="text/javascript" src="funciones/movimientos.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/reclamos.js"></script>
	<title>MOVIMIENTOS</title>
	
<style>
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
    	<button class="tablinks" onclick="openMovimiento(event, 'porUsuario')" id="defaultOpen">Por Usuario</button>
        <button class="tablinks" onclick="openMovimiento(event, 'porFecha')">Por Fecha</button>
        <button class="tablinks informa" onclick="openMovimiento(event, 'venceHoy')">Vencen Hoy <span class="badge"><?php echo $_COOKIE['Bib']['debenhoy']; ?></span></button>
        <button class="tablinks" onclick="openMovimiento(event, 'porTodos')">Todas</button>
        <button class="tablinks" onclick="openMovimiento(event, 'porHistorico')">Histórico</button>
    </div>
    

    <div id="porUsuario" class="tabcontent">
    	<h3>Buscar por usuario</h3>
        <div class="row">
        	<div class="c15 der"><label for="apellido">Apellido</label></div>
            <div class="c60"><input id="apellido" type="text"></div>
            <div class="c25">
            	<button onClick="losDeudores()">Todos</button> 
            	<button onClick="limpia01()">Limpiar</button>  
            </div>
        </div> 
        <div class="row"><div class="c100"><br>&nbsp;<br></div></div>
        <div id="respuesta01"></div>               
    </div> <!--id="porUsuario"-->
 
 
	<div id="porFecha" class="tabcontent">
    	<h3>Buscar por fecha de préstamo</h3>            
        <div class="row">
        	<div class="c05"></div>
            <div class="c18"><span class="eti">Desde:</span>&nbsp;<span id="fecIni" class="eti"></span> </div>           
            <div class="c05 cen"></div>
            <div class="c18"><span class="eti">Hasta:</span>&nbsp;<span id="fecFin" class="eti"></span></div> 
            <div class="c54"></div>           
        </div>     
        <div class="row fec">
        	<div class="c05 cen"><a href="#" onClick="now()">Hoy</a></div>
            <div class="c06"><select id='ddI' onChange='insertaFechas("ddI")'></select></div>
            <div class="c06"><select id='mmI' onChange='insertaFechas("mmI")'></select></div>
        	<div class="c06"><select id='aaI' onChange='insertaFechas("aaI")'></select></div>
            <div class="c05 cen"><a href="#" onClick="fIgual()">=</a></div>
            <div class="c06"><select id='ddF' onChange='insertaFechas("ddF")'></select></div>
            <div class="c06"><select id='mmF' onChange='insertaFechas("mmF")'></select></div>
        	<div class="c06"><select id='aaF' onChange='insertaFechas("aaF")'></select></div>
            <div class="c01"></div> 
            <div class="c27">
            	<button onClick='verificaFechas("","","prestadosAll")'>Buscar</button> 
            	<button onClick="limpia02()">Limpiar</button>
            </div> 
            <div class="c26 der"><button onClick="allP()">Todos</button></div>        
        </div>        
        <div class="row"><div class="c100"><br>&nbsp;<br></div></div>
        <div id="respuesta02"></div>
	</div><!-- id="porFecha"-->

    <div id="venceHoy" class="tabcontent">        
        <h3>Fecha de Vencimiento: <span id="fecVto"></span></h3>         
        <div class="row">
        	<div class="c07 cen"><span class="eti">Fecha: </span> </div>
            <div class="c06"><select id='ddV' onChange='insertaFechas("ddV")'></select></div>
            <div class="c06"><select id='mmV' onChange='insertaFechas("mmV")'></select></div>
        	<div class="c06"><select id='aaV' onChange='insertaFechas("aaV")'></select></div>
            <div class="c75"><button onClick="porVto()">Buscar</button></div>
        </div> 
        <div class="row"><div class="c100"><br>&nbsp;<br></div></div>       
        <div id="respuesta03"></div>
    </div>    
   
    <div id="porTodos" class="tabcontent">
    	<h3>Unidades Prestadas</h3>
       <!-- <div class="row"><div class="c100"><br>&nbsp;<br></div></div>-->
        <div class="row"><div class="c100 cen" id="ordenando"></div></div>
        <div id="respuesta04"></div>
    </div>
    
    <div id="porHistorico" class="tabcontent">
    	<h3>Histórico de unidades prestadas</h3>
        <div class="row">
        	<div class="c50">
            	<div class="row">
                	<div class="c20 der"><label for="inventarioH">Inventario</label></div>
           			<div class="c70"><input id="inventarioH" type="text"  placeholder="Inventario"></div>
            		<div class="c10"></div>
                </div>            
            </div>            
            <div class="c50">
            	<div class="row">
                	<div class="c20 der"><label for="apellidoC">Apellido</label></div>
           			<div class="c70"><input id="apellidoC" type="text"  placeholder="Apellido"></div>
            		<div class="c10"></div>
                </div>             
            </div>
        </div>        
        <br>&nbsp;<br>
        <div id="respuesta05"></div>
    </div><!--porHistorico-->
    
    
    
    
    
  	<div id="esRespuesta"></div>
    

<!--	<div id="pie"> <?php // echo $pie; ?> </div>-->			
	<a id="abajo" name="abajo"></a> 
</div><!--content-->

<div id="esReclamo" class="modal">
	<div class="modal-content">
    	<div class="modal-header">
      		<span class="close" onClick="cierraModal();">&times;</span>
      		<h2>Reclamo por email</h2>
    	</div>
    	<div class="modal-body">
                	
        	<div id="porMail"></div>
    	</div>
    	<div class="modal-footer"><span id="origen"></span></div>
  </div>
  
</div><!--id="esReclamo"-->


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

var Mm = ["Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic"];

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


window.onclick = function(event) {
  if(event.target == $('esReclamo')){$('esReclamo').style.display = "none"; }
 
}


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
	borraHijos($('respuesta01'));
	borraHijos($('respuesta02'));
	borraHijos($('respuesta03'));
	borraHijos($('respuesta04'));
	borraHijos($('respuesta05'));
	//borraHijos($('esRespuesta'));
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
	
	switch(movimientoName){		
		case "porUsuario": 
			$('apellido').value = "";
			$('apellido').focus(); 
			break;
		case "venceHoy": vtoHoy(); break;
		case "porTodos": verTodos(); break;
		case "porHistorico": 
			$('apellidoC').value = "";
			$('inventarioH').value = ""; 
			$('inventarioH').focus(); 
		break;
	} // switch
	
	//if(movimientoName === "venceHoy"){vtoHoy(); }
	//if(movimientoName === "porTodos"){verTodos(); }
	
}

// Get the element with id="defaultOpen" and click on it
$("defaultOpen").click();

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
	$('fecVto').innerHTML = hoy;/**/
	busquedas('','','',hoy,'','','',accion); // busquedas(idC,apellido,inventario,fini,ffin,campo,orden,accion),
	
}


if($('apellido').addEventListener){	
	$('apellido').addEventListener("keypress",soloLetras);
	$('apellido').addEventListener("keyup",buscaApe);
	$('apellidoC').addEventListener("keypress",soloLetras);
	$('apellidoC').addEventListener("keyup",listaApellidosH);
	$('inventarioH').addEventListener("keypress",soloNumeros);
	$('inventarioH').addEventListener("keyup",buscaInvH);		
}else if($('apellido').attachEvent){	
	$('apellido').attachEvent("onkeypress",soloLetras);	
	$('apellido').attachEvent("onkeyup",buscaApe);
	$('apellidoC').attachEvent("onkeypress",soloLetras);	
	$('apellidoC').attachEvent("onkeyup",listaApellidosH);
	$('inventarioH').attachEvent("onkeypress",soloNumeros);	
	$('inventarioH').attachEvent("onkeyup",buscaInvH);
}


function buscaApe(){  
	var apellido = $('apellido').value; //alert(apellido);
	var accion = "listaApeCan";
	if(apellido.trim().length > 0){		
		busquedas('',apellido,'','','','','',accion) /// busquedas('',apellido,'','','',accion);
	}else if(apellido.trim()==0){$('esRespuesta').innerHTML = ""; }
}


function losDeudores(){
	$('apellido').value = "";
	var accion = "listaApeCan";
	busquedas('','','','','','','',accion); // busquedas('','','','','',accion);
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
function soloLetras(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key);
    var patron = /^[A-Za-záÁéÉíÍóÓúÚñÑ@\s]+$/;
	if(patron.test(tecla)==false){e.preventDefault(); }
}

function soloNumeros(e) {
    var key = e.keyCode || e.which;
    var tecla = String.fromCharCode(key);
    var patron = /^[0-9]+$/;
	if(patron.test(tecla)==false){e.preventDefault(); }
}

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



</script>

</body>
</html>
