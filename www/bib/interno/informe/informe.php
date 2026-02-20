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
    <link href="../estadistica/css/base.css" rel="stylesheet">  
    <link href="../estadistica/css/grilla.css" rel="stylesheet">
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


<table border="0" cellspacing="0" cellpadding="0">
    <thead>
        <tr>
            <td></td>
            <td>Doctrina</td>
            <td>Préstamos</td>
            <td>Boletín Diario</td>
            <td>Jurisprudencia</td>
            <td>Fallos Inicializados</td>
        </tr>    
    </thead>   
    <tbody id="lasFilas">
        <tr>
            <td>Ene.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Feb.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Mar.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Abr.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>May.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Jun.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Jul.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Ago.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Sep.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Oct.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Nov.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Dic.</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    
	</tbody>

</table>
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
		url:  'funciones/informe.php',
		type:  'POST',
		beforeSend: function () {
			//$("#esBoletin").html("Buscando, espere por favor...");
			if (response !== null) {response.abort(); }                   
		},
		success: function (response){
			
			var resp = response; alert(resp)
			//var r = resp.split("@@");
//			
//			// https://www.nicesnippets.com/blog/jquery-ui-datepicker-on-date-change-event-example
//			$("#datepicker").datepicker({minDate: -r[2]})
//    		$("#datepicker").datepicker( "setDate",new Date(r[1]) ); 
//			$("#esBoletin").html(resp);		
//			//alert(r[0]);
//			var mini = 	r[0].slice(0,4) + '/' + r[0].slice(4,6) + '/' + r[0].slice(6,8);
//			document.getElementById("cal_min").innerHTML = mini
//			cal_hoy();		   	
//			//buscarBoletin();
//			
			//scrollToAnchor('respuesta');
		},
               
    }); // response = $.ajax

}


</script>
</body>
</html>
