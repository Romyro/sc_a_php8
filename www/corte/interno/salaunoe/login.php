<?php
session_start();
//print_r($_SESSION); exit;
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <link href="../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="../../../biblioteca/interno/base/css/base.css"  rel="stylesheet">
	<link href="../../../biblioteca/interno/base/css/modal.css" rel="stylesheet">
    
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>	
    <!--<script language="javascript" type="text/javascript" src="base/funciones/base.js"></script>	
    <script language="javascript" type="text/javascript" src="base/funciones/login.js"></script>-->
	<title>LOGIN</title>
	
<style>
</style>

	
</head>

<body id="esbody">


<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="base/images/logo_biblio.png" width="432" height="87"></a></div>

<div id="navbar"> </div>


<div id="content" class="content">	
			  
	<ul class="breadcrumb">
		<li><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/index.php">Biblioteca</a></li>
		<li>Interno</li>
        <li>INGRESAR</li>
	</ul>

    


<div id="id01" class="modal">  
	<form id="f1" class="modal-content animate"  method="post" action="funciones/loguin.php">
	<div class="imgcontainer">
		<span onclick="document.getElementById('id01').style.display='none'" class="close" title="Close Modal">&times;</span>
		<img src="base/images/avatar.png" alt="Avatar" class="avatar">
	</div>

    <div class="container mod">
      <div class="row">
      	<div class="c10 der"><label for="uname">Usuario</label></div>
        <div class="c90"><input type="text" placeholder="Ingresar Usuario" id="uname" name="uname" required></div>
      </div>
	  
      <div class="row">
      	<div class="c10 der"> <label for="psw">Contraseña</label></div>
        <div class="c90"><input type="password" placeholder="Ingresar Contraseña" id="psw" name="psw" required></div>
      </div>
        
      <div class="row" >
      	<div class="c10 der"></div>
	  	<div class="c90 cen"><button id="esLogin" type="submit" class="bmod">Login</button> <button type="button" class="bmod" onClick="document.getElementById('id01').style.display='none'">Cancelar</button></div>
      	
	  </div>
    </div>
  </form>
</div>

<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>

</div><!--id=content-->



<?php if(isset($_SESSION['permiso']) && $_SESSION['permiso'] == 'si') {?>
	<script language="javascript" type="text/javascript">document.getElementById('id01').style.display='none';</script>
<?php }else{ ?>
<script language="javascript" type="text/javascript">document.getElementById('id01').style.display='block';</script>
<?php } 
?>



<script>

var mybutton = document.getElementById("irArriba");	
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;

//function verUsuario(){if($('esUsuario')){$('esUsuario').innerHTML = '<?php //echo $usuario." | ".$ip; ?>'; } }
</script>

<?php 
//echo "ver: ".$_SESSION['loggedin']; 
print_r($_SESSION);
?>



</body>
</html>