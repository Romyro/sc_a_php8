<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<?php
//echo $_SERVER['SERVER_NAME'];
$Ip = "";
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
  	
	//return $ip; 
	
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
}

$Ip=getRealIpAddr(); //echo $Ip; exit;

?>



<script language="javascript" type="text/javascript">
<!--
/*function abrir(){
	var webs = new Array();
	webs[0]= "http://www.ijeditores.com.ar/index.php?login_auto=1&pHash=607149d775b00c4a66062187c5cad0c3";
	webs[1] = "http://www.abeledoperrotonline2.com/maf/app/authentication/signon?sp=pjm-2";
	webs[2] = "http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1";
	
	var ventanas = ["IJ","Abeledo","LaLey"];
	
	for(var i=0; i<webs.length; i++) {
		ventana = ventanas[i];
		var web = webs[i];
		ventana = window.open(web,'');
	}
} 
//abrir();
*/
-->
</script>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
	<meta http-equiv= "pragma" content="no-cache" >
	<meta name="robots" content="all" >
	<link rel="stylesheet" href="css/estilo.css" type="text/css" media="all" >
	<!--<link rel="stylesheet" href="css/especiales.css" type="text/css" media="all" >-->
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	
	<script language="javascript" type="text/javascript" src="funciones/jquery-1.3.2.min.js" ></script>
	<script language="javascript" type="text/javascript" src="funciones/jquery.easyAccordion.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/utility.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>	
<title>PODER JUDICIAL DE MENDOZA | BIBLIOTECA</title>
<!--http://css.maxdesign.com.au/floatutorial/tutorial0815.htm-->

</head>
<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-8179730-3']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>
<body>
<div id="contenedor">
<a id="arriba" name="arriba"></a>

<div id="top">
	<div class="subcolumns" style="background-image:url(/biblioteca/boletines2/images/lineas.gif); background-color:transparent; ">
		<div id="escudo" class="c26l" style="margin:0; padding:0; text-align:center; "><img src="/biblioteca/boletines2/images/escudo.gif" alt="Escudo Mendoza"></div>
		<div id="letras" class="c74r">
			<div id="letralogo"><span id="bib">BIBLIOTECA MART&Iacute;N ZAPATA</span><br ><span id="pod">PODER JUDICIAL DE MENDOZA</span></div>
			<div id="menuh"><span style="color:#FFFFFF; "></span></div><!--menuh-->
		</div>
	</div><!--class="subcolumns"-->	
</div><!--top-->


<div id="izquierda">		
	<div id="menuV">	
		<ul id="menu"><li class='submenu'><a href='#' onclick='muestra("biblios")'>BIBLIOTECAS</a></li>
            <li class='submenu'><a href='#' onclick='muestra("servicios")'>SERVICIOS</a></li>
			<?php
			if($Ip!=""){
				$aux = '<li class="submenu">';
				$aux.= '<a href="#" ';
				$aux.= 'onclick="muestra(\'enlaces\')">ENLACES</a></li>';
				echo $aux;
			}
			?>			
			<!--<li class='submenu'><a href='#' onclick='muestra("enlaces")'>ENLACES</a></li>-->
            <li class='submenu'><a href='#' onclick='muestra("historia")'>RESE&Ntilde;A HIST&Oacute;RICA</a></li>
			<li class='submenu'><a href='#' onclick='muestra("neocodigo")'>NUEVO C&Oacute;D. CIVIL</a></li>
			<li class="submenu"><a href='http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php' target="_blank">DOCTRINA</a></li>
			<!--<li class="submenu"><a href="#" onclick='ver("e")'>BOL. ESPECIALES</a></li>-->
			
			<?php 
			if($Ip!=""){
			
				$aux = '<li class="submenu">';
				$aux.= '<a href="#" ';
				$aux.= 'onclick="ver(\'d\')">BOLETINES DIARIOS</a>';
				$aux.= '<ul id="diario"><li class="submenu"><a href=".">Cargando...</a></li></ul>';				
				echo $aux;
			}
			?>				
			
			<!--<li class="submenu"><a href="#" onclick='ver("d")'>BOLETINES DIARIOS</a>
				<ul id="diario"><li class="submenu"><a href=".">Cargando...</a></li></ul>
			</li>        -->    
		</ul><!--menu-->			
	</div><!--menuV-->
