<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2" />
<title>Jurisprudencia</title>
<link href="twoColLiqLtHdr.css" rel="stylesheet" type="text/css" /><!--[if IE]>
<style type="text/css"> 
/* coloque las reparaciones de css para todas las versiones de IE en este comentario condicional */
.twoColLiqLtHdr #sidebar1 { padding-top: 30px; }
.twoColLiqLtHdr #mainContent { zoom: 1; padding-top: 15px; }
/* la propiedad zoom propia que se indica más arriba proporciona a IE el hasLayout que necesita para evitar diversos errores */
</style>
<![endif]-->

</head>

<body class="twoColLiqLtHdr">

<div id="container"> 
  <div id="header">
    <h1>JURISPRUDENCIA</h1>
  <!-- end #header --></div>
  <div id="sidebar1">
    <h3>&Iacute;ndice</h3>
    <ul>
    	<li>Inicio</li>
        <ul>
        	<li><a onclick="return changeIframeSrc('ifrm', this.href) " href="inicio.php#iniAncla">P&aacute;gina Inicial</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)" href="menui.php#menAncla">Men&uacute;</a></li>
            
        </ul>
        <li>Consulta</li>
        <ul>
        	<li><a onclick="return changeIframeSrc('ifrm', this.href)" href="tesauro.php#tesAncla" >Tesauro</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)" href="libre.php#libAncla">Libre</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="libre.php#matAncla">Materia</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="libre.php#triAncla">Tribunal</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="expediente.php#numAncla">N&uacute;mero</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="expediente.php#parAncla">Partes</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="expediente.php#preAncla">Preopinante</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="fecha.php#fecAncla">Fecha</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="fecha.php#ubiAncla">Ubicaci&oacute;n</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="fecha.php#norAncla">Normativa</a></li>
            
        </ul>
        <li>Respuesta</li>
        <ul>
        	<li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="rpta.php#resAncla">Resultado</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="rpta.php#falAncla">Fallo Completo</a></li>
            <li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="rpta.php#selAncla">Seleccionar</a></li>
        
        </ul>
    </ul>
    
  <!-- end #sidebar1 --></div>
  <div id="mainContent">
   <iframe id="ifrm" name="ifrm" src="inicio.php" scrolling="auto" 
     width="99%" height="500" frameborder="0" style="background-color:#FFF;">
     [Su navegador no soporta iframes, no podrá ver el contenido de esta página.]
    </iframe>

    
  </div><!-- end #mainContent -->
	<!-- Este elemento de eliminación siempre debe ir inmediatamente después del div #mainContent para forzar al div #container a que contenga todos los elementos flotantes hijos --><br class="clearfloat" />
<!--  <div id="footer">
    <p>Pie</p></div>-->
<!-- end #container --></div>

</body>
</html>

<script>

function changeIframeSrc(id, url) {
    var el = document.getElementById(id);
    if (el && el.src) {
        el.src = url;
        return false;
    }
    return true;
}


</script>