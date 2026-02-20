<?php 
header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php");
exit;
?><?php include('novisible.php'); ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
<style type="text/css">
<!--
body,td,th {
	color: #EFC167;
}
body {
	background-color: #657A8A;
}
-->
</style></head>

<SCRIPT language=javascript src="fun_js.js">
//estoy incluyendo el fichero "fun_js.js"
</SCRIPT>


<body>

<form name="form" method="post" action="cl_mostrar.php">
  <table width="94%"  border="1">
  <tr>
    <td>&nbsp;<strong>CÁMARAS DEL TRABAJO 
        <input name="h_materia" type="hidden" id="materia" value="cl" size="4" maxlength="2">
    </strong></td>
  </tr>
</table>


  <table width="94%"  border="1">
    <tr>
      <td width="23%">Voces:</td>
      <td width="77%"><input name="chk_thesauro" type="checkbox" onClick="verificar(this.form)">
        <input name="tesauro" type="text" disabled="true" size="63">
        <input type="submit" name="bot_thesauro" value="Thesauro" disabled></td>
    </tr>
    <tr>
      <td>Palabra/s Libre:</td>
      <td><input name="chk_libre" type="checkbox" value="" onClick="verificar(this.form)">
        <input name="libre" type="text" id="libre" size="63" disabled></td>
    </tr>
    <tr>
      <td>Tribunal</td>
      <td><input name="chk_tribunal" type="checkbox" value="" onClick="verificar_t(this.form)">
        Circunscripci&oacute;n: 
          <select name="circ" id="circ" disabled onChange="cbia_circ(this.form)" >
            <option value="0">Seleccionar</option>
            <option value="1">Primera</option>
            <option value="2">Segunda</option>
            <option value="3">Tercera</option>
            <option value="4">Cuarta</option>
          </select>
        <select name="tribunal" id="tribunal" disabled>
          <option value="00">Seleccionar</option>
        </select>
      </td>
    </tr>
    <tr>
      <td>N&ordm; de Expte.: </td>
      <td><input name="chk_numero" type="checkbox" value="" onClick="verificar(this.form)">
        <input name="numero" type="text" id="numero" size="63" onKeyPress="return acceptNum(event)" disabled></td>
    </tr>
    <tr>
      <td>Car&aacute;tula:</td>
      <td><input name="chk_caratula" type="checkbox" value="" onClick="verificar(this.form)">
        <input name="caratula" type="text" id="caratula" size="63" disabled></td>
    </tr>
    <tr>
      <td>Preopinante</td>
      <td><input name="chk_preopinante" type="checkbox" value="" onClick="verificar(this.form)">
        <input name="preopinante" type="text" id="preopinante" size="63" disabled></td>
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
      <td><input type="button" value="Buscar" onClick="validar_enviar_cc(this.form) ">
      <input type="submit" name="Submit" value="Borrar"></td>
    </tr>
  </table>
</form>



<!--<script>
//defino una serie de varibles Array para cada país
var camaras_01=new Array("--------------------------------","Primera Cámara en lo Civil","Segunda Cámara en lo Civil","Tercera Cámara en lo Civil","Cuarta Cámara en lo Civil","Quinta Cámara en lo Civil")
var camaras_02=new Array("--------------------------------","Primera Cámara en lo Civil","Segunda Cámara en lo Civil")
//var camaras_03=new Array("-","Cali","Santamarta","Medellin","Cartagena","...")
//var camaras_04=new Array("-","Aisne","Creuse","Dordogne","Essonne","Gironde ","...")

//función que cambia las provincias del select de provincias en función del país que se haya escogido en el select de país.
function cbia_circ(){
	//tomo el valor del select del pais elegido
	var circuns
	circuns = document.f1.circ[document.f1.circ.selectedIndex].value
	//miro a ver si la circunscripcion está definido
	if (circuns != 0) {
		//si estaba definido, entonces coloco las opciones de las camaras correspondientes.
		//selecciono el array de camaras adecuado
		mis_camaras=eval("camaras_" + circuns)
		//calculo el numero de camaras
		num_camaras = mis_camaras.length
		//marco el número de camaras en el select
		document.f1.camaras.length = num_camaras
		//para cada camara del array, la introduzco en el select
		for(i=0;i<num_camaras;i++){
		   document.f1.camaras.options[i].value=mis_camaras[i]
		   document.f1.camaras.options[i].text=mis_camaras[i]
		}	
	}else{
		//si no había camaras seleccionada, elimino las provincias del select
		document.f1.camaras.length = 1
		//coloco un guión en la única opción que he dejado
		document.f1.camaras.options[0].value = "-"
	    document.f1.camaras.options[0].text = "-"
	}
	//marco como seleccionada la opción primera de camaras
	document.f1.camaras.options[0].selected = true
}
</script> 
-->

</body>
</html>
