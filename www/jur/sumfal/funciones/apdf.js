function aPdfAll(){
	// determinar visibilidad de 
	var nombre_pdf = "Sum. " + document.title + ".pdf";
	var fa_su = document.getElementById('contenedor');
	aPdf(fa_su,nombre_pdf);
}

function generarPDFDesdeElTexto() {
    // Verificar si el elemento con id "elTexto" existe
    var elTextoDiv = document.getElementById('elTexto');
    if (!elTextoDiv) {
        console.error('No se encontró el elemento con id "elTexto".');
        return;
    }

    // Crear un nuevo documento PDF
    var doc = new jsPDF({
        orientation: 'portrait',
        unit: 'mm',
        format: 'a4',
    });

    // Configuración de márgenes
    var marginTop = 30;
    var marginLeft = 15;
    var marginBottom = 10;
    var marginRight = 15;
    var pageWidth = doc.internal.pageSize.width;
    var pageHeight = doc.internal.pageSize.height;
    var usableWidth = pageWidth - marginLeft - marginRight;
    var usableHeight = pageHeight - marginTop - marginBottom;

    // Ajustes de texto
    doc.setFont('Helvetica', 'normal');
    doc.setFontSize(8); // Tamaño de letra pequeño
    var lineHeight = 4; // Altura de cada línea

    // Extraer y dividir el texto para ajustarlo al ancho de la página
    var content = elTextoDiv.innerText || elTextoDiv.textContent;
    var lines = doc.splitTextToSize(content, usableWidth);

    // Posicionamiento inicial
    var currentY = marginTop;
    var currentPage = 1;

    // Escribir el contenido en el PDF
    lines.forEach(function(line) {
        if (currentY + lineHeight > pageHeight - marginBottom - 10) {
            // Agregar nueva página
            doc.addPage();
            currentY = marginTop; // Reiniciar la posición Y
            currentPage++;
        }

        // Escribir la línea en el PDF
        doc.text(line, marginLeft, currentY);
        currentY += lineHeight;
    });

    // Agregar número de página al pie de la última página
    addPageNumber(doc);

    // Guardar el PDF
	var nombre = "Fallo " + document.title + ".pdf";
    doc.save(nombre);
}

// Función para agregar número de página en formato "Página X de Y"
function addPageNumber(doc) {
    var totalPages = doc.internal.getNumberOfPages(); // Total de páginas generadas
    doc.setFontSize(8);
    doc.setTextColor(0, 0, 0); // Color del texto (negro)

    // Recorrer todas las páginas y agregar el número de página
    for (var i = 1; i <= totalPages; i++) {
        doc.setPage(i); // Establecer la página actual
        var pageNumberText = `Página ${i} de ${totalPages}`;
        var pageWidth = doc.internal.pageSize.width;
        
        // Ajusta la posición de la página y añade el número
        doc.text(pageNumberText, pageWidth - 30, doc.internal.pageSize.height - 10); // Ajusta la posición
    }
}


function aPdf7(element, nombre) {
    var nombre_pdf = document.title + ".pdf";
    document.getElementById('loadingMessage').style.display = 'block';
    
    // Estilos CSS dinámicos
    var style = document.createElement('style');
    style.innerHTML = `
        #contenedor {
            font-size: 11px;
            line-height: 1.4;
        }
        #contenedor img {
            max-width: 90%;
            height: auto;
            margin: auto;
        }
        #contenedor table {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
            border: 0.2px solid #DDD;
            font-size: 11px;
        }
        #contenedor th, #contenedor td {
            border: none !important;
            padding: 5px !important;
            text-align: left !important;
            word-wrap: break-word;
            border-right: 0.5px solid #DDD !important;
            border-bottom: 0.5px solid #DDD !important;
        }
        table {
            page-break-inside: avoid;
        }
        tr, td, th {
            page-break-inside: avoid;
        }
        .ficha {
            page-break-inside: avoid !important; /* Evitar cortes dentro de .ficha */
            overflow: hidden;
        }
    `;
    document.head.appendChild(style);

    // Configuración de html2pdf
    var opt = {
        margin: [10, 10, 20, 10], // Márgenes: deja más espacio en la parte inferior
        filename: nombre,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' },
    };

    html2pdf()
        .set(opt)
        .from(element)
        .toPdf()
        .get('pdf')
        .then(function (pdf) {
            // Obtener el número total de páginas
            var totalPages = pdf.internal.getNumberOfPages();

            // Agregar el número de página en cada página
            var pageHeight = pdf.internal.pageSize.getHeight(); // Altura de la página
            for (var i = 1; i <= totalPages; i++) {
                pdf.setPage(i);
                pdf.setFontSize(8);
                pdf.text(
                    `Página ${i} / ${totalPages}`, 
                    pdf.internal.pageSize.getWidth() - 20, // Posición X (derecha)
                    pageHeight - 10 // Posición Y (ajustada para evitar superposición)
                );
            }
        })
        .save()
        .then(function () {
            // Ocultar el mensaje de "Espere..." después de generar el PDF
            document.getElementById('loadingMessage').style.display = 'none';
            document.head.removeChild(style);
        });
}


