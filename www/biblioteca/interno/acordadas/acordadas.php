<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Acordadas</title>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/acordadas.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/vectores.js"></script>
	<!----CALENDARIO---->
	<script type="text/javascript" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>	
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
	<!--FIN CALENDARIO-->
	<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
</head>
<body>

	<button onclick="topFunction()" id="bTop" title="Subir">&#8679;</button>
	<div class="header"><h1>ACORDADAS - BIBLIOTECA &quot;MARTÍN ZAPATA&quot; </h1></div>
 	<!-- Navigation Bar -->
	<div class="navbar" id="menuh">
		<?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {?>
		<a href='#' onClick='hacer("a")'>Cargar</a>
		<a href='#' onClick='hacer("e")'>Modificar</a> <!--editar-->
		<a href='#' onClick='hacer("b")'>Borrar</a>
		<?php } ?>
		<a id="aCons" href='#' onClick='hacer("c")'>Consultar</a>
		<a href='#' onClick='hacer("sinArc")'>Sin Archivo</a>
		<a href="#" id="usuario"><?php echo $_SESSION['user']."&nbsp;&nbsp;|&nbsp;&nbsp;Ip: ".$_SESSION['ip'];?></a>
	</div>

<!-- The flexible grid (content) -->
<div class="row">
<div id="main" class="main">
	<h2 id="titu"></h2>	
 	<div id="sonDatos" class="container">  		
		<div id="esTip" class="row">
  			<div class="c15"><label for="tipo">Tipo de Resoluci&oacute;n</label></div>
			<div class="c80"><select id="tipo"></select></div>	    
			<div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("tipo")' ></div>
  		</div>
  		
		<div id="esNum" class="row">
  			<div class="c15"><label for="numero">N&uacute;mero</label></div>
  			<div class="c40"><input type="text" id="numero"></div>
  			<div class="c40">
				<select id="subnum">
					<option value="0">&nbsp;</option>
					<option value="bis">bis</option>
	   				<option value="ter">ter</option>
	   				<option value="cuar">cuar</option>
   				</select>
		  	</div>
		  	<div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("numero")'></div>
		</div>
		
		<div id="esAaa" class="row">
  			<div class="c15"><label for="aaaa">A&ntilde;o</label></div>
			<div class="c80"><select id="aaaa"></select></div>
			<div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("aaaa")'></div>
		</div>
		
		<div id="esFec" class="row">
			<div class="c15"><label for="fecha">Fecha</label></div>
			<div class="c75"><input id="fecha" type="text" disabled></div>
			<div class="c05" style="text-align:center;"><input type="image" src="images/calendar.png" alt="calendario" id="lanzador"></div>
			<div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("fecha")'></div>
		</div>
		
		<div id="esTem" class="row">
			<div class="c15"><label id="labelT" for="tema">Tema</label></div>
			<div class="c80"><textarea id="tema" style="height:200px"></textarea></div>
			<div class="c05"><input type="image" src="images/borrar.png" alt="Borrar" onClick='borra("tema")'></div>
		</div>
  
  		<div id="esBot" class="row">
			<div class="c15">&nbsp;</div>
			<div class="c80 cen">
				<input id="bAbm" value="Grabar" type="button">
				<input value="Limpiar" onClick="limpiar()" type="button">
			</div>
			<div class="c05">&nbsp;</div>
		</div>
	</div><!--id="sonDatos" class="container"-->
 	
	<div id="Respuesta" class="row"></div>
</div><!--id="main" class="main"-->
</div><!--row-->

<div id="id01" class="modal">  
	<form id="f1" class="modal-content animate" action="funciones/validar.php" method="post">
	<div class="imgcontainer">
		<span onclick="document.getElementById('id01').style.display='none'" class="close" title="Close Modal">&times;</span>
		<img src="images/avatar.png" alt="Avatar" class="avatar">
	</div>

    <div class="container mod">
      
	  <label for="uname"><b>Usuario</b></label>
      <input type="text" placeholder="Ingresar Usuario" name="uname" required>

      <label for="psw"><b>Password</b></label>
      <input type="password" placeholder="Ingresar Password" name="psw" required>
        
      <div class="row" >
	  	<div class="c50 cen"><button type="submit" class="bmod">Login</button></div>
      	<div class="c50 cen"><button type="button" class="bmod" onClick="salirLo()">Cancelar</button></div>
	  </div>
    </div>
  </form>
</div>
<!-- Footer -->
<div class="footer"></div>


<?php if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] == true) {?>
	<script language="javascript" type="text/javascript">document.getElementById('id01').style.display='none';</script>
<?php }else{ ?>
<script language="javascript" type="text/javascript">document.getElementById('id01').style.display='block';</script>
<?php } 
?>



