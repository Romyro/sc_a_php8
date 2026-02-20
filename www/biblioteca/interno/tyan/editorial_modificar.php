<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
$letra = $_GET['letra'];
if($letra!=""){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEditoriales = "SELECT * FROM tyan_editoriales WHERE tyan_editoriales.editorial LIKE '$letra%' ORDER BY tyan_editoriales.editorial";
	$bEditoriales = mysql_query($query_bEditoriales, $juris_carga) or die(mysql_error());
	$row_bEditoriales = mysql_fetch_assoc($bEditoriales);
	$totalRows_bEditoriales = mysql_num_rows($bEditoriales);
	$id_editorial="";
}
$id_editorial = $_POST[id_editorial];
if($id_editorial!=""){
	mysql_select_db($database_juris_carga, $juris_carga);
	$query_bEditoriales = "SELECT * FROM tyan_editoriales WHERE tyan_editoriales.id_editorial LIKE '$id_editorial'";
	$bEditoriales = mysql_query($query_bEditoriales, $juris_carga) or die(mysql_error());
	$row_bEditoriales = mysql_fetch_assoc($bEditoriales);
	$totalRows_bEditoriales = mysql_num_rows($bEditoriales);
}

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>MODIFICAR EDITORIAL</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="titulo">MODIFICAR EDITORIAL</td>
    <td><div align="right"></div></td>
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
    <td><div align="center"><a href="editorial_modificar.php?letra=a">A</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=b">B</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=c">C</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=d">D</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=e">E</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=f">F</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=g">G</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=h">H</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=i">I</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=j">J</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=k">K</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=l">L</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=m">M</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=n">N</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=o">O</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=p">P</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=q">Q</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=r">R</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=s">S</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=t">T</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=u">U</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=v">V</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=w">W</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=x">X</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=y">Y</a></div></td>
    <td><div align="center"><a href="editorial_modificar.php?letra=z">Z</a></div></td>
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
		<?php if($totalRows_bEditoriales>0){ ?> 
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
          <?php do { ?>
          <tr>
            <td colspan="2"><hr></td>
          </tr>
          <tr>
      		<td width="72%"><?php echo strtoupper($row_bEditoriales['editorial']); ?><input name="textfield" type="hidden" class="texto" value="<?php echo $row_bEditoriales['id_editorial']; ?>">
			</td>
      		<td width="28%"><div align="center"><a href="#abajo" onClick="modificar(<?php echo $row_bEditoriales['id_editorial']; ?>)">Modificar</a></div>
			
			</td>
          </tr>
          <?php } while ($row_bEditoriales = mysql_fetch_assoc($bEditoriales)); ?>
  		  <tr>
    		<td colspan="2"><hr></td>
          </tr>
		</table>
		<?php }
		if($letra!="" AND $totalRows_bEditoriales==0){ ?><div class="azul"><br>&nbsp;&nbsp;&nbsp;&nbsp;NO EXISTEN COINCIDENCIAS</div><?php } ?><br>
		<a name="abajo"></a>
		<div id="capa1" style="position:static;visibility:hidden" align="center">
		<input name="id_editorial" type="hidden" class="texto" id="id_editorial">
			<label>Editorial:</label><input name="editorial" type="text" class="texto"><br>
			<br>
			<div align="center">
				<input name="grabar" type="button" class="boton" id="grabar" value="Grabar" onClick="validar()">
				<input name="cancelar" type="button" class="boton" id="cancelar" value="Cancelar" onClick="cancela()">
			</div>
		</div>

	</form>
</div><!--contenedor-->
</body>
</html>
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


function modificar(id_editorial){
	mostrar();	
	form.id_editorial.value=id_editorial;
	XMLHttp = crearInstancia();	
	if(XMLHttp){
		url="funciones/php_editorial.php?id_editorial=" + id_editorial + "&funcion=bEditorial";
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBEditorial;
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}			
}

function eBEditorial(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert(resp);
		var vect = new Array();
		vect = resp.split("@");
		editorial=vect[0];
		form.editorial.value=Acentos(editorial);
	}
}

function cancela(){
	form.editorial.value="";	
	ocultar();
}
function mostrar(){
document.getElementById('capa1').style.visibility="visible";
}
function ocultar(){
document.getElementById('capa1').style.visibility="hidden";
} 

function Acentos(cade){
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
	return cade;
}

function validar(){
	var editorial = form.editorial.value;	
	var id_editorial = form.id_editorial.value;
	var valido = false;
	if(editorial==""){
		valido=false;
		alert("ERROR: Ingresar Editorial");
		form.editorial.focus;
		return;
	}else{valido=true;}
	if(valido==true){
		XMLHttp = crearInstancia();
		if(XMLHttp){
			url="funciones/php_editorial.php?id_editorial=" + id_editorial + "&editorial=" + editorial +"&funcion=mEditorial";
			XMLHttp.open("POST", url, true)
			XMLHttp.onreadystatechange=eMEditorial;
			XMLHttp.send(null)
		}else{alert("ERROR de Conexión - No se puede crear la instancia");}			
	}
}

function eMEditorial(){
	var resp;
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;				
		var vect = new Array();
		vect = resp.split("@");
		var valor = vect[0];
		var editorial = vect[1];		
		if(valor==1){
			alert("MODIFICACIÓN EXITOSA");
			form.action = 'editorial_modificar.php';
			form.submit();
		}else{
			alert("ERROR: Editorial No Modificada");
		}		
	}
}

</script>
<?php
if($bEditoriales){mysql_free_result($bEditoriales);}
?>