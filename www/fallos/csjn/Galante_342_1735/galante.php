<?php header ('Content-type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8"> 
<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="../../../fuentes/awesome/css/all.css"  rel="stylesheet">

<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; box-sizing:border-box; }
body{width:100%; margin:0px auto;  }
::before, ::after {box-sizing:inherit;}

#top{background-color:#023e68; color:#FFFFFF; padding:5px 20px 3px 20px; }
#top h1{font-size:20px; padding:7px 5px; }
#top p{font-size:15px; padding:5px 5px; line-height:normal !important; }

#top p span a{color:#FFFFFF; }
#top p span a:hover{font-weight:bold; }


#navbar{overflow:hidden; background-color:#34495E; color: #f1f1f1;  }

#navbar a{float:left; display:block; color:#f2f2f2; text-align:center; text-decoration:none; padding: 5px 25px 5px 25px !important;
font-size: 15px; font-weight: normal; font-family: "Font Awesome 5 Free", Arial, Helvetica, sans-serif;  }

#navbar a:hover{background-color:#ddd; color:black; }

#navbar a.active{background-color:#4CAF50; color:white; }

.fra{margin:1px 25px 0 25px;}

iframe{width:100%; }

#pie{padding:5px 30px; color:#FFFFFF; background-color:#333333; text-align:right; }

</style>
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
<title>Galante, Adrián</title></head>

<body id="esBody">


<div id="top">
	<h1>CORTE SUPREMA DE JUSTICIA DE LA NACI&Oacute;N ARGENTINA</h1>
  <p>17/10/2019 - G. 324. L. RHE - Fallos: 342:1735<br>
    GALANTE, ADRIÁN PABLO C/ ARTE GRÁFICO EDITORIAL ARGENTINO S.A. Y OTROS S/ DAÑOS Y PERJUICIOS    <span style="text-align:right; display:block; font-size:13px; ">Info. descargada el 19/08/2020 de la <a href="http://sjconsulta.csjn.gov.ar/sjconsulta/fallos/consulta.html" title="Corte Suprema de Justicia de la Nación" target="_blank">CSJN</a></span></p>
</div><!--top-->	

<div id="navbar">
	<a title="Fallo" href="http://www2.jus.mendoza.gov.ar/fallos/csjn/Galante_342_1735/fallo.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">Fallo C.S.J.N.</a>
	<a title="Dictamen" href="http://www2.jus.mendoza.gov.ar/fallos/csjn/Galante_342_1735/mpf.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">Dictamen MPF</a>
	<a title="Sumario" href="http://www2.jus.mendoza.gov.ar/fallos/csjn/Galante_342_1735/sumarios.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">Sumarios</a>
	<a title="Rese" href="http://www2.jus.mendoza.gov.ar/fallos/csjn/Galante_342_1735/res.pdf" target="frm" onClick="return changeIframeSrc('frm', this.href)">Reseña</a>
</div>

<div class="fra">
	<iframe src="http://www2.jus.mendoza.gov.ar/fallos/csjn/Galante_342_1735/fallo.pdf" id="frm" name="frm"></iframe>
</div>
<div id="pie">pie</div>
<script language="javascript">

var v = tamVentana();
var a = document.getElementById('top').offsetHeight;
var b = document.getElementById('pie').offsetHeight;
var c =  v[1] - (a + b + 20); // alert(c);
document.getElementById('frm').style.height = c + "px";

//alert(v[1]);
//var c =

function tamVentana() {
  var tam = [0, 0];
  if (typeof window.innerWidth != 'undefined')
  {
    tam = [window.innerWidth,window.innerHeight];
  }
  else if (typeof document.documentElement != 'undefined'
      && typeof document.documentElement.clientWidth !=
      'undefined' && document.documentElement.clientWidth != 0)
  {
    tam = [
        document.documentElement.clientWidth,
        document.documentElement.clientHeight
    ];
  }
  else   {
    tam = [
        document.getElementsByTagName('body')[0].clientWidth,
        document.getElementsByTagName('body')[0].clientHeight
    ];
  }
  return tam;
}

</script>

</body>
</html>