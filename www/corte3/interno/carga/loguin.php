<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<!--<meta http-equiv="Window-target" content="_blank" >-->
	<LINK REV="made" href="mailto:aeluani@jus.mendoza.gov.ar">
	<META NAME="keywords" CONTENT="Jurisprudencia Suprema Corte Justicia Mendoza Webmaster Ingeniera Amira Eluani">
	<META NAME="description" CONTENT="Jurisprudencia de la Suprema Corte de Justicia de Mendoza. Webmaster Ing. Amira Eluani">
	<META NAME="author" CONTENT="Ingeniera Amira Eluani">
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
    <script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/login.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
    
	<!--<link rel="stylesheet" href="css/estilo.css" type="text/css" />-->
    
</head>
<body>
	<div id="container">
		
		<div id="main">
			<div id="loguin">
                <table align="CENTER" width="50%">
                    <tr>
                        <td colspan="2"><span class="top"><strong> >> Login de usuarios </strong></span></td>
                    </tr>
                    <tr>
                        <td class="lateral">
						<form method="get" ></form>
                            <form name="form" action="carga.php" id="form" target="_self"> 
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
                                </span><br/> 
                            </form>
                        </td>
                        <td class="contenido"><span id="respuesta" name="respuesta">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td colspan="2"><span class="pie">&nbsp;</span></td>
                    </tr>
				</table>
                
                
			</div><!--loguin-->
            
		</div><!--main-->
	</div><!--container-->

	



</body>
</html>

