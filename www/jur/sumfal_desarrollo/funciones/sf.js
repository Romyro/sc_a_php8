$(function() {           
			
	// Obtener la cadena de consulta de la URL
	var queryString = window.location.search;
	
	// Crear un objeto URLSearchParams para analizar la cadena de consulta
	var params = new URLSearchParams(queryString); 
	// Obtener los valores codificado en base64de de los parámetros fallo y tabla
	var fallo = params.get('fallo');
	var sumario = params.get('sumario');
	var tabla = params.get('tabla');
	
	// Verificar si los parámetros están presentes
	if (fallo === null && sumario === null && accion === null) {
		console.log("No se encontraron los parámetros 'fallo', y 'tabla' en la URL.");
	} else {
		// Decodificar los valores en base64
		fallo = atob(fallo); 
		sumario = atob(sumario); 
		tabla = atob(tabla);
		//fallo = 4418;
		//tabla = "cor";
		console.log("Valor de 'fallo':", fallo);
		console.log("Valor de 'sumario':", sumario);		
		console.log("Valor de 'tabla':", tabla);
		
		verFal(fallo,sumario,tabla);		
	}
	
	
    // Detectar cuando TODAS las llamadas AJAX han finalizado
 /*   $(document).ajaxStop(function() {
        console.log("Todas las llamadas AJAX han terminado.");
        verificarInactividad();
				if ( sumario > 0 ){
					$(window).scrollTop($("#"+sumario).offset().top);
				}
    });

    // Detectar cuando ya no hay actividad en la página
    var actividad = false;

    $(document).on("click keypress mousemove ajaxStart", function() {
        actividad = true;
    });

    function verificarInactividad() {
        setTimeout(function() {
            if (!actividad) {
                console.log("No hay más actividad en la página.");
            }
            actividad = false;
        }, 2000); // Verifica después de 2 segundos sin eventos
    }
	
	*/
});


function crearQR(){
// Leer dirección web		
		var w = window.location.href;
		
		// Crear qr para pantalla PC y celular
		var qrcode = new QRCode("qrcode", {
			text: w,
			width: 120,
			height: 120,
			colorDark : "#000000",
			colorLight : "#ffffff",
			correctLevel : QRCode.CorrectLevel.H
		});
		
		var qrcode2 = new QRCode("qrcode2", {
			text: w,
			width: 120,
			height: 120,
			colorDark : "#000000",
			colorLight : "#ffffff",
			correctLevel : QRCode.CorrectLevel.H
		});	
		
}

// AJAX
var aj_verFal = null;
var aj_verSum = null;

function ajax_Abortar(){		
	 if ( aj_verFal  && aj_verFal.readyState !== 4) { aj_verFal.abort(); }
	 if ( aj_verSum  && aj_verSum.readyState !== 4) { aj_verSum.abort(); }
}



