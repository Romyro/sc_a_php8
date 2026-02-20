/*function escapeRegExp(string) {
  return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function expandirAbreviatura(abreviatura) {
  const abreviaturaMinusculas = abreviatura.toLowerCase();

  const abreviaturas = {
    'cpcctm': 'Código Procesal Civil, Comercial y Tributario',
    'cpcct': 'Código Procesal Civil, Comercial y Tributario',
    'lpa': 'Ley de Procedimiento administrativo',
    // Agrega más abreviaturas y expansiones según sea necesario
  };

  const expansion = abreviaturas[abreviaturaMinusculas];
  return expansion || abreviatura;
}

function sugerirReemplazo() {
  const textarea = document.getElementById('texto');
  let textoOriginal = textarea.value;

  const abreviaturas = {
    'cpcctm': 'Código Procesal Civil, Comercial y Tributario',
    'cpcct': 'Código Procesal Civil, Comercial y Tributario',
    'lpa': 'Ley de Procedimiento administrativo',
    // Agrega más abreviaturas y expansiones según sea necesario
  };

  Object.keys(abreviaturas).forEach(function (abr) {
    const regex = new RegExp('\\b' + escapeRegExp(abr) + '\\b', 'ig');
    textoOriginal = textoOriginal.replace(regex, function(match) {
      return expandirAbreviatura(match);
    });
  });

  textarea.value = textoOriginal;
}*/

function escapeRegExp(string) {
  return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
}

function expandirAbreviatura(abreviatura) {
  const abreviaturaMinusculas = abreviatura.toLowerCase();

  const abreviaturas = {
    'cpcctm': 'Código Procesal Civil, Comercial y Tributario',
    'cpcct': 'Código Procesal Civil, Comercial y Tributario',
    'lpa': 'Ley de Procedimiento administrativo',
    // Agrega más abreviaturas y expansiones según sea necesario
  };

  const expansion = abreviaturas[abreviaturaMinusculas];
  return expansion || abreviatura;
}

function confirmarReemplazo(palabra) {
  return confirm('¿Quieres reemplazar "' + palabra + '" con "' + expandirAbreviatura(palabra) + '"?');
}

function sugerirReemplazo() {
  const textarea = document.getElementById('texto');
  let textoOriginal = textarea.value;
  let reemplazosRealizados = false;

  const abreviaturas = {
    'cpcctm': 'Código Procesal Civil, Comercial y Tributario',
    'cpcct': 'Código Procesal Civil, Comercial y Tributario',
    'lpa': 'Ley de Procedimiento administrativo',
    // Agrega más abreviaturas y expansiones según sea necesario
  };

  Object.keys(abreviaturas).forEach(function (abr) {
    const regex = new RegExp('\\b' + escapeRegExp(abr) + '\\b', 'ig');
    textoOriginal = textoOriginal.replace(regex, function(match) {
      if (confirmarReemplazo(match)) {
        reemplazosRealizados = true;
        return expandirAbreviatura(match);
      } else {
        return match;
      }
    });
  });

  textarea.value = textoOriginal;
  return reemplazosRealizados ? 1 : 0;
}