<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
//require 'funciones/sesion.php';
//setcookie('Bib[id_pagina]','0',0,'/bib/');
//print_r($_SESSION);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Revisión Ortográfica y Sugerencia de Expansión de Abreviaturas</title>
</head>
<body>

<textarea id="texto" rows="4" cols="50"></textarea>
<button onclick="revisarTexto()">Revisar Texto</button>

<script src="https://cdn.jsdelivr.net/npm/@google-cloud/language"></script>

<script>
async function revisarTexto() {
  const textarea = document.getElementById('texto');
  const texto = textarea.value;

  // Llama a la API de lenguaje natural de Google para analizar el texto
  const language = require('@google-cloud/language');
  const client = new language.LanguageServiceClient();

  const document = {
    content: texto,
    type: 'PLAIN_TEXT',
  };

  const [result] = await client.analyzeSyntax({ document });
  const tokens = result.tokens;

  // Realiza la revisión ortográfica y sugiere cambios
  const sugerencias = [];

  for (const token of tokens) {
    if (token.partOfSpeech.tag === 'VERB' && token.lemma.toLowerCase() === 'revisar') {
      sugerencias.push({
        sugerencia: 'corregir',
        inicio: token.text.beginOffset,
        fin: token.text.beginOffset + token.text.content.length,
      });
    }
  }

  // Aplica las sugerencias en el texto
  let textoCorregido = texto;

  for (const sugerencia of sugerencias) {
    textoCorregido = textoCorregido.substring(0, sugerencia.inicio) +
      sugerencia.sugerencia +
      textoCorregido.substring(sugerencia.fin);
  }

  // Actualiza el contenido de la textarea con el texto corregido
  textarea.value = textoCorregido;
}
</script>

</body>
</html>
