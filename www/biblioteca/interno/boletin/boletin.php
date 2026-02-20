<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');
if(isset($_SESSION['permiso']) && $_SESSION['permiso'] == "si"){
	if(isset($_SESSION['user']) && $_SESSION['user'] != ""){}
}else{header('Location: http://www2.jus.mendoza.gov.ar/biblioteca/interno/login.php'); exit;}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
    <link href="../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link href="../base/css/base.css" rel="stylesheet">
	<link href="css/boletin.css" rel="stylesheet">
    
	<script language="javascript" type="text/javascript" src="../base/funciones/ajax.js"></script>	
    <script language="javascript" type="text/javascript" src="../base/funciones/base.js"></script>	
    <!--<script language="javascript" type="text/javascript" src="../base/funciones/boletin.js"></script>-->
    <script language="javascript" type="text/javascript" src="funciones/richtext.js"></script>
    
    
    
	
	<!--<script type="text/javascript" src="calendario/calendar.js" src="../calendario/calendar.js"></script>
	<script type="text/javascript" src="../calendario/calendar-es.js"></script>
	<script type="text/javascript" src="../calendario/calendar-setup.js"></script>		
	<link rel="stylesheet" type="text/css" media="all" href="../calendario/calendar-blue.css" title="win2k-cold-1" />
    -->
    
	<title>NEO BOLETIN</title>
	
<style>

#mV{display:none; }
#menuV #mV li{
  margin:1% 4%; 
  padding:2% 1% 2% 5%; 
  background-color:#66FFFF; 
  background-color:#4F4F4F;
  border:1px inset #000000; 
  border: 1px outset #666;
  border-color:#997A00;
  list-style-type:none;
}
#menuV #mV li a{color:#FFF; text-decoration:none; }
</style>

	
</head>

<body id="esbody">


<a  id="arriba"></a>
<button onclick="topFunction()" id="irArriba" title="Go to top"><i class="fas fa-caret-square-up"></i></button>		

<div class="header row" ><a href="#"><img class="imagen" src="../base/images/logo_biblio.png" width="432" height="87"></a></div>

<div id="navbar"></div>


