<?php
header ('Content-type: text/html; charset=utf-8');
?>
<html>
<head>
 <meta http-equiv="Content-Type" content="text/html;charset=UTF-8"> 
	
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/richtext.js" ></script>
</head>
<body>
<textarea id="txt" cols="" rows=""></textarea>
<iframe src="https://www.w3schools.com/"></iframe>

<div id="txt2">

<script language="JavaScript" type="text/javascript">
				initRTE("images/", "", "css/");//Usage: initRTE(imagesPath, includesPath, cssFile)
				//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
				writeRichText('rte1', '', 800, 200, true, false);				
</script>
</div>
<input id="bprueba" type="button" value="Prueba" onClick="limpia()">
<div id="fin"></div>
<div id="salen"></div>

<script type="text/javascript" language="javascript">

function $(element) {
	var element = document.getElementById(element);
  	return element;
}

function limpia(){
	//var texto = document.getElementById('rte1').contentWindow.document.body.innerHTML;
	//var texto = $('txt').value;	
	var t = $('txt2').getElementsByTagName('*');
	//var t = $('ori').textContent;
	remove_style(t);
	$('fin').innerHTML = document.getElementById('rte1').contentWindow.document.body.innerHTML;
	 var x = document.characterSet; 
	 alert(x);
	document.normalize();
	var str = '“F.D.E. contra D. L. V. s/daños y perjuicios- ordinario”';
	var r  = str.replace(/“/g,"&quot;"); alert(r);
	 var y = document.readyState;
	 alert(y);
}

function remove_style(todo) {
  var i = todo.length;
  var j, is_hidden;

  // Presentational attributes.
  var attr = [
    'align',
    'background',
    'bgcolor',
    'border',
    'cellpadding',
    'cellspacing',
    'color',
    'face',
    'height',
    'hspace',
    'marginheight',
    'marginwidth',
    'noshade',
    'nowrap',
    'valign',
    'vspace',
    'width',
    'vlink',
    'alink',
    'text',
    'link',
    'frame',
    'frameborder',
    'clear',
    'scrolling',
    'style',
    'class'
  ];

  var attr_len = attr.length;

  while (i--) {//alert(todo[100]); return;
    is_hidden = (todo[i].style.display === 'none');

    j = attr_len;

    while (j--) {
      todo[i].removeAttribute(attr[j]);
    }

    // Re-hide display:none elements,
    // so they can be toggled via JS.
    if (is_hidden) {
      todo[i].style.display = 'none';
      is_hidden = false;
    }
  }
}

</script>
<br>
</body>
</html>