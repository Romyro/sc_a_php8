<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<title>MEN&Uacute; - CARGAR RESOLUCI&Oacute;N - JURISPRUDENCIA</title>
	<link rel="stylesheet" type="text/css" href="../css/estilo.css" media="screen" />	
	<script type="text/javascript" src="funciones/ajax.js"></script>
	<script type="text/javascript" src="funciones/login.js"></script>
	<script type="text/javascript" src="funciones/cookies.js"></script>

<style type="text/css">
body{background-color:#6699CC}
.buttonscontainer{
width: 230px;
float:left;
}

.buttons a{color: #000000;
background-color: #ACC8E3;
padding: 2px;
padding-left: 10px;
display: block;
border-left: 10px solid #66FFCC;
font: 12px Arial, sans-serif;
font-weight: bold;
text-decoration: none;
text-align: left;
margin-top: 1px;
}

.buttons a:hover{border-left: 10px solid #FFFF00;
text-decoration: none;
color: #000000;}

#loguin{
/*float:right;*/
background-color:#CCFFFF;
margin-left:250px;
}


input{border:solid 1px #000000;}

td{
border:solid 1px #000000;
background-color:#ACC8E3;
color:#000000;
font-family:verdana, sans-serif; 
font-size: 10px; 
padding: 10px;
}

.lateral{width: 100px;}

.contenido{
width: 300px;
text-align: center;
}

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
						<a href="falloNuevo.php?bd=SC">Suprema Corte</a>
						<a href="falloNuevo.php?bd=CCI">C&aacute;maras Civiles</a>
						<a href="falloNuevo.php?bd=CCR">C&aacute;maras Penales</a>						
						<a href="falloNuevo.php?bd=TPM">Tibunales Penales de Menores </a>
						<a href="falloNuevo.php?bd=LAB">C&aacute;maras En Lo Laboral </a>						
						<a href="falloDatos.php">Juzgados En Lo Civil </a>
						<a href="falloNuevo.php?bd=JCO">Juzgados En Lo Correccional </a>
					</div>
				</div>
				
				<div id="loguin">
						<TABLE ALIGN="CENTER">
							<TR>
								<TD COLSPAN="2"><span class="top"><strong> >> Login de usuarios </strong></span></TD>
							</TR>
							<TR>
								<TD CLASS="lateral">
								<form name="form" id="form"> 
									<br/>
									<span><strong>Usuario</strong></span>
									<br/> 
									<span><input type="text" name="usuario" id="usuario"></span> 
									<br/> 
									<span><strong>Password</strong></span> 
									<br/> 
									<span><input type="password" name="clave" id="clave"></span> 
									<br/> 
									<br/> 
                                    <span>
                                    <input type="button" value="Aceptar" onclick="validarUsuario();" class="boton" />
                                    </span>									<br/> 
								</form> 
								</TD>
								<TD CLASS="contenido"><span id="respuesta" name="respuesta">&nbsp;</span></TD>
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
</body>
</html>

<script type="text/javascript">
<!--
//--MAXIMIZAR NAVEGADOR
window.resizeTo(screen.availWidth, screen.availHeight);
window.moveTo(0,0); 
//-

var estado = leerCookie();//alert(estado);
if(estado==false){
	document.getElementById('loguin').style.visibility = "visible";
	document.getElementById('mmenu').style.visibility = "hidden";
	//document.f1.action="loguin.php";
	//document.f1.submit();
}else{
	document.getElementById('loguin').style.visibility = "hidden";
	document.getElementById('mmenu').style.visibility = "visible";
}



</script>

