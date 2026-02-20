<?php
error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
if(!isset($_SESSION['id_usuario'])){$_SESSION['id_usuario'] = ""; }		
if(!isset($_SESSION['tribunal'])){$_SESSION['tribunal'] = ""; }
if($_SESSION['id_usuario'] == "" || $_SESSION['tribunal'] == ""){
	header("Location:http://www2.jus.mendoza.gov.ar/camarasjuris/interno/cargar/registrar.php"); exit;
}else{
	$nombreTri = "";
	switch ($_SESSION['tribunal']) {
    	case '1CF1': $nombreTri = "Cámara de Apelaciones de Familia - Primera Circunscripción Judicial";       	 
        break;
		default: $nombreTri = ""; break;
	} // switch
	
}

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="../../../fuentes/awesome/css/all.min.css" rel="stylesheet">
	
<link href="css/base.css" rel="stylesheet"> 
<link href="css/grilla.css" rel="stylesheet"> 

<link href="css/formulario.css" rel="stylesheet">
<link href="css/busquedas.css" rel="stylesheet" >
<link href="css/theme.blue.css" rel="stylesheet">
<!--
<link href="../../externo/css/tesauro.css" rel="stylesheet">
<link href="css/modal.css" rel="stylesheet">
-->

<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript" src="funciones/jquery.tablesorter.js"></script>
<script type="text/javascript" src="funciones/jquery.tablesorter.widgets.js"></script>
<script type="text/javascript" src="funciones/busquedas.js"></script>
<!--<
script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
<script type="text/javascript" src="../../externo/funciones/ajax.js"></script>

<script type="text/javascript" src="../../externo/funciones/tesauro.js"></script>
<script type="text/javascript" src="../../externo/funciones/elegidos.js"></script>
-->
<style>

#encontrados{
	padding: 20px 30px 5px 5px;
	
	
}

#esFallo, 
#sonSumarios {
	padding: 30px 30px 30px 30px;
	
}

#esFallo .fallo{ 
	border: 1px solid #7ea6c9; 
	padding-bottom:30px; 
}



#sonSumarios .sumario {
	border: 1px solid #333;
	
	
}
#esFallo .fallo .presubmenu{
	margin-bottom: 20px;
}

#esFallo .fallo .presubmenu .c100 {
	margin-top: 0 !important; 
}

#esFallo .fallo .submenu { 
	background: -moz-linear-gradient(-90deg, #81a8cb, #4477a1);
}

#esFallo .fallo .submenu a:first-child {
  border-right: none;
}



#sonSumarios .sumario .submenu { 
	margin-bottom:20px; 
}
	
#esFallo .fallo .submenu a,
#sonSumarios .sumario .submenu a{
	float:right; 
	padding:10px 15px;
	color:#FFF;
	border-right: 1px solid #D1EBF6;
}

#esFallo .fallo .submenu a:hover{
	background-color: #4578A2;
}

#esFallo .fallo .submenu a.nada:hover,
#sonSumarios .sumario .submenu a.nada:hover {
	background-color:transparent;
}
#esFallo .fallo .row .linea,
#sonSumarios .sumario .row .linea {
	padding:5px 30px;
	
}

#esFallo .fallo .row .linea .eti, 
#sonSumarios .sumario .row .linea .eti {
	color: #4366AB;
	padding-right:5px;
	font-size:smaller;
}







.tablesorter tbody tr td:hover{cursor:pointer;}



</style>

<title>Jurisprudencia de Cámaras</title>
</head>

<body id="esbody">