function aPdf(element,nombre) {
	
	var nombre_pdf = document.title + ".pdf";
    // Mostrar el mensaje de "Espere..."
    document.getElementById('loadingMessage').style.display = 'block';
    // Estilos CSS dinámicos
    var style = document.createElement('style');
    style.innerHTML = `
        #contenedor {
            font-size: 14px !important; /* Ajusta el tamaño de fuente general */
            line-height: 1.4; /* Mejora la legibilidad */
        }
		
        #contenedor #laCausa{
			display:block!important;
		}
		
		#contenedor img {
            max-width: 90%; /* Asegura que las imágenes no se desborden */
            height: auto;
			margin:auto;
        }
        
		#contenedor table {
            width: 100%; /* Ajusta el ancho de las tablas */
            table-layout: fixed;
            border-collapse: collapse;
			border: 0.2px solid #DDD;
            font-size: 14px; /* Tamaño de letra para tablas */
        }
		
        #contenedor th, #contenedor td {
            border: none !important;
            padding: 5px 5px 5px 5px !important;
            text-align: left !important;
            word-wrap: break-word; /* Evita desbordes en celdas */
        }
		
		#contenedor th, #contenedor td {
			border-right: 0.5px solid #DDD !important; /* Borde lateral derecho */
   			border-bottom: 0.5px solid #DDD !important;
		}
				
		#contenedor table .td_qr {
			width:14% !important;
		}
		
		#contenedor table .td_uno {
			width:16% !important;
		}
		
		
		#contenedor table .td_qr #qrcode {			
			width: 99% !important;
		}
       
		
		#contenedor table td.citados a {
			font-size: 10px !important;
		}
		
		#contenedor table td.citados a.ver_mas{
			display: none !important;
		}
		
		#contenedor a.para_pdf {
			display:block;
			padding: 5px 20px;
			color:#00F;
			font-size: 13px !important;
			text-decoration:none;
		}
		
		table {
            page-break-inside: avoid; /* Evita cortar tablas entre páginas */
			page-break-before: auto;  /* Ajusta saltos automáticamente */
			page-break-after: auto;   /* Ajusta saltos automáticamente */
        }
        tr, td, th {
            page-break-inside: avoid;
        }		
		
		#contenedor #losSumarios h2 {
			font-size: 16px !important;
		}
		
        #contenedor #losSumarios .ficha {
			font-size: 14px !important;
            page-break-inside: avoid !important; /* Evitar cortes dentro de .ficha */
            overflow: hidden;
        }
    `;
    document.head.appendChild(style);

    // Seleccionar el elemento HTML a convertir
   //var element = document.getElementById('contenedor');

    // Configuración de html2pdf
    var opt = {
        margin: [10, 3, 20, 3], // Márgenes en milímetros (arriba, izquierda, abajo, derecha)
        filename: nombre,
        image: { type: 'jpeg', quality: 0.98 }, // Calidad de imagen
        html2canvas: { scale: 2 }, // Mejora la resolución del canvas
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } // Configuración del PDF
    };
// Generar y descargar el PDF

    html2pdf()
        .set(opt)
        .from(element)
        .toPdf()
        .get('pdf')
        .then(function (pdf) {
            // Obtener el número total de páginas
            var totalPages = pdf.internal.getNumberOfPages();

            // Agregar el número de página en cada página
            var pageHeight = pdf.internal.pageSize.getHeight(); // Altura de la página
            for (var i = 1; i <= totalPages; i++) {
                pdf.setPage(i);
                pdf.setFontSize(8);
                pdf.text(
                    `${i} / ${totalPages}`, 
                    pdf.internal.pageSize.getWidth() - 20, // Posición X (derecha)
                    pageHeight - 10 // Posición Y (ajustada para evitar superposición)
                );
            }
        })
        .save()
        .then(function () {
            // Ocultar el mensaje de "Espere..." después de generar el PDF
            document.getElementById('loadingMessage').style.display = 'none';
            document.head.removeChild(style);
        });
	
}



