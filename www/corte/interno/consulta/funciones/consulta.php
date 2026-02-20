<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//${$clave} = utf8_encode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php
if($funcion=="consulta"){
	//$total; cantidad de registros que se conocen, pude ser cero o vacio
	//$registro;  número de la fila o registro
	$sql= str_replace("\\","",$sql);
	
	$n = 1; //cantidad de registros a mostrar
	$m = $registro; //registro actual
	//echo $registro; exit;
	if($m==""){$m=0;}
	if($total==0 OR $total==""){
		//echo $sql;exit;
		$result = $db->Execute($sql) or die("Error en:  $sql. " . $db->ErrorMsg());
		$total = $result->RecordCount();	
	}//($total==0 OR $total=="")
	
	//$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	if($total > 0){
		$result = $db->SelectLimit($sql,$n,$m) or die("Error en: $sql. " . $db->ErrorMsg());
		if($result->RecordCount()>0){
			$id = $result->fields['id'];
			$fecha = date('d/m/Y', strtotime($result->fields['fecha']));
			$numero = trim($result->fields['expediente']);
			$caratula = trim($result->fields['actor']);
			$magistrados = trim($result->fields['magistrados']);
			$sala = trim($result->fields['sala']);
			$tipo = trim($result->fields['tipo']);
			$libro = trim($result->fields['libro']);
			$fojas = trim($result->fields['fojas']);
			$sumario = trim($result->fields['sumario']);
			$materia = trim($result->fields['materia']);
			$voces = trim($result->fields['voces']);
			$texto = trim($result->fields['texto']);
			$sumensc = trim($result->fields['sumensc']);
			$observaciones = trim($result->fields['observaciones']); 
			$fila = fila($fecha,$numero,$caratula,$magistrados,$sala,$tipo,$libro,$fojas,$sumario,$materia,$voces,$texto,$sumensc,$observaciones);						
			//echo $cant; exit;
			$navega = navega($m,$total);
			
			//echo "navegar: ".$navegar; exit;
			
		}else{//($result->RecordCount()>0)
			$registro = "";
		}//($result->RecordCount()>0)
	}//($total > 0)
	//echo $registro;
	echo utf8_encode($total."@".$fila."@".$navega."@".$m);		
}

function fila($fecha,$numero,$caratula,$magistrados,$sala,$tipo,$libro,$fojas,$sumario,$materia,$voces,$texto,$sumensc, $observaciones){$pos=1; 
	$expediente = "<span class='respu'>".$numero." - ".$caratula."</span><br>";	
	$fecha = "<span class='eti'>Fecha: </span><span class='respu'>".$fecha." - </span>";
	$ubicacion = "<span class='eti'>Ubicación: </span><span class='respu'>".$libro."-".$fojas."</span><br>";
	$magistrados = "<span class='eti'>Magistrados: </span><span class='respu'>".$magistrados."</span><br>";
	$sala = "Sala: <span class='respu'>".$sala."</span>";
	switch($tipo){
		case "S": $ti = "<span class='respu'>SENTENCIA - ".$sala."</span><br>"; break;
		case "A": $ti = "<span class='respu'>AUTO - ".$sala."</span><br>"; break;
		case "CP": $ti = "<span class='respu'>CORTE EN PLENO</span><br>"; break;
		case "P": $ti = "<span class='respu'>PLENARIO</span><br>"; break;
		default: $ti = "";
	}
	
	if($observaciones!=""){$observaciones = "<span class='eti'>Observaciones: </span><span class='respu'>".$observaciones."</span><br>"; }
	$fallo = $expediente.$fecha.$ti.$magistrados.$ubicacion.$observaciones;
	
	if($sumensc>0){$fallo.='<span class="subido">Sumario subido a base externa</span>';}
	
	
	$materia = "<div align='right' style='padding-right:2%; '><span class='eti'>Materia: </span><span class='resp'>".strtoupper($materia)."</span> </div>";
	$pos = strpos($voces,".");
	$voces = "<span class='eti'>Voces</span><br><span class='resp'>".strtoupper($voces)."</span><br>";
	if($pos===0){$voces.= '<span class="saij">Voces seg&uacute;n Tesauro S.A.I.J.</span>'; }
	//$voces.=$pos;
	
	
	
	//$texto = "<span class='eti'>Texto</span><br><p class=text>".$texto."</p>";
	$texto = "<p class=tex>".$texto."</p>";
	
	//$links.= "</p>";
	//$sumario = $materia.$voces.$texto.$links;
	$fila = $materia.$voces.$texto.$fallo;
	return $fila;
}

