function aPdfSum(){	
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

