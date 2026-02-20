<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php 
$hoy = date("Ymd");
$ff = '2007-07-26';
$t = strtotime($ff);
//echo "         ".$t;
$f = date('d-m-Y', $t);
//echo $f;
//echo date('d-m-Y', strtotime($ff));
?>
<?php
$currentPage = $_SERVER["PHP_SELF"];

$maxRows_Unidades = 9;
$pageNum_Unidades = 0;
if (isset($_GET['pageNum_Unidades'])) {
  $pageNum_Unidades = $_GET['pageNum_Unidades'];
}
$startRow_Unidades = $pageNum_Unidades * $maxRows_Unidades;

mysql_select_db($database_juris_carga, $juris_carga);
$query_Unidades = "SELECT *,
DATE_FORMAT(DATE_ADD(tyan_prestamos.f_prestamo, INTERVAL 7 DAY),'%d-%m-%Y') AS vencimiento FROM tyan_unidades, tyan_prestamos WHERE tyan_unidades.inventario = tyan_prestamos.inventario AND tyan_unidades.estado LIKE 'prestado' ORDER BY tyan_prestamos.f_prestamo";
$query_limit_Unidades = sprintf("%s LIMIT %d, %d", $query_Unidades, $startRow_Unidades, $maxRows_Unidades);
$Unidades = mysql_query($query_limit_Unidades, $juris_carga) or die(mysql_error());
$row_Unidades = mysql_fetch_assoc($Unidades);

if (isset($_GET['totalRows_Unidades'])) {
  $totalRows_Unidades = $_GET['totalRows_Unidades'];
} else {
  $all_Unidades = mysql_query($query_Unidades);
  $totalRows_Unidades = mysql_num_rows($all_Unidades);
}
$totalPages_Unidades = ceil($totalRows_Unidades/$maxRows_Unidades)-1;
/*
$id_ejemplar = $row_Unidades['id_ejemplar'];
mysql_select_db($database_juris_carga, $juris_carga);
$query_Ejemplares = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
$Ejemplares = mysql_query($query_Ejemplares, $juris_carga) or die(mysql_error());
$row_Ejemplares = mysql_fetch_assoc($Ejemplares);
$totalRows_Ejemplares = mysql_num_rows($Ejemplares);
*/



?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>LIBROS PRESTADOS</title>
<style type="text/css">
<!--
*  {
font-family:	Arial, Helvetica, sans-serif;
font-size:	12px;
height:	1px;
margin:	0px;
padding:	0px;
}

#slidemenubar, #slidemenubar2{
position:absolute;
border:1.5px solid black;
line-height:20px;
}
#contenedor  {
height:	auto;
margin:	0 auto;
padding:	1px;
text-align:	left;
width:	700px;
}

div.fila{
width:100%;
border-bottom-color:#CCCCCC;
border-bottom-style:solid;
border-bottom-width:1px;
height:14px;
}

.fila.a:{
	display:block;
	background-color:#99CC00;		
}
.fila a:visited{
color:#000000;
background-color:#FFFFFF;
text-decoration:none;
}

.fila a:active{
color:#000000;
background-color:#CCFF00;
text-decoration:none;
}
.fila a:hover {
	font-weight:bold;
	color:#4478AA;
	text-decoration:none;
}

div.encabezado{
width:100%;
color:#000000;
font-weight:bold;
border-bottom-color:#CCCCCC;
border-bottom-style:solid;
border-bottom-width:1px;
border-top-color:#CCCCCC;
border-top-style:solid;
border-top-width:1px;
background-color:#98B7D5;
}

div.inventario{
width:9%;
text-align:center;
color:#000000;
height:auto;
float:left;

}
div.obra{
}
div.obra, .icongroup1{
width:81%;
text-align:left;
padding-left:1%;
/*border-right-color:#999999;
border-right-style:solid;
border-right-width:1px;
border-left-color:#999999;
border-left-style:solid;
border-left-width:1px;*/
height:auto;
float:left;
color:#000000;

}
div.ver{
width:8.5%;
text-align:center;
height:auto;
float:right;
color:#0066FF;
/*text-decoration:underline;*/
}

