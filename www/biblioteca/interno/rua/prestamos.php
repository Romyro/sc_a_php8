<!DOCTYPE html>
<html>
<head>
<title>RUA: Prestamos</title>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/formularios.css" type="text/css" media="all">
<link rel="stylesheet" href="css/tablas.css" type="text/css" media="all">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/eventos.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm.js"></script>
<script language="javascript" type="text/javascript" src="funciones/autores.js"></script>
<script language="javascript" type="text/javascript" src="funciones/clientes.js"></script>
<!--
<script language="javascript" type="text/javascript" src="funciones/editoriales.js"></script>
<script language="javascript" type="text/javascript" src="funciones/abm_ejemplar.js"></script>
-->

<link rel="stylesheet" href="/biblioteca/interno/calendario/calendar-blue2.css" type="text/css" media="all" title="win2k-cold-1">
<script type="text/javascript" src="/biblioteca/interno/calendario/calendar.js"></script>
<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-es.js"></script>
<script type="text/javascript" src="/biblioteca/interno/calendario/calendar-setup.js"></script>





<style>
a{cursor:pointer; }
#contenido{padding:0 2%;  }
.container{margin-bottom:30px; }

#sonDatos{margin:auto; width:80%; }
.row {  
  display: -ms-flexbox; /* IE10 */
  display: flex;
  -ms-flex-wrap: wrap; /* IE10 */
  flex-wrap: wrap;
}

/* Create two unequal columns that sits next to each other */
/* Sidebar/left column */
.side {
  -ms-flex:50%; /* IE10 */
  flex: 50%;
  /*background-color: #f1f1f1;*/
  padding: 20px;
}

/* Main column */
.main {   
  -ms-flex: 50%; /* IE10 */
  flex: 50%;
  background-color: white;
  padding: 20px;
}

/* Fake image, just for this example */
.fakeimg {
  background-color: #aaa;
  width: 100%;
  padding: 20px;
}

.side .container h3{margin:0 0 10px 0; padding:0 0 10px 0; font-variant: small-caps; }
label{font-size:14px; font-weight:bold; }

.bborra{cursor:pointer; text-decoration:none; display:block; border:0; }
.bborra:hover{margin-left:2px; }

#sonClientes{background-color:#FFFFFF;  border-radius: 5px; height:auto; max-height:250px; overflow:auto; padding:20px 0; }

#sonClientes a{display:block; font-size:14px; margin:0; padding:3px 20px; background-color:#FFFFFF; cursor:pointer; }
#sonClientes a:hover{background-color:#F2F2F2; font-weight:bold; color:#0000FF; }
@media screen and (max-width: 400px) {
  .navbar a {
    float: none;
    width: 100%;
  }
}
</style>

</head>
<body>

<!-- Header -->
<div class="header">
  <h1>PRESTAMOS</h1>
</div>

<!-- Navigation Bar -->
<div class="navbar">
  <a onClick='Sabm("altaE")'>Altas</a>
  <a onClick='Sabm("editaE")'>Modificaciones</a>
  <a onClick='Sabm("bajaE")'>Bajas</a>
  <a href="#">Link</a>
  <a href="#">Link</a>
</div>
<h1>This is heading 1</h1>
<h2>This is heading 2</h2>
<h3>This is heading 3</h3>
<h4>This is heading 4</h4>
<h5>This is heading 5</h5>
<h6>This is heading 6</h6>


<div id="cuerpo" class="row">
	<div class="side">
		<h2>DATOS</h2>
		
		<div class="container">
			<h3>Usuario</h3>
			<div class="row">
				<div class="c10l" ><label for="apellidoC">Apellido</label></div>
				<div class="c85l"><input type="text" id="apellidoC"></div>
				<div class="c05l"><a onClick='borra("apellidoC")' class="bborra"></a></div>
			</div>			
			<div id="sonClientes"></div>
		
		</div><!--container-->
		
		
		<div class="container">	
			<h3>Unidad</h3>
			<div class="row">
				<div class="c10l"><label for="inventario">N&deg; Inv.</label></div>
				<div class="c85l"><input id="inventario" type="text"></div>
				<div class="c05l"><a onClick='borra("inventario")' class="bborra"></a></div>
			</div>
			
			<div class="row">
				<div class="c10l"><label for="titulo">T&iacute;tulo:</label></div>
				<div class="c85l"><input id="titulo" type="text"></div>	
				<div class="c05l"><a onClick='borra("titulo")' class="bborra"></a></div>
			</div>
					
			<div class="row">
				<div class="c10l"><label for="autor">Autor</label></div>
				<div class="c85l"><input id="autor" type="text" placeholder="APELLIDO.."></div>
				<div class="c05l"><a onClick='borra("autor")' class="bborra"></a></div>
			</div>	
			
			
			
			<div class="row" id="liautor">
				<div class="c50l"><div id="listaAutor"></div></div>
				<div class="c50l"><ul id="sAutor"></ul></div>	
			</div>		
			
			<div id="sonEjemplares"></div>
			
		</div><!--container-->
		
	</div><!-- class="side"-->
	
	<div class="main">
    	<h2>TITLE HEADING</h2>
		
		<div class="row">
			<div class="c10l"><label for="fecha">Fecha</label></div>
			<div class="c85l"><input id="fechaP" type="text" readonly=""></div>
			<div class="c05l"><img src="images/calender_48.gif" id="lanzador" width="30px"></div>
		</div>	
		
		<div class="row">
			<div class="c100l" id="esCli"></div>
		</div>
		
		<div class="row">
			<div class="c100l">Unidades</div>
		</div>
		
		<div class="row">
			<div class="c10l"><div class="cen"><label>Inv.</label></div></div>
			<div class="c10l"><div class="cen"><label>Ubica.</label></div></div>
			<div class="c70l"><div class="izq"><label>Unidad</label></div></div>
			<div class="c10r"><div class="cen"> </div></div>
		</div>	
		<div id="llevaE"></div>
		    	
    	<div class="fakeimg" style="height:200px;">Image</div>
    	<p>Some text..</p>
    	<p>Sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>
    	<br>
    	<h2>TITLE HEADING</h2>
    	<h5>Title description, Sep 2, 2017</h5>
    	<div class="fakeimg" style="height:200px;">Image</div>
    	<p>Some text..</p>
    	<p>Sunt in culpa qui officia deserunt mollit anim id est laborum consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco.</p>
	</div><!--class="main"-->



