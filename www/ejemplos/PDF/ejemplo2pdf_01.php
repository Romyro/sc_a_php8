<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Generar PDF con jsPDF y AutoTable</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.24/jspdf.plugin.autotable.min.js"></script>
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
          <a href="https://wwwjuri.jus.mendoza.gov.ar/jur/neojurisp2/sumfal.php?fallo=OTExOTkyODE=&amp;tabla=U0M=" target="_blank">
            LS 223-176
          </a> 
          <a href="https://wwwjuri.jus.mendoza.gov.ar/jur/neojurisp2/sumfal.php?fallo=OTExOTkyODE=&amp;tabla=U0M=" target="_blank">
            LS 224-177
          </a>
        </td>
      </tr>
    </tbody>
  </table>

  <script>
    document.getElementById('downloadPDF').addEventListener('click', function() {
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF();

      // Usar autoTable para convertir la tabla HTML a PDF
      doc.autoTable({ 
        startY: 10,  // La posición donde se inicia la tabla
        html: '#laCausa', // Seleccionamos la tabla con el id 'laCausa'
        styles: { cellPadding: 3, fontSize: 10 },
        theme: 'plain',
      });

      // Obtener la posición finalY de la tabla generada
      const finalY = doc.lastAutoTable.finalY;

      // Recorrer las celdas de la tabla HTML para detectar enlaces
      const table = document.getElementById('laCausa');
      const links = table.getElementsByTagName('a'); // Obtener todos los enlaces de la tabla
      let currentY = finalY + 10; // Posición inicial para los enlaces

      for (let i = 0; i < links.length; i++) {
        const linkText = links[i].textContent;
        const linkUrl = links[i].href;

        // Añadir el enlace al PDF
        doc.textWithLink(linkText, 10, currentY, { url: linkUrl });

        // Incrementar la posición Y para el siguiente enlace
        currentY += 10;
      }

      // Guardar el archivo PDF
      doc.save('tabla_con_enlaces_dinamicos.pdf');
    });
  </script>
</body>
</html>
