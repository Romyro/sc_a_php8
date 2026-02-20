<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<title>BIBLIOTECA MARTIN ZAPATA | Doctrina</title>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1"/>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/events.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/abm.js"></script>
	
	<link href="css/base.css" rel="stylesheet" type="text/css">
	<link href="css/estilos.css" rel="stylesheet" type="text/css">
	<link href="css/menuv.css" rel="stylesheet" type="text/css">
	<link href="css/tablas.css" rel="stylesheet" type="text/css">
<style>

</style>
<script language="javascript" type="text/javascript">
var accion;
</script>
</head>
<body> 
<!--https://www.w3schools.com/howto/tryit.asp?filename=tryhow_js_sidenav_push-->
<div id="mySidenav" class="sidenav">  
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>  
  <a class="titulo">CONSULTAR</a>  
  <a href="#" onClick='meConsulta("consulta")'>LIBRO o REVISTA</a>
  <!--<a href="#" class="fin">BAJAS</a>-->
  <a class="titulo">ALTAS</a>
  <a href="#" onClick='meConsulta("altaLib")'>LIBRO</a>
  <a href="#" onClick='meConsulta("altaRev")'>REVISTA</a>
  <a href="#" onClick='meConsulta("altaT")'>TEMARIO</a>
   <!--<a href="#">UNIDAD REPETIDA</a>-->
  <a href="#" class="fin">UNIDAD REPETIDA (con num inv. anterior)</a>
  <a class="titulo">MODIFICACIONES</a> 
  <a href="#" onclick='meConsulta("modU")'>LIBRO o REVISTA</a>
  <a href="#" class="fin" onclick='meConsulta("modT")'>TEMARIO</a>
 <!--<a href="#" class="titulo">ELIMINAR</a>
  <a href="#" onclick="pedirInv('eliU'); return false; ">LIBRO o REVISTA</a>
  <a href="#" onclick="pedirInv('eliT'); return false; ">TEMARIO</a>
  <a href="#" class="fin" onclick="pedirInv('eliD'); return false; ">UNIDAD REPETIDA (Desvincular)</a>-->
</div>


