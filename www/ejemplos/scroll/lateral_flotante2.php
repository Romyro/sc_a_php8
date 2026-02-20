<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<title>Scroll Lateral</title>
    
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>   
    
<style>


* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, Helvetica, sans-serif;
  font-size: 16px;
}

.main { 
	padding: 10px 60px;
}

.main p {
	text-align: justify;
	padding: 15px; 
}

.main ul {
	padding: 15px;
}

.main ul li {list-style:none; }

.main ul li a { 
	color:#06F;
	text-decoration: none;
}

.main ul li a:hover { font-style:italic; color:#09F; }

.main ul li ul li{list-style:circle; }

.lateral_der,
.lateral_izq {
	width: 38px;
	padding: 1px;
	position: fixed;
	z-index: 1000; /* Asegura que el contenedor esté encima de otros elementos */
}

.lateral_der {
	right: 0;
	bottom: 10px;
}

.lateral_izq {
	left: 0;
	top: 50%;
	transform: translateY(-50%);
}

.lateral_der a,
.lateral_izq a {
	display:block;
	margin:1px 0;
	transition: 0.3s;
	text-decoration: none;
	line-height: 1;
	text-align: center;
	font-size: 16px;
	padding: 10px;
}

.lateral_der a {
	background-color:#9CF;
}

.lateral_izq a {
	background-color:#CFF;
}

.lateral_der a.inhabil,
.lateral_izq a.inhabil {
	display:none;
	color: #666;
}

</style>    
    

</head>

<body>

<div class="lateral_der">
    <a class="go-top"><i class="fa-solid fa-angles-up"></i></a>
    <a class="go-top inhabil"><i class="fa-solid fa-angles-up"></i></a>
    <a class="go-top-pantalla"><i class="fa fa-angle-up"></i></a>
    <a class="go-top-pantalla inhabil"><i class="fa fa-angle-up"></i></a>
    <a class="go-down-pantalla"><i class="fa fa-angle-down"></i></a>
    <a class="go-down-pantalla inhabil"><i class="fa fa-angle-down"></i></a>
    <a class="go-down"><i class="fa-solid fa-angles-down"></i></a>
    <a class="go-down inhabil"><i class="fa-solid fa-angles-down"></i></a>
</div><!--class="lateral_der"-->

<div class="lateral_izq">
    <a class="go-top"><i class="fa-solid fa-angles-up"></i></a>
    <a class="go-top inhabil"><i class="fa-solid fa-angles-up"></i></a>
    <a class="go-top-pantalla"><i class="fa fa-angle-up"></i></a>
    <a class="go-top-pantalla inhabil"><i class="fa fa-angle-up"></i></a>
    <a class="go-down-pantalla"><i class="fa fa-angle-down"></i></a>
    <a class="go-down-pantalla inhabil"><i class="fa fa-angle-down"></i></a>
    <a class="go-down"><i class="fa-solid fa-angles-down"></i></a>
    <a class="go-down inhabil"><i class="fa-solid fa-angles-down"></i></a>
</div><!--class="lateral_izq"-->

<div class="main">

	<button onClick="agregar()">Agregar Contenido</button>
    <br>
    <button onClick="sacar()">Eliminar Agregado</button>
    <br>
    <div id="mas"></div>
	<h1>Desplazamientos</h1>
    
    <ul>
    	<li><a href="https://www.jqueryscript.net/demo/Minimal-Back-To-Top-Functionality-with-jQuery-CSS3/" target="_blank">Ejemplo Básico</a></li>
        <li>Desplazamiento / Secciones 
        	<ul>
            	<li><a href="https://jquery-plugins.net/lenis-open-source-smooth-scroll-library" target="_blank">Lenis – Open Source Smooth Scroll Library</a> - 
                	<a href="https://lenis.darkroom.engineering/" target="_blank">Demo</a>
                </li>
                <li><a href="https://jquery-plugins.net/fullscreen-slider-with-wheel-touch-events" target="_blank">FullScreen Slider with Wheel/Touch Events</a> - 
                	<a href="https://ykob.github.io/fullscreen-slider/" target="_blank">Demo</a></li>
            	<li><a href="https://yitengjun.github.io/ukiyo-js/" target="_blank">Ej. 1</a></li>
            	<li><a href="https://blog.endeos.com/demo/fullpage/index.html" target="_blank">Ej. 2</a></li>
                <li><a href="https://tympanus.net/Development/ImageToContent/" target="_blank">Ej. 3</a></li>
            </ul>
        </li>
    </ul>

	
    <div id="inicio">
        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nunc sed lacus quis nisi vulputate tempor gravida ac urna. Nunc auctor rhoncus odio eu malesuada. Nam mauris diam, consectetur eget ipsum vel, efficitur consequat ipsum. Aenean accumsan venenatis purus sed iaculis. Nulla non consequat dolor. Sed eu molestie lectus. Sed eros libero, fringilla non fringilla sit amet, lacinia ac enim. Donec fringilla fringilla turpis. Integer auctor nisl a nisl venenatis dictum. Pellentesque placerat eros nisl. Sed sed lectus ac dolor fermentum varius quis consectetur est. Mauris porttitor nunc vitae dapibus lacinia. Suspendisse eu sapien vel dui tristique pharetra ac eget risus.</p>
        <p>Maecenas ac gravida urna, eget ornare justo. Vivamus porta, est sed condimentum ultrices, quam nibh venenatis diam, sit amet vulputate est nisl at arcu. Nullam condimentum in arcu mollis pretium. Suspendisse lobortis dolor nec ante consectetur, ac ullamcorper erat semper. Morbi malesuada quam at justo iaculis tincidunt. Pellentesque mollis turpis nec egestas viverra. Sed id tristique massa. Proin commodo sem aliquet nibh consequat, a laoreet eros efficitur. Sed erat nibh, vestibulum eget imperdiet quis, ornare a leo. Suspendisse pellentesque libero ac elit ullamcorper, sed pellentesque magna venenatis. Sed tempor odio nulla, vel convallis dui tincidunt eu.</p>
        <p>Nullam ac volutpat purus. Mauris scelerisque diam et felis efficitur dictum. Praesent volutpat malesuada nibh, eget pharetra urna. Curabitur ultrices nisi non metus dictum, ut fermentum ligula sollicitudin. Duis mattis non dui sit amet finibus. In hac habitasse platea dictumst. Ut ullamcorper, augue quis ullamcorper dapibus, metus mi faucibus lectus, lacinia aliquet neque eros fermentum dui. Sed fringilla sodales nulla, ac pharetra lorem convallis id. Donec viverra eleifend mi, in commodo lorem mollis non. Aenean sit amet arcu id erat lacinia fermentum nec ac mi.</p>
        <p>Suspendisse feugiat vulputate consectetur. In in imperdiet eros. Donec eget odio est. Fusce id laoreet justo, eu suscipit nunc. Mauris commodo dui sit amet tempor vestibulum. Mauris congue sed massa quis venenatis. Aliquam at lacus sapien. Aenean at ex sed nibh viverra porta quis quis dolor.</p>
        <p>Sed tincidunt ullamcorper tortor, ut sodales augue fermentum vel. Proin a ullamcorper mauris, non posuere sem. Sed vestibulum est non turpis vehicula, in sagittis sem mollis. Aenean mattis, tellus ut vehicula pellentesque, ante tellus varius sem, eget scelerisque augue libero vitae turpis. Aenean nec ipsum non neque scelerisque mattis. Integer vel tortor at ipsum fringilla hendrerit id vel est. Nulla odio urna, semper non justo in, imperdiet eleifend dui. Suspendisse vel sapien porta, vestibulum turpis id, maximus ante. Proin et metus et neque porttitor suscipit vel in sem. Aliquam nec vulputate enim, eget maximus eros. In eget risus a leo euismod consectetur. Nam sit amet arcu imperdiet, ullamcorper augue at, hendrerit nibh. Suspendisse pharetra pellentesque odio, et vestibulum arcu volutpat in. Quisque euismod, purus dignissim accumsan egestas, diam elit luctus dolor, sed molestie erat risus vitae massa. Aliquam ultricies dictum tortor ac molestie. Praesent tincidunt ultricies eleifend.</p>
        <p>Aenean maximus elit id est venenatis rhoncus. Ut id mollis risus, id maximus massa. Nulla condimentum elit nec nisi fringilla pellentesque. Pellentesque maximus dolor vel sem cursus, vitae porta lorem pellentesque. Praesent sit amet lacus at urna eleifend vulputate. Sed convallis arcu vel pretium viverra. Sed quis dignissim sapien.</p>
        <p>Morbi suscipit, ipsum quis tincidunt gravida, urna orci porttitor justo, non vehicula felis ex id nisi. Vestibulum ultricies posuere diam et tempus. Maecenas vel dignissim lorem, sed aliquam neque. Fusce facilisis vitae odio nec lobortis. Suspendisse quis consequat turpis. Morbi tempor varius sagittis. Vestibulum volutpat volutpat pellentesque. Nam quam lectus, efficitur ac nunc at, sollicitudin semper turpis. Duis vitae egestas ipsum, quis euismod neque. Fusce sed odio fringilla, aliquam est et, volutpat felis. Praesent tristique eros massa, eget sagittis turpis faucibus nec. Duis convallis diam ligula, non finibus dolor fermentum at. Nunc commodo lacus sed risus ornare consectetur. Aenean sodales vel elit eu placerat. Curabitur et pulvinar quam, eget ultrices ex.</p>
        <p>Donec nec tortor at risus scelerisque viverra at a nisl. Nunc at ligula dapibus, mattis nisi eget, faucibus nisl. Sed dignissim vulputate ipsum, nec consectetur est tincidunt at. Praesent mollis auctor orci vel bibendum. Fusce urna lectus, pharetra a ante sed, cursus gravida purus. Morbi ut tincidunt ante. Aenean ac massa vel odio varius convallis sit amet elementum purus. Praesent tincidunt sem lorem, id consequat ipsum faucibus non. Donec sagittis ac ante sit amet euismod. Nunc eu porttitor libero.</p>
        <p>Aenean in ipsum quis massa blandit consectetur. Donec mollis tempor tristique. Proin sed mi porttitor, bibendum sapien ut, lacinia mi. Vestibulum tincidunt, nibh ut luctus porta, ligula enim molestie lectus, porta ultricies arcu risus vitae lorem. Quisque enim mi, fringilla in tortor vel, lacinia mattis mi. Pellentesque eget nunc sed urna scelerisque pulvinar id et eros. Nam nulla libero, cursus quis iaculis non, tempus et nulla. In hac habitasse platea dictumst. Duis hendrerit, dui ultrices commodo vulputate, velit erat rhoncus neque, elementum venenatis sapien urna eleifend velit. Aenean felis nisi, imperdiet sed lectus et, gravida condimentum justo. Aliquam venenatis metus quis ante elementum, ut hendrerit sapien porttitor. Pellentesque iaculis congue massa pulvinar euismod. Vestibulum nec sem sit amet metus gravida consectetur. Sed blandit arcu urna, a venenatis risus faucibus id. Sed laoreet libero ante, sit amet dictum eros vulputate a. Donec non nisi at felis vestibulum cursus.</p>
        <p>Donec aliquet, nulla id eleifend elementum, diam turpis viverra justo, at auctor nulla ante vel quam. Suspendisse eget eleifend mauris. Curabitur eu lorem nunc. Quisque vitae blandit nibh. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam neque mauris, luctus eu dignissim sit amet, mollis sit amet quam. Donec consequat non mi at elementum. Donec sit amet augue rhoncus, pretium felis non, dignissim mauris.</p>
        <p>Aliquam aliquam malesuada eros nec faucibus. Nullam malesuada velit dui, in condimentum nunc efficitur sed. Ut volutpat consequat nunc, in consectetur purus maximus a. Nunc fermentum est sapien, at pretium ex blandit vel. Pellentesque id arcu felis. Etiam velit ante, cursus ut lacus venenatis, tempor dapibus tellus. Curabitur convallis, libero at sollicitudin aliquet, libero sem tempus velit, in finibus dui eros a sem. Sed sit amet maximus mi. Ut dictum aliquet augue in pulvinar. Donec molestie ex et viverra sodales. Ut lacinia magna libero, non scelerisque enim sagittis semper. Etiam pulvinar, justo ac congue tincidunt, nunc quam sodales sem, eget malesuada tortor arcu sit amet erat.</p>
        <p>Morbi turpis sapien, luctus ac placerat a, mollis molestie purus. Nunc massa turpis, pellentesque ut odio vel, ultricies auctor tellus. Nam quis massa imperdiet, porttitor leo eu, finibus nisl. Sed at mauris eu nisi blandit dapibus et ut eros. Vestibulum a magna bibendum, gravida tellus ut, accumsan purus. In viverra nec metus non egestas. Cras pellentesque placerat dui et mollis. Donec tortor lorem, congue et sollicitudin ut, convallis quis ex. Phasellus aliquet nulla non porttitor congue.</p>
        <p>Mauris et metus lacinia, accumsan orci a, molestie lacus. Fusce porttitor tempor nisi, quis mollis lacus sagittis vitae. Vivamus lacus dui, ultricies ut dictum vel, condimentum at tellus. Nam quis magna diam. Maecenas imperdiet mollis elit placerat venenatis. Nulla facilisi. Phasellus ut accumsan leo. Ut non mattis urna. Curabitur quis aliquet lorem, maximus porta nisi. Duis nisl quam, dictum ac lacinia at, porta vel est. Vivamus ullamcorper est felis, nec lacinia ex dapibus vitae. Etiam vehicula a lacus non auctor.</p>
        <p>Proin justo diam, efficitur non est quis, tincidunt auctor massa. Nulla lacus nisi, mattis non mollis eget, lacinia in odio. Nam molestie, orci eu consectetur condimentum, ligula nisl faucibus risus, non mollis nisi tortor ac nulla. Curabitur sit amet iaculis arcu, congue facilisis turpis. Quisque a cursus ex, eget tincidunt mi. Proin eget leo tristique, vehicula arcu id, faucibus justo. In pretium erat id nisi interdum dapibus. Quisque ultricies lacus eu justo pretium, vel facilisis ante ornare. Ut elementum sapien sit amet maximus hendrerit. Curabitur gravida leo ut dolor luctus malesuada. Nullam bibendum velit vel risus consectetur vulputate. Donec eu bibendum risus. Nullam euismod, orci condimentum pretium accumsan, lacus mauris accumsan lorem, sed efficitur libero tellus vitae nulla. Fusce et sollicitudin arcu. Nullam mattis ante eget lorem mollis laoreet. Aenean sem orci, posuere at hendrerit sed, placerat at neque.</p>
        <p>Nunc in dignissim velit. Duis posuere quis elit at viverra. Ut leo dolor, cursus id vulputate non, venenatis at enim. Maecenas sagittis euismod nunc. Aenean suscipit, arcu dictum laoreet placerat, ex lorem euismod odio, et ultricies lectus tellus nec lorem. Donec luctus eleifend nisl, eu vestibulum ante fringilla sed. Suspendisse congue velit vitae nisl sodales, id egestas sapien porttitor. Nam egestas sapien sed volutpat volutpat. Pellentesque gravida varius nisi, nec volutpat lorem pharetra sit amet. Nunc egestas pretium eros in hendrerit. Nunc nec nisl dictum, vehicula leo vitae, mollis eros. Aliquam erat volutpat.</p>
    </div>
</div>



<script>
$(document).ready(function() {

	var lastHeight = $(document).height();
	var lastWidth = $(document).width();

	setInterval(function() {
		var newHeight = $(document).height();
		var newWidth = $(document).width();

		if (newHeight != lastHeight || newWidth != lastWidth) {
		  lastHeight = newHeight;
		  lastWidth = newWidth;
		  alert("El tamaño del documento ha cambiado.");
		  actualizar_scroll();
	 	 // Aquí puedes agregar el código que deseas ejecutar cuando cambie el tamaño
		}
	}, 500); // Verifica cada 500 ms. Puedes ajustar el intervalo de tiempo según sea necesario.

	$(window).scroll(function() { actualizar_scroll(); });
	// Manejar el evento de clic para hacer scroll al inicio de la pagina
	$('.go-top').click(function() {
		$('html, body').animate({ scrollTop: 0 }, '300');		
	});

	// Manejar el evento de clic para hacer scroll hacia arriba solo una pantalla
	$('.go-top-pantalla').click(function() {
		var windowHeight = $(window).height(); 		
		var currentPage = Math.floor($(window).scrollTop() / windowHeight); 
		var y =  $(window).scrollTop() - $(window).height()
		$('html, body').animate({ scrollTop: y }, '300');		
	});

	// Manejar el evento de clic para hacer scroll hacia abajo solo una pantalla
	$('.go-down-pantalla').click(function() {
		var windowHeight = $(window).height(); //alert("windowHeight: " + windowHeight); 
		var currentPage = Math.floor($(window).scrollTop() / windowHeight);
		//alert("currentPage: " + currentPage);
		var scrollPosition = (currentPage) * windowHeight; // alert( "scrollPosition: +" + scrollPosition );
		var y =  $(window).scrollTop() + $(window).height(); // alert("y: " + y);
		$('html, body').animate({ scrollTop: y }, '300');			
	});

	// Manejar el evento de clic para hacer scroll hasta abajo
	$('.go-down').click(function() {
		$('html, body').animate({ scrollTop: $(document).height() - $(window).height() }, '300');
	});
		
});


function agregar(){
	var mas_text = "<p>Agregado</p>" + $("#inicio").html();
	$("#mas").html(mas_text);	
}

function sacar(){
	$("#mas").empty();
}



function actualizar_scroll(){

	// Boton hacer scroll al inicio de la página
		if ( $(this).scrollTop() > 50 ) { 
			$('.go-top').css("display","block");
			$('.go-top.inhabil').css("display","none");  
		} else { 
			$('.go-top').css("display","none");
			$('.go-top.inhabil').css("display","block");
		}
		
	//  Boton hacer scroll hacia arriba solo una pantalla	
		if ($(this).scrollTop() > 50 ) {
			$('.go-top-pantalla').css("display","block");
			$('.go-top-pantalla.inhabil').css("display","none");
		} else {
			$('.go-top-pantalla').css("display","none");
			$('.go-top-pantalla.inhabil').css("display","block");
		}
		
	//  Boton hacer scroll hacia abajo solo una pantalla
		if ( $(this).scrollTop() < $(document).height() - $(window).height() - 5 ) {
			$('.go-down-pantalla').css("display","block");
			$('.go-down-pantalla.inhabil').css("display","none");
		} else {
			$('.go-down-pantalla').css("display","none");
			$('.go-down-pantalla.inhabil').css("display","block");
		}
		
	// Boton hacer scroll al fin de la página
		if ( $(this).scrollTop() < $(document).height() - $(window).height() - 5 ) {
			$('.go-down').css("display","block");
			$('.go-down.inhabil').css("display","none");
		} else {
			$('.go-down').css("display","none");
			$('.go-down.inhabil').css("display","block");
		}
}

</script>




</body>
</html>