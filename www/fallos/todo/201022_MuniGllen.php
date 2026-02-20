<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="../../fuentes/minionpro/minion.css" rel="stylesheet">

<title>Provincia ART</title>

<style>

:root {
  background:#e1e1e1;
}

*{box-sizing:border-box; margin:0; padding:0; font-family:Arial, Helvetica, sans-serif}

body{width:98%; margin:0 auto; padding:0 50px; background-color:#FFFFFF; }

#top{background-image:url(../images/logo51x70.png); background-position:20px 5px; background-repeat:no-repeat; border:hidden; padding:10px 0 17px 80px; /*background-color:#FFFFFF; */font-family:'Minion Pro'; border-top:5px solid #5480b9; }
#top h1{color:#000000; display:inline; border-bottom:3px solid #e1e6f0; font-size:1.5em !important; font-family:inherit; }
#top h2{color:#1B60AD; font-size:1em !important; font-weight:bold; margin-top:1px; font-family:inherit; }

#menuh{background-color:#34495E; overflow: hidden;}
#menuh a{float:left; display:block; color:#FFFFFF; text-align:center; padding:8px 10px; text-decoration:none; font-size:14px; border-right:1px solid #ddd }
#menuh a:hover, .active {background-color:#118ADE; }

#caratula{padding:5px 0 0 0; /*text-align:left; color:#000; font-weight:bold; line-height:120%; background-color:#FFFFFF; border-bottom:2px solid #DDDDDD; font-size:15px;*/ }

#cuerpo{padding:0x; }

h1{font-size:2em; font-weight:bold;  /*margin:.67em 0;*/ }
h2{font-size:1.5em; font-weight:bold; /*margin:.75em 0 */}
h3{font-size:1.17em; font-weight:bold; /*margin:.83em 0*/ }
h4{font-size:1em; font-weight:bold;/*margin:1.12em; 0*/ }
h5{font-size:.83em; font-weight:bold; /*margin:1.5em 0*/ }
h6{font-size:.75em; font-weight:bold;/* margin:1.67em 0 */}


#ifrm{ margin:0 auto; padding:0; width:100%; border:1px solid #d0d0d0; }

#pie{margin:0;  }
#pie p{font-size:12px; text-align:right; padding:3px 20px; line-height:100%; background-color:#3e3e3e; color:#CCCCCC;  }
#pie p a{color:inherit; text-decoration:none; }
#pie p a:hover{color:#FFFFFF; }

@media screen and (max-width: 600px) {
	body{width:100%; padding:0 5px; }
	#top{background-image:none; border-top:0px solid #5480b9; padding:5px; background-position:0;}
	#top h1, #top h2{font-size:.75em !important;}
	#menuh a{float:none; padding:5px 10px; text-align:left; font-size:11px; font-weight:normal; }
	#menuh a.active {font-size:12px; font-weight:bold;  }
}
</style>
</head>

<body>

	<div id="top">
		<h1>PODER JUDICIAL MENDOZA</h1>
		<h2>BIBLIOTECA &quot;MART&Iacute;N ZAPATA&quot;</h2>
	</div><!--top-->
	

	<div id="menuh">
		<a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7869851579" id="SC" target="ifrm" onClick="setIframeSrc('ifrm', this.href, this.id); return false" class="active">22/10/2020 - Suprema Corte Sala Primera</a>
        
  		<a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7293196001" id="CC" target="ifrm" onClick="setIframeSrc('ifrm', this.href, this.id); return false">29/10/2019 - Cuarta C&aacute;mara en lo Civil</a>
        
        <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7293196001" id="JCa" target="ifrm" onClick="setIframeSrc('ifrm', this.href, this.id); return false">29/10/2018 - Primer Trib. Gest. Asoc. Auto</a>
        
        <a href="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=6339521654" id="JCs" target="ifrm" onClick="setIframeSrc('ifrm', this.href, this.id); return false">13/09/2018 - Primer Trib. Gest. Asoc. Sentencia</a>
	</div><!--menuh-->
	
	<div id="caratula"></div>	

	<div id="cuerpo">
			<iframe id="ifrm" src="http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7869851579">Your browser does not support iframes.</iframe>
	</div><!--cuerpo-->
	
	
	
	<div id="pie"><p>Biblioteca  Mart&iacute;n Zapata - Inform&aacute;tica Documental<br>Desarrollo y Programaci&oacute;n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->



</div><!-- contenedor -->

<script>



function $(element) {
	var element = document.getElementById(element);
 	return element;
}


function setIframeSrc(id, url, origen) {
    document.getElementById(id).src = url;
	
	var A = $('menuh').getElementsByTagName("A");
	for(var i=0; i < A.length; i++){
		if(A[i].className){A[i].classList.remove(A[i].className); }
	}//for
	$(origen).classList.add("active");
}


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
window.onload = function() { setIframeHeight('ifrm', .8); }
window.onresize = function() { setIframeHeight('ifrm', .8); }

</script>
</body>
</html>
