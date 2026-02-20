<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer" >
    <link href="css/sumfal.css" rel="stylesheet">  
    <link href="css/grilla.css" rel="stylesheet">
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.js"></script>
    
	<script src="https://cdn.jsdelivr.net/gh/assisfery/SocialShareJS@1.4/social-share.min.js"></script>    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/assisfery/SocialShareJS@1.4/social-share.min.css">

    <script src="https://cdn.jsdelivr.net/gh/davidshimjs/qrcodejs/qrcode.min.js"></script>
  
 
	<script>if (!window.Promise) window.Promise = {prototype: null}; // Needed for jspdf IE support</script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js" integrity="sha512-qZvrmS2ekKPF2mSznTQsxqPgnpkI4DNTlrdUmTzrDgektczlKNRRhy5X5AAOnx5S09ydFYWWNSfcEqDTTHgtNA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  
  	<script>if (!window.jsPDF) window.jsPDF = window.jspdf.jsPDF</script>
   
    <script src="funciones/faker.min.js"></script>
    <script src="funciones/jspdf.plugin.autotable.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js" integrity="sha512-2/YdOMV+YNpanLCF5MdQwaoFRVbTmrJ4u4EpqS/USXAQNUDgI5uwYi6J98WVtJKcfe1AbgerygzDFToxAlOGEQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
	
	<script src="funciones/sumfal.js"></script>
    <script src="funciones/apdf.js"></script>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/2.3.3/purify.min.js"></script>

   	<script src="https://html2canvas.hertzen.com/dist/html2canvas.js"></script>
    
	
	<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
    
    
    <link rel="stylesheet" href="css/apdf.css" media="print">
    
    
	<title></title>

<style>
a.ss-btn-topdf{
  background-color: #e62c31;
}

i.fa-regular.fa-file-pdf {
	font-weight: 900;
}
</style>

</head>

<body id="esbody">
<!--
	<div id="header">
    	<div class="row">
			<div class="c20" id="logo"><img src="images/logo_bib.png" alt="Biblioteca"></div>
    		<div class="c80"></div>    
		</div>  
    </div>id="header"
-->	
    <div class="linea"></div>
<!--
Todos los botones: 
	share, facebook, twitter, pinterest, linkedin, messenger, whatsapp, viber, telegram, tumblr, reddit, pocket, email, sms 

<div class="ss-box ss-shadow ss-responsive" data-ss-content="false" data-ss-social="share, facebook, twitter, pinterest, linkedin, whatsapp, telegram, tumblr, reddit, pocket, email"></div>
-->
    <div class="row" style="width:95%; margin:0 auto;">
        <div class="c80">
        	<div class="ss-box ss-shadow ss-responsive" data-ss-content="false" data-ss-social="share, facebook, twitter, pinterest, linkedin, whatsapp, telegram, tumblr, reddit, pocket, email"></div>
        </div>
        <div class="c20 der">
        	<a href="javascript:void(0)" onclick="aPdfAll()" class="ss-btn ss-btn-topdf"><i class="fa-regular fa-file-pdf"></i></a> 
        </div>
    </div>
    
	<div id="contenedor"></div>
    
    <button onclick="generarPDF()">Generar PDF</button>

  <script>
    function generarPDF() {
      const element = document.getElementById('contenedor');

      html2pdf()
        .set({
          margin: 1,
          filename: 'mi_pdf.pdf',
          html2canvas: {
            scale: 2,
            letterRendering: true
          },
          jsPDF: {
            unit: 'cm',
            format: 'a4',
            orientation: 'portrait'
          }
        })
        .from(element)
        .save();
    }
  </script>
</body>
</html>