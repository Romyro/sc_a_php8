<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
    <script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/login.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	
    <link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	
</head>
<body>
<div id="cuerpo">
	<div id="header">HEADER</div>
	<div id="contenedor">
		<div id="izquierda">
        	<div id="menu"></div>            
		</div><!--izquieda-->
		
		<div id="derecha">
			
			<div id="loguin">
				<table align="CENTER" width="50%">
                    <tr>
                        <td colspan="2"><span class="top"><strong> >> Login de usuarios </strong></span></td>
                    </tr>
                    <tr>
                        <td class="lateral">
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
            
		</div><!--derecha-->
	</div><!--contenedor-->

	<div id="footer">
		FOOTER
	</div>

</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">
estado = leerCookie();
//alert(estado);
if(estado==true){
	document.getElementById('loguin').style.visibility='hidden';
	document.getElementById('menu').style.visibility='visible';
	armarMenu();	
}else{
	document.getElementById('loguin').style.visibility='visible';
	//document.getElementById('menu').style.visibility='hidden';
}

</script>