<div id="contenedor">
	<a  id="arriba"></a>
	<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>
	
	<div class="header row" >
    	<div class="c40"><a href="#"><img class="imagen" src="images/logo_biblio.png"></a></div>
		<div class="c40"><h1 id="nombreTrib"><?php echo $nombreTri; ?></h1></div>
        <div class="c20"><span id="tribunal"><?php echo $_SESSION['tribunal']; ?></span></div>
    </div>
    <div id="navbar">
        <a href="http://www2.jus.mendoza.gov.ar/camarasjuris/externo/index.php" title="Consulta">Consultar</a>
        <!--<a href='http://www2.jus.mendoza.gov.ar/cam_juris_help/ayuda/ayuda.php' target="_blank">Ayuda</a>-->

    </div><!-- id="navbar"-->

	<div id="content" class="content">			  
    
        <ul class="breadcrumb">
            <li><a href="#">Jurisprudencia</a></li>
            <li>Cámaras</li>
        </ul>    
    
    	<div class="submenu" id="losAa">
            <a class="eti">Fallos Cargados:</a>
           <!-- <a href="#news">News</a>
            <a href="#contact">Contact</a>
            <a href="#about">About</a>
            <a href="javascript:void(0);" class="icon" onclick="verSubMenu()"><i class="fa fa-bars"></i></a>--> 
		</div><!-- id=losAa -->

    	<div id="intoLista">
        					
			<!--<div id="encabeza">-->
				<div id="encontrados"></div>							
				
			<!--</div>encabeza-->			
			<div id="laLista"></div>			
		
        </div>
	</div><!--id="content" class="content"-->
    
    
    
    <div id="sonDatosF" class="formulario">
    	<div class="row">
        	<div class="c20 der"><span class="eti">Expte. </span></div>
            <div class="c70 cen"><input id="numero" type="text"></div>
            <div class="c10 izq"><button class="x" onclick="borra('numero')"><i class="fas fa-window-close"></i></button></div>
        </div>
    	
        <div id="esAntes">
			<div class="top"><b>Juriprudencia Anterior del Mismo Expediente</b> <a id="lAntes" href='#' onClick="noAntes()" class="bx">X</a></div>
			<div id="sonAnteriores">sonAnteriores</div>		
		</div><!--esAntes-->
    	
        <div class="row">
        	<div class="c20 der"><span class="eti">Fecha </span></div>
            <div class="c70 cen"><input id="fecha" type="date" name="fecha"></div>
            <div class="c10 izq"><button class="x" onclick="borra('fecha')"><i class="fas fa-window-close"></i></button></div>
        </div>
    	
    	<div class="row">
        	<div class="c20 der"><span class="eti">Carátula </span></div>
            <div class="c70 cen"><input id="caratula" type="text"></div>
            <div class="c10 izq"><button class="x" onclick="borra('caratula')"><i class="fas fa-window-close"></i></button></div>
        </div>
    	
    	<div class="row">
        	<div class="c20 der"><span class="eti">Magistrados </span></div>
            <div class="c70 cen"><input id="juez" type="text" placeholder="Apellidos Solamente"></div>
            <div class="c10 izq"><button class="x" onclick="borra('juez')"><i class="fas fa-window-close"></i></button></div>
        </div>
    	
    	<div class="row">
        	<div class="c20 der"><span class="eti">Tipo de Resolucion: </span></div>
            <div class="c70 cen"><select id="tipo"><option value="0" selected="">Seleccionar</option><option value="S">Sentencia</option><option value="A">Auto</option></select></div>
            <div class="c10 izq"><button class="x" onclick="borra('tipo')"><i class="fas fa-window-close"></i></button></div>
        </div>
    	
    	<div class="row">
        	<div class="c20 der"><span class="eti">Ubicación </span></div>
            <div class="c70 cen"><input id="ubicacion" type="text"></div>
            <div class="c10 izq"><button class="x" onclick="borra('ubicacion')"><i class="fas fa-window-close"></i></button></div>
        </div>
    	
    	<div class="row">
        	<div class="c20 der"><span class="eti">Web </span></div>
            <div class="c70 cen"><input id="www" type="text"></div>
            <div class="c10 izq"><button class="x" onclick="borra('www')"><i class="fas fa-window-close"></i></button></div>
        </div>
        
        <div class="row botonera">
        	<div class="c20 der"></div>
            <div class="c70 cen">
            	<input type='button' onclick='abmF("a","")' value='Grabar' id='babmF'>
				<input type='button' onclick='limpia("sonDatosF")' value='Limpiar' id='bLimpiarF' >
				<input type='button' onclick='cancelaF()' value='Cancelar' id='bCancelarF' ></div>
            <div class="c10 izq"></div>
        </div>
    
    </div><!-- id="sonDatosF"-->
    
   <!-- <div id="esEspere"><h6>Espere...</h6></div>-->
    
    <div id="esFallo">
    		<div class="row">
              <div class="c50"></div>
              <div class="c50">
                   <div class="submenu">
                       <a href="#" class="split">uno</a>
                       <a href="#" class="split">dos</a>
                       <a href="#" class="split">tres</a>
                   </div>
              </div>
            </div>																																																								
    </div>
    
    <div id="sonSumarios"></div>
    
    <div id="sonDatosS">
    	<div class="row">
        	<div id="izqS" class="c50">
            	
                <div class="formulario">
                	<div class="row"><div class="c100"><span class="eti">Materia</span></div></div>
                    <div class="row">
                    	<div class="c100">
                        	<select id="materia">
                    			<option value="0">Seleccionar...</option>
                                <option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option>
                                <option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option>
                                <option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option>
                                <option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option>
                                <option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option>
                                <option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option>
                                <option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option>
                                <option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option>
                                <option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option>
                                <option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option>
                    		</select>
                        </div>
                    </div>             
                	<div id="lasVoces"></div>
                    <div class="row"><div class="c100"><span class="eti">Texto</span></div></div>
                    <div class="row"><div class="c100"><textarea id="texto" cols="10" rows="10"></textarea></div></div>
                    <div class="row">
                    	<div class="c100"><span class="eti">Sumario: </span><span id="idS" class="eti"></span></div>
                    </div>
                    
                    <div class="row">
                    	<div class="c100 cen botonera">
                        	<input type='button' value='Grabar' id='babmS' onClick='abmS("a","","")'>			
			  				<input type='button' onclick='limpia("izqS")' value='Limpiar'>
							<input type="button" onclick="cancelaS()" value="Cancelar" id="bcancelaS">
                        </div>
                    </div>
                </div><!-- class="formulario"-->            
            </div><!--id="izqS"-->
            
            <div id="derS" class="c50">
            	<div class="formulario">
                    <div class="row">
                        <div class="c100"><span class="eti">Voces:</span></div>
                    </div>
                	<div class="row">
                		<div class="c100">
                    		<select name="sMetodo" size="1" id="sMetodo">
                        		<option value="1">Que Comience con...</option>
                            	<option value="3">Que Contenga...</option>
                            	<option value="2">Que Sea Igual a...</option>
                        	</select>
                    	</div>
                	</div>
                    <div class="row">
                        <div class="c100"><input type="text" id="voz"></div>
                    </div>
                    <div class="row">
                        <div class="c100 cen botonera">
                            <input type="button" onclick="buscaVoz()" value="Buscar">
                            <input type='button' onclick='limpia("derS")' value="Limpiar">
                        </div>
                    </div>
                    <div  id="contador" class="row">
                        <div class="c100"><span id="txtCanV"></span><span id="canVoces"></span></div>
                    </div>
                    <div class="row">
                        <div id="listadoV"></div>
                    </div>
            
            
			
            
            	</div><!--class="formulario"-->
            </div><!--id="derS"-->
        </div>    
    </div><!-- id="sonDatosS" -->
    
    
    
    