</div><!--izquierda-->

<div id="derecha">	
	<div id="esEspecial" style="display:none; " >
		<div class="especial">
			<div id="accordion-2">
				<dl>
					<dt>A&ntilde;o 2009</dt><dd id="aa2009"></dd>					
					<dt>A&ntilde;o 2010</dt><dd id="aa2010"></dd>
					<dt>A&ntilde;o 2011</dt><dd id="aa2011"></dd>		
					<dt>A&ntilde;o 2012</dt><dd id="aa2012"></dd>							
					<dt class="active">A&ntilde;o 2014</dt><dd id="aa2014"></dd>							
				</dl>
			</div>
		</div>
	</div><!--esEspecial-->
			
	<div id="esBoletin">
		<div id="esDia"><span id="esDiaLeyenda">Cargando...</span><span id="esDiaNumero"></span></div>		
		<div id="esListadoD"></div><!--esListadoD-->
	</div><!--esBoletin-->
	
	<div id="biblios" style="display:none; ">
		<div class="titulos">BIBLIOTECAS <!--DEL PODER JUDICIAL DE MENDOZA--></div>
		<ul><li><span class="circuns">PRIMERA CIRCUNSCRIPCION JUDICIAL</span>
				<ul><li><span class="nom">BIBLIOTECA CENTRAL &quot;MART&Iacute;N ZAPATA&quot;</span>
						<div class="der"><a href="mailto:biblioteca@jus.mendoza.gov.ar">biblioteca@jus.mendoza.gov.ar</a></div>
						<ul><li>Directora: Dra. SUSANA CARNIELLO
								<div class="der"><a href="mailto:scarniello@jus.mendoza.gov.ar">scarniello@jus.mendoza.gov.ar</a></div></li>
							<li>España 480, Planta Baja, 5500, Mendoza.</li>
							<li>Tel.: (0261) 4493583/3584</li>
							<li>Horarios: 7:30 a 13:00 hs. y 14:45 a 20:15 hs.</li>						
						</ul><br>
					</li><!--BIBLIOTECA CENTRAL-->					
					<li><span class="nom">EDIFICIO II</span>
						<ul><li>Responsable: Srta. MAR&Iacute;A TERESA ABBATE
								<div class="der"><a href="mailto:mabbate@jus.mendoza.gov.ar">mabbate@jus.mendoza.gov.ar</a></div></li>
							<li>San Mart&iacute;n 322, 5º piso, 5500, Mendoza. </li>
							<li>Tel.: (0261) 4411536</li>
							<li>Horario: 7:30 a 13:00 hs.</li>
						</ul>
					</li><!--EDIFICIO II-->
				</ul><br>
			</li>
			<li><span class="circuns">SEGUNDA CIRCUNSCRIPCI&Oacute;N JUDICIAL</span>
				<ul><li><span class="nom">BIBLIOTECA &quot;MANUEL A S&Aacute;EZ&quot;</span>
						<div class="der">
							<!--<a href="mailto:bibmasaez@uolsinectis.com.ar">bibmasaez@uolsinectis.com.ar</a>-->
						</div>
						<ul><li>Responsable: Srta. MAR&Iacute;A GRACIELA BERTI</li>
							<li>Las Heras 256,Casa Departamental, 5600, San Rafael, Mendoza </li>
							<li>Tel.: (0260) 4449153</li>
						</ul>
					</li>
				</ul><br>
			</li>
			<li><span class="circuns">TERCERA CIRCUNSCRIPCI&Oacute;N JUDICIAL</span>
				<ul><li><span class="nom">BIBLIOTECA &quot;HORACIO MIRI&quot; </span>
						<div class="der"><a href="mailto:bibhmiri@jus.mendoza.gov.ar">bibhmiri@jus.mendoza.gov.ar</a></div><ul>
							<!--<li>Responsable: Sr. WALTER MIRANDA</li>
							<li>Avda. Espa&ntilde;a 29, Planta Baja, 5570, San Mart&iacute;n, Mendoza </li>	
							<li>Tel.: (0263) 4439520</li><li>Horario: 7:30 a 13:00 hs.</li>--></ul></li></ul><br></li>
							
							<li><span class="circuns">CUARTA CIRCUNSCRIPCI&Oacute;N JUDICIAL</span><ul><li>
							
							<span class="nom">BIBLIOTECA &quot;MARCOS M. BARRERA&quot; </span><div class="der"><a href="mailto:bibliotecaty@jus.mendoza.gov.ar">bibliotecaty@jus.mendoza.gov.ar</a></div><ul><li>San Mart&iacute;n 1900, Centro C&iacute;vico Dr. Carlos Ponce, 5560, Tunuy&aacute;n, Mendoza. </li><li>Tel.: (02622) 424100</li><li>Horario: 7:30 a 13:00 hs.</li></ul></li>
				</ul>
			</li>
		</ul>
	</div><!--biblios-->	
	
	<div id="servicios" style="display:none; "><div class="titulos">SERVICIOS</div>	
		<ul><li>Consultas y asesoramiento en sala.</li><li>Consultas telef&oacute;nicas. </li>
			<li>Consulta online de base documental: doctrina y jurisprudencia.</li>
			<li>Pr&eacute;stamos a magistrados y funcionarios en despacho y a domicilio. </li>
			<li>Pr&eacute;stamos a abogados, estudiantes y p&uacute;blico en general en sala. </li>			
		</ul></div><!--servicios-->
		
	<div id="enlaces" style="display:none; "><div class="titulos">ENLACES</div>	
		<ul>
			<li><a href="http://www.ijeditores.com.ar/index.php?login_auto=1&pHash=607149d775b00c4a66062187c5cad0c3" title="IJ Editores" target="_blank">IJ Editores</a> &nbsp;-&nbsp; <span class="aclaracion">Acceso directo sin usuario ni clave</span></li>
			
			<!--
			<li><a href="