//$nn = navega(1,2);
//echo $nn;
function navega($m,$cant){
	//echo $cant;exit;
	$naveg = "";//"<hr><span class='reslabel'>&nbsp;Registros Encontrados: ".$total."</span>".$espacio;
	$actual = $m+1;
	$info = '<div align="right"><a href= "#" onClick="nuevaConsulta()">Nueva Consulta</a></div>';
	$info.= "<span class='respu'>Total: ";
	$info.= $actual."/".$cant."</span><hr>";	
	
	if($cant>1){
		if($m==0){
			$primero='<input name="p" type="button" id="p" onClick="nav(\'p\')" class="boNa" value="Primero" style="visibility:hidden; ">';
			$anterior='<input name="a" type="button" id="p" onClick="nav(\'a\')" class="boNa" value="Anterior" style="visibility:hidden; ">';
			$siguiente='<input name="s" type="button" id="s" onClick="nav(\'s\')" class="boNa" value="Siguiente">';
			$ultimo='<input name="u" type="button" id="p" onClick="nav(\'u\')" class="boNa" value="Último"><hr>';			
		}else{//($m==0)
			if($m >0 && $m < $cant-1){
				$primero='<input name="p" type="button" id="p" onClick="nav(\'p\')" class="boNa" value="Primero">';
				$anterior='<input name="a" type="button" id="p" onClick="nav(\'a\')" class="boNa" value="Anterior">';
				$siguiente='<input name="s" type="button" id="s" onClick="nav(\'s\')" class="boNa" value="Siguiente">';
				$ultimo='<input name="u" type="button" id="p" onClick="nav(\'u\')" class="boNa" value="Último"><hr>';				
			}else{//($m >0 && $m < $total-1)				
				if($m >0 && $m==($cant-1)){
					$naveg.= $primero.$anterior;
					$primero='<input name="p" type="button" id="p" onClick="nav(\'p\')" class="boNa" value="Primero">';
					$anterior='<input name="a" type="button" id="p" onClick="nav(\'a\')" class="boNa" value="Anterior">';
					$siguiente='<input name="s" type="button" id="s" onClick="nav(\'s\')" class="boNa" value="Siguiente" style="visibility:hidden; ">';
					$ultimo='<input name="u" type="button" id="p" onClick="nav(\'u\')" class="boNa" value="Último" style="visibility:hidden; "><hr>';		
				}//($m>0 && $m==($total-1))
			}//($m >0 && $m < $total-1)	
		}//($m==0)
	}//($total>1)
	
	$naveg.=$primero.$anterior.$siguiente.$ultimo;
	//$primero='<td width="25%" ><a href="#" onClick="nav(\'p\')">Primero</a></td>';	
	//$anterior='<td width="25%" ><a href="#" onClick="nav(\'a\')">Anterior</a></td>';
	//$siguiente='<td width="25%" ><a href="#" onClick="nav(\'s\')">Siguiente</a></td>';
	//$ultimo='<td width="25%" ><a href="#" onClick="nav(\'u\')">&Uacute;ltimo</a></td>';
	//$blanco='<td>width="25%">&nbsp;</td>';
	
	/*if($total>1){
		if($m==0){
			$naveg.= $siguiente.$ultimo;
			//$naveg.= $espacio.$espacio.$info;
		}else{
			if($m >0 && $m < $total-1){
				$naveg.= $primero.$anterior.$siguiente.$ultimo;
				//$naveg.= $espacio.$espacio.$info;
			}else{
				if($m>0 && $m==($total-1)){
					$naveg.= $primero.$anterior;
					//$naveg.= $espacio.$espacio.$espacio.$info;
				}
			}
		}				
	}else{$naveg="";}		*/
	//$naveg.=$espacio.$espacio.$espacio.$info;
	
	//$inicio = '<table width="40%"  border="0" cellspacing="0" cellpadding="0"><tr>';
	//$fin ='</tr></table>';
	//$tabla = $inicio.$naveg.$fin;
	return $info.$naveg;	
	
}
?>
