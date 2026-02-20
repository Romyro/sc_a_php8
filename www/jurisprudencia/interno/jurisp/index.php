<?php
header("Location: https://wwwjuri.jus.mendoza.gov.ar/jur/interno/carga_sc/carga_sc.php"); exit; 
include("funciones/ip.php");
$ip = getRealIpAddr();
if($ip==""){header('Location: usuario.php'); exit; }
echo '<div>Ip: <span id="ip">'.$ip.'</span></div>';
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>MEN&Uacute; - CARGAR RESOLUCI&Oacute;N - JURISPRUDENCIA</title>
	<script type="text/javascript" src="funciones/ajax.js"></script>
	<script type="text/javascript" src="funciones/login.js"></script>
	<script type="text/javascript" src="funciones/cookies.js"></script>

<style type="text/css">
body{background-color:#6699CC;}
.buttonscontainer{width: 230px; float:left; }
.buttons a{color:#000000; background-color:#ACC8E3; padding:2px; padding-left:10px; display:block;
border-left:10px solid #66FFCC; font:12px Arial, sans-serif; font-weight:bold; text-decoration:none;
text-align:left; margin-top:1px; }
.buttons a:hover{border-left:10px solid #FFFF00; text-decoration:none; color:#000000; }
#loguin{background-color:#CCFFFF; margin-left:250px; }
input{border:solid 1px #000000;}
td{border:solid 1px #000000; background-color:#ACC8E3; color:#000000; font-family:verdana, sans-serif; 
font-size:10px; padding:10px; }
.lateral{width:100px; }
.contenido{width:300px; text-align:center; }
</style>

</head>
<body>
<div id="maincontainer">
	<div id="topsection" style="background-color:#6699CC; "></div><!--topsection-->	
		<div id="contentwrapper">
		<div id="contentcolumn">
		  <div class="innertube" >
				<div id="mmenu" class="buttonscontainer">
					<div class="buttons">
						<a href="datosIni.php">Jurisprudencia: Corte y C&aacute;maras</a>
						<a href="/jurisprudencia/interno/jurisp/JdosCiviles/falloDatos.php">Jurisprudencia: Juzgados Civiles</a>
						<a href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar2/" target="_blank">Consultar</a>
					</div>
				</div>
				
				<div id="loguin">
						<TABLE ALIGN="CENTER">
							<TR>
								<TD COLSPAN="2"><span class="top"><strong> >> Login de usuarios </strong></span></TD>
							</TR>
							<TR>
								<TD CLASS="lateral">
								<form id="form" action="index.php"> 
									<br/>
									<span><strong>Usuario</strong></span><br/> 									
									<span><input type="text" id="usuario"></span><br/>  									
									<span><strong>Password</strong></span><br/> 
									<span><input type="password" id="clave"></span><br/><br/>  
									<span><input type="button" value="Aceptar" onclick="validarUsuario();" class="boton" /></span><br/> 
								</form> 
								</TD>
								<TD CLASS="contenido"><span id="respuesta">&nbsp;</span></TD>
							</TR>
							<TR>
								<TD COLSPAN="2"><span class="pie">&nbsp;</span></TD>
							</TR>
						</TABLE>
				</div><!--loguin-->
		  </div><!--innertube-->
		</div><!--contentcolumn-->
	</div><!--contentwrapper-->
</div><!--maincontainer-->

<script type="text/javascript">
var estado = leerCookie();//alert(estado);
if(estado==false){
	$('loguin').style.visibility = "visible";
	$('mmenu').style.visibility = "hidden";
}else{
	$('loguin').style.visibility = "hidden";
	$('mmenu').style.visibility = "visible";
}
</script>
</body>
</html>