https://informacionlegal.com.ar/maf/app/authentication/signon?sp=PJMZA-1
" title="La Ley" target="_blank">Informaci&oacute;n Legal - La Ley</a> &nbsp;-&nbsp; <span class="aclaracion">Acceso directo sin usuario ni clave</span></li>	
			

			<li><a href="http://www.checkpoint.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1" title="Checkpoint" target="_blank">Informaci&oacute;n Legal - Checkpoint</a> &nbsp;-&nbsp; <span class="aclaracion">Acceso directo sin usuario ni clave</span></li>
			
			<li><a href="http://ar.microjuris.com/home.jsp" title="Microjuris" target="_blank">Microjuris</a> &nbsp;-&nbsp; <span class="aclaracion">Solicitar usuario y contraseña a: <a href="mailto:biblioteca@jus.mendoza.gov.ar">biblioteca</a></span>	
			
			<li><a href="http://www.rubinzalonline.com.ar" title="Rubinzal" target="_blank">Rubinzal Online</a> &nbsp;-&nbsp; <span class="aclaracion">Acceso directo sin usuario ni clave</span></li>
		-->	
		</ul>	
		<!--
		<iframe id="abeledo" src="http://www.abeledoperrotonline2.com/maf/app/authentication/signon?sp=pjm-2" width="100%" height="1px" style="display:none; "  ></iframe>	
		<iframe id="la_ley" src="http://www.laleyonline.com.ar/maf/app/authentication/signon?sp=PJMZA-1" width="100%" height="1px" style="display:none; " ></iframe>
		<iframe id="ijeditores" src="http://www.ijeditores.com.ar/index.php?login_auto=1&pHash=607149d775b00c4a66062187c5cad0c3" width="100%" height="1px" style="display:none; "  ></iframe>	
		-->
	</div><!--enlaces-->
	
	<div id="historia" style="display:none; "><div class="titulos">RESE&Ntilde;A HIST&Oacute;RICA </div>
		<p>La Suprema Corte de Justicia, por Acordada n&ordm; 13.332 del 8 de abril de 1936 organiz&oacute; la Biblioteca de Tribunales y, el 28 de septiembre de 1942, por Acordada n&ordm; 4175 se puso al alcance de jueces, funcionarios y p&uacute;blico en general, centraliz&aacute;ndola en la 1ra. circunscripci&oacute;n con el nombre de &quot;MART&Iacute;N ZAPATA&quot;. Cuenta con aproximadamente 12.000 ejemplares entre doctrina, jurisprudencia y legislaci&oacute;n. Las Bibliotecas del Poder Judicial de Mendoza son especializadas en ciencias jur&iacute;dicas y sociales, siendo la Biblioteca &quot;MART&Iacute;N ZAPATA&quot; uno de los centros de informaci&oacute;n m&aacute;s importantes del interior del pa&iacute;s, no solo por la cantidad de vol&uacute;menes que posee, sino tambi&eacute;n por los servicios que brinda. </p></div><!--historia-->
		
	<div id="neocodigo" style="display:none; ">
		<div class="leyenda">NUEVO C&Oacute;DIGO CIVIL Y COMERCIAL</div>
		<iframe width="100%" height="500px" src="/biblioteca/boletines2/neocodigo_02.php" frameborder="0"></iframe></div><!--neocodigo-->
		

	
