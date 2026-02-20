<!doctype html public '-//W3C//DTD HTML 4.01//EN'
  'http://www.w3.org/TR/html4/strict.dtd'>

<title>CSS: men&uacute;es fijos</title>
<!--
<link rel="stylesheet" title="Sombras azules" href="main.css">
<link rel="stylesheet" title="Sombras azules" href="map-ns.css">
<link rel="stylesheet" title="Sombras azules" href="map.css" media="all">
<!-- map.css is better than map-ns, but must be hidden from NS 4.x -->
<!--<link rel="stylesheet" title="Sombras azules" href="banner-k.css">
<link rel="stylesheet" title="Sombras azules" href="shadows.css" media="all">

<!---->
<style type="text/css">
  div.banner {
  margin: 0;
  font-size: 80% /*smaller*/;
  font-weight: bold;
  line-height: 1.1;
  text-align: center;
  /*position: fixed;*/
  position:absolute;
  top: 2em;
  left: auto;
  width: 8.5em;
  right: 2em;
}
div.banner p {
  margin: 0;
  padding: 0.3em 0.4em;
  font-family: Arial, sans-serif;
  background: #900;
  border: thin outset #900;
  color: white;
}

div.banner a, div.banner em { display: block; margin: 0 0.5em }
div.banner a, div.banner em { border-top: 2px groove #900 }
div.banner a:first-child { border-top: none }
div.banner em { color: #CFC }

div.banner a:link { text-decoration: none; color: white }
div.banner a:visited { text-decoration: none; color: #CCC }
div.banner a:hover { background: black; color: white }
body > div.banner {position: fixed}
</style>
<!--
<link rel=home title="W3C" href="http://www.w3.org/">
<link rel=top title="Hojas de estilo" href="http://www.w3.org/Style/">
<link rel=up title="CSS" href="http://www.w3.org/Style/CSS/">
<link rel=first title="trucos y sugerencias" href="./">
<link rel=prev title="Leyendas de imagen" href="figures.html">
<link rel=next title="Sangr&iacute;a" href="indent.html">
<link rel=last title="Esquinas redondeadas y sombras" href="roundshadow.html">
<link rel=bookmark title="Actividades" href="http://www.w3.org/Consortium/activities.html">
<link rel=bookmark title="Informes t&eacute;cnicos" href="http://www.w3.org/TR/">
<link rel=bookmark title="Traducciones" href="http://www.w3.org/Consortium/Translation/">
<link rel=bookmark title="Software" href="http://www.w3.org/Status">
<link rel=index title="&Iacute;ndice del sitio" href="http://www.w3.org/Consortium/siteindex.html">
<link rel=search title="B&uacute;squeda" href="http://search.w3.org/">
<link rel=copyright title="Copyright" href="http://www.w3.org/Consortium/Legal/2002/ipr-notice-20021231#Copyright">
-->
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<div id="TT">
	<h1>
		English to <a title="English to Spanish Translation" href="http://www.trustedtranslations.com/spanish-translation.asp">Spanish Translation</a> by Trusted <a title="Spanish Translation Company" href="http://www.trustedtranslations.com/">Translations</a>, Inc.
	<br />
		Otras <a title="Traducciones de W3" href="http://www.spanish-translator-services.com/espanol/t/">Traducciones de W3</a> en <a title="Spanish Translations" href="http://www.spanish-translator-services.com">Spanish Translator</a> Services
	</h1>
	<p><strong>Este documento es una traducción del tutorial "A pinned-down menu" propiedad de <a rel="nofollow" href="http://www.w3.org/People/Bos/">Bert Bos</a> publicado en el sitio de <abbr title="World Wide Web Consortium">W3C.</abbr></strong><br />
	La versión en inglés de esta especificacivn es la única con valor normativo y puede encontrarse en: <a rel="nofollow" href="http://www.w3.org/Style/Examples/007/menus.html">http://www.w3.org/Style/Examples/007/menus.html</a></p>
</div>

<h1>Hojas de estilo para la Web<br> Trucos y sugerencias para CSS</h1>

<p class="hide">(Esta p&aacute;gina usa hojas de estilo CSS)

<div class="map">
</div>

<div class="back">
<div class="section" id="L384">
<h2>Un men&uacute; fijo en pantalla</h2>

<p>El men&uacute; que usted ve en la esquina superior derecha de esta p&aacute;gina no es m&aacute;s que un DIV con algunos elementos A en su interior. Todo el trabajo para que se mantenga fijo se hace mediante reglas en la hoja de estilos. A continuaci&oacute;n mostramos el HTML correspondiente, tomado directamente del c&oacute;digo fuente de esta p&aacute;gina:
<pre>&lt;div class=&quot;banner&quot;&gt;
&lt;p&gt;
&lt;a rel="nofollow" href=&quot;http://www.w3.org/&quot;&gt;&lt;img alt=&quot;W3C&quot; src=&quot;http://www.w3.org/Icons/w3c_home&quot;&gt;&lt;/a&gt;
&lt;a rel="nofollow" href=&quot;http://www.w3.org/Consortium/Activities&quot;&gt;Actividades&lt;/a&gt;
&lt;a rel="nofollow" href=&quot;http://www.w3.org/TR/&quot;&gt;Informes t&eacute;cnicos&lt;/a&gt;
&lt;a rel="nofollow" href=&quot;http://www.w3.org/Help/siteindex&quot;&gt;&Iacute;ndice del sitio&lt;/a&gt;
&lt;a rel="nofollow" href=&quot;http://www.w3.org/Consortium/Translation/&quot;&gt;Traducciones&lt;/a&gt;
&lt;a rel="nofollow" href=&quot;http://www.w3.org/Status&quot;&gt;Software&lt;/a&gt;
&lt;a rel="nofollow" href=&quot;http://search.w3.org/&quot;&gt;B&uacute;squeda&lt;/a&gt;
&lt;em&gt;Relacionado:&lt;/em&gt;
&lt;a rel="nofollow" href=&quot;http://www.w3.org/Style/&quot;&gt;Estilos&lt;/a&gt;
&lt;a rel="nofollow" href=&quot;http://www.w3.org/Style/CSS/&quot;&gt;CSS&lt;/a&gt;
&lt;a rel="nofollow" href=&quot;./&quot;&gt;Trucos y sugerencias&lt;/a&gt;
&lt;/div&gt;</pre>

<p>En un navegador sin CSS (o con CSS desactivado), el men&uacute; aparecer&aacute; simplemente como un p&aacute;rrafo con enlaces. Pero gracias a las reglas siguientes, el men&uacute; parece &quot;flotar&quot; encima de la p&aacute;gina, fijado a la esquina superior derecha de la ventana del navegador:
<pre>div.banner {
  margin: 0;
  font-size: 80% /*smaller*/;
  font-weight: bold;
  line-height: 1.1;
  text-align: center;
  position: fixed;
  top: 2em;
  left: auto;
  width: 8.5em;
  right: 2em;
}
div.banner p {
  margin: 0;
  padding: 0.3em 0.4em;
  font-family: Arial, sans-serif;
  background: #900;
  border: thin outset #900;
  color: white;
}

div.banner a, div.banner em { display: block; margin: 0 0.5em }
div.banner a, div.banner em { border-top: 2px groove #900 }
div.banner a:first-child { border-top: none }
div.banner em { color: #CFC }

div.banner a:link { text-decoration: none; color: white }
div.banner a:visited { text-decoration: none; color: #CCC }
div.banner a:hover { background: black; color: white }</pre>

<p>Las reglas interesantes en este ejemplo son la regla &quot;<code>position: fixed</code>&quot;, que hace que el DIV quede fijo en la pantalla, y &quot;<code>display: block</code>&quot;, que convierte a los elementos A dentro del DIV en elementos de bloque que, de tal modo, se visualizan uno debajo del otro en vez de aparecer todos en una sola l&iacute;nea.

<p>Es importante tener cuidado con el orden de las &uacute;ltimas tres reglas. Puesto que todas son igualmente espec&iacute;ficas, la &uacute;ltima en aplicarse ser&aacute; la que determine el color. Como queremos que cuando el usuario pase el puntero del rat&oacute;n sobre el enlace se aplique la regla <code>:hover</code>, esta regla debe ser la &uacute;ltima.

<p>El resto (m&aacute;rgenes, bordes, colores, etc.) puede eliminarse o modificarse de acuerdo a los gustos personales. Pero obs&eacute;rvese c&oacute;mo hicimos las l&iacute;neas entre los enlaces: hay bordes encima de todos los enlaces menos el primero, gracias a la regla con &quot;<code>:first-child</code>&quot;. Un par de reglas como &eacute;sta (border-top en todos los elementos, m&aacute;s un borde igual a &quot;none&quot; en el primer hijo) es una forma muy conveniente de crear bordes entre elementos.

<p>(Si examina las hojas de estilo reales enlazadas desde esta p&aacute;gina, <a rel="nofollow" href="http://www.w3.org/Style/banner-o.css">banner-o.css</a> y <a rel="nofollow" href="http://www.w3.org/Style/banner.css">banner.css</a>, ver&aacute; algunas reglas adicionales que parecen contradecirse entre s&iacute;. Est&aacute;n all&iacute; como medida de protecci&oacute;n contra errores de programaci&oacute;n en unos pocos navegadores m&aacute;s antiguos. En particular, en banner-o.css, el men&uacute; est&aacute; oculto, y en banner.css se presenta en forma de bloque. El resultado es ocultar el men&uacute; en Netscape 4, ya que este navegador pasa por alto el @import de banner.css).
</div>
</div>

<div class="back">
<div class="section" id="FAQ">
<h2>FAQ: &iquest;IE 5 y 6 en Windows?</h2>

<p>Si mira esta p&aacute;gina con Microsoft Internet Explorer 5 &oacute; 6 en Windows (&quot;WinIE5&quot; y &quot;WinIE6&quot;), observar&aacute; que no funciona  (al menos, con las versiones actuales, a septiembre de 2002). Muchas personas me preguntan sobre el particular, de modo que lo explicar&eacute; brevemente. En resumidas cuentas: el error est&aacute; en el navegador, no en esta p&aacute;gina.

<p>WinIE5 y WinIE6 a&uacute;n no han implementado la propiedad &quot;fixed&quot;. Adem&aacute;s de este inconveniente, hay un problema mayor y es que tampoco analizan correctamente la propiedad &quot;position&quot;. Un navegador que desconozca la propiedad &quot;fixed&quot; deber&iacute;a descartar la regla &quot;position: fixed&quot; y usar como alternativa el valor previo de &quot;position&quot; en la hoja de estilo, cualquiera que sea. De ese modo, podr&iacute;amos a&ntilde;adir &quot;position: absolute&quot; inmediatamente antes de &quot;fixed&quot;, y el navegador usar&iacute;a esa regla. Pero en WinIE 5 y 6 funciona de otro modo. Aparentemente, la palabra clave &quot;fixed&quot; se interpreta como &quot;static&quot;.

<p>No es posible hacer a WinIE5 y 6 interpreten correctamente la propiedad &quot;fixed&quot;, pero existe una soluci&oacute;n para este problema. Johannes Koch me advirti&oacute; sobre este truco (tomado de su <a rel="nofollow" href="http://w3development.de/css/hide_css_from_browsers/">colecci&oacute;n de soluciones a problemas</a>). En primer lugar, en lugar de la regla &quot;position: fixed&quot; en la hoja de estilo anterior ponemos &quot;position: absolute&quot;, y luego insertamos la regla siguiente un poco m&aacute;s abajo en la hoja de estilo:

<pre>body&gt;div.banner {position: fixed}</pre>

<p>(Si el elemento DIV.banner est&aacute; dentro de un elemento que no sea BODY, sustituya BODY por ese elemento). El efecto es que los navegadores que comprenden el selector de CSS &quot;&gt;&quot; (hijo) usar&aacute;n esta regla, mientras que los que no, en particular WinIE5 y WinIE6, la ignorar&aacute;n. En cambio, usar&aacute;n la regla &quot;position: absolute&quot;, y el men&uacute; aparecer&aacute; en el lugar correcto, con la salvedad de que no se quedar&aacute; fijo cuando el usuario desplace la ventana.

<p>Es importante que no haya espacios alrededor de &quot;&gt;&quot;.

</div>
</div>

<div class="endmatter">

<div class="banner">
<p>
<a rel="nofollow" class=home href="http://www.w3.org/"><img alt="W3C" src="http://www.w3.org/Icons/w3c_home"></a> <a rel="nofollow" href="http://www.w3.org/Consortium/activities.html">Actividades</a> <a rel="nofollow" href="http://www.w3.org/TR/">Informes t&eacute;cnicos</a> <a rel="nofollow" href="http://www.w3.org/Consortium/siteindex.html">&Iacute;ndice del sitio</a> <a rel="nofollow" href="http://www.w3.org/Consortium/Translation/">Traducciones</a> <a rel="nofollow" href="http://www.w3.org/Status">Software</a> <a rel="nofollow" href="http://search.w3.org/">B&uacute;squeda</a> <em>Relacionado:</em> <a rel="nofollow" href="http://www.w3.org/Style/">Estilos</a> <a rel="nofollow" href="http://www.w3.org/Style/CSS/">CSS</a> <a href="./">Trucos y sugerencias</a>
</div>

<p class="button"><a rel="nofollow" href="http://www.w3.org/Style/CSS/Buttons/"><img alt="CSS" src="http://www.w3.org/Style/CSS/Buttons/mwcts"></a> <a rel="nofollow" href="http://jigsaw.w3.org/css-validator/"><img src="http://jigsaw.w3.org/css-validator/images/vcss" alt="&iexcl;CSS v&aacute;lido!"></a><a rel="nofollow" href="http://validator.w3.org/"><img src="http://validator.w3.org/images/valid_icons/valid-html40" alt="&iexcl;HTML 4.0 v&aacute;lido!" height="31" width="88"></a>
<address>
  <img src="http://www.w3.org/People/Bos/bert6.png" alt=""> <a rel="nofollow" href="http://www.w3.org/People/Bos/">Bert Bos</a><br> creado el 17 de enero de 2001;<br> &uacute;ltima actualizaci&oacute;n $Date: 2007/01/15 13:04:18 $ GMT
</address>
</div>

<!-- Keep this comment at the end of the file Local variables: mode: sgml sgml-declaration:"~/SGML/HTML4.dcl" sgml-default-doctype-name:"html" sgml-minimize-attributes:t sgml-nofill-elements:("pre" "style" "br") End: -->
