<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>BIBLIOTECA - ANEXO</title>
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/revistas.js"></script>

<style>
*{font-family:Arial, Verdana, sans-serif; font-size:16px; color:#665544; margin:0; padding:0; }
body{width:95%; margin:0 auto; }
#cuerpo, #top{overflow:auto; }
#top h1{margin:1%; padding:10px; }

#contenido h1{border-bottom:2px solid #000000; }


#menuH, #contenido, #pie{margin:1%; }
#menuH, #pie{background-color:#efefef; padding:0.5em 0;}
label{font-size:12px; }
#contenido{margin-bottom:1em; padding:10px; background-color:#ffffff;}
#sonRevistas{width:99%; border:0px solid #000000; margin:10px 0; }
#flotaIzq{float:left; width:31.3%; background-color:#FAFAFA; height:24em; }
#flotaDer{float:right; width:67%; background-color:#FFFFFF; }
#esListado{clear:both; }
#sEditor{margin-bottom:0; padding:3px 2px 3px 1px; border: 1px solid #ddd;
box-shadow: 0 0 4px #eeeeee inset;
line-height: 1em; box-sizing: border-box;
display: block; position: relative; margin:1%; width:97.9%; cursor:pointer; font-size:14px; }
	
#sEditor:focus, #sEditor:hover, #sEditor:active {
background: #fff none repeat scroll 0 0;
border:1px solid #a66;
font-size:14px; }	
	
ul{line-height:18px; list-style-type:disc; margin:12px 0 12px 12px; text-align:left;}

li{color:#444; font-size:13px; line-height:13px; list-style-type:disc; margin:0 0 0 9.6px;
text-align:left; padding:3px 5px 3px 0; }

li a{color:#4D87C7; font-size:12px; text-align:left; text-decoration:none;
text-decoration-color:#4D87C7;
text-decoration-line:none;
text-decoration-style:solid;
cursor:pointer;
}


li a:hover, li a:active {
color:#182e7a;
outline:0 none;
text-decoration:underline;	
}

a:focus{color:#000; outline:3px solid #f93; text-decoration:underline; }

table{border-bottom:2px solid #888; border-collapse:collapse; border-top:2px solid #888;
margin-bottom:0.5em; width:auto; }

table caption{font-variant:small-caps; }
table.full{width: 100%; }
table.fixed{table-layout: fixed; }
th, td {padding: 0.5em; font-size:14px; }
thead th {border-bottom: 2px solid #800; color: #000; }
tbody th {background: #e0e0e0 none repeat scroll 0 0; color: #333; }
tbody th[scope="row"], tbody th.sub {background: #f0f0f0 none repeat scroll 0 0; text-align:center; }
tbody th.sub{text-align:left; }
tbody th {border-bottom: 1px solid #fff; text-align: left; }
tbody td {border-bottom: 1px solid #eee; border-right: 1px solid #eee; text-align:center; }
tbody tr:hover th[scope="row"], tbody tr:hover tbody th.sub{background:#f0e8e8 none repeat scroll 0 0; }
tbody tr:hover td{background: #fff8f8 none repeat scroll 0 0; }

h5{font-size:95%; }
</style>
</head>

<body>
<div id="top">
	<h1>BIBLIOTECA MART&Iacute;N ZAPATA<br>Anexo Calle San Mart&iacute;n</h1>
	<div id="menuH"> menuH</div>
</div><!--top-->
<div id="cuerpo">
<div id="contenido">
	<h1>CARDEX: Revistas</h1>
	<div id="sonRevistas">		
		<div id="flotaIzq">			
			<select id="sEditor" onchange="veR()">
			  <option selected="selected" value="0">Todas las Editoriales</option>
			  <option value="1">Abeledo Perrot</option>
			  <option value="2">El Derecho</option>
			  <option value="3">Errepar</option>
			  <option value="4">Infojus</option>
			  <option value="5">La Ley</option>
			  <option value="6">Rubinzal</option>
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
<div id="pie"><p>© </p></div>

<script type="text/javascript" language="javascript">
window.onload = function(){		
	buscaR("0"); 	
	$('sEditor').value = "0";
}

function veR(){
	borraHijos($('esRev'));
	var editor = $('sEditor').value;// alert(editor); return;
	buscaR(editor)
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