</div> <!--id="contenedor"-->








<script>
function mejorarTabla(){
 // call the tablesorter plugin
  $("#laLista table").tablesorter({
    theme : 'blue',
	//dateFormat : "ddmmyyyy", 
 	headers: {
     // 0: { sorter: "shortDate" } //, dateFormat will parsed as the default above
      0: { sorter: "shortDate", dateFormat: "ddmmyyyy" }, // set day first format; set using class names
      // 2: { sorter: "shortDate", dateFormat: "yyyymmdd" }  // set year first format; set using data attributes (jQuery data)
    },
   // sortList : [[1,0],[2,0],[3,0]],

    // header layout template; {icon} needed for some themes
    headerTemplate : '{content}{icon}',

    // initialize zebra striping and column styling of the table
    widgets : ["zebra", "columns"],

    widgetOptions : {
      // change the default column class names
      // primary is the first column sorted, secondary is the second, etc
      columns : [ "primary", "secondary", "tertiary" ],
      // include thead when adding class names
      columns_thead : true,
      // include tfoot when adding class names
      //columns_tfoot : true
    }												
  });
}





function editaF(idF,accion){//alert(idF);		
	var tribunal = $('#tribunal').text();
	if(idF>0 && tribunal!=""){	
		//cierraLista();				
		buscaFS(idF,"","","","","","","",tribunal,accion); //busquedas.js
	}
}

</script>

<script language="javascript" type="text/javascript">
/*
window.onscroll = function(){menufijo(); };

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;*/

// BOTON IR ARRIBA
var mybutton = document.getElementById("irArriba");

function topFunction() {
  document.body.scrollTop = 0;
  document.documentElement.scrollTop = 0;
}



function verSubMenu() {
	var x = document.getElementById("losAa");
	if (x.className === "submenu") {
		x.className += " responsive";
	} else {
		x.className = "submenu";
	}
}



</script>



<script>
// Get the modal
//var modal = document.getElementById('id01');
//
//// When the user clicks anywhere outside of the modal, close it
//window.onclick = function(event) {
//    if (event.target == modal) {
//        modal.style.display = "none";
//    }
//}
</script>


<script language="javascript" type="text/javascript">
 cargarAaaa();
/*window.onload = function(){	
	
	
}	
*/

function cargarAaaa(){
	//var aa_minimo = 2014;
	var tribunal = $('#tribunal').text()
	var d = new Date();
	var aa = d.getFullYear() + 1;
	//var origen = $('##tribunal').value;
	var origen = "1CF1";
	var i = 2014;
	for(i = 2014; i < aa; i++){
		var valor = "aa";
		var A = $("<a></a>");
			
    		A.attr("href","#");
    		A.attr("title",i);	
			A.attr("id",i);		
    		A.text(i);
			A.click(function () {
        		var num = $(this).text();
				buscaFS('',num,'','','','','','',tribunal,'listado'); 
			});
			
			
			valor+= i;
				
		$('#losAa').append(A);		
	}
	
   //       <a href="javascript:void(0);" class="icon" onclick="verSubMenu()"><i class="fa fa-bars"></i></a>
	
}
</script>



