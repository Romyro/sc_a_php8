<!DOCTYPE html>
<html lang="es">
<head>	
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1"> 
	<link href="../../../../fuentes/awesome/css/all.css" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../css/mendoza.css">
	
	<script language="javascript" type="text/javascript" src="ajax.js"></script>
<title>Documento sin t&iacute;tulo</title>

<style>


#esFiltrado{
  border-collapse: collapse;
  width: 100%;
}

#esFiltrado thead tr,
#esFiltrado tbody#esRespuesta tr{width:100%; }

#esFiltrado thead tr th label{font-size:12px; display:block; margin:0; padding:2px; }

#esFiltrado thead tr th select{

}

tr:nth-child(even){background-color: #f2f2f2}


th{
    
	font-size:15px; text-align:center;
    background-color: #FFF;
	color: #5480b9;
}

input[type="text"], select, textarea{
    padding: 2px 0px 2px 1px !important;
    border: 1px solid #ccc;
    border-radius: 1px;
    resize: vertical;
	font-size:12px;
}


.a04{margin:0; padding:10px 1px 10px 0; width:4%; }
.a06{margin:0; padding:10px 1px 10px 0; width:6%; }
.a12{margin:0; padding:10px 1px 10px 0; width:12%; }
.a60{margin:0; padding:10px 5px 10px 5px; width:60%; }

tbody#esRespuesta{font-size:14px; }

#esRespuesta tr td{border:1px solid #ccc; padding:10px 5px; text-align:center;}


.just{text-align:justify !important; }

</style>
</head>

<body>
<div> </div>

<!--
<table id="esFiltrado">
	<thead>
		<tr>
			<th> </th>
			<th colspan="3">Boletin</th>
			<th colspan="3">Fecha Resolucion</th>
			<th colspan="3">Tribunal</th>
			<th> </th>
		</tr>
		<tr>
			<th class="a04"> </th>
			
			
			<th class="a04"><label for="ddB">D&iacute;a</label><select id="ddB"><option value="T">&nbsp;</option></select></th>
			<th class="a04"><label for="mmB">Mes</label><select id="mmB"><option value="T">&nbsp;</option></select></th>
			<th class="a04"><label for="aaB">A&ntilde;o</label><select id="aaB"><option value="T" selected>&nbsp;</option>
			  <option value="2020">2020</option>
			  <option value="2019">2019</option>
			</select></th>			
			
			<th class="a04"><label for="ddR">D&iacute;a</label><select id="ddR"><option value="T"> </option></select></th>
			<th class="a04"><label for="mmR">Mes</label><select id="mmR"><option value="T"> </option></select></th>
			<th class="a04"><label for="aaR">A&ntilde;o</label><select id="aaR"><option value="T"> </option>
			  <option value="2019">2019</option>
			  <option value="2018">2018</option></select></th>
			
			<th class="a04"><label for="cirR">Circ.</label><select id="cirR"><option value="T">&nbsp;</option><option value="1">1</option><option value="2">2</option>
					<option value="3">3</option><option value="4">4</option></select></th>
			<th class="a04"><label for="triR">Tribunal</label><select id="triR"><option value="T"> </option></select></th>
			<th class="a04"><label for="sedR">&nbsp;</label><select id="sedR"><option value="T"> </option></select></th>
			
			<th class="a60"><label for="carR">Car&aacute;tula</label><input type="text" id="carR" placeholder="Car&aacute;tula..."></th>
			
			
		</tr>
	</thead>
	
	<tbody id="esRespuesta"></tbody>
</table>
-->
<table id="esFiltrado" border="1" style="width:100%">
<thead>

  <tr>
    <th colspan="2">Bolet&iacute;n</th>
    <th colspan="2">Resoluci&oacute;n</th>
    <th colspan="3">Tribunal</th>
    <th>Caratula&nbsp;</th>
  </tr> 
  
  <tr>
    <th colspan="2"><select id="aaB"><option value="T" selected>A&ntilde;o</option>
			  <option value="2020">2020</option>
			  <option value="2019">2019</option>
			</select></th>
    <th colspan="2"><select id="aaR"><option value="T"> </option>
			  <option value="2020">2020</option>
			  <option value="2019">2019</option></select></th></th>
    <th colspan="3">&nbsp; </th>
    <th> &nbsp; </th>
  </tr>
  <tr>
    <th class="a06"><select id="ddB"><option value="T">&nbsp;</option></select></th>
    <th class="a06"><select id="mmB"><option value="T">&nbsp;</option></select></th>
    <th class="a06"><select id="ddR"><option value="T"> </option></select></th>
    <th class="a06"><select id="mmR"><option value="T"> </option></select></th>
    <th class="a04"><select id="cirR"><option value="T">Circ.</option><option value="1">1</option><option value="2">2</option>
					<option value="3">3</option><option value="4">4</option></select></th>
    <th class="a04"><select id="triR"><option value="T">Trib </option></select></th>
    <th class="a04"><select id="sedR"><option value="T"> </option></select></th>
    <th class="a60"><input type="text" id="carR" placeholder="Car&aacute;tula..."></th>
  </tr>
</thead>
	
<!--<tbody id="esRespuesta"></tbody>-->
</table>


<script language="javascript" type="text/javascript">

// EVENTOS de seleccion
if($('ddB').addEventListener){
	$('ddB').addEventListener("change",filtrarB); 
	$('mmB').addEventListener("change",filtrarB); 
	$('aaB').addEventListener("change",filtrarB); 
	$('ddR').addEventListener("change",filtrarB);
	$('mmR').addEventListener("change",filtrarB); 
	$('aaR').addEventListener("change",filtrarB); 
	$('triR').addEventListener("change",filtrarB); 

}else if($('ddB').attachEvent){
	$('ddB').attachEvent("onchange",filtrarB); 
	$('mmB').attachEvent("onchange",filtrarB); 
	$('aaB').attachEvent("onchange",filtrarB); 
	$('ddR').attachEvent("onchange",filtrarB); 
	$('mmR').attachEvent("onchange",filtrarB); 
	$('aaR').attachEvent("onchange",filtrarB); 
	$('triR').attachEvent("onchange",filtrarB); 

}




// EVENTOS de teclas para ingresar datos 
if($('carR').addEventListener){
	$('carR').addEventListener("keyup",filtrarB);	
}else if($('carR').attachEvent){
	$('carR').attachEvent("onkeyup",filtrarB);
}


armarFechas("B");
armarFechas("R");
sonTribunales("triR");
filtrarB();



function armarFechas(de){//de: destino	

	//var Mes = ["Ene","Feb","Mar","Abr","May","Jun","Jul","Ago","Sep","Oct","Nov","Dic"];
	
	var padreD = "dd" + de; 
	var padreM = "mm" + de;
	var padreA = "aa" + de;

	var d = $(padreD);
	for(var i=1; i<32; i++){
		var option = document.createElement("option");
		option.text = i;
		option.value = i;
		d.add(option);
	}
	
	var d = $(padreM);
	for(var i=0; i<Mes.length;  i++){
		var option = document.createElement("option");
		option.text = Mes[i];
		var m_aux = i+1
		//if(i<9){m_aux = "0" + m_aux; }
		option.value = m_aux; 
		d.add(option);
	}

}




function sonTribunales(de){//id destino

//var Tri = ["SC:Suprema Corte", "CC:Camara en lo Civil", "CF:Camara de Apelaciones de Familia", "CT:Camara del Trabajo", "TP:Tribunal Penal Colegiado", "JC:Juzgado en lo Civil", "GC:Tribunal de Gestion Asociado Civil", "JP:Juzgado de Paz", "GP:Gestion Judicial Asociada de Paz", "JT:Juzgado Tributario", "GT:Gestion Judicial Asociada Tributaria", "JF:Juzgado de Familia"];

	var T = $(de);
	for(var i=0; i<Tri.length;  i++){
		var Tr = Tri[i].split(":");
		var option = document.createElement("option");
		option.text = Tr[1];
		option.value = Tr[0]; 
		T.add(option);
	}
	

}

function filtrarB(){
	var ddB = $("ddB").value;
	var mmB = $("mmB").value;
	var aaB = $("aaB").value; 
	var ddR = $("ddR").value;
	var mmR = $("mmR").value;
	var aaR = $("aaR").value; 
	var cir = $("cirR").value;
	var tri = $("triR").value;
	var sed = $("sedR").value;
	var car = $("carR").value;
	
	
	
	var parametros = "funcion=filtrarB";
	//parametros+= "&accion=" + encodeURIComponent(accion); 
	parametros+= "&ddB=" + encodeURIComponent(ddB); 
	parametros+= "&mmB=" + encodeURIComponent(mmB); 	
	parametros+= "&aaB=" + encodeURIComponent(aaB); 
	parametros+= "&ddR=" + encodeURIComponent(ddR); 
	parametros+= "&mmR=" + encodeURIComponent(mmR); 
	parametros+= "&aaR=" + encodeURIComponent(aaR); 
	parametros+= "&cir=" + encodeURIComponent(cir); 
	parametros+= "&tri=" + encodeURIComponent(tri); 
	parametros+= "&sed=" + encodeURIComponent(sed); 
	parametros+= "&car=" + encodeURIComponent(car); 
	
	//alert(parametros); return;
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "mendoza2020.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
		//	var re = resp.split("@@");
			$('esRespuesta').innerHTML = resp; //return;
			
			
			//var r = resp.replace(/\n/ig,"");
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
	
}








</script>

</body>
</html>
