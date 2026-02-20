<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Sombras</title>
</head>

<body>
<p><a href="https://css-tricks.com/almanac/properties/b/box-shadow/">https://css-tricks.com/almanac/properties/b/box-shadow/</a>  
</p>
<p>&nbsp;</p>
<h3>box-shadow</h3><br>
<p><a href="https://webappdesign.es/6-propiedades-css3-deberias-conocer/" title="https://webappdesign.es/6-propiedades-css3-deberias-conocer/" target="_blank">https://webappdesign.es/6-propiedades-css3-deberias-conocer/</a></p>
<p>Soportada por pr&aacute;cticamente <a href="https://caniuse.com/#search=box-shadow" target="_blank">todos los navegadores</a>, aplica una sombra al elemento sobre el que se establece esta propiedad.</p>
<p>box-shadow: [eje-x] [eje-y] [radio] [color];</p>
<p>Recibe cuatro par&aacute;metros que determinan la sombra:</p>
<ul>
  <p>Posici&oacute;n en el eje X</p>
  <p>Posici&oacute;n en el eje Y</p>
  <p>Radio de la sombra</p>
  <p>Color</p>
</ul>
<p>Un ejemplo podr&iacute;a ser:<br>
<b>box-shadow: 2px 2px 15px #252525;</b><br>
Que aplicado a una imagen dar&iacute;a el siguiente resultado:</p>
<div style="box-shadow:2px 2px 15px #252525; height:100px; width:200px; "></div>


<p>Otro Ejemplo:  box-shadow: 14px 14px 16px #67C3E6, -4px -4px 6px #FEF9BF;</p>
<div style="box-shadow:14px 14px 16px #67C3E6, -4px -4px 6px #FEF9BF; height:100px; width:200px; "></div>

<div style="background-color:#67C3E6; height:20px; width:100px; text-align:center; float:left; margin:30px; "> #67C3E6 </div>

<div style="background-color:#FEF9BF; height:20px; width:100px; text-align:center; float:left; margin:30px; "> #FEF9BF </div>

<p style="clear:left; ">&nbsp;</p>

<hr>

<h2>Elementos del atributo box-shadow</h2>
<p><a href="https://www.arsys.es/blog/programacion/diseno-web/sombras-box-shadow-css3/" target="_blank">https://www.arsys.es/blog/programacion/diseno-web/sombras-box-shadow-css3/</a></p>
<p>Este requiere varios valores para determinar las propiedades de la sombra, &nbsp;difuminado, color y separaci&oacute;n de la sombra y la propia caja.</p>
<div style="margin:20px 150px; height:100px; width:300px; text-align:center; box-shadow: 5px -9px 3px #666"><p>box-shadow: 5px -9px 3px #666;</p></div>

<div style="margin:20px 150px; height:100px; width:300px; text-align:center; box-shadow: 5px 9px 3px #666"><p>box-shadow: 5px 9px 3px #666;</p></div>

<div style="margin:20px 150px; height:100px; width:300px; text-align:center; box-shadow: -5px 9px 3px #666"><p>box-shadow: -5px 9px 3px #666;</p></div>

<p>Analicemos los valores por orden de aparici&oacute;n:</p>
<ol>
  <p><strong>Desplazamiento horizontal de la sombra</strong> (<strong>5px</strong>). Desplazar&aacute; la sombra 5 p&iacute;xeles a la derecha. Si queremos desplazarla a la izquierda, deberemos darle un valor negativo a este atributo.</p>
  <p><strong>Desplazamiento vertical de la sombra</strong> (<strong>-9x</strong>). Desplazar&aacute; 9 p&iacute;xeles la sombra hacia arriba del elemento que la produce. En caso de que el valor sea positivo, el desplazamiento de la sombra ser&aacute; hacia abajo.</p>
  <p><strong>Difuminado</strong> (<strong>3px</strong>).El difuminado de la sombra nos lo da el tercer valor. Si pusi&eacute;ramos un cero, &eacute;sta aparecer&iacute;a totalmente n&iacute;tida. En el ejemplo, el difuminado tendr&iacute;a 3 p&iacute;xeles de anchura.</p>
  <p><strong>Color.</strong>&nbsp;Para finalizar, el &uacute;ltimo atributo es el que nos indicar&aacute; el color que tendr&aacute; la sombra. Generalmente, las sombras tienen un color negro o gris&aacute;ceo, aunque podremos poner el color que consideremos oportuno. En el ejemplo, hemos optado por un color gris, #666.</p>
