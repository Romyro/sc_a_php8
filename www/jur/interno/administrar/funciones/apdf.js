function aPdfAll() {
	
	// Esta función pasa a pdf los datos de la causa y los sumarios; 
	// también, en caso de existir, texto del fallo en página web
	
    var doc = new jspdf.jsPDF('portrait', 'px', 'a4');
    var marginLeft = 42; // Márgen izquierdo
    var marginRight = 42; // Márgen derecho
	var marginTop = 42; // Margen superior
    var marginBottom = 42; // Márgen inferior
    var maxWidth = 440 - marginLeft - marginRight; // Ancho máximo disponible

//  doc.setLineWidth(0.5);
//  doc.line(5, 20, 440, 20); 

    var finalY = doc.lastAutoTable.finalY || 20; 

    doc.autoTable({ 
        startY: finalY + 20,
        html: '#laCausa',
        styles: { cellPadding: 3, fontSize: 11 },
        theme: 'plain', 
    });

    finalY = doc.lastAutoTable.finalY; 

    doc.autoTable({
        startY: finalY + 20,
        html: '#losSumarios',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });
	
	finalY = doc.lastAutoTable.finalY + 20; 	
	
	if ( !document.getElementById('elTexto') ){
		// Verificar si existe un elemento con el ID "ifrm" y la clase "si_pdf"
		var iFrame = document.querySelector('#ifrm.si_pdf');				
		// Si el elemento existe
		if (iFrame) { 
			var src = iFrame.src;
			doc.setFontSize(11);
			// Establecer el color del enlace
			doc.setTextColor(0, 0, 255); // Azul
			// Agregar el enlace al PDF
			doc.textWithLink('Fallo Completo', 35, finalY, { url: src, target: '_blank' }); 
		}
		
	} else {
		// Dibuja línea
		doc.setLineWidth(0.5);
		doc.line(5, finalY, 440, finalY);    
		// Establecer el tamaño de letra en 12px
		doc.setFontSize(9);
		// Obtener el contenido HTML que deseas convertir en PDF
		var elTexto = document.getElementById('elTexto');
		
		// Convertir el contenido HTML en texto
		var texto = elTexto.innerText || elTexto.textContent;
	
		// Calcular el ancho y alto del área de texto
		var anchoTexto = doc.internal.pageSize.width - (marginLeft + marginRight);
		var altoTexto = doc.internal.pageSize.height - (marginTop + marginBottom);
	
		// Dividir el texto en líneas que se ajusten al ancho y alto del área de texto
		var lineasTexto = doc.splitTextToSize(texto, anchoTexto, altoTexto);
	
		// Variable para rastrear la posición vertical actual
		var posicionVertical = finalY + marginTop; // la ultima posición de la última tabla + margen superior
		// Iterar sobre las líneas de texto y agregarlas al PDF
		for (var i = 0; i < lineasTexto.length; i++) {
			// Agregar las líneas de texto al PDF comenzando desde la posición (margen, posicionVertical)
			doc.text(marginTop, posicionVertical, lineasTexto[i]);
			// Calcular la posición vertical para la próxima página
			posicionVertical += doc.getLineHeight() / doc.internal.scaleFactor;
			// Verificar si es necesario pasar a la siguiente página
			if (posicionVertical > doc.internal.pageSize.height - marginTop) {
				// Agregar una nueva página al PDF
				doc.addPage();
				// Reiniciar la posición vertical para la nueva página
				posicionVertical = marginTop;
			}
		}
	}

	// Agregar el número de página
    addPageNumber(doc);
	// Nombre del pdf
	var nombre_pdf = document.title + ".pdf";	
    // Guardar el PDF
    doc.save(nombre_pdf);
}


function addPageNumber(doc) {
    var pageCount = doc.internal.getNumberOfPages(); // Obtener el número total de páginas
    var pageWidth = doc.internal.pageSize.width;
    var textWidth;
    var text = '';
    
	 // Establecer el tamaño de letra en 12px
    doc.setFontSize(8);
	
    for (var i = 1; i <= pageCount; i++) {
        doc.setPage(i); // Cambiar a cada página
        text = i + ' / ' + pageCount;
        textWidth = doc.getStringUnitWidth(text) * doc.internal.getFontSize(); // Calcular el ancho del texto

        // Calcular la posición horizontal para centrar el texto
        var xPos = (pageWidth - textWidth) / 2;
        doc.text(text, xPos, doc.internal.pageSize.height - 10);
    }
}


