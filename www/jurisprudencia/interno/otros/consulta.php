<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
	<!--<link rel="stylesheet" type="text/css" href="css/estilo.css" media="screen"/>-->
    <link rel="stylesheet" type="text/css" href="css/consulta.css" media="screen"/>
	<link rel="stylesheet" type="text/css" href="css/impresion.css" media="print" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/materia.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/valida.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/fallo.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/consulta.js"></script>
    <script language="javascript" type="text/javascript" src="funciones/navegacion.js"></script>
	<title>JURISPRUDENCIA</title>
    
</head>

<body>
<div id="cuerpo">
<div id="contenedor">
	<div id="invisible1" style="display:none">
	<form action="" method="get" name="f1" id="f1">
      <label>usuario</label><input name="usuario" id="usuario" type="text" />
      <label>tribunal</label><input name="tribunal" type="text" id="tribunal" />
      <label>circ</label><input name="circ" type="text" id="circ" />
      <label>breve</label><input name="breve" type="text" id="breve" />
      <label>rol</label><input name="rol" type="text" id="rol" />
      <label>mostrar</label>
      <input name="mostrar" type="text" id="mostrar" disabled readonly="" value="1" />
      <label>desde</label>
      <input name="desde" type="text" id="desde" disabled readonly="" value="0" />
      <label>total</label>
      <input name="total" type="text" id="total" disabled readonly="" value="0" />      
      <label>encontrados</label>
      <input name="encontrados" type="text" id="encontrados" disabled readonly="" value="0" />									
	</form>
    </div><!--invisible1-->
    <!--<div id="esError">ERROR</div>
	<div id="esUsuario"></div>-->
	
    <div id="esTribunal"></div><!--esTribunal-->
	<div id="esMenu" style="text-align:right;">
    	<span style="font-size:120%; " >|</span><a href="index.php" >&nbsp;&nbsp;&nbsp;Administrar Carga &nbsp;&nbsp;&nbsp;</a><span style="font-size:120%; " >|</span>
    </div><!--esMenu-->
    
    <div id="procesando">
      <br />
      <img src="images/ajax-loader.gif" />
      <br /><label>Buscando...</label>
    </div><!--procesando-->
    <br />
    <div id="sonDatos">		
      <div id="tabla1">
          <div id="fila1" class="fila">
            <div class="leyenda">Libre:</div>
            <div class="col2"><input name="libre" type="text" id="libre" /></div>
            <div class="col3"><input type="button" class="borra" value="X" onclick="b1()" /></div>
          </div>
          
          <div id="fila2" class="fila">
          	<div class="leyenda">Voces:</div>
            <div class="col2"><input name="voces" id="voces" /></div>
            <div class="col3"><input type="button" class="borra" value="X" onclick="b2()" /></div>
          </div>
          
          <div id="fila3" class="fila">
          	<div class="leyenda">Materia:</div>
            <div id="sonMaterias" class="col2"><label>...Cargando..</label></div>
            <div class="col3"><input type="button" class="borra" value="X" onclick="b3()" /></div>
          </div>
          
          <div id="fila4" class="fila">
          	<div class="leyenda">N&ordm; de Expte.:</div>
            <div class="col2"><input name="expediente" type="text" id="expediente" onkeypress="return acceptNum(event)" onpaste="return false" /></div>
            <div class="col3"><input type="button" class="borra" value="X" onclick="b4()" /></div>
          </div>
          
          <div id="fila5" class="fila">
          	<div class="leyenda">Car&aacute;tula:</div>
            <div class="col2"><input name="caratula" type="text" id="caratula" /></div>
            <div class="col3"><input type="button" class="borra" value="X" onclick="b5()" /></div>
          </div>
          
          <div id="botonera1" class="botonera">
              <input name="bBusca" type="button" id="bBusca" value="Buscar" onclick="comenzar()" />				
              <input name="bBorra" type="button" id="bBorra" value="Limpiar" onclick="borraTodo()" />
          </div><!--botonera-->	
      
      </div><!--tabla1-->
     </div><!--sonDatos-->
     
     <div id="invisibles2" style="display:none">       
         <div id="esSql" >esSql</div>
         <div id="sqlFal" >sqlFal</div>
         <div id="sqlSum" >sqlSum</div>
         <div id="sqlRef" >sqlRef</div>
     </div><!--invisibles2-->
    
    <div id="esRespuesta">
    	<table id="t1" width="100%"  border="0" cellspacing="0" cellpadding="0">
          <tr>
            <td width="18%" id="esCantidad" >esCantidad</td>
           
           	<td width="62%" id="botNavega" align="center">
           		<input name="bPri" id="bPri" type="button" class="boton_nav" value="<<   Primero" onclick="irPri();" />
                <input name="bAnt" id="bAnt" type="button" class="boton_nav" value="<  Anterior" onclick="irAnt();" />
                <input name="bSig" id="bSig" type="button" class="boton_nav" value="Siguiente   >" onclick="irSig();" />					
                <input name="bUlt" id="bUlt" type="button" class="boton_nav" value="Último   >>" onclick="irUlt();" />
            </td>
            
            <td width="20%" id="linkVolver" >
                <input class="nvaConsulta" type="button" value="Nueva Consulta" onclick="nuevaConsulta()" />
            </td>
          </tr>
        </table>
        				
      <div id="esRegistro">esRegistro</div>
      
    </div><!--esRespuesta-->
	
</div><!--contenedor-->
</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">
//
document.getElementById('libre').focus();
var estado = getCookie();
if(estado==true){
	document.getElementById('esTribunal').innerHTML = document.getElementById('tribunal').value;
	//menu(); //menu.js
	var rol = document.getElementById('rol').value;
	if(rol!="1"){document.getElementById('esMenu').style.display="none";	}
	if(rol=="1"){document.getElementById('esMenu').style.display="block";	}
	setTimeout('materia()',250); 
}else{
	document.getElementById('f1').action = "loguin.php";
	document.getElementById('f1').submit();
}
//
function comenzar(){
	var vale=false;
	vale = valeDatos();//alert(vale); valida.js
	if(vale==true){
		document.getElementById('procesando').style.display = 'block';
		document.getElementById('sonDatos').style.display = 'none';
		setTimeout('consultar()',1000); //consulta.js		
	}else{//(vale=='true')
		document.getElementById('procesando').style.display = 'none';
	}
}

function nuevaConsulta(){
	document.getElementById('sonDatos').style.display = 'block';
	document.getElementById('procesando').style.display = 'none';	
	document.getElementById('desde').value="0"
	document.getElementById('total').value="0";
	document.getElementById('encontrados').value="0";	
	document.getElementById('sqlRef').innerHTML = "";
	document.getElementById('sqlSum').innerHTML = "";
	document.getElementById('sqlFal').innerHTML = "";
	document.getElementById('esSql').innerHTML = "";	
	document.getElementById('esRegistro').innerHTML = "";
	document.getElementById('esCantidad').innerHTML = "";
	document.getElementById('esRespuesta').style.display = 'none';
	
}

function b1(){
	document.getElementById('libre').value="";
	document.getElementById('libre').focus();
}

function b2(){
	document.getElementById('voces').value="";
	document.getElementById('voces').focus();
}

function b3(){
	document.getElementById('sMateria').value="0";
	document.getElementById('sMateria').focus();
}

function b4(){
	document.getElementById('expediente').value="";
	document.getElementById('expediente').focus();
}

function b5(){
	document.getElementById('caratula').value="";
	document.getElementById('caratula').focus();
}

function borraTodo(){
	b2();
	b3();
	b4();
	b5(),
	b1();
}

</script>