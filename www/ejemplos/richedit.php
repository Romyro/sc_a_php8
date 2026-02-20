<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento Sin título</title>
</head>

<body>
<object id="richedit" style="BACKGROUND-COLOR: buttonface" data="RTE_Files/richedit.html"width="100%" height="100%" type="text/x-scriptlet">
</object>
<form id="theForm" method="post">
  <textarea name="text" style="display:none" rows="1" cols="20"></textarea>
  <textarea name="xhtml" style="display:none" rows="1" cols="20"></textarea>
  <input type="text" name="ingresar Texto">
  <input type="checkbox" name="checkbox" value="1">
  <select name="select list">
    <option value="Option 1 Selected">Option 1</option>
    <option value="Option 2 Selected">Option 2</option>
  </select>
</form>
<script language="JavaScript" event="onload" for="window">
richedit.options="history=yes;source=yes;dragdrop=yes;styleBar=yes;style=yes;font=yes;fontSize=yes;colour=yes;";
richedit.addFieldEx(theForm.ingresar Texto,"ingresar Texto");
richedit.addFieldEx(theForm.checkbox,"checkbox");
richedit.addFieldEx(theForm.select list,"select list");
richedit.docHtml = theForm.text.innerText;
</script>
<script language="JavaScript" event="onscriptletevent(name, eventData)" for="richedit">
if (name == "post") {
richedit.getValueEx("ingresar Texto");
richedit.getValueEx("checkbox");
richedit.getValueEx("select list");
theForm.text.value = eventData;
theForm.xhtml.value = richedit.docXHtml;
theForm.submit();
}
</script>
</body>
</html>