</div><!--derecha-->

<!--
<iframe name="ifrm" id="ifrm" src="" frameborder="1" >Your browser doesn't support iframes.</iframe>
-->


<div id="footer" >	
	
	
	
	<div id="sonLinksPie" class="subcolumns coolsubcol">
        <div class="c33l"><div class="subcl">
			<ul><li class="titulo">Poder Judicial de Mendoza</li>
			  <li><a href="http://www2.jus.mendoza.gov.ar/informacion/organigrama/index.htm" title="Organigrama" target="_blank">Organigrama</a>&nbsp;|&nbsp;
			  	<a href="http://www2.jus.mendoza.gov.ar/guia/busqueda.php" title="Gu&iacute;a" target="_blank">Gu&iacute;a Judicial</a>&nbsp;|&nbsp;
				<a href="https://notificaciones.jus.mendoza.gov.ar/user/login" title="Notificaciones Electr&oacute;nicas" target="_blank">Notificaciones Electr&oacute;nicas.</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/registros/rju/index.php" title="Registro de Juicios Universales" target="_blank">Juicios Universales</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/rda/consultas/index.php" title="Registro de Deudores Alimentarios Morosos" target="_blank">Deudores Alimentarios Morosos</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/organismos/registro_adopcion/index.htm" title="Registro &Uacute;nico de Adopci&oacute;n" target="_blank">Registro &Uacute;nico de Adopci&oacute;n</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/registros/drp/" title="Direcci&oacute;n de Registros P&uacute;blicos" target="_blank">Registros P&uacute;blicos</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/ingreso.php?donde=listas.php" title="Sistema de Listas" target="_blank">Sistema de Listas</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/siccom/expedientes/index.php" title="Movimiento Exptes." target="_blank">Movimiento de Expedientes</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php" title="Jurisprudencia" target="_blank">Jurisprudencia</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/biblioteca/doctrina/buscar/busqueda.php" title="Doctrina" target="_blank">Doctrina</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/organismos/fallos_judiciales/index.htm" title="Fallos Judiciales" target="_blank">Fallos Judiciales</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/documental/jurisprudencia/consultas/digesto/index.php" title="Digesto Administrativo" target="_blank">Digesto Administrativo</a>&nbsp;|&nbsp;
				<a href="http://www2.jus.mendoza.gov.ar/novedades/novedades.php" title="Novedades" target="_blank">Novedades</a>&nbsp;|&nbsp;</li>
			</ul>		
		</div></div>
        <div class="c33l"><div class="subcl">
			<ul><li><a href="http://www2.jus.mendoza.gov.ar/organismos/ministerio_publico/redis/principal.htm" title="Ministerio P&uacute;blico" target="_blank">Ministerio P&uacute;blico</a>&nbsp;|&nbsp;<a href="http://www2.jus.mendoza.gov.ar/dadministracion/rf/consultas/" title="Direcci&oacute;n de Administraci&oacute;n" target="_blank">Administraci&oacute;n</a>&nbsp;|&nbsp;<a href="http://www2.jus.mendoza.gov.ar/organismos/centro_capacitacion/index.php" title="Centro de Capacitaci&oacute;n Dr. Manuel A. S&aacute;ez" target="_blank">Centro de Capacitaci&oacute;n Dr. Manuel A. S&aacute;ez</a>&nbsp;|&nbsp;<a href="http://www2.jus.mendoza.gov.ar/informatica/" title="Direcci&oacute;n de Inform&acute;tica" target="_blank">Direcci&oacute;n de Inform&aacute;tica</a>&nbsp;|&nbsp;<a href="http://www2.jus.mendoza.gov.ar/aulavirtual/index.php" title="Aula Virtual" target="_blank">Aula Virtual</a>&nbsp;|&nbsp;<a href="http://prensa.jus.mendoza.gov.ar/" title="Prensa" target="_blank">Prensa</a>&nbsp;|&nbsp;</li>
			<li class="titulo">Links de Inter&eacute;s</li>
			<li><a href="http://www.mendoza.gov.ar" title="Gobierno de Mendoza" target="_blank">Gobierno de Mendoza</a>&nbsp;|&nbsp;<a href="http://www.legislaturamendoza.gov.ar/" title="Honorable C&aacute;mara de Senadores" target="_blank">H. C&aacute;mara de Senadores</a>&nbsp;|&nbsp;<a href="http://www.hcdmza.gov.ar/" title="H. C&aacute;mara de Diputados" target="_blank">H. C&aacute;mara de Diputados</a>&nbsp;|&nbsp;<a href="http://www.gobernac.mendoza.gov.ar/boletin/" title="Bolet&iacute;n Oficial" target="_blank">Bolet&iacute;n Oficial</a>&nbsp;|&nbsp;<a href="http://tribunet.com.ar" title="Tribunet" target="_blank">Tribunet</a>&nbsp;|&nbsp;</li><li><a href="">Corte Interamericana de Derechos Humanos</a>&nbsp;|&nbsp;</li>			
			</ul>
		</div></div>
        <div class="c33r"><div class="subcr">		
			<ul>
				<!--<li id="lsc"><a href="/biblioteca/listados/2012/sc_02.php" target="_blank">S.C.J. - Feb. 2012</a></li>
				<li id="lcc"><a href="/biblioteca/listados/2012/cc_02.php" target="_blank">C&aacute;m. Civiles - Feb. 2012</a></li>-->
				<li id="lot"><a href="/biblioteca/boletines2/varios/leyorganica.pdf" target="_blank">Ley Org&aacute;nica de Tribunales</a></li>
				<li id="rpj"><a href="/biblioteca/boletines2/varios/reglamento.pdf" target="_blank">Reglamento del Poder Judicial</a></li>
				<li id="paginicio"><a href="http://www2.jus.mendoza.gov.ar" onclick="this.style.behavior='url(#default#homepage)';this.setHomePage('http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php');" >Hacer p&aacute;gina de inicio</a></li>
				<li id="favoritos"><a title="Guardar en favoritos" onClick="favoritos()" href="#">Guardar en favoritos</a></li>
				<li id="mail"><a href="mailto:bibliotecai@jus.mendoza.gov.ar">Enviar correo</a></li>			
			</ul>		
		</div></div>
    </div><!--id="sonLinksPie"-->
	
	<div id="mas"><p>Desarrollo, Dise&ntilde;o y Programaci&oacute;n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div><!--mas-->
