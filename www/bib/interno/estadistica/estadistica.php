<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">

	
      <!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
   
    <link rel="stylesheet" href="css/site.css">
    <link rel="stylesheet" href="rte/richtext.min.css">-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    <link href="css/base.css" rel="stylesheet">  
    <link href="css/grilla.css" rel="stylesheet">
    <!--<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script type="text/javascript" src="rte/jquery.richtext.js"></script>
	
	<script src="funciones/inicio.js"></script>        
        
        
    
    
    <link href="css/formulario.css" rel="stylesheet">
  -->
<style>
table{width:100%;  }
td{border:0px solid #000000; text-align:center; padding:5px; }
</style>
</head>

<body>
PRUEBA

<div id="main">

	<div class="row">
    	<div class="c10"><label for="aaaa">Año</label></div>
        <div class="c90"><input type="text" id="aaaa" maxlength="4"><button onClick="armarEst()">Estadística</button></div>
    </div>

<!--
    <table border="0" cellspacing="0" cellpadding="0">
        <thead>
            <tr>
                <td></td>
                <td>Ene.</td>
                <td>Feb.</td>
                <td>Mar.</td>
                <td>Abr.</td>
                <td>May.</td>
                <td>Jun.</td>
                <td>Jul.</td>
                <td>Ago.</td>
                <td>Sep.</td>
                <td>Oct.</td>
                <td>Nov.</td>
                <td>Dic.</td>
            </tr>    
        </thead>   
        <tbody id="filasMes">
            
        </tbody>
    
    </table>-->
    <div id="esMensual"></div>
</div>



<div id="prueba"></div>



<script>

$( document ).ready( function() {
	
	var hoy = new Date();
    var a = hoy.getFullYear();
	$("#aaaa").val(a);
	
	//armarEst();
});   


function armarEst(){
	
	var aaaa = $("#aaaa").val();
	
	var parametros = "funcion=armarEst";
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);	
	
	
	var response = null;
	response = $.ajax({
		data:  parametros,
		url:  'funciones/estadistica.php',
		type:  'POST',
		beforeSend: function () {	
			//$("#esRespuesta").html(buscando_loader); 
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){
			//buscando_loader.style.display = "none"				
			var resp = response; // 
			$("#esMensual").html(resp);
//			resp = resp.trim();
//			
//			if ( resp.trim()!= "" ) {
//				var re = resp.split("@@");					
//				if(re[0] > 0){
//					$("#sql").html(re[1]);
//					buscar("1",re[0],mostrar);				
//				} else {
//					$("#esRespuesta").html("Sin Coincidencias"); 
//					$("#sql").empty();
//				}
//				
//			} else { 
//				$("#esRespuesta").html("Sin Coincidencias"); 
//				$("#sql").empty();
//			}			
//			
		},		
               
    });

}


</script>
</body>
</html>