function aPdfAll_06() {
    // Mostrar el mensaje de "Espere..."
    document.getElementById('loadingMessage').style.display = 'block';
    // Estilos CSS dinámicos
    var style = document.createElement('style');
    style.innerHTML = `
        #contenedor {
            font-size: 12px; /* Ajusta el tamaño de fuente general */
            line-height: 1.4; /* Mejora la legibilidad */
        }
        
		#contenedor img {
            max-width: 60%; /* Asegura que las imágenes no se desborden */
            height: auto;
        }
        
		#contenedor table {
            width: 100%; /* Ajusta el ancho de las tablas */
            table-layout: fixed;
            border-collapse: collapse;
			border: 0.5px solid #DDD;
            font-size: 10px; /* Tamaño de letra para tablas */
        }
        #contenedor th, #contenedor td {
            border: none !important;
            padding: 5px 1px !important;
            text-align: left !important;
            word-wrap: break-word; /* Evita desbordes en celdas */
        }
		
		#contenedor table .td_qr{
			width:14% !important;
			text-align: center !important;
			padding-left: 12px !important;
		}       
		
		#contenedor th, #contenedor td {
			border-right: 0.5px solid #DDD !important; /* Borde lateral derecho */
   			border-bottom: 0.5px solid #DDD !important;
		}
				
		#contenedor table td.citados a {
			font-size: 10px !important;
		}
		
		table {
            page-break-inside: avoid; /* Evita cortar tablas entre páginas */
        }
        tr, td, th {
            page-break-inside: avoid;
        }
    `;
    document.head.appendChild(style);

    // Seleccionar el elemento HTML a convertir
    var element = document.getElementById('contenedor');

    // Configuración de html2pdf
    var opt = {
        margin: [10, 5, 10, 5], // Márgenes en milímetros (arriba, izquierda, abajo, derecha)
        filename: 'sumarios.pdf',
        image: { type: 'jpeg', quality: 0.98 }, // Calidad de imagen
        html2canvas: { scale: 2 }, // Mejora la resolución del canvas
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } // Configuración del PDF
    };
