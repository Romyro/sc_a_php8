<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Generar PDF con Enlaces</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.js"></script>
</head>
<body>
  <button id="downloadPDF">Descargar PDF</button>

  <table id="laCausa">
    <tbody>
      <tr>
        <td colspan="6">
          FONTANA, JORGE EN J 26.768 GARCIA, MARIA ESTHER C/ JORGE L. FONTANA Y OT. P/ TITULO SUPLETORIO S/ INC. CAS.
        </td>
        <td rowspan="4" width="20%"></td>
      </tr>
      <tr>
        <td><span class="eti">Tribunal</span></td>
        <td colspan="5">Suprema Corte de Justicia - Sala Primera</td>
      </tr>
      <tr>
        <td><span class="eti">Jueces</span></td>
        <td colspan="5">Kemelmajer De Carlucci - Romano - Nanclares</td>
      </tr>
      <tr>
        <td><span class="eti">Fecha</span></td>
        <td>29/12/2009</td>
        <td><span class="eti">Causa</span></td>
        <td>81213</td>
        <td><span class="eti">Ubicación</span></td>
        <td>LS 409-070</td>
      </tr>
      <tr>
        <td><span class="eti">Este fallo cita a:</span></td>
        <td colspan="6" class="citados">
          <a target="91199281" href="https://wwwjuri.jus.mendoza.gov.ar/jur/neojurisp2/sumfal.php?fallo=OTExOTkyODE=&amp;tabla=U0M=">
            LS 223-176
          </a> 
        </td>
      </tr>
    </tbody>
  </table>

  <script>
    document.getElementById('downloadPDF').addEventListener('click', function() {
      const element = document.getElementById('laCausa');

      // Usamos html2pdf.js para generar el PDF
      html2pdf()
        .from(element)  // Seleccionamos el contenido HTML
        .save('tabla_con_enlaces.pdf');  // Guardamos el archivo PDF
    });
  </script>
</body>
</html>
