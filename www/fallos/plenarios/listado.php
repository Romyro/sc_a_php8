<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Plenarios</title>
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">

</head>

<body>
<div id="menud">
	<a href="#inicio"><img src="images/sube.png"></a>
	<a href=""><img src="images/home.png"></a>
	<!--<a href=""><img src="/ejemplos/tablesort/images/mail.png"></a>-->
	<a href="#fin"><img src="images/baja.png"></a>
</div><!--menud-->

<a name="inicio" id="inicio"></a>
<div id="top">
  <h2>Scroll Down</h2>
  <p>Scroll down to see the sticky effect.</p>
</div><!--div id="top"-->

<div id="fijo">
	<div id="menuh">
	  <a class="active" href="javascript:void(0)">Home</a>
	  <a href="javascript:void(0)">News</a>
	  <a href="javascript:void(0)">Contact</a>
	</div>
</div><!--id="fijo"-->

<div id="contenido">
	<div class="content">
		<p>https://www.w3schools.com/howto/tryit.asp?filename=tryhow_js_navbar_sticky</p>
		<p>https://www.w3schools.com/howto/howto_js_navbar_sticky.asp</p>
		  <h3>Sticky Navigation Example</h3>
		<p>The navbar will stick to the top when you reach its scroll position.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		 <p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>The navbar will stick to the top when you reach its scroll position.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		 <p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>The navbar will stick to the top when you reach its scroll position.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		 <p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>The navbar will stick to the top when you reach its scroll position.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		 <p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
	</div><!--div class="content"-->
</div><!--id="contenido"-->

<div id="pie">
  <p>Biblioteca  Mart&iacute;n Zapata - Inform&aacute;tica Documental<br><span class="mas">Desarrollo y Programaci&oacute;n: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></span></p>
</div><!--pie-->
<a id="fin" name="fin"></a>

<script>
window.onscroll = function(){myFunction()};
var fijo = document.getElementById("fijo");
var sticky = fijo.offsetTop;
function myFunction(){
  if(window.pageYOffset >= sticky){fijo.classList.add("sticky");} 
  else{fijo.classList.remove("sticky"); }
}
</script>

</body>
</html>