// Generar y descargar el PDF
    html2pdf().set(opt).from(element).save().then(function() {
        // Ocultar el mensaje de "Espere..." después de generar el PDF
        document.getElementById('loadingMessage').style.display = 'none';
    });

}
  
  
function aPdfAll5() {
    var doc = new jspdf.jsPDF('portrait', 'px', 'a4');

    // Procesar y agregar el QR
    var canvas = document.getElementById('qrcode').querySelector('canvas');
    var imgData = canvas.toDataURL('image/jpeg');
    var imgWidth = 30;
    var imgHeight = 30;
    doc.addImage(imgData, 'JPEG', 400, 5, imgWidth, imgHeight);

    var marginLeft = 42;
    var marginRight = 42;
    var marginTop = 45;
    var lineHeight = 12;
    var pageHeight = doc.internal.pageSize.height;
    var currentY = marginTop;

    // Agregar tabla laCausa
    doc.autoTable({
        startY: currentY + 20,
        html: '#laCausa',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });
    currentY = doc.lastAutoTable.finalY + 20;

    // Función para renderizar texto con enlaces
    function renderTextWithLinks(doc, content, x, y, maxWidth) {
        var parser = new DOMParser();
        var docHtml = parser.parseFromString(content, 'text/html');
        var nodes = Array.from(docHtml.body.childNodes);

        nodes.forEach((node) => {
            if (node.nodeType === Node.TEXT_NODE) {
                var textLines = doc.splitTextToSize(node.textContent.trim(), maxWidth);
                textLines.forEach((line) => {
                    if (y + lineHeight > pageHeight - 40) {
                        doc.addPage();
                        y = marginTop;
                    }
                    doc.text(line, x, y);
                    y += lineHeight;
                });
            } else if (node.tagName === 'A') {
                var linkText = node.textContent.trim();
                var linkUrl = node.href;
                if (linkText) {
                    if (y + lineHeight > pageHeight - 40) {
                        doc.addPage();
                        y = marginTop;
                    }
                    doc.setTextColor(0, 0, 255);
                    doc.textWithLink(linkText, x, y, { url: linkUrl });
                    doc.setTextColor(0, 0, 0);
                    x += doc.getTextWidth(linkText) + 2;
                }
            } else if (node.tagName === 'P' || node.tagName === 'BR') {
                y += lineHeight;
                x = marginLeft;
            }
        });

        return y;
    }

    // Renderizar contenido dinámico
    function addDynamicContent(title, selector) {
        var divs = document.querySelectorAll(selector);
        if (divs.length > 0) {
            doc.setFontSize(10);
            doc.setTextColor(0, 0, 0);
            doc.text(title, marginLeft, currentY);
            currentY += lineHeight;

            divs.forEach((div) => {
                currentY = renderTextWithLinks(doc, div.innerHTML, marginLeft, currentY, doc.internal.pageSize.width - marginLeft - marginRight);
            });
        }
    }

    addDynamicContent('Este Fallo cita a:', '.citados_precede');
    addDynamicContent('Fallo citado por:', '.citados_sucede');
    addDynamicContent('', '.mas_sucesores');

    // Procesar losSumarios
    var losSumarios = document.querySelector('#losSumarios');
    if (losSumarios) {
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);
        doc.text('Sumarios:', marginLeft, currentY);
        currentY += lineHeight;

        currentY = renderTextWithLinks(doc, losSumarios.innerHTML, marginLeft, currentY, doc.internal.pageSize.width - marginLeft - marginRight);
    }

    // Agregar el número de página
    var pageCount = doc.internal.getNumberOfPages();
    for (let i = 1; i <= pageCount; i++) {
        doc.setPage(i);
        doc.setFontSize(8);
        doc.text(`Página ${i} de ${pageCount}`, doc.internal.pageSize.width / 2, pageHeight - 20, { align: 'center' });
    }

    // Guardar el PDF
    var nombre_pdf = document.title + ".pdf";
    doc.save(nombre_pdf);
}


// Función para procesar texto con enlaces embebidos
function renderTextWithLinks(doc, htmlContent, startX, startY, marginRight) {
    let x = startX;
    let y = startY;
    const pageWidth = doc.internal.pageSize.width;
    const lineHeight = 12;

    // Convertir HTML en elementos DOM
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = htmlContent;

    Array.from(tempDiv.childNodes).forEach((node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            // Procesar texto normal
            const lines = doc.splitTextToSize(node.textContent, pageWidth - startX - marginRight);
            lines.forEach((line) => {
                doc.text(line, x, y);
                y += lineHeight;
            });
        } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'A') {
            // Procesar enlaces
            const text = node.textContent;
            const href = node.href;
            const textWidth = doc.getTextWidth(text) + 5;

            if (x + textWidth > pageWidth - marginRight) {
                x = startX;
                y += lineHeight;
            }

            doc.textWithLink(text, x, y, { url: href });
            x += textWidth;
        }

        // Si el ancho supera el margen, reiniciar posición horizontal y avanzar línea
        if (x > pageWidth - marginRight) {
            x = startX;
            y += lineHeight;
        }
    });

    return y + lineHeight; // Retorna la última posición vertical
}


