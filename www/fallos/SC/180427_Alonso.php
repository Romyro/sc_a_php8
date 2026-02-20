<?php header ('Content-type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html>
<head>
<title>Alonso</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">

<script type="text/javascript">
function loadIframe(iframeName, url) {
    if ( window.frames[iframeName] ) {
        window.frames[iframeName].location = url;   
        return false;
    }
    return true;
}

// assign new url to iframe element's src property
function changeIframeSrc(id, url) {
    if (!document.getElementById) return;
    var el = document.getElementById(id);
    if (el && el.src) {
        el.src = url;
        return false;
    }
    return true;
}
</script>

<style>
*{box-sizing: border-box;  margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; }

body{width:98%; margin:0 auto;}

.header{background-color:#FFF; border-bottom:0px solid #DDDDDD;  }

.header h1{font-size:125%; display:block; padding:10px 20px; background-color:#023E68; color:#FFFFFF; }

.navbar{display:flex; background-color:#034f84; }
.navbar a {color:white; text-align:center; padding:10px 20px; text-decoration:none; font-weight:bold; font-size:87.5%; border-right:1px solid #FFFFFF; }
.navbar a:hover:not(.active){background-color:#FFFFFF; color:#ED7C0A; }
.navbar a.active{background-color:#FFFFFF; text-align:left; color:#000000; }

.caratula{padding:25px 20px 20px 20px; text-align:left; color:#000; font-weight:bold; font-size:87.5%; border-top:1px solid #034f84; border-bottom:2px solid silver }
iframe{width:100%;   }
/* Column container */

/* Footer */
.footer {
  
}


/* Responsive layout - when the screen is less than 700px wide, make the two columns stack on top of each other instead of next to each other */
@media screen and (max-width: 700px) {
   .navbar {   
    flex-direction: column;
  }
}
</style>
</head>
<body>

   

<!-- Header -->
<div class="header">
  <h1>SUPREMA CORTE DE JUSTICIA -  SALA PRIMERA - MENDOZA </h1>
</div>

<!-- Navigation Bar -->
<div class="navbar">
  <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6078709590" target="frm" onClick="return changeIframeSrc('frm', this.href)">Sentencia: 27/04/2018</a>
  <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6099930053" target="frm" onClick="return changeIframeSrc('frm', this.href)">Auto - Aclaratoria: 08/05/2018</a>
  <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6139387245" target="frm" onClick="return changeIframeSrc('frm', this.href)">Auto - 28/05/2018</a>
</div>

<div class="caratula">ALONSO ESTEBAN EN J°250.672/13-02064176-7 (010302-52518) ALONSO ESTEBAN C/ MARIO GOLDSTEIN SACI Y OTROS P/ DAÑOS Y PERJUICIOS P/ DAÑOS Y PERJUICIOS P/ REC.EXT.DE INCONSTIT-CASACIÓN</div>		

 <iframe src="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6078709590" id="frm" name="frm"></iframe>

  
  
  


<!-- Footer -->
<div class="footer">
 
</div>

<script type="text/javascript">
/**********************************
  Free code from dyn-web.com 
***********************************/

function dw_getWindowDims() {
    var doc = document, w = window;
    var docEl = (doc.compatMode && doc.compatMode === 'CSS1Compat')? doc.documentElement: doc.body;
    
    var width = docEl.clientWidth;
    var height = docEl.clientHeight;
    
    // mobile zoomed in?
    if ( w.innerWidth && width > w.innerWidth ) {
        width = w.innerWidth;
        height = w.innerHeight;
    }
    
    return {width: width, height: height};
}

// arguments: iframe id, height  (e.g., .5 for height="50%")
function setIframeHeight(id, h) {
    var ifrm = document.getElementById(id);
    if (ifrm) {
        var winHt = dw_getWindowDims().height;
        ifrm.style.height = Math.round( h * winHt ) + "px";
       // ifrm.style.marginTop = Math.round( ( winHt - parseInt(ifrm.style.height) )/2 ) + "px";
    }
}

// for sizing and positioning the iframe in the window
// pass iframe id and height (e.g., .5 for height="50%")
window.onload = function() { setIframeHeight('frm', .75); }
window.onresize = function() { setIframeHeight('frm', .75); }

</script>
<script language="javascript" type="text/javascript">
// When the user scrolls down 20px from the top of the document, show the button
/*window.onscroll = function() {scrollFunction()};

function scrollFunction() {
    if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("myBtn").style.display = "block";
    } else {
        document.getElementById("myBtn").style.display = "none";
    }
}

// When the user clicks on the button, scroll to the top of the document
function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
}*/
</script>
</body>
</html>