<script language="javascript" type="text/javascript">

//var Aco = ["bis", "ter", "cuar"];
//var Res = ["9001|C.P. Civil Comercial y Tributario", "9040|C.P. Penal", "9099|C. Contrav.","9120|C.P. Familia"];
//var Rcp = ["9040|C.P. Penal"]; //Resoluciones Cód. Penal
//var Rjj = ["9106|Juicios por Jurados"];

$('sonDatos').style.display = "none";

var pantalla = tamVentana(); 
var tam = pantalla[1];
tam = tam - 130;
$('main').style.minHeight = tam + "px";

// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function(){scrollFunction()};

function scrollFunction(){
	if(document.body.scrollTop > 20 || document.documentElement.scrollTop > 20){$('bTop').style.display = "block"; }
	else{$('bTop').style.display = "none"; }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
	document.body.scrollTop = 0;
	document.documentElement.scrollTop = 0;
}


Calendar.setup({
	inputField  : "fecha",  // id del campo de texto
	ifFormat  : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
	button   : "lanzador" // el id del botón que lanzará el calendario
});

////////////////////////////////////////////////////////////////////////////////////////////////////////
//** CREAR EVENTOS
////////////////////////////////////////////////////////////////////////////////////////////////////////

if(window.addEventListener){
	window.addEventListener("load", losAa); //los años para el select
	window.addEventListener("load", limpiar); 
	window.addEventListener("load", inicio); 	
}else if(window.attachEvent){
	window.attachEvent("onclick", losAa); 
	window.attachEvent("onclick", limpiar); 
	window.attachEvent("onclick", inicio); 
}


////////////////////////////////////////////////////////////////////////////////////////////////////////
//** COMPORTAMIENTOS CON EVENTOS
////////////////////////////////////////////////////////////////////////////////////////////////////////

$('tipo').onchange = function(){selTipo2()};
$('numero').onkeypress = soloNumeros;
$('numero').onkeyup = function(event){	
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	//var accion = "";
	//if($('titu').innerHTML.toUpperCase()=="CONSULTAR"){accion="consulta"; } //alert(accion)
	var id="";
	if(tecla==13){validar(id,accion);	}				
};
////////////////////

function borra(o){
	var t = $(o).type; //alert(t);	
	if(t=="select-one"){$(o).value = "0"; }
	if(t=="text" || t=="textarea"){$(o).value = ""; }
	if(o=="numero"){$('subnum').value = "0"; }
	if(o!="fecha"){$(o).focus();}
}


function limpiar(){
	var T = document.getElementsByTagName("INPUT");
	for (i = 0; i < T.length; i++) {if (T[i].type == "text"){T[i].value = "";}}
	var S = document.getElementsByTagName("SELECT");
	for (i = 0; i <S.length; i++) {if (S[i].type == "select-one"){S[i].value = "0";}}
	var Ta = document.getElementsByTagName("TEXTAREA");
	for (i = 0; i < Ta.length; i++) {if (Ta[i].type == "textarea"){Ta[i].value = "";}} 
	borraHijos($('Respuesta'));
	return;
}

function inicio(){	
	$('esTip').style.display = "none";
	$('esNum').style.display = "none";
	$('esAaa').style.display = "none";
	$('esFec').style.display = "none";
	$('esTem').style.display = "none";
	$('esBot').style.display = "none";
	opTipos() //vectores.js
	//return;
}


function tamVentana(){
	var tam = [0, 0];
	if(typeof window.innerWidth != 'undefined'){tam = [window.innerWidth, window.innerHeight]; }
 	else if(typeof document.documentElement != 'undefined' && typeof document.documentElement.clientWidth != 'undefined' && document.documentElement.clientWidth != 0){
		tam = [document.documentElement.clientWidth, 
		       document.documentElement.clientHeight];
 	}else{
		tam = [document.getElementsByTagName('body')[0].clientWidth, 
			   document.getElementsByTagName('body')[0].clientHeight]; 
	}
 	return tam;
}


function salirLo(){ //botón cancelar en el cuadro loguin
	var A = $('menuh').getElementsByTagName('A');
	//alert(A.length);
	var i=0;
	for(i=0; i<A.length - 1; i++){
		//if(A[i].id!="aCons"){A[i].setAttribute("onclick",""); }
	}
	
	document.getElementById('id01').style.display='none';
	$('usuario').innerHTML = "Permiso solo para consultar";
	return;
	//$('f1').action = "error.php";
	//$('f1').submit();

}

</script>

</body>
</html>