function aPdfAll_4() {
    var doc = new jspdf.jsPDF('portrait', 'px', 'a4');

    var canvas = document.getElementById('qrcode').querySelector('canvas');
    var imgData = canvas.toDataURL('image/jpeg');

    // Especifica el ancho y alto deseado en píxeles del QR
    var imgWidth = 30;
    var imgHeight = 30;
    doc.addImage(imgData, 'JPEG', 400, 5, imgWidth, imgHeight);

    var marginLeft = 42;
    var marginRight = 42;
    var marginTop = 45;
    var marginBottom = 42;
    var finalY = doc.lastAutoTable?.finalY || marginTop;

    // Primera tabla: laCausa
    doc.autoTable({
        startY: finalY + 20,
        html: '#laCausa',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    finalY = doc.lastAutoTable.finalY;

    // Agregar "Este Fallo cita a: " antes de citados_precede
    var citadosPrecedeDivs = document.querySelectorAll('.citados_precede');
    if (citadosPrecedeDivs.length > 0) {
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);
        doc.text('Este Fallo cita a: ', marginLeft - 10, finalY + 10);
        finalY += 10; 
		doc.setFontSize(8);
        doc.setTextColor(0, 0, 255);

        citadosPrecedeDivs.forEach((div) => {
            finalY = renderTextWithLinks(doc, div.innerHTML, marginLeft, finalY + 10, marginRight);
        });
		
		doc.setTextColor(0, 0, 0); // Restaurar color del texto a negro
    }

    // Agregar "A este fallo lo cita: " antes de citados_sucede
    var citadosSucedeDivs = document.querySelectorAll('.citados_sucede');
    if (citadosSucedeDivs.length > 0) {
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);
        doc.text('Fallo citado por: ', marginLeft - 10, finalY + 10);
        finalY += 10;		
		doc.setFontSize(8);
        doc.setTextColor(0, 0, 255);

        citadosSucedeDivs.forEach((div) => {
            finalY = renderTextWithLinks(doc, div.innerHTML, marginLeft, finalY + 10, marginRight);
        });
		
		doc.setTextColor(0, 0, 0); // Restaurar color del texto a negro
    }
	
	var mascitadosSucedeDivs = document.querySelectorAll('.mas_sucesores');
    if (mascitadosSucedeDivs.length > 0) {
        finalY += 10;		
		doc.setFontSize(8);
        doc.setTextColor(0, 0, 255);

        mascitadosSucedeDivs.forEach((div) => {
            finalY = renderTextWithLinks(doc, div.innerHTML, marginLeft, finalY - 10, marginRight);
        });
		
		doc.setTextColor(0, 0, 0); // Restaurar color del texto a negro
    }


   // Procesar losSumarios
    var losSumarios = document.querySelector('#losSumarios');
    if (losSumarios) {
        doc.setFontSize(10);
        doc.setTextColor(0, 0, 0);

        // Agregar encabezado para los sumarios
        doc.text('Sumarios:', marginLeft, finalY + 10);
        finalY += 10;

        // Procesar el contenido HTML de los sumarios y agregarlo al PDF
        finalY = renderTextWithLinks(doc, losSumarios.innerHTML, marginLeft, finalY + 10, marginRight);
    }


    // Agregar el número de página
    addPageNumber(doc);

    // Guardar el PDF
    var nombre_pdf = document.title + ".pdf";
    doc.save(nombre_pdf);
}


// Función para procesar texto con enlaces embebidos
function renderTextWithLinks3(doc, htmlContent, startX, startY, marginRight) {
    let x = startX;
    let y = startY;
    const pageWidth = doc.internal.pageSize.width;
    const lineHeight = 12;

    // Convertir HTML en elementos DOM
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = htmlContent;

    Array.from(tempDiv.childNodes).forEach((node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            // Procesar texto normal
            const lines = doc.splitTextToSize(node.textContent, pageWidth - startX - marginRight);
            lines.forEach((line) => {
                doc.text(line, x, y);
                y += lineHeight;
            });
        } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'A') {
            // Procesar enlaces
            const text = node.textContent;
            const href = node.href;
            const textWidth = doc.getTextWidth(text) + 5;

            if (x + textWidth > pageWidth - marginRight) {
                x = startX;
                y += lineHeight;
            }

            doc.textWithLink(text, x, y, { url: href });
            x += textWidth;
        }

        // Si el ancho supera el margen, reiniciar posición horizontal y avanzar línea
        if (x > pageWidth - marginRight) {
            x = startX;
            y += lineHeight;
        }
    });

    return y + lineHeight; // Retorna la última posición vertical
}

// Función para procesar texto con enlaces embebidos
function renderTextWithLinks2(doc, htmlContent, startX, startY, marginRight) {
    let x = startX;
    let y = startY;
    const pageWidth = doc.internal.pageSize.width;
    const lineHeight = 12;

    // Convertir HTML en elementos DOM
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = htmlContent;

    Array.from(tempDiv.childNodes).forEach((node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            // Procesar texto normal
            const lines = doc.splitTextToSize(node.textContent, pageWidth - startX - marginRight);
            lines.forEach((line) => {
                doc.text(line, x, y);
                y += lineHeight;
            });
        } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'A') {
            // Procesar enlaces
            const text = node.textContent;
            const href = node.href;
            const textWidth = doc.getTextWidth(text) + 5;

            if (x + textWidth > pageWidth - marginRight) {
                x = startX;
                y += lineHeight;
            }

            doc.textWithLink(text, x, y, { url: href });
            x += textWidth;
        }

        // Si el ancho supera el margen, reiniciar posición horizontal y avanzar línea
        if (x > pageWidth - marginRight) {
            x = startX;
            y += lineHeight;
        }
    });

    return y + lineHeight; // Retorna la última posición vertical
}


