<?php
header("Content-Type: text/html;charset=utf-8");
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8">
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/busqueda.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/pie.js"></script>
	
	<link href="css/estilos.css" rel="stylesheet" type="text/css" >
	<link href="css/grilla.css" rel="stylesheet" type="text/css" >
	<title>DOCTRINA | CONSULTA</title>
</head>
<body> 
<div id="contenedor">
	<div id="top">
		<div class="subcolumns">
			<div class="c20l">
				<img alt="Escudo Mendoza" src="/biblioteca/boletines2/images/escudo.gif">
		    </div>
			<div class="c80r"><div id="letralogo"><span id="bib">BIBLIOTECA MART&Iacute;N ZAPATA</span><br><span id="pod">PODER JUDICIAL DE MENDOZA</span></div>
				
				<div id="menuh" style=" "><ul id="navlist"><li><a href="http://www.jus.mendoza.gov.ar">Ir a P&aacute;gina Principal</a></li><li><a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php">Jurisprudencia</a></li><li><a href="/biblioteca/boletines2/index.php">Biblioteca</a></li><li style="clear:both; "> </li></ul></div><!--menuh-->
			
			</div><!--class="c80r"-->
		</div><!--subcolumns-->		
	</div><!--top-->
	
<a name="navigation"></a>		

<div id="content">	
	<div id="sonDatos">
		<div class="subcolumns">
			<div class="c20l"><div class="subcr">Buscar Por:</div></div><!--c20l-->
			<div class="c80r"><div class="subcl">
				<select name="sBusqueda" id="sBusqueda" onChange="cbiaBusqueda()">
					<option value="todo">Autor, T&iacute;tulo, Tema</option>
					<option value="sala">Autor, T&iacute;tulo, Tema - Sala</option>
					<option value="bibli">Autor, T&iacute;tulo, Tema - Biblioteca</option>
					<option value="autor">Autor</option>
					<option value="titulo">T&iacute;tulo</option>
					<option value="tema">Tema</option>		
					<option value="inventario">Inventario</option>
					<option value="ubicacion">Ubicaci&oacute;n</option>
				</select>
			</div></div><!--c80r-->
		</div><!--subcolumns-->
		<!--dato-->
		<div class="subcolumns">
			<div class="c20l"><div class="subcr">Dato a Buscar:</div></div><!--c20l-->
			<div class="c80r"><div class="subcl"><input type="text" id="dato"></div></div>
		</div><!--subcolumns-->          
		<!--ano--> 	 
		<div class="subcolumns" id="divAno">
			<div class="c20l"><div class="subcr">Desde:</div></div>
			<div class="c80r"><div class="subcl" id="ano"></div></div>
		</div><!--subcolumns-->      
		<!--busquedas anteriores-->
		<div class="subcolumns" id="divSusBus">
			<div class="c20l"><div class="subcr">Sus B&uacute;quedas:</div></div><!--c20l-->
			<div class="c80r"><div class="subcl" id="busHechas">
				<div id="listaBus" ></div></div>
			</div><!--c80r-->
		</div><!--subcolumns--> 
		<div class="subcolumnsB" >              
			<input type="button" id="botBus" value="Buscar" class="boton" onClick="validar()">
			<input type="button" id="botLimp" value="Limpiar" class="boton" onClick="limpiar()">
		 </div><!--subcolumnsB-->        
	</div><!--sonDatos-->             
	   
	<div id="esRespuesta">
		<div id="esListado"></div>                      
    </div>
		
	<div id="esEspera" class="verde" >&nbsp;</div>
</div><!--content-->
			