<div id="content" class="content">	
			  
	<ul class="breadcrumb">
		<li><a href="http://www2.jus.mendoza.gov.ar/biblioteca/interno/index.php">Biblioteca</a></li>
		<li>Boletín Diario</li>
	</ul>
    
	<div id="dofa">
    	<a id="lDoc" href="#">Doctrina</a>
        <a id="lFal" href="#">Fallos</a>
    </div><!--dofa-->
    
    
    
    <div class="row">
		<div id="Izq" class="c20">				
			<div class="sidebar" id="menuV">
            	<ul id="mV">
                    <li><a id="es"></a></li>
                    <li><a id="lCargar" href="#">Cargar</a></li>
                    <li><a id="lModificar" href="#">Modificar</a></li>
                    <li><a id="lEliminar" href="#">Eliminar</a></li>
                    <li><a id="lConsultar" href="#">Consultar</a></li>		
				</ul>
            </div>
		</div><!--Izq -->
		<div id="Der" class="c80">
                  
			<h3 id="esTit">titut</h3>   
        
            <div id="esCargar" class="container">	
            	<!--<form name="RTEDemo" action="boletin.php" method="post" onsubmit="return submitForm();">		
                <div class="row" id="dFec" >			
                    <div class="c15 der"><div class="subcr"><label>Bolet&iacute;n Fecha:</label></div></div>
                    <div class="c75"><div class="subc"><input type="text" id="fecha" readonly ></div></div>
                    <div class="c10"><div class="subcl"><input type="button" id="lanzador" class="x" value=".."></div></div>
                </div>-->
                
                <!--DOCTRINA-->
                <!--<div class="row" id="dTit" >
                    <div class="c15 der"><div class="subcr"><label>T&iacute;tulo:</label></div></div>
                    <div class="c75"><div class="subc">
                        <textarea name="titulo" cols="" rows="3" id="titulo"></textarea>			
                    </div></div>
                    <div class="c10"><div class="subcl"><input type="button" onclick="borra('titulo')" class="x" value="X"></div></div>
                </div>
                            
                <div class="row" id="dAut" >
                    <div class="c15 der"><div class="subcr"><label>Autor:</label></div></div>
                    <div class="c75"><div class="subc"><input type="text" id="autor"></div></div>
                    <div class="c10"><div class="subcl"><input type="button" onclick="borra('autor')" class="x" value="X"></div></div>
                </div>-->
                <!--FIN DOCTRINA-->
                
                <!--FALLOS-->
                <!--div class="row" id="dNum" >
                    <div class="c15 der"><div class="subcr"><label>N&uacute;mero:</label></div></div>
                    <div class="c75"><div class="subc"><input type="text" id="numero"></div></div>
                    <div class="c10"><div class="subcl"><input type="button" onclick="borra('numero')" class="x" value="X"></div></div>				
                </div>			
                
                <div class="row" id="dCar" >
                    <div class="c15 der"><div class="subcr"><label>Car&aacute;tula:</label></div></div>
                    <div class="c75"><div class="subc"><input type="text" id="caratula"></div></div>
                    <div class="c10"><div class="subcl"><input type="button" onclick="borra('caratula')" class="x" value="X"></div></div>				
                </div>		
                
                
                
                <div class="row" id="dVocB">		
                    <div class="c15 der"><div class="subcr">&nbsp;</div></div>
                    <div class="c75"><div class="subc">					
                            <input type="button" name="negrita" value="B" onClick="instag('b')" class="xx" style="font-weight:bold; ">	
                            <input type="button" name="subrayado" value="U" onClick="instag('u')" class="xx" style="text-decoration:underline; ">
                            <input type="button" name="italica" value="I" onClick="instag('i')" class="xx" style="font-style:italic; ">
                            <input type="button" name="link" value="Link" onClick="inslink()" class="xx">
                    </div></div>
                    <div class="c10"><div class="subcl">&nbsp;</div></div>				
                
                </div>
                
                <div class="row" id="dVoc" >				
                    <div class="c15 der"><div class="subcr"><label>Voces:</label></div></div>
                    <div class="c75"><div class="subc">
                        <textarea name="voces" cols="" rows="3" id="voces"></textarea>
                    </div></div>
                    <div class="c10"><div class="subcl"><input type="button" onclick="borra('voces')" class="x" value="X"></div></div>				
                </div>	
                
                <div class="row" id="dOri" >
                    <div class="c15 der"><div class="subcr"><label>Origen:</label></div></div>
                    <div class="c75"><div class="subc"><input type="text" id="origen"></div></div>
                    <div class="c10"><div class="subcl"><input type="button" onclick="borra('origen')" class="x" value="X">
                    </div>
                    </div>				
                </div>
                <!--FIN FALLOS-->
                <!--            
                <div class="row" id="dEdi" >
                    <div class="c15 der"><div class="subcr"><label>Editorial:</label></div></div>
                    <div class="c75">
                      <div class="subc">
                        <input type="text" id="editorial">
                      </div>
                    </div>
                    <div class="c10"><div class="subcl"><input type="button" onclick="borra('editorial')" class="x" value="X">  <a class="ayuda" onclick="return false;" onmouseout="return hideTip();" onmouseover="return tooltip(edit);" href="#">?</a></div></div>
                </div>
                            
                <div class="row" id="dEnl" >
                    <div class="c15 der"><div class="subcr"><label>Enlace:</label></div></div>
                    <div class="c75"><div class="subc"><input type="text" id="enlace"></div></div>
                    <div class="c10"><div class="subcl"><input type="button" onclick="borra('enlace')" class="x" value="X"></div></div>				
                </div>
                
                <div class="row" id="dTex" style="padding-left:30px;" ><label>Texto:</label></div>
            
                <div id="esIfr" class="row">
                    
                    <script language="JavaScript" type="text/javascript">
                            initRTE("images/", "", "css/");//Usage: initRTE(imagesPath, includesPath, cssFile)
                            //Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
                            writeRichText('rte1', '', 500, 200, true, false);				
                    </script>
                </div>		
                
                <div class="row" id="dBot" >
                    <div class="subcc">
                        <input type="button" id="bGrabar" class="boton" >
                        <input type="button" id="bLimpiar" value="Limpiar" class="boton" onClick="limpiar()">
                        <input type="button" id="bCancelar" value="Cancelar" class="boton" onClick="cancela()">	
                    </div>
                    <p>&nbsp;</p>				
                </div>			
            </form>-->
            </div><!--esCargar-->
            
            <div id="esListado">esListado</div><!--esListado-->	
            
      
		</div><!--Der -->	
	</div>


	<div id="pie">
		<p><b>Biblioteca Martín Zapata - Informática Documental<br></b>Desarrollo y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p>
	</div>

</div><!--id=content-->
<script>

var mybutton = document.getElementById("irArriba");	
var navbar = document.getElementById("navbar");
var sticky = navbar.offsetTop;
function verUsuario(){if($('esUsuario')){$('esUsuario').innerHTML = '<?php echo $_SESSION['user']; ?>'; } }





if($('lDoc').addEventListener){
	$('lDoc').addEventListener("click",menuI);		
	$('lFal').addEventListener("click",menuI);	
}else if($('lDoc').attachEvent){
	$('lDoc').attachEvent("onclick",menuI); 
	$('lFal').addEventListener("click",menuI);	
}



function menuI(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); //return;
	
	$('mV').style.display = "block";
	
	var t = ""
	if(id=="lDoc"){t = "DOCTRINA"; }
	if(id=="lFal"){t = "FALLO"; }
	$('es').innerText = t;
	
	
	
	
	
}

</script>

<?php 

?>



</body>
</html>