</div><!--footer-->
</div><!--contenedor-->

<script type="text/javascript" language="javascript">


window.onload=function(){
	var Ip = '<? echo $Ip; ?>'; //alert(Ip);
	//var Ip = "";
	armaMenuH();
	esconder();		
	
	if(Ip!=""){
		document.getElementById('esBoletin').style.display = "block";
		disponibles();
		ver("e");
	}	
}

var ff="";
ff = '<? echo $_GET[ff]; ?>';//fecha


function esconder(){
	document.getElementById('esEspecial').style.display = "none";
	document.getElementById('esBoletin').style.display = "none";
	document.getElementById('biblios').style.display = "none";
	document.getElementById('servicios').style.display = "none";
	document.getElementById('enlaces').style.display = "none";
	document.getElementById('historia').style.display = "none";
	document.getElementById('neocodigo').style.display = "none";
	//document.getElementById('ifrm').style.display = "none";
}

function muestra(obj){
	borraBol();
	esconder();
	$('#'+obj).show("fast");
	return;
}

function borraBol(){	
	document.getElementById('esDiaLeyenda').innerHTML = "";
	document.getElementById('esDiaNumero').innerHTML = "";
}

function ver(o){
	esconder();
	if(o=="d"){disponibles();}	
	if(o=="e"){	
		var nodo = document.getElementById("diario");
		borraHijos(nodo);
		var esp = document.getElementById('esEspecial'); 
		esp.style.display = "inline";
		//listaEsp();
	}
}

