<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
$letra = $_GET['letra'];
//$letra = $_POST['letra'];
if($letra!=""){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bAutores = "SELECT * FROM tyan_autores WHERE tyan_autores.apellido LIKE '$letra%' ORDER BY tyan_autores.apellido";
	$bAutores = mysql_query($query_bAutores, $juris_carga) or die(mysql_error());
	$row_bAutores = mysql_fetch_assoc($bAutores);
	$totalRows_bAutores = mysql_num_rows($bAutores);
	$id_autor="";
}
$id_autor = $_POST[id_autor];
//echo $id_autor;
if($id_autor!=""){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bAutores = "SELECT * FROM tyan_autores WHERE tyan_autores.id_autor LIKE '$id_autor'";
	$bAutores = mysql_query($query_bAutores, $juris_carga) or die(mysql_error());
	$row_bAutores = mysql_fetch_assoc($bAutores);
	$totalRows_bAutores = mysql_num_rows($bAutores);
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>MODIFICAR AUTOR</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		<br>
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="titulo">MODIFICAR AUTOR</td>
    <td><div align="right">        &nbsp;&nbsp;&nbsp;&nbsp;</div></td>
  </tr>
  <tr>
    <td colspan="2"><hr></td>
  </tr>
</table>

		
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    <td width="3%">&nbsp;</td>
    </tr>
  <tr>
    <td><div align="center"><a href="autor_modificar.php?letra=a">A</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=b">B</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=c">C</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=d">D</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=e">E</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=f">F</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=g">G</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=h">H</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=i">I</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=j">J</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=k">K</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=l">L</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=m">M</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=n">N</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=o">O</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=p">P</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=q">Q</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=r">R</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=s">S</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=t">T</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=u">U</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=v">V</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=w">W</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=x">X</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=y">Y</a></div></td>
    <td><div align="center"><a href="autor_modificar.php?letra=z">Z</a></div></td>
    </tr>
  <tr>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    <td>&nbsp;</td>
    </tr>
</table>	
		<?php if($totalRows_bAutores>0){ ?> 
		<div class="scroll" style="height:330px; ">
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
          <?php do { ?>
         
          <tr>
      		<td width="72%"><?php echo strtoupper($row_bAutores['apellido']); ?>&nbsp;&nbsp;<?php echo ucwords($row_bAutores['nombre']); ?><input name="textfield" type="hidden" class="texto" value="<?php echo $row_bAutores['id_autor']; ?>">
			</td>
      		<td width="28%"><div align="center"><a href="#abajo" onClick="modificar(<?php echo $row_bAutores['id_autor']; ?>)">Modificar</a></div>
			
			</td>
          </tr>
		  <tr>
    		<td colspan="2"><hr></td>
          </tr>
          <?php } while ($row_bAutores = mysql_fetch_assoc($bAutores)); ?>
  		  
		</table>
		<?php }
		if($letra!="" AND $totalRows_bAutores==0){ ?><div class="azul"><br>&nbsp;&nbsp;&nbsp;&nbsp;NO EXISTEN COINCIDENCIAS</div><?php } ?><br>
		<a name="abajo"></a>
		<div id="capa1" style="position:static;visibility:hidden" align="center">
		<input name="id_autor" type="hidden" class="texto" id="id_autor">
			<label>Apellido:</label><input name="apellido" type="text" class="texto" id="apellido"><br>
			<input name="h_apellido" type="hidden" class="texto" id="h_apellido">
			<label>Nombre:</label><input name="nombre" type="text" class="texto" id="nombre"><br><br>
			<input name="h_nombre" type="hidden" class="texto" id="h_nombre">
 			<div align="center">
				<input name="grabar" type="button" class="boton" id="grabar" value="Grabar" onClick="validar()">
				<input name="cancelar" type="button" class="boton" id="cancelar" value="Cancelar" onClick="cancela()">
			</div>
		</div>
		</div><!--scroll--->
	</form>



</div><!--contenedor-->
</body>
</html>
<?php
if($bAutores){mysql_free_result($bAutores);}
?>

<script type="text/javascript" language="javascript">
function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}


function modificar(id_autor){
	mostrar();	
	form.id_autor.value=id_autor;
	XMLHttp = crearInstancia();
	if(XMLHttp){
		url="funciones/php_autor.php?id_autor=" + id_autor + "&funcion=bAutor";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBAutor;
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
}

function eBAutor(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		var vect = new Array();
		vect = resp.split("@");
		apellido=vect[0];		
		nombre=vect[1];		
		form.apellido.value=Acentos(apellido);
		form.h_apellido.value = form.apellido.value;
		form.nombre.value=Acentos(nombre);
		form.h_nombre.value = form.nombre.value;
	    //document.getElementById("respuesta").innerHTML=resp;
		//mostrar();
	}
}

function cancela(){
	form.apellido.value="";
	form.nombre.value="";
	ocultar();
}
function mostrar(){
document.getElementById('capa1').style.visibility="visible";
}
function ocultar(){
document.getElementById('capa1').style.visibility="hidden";
} 

function Acentos(cade){
	//cade = "HAY &aacute;cento; m&aacute;s de uno"
	cade = cade.replace(/&aacute;/g, "á");
	cade = cade.replace(/&eacute;/g, "é");
	cade = cade.replace(/&iacute;/g, "í");
	cade = cade.replace(/&oacute;/g, "ó");
	cade = cade.replace(/&uacute;/g, "ú");
	cade = cade.replace(/&Aacute;/g, "Á");
	cade = cade.replace(/&Eacute;/g, "É");
	cade = cade.replace(/&Iacute;/g, "Í");
	cade = cade.replace(/&Oacute;/g, "Ó");
	cade = cade.replace(/&Uacute;/g, "Ú");
	//alert(cade);
	return cade;
}

function validar(){
	var apellido = form.apellido.value;
	var nombre = form.nombre.value;
	var h_apellido = form.h_apellido.value;
	var h_nombre = form.h_nombre.value;
	var id_autor = form.id_autor.value;
	var valido = false;
	if(apellido==""){
		valido=false;
		alert("ERROR: Ingresar Apellido");
		form.apellido.focus;
		return;
	}else{
		valido=true;
		if(nombre==""){
			validar=false;
			alert("ERROR: Ingresar Nombre");
			form.nombre.focus();
			return;
		}
	}
	if(valido==true){
		XMLHttp = crearInstancia();
		if(XMLHttp){
			url="funciones/php_autor.php?id_autor=" + id_autor + "&apellido=" + apellido + "&nombre=" + nombre + "&h_apellido=" + h_apellido + "&h_nombre=" + h_nombre + "&funcion=mAutor";
			//alert(url);
			
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eMAutor;
			XMLHttp.send(null)
			
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}			
	}
}

function eMAutor(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;		
		//alert(resp);
		var vect = new Array();
		vect = resp.split("@");
		var valor = vect[0];
		var apellido = vect[1];
		var nombre = vect[2];
		if(valor==1){
			alert("MODIFICACIÓN EXITOSA");
			form.action = 'autor_modificar.php';
			form.submit();
		}else{
			alert("ERROR: Autor No Modificado");
		}
			
		/*
		var vect = new Array();
		vect = resp.split("@");
		apellido=vect[0];
		nombre=vect[1];
		form.apellido.value=Acentos(apellido);
		form.nombre.value=Acentos(nombre);
	    //document.getElementById("respuesta").innerHTML=resp;
		//mostrar();
		*/
	}
}

</script>