</ol>
<h2>Compatibilidad con&nbsp;diferentes navegadores</h2>
<p>Los &uacute;ltimas versiones de los navegadores ya tienen implementadas las funcionalidades de <em>box-shadow</em>, pero si utilizas versiones antiguas o simplemente quieres darle compatibilidad a cualquier versi&oacute;n, tendr&aacute;s una ligera variaci&oacute;n a la hora de escribirlos.</p>

<p>En navegadores basados en Mozilla (Firefox), para que el atributo <em>box-shadow</em> sea interpretado correctamente tendr&iacute;amos que escribir&nbsp;<em>-moz-box-shadow. </em>Por ejemplo:</p>

<div style="margin:20px 150px; height:100px; width:400px; padding:30px; text-align:left; box-shadow:1px 2px 0px #085; -moz-box-shadow: 1px 2px 0px #085; ">
<pre>box-shadow:1px 2px 0px #085;</pre>
<pre>-moz-box-shadow: 1px 2px 0px #085;</pre>
</div>
<p>Para navegadores basados en WebKit, como Safari o Google Chrome, tendr&iacute;amos que escribir el atributo&nbsp;<em>-webkit-box-shadow</em>. Por ejemplo:</p>

<div style="margin:20px 150px; height:100px; width:400px; padding:30px; text-align:left; box-shadow:3px 5px 1px #fc9; -moz-box-shadow: 3px 5px 1px #fc9; -webkit-box-shadow: 3px 5px 1px #fc9;">
<pre>box-shadow:3px 5px 1px #fc9;</pre>
<pre>-moz-box-shadow: 3px 5px 1px #fc9;</pre>
<pre>-webkit-box-shadow: 3px 5px 1px #fc9;</pre>
</div>
<p>Aparte de estos dos, y para que tenga toda la compatibilidad, deber&iacute;amos de escribir el propio atributo <em>box-shadow</em>.</p>
<h2>Algunos ejemplos de sombras con CSS3</h2>
<p>A continuaci&oacute;n, os mostramos algunos ejemplos con su correspondiente compatibilidad para navegadores Mozilla o WebKit.</p>

  <p><strong>Sobre un fondo gris, la sombra se desplaza en 4 p&iacute;xeles a la derecha y otros tantos hacia abajo</strong>. En esta ocasi&oacute;n no hay ning&uacute;n tipo de difuminado (0).
  </p>
  
  <div style="margin:20px 150px; height:200px; width:400px; padding:30px; background-color:#eee; box-shadow:4px 4px 0 #333; webkit-box-shadow: 4px 4px 0 #333; -moz-box-shadow: 4px 4px 0 #333;" >
        <pre>#boxshadow{
 background-color: #eee;
 width: 400px;
 padding:30px;
 box-shadow: 4px 4px 0 #333;
 -webkit-box-shadow: 4px 4px 0 #333;
 -moz-box-shadow: 4px 4px 0 #333;
 }</pre>  
  </div>

  <p><strong>Disminuimos la sombra respecto al anterior</strong>, en el que tambi&eacute;n se desplaza hacia abajo y a la derecha. Adem&aacute;s, la hemos difuminado con 3 p&iacute;xeles y le hemos puesto un color rojo.  </p>
  
  <div style="margin:20px 150px; height:200px; width:400px; padding:30px; background-color:#7b7b7b; color: #fff; box-shadow:3px 3px 3px #ff0000; webkit-box-shadow:3px 3px 3px #ff0000; -moz-box-shadow:3px 3px 3px #ff0000;" >
    <pre>#lightShadow{
 width: 400px;
 padding: 30px;
 background-color: #7b7b7b;
 color: #fff;
 box-shadow: 3px 3px 3px #ff0000;
 -webkit-box-shadow: 3px 3px 3px #ff0000;
 -moz-box-shadow: 3px 3px 3px #ff0000;
 }</pre>
 </div>

  <p>A diferencia de los anteriores ejemplos, aqu&iacute; hemos aplicado&nbsp; en la sombra un <strong>efecto redondeado para las esquinas</strong> con <a href="https://www.arsys.es/blog/?s=radius" target="_blank" rel="noopener noreferrer"><em>radius</em>, otro atributo del que ya hablamos en diferentes art&iacute;culos</a>.&nbsp;Adem&aacute;s, tambi&eacute;n funciona con navegadores con compatibilidad a sombras y CSS 3.  </p>

<div style="margin:20px 150px; height:200px; width:450px; padding:30px; background-color:#090; color: #fff; 
 -moz-border-radius: 6px;
 -webkit-border-radius: 6px;
 box-shadow: 14px -11px 3px #000;
 -webkit-box-shadow: 14px -11px 3px #000;
 -moz-box-shadow: 14px -11px 3px #000;" >

      <pre>#roundedShadow{
 background-color: #090;
 color: #fff;
 width: 450px;
 padding: 30px;
 -moz-border-radius: 6px;
 -webkit-border-radius: 6px;
 box-shadow: 14px -11px 3px #000;
 -webkit-box-shadow: 14px -11px 3px #000;
 -moz-box-shadow: 14px -11px 3px #000;
 }</pre>