function verFal(fallo,sumario,tabla){	
	var parametros = "funcion=verFal";
	parametros+= "&fallo=" + encodeURIComponent(fallo);
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	parametros+= "&tabla=" + encodeURIComponent(tabla);

	aj_verFal = $.ajax({	
        data: parametros,
        url: 'funciones/sf.php',
        type: 'POST',
        beforeSend: function () {	
			//$("#modalTop").html("Buscando...");		
			//$("#modalBody").html(espere); 
        },
        success: function (response) {
            var resp = $.trim(response);
			var re = resp.split("@@"); // $pag_titulo."@@".$celular.$contenedor.$iFrame;
			
			document.title = re[0];
			
           
		   	$('body').append(re[1]); //return;
			crearQR();
			setTimeout(function () {
				
				
				
				// Verificar si existe un elemento con el ID "ifrm" y la clase "no_pdf"
				//var iFrame = document.querySelector('#ifrm.no_pdf');				
				// Si el elemento existed
				/*
				
				if( $('#ifrm.no_pdf').length ) {
					console.log('El elemento con ID "ifrm" y clase "no_pdf" SI existe.');
					
					//var iframe = document.getElementById("ifrm");
					

					/*try {
						// Obtiene el origen del iframe
        				var iframeHost = new URL(iframe.src).host;
        				var myHost = window.location.host;

        				if (iframeHost === myHost) {
            				console.log("✅ El iframe está en el mismo dominio y host.");
        				} else {
            				console.warn("⚠️ El iframe está en un dominio diferente.");
        				}
    				} catch (error) {
        				console.error("❌ No se puede acceder al contenido del iframe por restricciones de seguridad.");
    				}				
				}*/	
			}, 1000); /*// Execute something() 1 second later.*/
			/*
			setTimeout(function () {
				// Verificar si existe un elemento con el ID "ifrm" y la clase "no_pdf"
				//var iFrame = document.querySelector('#ifrm.no_pdf');				
				// Si el elemento existe
				if( $('#ifrm.no_pdf').length > 0 ) {
					
					
					console.log('El elemento con ID "ifrm" y clase "no_pdf" SI existe.');
					var iframeSrc = $("#ifrm").attr("src"); // Obtiene el src del iframe
   					var currentHost = window.location.hostname; // Obtiene el hostname de la página actual

					// Crear un elemento <a> temporal para extraer el hostname del iframe
					var link = document.createElement("a");
					link.href = iframeSrc;
				
					if (link.hostname === currentHost) {
						console.log("El iframe pertenece al mismo host.");
						var cuerpo = document.getElementById("ifrm").contentWindow.document.getElementsByTagName("body")[0];					
						var fallo = cuerpo.innerHTML; //alert(fallo); return;
						if ( fallo != "" ) {
							document.getElementById("elTexto").innerHTML = fallo;
							limpiarTags("elTexto");
							$("#ifrm.no_pdf").remove();	
							$(".cont_ifrm").remove();
						}
							
					
					
					
					} else {
						console.log("El iframe es de un host diferente.");
					}
					
					
					
					
					
					
												
				} else {
					console.log('El elemento con ID "ifrm" y clase "no_pdf" no existe.');
				}
						
			}, 1000); // Execute something() 1 second later.
			
			// Si corresponde mover scroll al sumario correspondiente
			if ( sumario > 0 ){
				$(window).scrollTop($("#"+sumario).offset().top);
			}
			
			*/
        } // success
    });
}



function verificarURL(url) {
  const xhr = new XMLHttpRequest();
  xhr.open('GET', url, true);

  xhr.onload = function() {
    if (xhr.status === 200) {
      alert('La URL existe y está accesible.');
    } else {
      console.error('La URL no existe o no es accesible.', xhr.status);
    }
  };

  xhr.onerror = function() {
    alert('Se produjo un error al verificar la URL.');
  };

  xhr.send();
}



function paginaTitulo(cara,expe){
	var tit = ""
	var C = cara.split(" ");
	tit = C[0] + " " + expe; 
	return tit;

}

function selCausa_neo(fallo,sumario,tabla){
	//alert("fallo= " + fallo); 
//	alert("sumario= " + sumario); 
//	alert("tabla= " + tabla);
//	return;
	var fa = btoa(fallo);
	var su = "";
	var ta = btoa(tabla);
	
	var url = 'sumfal.php?fallo=' + fa + '&tabla=' + ta;
	//alert(url);
// Abrir la nueva ventana
	window.open(url, fallo);
	
	
}

function ajustarIframe() {
    var iframe = document.getElementById("ifrm");

    if (!iframe) {
        console.warn("⚠️ El iframe no existe en la página.");
        return;
    }

    try {
        var contenidoAltura = iframe.contentWindow.document.body.scrollHeight;
        iframe.style.height = contenidoAltura + "px";
    } catch (error) {
        console.error("❌ No se puede acceder al contenido del iframe por restricciones de seguridad.");
    }
}


