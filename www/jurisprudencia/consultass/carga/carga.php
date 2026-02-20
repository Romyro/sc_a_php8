<?php
/**
			............. VARIABLES DE INGRESO .................
			$SID: sessión activa
			....................................................
**/

?>
<html>
<head>
<title>Carga de Jurisprudencia_1</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language=javascript>
function verifica() {
var mensaje = '';
var estado = 0;
if (!form1.numero.value) {estado=1;}
if (!form1.fojas.value) {estado=2;}
if (estado!=0) {
		if (estado==1) {mensaje=' Campo NUMERO VACIO ';}
		if (estado==2) {mensaje=' Campo FOJAS VACIO ';}
			alert('ERROR....' + mensaje);
		}
if (estado==0) {
				if (form1.otro.value=='nones') {form1.otro.value='';}
				return true;}
	else {return false;}
}
</script>
</head>

<body bgcolor="#FFFFFF" text="#000000">
<div align="center">
  <p>&nbsp;</p>
  <p><font size="4" face="Verdana, Arial, Helvetica, sans-serif"><b><font color="#660000">SISTEMA 
    DE CARGA Y ADMINISTRACION </font></b></font></p>
  <form name="form1" method="post" action="../php/carga.php" onsubmit="return verifica()">
    <table width="54%" border="0" align="center">
      <tr bordercolor="#999999" bgcolor="#6699CC"> 
        <td colspan="2"> 
          <div align="center"><b><font color="#FFFFFF" face="Verdana, Arial, Helvetica, sans-serif" size="2">Control 
            de Carga</font></b></div>
        </td>
      </tr>
      <tr bgcolor="#99CCCC"> 
        <td width="35%"> 
          <div align="right"><b>Seleccione Libro</b></div>
        </td>
        <td width="65%"> 
          <select name="libro" tabindex="1">
            <option value="S" selected>Libro de Sentencias</option>
            <option value="A">Libro de Autos</option>
          </select>
        </td>
      </tr>
      <tr bgcolor="#99CCCC"> 
        <td width="35%"> 
          <div align="right"><b>N&uacute;mero de Libro</b></div>
        </td>
        <td width="65%"> 
          <input type="text" name="numero" tabindex="2">
          <select name="otro" tabindex="3">
            <option value="nones" selected>..........</option>
            <option value="bis">Bis</option>
            <option value="ter">Ter</option>
            <option value="cuater">Cuater</option>
          </select>
        </td>
      </tr>
      <tr bgcolor="#99CCCC"> 
        <td width="35%"> 
          <div align="right"><b>Ingrese Fojas</b></div>
        </td>
        <td width="65%"> 
          <input type="text" name="fojas" tabindex="4">
        </td>
      </tr>
      <tr bgcolor="#99CCCC"> 
        <td colspan="2" height="31"> 
          <div align="center"> 
            <input type="hidden" name="hacer" value="inicial">
            <input type="submit" name="Buscar" value="Buscar">
            <input type="reset" name="Borrar" value="Borrar">
            <input type="hidden" name="SID" value="<?php echo $SID;?>">
          </div>
        </td>
      </tr>
    </table>
    </form>
  <p>&nbsp;</p>
</div>
</body>
</html>