</div><!--class="row"-->


	

	
	


<!-- Footer -->
<div class="footer">
  <h2>Footer</h2>
</div>


<script language="javascript" type="text/javascript">

Calendar.setup({
inputField : "fechaP", // id del campo de texto
ifFormat : "%d/%m/%Y", // formato de la fecha, cuando se escriba en el campo de texto
button : "lanzador" // el id del botón que lanzará¡ el calendario
});
botonesBorrar()

$('fechaP').value = esHoy(); //ajax.js

$('apellidoC').onkeypress = soloLetras;
$('apellidoC').onkeyup = function(){	
	var apeC = $('apellidoC').value.trim();
	if(apeC!=""){
		var accion = "listaCliPre";
		buscaCli("",apeC,"","","","","","","",accion);
	}else{borraHijos($('sonClientes')); }
}

$('inventario').onkeypress = soloNumeros;
$('inventario').onkeyup = function(){
	var inv = $('inventario').value.trim();
	if(inv>0){buscaE("",inv,"","","","","","","","paraPrestar"); }//abm.js	
}

$('titulo').onkeypress = letrasyNumeros;
$('titulo').onkeyup = function(){
	var titulo = $('titulo').value.trim();
	if(titulo!="" && titulo.length>0 ){buscaE("","",titulo,"","","","","","","paraPrestar"); }//abm.js	
}

function borra(o){
	$(o).value = "";
	borraHijos($('sonEjemplares'));
	$(o).focus();
}

function noeligeCli(){
	borraHijos($('esCli'));
	$('apellidoC').focus();	
}

///eligeCli(\"".$id."\",\"".$ap."\",\"".$no."\",\"".$ti."\",\"".$dn."\")
function eligeCli(idCli,ape,nom,ti,dn){
//alert(idUs); alert(ape); alert(nom); alert(doL); alert(teL);
	//$('esBoleta').style.display = "block";
	var usuario = '<div id="u'+idCli+'" class="linea"><span class="apenom">' + ape + ', ' + nom + '</span>';
	usuario+= ' - ' + ti + ' ' + dn;
	usuario+= '<br><a id="xUs" href="#" style="float:right;" onClick="noeligeCli()" > <img src="images/noperson18.gif"> </a>';
	usuario+= '<div style="clear:right;"> </div>';
	usuario+= '</div>';
	$('esCli').innerHTML = usuario;
	borraHijos($('esRespuesta'));
	//$('datosUn').style.display = "block";
	$('inventario').focus();
	return;
}


function eligeE(inv){
	var lleva = $('llevaE');
	var ide ="e"+inv;	
	var en = "enlace" + inv;
	//verificar si ya está seleccionado
	if(!$(ide)){
		var dd = document.createElement("DIV");
		dd.id = ide
		dd.className = "row";
		lleva.appendChild(dd);
		$(ide).innerHTML = $(inv).innerHTML;
		
		//var id_lleva = "lleva" + inv;
//		$(ide).$(en).id = id_lleva ;
//		$(id_lleva).innerHTML = "X";
		
	}//!$(ide)
	//	var de = "destino" + inv;
	//	$(de).innerHTML = "X"	
		var ido = "origen" + inv; 
		$(en).id= ido;
		$(ido).innerHTML = "Seleccionado";
		
		var x = '<a  onClick="';
		x+= 'noEligeE('+inv+')';
		x+= '"><img src="images/exit18.gif" alt="Eliminar"></a>';
		$(en).innerHTML = x;
}

function noEligeE(inv){
	var borraid = "e" + inv;
	$(borraid).parentNode.removeChild($(borraid)); 
	var ido = "origen" + inv;
	var x = '<a  onClick="';
	x+= 'eligeE('+inv+')';
	x+= '">Elige</a>';
	if($(ido)){
		$(ido).innerHTML = x;
	}
}

function botonesBorrar(){
	var alto = $('apellidoC').offsetHeight;
	var alto2 = (alto - 21)/2;
	var B = getElementsByClass($('cuerpo'),"bborra","*");
	for(i=0;i<B.length;i++){
		B[i].innerHTML = '<img src="images/exit21.gif" alt="Eliminar" >';
		B[i].style.padding = alto2 + "px";
		//B[i].style.display = "block";
		
	}
	
	
}
//var altoap = 
//var dos = $('apellidoC').offsetTop
//alert(altoap);
//alert(dos)

</script>
</body>
</html>
