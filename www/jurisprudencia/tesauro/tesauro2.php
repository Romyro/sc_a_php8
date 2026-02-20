<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html><head>
    <meta http-equiv="content-type" content="text/html; charset=iso-8859-1">
    <title>TESAURO</title>

    <style type="text/css">
        body {
            margin:0;
        	padding:0;
        }
		
		#contenedor{
		width:96%;
		margin:0 1% 1% 1%;
		padding:1% 1% 1% 1%;
		}
		
		#esElegido{
		 background-color:#EDF5FF;
		 height:100px;
		 padding:1%;
		 width:97.8%;
		 border:1px solid #808080;
		 margin:2px 0 0 0;
		}
		
		label{
			font-size:85%;			
			/*color:#666666;*/
		}
		
		.ficha{
			height:220px;
			overflow:auto;
		}
		
		.ul01{margin:0 0 0 80px;}
		li{
			margin:0 0 0 20px;
			padding:0 0 0 1px;
		}
		#txtElegido{
			height:72px;
			width:98%;
			overflow:scroll;			
		}
		
		.boton{
		width:98%;
		}
		
		.label{
			color:#999999;
			font-weight:bold;
			font-size:80%;
		}
		
		#buscaT2, #adelanteT2, #atrasT2{
			width:12%;			
		}
		#txtTab2{width:40%; }
	</style>
	
	<link rel="stylesheet" type="text/css" href="css/fonts-min.css" />
	<link rel="stylesheet" type="text/css" href="css/tabview.css" />
	
	<script type="text/javascript" src="funciones/yahoo-dom-event.js" ></script>
	<script type="text/javascript" src="funciones/element-beta-min.js"></script>
	<script type="text/javascript" src="funciones/tabview-min.js"></script>	
	<script type="text/javascript" src="funciones/ajax.js"></script>
	<script type="text/javascript" src="funciones/tesauro.js"></script>

</head>

<body class="yui-skin-sam">
<div id="contenedor">
	<h1>TESAURO</h1>
	<!--
	<div class="exampleIntro">
		<p>Distintos M&eacute;todos de B&uacute;squeda</p>				
	</div>
	-->
	<div id="demo" class="yui-navset">
		<ul class="yui-nav">
			<li><a href="#tab1" onClick="muestra()"><em>B&uacute;squeda por Voz</em></a></li>
			<li class="selected"><a href="#tab2" onClick="muestra()"><em>Tesauro Jur&iacute;dico</em></a></li>
			<!--<li><a href="#tab3" onClick="armaT3()"><em>Ver Todas</em></a></li>	-->
			<li><a href="#tab3" onClick="oculta()"><em>Ayuda - Leer</em></a></li>	
		</ul>            
		
	  <div class="yui-content">
			<div id="tab1">
				<br>
				<label>Ingresar Voz:&nbsp;&nbsp;</label>
                <input name="txtTVoz" type="text" id="txtTVoz" onKeyUp="buscaVoz()">				
              	<br>
				<hr>
				<script language="javascript" type="text/javascript">
					document.getElementById('txtTVoz').focus();
				</script>
				<div id="vocesT1" class="ficha"></div>
			</div><!--tab1-->
			
			<div id="tab2">
				<br>                
				<select name="sMetodo" size="1" id="sMetodo">
                  <option value="1" selected>Que Comience...</option>
                  <option value="2">Que Sea Igual...</option>
                  <option value="3">Que Contenga...</option>
                </select>				
				<input name="txtTab2" type="text" id="txtTab2">
				<input name="buscaT2" type="button" id="buscaT2" onClick="buscaT2()" value="Buscar">
                <input name="atrasT2" type="button" id="atrasT2" onClick="atrasT2()" value="Retroceder" disabled>
				<input name="adelanteT2" type="button" id="adelanteT2" onClick="adelanteT2()" value="Avanzar" disabled>
                <!--<input name="hSemillero" type="hidden" id="hSemillero">
                <input name="hRetro" type="hidden" id="hRetro" value="0">-->
              	<hr>
				<div id="vocesT2" class="ficha"></div>
			</div><!--tab2-->
			
			<div id="tab3">
			  <h2>USO DEL TESAURO</h2>	
			  <p>
				  El Tesauro Jur&iacute;dico se encuentra organizado en facetas que responden a un &aacute;rea tem&aacute;tica espec&iacute;fica 
				  (Derecho Civil, Derecho Penal, Bienestar Social, Salud P&uacute;blica, etc.).<br>
				  Esta relaci&oacute;n se indica con la notaci&oacute;n <em><strong>Materia</strong></em>.<br>
				  En ocasiones, una voz puede ser clasificada en dos o m&aacute;s facetas.
				  Por las caracter&iacute;sticas del sistema de recuperaci&oacute;n utilizado.			  </p>
			  
			  <p>
				  <strong>Relaciones Jer&aacute;rquicas</strong><br>
				  Se dan entre t&eacute;rminos que est&aacute;n subordinados unos a otros conceptualmente. Son relaciones rec&iacute;procas
				  que se expresan a trav&eacute;s de <em><strong>T&eacute;rminos Gen&eacute;ricos</strong></em> y <em><strong>T&eacute;rminos Espec&iacute;ficos</strong></em>.			 </p>
		  	 <p>
			 	<em><strong>T&eacute;rmino Gen&eacute;rico</strong></em><br>
		  		Esta relaci&oacute;n indica el T&eacute;rmino Gen&eacute;rico al cual est&aacute; subordinado conceptualmente el 
	    		descriptor buscado. 
				Permite determinar el nivel inmediato superior en el cual se encuentra clasificada la voz elegida.			 </p>
			 
			 <p>
				<em><strong>T&eacute;rminos Espec&iacute;ficos</strong></em><br>
				Es la relaci&oacute;n inversa del T&eacute;rmino Gen&eacute;rico. Indica el primer nivel hacia abajo de especificidad del descriptor. 
				Se trata de los t&eacute;rminos espec&iacute;ficos que se encuentran asociados al t&eacute;rmino buscado.			 </p>
			<p>
				<em><strong>T&eacute;rminos Relacionados</strong></em><br>
				El Tesauro Jur&iacute;dico tambi&eacute;n prev&eacute; relaciones de tipo horizontal. 
				El <em><strong>T&eacute;rmino Relacionado</strong></em> sirve de gu&iacute;a en la b&uacute;squeda tem&aacute;tica.
				Es una alternativa que se le ofrece al usuario cuando el tema que busca se 
				relaciona conceptualmente con otro.<br>
				Estas relaciones le sugieren que tambi&eacute;n realice su b&uacute;squeda por otras voces que, 
				si bien no guardan una relaci&oacute;n jer&aacute;rquica (g&eacute;nero-especie), 
				tienen una vinculaci&oacute;n conceptual con el descriptor objeto de la b&uacute;squeda.<br>
				La utilizaci&oacute;n del <em><strong>T&eacute;rmino Relacionado</strong></em> permite ampliar o restringir el universo de la
				b&uacute;squeda tem&aacute;tica.			</p>
			<p>
				<em><strong>T&eacute;rminos Relacionados Documentalmente</strong></em><br>
				Los documentos de la base de datos, adem&aacute;s de contener terminolog&iacute;a jur&iacute;dica, 
				poseen voces del lenguaje nojur&iacute;dico. Se trata de voces que a pesar de no 
				pertenecer intr&iacute;secamente al &aacute;mbito del Derecho cobran relevancia a partir 
				de su asociaci&oacute;n con un descriptor jur&iacute;dico.			</p>
			<p>
				<strong>Relaciones de Sinonimia</strong><br>
				<em><strong>Use</strong></em><br>
				  Esta notaci&oacute;n es la que precede a todo t&eacute;rmino elegido 
				  como preferido respecto de otros que expresan conceptos iguales, 
				  similares o de equivalencia funcional a los efectos de recuperar 
				  informaci&oacute;n pertinente.</p>
				  <p><em><strong>Usado Por</strong></em><br>
				  Es la notaci&oacute;n inversa de Use y expresa un sin&oacute;nimo, cuasisin&oacute;nimo u otro concepto de equivalencia funcional.<br> 
				  Se trata de voces a las que se les otorg&oacute; el car&aacute;cter de no preferidas y remiten a las preferidas.			</p>
		 </div>		
	    </div>
	</div>
  <div class="yui-navset"><!--yui-content--></div>