.iconspan{
cursor:hand;
cursor:pointer;
/*font-weight: bold;*/
/*height:13px;*/
width:auto;
}
.icongroup1{
/*width:100%;*/
height:50px;
padding-left:30px;

}

.gris{
color:#666666;
font-weight:bold;
font-style:italic;
/*font-size:80%;*/
}
.Estilo3 {font-size: 11px}
A:link{color:#0000FF;text-decoration:underline;}
A:visited{color:#0000FF;text-decoration:underline;}
A:hover{color:#0000FF;text-decoration:underline;}
A:active{color:#0000FF;text-decoration:	underline;}
-->
</style>
	<script language="javascript1.2" type="text/javascript" src="funciones/js_menu.js"></script>
	<script type="text/javascript" src="funciones/switchcontent.js"></script>
	<script type="text/javascript" src="funciones/switchicon.js"></script>
</head>

<body>
<div id="contenedor">
<form name="form1" id="form1" method="post" action="">
  
  
  <div class="encabezado">
  	<div class="inventario" style="height:30px; ">Inv.</div>
	<div class="obra" style="height:30px; ">Obra</div>
	<div class="ver" style="height:30px; "></div>
  </div>
  
  <?php if($row_Unidades > 0){ ?>
<?php do { ?>
<?php
  		$id_ejemplar = $row_Unidades['id_ejemplar'];
		mysql_select_db($database_juris_carga, $juris_carga);
		$query_Ejemplares = "SELECT * FROM tyan_ejemplares WHERE tyan_ejemplares.id_ejemplar = $id_ejemplar";
		$Ejemplares = mysql_query($query_Ejemplares, $juris_carga) or die(mysql_error());
		$row_Ejemplares = mysql_fetch_assoc($Ejemplares);
		$totalRows_Ejemplares = mysql_num_rows($Ejemplares);

$queryString_Unidades = "";
if (!empty($_SERVER['QUERY_STRING'])) {
  $params = explode("&", $_SERVER['QUERY_STRING']);
  $newParams = array();
  foreach ($params as $param) {
    if (stristr($param, "pageNum_Unidades") == false && 
        stristr($param, "totalRows_Unidades") == false) {
      array_push($newParams, $param);
    }
  }
  if (count($newParams) != 0) {
    $queryString_Unidades = "&" . htmlentities(implode("&", $newParams));
  }
}
$queryString_Unidades = sprintf("&totalRows_Unidades=%d%s", $totalRows_Unidades, $queryString_Unidades);
  ?>  
      <div class="fila"><a href="#">
  	      <div class="inventario"><?php echo "<span style='color:#4476A8; '>".$row_Unidades['inventario']."</span>"; ?></div>
	      <div class="obra">
			<table width="100%"  border="0" cellspacing="0" cellpadding="0">
			  <tr>
				<td width="75%"><?php echo "<span style='color:#4476A8; '>".$row_Ejemplares['titulo']."</span>"; ?></td>
				<td width="25%">
					<?php 
						$v = strtotime($row_Unidades['vencimiento']);
						$v = date('Ymd',$v); 
						if($hoy > $v){echo "<span style='color:red; font-weight:bold; font-size:10px'>Vencido el: ".$row_Unidades['vencimiento']."</span>";}
						if($hoy == $v){echo "<span style='color:red; font-weight:bold; font-size:10px'>Vence hoy</span>";}
						if($hoy < $v){}
					?>	
				</td>
			  </tr>	
			  
			</table>

		  
		 
		  	
		  </div>
	      <div class="ver"><span id="faq<?php echo $row_Unidades['inventario']; ?>-title" class="iconspan"></span></div>
		  <br />
	    
		  <div class="inventario">&nbsp;</div>  
	    <div id="faq<?php echo $row_Unidades['inventario']; ?>" class="icongroup1">
		  <br />	
		  <table width="95%">
		  	<tr>
				<td style="background-color:#FFFFEA; "><hr />
					<span style="font-weight:bold; color:#005151 ">&nbsp;<?php echo date('d-m-Y', strtotime($row_Unidades['f_prestamo'])); ?>&nbsp;&nbsp;-&nbsp;&nbsp<?php echo $row_Unidades['nombre']; ?>&nbsp;&nbsp;-&nbsp;&nbsp;<?php echo $row_Unidades['cargo']; ?>&nbsp;&nbsp;-&nbsp;&nbsp;<?php echo $row_Unidades['domicilio']; ?>&nbsp;&nbsp;-&nbsp;&nbsp;<?php echo $row_Unidades['telefono']; ?></span><hr />
				</td>
			</tr>
		  	<tr><td>
				<?php if($row_Ejemplares['tomo']!=0 && $row_Ejemplares['tomo']!=''){ ?>
				<span class="gris" style="font-size:11px;">Tomo:&nbsp;<?php echo $row_Ejemplares['tomo']; ?></span><br />
				<?php } ?>
				<span class="gris" style="font-size:11px;">Autor/es:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row_Ejemplares['autor']; ?></span><br />
				<span class="gris" style="font-size:11px;">Editorial:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $row_Ejemplares['editorial']; ?></span><br />
				<span class="gris" style="font-size:11px;">Año:&nbsp;<?php echo $row_Ejemplares['ano']; ?>&nbsp;&nbsp;-&nbsp;&nbsp;</span><span class="gris" style="font-size:11px;">Páginas:&nbsp;&nbsp;&nbsp;<?php echo $row_Ejemplares['paginas']; ?></span>
			</td></tr>
				
		  </table>
		  
				
				
		  
					
					
					  	
	    </div>
		  <div class="ver" ></div>	
	</a>
    </div>
  
  <?php } while ($row_Unidades = mysql_fetch_assoc($Unidades)); ?>
  <table border="0" width="65%" align="center">
    <tr>
      <td width="17%" align="center"><?php echo ($startRow_Unidades + 1) ?> a <?php echo min($startRow_Unidades + $maxRows_Unidades, $totalRows_Unidades) ?> de <?php echo $totalRows_Unidades ?> </td>
      <td width="12%" align="center"><?php if ($pageNum_Unidades > 0) { // Show if not first page ?>
          <a href="<?php printf("%s?pageNum_Unidades=%d%s", $currentPage, 0, $queryString_Unidades); ?>">Primero</a>
          <?php } // Show if not first page ?>
      </td>
      <td width="12%" align="center"><?php if ($pageNum_Unidades > 0) { // Show if not first page ?>
          <a href="<?php printf("%s?pageNum_Unidades=%d%s", $currentPage, max(0, $pageNum_Unidades - 1), $queryString_Unidades); ?>">Anterior</a>
          <?php } // Show if not first page ?>
      </td>
      <td width="12%" align="center"><?php if ($pageNum_Unidades < $totalPages_Unidades) { // Show if not last page ?>
          <a href="<?php printf("%s?pageNum_Unidades=%d%s", $currentPage, min($totalPages_Unidades, $pageNum_Unidades + 1), $queryString_Unidades); ?>">Siguiente</a>
          <?php } // Show if not last page ?>
      </td>
      <td width="12%" align="center" ><?php if ($pageNum_Unidades < $totalPages_Unidades) { // Show if not last page ?>
          <a href="<?php printf("%s?pageNum_Unidades=%d%s", $currentPage, $totalPages_Unidades, $queryString_Unidades); ?>">&Uacute;ltimo</a>
          <?php } // Show if not last page ?>
      </td>
    </tr>
  </table>
  <?php } ?>
</form>
</div>
</body>
</html>
<?php
if($Unidades){mysql_free_result($Unidades);}
if($all_Unidades){mysql_free_result($all_Unidades);}
if($Ejemplares){mysql_free_result($Ejemplares);}
?>
<script type="text/javascript">

var faq=new switchicon("icongroup1", "div") //Limit scanning of switch contents to just "div" elements
faq.setHeader("<p style='font-size:10px;'> Ocultar </p>", "<p style='font-size:10px;'>Ver</p>") //set icon HTML
faq.collapsePrevious(true) //Allow only 1 content open at any time
faq.setPersist(false) //No persistence enabled
faq.defaultExpanded() //Set 1st content to be expanded by default
faq.init()



/*	.....................................................	*/

</script>
