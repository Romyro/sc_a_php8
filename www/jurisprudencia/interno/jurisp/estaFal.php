<?php //exit;
include("funciones/ip.php");
$ip = getRealIpAddr();
if($ip==""){
	header('Location: usuario.php');
	exit;
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html;  charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>FALLO: CARGA - MODIFICACI&Oacute;N</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumarios.js"></script>
	
<style>
#parcheOrigen{background-color:inherit; color:#FF0000; text-align:left; }
#parcheOrigen:hover{background-color:#ece9d8; text-align:left; text-decoration:none; cursor:auto; }
</style>    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">FALLO: CARGA - MODIFICACI&Oacute;N
		<span style="text-align:right; display:block; margin-right:10px; "><a style="color:#FFFFFF; font-size:14px; " href="http://wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar2/" target="_blank">Consultar</a></span>
	</div>
	<div id="contenedor">
		<form action="" method="get" id="f1">
			<input type="hidden" id="accionF" name="accionF"  />
			<input type="hidden" id="accionS" name="accionS" />
			<input type="hidden" id="fallo" name="fallo" />		
			<input type="hidden" id="sTribunal" readonly="" name="sTribunal" />		
			<input type="hidden" id="permiso" readonly="" name="permiso" />	
		</form><!--f1-->
       
        <ul class="menu1" id="menu1">
            <li><a href="#" onclick="irModi()" ><b>Modificar Fallo</b></a></li>
            <li><a href="#" onclick="borraFal()" ><b>Eliminar Fallo</b></a></li>
            <li><a href="#" onclick="cancela()" ><b>Volver al Inicio</b></a></li>
        </ul>
		
		<div id="espere" style="display:none; "><span style="color:#CC0000; font-weight:bold;">ESPERE.....</span></div>
		<div id="esFallo" class="capa" >...Cargando Fallo</div>
		
        <div id="elframe" class="capa" style="display:none;">
        	<iframe frameborder="0" src="" id="ifrm" name="ifrm" scrolling="auto" width="100%">
           	 Su navegador no soporta iframes.
            </iframe>
        </div><!--iframe-->

        
        
		<div id="botoneraS">			
          <input type="button" id="bNeoSum" value="Cargar Nuevo Sumario" onclick="cargaSum()" class="boton3" />			
          <!--<input name="bEnlSum" type="button" id="bEnlSum" value="Enlazar Sumario Existente" onclick="enlazaSum()" class="boton3" />-->
		  		
	    </div><!--botoneraS-->
		
		<div id="cantSumarios" >...Cargando</div>	
		
		<div id="sonSumarios" >...Cargando</div>
		
	</div><!--contenedor-->
	
	<!--<div id="footer">- Inform&aacute;tica Documental -	</div>-->

</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">

window.onload = function(){	
	if($('expediente') ){$('expediente').onkeypress = soloNumeros; }
}	
	
	
var estado = leerCookie();
//alert(estado);
if(estado==false){
//	document.f1.action="../index.php";
//	document.f1.submit();
}else{
	var accionF = '<?php echo $_GET["accionF"]; ?>';  //alert(accionF);
	$('accionF').value = "buscarFS";	
	$('accionS').value = "cargarS";
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	$('fallo').value = fallo;	
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	$('sTribunal').value = sTribunal;	
	var permiso = '<?php echo $_GET["permiso"]; ?>';
	$('permiso').value = permiso;	
	buscaF(); //fallos.js
}

function cargaSum(){
	$('accionS').value = "cargarS";
	$('f1').action="datosSum.php";
	$('f1').submit();
}

function enlazaSum(){
	$('f1').action="enlaceSum.php";
	$('f1').submit();
}

function irModi(){
	$('f1').action="modificaFal.php";
	$('f1').submit();
}

function cancela(){
	$('f1').action="datosIni.php";
	$('f1').submit();		
}

function grabResolu(){
	$('f1').action="cargaTex.php";
	$('f1').submit();	
}



</script>
