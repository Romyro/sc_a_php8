<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../../css/grilla.css" rel="stylesheet">
    <link href="../../css/csjn.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<script src="../../funciones/csjn.js"></script>

	<title>Estado Nacional</title>
</head>

<body id="esBody">
	
    <div id="mySidenav" class="sidenav">
        
        <span id="abrir" onclick="openNav()"><i class="fa-solid fa-square-caret-right"></i></span>	
        <span id="cerrar" onclick="closeNav()"><i class="fa-solid fa-square-caret-left"></i></span>  
        
        <div id="contenido">    
            <div class="row">
                <div class="c100"><img src="../../images/logo_inverso.png"  alt="Biblioteca"></div>
            </div>
            <div class="row">
                <div class="c100 csjn">Corte Suprema de Justicia de la Nación</div>
            </div>
            <div class="row"><div class="c100 datos fallos">Fallos: 337:1408</div></div>
            <div class="row">
                <div class="c100 datos mas">
                    Estado Nacional - Ministerio de Planificación Federal Inversión Pública y Servicios c/ Aseguradora de Créditos y Garantias S.A. y otro s/ Proceso de Conocimiento
                </div>
            </div>        
            <div class="row"><div class="c100 datos mas">11/12/2014 - E. 258. XLVI. RHE</div></div>
            <div class="row">
                <div class="c100 datos mas">Info. descargada el 
                	
                    04/08/2022 de 
                    
                    <a href="http://sjconsulta.csjn.gov.ar/sjconsulta/fallos/consulta.html" 
                    title="Corte Suprema de Justicia de la Nación" target="_blank">CSJN</a>
                </div>
            </div> 
           
            <div id="menu" class="menu">
        
                <a title="Fallo" href="fallo.pdf" target="frm" 
                	onClick="return changeIframeSrc('frm', this.href)">Fallo C.S.J.N.</a>
        
                <a title="Sumario" href="sumarios.pdf" 
                	target="frm" onClick="return changeIframeSrc('frm', this.href)">Sumarios</a>
        
                <a title="Dictamen MPF" href="dictamen.pdf" 
                	target="frm" onClick="return changeIframeSrc('frm', this.href)">Dictamen MPF</a>
        
            </div><!--id="menu"-->
            
        </div><!--id="contenido"-->
        
    </div><!-- id="mySidenav" -->
    
    <div id="main">
      <div class="fra"><iframe src="fallo.pdf" id="frm" name="frm"></iframe></div>
    </div>
</body>
</html> 
