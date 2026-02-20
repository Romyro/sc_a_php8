<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<SCRIPT language=javascript src="fun_js.js">
//estoy incluyendo el fichero "fun_js.js"
</SCRIPT>

<body>
<form name="form" method="post" action="">
  <table width="94%"  border="1">
  <tr>
    <td><strong>&nbsp;JUZGADOS CIVILES - EN CONSTRUCCION
      <input name="h_materia" type="hidden" id="h_materia" value="jci" size="4" maxlength="2">
    </strong></td>
  </tr>
</table>


  <table width="94%"  border="1" style="visibility:hidden ">
    <tr>
      <td width="23%">Voces:</td>
      <td width="77%"><input name="chk_thesauro" type="checkbox" onClick="verificar(this.form)">
        <input name="tesauro" type="text" disabled="true" size="50">
        <input type="submit" name="bot_thesauro" value="Thesauro" disabled></td>
    </tr>
    <tr>
      <td>Palabra/s Libre: </td>
      <td><input name="chk_libre" type="checkbox" value="" onClick="verificar(this.form)">
        <input name="libre" type="text" id="libre" size="50" disabled></td>
    </tr>
    <tr>
      <td>Tribunal : </td>
      <td><input name="chk_tribunal" type="checkbox" value="" onClick="verificar_t(this.form)">
Circunscripci&oacute;n:
<select name="circ" id="circ" disabled onChange="cbia_circ(this)" >
  <option value="00" selected>Seleccionar</option>
  <option value="01">Primera</option>
  <option value="02">Segunda</option>
</select>
<select name="tribunal" id="tribunal">
  <option>-</option>
</select></td>
    </tr>
    <tr>
      <td>N&ordm; de Expte.: </td>
      <td><input name="chk_numero" type="checkbox" value="" onClick="verificar(this.form)">
        <input name="numero" type="text" id="numero" size="50" onKeyPress="return acceptNum(event)" disabled></td>
    </tr>
    <tr>
      <td>Car&aacute;tula:</td>
      <td><input name="chk_caratula" type="checkbox" value="" onClick="verificar(this.form)">
        <input name="caratula" type="text" id="caratula" size="50" disabled></td>
    </tr>
    <tr>
      <td>Juez:</td>
      <td><input name="chk_preopinante" type="checkbox" value="" onClick="verificar(this.form)">
        <input name="preopinante" type="text" id="preopinante" size="50" disabled></td>
    </tr>
    <tr>
      <td>Acotaci&oacute;n Temporal </td>
      <td><input name="chk_fecha" type="checkbox" value="" onClick="verificar(this.form)">
        <select name="select_fecha" disabled onChange="verfecha(this.form)" >
          <option value="0">Seleccionar:</option>
          <option value="1">igual:</option>
          <option value="2">entre:</option>
          <option value="3">anterior a:</option>
          <option value="4">posterior a:</option>
        </select>
        <input name="fecha01" type="text" size="13" maxlength="10" value="dd/mm/aaaa" onblur="valFecha(this)" disabled>
y
<input name="fecha02" type="text" value="dd/mm/aaaa" size="13" maxlength="10" onblur="valFecha(this)" disabled></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td><input type="submit" name="Submit" value="Buscar">
      <input type="submit" name="Submit" value="Borrar"></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </table>
</form>

</body>
</html>
