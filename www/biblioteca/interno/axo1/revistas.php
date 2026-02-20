<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<title>BIBLIOTECA - ANEXO</title>
<link rel="stylesheet" href="css/busquedas.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/menus.js"></script>
<script language="javascript" type="text/javascript" src="funciones/revistas.js"></script>

<style>
#esListado h5, 
#titRev{margin-bottom:10px; }

#sonRevistas{width:99%; border:0px solid #000000; margin:10px 0; }
#flotaIzq{float:left; width:27.3%; background-color:#FAFAFA; height:30em; padding:0; }
#flotaDer{float:right; width:71%; background-color:#FFFFFF; }
#esListado{clear:both; }
#sEditor{margin-bottom:0; padding:3px 2px 3px 1px; border: 1px solid #ddd;
box-shadow: 0 0 4px #eeeeee inset;
line-height: 1em; box-sizing: border-box;
display: block; position: relative; margin:1%; width:97.9%; cursor:pointer; font-size:14px; }
	
#sEditor:focus, #sEditor:hover, #sEditor:active {
background: #fff none repeat scroll 0 0;
border:1px solid #a66;
font-size:14px; }	

ul#sonColecciones{display:block; list-style-type:none; margin:0; padding:0; background-color:#FAFAFA; }
ul#sonColecciones li{display:block; padding:0; border-bottom:1px dotted #E4E4E4; }
ul#sonColecciones li:last-child{border-bottom:none; }
ul#sonColecciones li a {display:block; color:#4D87C7; color:#0000FF; padding:5px 5px 5px 10px; text-decoration:none; font-size:11.5px; }
ul#sonColecciones li a:hover{background-color:#CFDFF0; color:#000; }

ul#sonColecciones li.disconti a{color:#999999; }




table{border-bottom:2px solid #888; border-collapse:collapse; border-top:2px solid #888;
margin-bottom:0.5em; width:auto; }

table caption{font-variant:small-caps; }
table.full{width: 100%; }
table.fixed{table-layout: fixed; }
th, td {padding: 0.5em; font-size:13px; }
thead th {border-bottom: 2px solid #800; color: #000; }
tbody th {background: #e0e0e0 none repeat scroll 0 0; color: #333; }
tbody th[scope="row"], tbody th.sub {background: #f0f0f0 none repeat scroll 0 0; text-align:center; }
tbody th.sub{text-align:left; }
tbody th {border-bottom: 1px solid #fff; text-align: left; }
tbody td {border-bottom: 1px solid #eee; border-right: 1px solid #eee; text-align:center; }
tbody tr:hover th[scope="row"], tbody tr:hover tbody th.sub{background:#f0e8e8 none repeat scroll 0 0; }
tbody tr:hover td{background: #fff8f8 none repeat scroll 0 0; }

</style>
</head>

<body>

<div id="menuD" class="fixed"></div>

<a name="arriba" id="arriba"></a>
<div id="top">
	<img src="/biblioteca/interno/axo1/images/logo.png">
	<div id="menuH"></div>
</div><!--top-->
<div id="cuerpo">
<div id="contenido">
	<div id="sonRevistas">		
		<div id="flotaIzq">
			<h6>REVISTAS</h6>			
			<select id="sEditor" onchange="veR()">
			  <option selected="selected"  value="0">Revistas Vigentes</option>
			 <!--  -->
			  <option value="10">Revistas Discontinuadas</option>
			  <option value="1">Abeledo Perrot</option>
			  <option value="2">El Derecho</option>
			  <option value="3">Errepar</option>
			  <option value="4">Infojus</option>
			  <option value="5">La Ley</option>
			  <option value="6">Rubinzal</option>
			  <option value="7">Dike</option>
			  <option value="8">Fallos Judiciales</option>
			  <option value="9">Todas las Editoriales</option>
			</select>
			<ul id="sonColecciones"></ul>		
		</div><!--flotaIzq-->		
		<div id="flotaDer">
			<h5 id="titRev">Cardex</h5>
			<div id="esRev"></div>
		</div><!--flotaDer-->
		<div id="esListado" style="clear:both "></div>
	</div><!--sonRevistas-->
</div><!--contenido-->

</div><!--cuerpo-->
<a name="abajo" id="abajo"></a>
<div id="pie"><p> </p></div>

<script type="text/javascript" language="javascript">
window.onload = function(){			
	menus();//menus.js
	$('mh2').className = "active";
	buscaR("0"); 	
	$('sEditor').value = "0";	
	$('sEditor').onfocus = function(){		
		$('flotaIzq').style.width = '27.3%';
		$('flotaDer').style.width = '71%';
		$('sonColecciones').style.display = "block";
	}
}();

function veR(){
	borraHijos($('esRev'));
	var editor = $('sEditor').value;// alert(editor); return;
	buscaR(editor);
}
</script>

<script language="javascript" type="text/javascript">
	/*var e = '<? echo $_GET[expediente]; ?>';
	var t = '<? echo $_GET[t]; ?>';
	if(e!="" && t!=""){
		$('expediente').value = e;
		sMenu(t);
		valida(t);
	}*/
</script>


</body>
</html>
