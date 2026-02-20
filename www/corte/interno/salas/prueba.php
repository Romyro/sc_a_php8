<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>

.subcolumns{width:100%; overflow:hidden; text-align:left; padding:0; margin:0; }
    
/* Clear floats after the columns */
.subcolumns:after {
  content: "";
  display: table;
  clear: both;
}


.c03l, .c05l, .c10l, .c11l, .c15l, .c20l, .c25l, .c30l, .c33l, .c34l, .c35l, .c40l, .c45l, .c50l, .c60l, .c65l, .c67l, .c70l, .c80l, .c85l, .c89l, .c90l, .c95l, 
.c100l{float:left;}
  
.c03r, .c05r, .c10r, .c11r, .c15r, .c20r, .c25r, .c30r, .c33r, .c34r, .c35r, .c40r, .c45r, .c50r, .c60r, .c65r; .c67r, .c70r, .c80r, .c85r, .c89r, .c90r, .c95r, 
.c100r{float:right;}

.c50l, .c50r {width:50%; }





ul{list-style-type:none; margin:0;}
li{padding:5px; margin:0; }
.niv1{padding:0 5px 0 50px; margin:0; }
.niv1 li{padding:5px; }
.niv1 li.dt, .niv2 li{list-style-type:circle; margin-left:20px; }
.niv1 li.up{margin-left:20px; }

 li.sin{list-style-type:none; margin-left:0;}