<div id="pie">		
	<div class="columnas">
        <div class="c33l"><div class="into">
			<span class="cTit">Poder Judicial de Mendoza</span>
			<a target="_blank" title="Organigrama" href="http://www2.jus.mendoza.gov.ar/informacion/organigrama/index.htm">Organigrama</a><span class="sep">|</span>
			<a target="_blank" title="Gu&iacute;a" href="http://www2.jus.mendoza.gov.ar/guia/busqueda.php">Gu&iacute;a Judicial</a><span class="sep">|</span>
			<a target="_blank" title="Notificaciones Electr&oacute;nicas" href="https://notificaciones.jus.mendoza.gov.ar/user/login">Notificaciones Electr&oacute;nicas</a><span class="sep">|</span>
			<a target="_blank" title="Registro de Juicios Universales" href="http://www2.jus.mendoza.gov.ar/registros/rju/index.php">Juicios Universales</a><span class="sep">|</span>
			<a target="_blank" title="Registro de Deudores Alimentarios Morosos" href="http://www2.jus.mendoza.gov.ar/rda/consultas/index.php">Deudores Alimentarios Morosos</a><span class="sep">|</span>
			<a target="_blank" title="Registro &Uacute;nico de Adopci&oacute;n" href="http://www2.jus.mendoza.gov.ar/organismos/registro_adopcion/index.htm">Registro &Uacute;nico de Adopci&oacute;n</a><span class="sep">|</span>
			<a target="_blank" title="Direcci&oacute;n de Registros P&uacute;blicos" href="http://www2.jus.mendoza.gov.ar/registros/drp/">Registros P&uacute;blicos</a><span class="sep">|</span>
			<a target="_blank" title="Sistema de Listas" href="http://www2.jus.mendoza.gov.ar/listas/proveidos/ingreso.php?donde=listas.php">Sistema de Listas</a><span class="sep">|</span>
			<a target="_blank" title="Movimiento Exptes." href="http://www2.jus.mendoza.gov.ar/siccom/expedientes/index.php">Movimiento de Expedientes</a><span class="sep">|</span>
			<a target="_blank" title="Jurisprudencia" href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php">Jurisprudencia</a><span class="sep">|</span>
			<a target="_blank" title="Doctrina" href="http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php">Doctrina</a><span class="sep">|</span>
			<a target="_blank" title="Fallos Judiciales" href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/index.htm">Fallos Judiciales</a><span class="sep">|</span>
			<a target="_blank" title="Digesto Administrativo" href="http://www2.jus.mendoza.gov.ar/documental/jurisprudencia/consultas/digesto/index.php">Digesto Administrativo</a><span class="sep">|</span>
			<a target="_blank" title="Novedades" href="http://www2.jus.mendoza.gov.ar/novedades/novedades.php">Novedades</a><span class="sep">|</span>
			<a target="_blank" title="Ministerio P&uacute;blico" href="http://www2.jus.mendoza.gov.ar/organismos/ministerio_publico/redis/principal.htm">Ministerio P&uacute;blico</a><span class="sep">|</span><a target="_blank" title="Direcci&oacute;n de Administraci&oacute;n" href="http://www2.jus.mendoza.gov.ar/dadministracion/rf/consultas/">Administraci&oacute;n</a><span class="sep">|</span><a target="_blank" title="Prensa" href="http://prensa.jus.mendoza.gov.ar/">Prensa</a><span class="sep">|</span></div><!--class="into"-->
		</div><!-- class="c33l"-->
		
		<div class="c34l"><div class="into"><a target="_blank" title="Centro de Capacitaci&oacute;n Dr. Manuel A. S&aacute;ez" href="http://www2.jus.mendoza.gov.ar/organismos/centro_capacitacion/index.php">Centro de Capacitaci&oacute;n Dr. Manuel A. S&aacute;ez</a><span class="sep">|</span>
		<a target="_blank" title="Direcci&oacute;n de Informatica" href="http://www2.jus.mendoza.gov.ar/informatica/">Direcci&oacute;n de Inform&aacute;tica</a><span class="sep">|</span>
		<a target="_blank" title="Aula Virtual" href="http://www2.jus.mendoza.gov.ar/aulavirtual/index.php">Aula Virtual</a><span class="sep">|</span>
		<br>&nbsp;<br>
		<span class="cTit">Links de Inter&eacute;s</span>
		<a target="_blank" title="Gobierno de Mendoza" href="http://www.mendoza.gov.ar">Gobierno de Mendoza</a><span class="sep">|</span>
		<a target="_blank" title="Honorable C&aacute;mara de Senadores" href="http://www.legislaturamendoza.gov.ar/">H. C&aacute;mara de Senadores</a><span class="sep">|</span>
		<a target="_blank" title="H. C&aacute;mara de Diputados" href="http://www.hcdmza.gov.ar/">H. C&aacute;mara de Diputados</a><span class="sep">|</span>
		<a target="_blank" title="Bolet&iacute;n Oficial" href="http://www.gobernac.mendoza.gov.ar/boletin/">Bolet&iacute;n Oficial</a><span class="sep">|</span>
		<a target="_blank" title="Tribunet" href="http://tribunet.com.ar">Tribunet</a><span class="sep">|</span>
		<br>&nbsp;<br>
		</div><!--class="into"-->
		</div><!--class="c34l"-->
		
        <div class="c33r"><div class="into">
			<ul>				
				<li id="lot"><a target="_blank" href="/biblioteca/boletines2/varios/leyorganica.pdf">Ley Org&aacute;nica de Tribunales</a></li>
				<li id="rpj"><a target="_blank" href="/biblioteca/boletines2/varios/reglamento.pdf">Reglamento del Poder Judicial</a></li>
				<li id="paginicio"><a onclick="this.style.behavior='url(#default#homepage)';this.setHomePage('http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php');" href="http://www2.jus.mendoza.gov.ar">Hacer p&aacute;gina de inicio</a></li>
				<li id="favoritos"><a href="#" onclick="favoritos()" title="Guardar en favoritos">Guardar en favoritos</a></li>
				<li id="mail"><a href="mailto:bibliotecai@jus.mendoza.gov.ar">Enviar correo</a></li>			
			</ul>		
			</div><!--class="into"-->	
		</div>
    </div><!--class="columnas"-->
	
	<div id="mas">Desarrollo, Dise&ntilde;o y Programaci&oacute;n: Ing. Amira Eluani</div>
</div> <!--pie--> 	
    
</div><!--contenedor-->

<script language="javascript" type="text/javascript">
<!--
window.onload = function(){	
	$('dato').onkeypress = salto; 
	$('sBusqueda').value = "todo";
	ano();
	esPie();
	$('dato').focus();
}

busAntes(); //cookies.js
function salto(event){
	var evento = window.event || event;
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;	
	if(tecla==13){validar(); }
	else{return true; }
}

function cbiaBusqueda(){
	var campo = $('sBusqueda').value;
	campo = campo.toLowerCase();
	if(campo=="inventario" || campo=="ubicacion"){$('divAno').style.display = "none"; }
	else{$('divAno').style.display = "block"; }
	$('dato').focus();	
	return;	
}

-->
</script>
                            


</body>
</html>