<div id="main">
	<div id="topnav">topnav</div>
	<div id="top">
		<h1>Doctrina | Biblioteca Martín Zapata </h1>
		<span>Poder Judicial de la Provincia de Mendoza</span>	
	</div><!--top-->  
	<span id="bMenu" onclick="openNav()">&#9776; Men&uacute;</span>
	<div class="linea"> </div>
	<div id="datosIni">
		<label>&Uacute;ltimo Inv.:&nbsp;</label>
        <span id="ultimoInv"></span>&nbsp;|&nbsp;
        <label>Inv. Actual:&nbsp;</label>
        <span id="actualInv"></span>&nbsp;|&nbsp;
        <label>&Uacute;ltimo Mfn:&nbsp;</label>
        <span id="ultimoMfn"></span>&nbsp;|&nbsp;
        <label>Mfn Actual:&nbsp;</label>
	    <span id="actualMfn"></span>&nbsp;|&nbsp;
        <label>Estado:&nbsp;</label>
        <span id="actualEst"></span>&nbsp;|&nbsp; 
	</div><!--datosIni-->
	
	<div id="titula">Titula</div>
	
	<div id="sonDatos">
		<div id="dInv" class="subcolumns">
			<div class="c20l"><div class="subcr"><label>Nº Inventario:</label></div></div>
			<div class="c80r"><div class="subcl">
	   			<input id="inventario" disabled="true" readonly="true" tabindex="1" type="text">
	 		</div></div>
		</div>
		
        <div id="dRev" class="subcolumns">
			<div class="c20l"><div class="subcr"><label>Revista:</label></div></div>
            <div class="c80r"><div class="subcl"><input id="revista" type="text" ></div></div>
        </div>
		
        <div id="dAut">
          <div class="subcolumns">
		  	<div class="c20l"><div class="subcr"><label>Autor:</label></div></div>
            <div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br>
            	<input id="apellidoA" type="text"></div></div>     
            <div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br>
            	<input id="nombreA" type="text"></div></div> 
            <div class="c07r"><div class="subcc"><span class="menor">Más</span><br>
            	<span class="mayor"><a href="#" onclick="agregaAut('aut')">&nbsp;+&nbsp;</a></span>
			</div></div>				
          </div>		  
          <div class="subcolumns">
		  	<div class="c20l"><div class="subcr"></div></div>            
            <div class="c80r"><div class="subcl" id="autor"></div></div>
          </div>
		  
          <div class="subcolumns">
		  	<div class="c20l"><div class="subcr"><label>Director:</label></div></div>            
            <div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br>
            	<input id="apellidoD" type="text"></div></div>
            <div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br>
                <input id="nombreD" type="text"></div></div>
            <div class="c07r"><div class="subcc"><span class="menor">Más</span><br>
                  <span class="mayor"><a href="#" onclick="agregaAut('dir')">&nbsp;+&nbsp;</a></span> 
				</div></div>
		  </div>
		  <div class="subcolumns">
			<div class="c20l"><div class="subcr"></div></div>
			<div class="c80r"><div class="subcl" id="director"></div></div>
          </div>
          <div class="subcolumns">
			<div class="c20l"><div class="subcr"><label>Coordinador:</label></div></div>
            <div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br>
				<input id="apellidoC" type="text"></div></div>
            <div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br>
              	<input id="nombreC" type="text"></div></div>
            <div class="c07r"><div class="subcc"> <span class="menor">Más</span><br>
				<span class="mayor"><a href="#" onclick="agregaAut('coo'">&nbsp;+&nbsp;</a></span> 
			</div></div>
          </div>
          <div class="subcolumns">
		  	<div class="c20l"><div class="subcr"></div></div>
            <div class="c80r"><div class="subcl" id="coordinador"></div></div>           
          </div>
        </div><!--subcolumns dAut-->
        <!--dTit-->
        <div id="dTit" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Título:</label></div></div>
          <div class="c80r"><div class="subcl"><input id="titulo" type="text"></div></div>
        </div><!--subcolumns dTit-->
        <!--dEdi-->
        <div id="dEdi" class="subcolumns">
          <div class="c20l"><div id="nomEdi" class="subcr"></div></div>
          <div class="c80r"><div class="subcl"><input id="editorial" type="text"></div></div>
        </div><!--subcolumns dEdi-->
        <div id="dEdicion" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Edición:</label></div></div>
		  <div class="c80r"><div class="subcl"><input id="edicion" maxlength="4" type="text"></div>     </div>
		</div><!--dEdicion-->
		
        <div id="dAa" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>A&ntilde;o:</label></div></div>          
          <div class="c80r"><div class="subcl"><input id="aa" maxlength="4" type="text"></div></div>
        </div><!--subcolumns dAa-->
		
        <div id="dTom" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Tomo:</label></div></div>          
          <div class="c80r"><div class="subcl"><input id="tomo" type="text"></div></div>          
        </div><!--subcolumns dTom-->
        
        <div id="dPags" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Páginas:</label></div></div>          
          <div class="c80r"><div class="subcl"><input id="paginas" type="text"></div></div>
        </div><!--dPags-->
     
        <div id="dUbi" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Ubicación:</label></div></div>
          <div class="c80r"><div class="subcl"><input id="ubicacion" type="text"></div></div>         
        </div><!--dUbi-->
		        
        <div id="dNumR" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Nº Revista:</label></div></div>
          <div class="c80r"><div class="subcl"><input id="numrevista" type="text"></div></div>
        </div><!--dNumR-->
		
        <div id="dIsbn" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Isbn:</label></div></div>
          <div class="c80r"><div class="subcl"><input id="isbn" type="text"></div></div>
        </div><!--dIsbn-->       
     
        <div id="dTemU" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Tema Referencia:</label></div></div>
		  <div class="c80r"><div class="subcl"><textarea id="temaU"></textarea></div></div>
        </div><!--dTemU-->
               
        <div id="dObsU" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Observaciones:</label></div></div>
          <div class="c80r"><div class="subcl"><textarea id="observaciones"></textarea></div></div>
        </div><!--dObsU-->
       
        <div id="dOri" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Origen:</label></div></div>
          <div class="c40l"><div class="subcl"><span class="menor">Seleccionar</span><br>
          	<select id="sOrigen" onchange="limpiaValeDona()">
            	<option value="0">Seleccionar...</option>
                <option value="Donacion">Donación</option>
                <option value="Compra">Compra</option>
            </select></div></div>
          <div class="c40r"><div class="subcl">
		  	<span class="menor" id="datoOrigen">Valor en Pesos $</span><br>
		  	<input name="valeDona" id="valeDona" type="text"></div></div>          
        </div> <!--dOri-->
		<div class="subcolumns">
			<div class="c100l"><div class="subcc"><br>
				<input id="bAltas" value="Grabar" type="button">
				<input value="Limpiar" onclick="limpiaSonDatos()" type="button">
				<br>&nbsp;
			</div></div>
		</div>      
	</div><!--sonDatos-->
	
	<div id="esInventario">
		<div id="dInAn" class="subcolumns">
			<div class="c20l"><div class="subcr"><label>Nº Inventario:</label></div></div>
			<div class="c80r"><div class="subcl"><input id="inv" type="text"></div></div>
        </div><!--subcolumns dInv-->
		<div id="bBuscaInv" class="subcolumns">
			<div class="c100l"><div class="subcc"><br>
                <input id="buscarInv" value="Buscar" type="button">				
              <br>
				&nbsp;
			</div></div>
		</div>
	</div><!--esInventario-->
	
	<div id="esTemario">
		<div id="dAuTem" class="subcolumns">
		  	<div class="c20l"><div class="subcr"><label>Autor:</label></div></div>
            <div class="c36l"><div class="subcl"><span class="menor">Apellido</span><br>
            	<input id="apellidoT" type="text"></div></div>
            <div class="c36l"><div class="subcl"><span class="menor">Nombre</span><br>
                <input id="nombreT" type="text"></div></div>
            <div class="c08r"><div class="subcc"><span class="menor">Más</span><br>
                  <span class="mayor"> <a href="#" onclick="agregaAut('tem')">&nbsp;+&nbsp;</a></span>
		 	</div></div>					 
		</div><!--dAuTem-->
        <div class="subcolumns">
			<div class="c20l"><div class="subcr"> </div></div>
            <div class="c80r"><div class="subcl" id="autorT"></div></div>
        </div>
       
        <div id="dTiTem" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Tema:</label></div></div>
          <div class="c80r"><div class="subcl"><input id="tituloT" type="text"></div></div>
        </div> <!--dTiTem-->
        
        <div id="dTemaRef" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Tema/s Referencia:</label></div></div>
          <div class="c80r"><div class="subcl"><textarea id="temaRef"></textarea></div></div>
        </div><!--dTemaRef-->
		
        <div id="dPaTem" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Página:</label></div></div>
          <div class="c80r"><div class="subcl"><input id="paginaT" type="text"></div></div>
        </div><!--dPaTem-->
       
        <div id="dRevTem" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Revista:</label></div></div>         
          <div class="c80r"><div class="subcl"><input id="revistaT" type="text"></div></div>       
        </div> <!--dRevTem-->
              
        <div id="dObTem" class="subcolumns">
          <div class="c20l"><div class="subcr"><label>Observaciones:</label></div></div>
          <div class="c80r"><div class="subcl"><textarea id="observacionesT"></textarea></div></div>    
        </div> <!--dObTem-->
       
        <div class="dBotones" id="botonTemario"></div>
	
	</div><!--esTemario-->	
	
</div><!--contenedor-->
	
</div> <!--main-->
<script>
window.onload = function(){		
	document.getElementById("mySidenav").style.width = "250px";
    document.getElementById("main").style.marginLeft = "250px";
	$('bMenu').style.display = "none";
	
	$('inv').onkeypress = soloNumeros;
	$('inv').onkeyup = salta;
	$('edicion').onkeypress = soloNumeros;
	$('aa').onkeypress = soloNumeros;
	$('paginas').onkeypress = soloNumeros;
	$('paginaT').onkeypress = soloNumeros;
	
	

}




function openNav() {
    document.getElementById("mySidenav").style.width = "250px";
    document.getElementById("main").style.marginLeft = "250px";
	$('bMenu').style.display = "none";
}

function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
    document.getElementById("main").style.marginLeft= "0";
	$('bMenu').style.display = "block";
}

</script>
</body>
</html>
