<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Copiar y Pegar</title>
</head>
<style>
</style>

<body>

<div id="top"><h1>Reading and copying selected text to clipboard using JavaScript</h1></div>
<div id="main">
	<h3>Reading the selected portion of a field's value</h3>	
	<textarea id="quote" cols="50" rows="5">Some text here</textarea>
 
	<div id="output"></div>
	
	<p>&nbsp;</p>
	<p>&nbsp;</p>

</div><!--main-->

<div id="pie">pie</div>

 
<script>
 
var quotearea = document.getElementById('quote')
var output = document.getElementById('output')
quotearea.addEventListener('mouseup', function(){
    if (this.selectionStart != this.selectionEnd){ // check the user has selected some text inside field
        var selectedtext = this.value.substring(this.selectionStart, this.selectionEnd)
        output.innerHTML = selectedtext
    }
}, false)
 
</script>

</body>
</html>
