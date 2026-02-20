<?php header('Content-Type: text/html; charset=UTF-8'); ?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../fuentes/awesome/css/all.css" rel="stylesheet">


<style>

:root {background: #E1E1E1; }

*{margin:0; padding:0; box-sizing:border-box; font-family: 'Font Awesome 5 Free', Arial, Helvetica, sans-serif;  line-height:1.5; }

body{width:94%; margin:0 auto; border-top:5px solid #5480B9; border-bottom:5px solid #5480B9; background-color:#FFFFFF; padding-left:3%; padding-right:3%; padding-bottom:20px; }

::before, ::after {box-sizing:inherit;}

.header{padding:0px 0; }

#navbar{overflow:hidden; background-color:#34495E; color: #f1f1f1; }

#navbar a{float:left; display:block; color:#f2f2f2; text-align:center; text-decoration:none; padding: 6px 15px 6px 15px !important;
font-size: 15px; font-weight: normal; font-family: "Font Awesome 5 Free", Arial, Helvetica, sans-serif;  }

#navbar a:hover{background-color:#ddd; color:black; }

#navbar a.active{background-color:#4CAF50; color:white; }

.content{padding:5px 0 0 0; }

.sticky{position:fixed; top:0;
  width:88%; /* Igual al ancho del body menos los padding laterales ->94-6=88 */
}

.sticky + .content{padding-top:60px; }    

.row::after {
    content: "";
    display: table;
    clear: both;
}

.imagen{height:auto; vertical-align:middle; border:0; }


ul.breadcrumb{background-image:url(../images/arrow_breadcrumb.png); background-color:#F1F1F1;
background-repeat:no-repeat; background-position: 7px 12px; background-size: 12px 12px; margin:5px 0;
padding: 5px 5px 5px 25px; font-size:15px; line-height:25.2px; font-weight:500; }

ul.breadcrumb li {
  display: inline-block;
  font-size: 15px;
  color:#939eb4;
  line-height:180%;
}

ul.breadcrumb li+li:before {
  padding: 5px;
  color: #939eb4;
  content: "/\00a0";
}

ul.breadcrumb li a {  
  color: #2980b9;
  line-height:25.2px;
  font-size:15px;
  text-decoration:none;
}
ul.breadcrumb li a:hover {
  color: #01447e;
  text-decoration: underline;
}




.sidebar {
/*  height: 100%;*/
  width: 0;
  position: fixed;
  z-index: 1;
/*  top: 0;*/
bottom:5px;
  /*left: 0;*/
  left:6%;
  background-color: #111;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
}

.sidebar a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 25px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidebar a:hover {
  color: #f1f1f1;
}

.sidebar .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}


#main {
  transition: margin-left .5s;
  padding: 16px;
}

/* On smaller screens, where height is less than 450px, change the style of the sidenav (less padding and a smaller font size) */
@media screen and (max-height: 450px) {
  .sidebar {padding-top: 15px;}
  .sidebar a {font-size: 18px;}
}
</style>
<title>PRUEBA 2</title>
</head>


<body id="esbody">


<div id="top" class="header row" >
	<a href="#"><img class="imagen" src="../../biblioteca/interno/anexo/images/logo_biblio.png"></a>
</div>

<div id="navbar"><a  onclick="openNav()">&#9776; Open Sidebar</a><a title="Inicio" href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php"><i class="fas fa-home"></i> Biblioteca</a><a title="Boletines Diarios" href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Boletines Diarios</a></div>

<div id="content" class="content">
	
	
	
	
	
	<div id="sidebar" class="sidebar">
	  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">X</a>
	  <a href="#">About</a>
	  <a href="#">Services</a>
	  <a href="#">Clients</a>
	  <a href="#">Contact</a>
	</div>
		<div id="content2"> </div>
	<div id="main">	
	
					  
	<ul class="breadcrumb">
		<li><a href="http://www.jus.mendoza.gov.ar/">Inicio</a></li>	 
		<li><a href="http://www2.jus.mendoza.gov.ar/biblioteca/boletines2/index.php">Biblioteca</a></li>
		<li>Mendoza: Destacados</li>
	</ul>
		<h2>Collapsed Sidebar</h2>
		<p>Click on the hamburger menu/bar icon to open the sidebar, and push this content to the right.</p>
		
		
		<h3>Sticky Navigation Example</h3>
		<p>The navbar will stick to the top when you reach its scroll position.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>		<h3>Sticky Navigation Example</h3>
		<p>The navbar will stick to the top when you reach its scroll position.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>
		<p>Some text to enable scrolling.. Lorem ipsum dolor sit amet, illum definitiones no quo, maluisset concludaturque et eum, altera fabulas ut quo. Atqui causae gloriatur ius te, id agam omnis evertitur eum. Affert laboramus repudiandae nec et. Inciderint efficiantur his ad. Eum no molestiae voluptatibus.</p>

		
	</div><!--main-->
	
	
	
	
	
</div> <!--content-->

<script language="javascript">

var V = tamVentana();
window.onscroll = function() {myFunction()};

var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

function myFunction() {//alert(window.pageYOffset)
  if (window.pageYOffset >= sticky) { navbar.classList.add("sticky") }
  else {navbar.classList.remove("sticky"); }
 //  alert(sticky);


//var h1 = document.getElementById("main").offsetTop;
var h = 100 - (sticky);
document.getElementById('sidebar').style.height= h+"%";
}
 
  var h1 = document.getElementById("content").offsetTop;
// alert(h1); 
  
  
var t = document.getElementById('top').offsetHeight
var n = document.getElementById('navbar').offsetHeight
//alert(V[1]);
//var h = 100 - (h1 * 100 / V[1]);
var h = ((t + n) * 100 / V[1]);
 //alert(h);
document.getElementById('sidebar').style.height= (100-h)+"%";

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
function openNav() {
  document.getElementById("sidebar").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";
}

function closeNav() {
  document.getElementById("sidebar").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";
}
</script>


</body>
</html>
