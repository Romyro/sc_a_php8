<?php
error_reporting(E_ALL);
session_set_cookie_params(18000);
session_start();
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">  
    <link href="../css/grilla.css" rel="stylesheet">
    
 	<script language="javascript" type="text/javascript" src="../funciones/ajax.js"></script>
    <!--<script language="javascript" type="text/javascript" src="../funciones/login.js"></script>
	<script language="javascript" type="text/javascript" src="../funciones/menu.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/prestamos.js"></script>-->
	<title>NEO BOLETA</title>
	
<style>

*{margin:0; padding:0; box-sizing:border-box; font-family: Arial, Helvetica, sans-serif; font-size:100%;   }

body{
	width:70%; 
	margin:0 auto;
	background-color:#FFFFFF;   
	color:#000000;
}

::before, ::after{box-sizing:inherit;}

.row::after{content: ""; display: table; clear: both; }

.izq{text-align:left; padding:0px 10px; }
.cen{text-align:center; }
.der{text-align:right; }

.imagen{height:auto; vertical-align:middle; border:0; }


#contenedor{
	/*width:21cm; min-height:29.7cm;	
	width:16cm; min-height:20px;
    padding: 0.2cm 0.5cm 0.2cm 0.5cm;
    margin: 0.2cm 0.5cm;*/
    border: 1px solid #000000;
	padding:0.5cm 1cm;
}

.eti{font-weight:bold; font-size:12px; }

#top{text-align:center; margin-bottom:0.5cm;  }

#top p.bib{font-size:30px; font-weight:bold; padding:30px 30px 5px 30px; border-bottom:3px solid #C0C0C0; }
#top p.subt{font-size:12px; font-weight:normal; padding:5px 30px 3px 30px; }

h1{display:block; padding: 10px 10px; }

