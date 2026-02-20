<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<object id="richedit" style="BACKGROUND-COLOR: buttonface" data="RTE_Files/richedit.html"width="100%" height="100%" type="text/x-scriptlet">
</object>
<form id="theForm" method="post">
  <textarea name="text" style="display:none" rows="1" cols="20"></textarea>
  <textarea name="xhtml" style="display:none" rows="1" cols="20"></textarea>
  <input type="text" name="texto">
  <input type="checkbox" name="chequear" value="1">
  <input type="radio" name="radios" value="Radio1 selected">
  <input type="radio" name="radios" value="Radio2 selected">
  <select name="listas">
    <option value="Option 1 Selected">Option 1</option>
    <option value="Option 2 Selected">Option 2</option>
  </select>
</form>
<script language="JavaScript" event="onload" for="window">
richedit.options="history=yes;source=yes;dragdrop=yes;styleBar=yes;style=yes;font=yes;fontSize=yes;colour=yes;";
richedit.addFieldEx(theForm.texto,"texto");
richedit.addFieldEx(theForm.chequear,"chequear");
richedit.addFieldEx(theForm.radios,"radios");
richedit.addFieldEx(theForm.listas,"listas");
richedit.docHtml = theForm.text.innerText;
</script>
<script language="JavaScript" event="onscriptletevent(name, eventData)" for="richedit">
if (name == "post") {
richedit.getValueEx("texto");
richedit.getValueEx("chequear");
richedit.getValueEx("radios");
richedit.getValueEx("listas");
theForm.text.value = eventData;
theForm.xhtml.value = richedit.docXHtml;
theForm.submit();
}
</script>

</body>
</html>