<!--demo-->
	
	<script>
		(function() {
			var tabView = new YAHOO.widget.TabView('demo');
		
			YAHOO.log("The example has finished loading; as you interact with it, you'll see log messages appearing here.", "info", "example");
		})();
	</script>
	
	<div id="esElegido">		
		<div style="float:left; width:74.5%; ">
			<label>Voces Seleccionadas</label>					
			<textarea name="txtElegido" cols="" rows="" id="txtElegido"></textarea>
		</div>
		<div style="float:right; width:25.5%; ">
			<br>
            <input name="botAceptaT" type="button" class="boton" id="botAceptaT" value="Aceptar" onClick="aceptaT()" >			
          <br>
			<input name="botBorraT" type="button" class="boton" id="botBorraT" value="Borrar" onClick="borraT()">
			<br>
			<input name="botCancelaT" type="button" class="boton" id="botCancelaT" value="Cancelar" onClick="cancelaT()">
		</div>
	</div>
	<!--
	<div id="tMateria" style="margin:0 0 0 5px; ">Materia</div>
	<div id="tGerarquico" style="margin:0 0 0 10px; ">Gerarquico</div>
	<div id="tDt" style="margin:0 0 0 15px; ">DT</div>
	<div id="tUp" style="margin:0 0 0 20px; ">Usado Por</div>
	<div id="tTE" style="margin:0 0 0 25px; ">Término Específico</div>
	<div id="tTRD" style="margin:0 0 0 30px; ">Término Relacionado Documentalmente</div>
	<div id="tDa" style="margin:0 0 0 35px; ">Descriptor Asociado</div>
	<div id="tTr" style="margin:0 0 0 40px; ">Término Relacionado</div>
	-->
	
</div><!--contenedor-->	

<script language="javascript" type="text/javascript">

window.onload = function(){		
	document.getElementById('txtTab2').onkeypress = salto; 
}

function salto(event){
	var evento = window.event || event;
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;	
	if(tecla==13){buscaT2(); }
	else{return true; }
}

</script>

</body>
</html>