function disponibles(){	
//Función que devuelve el menú de la izquierda o sea los días disponibles y muestra, 
//si lo hay, el último boletín visualizable
	var parametros = "funcion=disponibles&Ip=";
	abortarAjax();
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/diario.php?funcion=disponibles";	
		ajax.onreadystatechange=eDisponibles;			
		ajax.open("GET",url,true);		
		ajax.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}

function eDisponibles(){
	if(ajax.readyState==4){		
		if(ajax.status==200){			
			resp = ajax.responseText;		
			re = resp.replace(/\n/g, "");
			re = re.split("@@");
			var boletines = re[0]; 
			var ultimo = re[1]; 
			if(boletines==""){
				ultimo = "";
				boletines = "NO EXISTEN BOLETINES DISPONIBLES";
				document.getElementById('esDiaLeyenda').innerHTML = "";
				document.getElementById('esDiaNumero').innerHTML = "";
			}else{
				document.getElementById('esDiaLeyenda').innerHTML = "BOLET&Iacute;N DEL: ";									
			}
			document.getElementById("diario").innerHTML = boletines;				//alert(ultimo); return;
			if(ff!=""){verDiario(ff); }//cuando se accede desde el correo
			else{if(ultimo!=""){verDiario(ultimo); } }
		}
	}
}

function verDiario(fecha){//Función que devuelve doctrina y jurisprudencia, según día=fecha
	esconder();
	$('#esBoletin').show("fast");
	document.getElementById('esDiaLeyenda').innerHTML = "BOLET&Iacute;N DEL: ";					
	document.getElementById('esDiaNumero').innerHTML = "";
	var ff = fecha;
	ff = String(ff);
	fecha = String(fecha);
	var dd = ff.substr(6); //alert("dd: "+dd);				
	var aa = ff.substr(0,4); //alert("aa: "+aa);				
	var mm = ff.substr(4,4);				
	mm = mm.substr(0,2); //alert("mm: "+mm);
	document.getElementById('esDiaNumero').innerHTML = dd+"/"+mm+"/"+aa; 		
	var listadoD = document.getElementById('esListadoD');
	borraHijos(listadoD);	
	var parametros = "funcion=verDiario";	
	parametros+="&fecha="+encodeURIComponent(fecha); //alert("parametros: " + parametros);return;
	abortarAjax();
	ajax = crearInstancia();   
    if(ajax){
		ajax.abort();
		var url = "/biblioteca/interno/boletines2/funciones/diario.php";
		ajax.open("POST",url,true); 
	    ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
            	var resp = ajax.responseText; //alert(resp); return;
				var r = resp.split("@@");
				var cant = r[0];				
				if(cant > 0){
					document.getElementById('esListadoD').innerHTML = r[1]; //alert("hola");
				}else{document.getElementById('esListadoD').innerHTML = "<br>&nbsp;&nbsp;&nbsp;NO EXISTEN COINCIDENCIAS<br>&nbsp;<br>"; }
			}//(ajax.readyState==4 && ajax.status==200)
        }//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
    }else{alert("No se pudo crear la instancia");}  	
}

	
function listaEsp(){
	var w2014 = new Array("neocivil/neoccivil.php#Citas al Nuevo C&oacute;digo Civil, Noviembre"); 
	var w2012 = new Array("cc4/jurisp_abril.php#Fallos Destacados 2&deg; C&aacute;m Civil, Abril#Fallos Destacados","cc4/jurisp_mayo.php#Fallos Destacados 2&deg; C&aacute;m Civil, Mayo#Fallos Destacados");
	var w2011 = new Array("mujeres_0908/mujeres.php#Protecci&oacute;n Integral a las Mujeres#Protecci&oacute;n Integral a las Mujeres","estres_2707/estres.php#Estr&eacute;s en el &Aacute;mbito Laboral#Estr&eacute;s en el &Aacute;mbito Laboral","violencia_1706/violencia.php#Violencia Familiar#Violencia Familiar","domesticas_0806/domesticas.php#Empleados Servicio Dom&eacute;stico#Empleados Servicio Dom&eacute;stico","bioetica_0906/bioetica.php#Salud, Derecho y Bio&eacute;tica III#Salud, Derecho y Bio&eacute;tica III","bioetica_2305/bioetica.php#Salud, Derecho y Bio&eacute;tica II#Salud, Derecho y Bio&eacute;tica II","bioetica_2704/bioetica.php#Salud, Derecho y Bio&eacute;tica I#Salud, Derecho y Bio&eacute;tica I","/adopcion_0305/adopcion.php#Adopci&oacute;n#Adopci&oacute;n");
	var w2010 = new Array("laboral_0209/laboral.php#Modificaci&oacute;n L.C.T.#Modificaci&oacute;n L.C.T.","familia_2308/familia.php#Familia#Familia","sociedades_2306/sociedades.php#Sociedades y Concursos#Sociedades y Concursos","mediacion_1006/mediacion.php#Mediaci&oacute;n y Obligaci&oacute;n#Mediaci&oacute;n y Obligaci&oacute;n","defensa_1503/def_consumidor.php#Defensa del Consumidor#Defensa del Consumidor","menores_1103/menores.php#Menores#Menores","concursos_0203/concursos.php#Concursos#Concursos","penal_2402/penal.php#Penal II#Penal II","penal_0502/penal.php#Penal I#Penal I","laboral_1503/laboral.php#Laboral II#Laboral II","laboral_0103/laboral.php#Laboral I#Laboral I");
	var w2009 = new Array("laboral_0111/laboral.php#Laboral#Laboral");
	var aaa = new Array("2014","2012","2011","2010","2009"); // aaa=años de los boletines cargados
	var aaaa = new Array(w2014,w2012,w2011,w2010,w2009);		
	//var www = "http://www2.jus.mendoza.gov.ar/b/boletines/especiales";
	var www = "/biblioteca/boletines2/especiales";
	var lis = ""; 
	var l_aaa = aaa.length;
	var esId = "";
	for(j=0;j<l_aaa;j++){
		var aa = aaa[j]; //alert(aa); //años en orden decreciente
		esId = 'aa' + aa;
		var rutainicial = www + "/" + aa; //alert(rutainicial); //esta ruta incluye hasta el año
		var vector = aaaa[j] // tomo c/u de los vectores que componen aaaa
		var l_v = vector.length; //alert(l_v);
		var lis = ""; 		
		for(i=0;i<l_v;i++){// recorrer array vector			
			var e = vector[i]; //elementos del vector con forma 'directorio#texto#titulo' del link
			var v_e = e.split("#"); // vectorizar e; 
			var d = v_e[0]; //alert("directorio: " +d ); //directorio de ubicación del link 
			var rutafinal = rutainicial + "/" + d; 
			var tx = v_e[1]; tx+= " - " + aa; //texto del link
			var ti = v_e[2]; //título del link
			// Armar links			
			lis+= '<li>' + '<a href="';
			lis+= rutafinal + '" ';
			lis+= 'onclick="return loadIframe(\'ifrm\',' + '\''+ rutafinal + '\')"';			
			lis+= '>' + tx + "</a></li>";
		}//(i=0;i<l_v;i++)		
		document.getElementById(esId).innerHTML = '<ul>'+lis+'</ul>';
	}//(j=0;j<l_aaa;j++)	
	return;	
}

