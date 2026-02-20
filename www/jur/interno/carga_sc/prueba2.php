<!DOCTYPE html>
<html>
<head>
<title>Div Editable Resizable Verticalmente con Autoscroll y Controles</title>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<style>
  #contenedor-botones {
    margin-bottom: 10px;
  }

  #texto {
    border: 1px solid #ccc;
    padding: 10px;
    min-height: calc(1.5em * 5); /* Ajusta según tu line-height */
    overflow-y: auto;
    resize: vertical;
    outline: none;
  }

  .enlace-seleccionado {
    background-color: yellow;
  }
</style>
</head>
<body>

<div id="contenedor-botones">
  <button id="agregarEnlace" disabled>Agregar enlace</button>
  <button id="editarEnlaceExistente" disabled>Editar enlace</button>
  <button id="borrarEnlaceExistente" disabled>Borrar enlace</button>
</div>

<div id="texto" contenteditable="true" spellcheck="true">
  Este es un texto de varias líneas para probar el scroll y el resize.
  Aquí hay otra línea de texto.
  Y una tercera línea más larga para ver cómo se ajusta.
  Una cuarta línea para seguir probando.
  Y finalmente, una quinta línea para asegurarnos.
  Si agregas más líneas, debería aparecer el scroll.
  Puedes arrastrar el borde inferior para redimensionar verticalmente.
  Al redimensionar, deberías poder ver todo el contenido.
</div>

<script>
$(document).ready(function() {
  var enlaceSeleccionado = null;

  function actualizarEstadoAgregarEnlace() {
    var selectedText = window.getSelection().toString().trim();
    $("#agregarEnlace").prop("disabled", selectedText === "");
  }

  $("#texto").on("mouseup keyup", actualizarEstadoAgregarEnlace);

  $("#agregarEnlace").click(function() {
    var selectedText = window.getSelection().toString().trim();
    if (selectedText) {
      var url = prompt("Ingrese la URL:");
      if (url) {
        var enlace = '<a href="' + url + '" target="_blank">' + selectedText + '</a>';
        var selection = window.getSelection();
        if (selection.rangeCount) {
          var range = selection.getRangeAt(0);
          range.deleteContents();
          var el = document.createElement('div');
          el.innerHTML = enlace;
          var frag = document.createDocumentFragment();
          while ( (node = el.firstChild) ) {
              frag.appendChild(node);
          }
          range.insertNode(frag);
        }
      }
    } else {
      alert("Selecciona texto.");
    }
  });

  $("#texto").on("click", "a", function(event) {
    event.preventDefault();
    if (enlaceSeleccionado) {
      $(enlaceSeleccionado).removeClass("enlace-seleccionado");
    }
    enlaceSeleccionado = this;
    $(enlaceSeleccionado).addClass("enlace-seleccionado");
    $("#editarEnlaceExistente").prop("disabled", false);
    $("#borrarEnlaceExistente").prop("disabled", false);
    $("#agregarEnlace").prop("disabled", true);
  });

  $("#texto").on("click", function(event) {
    if (event.target.tagName !== 'A' && enlaceSeleccionado) {
      $(enlaceSeleccionado).removeClass("enlace-seleccionado");
      enlaceSeleccionado = null;
      $("#editarEnlaceExistente").prop("disabled", true);
      $("#borrarEnlaceExistente").prop("disabled", true);
      actualizarEstadoAgregarEnlace();
    }
  });

  $("#editarEnlaceExistente").click(function() {
    if (enlaceSeleccionado) {
      var currentUrl = $(enlaceSeleccionado).attr("href");
      var currentText = $(enlaceSeleccionado).text();
      var newUrl = prompt("Editar URL:", currentUrl);
      if (newUrl !== null) {
        var newText = prompt("Editar texto:", currentText);
        if (newText !== null) {
          $(enlaceSeleccionado).attr("href", newUrl).text(newText);
        }
      }
      $(enlaceSeleccionado).removeClass("enlace-seleccionado");
      enlaceSeleccionado = null;
      $("#editarEnlaceExistente").prop("disabled", true);
      $("#borrarEnlaceExistente").prop("disabled", true);
      actualizarEstadoAgregarEnlace();
    } else {
      alert("Selecciona un enlace.");
    }
  });

  $("#borrarEnlaceExistente").click(function() {
    if (enlaceSeleccionado) {
      var textoEnlace = $(enlaceSeleccionado).text();
      if (confirm("¿Borrar enlace '" + textoEnlace + "'?")) {
        $(enlaceSeleccionado).replaceWith(textoEnlace);
        enlaceSeleccionado = null;
        $("#editarEnlaceExistente").prop("disabled", true);
        $("#borrarEnlaceExistente").prop("disabled", true);
        actualizarEstadoAgregarEnlace();
      } else {
        $(enlaceSeleccionado).removeClass("enlace-seleccionado");
        enlaceSeleccionado = null;
        $("#editarEnlaceExistente").prop("disabled", true);
        $("#borrarEnlaceExistente").prop("disabled", true);
        actualizarEstadoAgregarEnlace();
      }
    } else {
      alert("Selecciona un enlace.");
    }
  });

  actualizarEstadoAgregarEnlace();
});
</script>

</body>
</html>