function limpiarTags(id){
	
	var o = document.getElementById(id);
	
	var aux = o.getElementsByTagName("*");
						
	  for(var i = 0; i < aux.length; i++){
		  aux[i].removeAttribute('style');
		  aux[i].removeAttribute('class');
		  aux[i].removeAttribute('lang');
		  aux[i].removeAttribute('align');
	  }
	
	
	
	var txtF = o.innerHTML;
	
	txtF  = txtF.replace(/þÿ/g, '');
	txtF  = txtF.replace(/\u00FE\u00FF/g, '');
	txtF  = txtF.replace(/\u00fe\u00ff/g, '');
	// Comillas UNICODE - UTF8
	txtF  = txtF.replace(/['"`]/g, '"');
	txtF  = txtF.replace(/\u0027/g, '"');
	txtF  = txtF.replace(/\u0022/g, '"');
	txtF  = txtF.replace(/\u2018/g, '"');
	txtF  = txtF.replace(/\u2019/g, '"');
	txtF  = txtF.replace(/\u201C/g, '"');
	txtF  = txtF.replace(/\u201D/g, '"');
	txtF  = txtF.replace(/\u201A/g, '"');
	txtF  = txtF.replace(/\u201E/g, '"');
	
	txtF = txtF.replace(/'\u2022'/g, '-');
	// Nº UNICODE - UTF8
	//txtF  = txtF.replace(/\u004e\u00ba/g, 'N&deg;');
	
	// Comillas ASCII
	
	txtF  = txtF.replace(/'&#x0027'/g, '"');
	
	txtF  = txtF.replace(/'&#254;&#255;'/g, '"');
	txtF  = txtF.replace(/'&#x0022'/g, '"');
	txtF  = txtF.replace(/'&#x2018'/g, '"');
	txtF  = txtF.replace(/'&#x2019'/g, '"');
	txtF  = txtF.replace(/'&#x201C'/g, '"');
	txtF  = txtF.replace(/'&#x201D'/g, '"');
	txtF  = txtF.replace(/'&#x201A'/g, '"');
	txtF  = txtF.replace(/'&#x201E'/g, '"');
	txtF  = txtF.replace(/'&#x201E'/g, '"');
	// Nº ASCII
	//txtF  = txtF.replace(/'&#78;&#186;'/g, 'N&deg;');
	txtF = txtF.replace(/'&#8226;'/g, '-');
	
	
	txtF = txtF.replace(/'&bull;'/g, '-');
	txtF = txtF.replace(/•/g, '-');
	
	// tag <h1>
	txtF  = txtF.replace(/<h1/g, '<p');
	txtF  = txtF.replace(/<\/h1/g, '</p');
	
	// tag <meta>
	var me = new RegExp('<'+'meta'+'[^><]*>|<.'+'meta'+'[^><]*>','g');
	txtF  = txtF.replace(me, '');
	// tag <font>
	var fo = new RegExp('<'+'font'+'[^><]*>|<.'+'font'+'[^><]*>','g');
	txtF  = txtF.replace(fo, '');
	// tag <span>
	var sp = new RegExp('<'+'span'+'[^><]*>|<.'+'span'+'[^><]*>','g');	
	txtF  = txtF.replace(sp, '');	
	// tag <ol>
	var ol = new RegExp('<'+'ol'+'[^><]*>|<.'+'ol'+'[^><]*>','g');	
	txtF  = txtF.replace(ol, '');	
	// tag <ul>	  
	var ul = new RegExp('<'+'ul'+'[^><]*>|<.'+'ul'+'[^><]*>','g');	
	txtF  = txtF.replace(ul, '');	
	// tag <li>	  
	var li = new RegExp('<'+'li'+'[^><]*>|<.'+'li'+'[^><]*>','g');	
	txtF  = txtF.replace(li, '');	
	// tag <table>
	var tab = new RegExp('<'+'table'+'[^><]*>|<.'+'table'+'[^><]*>','g');		
	txtF  = txtF.replace(tab, '');	
	
	var espacios = new RegExp('&nbsp;','g');
	txtF  = txtF.replace(espacios, '');	
	
	var espacios2 = new RegExp('<p>[\s]','g');
	txtF  = txtF.replace(espacios2, '');	
	
	document.getElementById(id).innerHTML = txtF;
	
	
	var pie = txtF.search('id="pie"');
	if(pie > 0 ){
		$("#pie").remove();
	}
	/*
	// tag <style>
	var st = new RegExp('<'+'style'+'[^><]*>|<.'+'style'+'[^><]*>','g');
	document.getElementById(id).innerHTML = document.getElementById(id).innerHTML.replace(st, '');
	*/


}
/*	
function ver_mas_sucesores(enlace){	
    var fila = $(".mas_sucesores");
    // var enlaceIcono = $(this).find('i'); // Seleccionamos el icono dentro del enlace actual
	const icon = $(enlace).find('i');
    // Cambiar la clase del icono
    icon.toggleClass('fa-square-plus fa-square-minus');
    if (fila.css("display") === "none") {
       // fila.show();
	   fila.css("display","block");
       // enlaceIcono.removeClass("fa-square-plus").addClass("fa-square-minus");
    } else {
		fila.css("display","none");
      //  fila.hide();
      //  enlaceIcono.removeClass("fa-square-minus").addClass("fa-square-plus");
    }
}
*/