</style>
</head>
<body>
	<div id="listadoV" class="subcolumns">
	<div class="c50l">&nbsp;</div>
	
	
	<div class="c50l">
	<ul class="niv1">
		<li>
			<span class="eti">Materia: </span> <a onclick="busTesauro('DERECHO PROCESAL')">DERECHO PROCESAL</a>
			<a class="agrega" onclick="agregaT('DERECHO PROCESAL')">Agregar</a>			
		</li>
		
		<li><span class="eti">Genérico: </span> <a onclick="busTesauro('TERMINACION DEL PROCESO')">TERMINACION DEL PROCESO</a>
		</li>
	
		<li class="dt">		
		<a onclick="busTesauro('CADUCIDAD DE INSTANCIA')">CADUCIDAD DE INSTANCIA</a> <a class="agrega" onclick="agregaT('ACTO UTIL')">Agregar</a>
		</li>
		
		<li class="up"><span class="eti">Usado Por: </span> <a onclick="busTesauro('PERENCION DE INSTANCIA')">PERENCION DE INSTANCIA</a></li>
		<li>
			<ul class="niv2">
				<li class="sin"><span class="eti">Término/s Específico/s</span></li>
				<li><a onclick="busTesauro('ACTO UTIL')">ACTO UTIL</a> <a class="agrega" onclick="agregaT('ACTO UTIL')">Agregar</a></li>
				<li><a onclick="busTesauro('AUTO DE DECLARACION DE LA CADUCIDAD')">AUTO DE DECLARACION DE LA CADUCIDAD</a> <a class="agrega" onclick="agregaT('AUTO DE DECLARACION DE LA CADUCIDAD')">Agregar</a></li>
				<li><a onclick="busTesauro('CADUCIDAD TRIMESTRAL')">CADUCIDAD TRIMESTRAL</a> <a class="agrega" onclick="agregaT('CADUCIDAD TRIMESTRAL')">Agregar</a></li>
			</ul>
		</li>
		<li>				
				<ul class="niv3">
					<li class="sin"><span class="eti">Término/s Relacionado/s</span></li><li><a onclick="busTesauro('BENEFICIO DE LITIGAR SIN GASTOS')">BENEFICIO DE LITIGAR SIN GASTOS</a> <a class="agrega" onclick="agregaT('BENEFICIO DE LITIGAR SIN GASTOS')">Agregar</a></li><li><a onclick="busTesauro('COMPUTO DEL PLAZO')">COMPUTO DEL PLAZO</a> <a class="agrega" onclick="agregaT('COMPUTO DEL PLAZO')">Agregar</a></li><li><a onclick="busTesauro('COSTAS')">COSTAS</a> <a class="agrega" onclick="agregaT('COSTAS')">Agregar</a></li><li><a onclick="busTesauro('DECLARACION DE OFICIO')">DECLARACION DE OFICIO</a> <a class="agrega" onclick="agregaT('DECLARACION DE OFICIO')">Agregar</a></li><li><a onclick="busTesauro('DIAS INHABILES')">DIAS INHABILES</a> <a class="agrega" onclick="agregaT('DIAS INHABILES')">Agregar</a></li><li><a onclick="busTesauro('IMPULSO PROCESAL')">IMPULSO PROCESAL</a> <a class="agrega" onclick="agregaT('IMPULSO PROCESAL')">Agregar</a></li><li><a onclick="busTesauro('INCIDENTES')">INCIDENTES</a> <a class="agrega" onclick="agregaT('INCIDENTES')">Agregar</a></li><li><a onclick="busTesauro('INTERPRETACION RESTRICTIVA')">INTERPRETACION RESTRICTIVA</a> <a class="agrega" onclick="agregaT('INTERPRETACION RESTRICTIVA')">Agregar</a></li><li><a onclick="busTesauro('MEDIDAS CAUTELARES')">MEDIDAS CAUTELARES</a> <a class="agrega" onclick="agregaT('MEDIDAS CAUTELARES')">Agregar</a></li><li><a onclick="busTesauro('OPORTUNIDAD PROCESAL')">OPORTUNIDAD PROCESAL</a> <a class="agrega" onclick="agregaT('OPORTUNIDAD PROCESAL')">Agregar</a></li><li><a onclick="busTesauro('PERDIDA DEL EXPEDIENTE')">PERDIDA DEL EXPEDIENTE</a> <a class="agrega" onclick="agregaT('PERDIDA DEL EXPEDIENTE')">Agregar</a></li><li><a onclick="busTesauro('PLAZO DE GRACIA')">PLAZO DE GRACIA</a> <a class="agrega" onclick="agregaT('PLAZO DE GRACIA')">Agregar</a></li><li><a onclick="busTesauro('PRESCRIPCION')">PRESCRIPCION</a> <a class="agrega" onclick="agregaT('PRESCRIPCION')">Agregar</a></li><li><a onclick="busTesauro('RECEPCION DEL EXPEDIENTE')">RECEPCION DEL EXPEDIENTE</a> <a class="agrega" onclick="agregaT('RECEPCION DEL EXPEDIENTE')">Agregar</a></li><li><a onclick="busTesauro('REMISION DEL EXPEDIENTE')">REMISION DEL EXPEDIENTE</a> <a class="agrega" onclick="agregaT('REMISION DEL EXPEDIENTE')">Agregar</a></li><li><a onclick="busTesauro('RESPONSABILIDAD DEL ABOGADO')">RESPONSABILIDAD DEL ABOGADO</a> <a class="agrega" onclick="agregaT('RESPONSABILIDAD DEL ABOGADO')">Agregar</a></li><li><a onclick="busTesauro('SEGUNDA INSTANCIA')">SEGUNDA INSTANCIA</a> <a class="agrega" onclick="agregaT('SEGUNDA INSTANCIA')">Agregar</a></li><li><a onclick="busTesauro('SENTENCIA')">SENTENCIA</a> <a class="agrega" onclick="agregaT('SENTENCIA')">Agregar</a></li>
						<li class="sin">
							<ul><li class="sin"><span class="eti">Término/s Relacionado/s Documentalmente</span></li><li><a onclick="busTesauro('CIERRE DE EDIFICIOS JUDICIALES')">CIERRE DE EDIFICIOS JUDICIALES</a> <a class="agrega" onclick="agregaT('CIERRE DE EDIFICIOS JUDICIALES')">Agregar</a></li><li><a onclick="busTesauro('ESTADO DE LA CAUSA')">ESTADO DE LA CAUSA</a> <a class="agrega" onclick="agregaT('ESTADO DE LA CAUSA')">Agregar</a></li><li><a onclick="busTesauro('FALTA DEL EXPEDIENTE EN LETRA')">FALTA DEL EXPEDIENTE EN LETRA</a> <a class="agrega" onclick="agregaT('FALTA DEL EXPEDIENTE EN LETRA')">Agregar</a></li><li><a onclick="busTesauro('INCOMPARECENCIA DE HEREDEROS')">INCOMPARECENCIA DE HEREDEROS</a> <a class="agrega" onclick="agregaT('INCOMPARECENCIA DE HEREDEROS')">Agregar</a></li><li><a onclick="busTesauro('MUERTE DEL PATROCINANTE')">MUERTE DEL PATROCINANTE</a> <a class="agrega" onclick="agregaT('MUERTE DEL PATROCINANTE')">Agregar</a></li><li><a onclick="busTesauro('RETIRO DE COPIAS')">RETIRO DE COPIAS</a> <a class="agrega" onclick="agregaT('RETIRO DE COPIAS')">Agregar</a></li></ul>
					</li>
						
				</ul>
			</li>
			
	
	</ul>
	</div>
	
	
	
	
	
	
	
	
	
	
	
		<div class="linea"><span class="eti">Materia: </span> <a onclick="busTesauro('DERECHO PROCESAL')">DERECHO PROCESAL</a> <a class="agrega" onclick="agregaT('DERECHO PROCESAL')">Agregar</a></div>
		
		<div class="linea"><span class="eti">Genérico: </span> <a onclick="busTesauro('TERMINACION DEL PROCESO')">TERMINACION DEL PROCESO</a></div>
		
		
		
		
		
		
		
		
	</div>

</body>
</html>
