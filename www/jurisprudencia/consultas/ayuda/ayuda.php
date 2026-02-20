<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2" />
<title>Jurisprudencia</title>
<!-- (en) Add your meta data here -->
<!-- (de) Fuegen Sie hier ihre Meta-Daten ein -->
<link href="../css/layout_styling_content.css" rel="stylesheet" type="text/css"/>
<!--[if lte IE 7]>
<link href="css/patches/patch_styling_content.css" rel="stylesheet" type="text/css" />
<![endif]-->
</head>
<body>

<div class="page_margins">
  <div class="page">
    <div id="header">
      <div id="topnav">&nbsp;</div>
      <h1>Consultar Jurisprudencia | Ayuda</h1>
      <span>SERVICIO DE INFORMACI&Oacute;N JUR&Iacute;DICA</span></div>
    <!-- begin: main navigation #nav -->
    <div id="nav">
      <!-- skiplink anchor: navigation -->
      <a id="navigation" name="navigation"></a>
      <div class="hlist">
        <ul>         
            <li><a href="http://www.jus.mendoza.gov.ar" target="_self">P&aacute;g. Inicial </a></li>
            <li><a href="http://www.jus.mendoza.gov.ar/organismos/biblioteca/index.php">Biblioteca</a></li>
            <li><a href="http://www.jus.mendoza.gov.ar/guia/oficina.php?param_oficina=11470000">Inform&aacute;tica Documental</a></li>          
        </ul>
      </div>
    </div>
    <!-- end: main navigation -->
    <!-- begin: main content area #main -->
    <div id="main">
      <!-- begin: #col1 - first float column -->
      <div id="col1">
        <div id="col1_content" class="clearfix">
          <div class="info">
          <h2>&Iacute;ndice</h2>
          <ul>
    		<li><strong>INICIO</strong></li>  
			<ul>      
        		<li><a onclick="return changeIframeSrc('ifrm', this.href) " href="inicio.php#iniAncla">P&aacute;gina Inicial</a></li>
            	<li><a onclick="return changeIframeSrc('ifrm', this.href)" href="menui.php#menAncla">Men&uacute;</a></li>
			</ul>
			<li><strong>CONSULTA</strong></li>  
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
			<li><strong>RESULTADO</strong></li>  
			<ul>    
        		<li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="rpta.php#resAncla">Resultado</a></li>
            	<li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="rpta.php#falAncla">Fallo Completo</a></li>
            	<li><a onclick="return changeIframeSrc('ifrm', this.href)"  href="rpta.php#selAncla">Seleccionar</a></li>
			</ul>
		</ul>
	  </div>
    </div>
  </div>
  <!-- end: #col1 -->
  <!-- begin: #col3 static column -->
  <div id="col3">
    <div id="col3_content" class="clearfix">
    <!-- skiplink anchor: Content -->
      <a id="content" name="content"></a>
      <iframe id="ifrm" name="ifrm" src="inicio.php" scrolling="auto" width="99%" height="700" frameborder="1" style="background-color:#FFF;">
     [Su navegador no soporta iframes, no podrá ver el contenido de esta página.]
      </iframe>
      <div id="ie_clearing">&nbsp;</div>
      <!-- End: IE Column Clearing -->
    </div>
    <!-- end: #col3 -->
  </div>
  <!-- end: #main -->
  <!-- begin: #footer -->
  <div id="footer">Footer with copyright notice and status information<br />
Layout based on <a href="http://www.yaml.de/">YAML</a></div>
  <!-- end: #footer -->
</div>
</div>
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