.encabezado{border-bottom:1px solid #000000; }

.linea{padding:5px 0; vertical-align:middle; border-bottom:1px dotted #000;}

#sonUnidades{margin-bottom:20px; }

.userprint{border-top:1px dotted #000000; }


#esUsuario{padding:10px 5px 0px 5px; }
#esFecha{padding:1px 5px 5px 0px; border-bottom:1px solid #000000; }

#esFirma{margin-top:50mm; margin-bottom:5 padding-top:5mm; font-size:14px; border-top:2px dotted solid; display:table-cell; }

/*
#encabezado{border-bottom:2px solid #000000; }
#esUsuario, #esFecha, .sublista{font-size:14px; }
.sublista div eti{font-weight:normal; }
.tit{font-weight:bold; }
#esUsuario div div a, #esFirma label{font-size:13px; font-weight:normal; }
#esFirma{text-align:center; }
#top p.bib{font-size:30px; font-weight:bold; margin:30px 30px 5px 30px; border-bottom:3px solid #C0C0C0; padding:1px 0 10px 0; }
#top p.subt{font-size:12px; font-weight:normal; margin:5px 30px 10px 30px;padding:1px 5px 1px 5px; }
*/
@media screen{
	
	
	/*/body{width:780px; margin:0; padding:0; }
	#contenedor{width:780px; margin:5px auto; padding:5px; border:1px solid silver; }
	#top{margin:5px 0 0 0; }
	#encabezado{margin:10px 0 0 0; padding:5px 5px 5px 5px; padding:5px; }
	#sonUnidades{padding:5px 0 5px 0; }
	#esUsuario{margin:5px 0 0 0;  padding:5px 0 5px 0; border-top:1px solid silver; }
	#esFecha{padding:5px 10px; margin:10px 0 5px 0; text-align:right; border-top:3px solid silver; }
	.sublista{width:98%; overflow:hidden; text-align:left; padding:0.5% 1%; border-bottom:1px solid silver; font-weight:bold;  }
	#esFirma label{margin:30px auto; border-top:2px dotted #000000; display:block; width:30%; }*/
	
}

@contenedor{size:A4; } 


@media print{
html, body {width: 210mm; height: 297mm; }

#contenedor{border:1px solid #000000; width:90%; margin:0.1cm auto; padding:0.5cm 1cm; }
#top{margin:0 0 0.5cm 0; padding:0; }
.encabezado{margin:0.1cm 0 0 0; padding:0.2cm 0 0.1cm 0; }

#sonUnidades{padding:0.5cm 0 ; margin:0.1cm 0 0 0;    }

.userprint{border-top:2px dotted #000000; }

#esFirma{margin-top:50mm; margin-bottom:5 padding-top:5mm; font-size:14px; border-top:2px dotted solid; display:table-cell; }
/*#esUsuario{padding:0.5cm 0.5cm; }
#esFecha{padding:0.5cm 0.5cm 0.1cm 0.5cm; text-align:right; vertical-align:bottom; vertical-align:text-bottom; }
.sublista{width:98%; overflow:hidden; text-align:left; padding:0.2cm 0.2cm; border-bottom:1.5px solid silver; font-weight:bold;  }

*/


a{background:white; color:black; text-decoration:none; }
h1, h2, h3 {background:white; color:black; padding-bottom:1px; border-bottom:1px solid gray;}


#top p.bib{font-size:30px; font-weight:bold; margin:30px 30px 5px 30px; border-bottom:3px solid #C0C0C0; padding:1px 0 10px 0; }
#top p.subt{font-size:12px; font-weight:normal; margin:5px 30px 10px 30px;padding:1px 5px 1px 5px; }

}


</style>
	
</head>

<body id="esbody">
  <div id="contenedor">
      
      <div id="top">
          <img src="images/escudo200x130.png">
          <p class="bib">Biblioteca Jur&iacute;dica Poder Judicial</p>
          <p class="subt">En las condiciones establecidas en la acordada 21088 de la Suprema Corte de Justicia, recibí en calidad de préstamo las siguientes obras:</p>
      </div>
      
      <h1>PRESTAMOS</h1>
      
          
      <div class="row encabezado">
          <div class="c10 izq">Inv.</div>
          <div class="c10 izq">Ubi.</div>
          <div class="c80 izq">Unidad</div>
      </div>
          
      
      <div id="sonUnidades"></div><!--sonUnidades-->
      
      
      <div class="row userprint">
          <div id="esUsuario" class="c90">Usuario</div>      
          <div class="c10">&nbsp;</div>   
      </div>
      
       <div id="esFecha" class="der">Fecha</div>
      
      
      
      <div class="row">
      	<div class="c33">&nbsp;</div>
        <div id="esFirma" class="c34 cen"><span class="eti">Firma</span></div>
        <div class="c33">&nbsp;</div>
      </div>
      
      
  
  </div><!--contenedor-->

<?php if(!isset($_GET['idsP'])){?> <script language="javascript" type="text/javascript">var idsP = ''; </script> 
<?php } else if($_GET['idsP']!=""){ ?>
	<script language="javascript" type="text/javascript">var idsP = '<?php echo $_GET['idsP']; ?>'; </script>
<?php } ?>

<?php if(!isset($_GET['idC'])){?> <script language="javascript" type="text/javascript">var idC = ''; </script> 
<?php } else if($_GET['idC']!=""){ ?>
	<script language="javascript" type="text/javascript">var idC = '<?php echo $_GET['idC']; ?>'; </script>
<?php } ?>


<script language="javascript" type="text/javascript">
	//alert(idsP);  alert(idC);

if(idsP != ""  && idC != ""){
	var parametros = "funcion=armarBoleta";
	parametros+= "&idsP=" + encodeURIComponent(idsP);
	parametros+= "&idC=" + encodeURIComponent(idC);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/prestamos.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$('buscando').style.display = "none";
			// $si."@@".$no."@@".$idsP;
			var resp = ajax.responseText;// alert(resp);  return;			
			var r = resp.split("@@");		
			$('sonUnidades').innerHTML = r[0];
			$('esUsuario').innerHTML = r[1];
			$('esFecha').innerHTML = r[2];
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		//return;
	}//else{alert("No se pudo crear la instancia");}  	
}//(fecha!="" && id_usuario!="" && idsP!="")

	





 
</script>

</body>
</html>
