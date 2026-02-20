//var doc = new jsPDF();
function demoTwoPageDocument() {
	var doc = new jsPDF();
	var bol = '<html><head></head><body>' + $('esBoleta').innerHTML + '</body><html>';
	doc.text(20, 20, bol);
//	doc.text(20, 20, 'Hello world!');
	//doc.text(20, 30, 'This is client-side Javascript, pumping out a PDF.');
//	doc.addPage();
//	doc.text(20, 20, 'Do you like that?');
//	
	// Save the PDF
	doc.save('Test.pdf');
}

function otraP(){
var pdf = new jsPDF('p', 'cm', 'a4')

// source can be HTML-formatted string, or a reference
// to an actual DOM element from which the text will be scraped.

//, source = $('#fromHTMLtestdiv')[0]
, source = $('esBoleta')
// we support special element handlers. Register them with jQuery-style
// ID selector for either ID or node name. ("#iAmID", "div", "span" etc.)
// There is no support for any other type of selectors
// (class, of compound) at this time.
, specialElementHandlers = ""//{
    // element with id of "bypass" - jQuery style selector
//    '#bypassme': function(element, renderer){
        // true = "handled elsewhere, bypass text extraction"
 //       return true
  //  }
//}

margins = {
    top: 0,
    bottom: 0,
    left: 0,
    width: 21
  };
  // all coords and widths are in jsPDF instance's declared units
  // 'inches' in this case
  
 
pdf.fromHTML(
    source // HTML string or DOM elem ref.
    , margins.left // x coord
    , margins.top // y coord
    , {
        'width': margins.width // max width of content on PDF
        , 'elementHandlers': specialElementHandlers
    },
    function (dispose) {
      // dispose: object with X, Y of the last line add to the PDF
      //          this allow the insertion of new lines after html
        pdf.save('Test.pdf');
      },
    margins
  )

}

function saveDiv(divId, title) {
	//doc.fromHTML(`<html><head><title>${title}</title></head><body>` + document.getElementById(divId).innerHTML + `</body></html>`);
 	//doc.save('div.pdf');
}

function printDiv(divId,title) {
/*
  let mywindow = window.open('', 'PRINT', 'height=650,width=900,top=100,left=150');

  mywindow.document.write(`<html><head><title>${title}</title>`);
  mywindow.document.write('</head><body >');
  mywindow.document.write(document.getElementById(divId).innerHTML);
  mywindow.document.write('</body></html>');

  mywindow.document.close(); // necessary for IE >= 10
  mywindow.focus(); // necessary for IE >= 10*/
/*
  mywindow.print();
  mywindow.close();

  return true;*/
}


function Convert_HTML_To_PDF() {
	var elementHTML = document.getElementById('esBoleta');

  html2canvas(elementHTML, {
    useCORS: true,
    onrendered: function(canvas) {
      var pdf = new jsPDF('p', 'cm', 'a4');

      var pageHeight = 29.7;
      var pageWidth = 21;
      for (var i = 0; i <= elementHTML.clientHeight / pageHeight; i++) {
        var srcImg = canvas;
        var sX = 0;
        var sY = pageHeight * i; // start 1 pageHeight down for every new page
        var sWidth = pageWidth;
        var sHeight = pageHeight;
        var dX = 0;
        var dY = 0;
        var dWidth = pageWidth;
        var dHeight = pageHeight;

        window.onePageCanvas = document.createElement("canvas");
        onePageCanvas.setAttribute('width', pageWidth);
        onePageCanvas.setAttribute('height', pageHeight);
        var ctx = onePageCanvas.getContext('2d');
        ctx.drawImage(srcImg, sX, sY, sWidth, sHeight, dX, dY, dWidth, dHeight);

        var canvasDataURL = onePageCanvas.toDataURL("image/png", 1.0);
        var width = onePageCanvas.width;
        var height = onePageCanvas.clientHeight;

        if (i > 0) // if we're on anything other than the first page, add another page
          pdf.addPage(612, 864); // 8.5" x 12" in pts (inches*72)

        pdf.setPage(i + 1); // now we declare that we're working on that page
        pdf.addImage(canvasDataURL, 'PNG', 20, 40, (width * .62), (height * .62)); // add content to the page
      }
			
			// Save the PDF
      pdf.save('document-html.pdf');
    }
  });
}