<script>



//EVENTOS
window.onload = function(){

	
}


/*
function cierraLista(){
	$('#closeLista').innerHTML = "";
	$('#intoLista').style.display = "none"; 
	var A =	$('#menuLista').getElementsByTagName("A");
	var i = 0;
	for(i=0; i<A.length;i++){A[i].style.backgroundColor = '#F0F0F0'; }	
	$('#encontrados').innerHTML = '';
	borraHijos($('#laLista'));
}
*/
/*
function manejaLista(aaaa){
	$('#closeLista').innerHTML = "X";
	$('#intoLista').style.display = "block";
	var A =	$('#menuLista').getElementsByTagName("A");
	var i = 0;
	for(i=0; i<A.length;i++){A[i].style.backgroundColor = '#F0F0F0'; }	
	$(aaaa).style.backgroundColor = '#84C886';
	$('#encontrados').innerHTML = 'Buscando...';
	borraHijos($('#laLista'));
	
	return;
} 


function cancelaS(idF,accion){
	limpia('izqS');	
	$('#sonDatosS').style.display = "none";
	$('#sonSumarios').style.display = "block";
	if(idF>0 && accion!=""){
		//buscaFS(idF,"","","","","","","","",accion)
	}
}

function salirF(){
	$('#f1').action = "carga.php"; 
	$('#f1').submit();
}

function cancelaF(){	
	if($('#esFallo').innerHTML !=""){
		ocultaTodo();
		limpia("sonDatosF")
		$('#esFallo').style.display = "block";
		$('#sonSumarios').style.display = "block";
	}
}

function noAntes(){
	//borraHijos($('#sonAnteriores')); 
	$('#sonAnteriores').style.display = "none";
	var lAntes = $('#lAntes')
	lAntes.innerHTML = "Ver";
	lAntes.title = "Ver Ms"
	eval('lAntes.onclick= function(){siAntes()}');
}

function siAntes(){
	//borraHijos($('#sonAnteriores')); 
	$('#sonAnteriores').style.display = "block";
	var lAntes = $('#lAntes')
	lAntes.innerHTML = "X";
	lAntes.title = "Cerrar";
	eval('lAntes.onclick= function(){noAntes()}');
}

function borra(id){
	var t = $(id).type; 
	if(t=="text"){$(id).value=""; }
	if(t=="select-one"){$(id).value = "0"; }	
	$(id).focus();
}

function limpia(n){	
	var i = 0;
	borraHijos($('#sonAnteriores'));
	var lAntes = $('#lAntes');
	lAntes.innerHTML = "X";
	lAntes.title = "Cerrar";
	eval('lAntes.onclick= function(){noAntes()}');
	$('#esAntes').style.display = "none";
	if(n=="derS"){
		$('#txtCanV').innerHTML = "";
		$('#canVoces').innerHTML = "";
		$('#sMetodo').value="1";
		borraHijos($('#listadoV'));
		$('#voz').value="";		
		return;		
	}
	
	if(n=="izqS"){
		$('#txtCanV').innerHTML = "";
		$('#canVoces').innerHTML = "";
		borraHijos($('#lasVoces')); 
		$('#sMetodo').value="1";
		borraHijos($('#listadoV'));
		$('#voz').value="";		
	}	
	var inp = $(n).getElementsByTagName("input");
	var li = inp.length;
	for(i=0;i<li;i++){var t = inp[i].type;
		if(t=="text"){inp[i].value=""; }
	}
	var sel = $(n).getElementsByTagName("select");
	var li = sel.length;
	for(i=0;i<li;i++){sel[i].value="0"; }		
	var are = $(n).getElementsByTagName("textarea");
	var li = are.length;
	for(i=0;i<li;i++){are[i].value=""; }		
}

function editaF(idF,accion){//alert(idF);		
	var tribunal = $('#tribunal').innerHTML;
	if(idF>0 && tribunal!=""){	
		cierraLista();				
		buscaFS(idF,"","","","","","","",tribunal,accion); //busquedas.js
	}
}





function ocultaTodo(){
	$('#esFallo').style.display = "none";
	$('#sonDatosF').style.display = "none";
	$('#esAntes').style.display = "none";
	$('#sonSumarios').style.display = "none";
	$('#sonDatosS').style.display = "none";
	$('#bCancelarF').style.display = "none";
	$('#esEspere').style.display = "none";
	return;
}*/
</script>

</body>
</html>
