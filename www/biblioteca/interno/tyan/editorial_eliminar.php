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
//echo $id_editorial;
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
<title>ELIMINAR EDITORIAL</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
</head>

<body>
<div id="contenedor">
	<form name="form" id="form" method="post">
		
<table width="100%"  border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td class="titulo">ELIMINAR EDITORIAL</td>
    <td><div align="right"></div></td>
  </tr>
  <tr><td colspan="2"><hr></td></tr>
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
    <td><div align="center"><a href="editorial_eliminar.php?letra=a">A</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=b">B</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=c">C</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=d">D</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=e">E</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=f">F</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=g">G</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=h">H</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=i">I</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=j">J</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=k">K</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=l">L</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=m">M</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=n">N</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=o">O</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=p">P</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=q">Q</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=r">R</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=s">S</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=t">T</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=u">U</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=v">V</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=w">W</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=x">X</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=y">Y</a></div></td>
    <td><div align="center"><a href="editorial_eliminar.php?letra=z">Z</a></div></td>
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
<input name="letr" type="hidden" class="texto" value="<?php echo $letra; ?>">
		<?php if($totalRows_bEditoriales>0){ ?> 
		<div class="scroll" style="height:340px; ">
		<table width="100%"  border="0" cellspacing="0" cellpadding="0">
          <?php do { ?>
          <tr>
            <td colspan="2"><hr></td>
          </tr>
          <tr>
      		<td width="72%"><?php echo strtoupper($row_bEditoriales['editorial']); ?><input name="textfield" type="hidden" class="texto" value="<?php echo $row_bEditoriales['id_editorial']; ?>">
			</td>
      		<td width="28%"><div align="center"><a href="#" onClick="borraEditorial(<?php echo $row_bEditoriales['id_editorial']; ?>)">Eliminar</a></div>
			
			</td>
          </tr>
          <?php } while ($row_bEditoriales = mysql_fetch_assoc($bEditoriales)); ?>
  		  <tr>
    		<td colspan="2"><hr></td>
          </tr>
		</table>
		</div>
		
		<?php }
		if($letra!="" AND $totalRows_bEditoriales==0){ ?><div class="azul"><br>&nbsp;&nbsp;&nbsp;&nbsp;NO EXISTEN COINCIDENCIAS</div><?php } ?><br>
		
		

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

function borraEditorial(id_editorial){	
	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		url="funciones/php_editorial.php?id_editorial=" + id_editorial +"&funcion=borrarEditorial";
		//alert(url);
		XMLHttp.open("POST", url, true)
		XMLHttp.onreadystatechange=eBorrarEditorial;
		XMLHttp.send(null)
	}else{alert("ERROR de Conexión - No se puede crear la instancia");}		
	
}

function eBorrarEditorial(){
	var resp;
	var letr = form.letr.value;	
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText; //alert(resp);return;
		if(resp==1){
			alert("ELIMINACIÓN EXITOSA");
			form.action="editorial_eliminar.php?letra="+letr;
			form.submit();
		}else{alert(resp);}		
	}
}




</script>