// dom0 frames referencing 
function loadIframe(iframeName, url) {		
	document.getElementById('ifrm').style.display = "block";
	var aifrm = document.getElementById('ifrm').offsetTop; //alert(aifrm);
	aifrm = aifrm - 30;
	scroll(100,aifrm);
    if( window.frames[iframeName] ) {
        window.frames[iframeName].location = url;   
        return false;
    }		
    return true;
}

function favoritos(){
	var url = document.URL;
	var title = document.title;
	if(window.sidebar){window.sidebar.addPanel(title, url, ""); }// firefox
	else if(window.opera && window.print){ 
		var elem = document.createElement('a');
		elem.setAttribute('href',url);
		elem.setAttribute('title',title);
		elem.setAttribute('rel','sidebar');
		elem.click();
	}// opera
	else if(document.all){window.external.AddFavorite(url, title); }// ie
}

function agregar(url,title){
  //var url = document.URL;
	//var title = document.title;
	if(window.sidebar){window.sidebar.addPanel(title, url, ""); }// firefox
	else if(window.opera && window.print){ 
		var elem = document.createElement('a');
		elem.setAttribute('href',url);
		elem.setAttribute('title',title);
		//elem.setAttribute('rel','sidebar');
		elem.setAttribute('target','_blank');
		elem.click();
	}// opera
	else if(document.all){window.external.AddFavorite(url, title); }// ie
}

</script>
</body>
</html>