function renderTextWithLinks_1(doc, htmlContent, startX, startY, marginRight) {
    let x = startX;
    let y = startY;
    const pageWidth = doc.internal.pageSize.width;
    const lineHeight = 12;

    // Convertir HTML en elementos DOM
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = htmlContent;

    Array.from(tempDiv.childNodes).forEach((node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            // Procesar texto normal
            const lines = doc.splitTextToSize(node.textContent, pageWidth - startX - marginRight);
            lines.forEach((line) => {
                doc.text(line, x, y);
                y += lineHeight;
            });
        } else if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'A') {
            // Procesar enlaces
            const text = node.textContent;
            const href = node.href;
            const textWidth = doc.getTextWidth(text) + 5;

            if (x + textWidth > pageWidth - marginRight) {
                x = startX;
                y += lineHeight;
            }

            doc.textWithLink(text, x, y, { url: href });
            x += textWidth;
        }

        // Si el ancho supera el margen, reiniciar posición horizontal y avanzar línea
        if (x > pageWidth - marginRight) {
            x = startX;
            y += lineHeight;
        }
    });

    return y + lineHeight; // Retorna la última posición vertical
}


function aPdfAll_4() {
    var doc = new jspdf.jsPDF('portrait', 'px', 'a4');

    var table = document.getElementById('laCausa');
    var canvas = document.getElementById('qrcode').querySelector('canvas');
    var imgData = canvas.toDataURL('image/jpeg');

    // Especifica el ancho y alto deseado en píxeles del QR
    var imgWidth = 30;
    var imgHeight = 30;
    doc.addImage(imgData, 'JPEG', 400, 5, imgWidth, imgHeight);

    var marginLeft = 42;
    var marginRight = 42;
    var marginTop = 45;
    var marginBottom = 42;
    var maxWidth = 440 - marginLeft - marginRight;

    var finalY = doc.lastAutoTable.finalY || 20;

    // Primera tabla
    doc.autoTable({
        startY: finalY + 20,
        html: '#laCausa',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    finalY = doc.lastAutoTable.finalY;

    // Agregar el contenido HTML de los divs con class="citados"
    var citadosDivs = document.querySelectorAll('.citados');
    if (citadosDivs.length > 0) {
        // Reducir tamaño de fuente para los enlaces
        doc.setFontSize(8);
        doc.setTextColor(0, 0, 255); // Azul para los enlaces

        let x = marginLeft; // Posición inicial horizontal
        let y = finalY + 10; // Posición inicial vertical
        const lineHeight = 12; // Altura entre líneas
        const pageWidth = doc.internal.pageSize.width; // Ancho de la página

        citadosDivs.forEach((div) => {
            var links = div.querySelectorAll('a'); // Seleccionar todos los enlaces dentro del div
            links.forEach((link) => {
                var text = link.textContent; // Texto visible del enlace
                var href = link.href; // URL del enlace
                var textWidth = doc.getTextWidth(text) + 5; // Ancho del texto con un margen extra

                // Verificar si el siguiente enlace cabe en la línea actual
                if (x + textWidth > pageWidth - marginRight) {
                    // Si no cabe, pasar a la siguiente línea
                    x = marginLeft;
                    y += lineHeight;
                }

                // Agregar texto y enlace interactivo
                doc.textWithLink(text, x, y, { url: href });

                // Mover la posición horizontal para el siguiente enlace
                x += textWidth;
            });

            // Mover a la siguiente línea después de procesar todos los enlaces del div
            x = marginLeft;
            y += lineHeight;
        });

        // Actualizar la posición vertical finalY después de procesar los enlaces
        finalY = y;
        doc.setTextColor(0, 0, 0); // Restaurar el color del texto a negro
    }

    // Segunda tabla
    doc.autoTable({
        startY: finalY + 10, // Comenzar después del último enlace
        html: '#losSumarios',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    // Agregar el número de página
    addPageNumber(doc);

    // Nombre del PDF
    var nombre_pdf = document.title + ".pdf";
    doc.save(nombre_pdf);
}


function aPdfAll3() {
    var doc = new jspdf.jsPDF('portrait', 'px', 'a4');

    var table = document.getElementById('laCausa');
    var canvas = document.getElementById('qrcode').querySelector('canvas');
    var imgData = canvas.toDataURL('image/jpeg');

    // Especifica el ancho y alto deseado en píxeles del QR
    var imgWidth = 30;
    var imgHeight = 30;
    doc.addImage(imgData, 'JPEG', 400, 5, imgWidth, imgHeight);

    var marginLeft = 42;
    var marginRight = 42;
    var marginTop = 45;
    var marginBottom = 42;
    var maxWidth = 440 - marginLeft - marginRight;

    var finalY = doc.lastAutoTable.finalY || 20;

    // Primera tabla
    doc.autoTable({
        startY: finalY + 20,
        html: '#laCausa',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    finalY = doc.lastAutoTable.finalY;

    // Agregar el contenido HTML de los divs con class="citados"
    var citadosDivs = document.querySelectorAll('.citados');
    if (citadosDivs.length > 0) {
        // Reducir tamaño de fuente para los enlaces
        doc.setFontSize(8);
        doc.setTextColor(0, 0, 255); // Azul para los enlaces

        let x = marginLeft; // Posición inicial horizontal
        let y = finalY + 10; // Posición inicial vertical
        const lineHeight = 12; // Altura entre líneas
        const pageWidth = doc.internal.pageSize.width; // Ancho de la página

        citadosDivs.forEach((div) => {
            var links = div.querySelectorAll('a'); // Seleccionar todos los enlaces dentro del div
            links.forEach((link) => {
                var text = link.textContent; // Texto visible del enlace
                var href = link.href; // URL del enlace
                var textWidth = doc.getTextWidth(text) + 5; // Ancho del texto con un margen extra

                // Verificar si el siguiente enlace cabe en la línea actual
                if (x + textWidth > pageWidth - marginRight) {
                    // Si no cabe, pasar a la siguiente línea
                    x = marginLeft;
                    y += lineHeight;
                }

                // Agregar texto y enlace interactivo
                doc.textWithLink(text, x, y, { url: href });

                // Mover la posición horizontal para el siguiente enlace
                x += textWidth;
            });

            // Mover a la siguiente línea después de procesar todos los enlaces del div
            x = marginLeft;
            y += lineHeight;
        });

        // Restaurar el color del texto a negro
        doc.setTextColor(0, 0, 0);
    }

    // Segunda tabla
    doc.autoTable({
        startY: finalY + 10,
        html: '#losSumarios',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    // Agregar el número de página
    addPageNumber(doc);

    // Nombre del PDF
    var nombre_pdf = document.title + ".pdf";
    doc.save(nombre_pdf);
}

function aPdfAll_02() {
    var doc = new jspdf.jsPDF('portrait', 'px', 'a4');

    var table = document.getElementById('laCausa');
    var canvas = document.getElementById('qrcode').querySelector('canvas');
    var imgData = canvas.toDataURL('image/jpeg');

    // Especifica el ancho y alto deseado en píxeles del QR
    var imgWidth = 30;
    var imgHeight = 30;
    doc.addImage(imgData, 'JPEG', 400, 5, imgWidth, imgHeight);

    var marginLeft = 42;
    var marginRight = 42;
    var marginTop = 45;
    var marginBottom = 42;
    var maxWidth = 440 - marginLeft - marginRight;

    var finalY = doc.lastAutoTable.finalY || 20;

    // Primera tabla
    doc.autoTable({
        startY: finalY + 20,
        html: '#laCausa',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    finalY = doc.lastAutoTable.finalY;

    // Agregar el contenido HTML de los divs con class="citados"
    var citadosDivs = document.querySelectorAll('.citados');
    if (citadosDivs.length > 0) {
        citadosDivs.forEach((div) => {
            var links = div.querySelectorAll('a'); // Selecciona todos los enlaces dentro del div
            links.forEach((link) => {
                var text = link.textContent; // Texto visible del enlace
                var href = link.href; // URL del enlace

                // Agregar texto y enlace interactivo al PDF
                doc.setTextColor(0, 0, 255); // Azul para indicar que es un enlace
                doc.textWithLink(text, marginLeft, finalY + 10, { url: href });

                // Mover la posición hacia abajo para el siguiente enlace
                finalY += 12;
            });

            // Resetear el color del texto para el siguiente contenido
            doc.setTextColor(0, 0, 0);
        });
    }

    // Segunda tabla
    doc.autoTable({
        startY: finalY + 20,
        html: '#losSumarios',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    // Agregar el número de página
    addPageNumber(doc);

    // Nombre del PDF
    var nombre_pdf = document.title + ".pdf";
    doc.save(nombre_pdf);
}




function aPdfAll_1() {
    var doc = new jspdf.jsPDF('portrait', 'px', 'a4');

    var table = document.getElementById('laCausa');
    var canvas = document.getElementById('qrcode').querySelector('canvas');
    var imgData = canvas.toDataURL('image/jpeg');

    // Especifica el ancho y alto deseado en píxeles del QR
    var imgWidth = 30;
    var imgHeight = 30;
    doc.addImage(imgData, 'JPEG', 400, 5, imgWidth, imgHeight);

    var marginLeft = 42;
    var marginRight = 42;
    var marginTop = 45;
    var marginBottom = 42;
    var maxWidth = 440 - marginLeft - marginRight;

    var finalY = doc.lastAutoTable.finalY || 20;

    // Primera tabla
    doc.autoTable({
        startY: finalY + 20,
        html: '#laCausa',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    finalY = doc.lastAutoTable.finalY;

    // Añadir contenido de los divs class="citados" al PDF
    var citadosDivs = document.querySelectorAll('.citados');
    if (citadosDivs.length > 0) {
        citadosDivs.forEach((div) => {
            var options = {
                margin: [finalY + 20, marginLeft, 0, marginRight],
                filename: 'temp.pdf', // Temporal, no lo guardaremos
                jsPDF: doc, // Reutilizamos el mismo documento
                html2canvas: { scale: 2 },
            };

            html2pdf()
                .set(options)
                .from(div)
                .toPdf()
                .get('pdf')
                .then((generatedPdf) => {
                    finalY = generatedPdf.lastAutoTable
                        ? generatedPdf.lastAutoTable.finalY
                        : doc.lastAutoTable.finalY;
                });
        });
    }

    // Segunda tabla
    doc.autoTable({
        startY: finalY + 20,
        html: '#losSumarios',
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
    });

    // Agregar el número de página
    addPageNumber(doc);

    // Nombre del PDF
    var nombre_pdf = document.title + ".pdf";
    doc.save(nombre_pdf);
}


function aPdfAll_bien_0() {
	
	// Esta función pasa a pdf los datos de la causa y los sumarios; 
	// también, en caso de existir, texto del fallo en página web
	
    var doc = new jspdf.jsPDF('portrait', 'px', 'a4');
	
	var table = document.getElementById('laCausa');
	var canvas = document.getElementById('qrcode').querySelector('canvas');
    var imgData = canvas.toDataURL('image/jpeg');

	// Especifica el ancho y alto deseado en píxeles del qr
    var imgWidth = 30; // Ajusta este valor según tus necesidades
    var imgHeight = 30;  // Ajusta este valor según tus necesidades
    doc.addImage(imgData, 'JPEG', 400, 5, imgWidth, imgHeight);
	
	
    
	var marginLeft = 42; // Márgen izquierdo
    var marginRight = 42; // Márgen derecho
	var marginTop = 45; // Margen superior
    var marginBottom = 42; // Márgen inferior
    var maxWidth = 440 - marginLeft - marginRight; // Ancho máximo disponible

//  doc.setLineWidth(0.5);
//  doc.line(5, 20, 440, 20); 

    var finalY = doc.lastAutoTable.finalY || 20; 
// Dibuja línea
	doc.setLineWidth(0.5);
	
	doc.line(finalY, 39, 440, 39);   
  
  
    doc.autoTable({ 
        startY: finalY + 20,
        html: '#laCausa',
        styles: { cellPadding: 3, fontSize: 10 },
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
	/////////////
	
	const iframe = document.querySelector('iframe.no_pdf');

  	if (iframe) {
	
	
	}
	//////////////////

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
		
		doc.setFontSize(11)
  		doc.text('FALLO', 42, doc.lastAutoTable.finalY + 40)
		
		
		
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
