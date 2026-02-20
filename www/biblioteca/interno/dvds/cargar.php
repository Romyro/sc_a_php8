<?php session_start(); ?>
<?php require_once('../../../Connections/juris_carga.php'); 

?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_sqlDvds = "SELECT MAX(id_dvd) FROM dvds";
$sqlDvds = mysql_query($query_sqlDvds, $juris_carga) or die(mysql_error());
$row_sqlDvds = mysql_fetch_assoc($sqlDvds);
$totalRows_sqlDvds = mysql_num_rows($sqlDvds);
?>
<?PHP
$titulo = $_POST["titulo"];
if($titulo!=""){
	$grabar = true;
	//echo "<br>titulo: ".$titulo."<br>";
	$autor = $_POST["autor"];
	//echo "<br>autor: ".$autor."<br>";
	$ubicacion = $_POST["ubicacion"];
	//echo "<br>ubicación: ".$ubicacion."<br>";
	$copias = $_POST["copias"];
	//echo "<br>copias: ".$copias."<br>";
	$formato = $_POST["formato"];
	//echo "<br>formato: ".$formato."<br>";
	$alta = date("YmdHis");
	
	//Conectar a la BD
	mysql_select_db($database_juris_carga, $juris_carga);
	//Armar Insert para BD dvds
	$SqlGrabarDvds = "INSERT INTO dvds (titulo, autor, ubicacion, copias, formato, alta)
	                        VALUES ('$titulo', '$autor', '$ubicacion', '$copias', '$formato', '$alta')";
	$ResultGrabarDvds = mysql_query($SqlGrabarDvds, $juris_carga);
	if(!mysql_error()){
		$GrabarDvds = true;
		$mensaje = "Grabación Exitosa";
		//Consultar el id_dvd dado a la grabación
		$query_ValorMaximo = "SELECT MAX(id_dvd) FROM dvds";
		$ValorMaximo = mysql_query($query_ValorMaximo, $juris_carga) or die(mysql_error());
		$row_ValorMaximo = mysql_fetch_assoc($ValorMaximo);
		$totalRows_ValorMaximo = mysql_num_rows($ValorMaximo);
		$Maximo = $row_ValorMaximo['MAX(id_dvd)'];
		//echo $Maximo;
		
		
		
		//Armar Insert para BD dvds_unidades
		$i=1;
		do{
			 
			$unidad = $Maximo.".".$i;
			//echo "<br>Unidad: ".$unidad."<br>";
			$SqlGrabUnidades = "INSERT INTO dvds_unidades (unidad, estado, id_dvd)
			                                       VALUES ('$unidad', 'disponible', '$Maximo')";
			$ResultGrabUnidades = mysql_query($SqlGrabUnidades, $juris_carga);
			if(!mysql_error()){
				$GrabUnidades = true;
			}else{
				$GrabUnidades = false;
				$mensaje2 = "ERROR al grabar - ".mysql_errno().": ".mysql_error();
			}
			
			$i= $i + 1;
			//echo $i;
		}while($i < $copias + 1);
		
	}else{
		$GrabarDvds = false;
		$mensaje = "ERROR al grabar - ".mysql_errno().": ".mysql_error();
	}
	
	
}
else{$grabar = false;}


?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
	<title>CARGAR VIDEO</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css" media="screen">
	<script language="javascript" type="text/javascript" src="funciones/js_funciones.js"></script>
</head>