function aPdfTodo() {
	// FUNCION NO USADA
	// Primero agrega el texto del div y después las tablas
	
    // Crear un nuevo objeto jsPDF
    var doc = new jsPDF({
        format: 'a4' // Establecer el formato de página como A4
    });

    // Obtener el contenido HTML que deseas convertir en PDF
    var elTexto = document.getElementById('elTexto');

    // Convertir el contenido HTML en texto
    var texto = elTexto.innerText || elTexto.textContent;

    // Definir los márgenes en 20px
    var margen = 10;

    // Establecer el tamaño de letra en 12px
    doc.setFontSize(9);

    // Calcular el ancho y alto del área de texto
    var anchoTexto = doc.internal.pageSize.width - (2 * margen);
    var altoTexto = doc.internal.pageSize.height - (2 * margen);

    // Dividir el texto en líneas que se ajusten al ancho y alto del área de texto
    var lineasTexto = doc.splitTextToSize(texto, anchoTexto, altoTexto);

    // Variable para rastrear la posición vertical actual
    var posicionVertical = margen;

    // Iterar sobre las líneas de texto y agregarlas al PDF
    for (var i = 0; i < lineasTexto.length; i++) {
        // Agregar las líneas de texto al PDF comenzando desde la posición (margen, posicionVertical)
        doc.text(margen, posicionVertical, lineasTexto[i]);

        // Calcular la posición vertical para la próxima página
        posicionVertical += doc.getLineHeight() / doc.internal.scaleFactor;

        // Verificar si es necesario pasar a la siguiente página
        if (posicionVertical > doc.internal.pageSize.height - margen) {
            // Agregar una nueva página al PDF
            doc.addPage();

            // Reiniciar la posición vertical para la nueva página
            posicionVertical = margen;
        }
    }

	
	//var finalY = doc.lastAutoTable.finalY || 42; 
	var finalY = doc.lastAutoTable.finalY || 1;
	 // Agregar un salto de página antes de la tabla #laCausa
    doc.addPage();

	
	// Definir la posición vertical de inicio para la tabla de #laCausa
    var startY = posicionVertical + 20;
	
	doc.autoTable({ 
		startY: finalY + 20,
		html: '#laCausa',
    	styles: { cellPadding: 1, fontSize: 9 },
		theme: 'plain', 
       /* didDrawPage: function(data) {
            // Dibujar una línea superior para la tabla
            doc.setLineWidth(0.1);
            doc.line(margen, startY - 10, doc.internal.pageSize.width - margen, startY - 10);
        }*/
	})
	
	finalY = doc.lastAutoTable.finalY; 	//alert(finalY); return;
	
	doc.autoTable({
    	startY: finalY + 5,
    	html: '#losSumarios',
    	styles: { cellPadding: 1, fontSize: 9 },
		theme: 'plain',
  	})
	 
    // Guardar el PDF
    doc.save('documento.pdf');
}






function aPdfSum(){	
	// FUNCION NO USADA
	
	//https://stackoverflow.com/questions/36472094/how-to-set-image-to-fit-width-of-the-page-using-jspdf
	// https://khoj-badami.medium.com/jspdf-qr-code-tutorial-code-samples-540c0a4f503a
	// https://wwwint/ejemplos/jspdf-autotable/jspdf-long-text-header-footer.php	

	var doc = new jspdf.jsPDF('portrait', 'px', 'a4');
	doc.addImage(logo, 'JPEG', 5, 5, 129.37, 30);
	doc.setLineWidth(0.5);
 	doc.line(5, 42, 440, 42); 
	
	var base64Image = $('#qrcode img').attr('src');	
	doc.addImage(base64Image, 'png', 400, 5, 35, 35);
	
	var finalY = doc.lastAutoTable.finalY || 42; 

	doc.autoTable({ 
		startY: finalY + 20,
		html: '#laCausa',
    	styles: { cellPadding: 3, fontSize: 11 },
		theme: 'plain', 
	})
	
	finalY = doc.lastAutoTable.finalY; 	//alert(finalY); return;
	
	doc.autoTable({
    	startY: finalY + 20,
    	html: '#losSumarios',
    	styles: { cellPadding: 3, fontSize: 10 },
		theme: 'plain',
  	})
	 
  	var fileSum = "Sum " + document.title + ".pdf";
	doc.save(fileSum);
 	return;
}

function aPdfFal() {
	// FUNCION NO USADA
      var fileFal = "Fallo " + document.title + ".pdf";
	  $("#elFallo p").css("font-size","12px");
   	  $("#elFallo p b").css("font-size","12px");
	  $("#elFallo p i").css("font-size","12px"); 
	  $("#elFallo p u").css("font-size","12px"); 
      var doc = new jsPDF('p', 'mm', 'a4');
	  
	  var fontSize = 12; // en puntos
	  doc.setFontSize(fontSize);
	  var source = document.getElementById('elFallo');
	  var margins = {top: 20, bottom: 10, left: 10, width: 180 };
	  doc.fromHTML(source, margins.left, margins.top, {width: margins.width },
		  function(dispose) {
			  doc.save(fileFal);
		  },
		  margins
	  );
	  $("#elFallo p").css("font-size","18px");
	  $("#elFallo p b").css("font-size","18px");
	  $("#elFallo p i").css("font-size","18px");
	  $("#elFallo p u").css("font-size","18px"); 
	  
}