</div>

<hr>

<h2>RGBA()</h2>
<P> <a href="https://stackoverflow.com/questions/5458716/is-it-possible-to-set-transparency-in-css3-box-shadow" target="_blank">https://stackoverflow.com/questions/5458716/is-it-possible-to-set-transparency-in-css3-box-shadow</a></P>
<p>gba() would work here. After all, browser support for both <a href="http://caniuse.com/#feat=css-boxshadow" rel="noreferrer">box-shadow</a> and <a href="http://caniuse.com/#feat=css3-colors" rel="noreferrer">rgba()</a> is roughly the same.</p>
<pre>/* 50% black box shadow */ box - shadow: 10px 10px 10px rgba (0, 0, 0, 0.5);</pre>

 
<pre>div{width:400px; height:100px; line-height:50px; text-align:center; color:white; background-color:red; margin:10px; }

div.a{box-shadow:10px 10px 10px #000; }

div.b{box-shadow:10px 10px 10px rgba(0,0,0,0.5); }</pre>
<p>&nbsp;</p>

<div style="width:400px; height:100px; line-height:50px; text-align:center; color:white; background-color:red; margin:10px; box-shadow:10px 10px 10px #000;"> <pre>div.a{box-shadow:10px 10px 10px #000; }</pre> </div>
<p>&nbsp;</p><p>&nbsp;</p>

<div style="width:400px; height:100px; line-height:50px; text-align:center; color:white; background-color:red; margin:10px; box-shadow:10px 10px 10px rgba(0,0,0,0.5); "> <pre>div.b{box-shadow:10px 10px 10px rgba(0,0,0,0.5);}</pre></div>
  <p>&nbsp;</p><p>&nbsp;</p>
  <hr>
  <P>&nbsp;</P>
  <h2>MAS EJEMPLOS</h2>
  <P><a href="https://devcode.la/tutoriales/box-shadow-css3/" target="_blank">https://devcode.la/tutoriales/box-shadow-css3/</a></P>
  <p>&nbsp;</p>
  <p>Sombra verde, cuando offset-y se define en negativo la sombra subirá. </p>
  <div style="width:400px; height:180px; padding:20px; background-color:#AAAAAA; box-shadow:60px -16px green">
  	<pre>div {width:400px; height:180px; 
	 padding:20px; 
	 background-color:#AAAAAA; 
	 box-shadow:60px -16px green; }</pre> 
  </div> 
  
  <p>Sombra verde, cuando offset-y se define en positivo la sombra baja.</p>
  <div style="width:400px; height:180px; padding:20px; background-color:#AAAAAA; box-shadow:60px 16px green; ">
  	<pre>div {width:400px; height:180px; 
	 padding:20px; 
	 background-color:#AAAAAA; 
	 box-shadow:60px 16px green; }</pre> 
  </div>
  
  <p>Recuerda que al definir sobre un elemento la propiedad css, box-shadow para tener más soporte sobre los navegadores usar webkit y moz, de la siguiente manera:</p>
  <div style="width:400px; height:180px; padding:20px; background-color:#AAAAAA; -webkit-box-shadow:0 8px 6px -6px black;   -moz-box-shadow:0 8px 6px -6px black; box-shadow: 0 8px 6px -6px black; ">
  	<pre>div {width:400px; height:180px; 
	 padding:20px; 
	 background-color:#AAAAAA; 
	 -webkit-box-shadow:0 8px 6px -6px black;   
	 -moz-box-shadow:0 8px 6px -6px black; 
	 box-shadow:0 8px 6px -6px black; }</pre> 
  </div>
  
  <p>Otro ejemplo: </p>
  
  <div style="background-color:#090; color:#fff; width:412px; padding:12px; -moz-border-radius:6px; -webkit-border-radius:6px; box-shadow:14px -11px 3px #000; -webkit-box-shadow:14px -11px 3px #000; -moz-box-shadow: 14px -11px 3px #000; ">
  	<pre>
	#roundedShadow{
 background-color: #090;
 color: #fff;
 width: 412px;
 padding: 12px;
 -moz-border-radius: 6px;
 -webkit-border-radius: 6px;
 box-shadow: 14px -11px 3px #000;
 -webkit-box-shadow: 14px -11px 3px #000;
 -moz-box-shadow: 14px -11px 3px #000;
 }
	</pre>
  
  
  </div>
  
</body>
</html>
