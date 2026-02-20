<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	
	<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>
	<link rel="stylesheet" type="text/css" href="css/tesauro.css" media="screen"/>
	<!--<script language="javascript" type="text/javascript" src="funciones/inicio.js"></script>-->
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/sumario.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/tesauro.js"></script>
	<title>JURISPRUDENCIA - SUPREMA CORTE - MODIFICAR SUMARIO</title>
<style>
textarea#texto.area{font-size:100%; }
#izquierdaS{float:left; margin:0; padding:0; width:49%; }
#derechaS{border-left:2px solid #FEFAF5; float:right; margin:0; padding:0; width:50%; }
.subcolumns{margin:0; padding:0; overflow-x:hidden; overflow-y:hidden; text-align:left; width:100%; }
.subcolumns_oldgecko{float:left; width:100%; }
.c09l, .c10l, .c15l, .c19l, .c25l, .c26l, .c28l, .c29l, .c30l, .c33l, .c37l, .c375l, .c38l, .c445l, .c50l, .c55l, .c70l, .c75l, .c85l, .c90l, .c100l{float: left; }
.c09r, .c10r, .c15r, .c19r, .c25r, .c26r, .c28r, .c29r, .c30r, .c33r, .c37r, .c375r, .c38r, .c445r, .c50r, .c55r, .c70r, .c75r, .c85r, .c90r, .c100r{float: right; margin-left: -5px; }
.c09l, .c09r {width:9%; }
.c10l, .c10r {width:10%; }
.c15l, .c15r {width: 15%; }
.c19l, .c19r {width: 18.75%;}
.c25l, .c25r {width: 25%; }
.c26l, .c26r {width: 26%; }
.c28l, .c28r {width: 28%; }
.c29l, .c29r {width: 29%; }
.c30l, .c30r {width: 30%; }
.c33l, .c33r {width: 33.333%; }
.c37l, .c37r {width: 37%; }
.c375l, .c375r {width: 37.5%; }
.c38l, .c38r {width: 38%; }
.c445l, .c445r {width: 44.5%; }
.c50l, .c50r {width: 50%; }
.c55l, .c55r {width: 55%; }
.c70l, .c70r {width: 70%; }
.c75l, .c75r {width: 75%; }
.c85l, .c85r {width: 85%; }
.c90l, .c90r {width: 90%; }
.c100l, .c100r {width: 100%; }
.subc{margin-bottom: 2px; padding:1px 0; text-align: center; }
.subcl{padding:0 5px 0 10px; }
.subcr {display: block; padding:5px 5px 5px 10px; text-align:right; }
.subcs {margin-bottom: 2px; padding:1px 0; text-align:center; }
</style>
</head>

<body>
	<div id="container">
		<div id="main">
			<h2>Fallo</h2>
			<form action="" method="get" name="f1" id="f1">
				<input name="id" type="hidden" id="id">
				<input name="sumario" type="hidden" id="sumario">
			</form>			
			<div id="esFallo" class="capa"></div><!--esFallo-->				
			<hr>
			<div id="sonDatos">				
				<div class="subcolumns">
					<div id="izquierdaS" class="c50l">
					<form action="" method="get" name="f2">
					<table width="99%" border="0" cellspacing="0" cellpadding="0" style="margin:1% 1% 1% 0; padding:0; "><tr><td colspan="2"><h2>Sumario</h2></td></tr>
					  <tr><td width="99%" class="celTit" style="text-align:left; width:99%; ">Materia:<br><span id="sonMaterias" style="width:99%; display:block; "></span><br><div id="lasVoces"></div>Texto:<br>
					  <textarea class="area" cols="" rows="10" id="texto" style="width:99%; " ></textarea><br>
					  <tr><td colspan="2" align="center"><input type="button" class="boton" id="bAceptar" value="Aceptar" onClick="validaSum();"><input type="button" class="boton" id="bBorrar" value="Borrar" onClick="borraSum();"><input type="button" class="boton" id="bCancelar" value="Cancelar" onClick="cancelaSum();"></td></tr>
					</table>		
					</form>
					</div><!--izquierdaS-->
					
					<div id="derechaS" class="c50l">							
					<form method="get" name="ff"></form>	
					<table width="98%" border="0" cellspacing="0" cellpadding="0" style="margin:1%; padding:0; "><tr><td colspan="2"><h2>Tesauro</h2></td></tr><tr><td width="97%" class="celTit" style="text-align:left; ">Voces:<br><select id="sMetodo"  style="width:99%; "><option value="1">Que Comience con...</option><option value="3">Que Contenga...</option><option value="2">Que Sea Igual a...</option></select><br><input id="voz" type="text" style="width:98%; margin:5px 0; "></td></tr><tr><td style="text-align:center; "><input class="boton" value="Buscar" onclick="buscaVoz()" type="button"><input class="boton" value="Limpiar" onclick="limpiaT()" type="button"></td></tr></table>						
						<div id="contador"><span id="txtCanV"></span><span id="canVoces"></span></div>
						<div id="listadoV"></div>		
					</div><!--derechaS-->				
				</div><!--class="subcolumns"-->
				
				
				
			
			
			
			
			
			
			
			
			
			
			
			
				
				  <!--<tr>
				    <td class="celTit">Demandado:</td>
				    <td><input name="demandado" type="text" class="texto" id="demandado" ></td>
			      </tr>
				
				
				
			</div><!--sonDatos-->
		</div><!--main-->
		
		<div id="sidebar">&nbsp;</div>
		
		<div id="footer"></div>
	</div><!--container-->
</body>
</html>
<script language="javascript" type="text/javascript">
var estado = leerCookie();
//alert(estado);
if(estado==false){
	document.f2.action="loguin.php";
	document.f2.submit();
}

var id = '<? echo $_GET[id]; ?>'
document.getElementById('id').value = id;
var sumario = '<? echo $_GET[sumario]; ?>'
document.getElementById('sumario').value = sumario;
setTimeout('muestraFallo()', 250);
setTimeout('buscaMat()', 500);
setTimeout('editaSum()', 750);
function borraSum(){
	document.getElementById('materia').value="0";
	document.getElementById('voces').value="";
	document.getElementById('texto').value="";
	
}

function cancelaSum(){
	document.f1.action="falloExiste.php";
	document.f1.submit();
}
</script>