<body>
<div id="contenedor">
   <div id="contenedorform">
   <form action="cargar.php" method="post" name="f1">
   <?php if($grabar==false){ ?>   
      <p class="titulo">Cargar Datos</p><br>
	  <!--<label>Identificador:</label><input name="identificador" type="text" class="texto" readonly="true" ><br>-->
	  <label>Título:</label><input name="titulo" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>
	  <label>Autor/es:</label><input name="autor" type="text" class="texto" onKeyPress="return Enter(this.form,event)"><br>	  
	  <label>Copias:</label><select name="copias">
	    <option value="1">1</option>
	    <option value="2">2</option>
	    <option value="3">3</option>
	    <option value="4">4</option>
	    <option value="5">5</option>
	    <option value="6">6</option>
	    <option value="7">7</option>
	    <option value="8">8</option>
	    <option value="9">9</option>
	    <option value="10">10</option>
	  </select><br>
	  <label>Formato:</label>
	  	<select name="formato">
	  	  <option value="D.V.D.">D.V.D.</option>
	  	  <option value="C.D.">C.D.</option>		
	  	</select><br>
	  <label>Ubicación:</label><input name="ubicacion" type="text" class="texto" onKeyPress="return Enter(this.form,event)" value="<?php echo ($row_sqlDvds['MAX(id_dvd)']+1); ?>">
	  <br><br>
	  <div align="center">
	  	<input name="grabar" type="button" class="boton" value="Grabar" onClick="ValidarCargar(this.form)"><input name="borrar" type="reset" value="Borrar" class="boton">
	  </div>	  
   <?php } ?>
   <?php if($grabar==true){ ?>
   		<?php		
			mysql_select_db($database_juris_carga, $juris_carga);
			$query_ConsultaDvds = "SELECT * FROM dvds, dvds_unidades WHERE dvds_unidades.id_dvd = dvds.id_dvd AND  dvds.id_dvd = $Maximo ";
			$ConsultaDvds = mysql_query($query_ConsultaDvds, $juris_carga) or die(mysql_error());
			$row_ConsultaDvds = mysql_fetch_assoc($ConsultaDvds);
			$totalRows_ConsultaDvds = mysql_num_rows($ConsultaDvds);		
		?>
   		<?php if(($GrabarDvds == true) AND ($GrabUnidades == true)){ ?>
			<div id="caja">
				<p class="mensaje">GRABACIÓN EXITOSA - IDENTIFICADOR VIDEO:&nbsp;&nbsp;<?php echo $row_ConsultaDvds['id_dvd']; ?></p><br>
				<p class="negrita"><?php echo strtoupper($row_ConsultaDvds['titulo']); ?></p>
				<p><span class="gris">Autor/es:&nbsp;&nbsp;</span><?php echo ucwords($row_ConsultaDvds['autor']); ?></p>
				<p><span class="gris">Ubicación:&nbsp;&nbsp;</span><?php echo strtoupper($row_ConsultaDvds['ubicacion']); ?>
				&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
				<span class="gris">Formato:&nbsp;&nbsp;</span><?php echo $row_ConsultaDvds['formato']; ?>
				&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;
				<span class="gris">Copias:&nbsp;&nbsp;</span><?php echo $row_ConsultaDvds['copias']; ?>
				</p><br>
				<?php do { ?>
					<label></label><p class="negrita"><span class="gris">&nbsp;Unidad:&nbsp;</span><?php echo $row_ConsultaDvds['unidad']; ?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="gris">Estado:&nbsp;</span><?php echo ucwords($row_ConsultaDvds['estado']); ?></p>
				<?php } while ($row_ConsultaDvds = mysql_fetch_assoc($ConsultaDvds)); ?>
				</p>
				<div align="center">
					<input name="aceptar" type="submit" value="Aceptar" class="boton">
				</div>
				
			</div><!--/caja-->
		<?php } else{ ?>
			<div id="caja">
				<p class="mensaje">ERROR AL GRABAR - Intente nuevamente</p>
				<div align="center">
					<input name="enviar" type="submit" value="Aceptar">
				</div>
			</div>
		<?php } ?>
   
   <?php } ?>
   </form>   
   </div><!--contenedorform-->
</div><!--contenedor-->
</body>
</html>
<?php
mysql_free_result($sqlDvds);

if($grabar==true){mysql_free_result($ConsultaDvds);}
/*
if($titulo!=""){
	if(!mysql_error()){mysql_free_result($ValorMaximo);}

}

//mysql_free_result($SqlGrabar);
*/
?>
<?php if($grabar==false){ ?> 
<script language="javascript" type="text/javascript">
f1.titulo.focus();

function Enter(form,e){
	var keycode;
	if(window.event) keycode = window.event.keyCode;
	else if (e) keycode = e.which;
	else return true;
	
	if(keycode == 13){
		ValidarCargar(form);
	}
}

</script>
<?php } ?>

