<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
?>
<?php
if($funcion=="buscaSum"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM cor_sumarios WHERE ";
	$query.= "fallo = '".$id."'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		while (!$result->EOF){
			$sumario = $result->fields['sumario'];	
			$materia = $result->fields['materia'];	
			$thesauro = $result->fields['thesauro'];	
			$voces = $result->fields['voces'];	
			$texto = $result->fields['texto'];	
			$fallo = $result->fields['fallo'];		
			$registro = formaSum($id,$sumario,$materia,$thesauro,$voces,$texto);	
			$mostrar.= $registro."";
			$result->MoveNext();
		}//while
	}//($result->RecordCount()==0)
	echo utf8_encode($cantidad."@".$mostrar);
}

function formaSum($id,$sumario,$materia,$thesauro,$voces,$texto){
	$materia = "<div align='right' style='padding-right:2%; '><span class='eti'>Materia: </span><span class='resp'>".strtoupper($materia)."</span> </div>";
	$voces = "<span class='eti'>Voces</span><br><span class='resp'>".strtoupper($voces)."</span><br>";
	$texto = "<p class=text>".$texto."</p>";
	$links = links($sumario,$id);
	//$links.= "</p>";
	$sumario = $materia.$voces.$texto.$links;
	$sumario = "<div class='unSum'>".$sumario."</div>";
	return $sumario;	
}


function links($sumario,$id){
	$linkM = '<a href="../carga/sumModifica.php?sumario='.$sumario.'&id='.$id.'">Modificar Sumario</a>';
	$linkB = '<a href="javascript:eliminaSum('.$sumario.','.$id.')">Eliminar Sumario</a>';
	//$linkL = '<a href="javascript:agregaRef('.$sumario.','.$id.')">Agregar Normativa</a>';
	//$linkL = '<a href="../carga/refCarga.php?sumario='.$sumario.'&id='.$id.'">Normativa</a>';
	$linkss = "<div align='right' style='padding-right:2%; font-size:70%; '>".$linkM."     -     ".$linkB."</div>";//."    -     ".$linkL;
	return $linkss;
}

if($funcion=="grabaSum"){
	//id; materia; voces; texto;
	$query = "INSERT INTO cor_sumarios (materia, thesauro, voces, texto, fallo) ";
	$query.= "VALUES ('$materia', '$thesauro', '$voces', '$texto', '$id')";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	if($afectados==1){
		//consultar el id del nuevo sumario
		$query = "SELECT sumario FROM cor_sumarios ";
		$query.= "WHERE sumario = (SELECT MAX(sumario) FROM cor_sumarios)";
		//echo $query; exit;
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$sumario = $result->fields['sumario'];	
	}//($afectados==1)
	echo $afectados."@".$sumario;
}

if($funcion=="editaSum"){
	//sumario
	$query = "SELECT * FROM cor_sumarios ";
	$query.= "WHERE sumario = '".$sumario."'";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==1){
		$sumario = $result->fields['sumario'];	
		$materia = $result->fields['materia'];	
		$thesauro = $result->fields['thesauro'];	
		$voces = $result->fields['voces'];	
		$texto = $result->fields['texto'];	
		$fallo = $result->fields['fallo'];	
	}else{//($result->RecordCount()==1)
		$materia = "";			
		$voces = "";
		$texto = "";	
	}//($result->RecordCount()==1)
	echo utf8_encode($materia."@".$voces."@".$texto);
}

if($funcion=="modificaSum"){
	//materia; voces; texto; sumario;
	$query = "UPDATE cor_sumarios SET materia = '$materia',
									  voces = '$voces',
	                                  texto = '$texto' ";									  
	$query.="WHERE sumario = '$sumario'";
	//echo "\n".$query."\n";	exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); 
	echo $afectados;		
}

if($funcion=="eliminaSum"){
	//id, sumario
	$query = "DELETE FROM cor_sumarios WHERE sumario = '".$sumario."'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	if($registros==1){//Modificar el campo relacionados de la tabla cor_fallos;
		//buscar campo relacionados de cor_fallos
		$query = "SELECT relacionados FROM cor_fallos WHERE id = '".$id."'";
		//echo $query; exit;
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		if($db->Affected_Rows()==1){
			$relacionados=$result->fields['relacionados'];	
			//echo $relacionados."\n"; //exit;//$rel = explode("-",$rel);
			$rel=ereg_replace( $sumario, "", $relacionados );	
			$rel=ereg_replace( "^(-)|(-)$", "", $rel );
			$rel=ereg_replace( "(--)", "-", $rel );	
			//$rel = ereg_replace( $sumario, "", $relacionados );			
			//$rel = ereg_replace( "--", "-", $relacionados );
			//echo $rel;
			//grabar el nuevo relacionados en cor_fallos
			$query = "UPDATE cor_fallos SET relacionados = '$rel' WHERE id = '".$id."'";
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		}//($db->Affected_Rows()==1)
	}//($registros==1)
	echo $registros;		
}

if($funcion=="esSumario"){
	//sumario
	$query = "SELECT * FROM cor_sumarios WHERE ";
	$query.= "sumario = '".$sumario."'";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	if($result->RecordCount()==1){
		$sumario = $result->fields['sumario'];	
		$materia = $result->fields['materia'];	
		$thesauro = $result->fields['thesauro'];	
		$voces = $result->fields['voces'];	
		$texto = $result->fields['texto'];	
		$fallo = $result->fields['fallo'];		
		$registro = formaSum($id,$sumario,$materia,$thesauro,$voces,$texto);			
		$regtro = ereg_replace("(\<a).*(\/a>)","",$registro);
	}else{//($result->RecordCount()==1)
		$regtro = "";
	}//($result->RecordCount()==1)
	echo $regtro;
}

$db->Close();
/*
if($funcion=="grabaFallo"){
	//fecha tipo numero caratula magistrados sala libro fojas
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$alta = date('YmdHis');
	//calcular nº de fallo que correspondería;
	$query = "SELECT fallo FROM cor_fallos ";
	$query.= "WHERE fallo = (SELECT MAX(fallo) FROM cor_fallos)";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$fallo = $result->fields['fallo'];	
	$fallo = (int)$fallo;
	$fallo.= 1;
	//echo $fallo;
	$query = "INSERT INTO cor_fallos (fecha, fallo, tipo, expediente, actor, magistrados, sala, libro, fojas, alta) ";
	$query.= "VALUES ('$fecha', '$fallo', '$tipo', '$numero', '$caratula', '$magistrados', '$sala', '$libro', '$fojas', '$alta')";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	if($afectados == 1){
		//consultar campo id
		$query = "SELECT id FROM cor_fallos WHERE id = (SELECT MAX(id) FROM cor_fallos)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$id = $result->fields['id'];	
	}
	echo $afectados."@".$id;
}

if($funcion=="muestraFallo"){
	//funcion id
	$query = "SELECT * FROM cor_fallos WHERE id = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	
	$id = $result->fields['id'];
	$fallo = $result->fields['fallo'];
	$fecha = $result->fields['fecha'];
	$numero = $result->fields['expediente'];
	$caratula = $result->fields['actor'];
	$magistrados = $result->fields['magistrados'];
	$caratula = $result->fields['actor'];
	$sala = $result->fields['sala'];
	$libro = $result->fields['libro'];
	$fojas = $result->fields['fojas'];
	$tipo = $result->fields['tipo'];
	$registro = formaFallo($id,$fallo,$fecha,$numero,$caratula,$magistrados,$caratula,$sala,$libro,$fojas,$tipo);	
	echo $registro;
}

function formaFallo($id,$fallo,$fecha,$numero,$caratula,$magistrados,$caratula,$sala,$libro,$fojas,$tipo){
	$expediente = $numero." - ".$caratula."<br>";	
	$fecha = "Fecha: ".$fecha."<br>";
	$ubicacion = "Ubicación: ".$libro."-".$fojas."<br>";
	$magistrados = "Magistrados: ".$magistrados."<br>";
	$sala = "Sala: ".$sala;
	switch($tipo){
		case "S": $ti = "SENTENCIA - ".$sala."<br>"; break;
		case "A": $ti = "AUTO - ".$sala."<br>"; break;
		case "CP": $ti = "CORTE EN PLENO<br>"; break;
		case "P": $ti = "PLENARIO<br>"; break;
		default: $ti = "";
	}
	$fallo = $expediente.$fecha.$ti.$magistrados.$ubicacion;
	return $fallo;
}


$db->Close();
?>
<?php
/*
if($funcion=="grabaFallo"){
	//fecha,numero,caratula,voces,origen,fuente,texto
	
	$numero = trim($numero);
	$caratula = strtoupper($caratula);
	$caratula = trim($caratula);
	$voces = trim($voces);
	$origen = trim($origen);
	$fuente = trim($fuente);
	
		
	$query = "INSERT INTO bol_fallos (fecha, numero, caratula, voces, origen, texto, alta) ";
	$query.= "VALUES ('$fecha', '$numero', '$caratula', '$voces', '$origen', '$texto', '$alta')";
	//echo "\n".$query."\n";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	if($result){echo "1";}
	else{echo "0";}
	$db->Close();
}
?>
<?php
if($funcion=="armaFallos"){
	//fecha
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	//echo $fecha;
	//exit;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//FALLOS
	$query = "SELECT * FROM bol_fallos WHERE fecha = '".$fecha."'";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	//echo $query;
	//exit;
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()=0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_fallo'];
				$numero = $result->fields['numero'];
				$numero = strtolower($numero);
				$numero = ucwords($numero);
				$caratula = $result->fields['caratula'];
				$caratula = strtoupper($caratula);
				$origen = $result->fields['origen'];
				$voces = $result->fields['voces'];
				$fuente = $result->fields['fuente'];
				$link = "<a href='javascript:abrirFallo(".$id.")'>Texto Completo</a>";
				
				$mostrar .= $voces."<br>".$numero."<br>".$caratula."<br>".$origen."<br>".$fuente."<br>".$link."<br><br><br>";
				$result->MoveNext();
			}//end while (!$result->EOF)
			echo "<span style='font-size:medium; font-weight:bold; text-decoration:underline;' >FALLOS<br><br></span>".$mostrar;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()=0
	$db->Close();
}
?>
<?php
if($funcion=="buscaFallo"){
	$query = "SELECT * FROM bol_fallos WHERE id_fallo = $id";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	if($result){
		$cant=$result->RecordCount();
		if($cant==1){
			$id = $result->fields['id_fallo'];
			$numero = $result->fields['numero'];
			$numero = strtolower($numero);
			$numero = ucwords($numero);
			$caratula = $result->fields['caratula'];
			$caratula = strtoupper($caratula);
			$origen = $result->fields['origen'];
			$voces = $result->fields['voces'];
			$fuente = $result->fields['fuente'];
			$datos= $voces."<br>".$numero."<br>".$caratula."<br>".$origen."<br>".$fuente."<br>";
			
			$texto = $result->fields['texto'];	
			$texto =  htmlentities(removeEvilTags($texto));
			//$texto = strip_tags_attributes($texto,array('<p>'));	
		
		}else{//$cant==1
			$datos= "";			
			$texto = "";
		}//$cant==1
	}else{//$result
		$datos= "";			
		$texto = "";
	}//$result
	$db->Close();
	echo $datos."@".$texto;
}
?>
<?php

if($funcion=="listaFallos"){
	//fecha
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//FALLOS
	$query = "SELECT * FROM bol_fallos WHERE fecha = '".$fecha."'";
	//echo $query;
	//exit;
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()=0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_fallo'];
				//$titulo = $result->fields['doc_titulo'];
				//$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
				$numero = $result->fields['numero'];
				$caratula = $result->fields['caratula'];
				$caratula = "Caratula: ".strtoupper($caratula)."<br>";
				$origen = $result->fields['origen'];
				$voces = $result->fields['voces'];
				$voces = "<li><strong>".strtoupper($voces)."</strong><br>";
				//$voces = ."<br>";
				//$texto = $result->fields['texto'];
				$fuente = $result->fields['fuente'];		
				$link = '<a href="falloEdita.php?id='.$id.'" target="_self">Modificar</a></li><br>';
				
				$mostrar .= $voces.$caratula.$link;
				$result->MoveNext();
			}//end while (!$rDoctrina->EOF)
			$inicio="<ul>";
			$fin="</ul>";
			echo $inicio.$mostrar.$fin;
		}else{//$rDoctrina->RecordCount()>0
		}//$rDoctrina->RecordCount()>0
	}//$rDoctrina->RecordCount()=0
	$db->Close();
}


if($funcion=="editaFallo"){
	$query = "SELECT * FROM bol_fallos WHERE id_fallo = $id";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	if($result){
		$id = $result->fields['id_fallo'];
		$fecha = $result->fields['fecha'];
		$fecha = date('d/m/Y', strtotime($fecha));	
		$numero = $result->fields['numero'];
		$caratula = $result->fields['caratula'];
		$caratula = strtoupper($caratula);
		$origen = $result->fields['origen'];
		$voces = $result->fields['voces'];
		$voces = strtoupper($voces);
		$texto = $result->fields['texto'];
		$fuente = $result->fields['fuente'];		
	}else{//$result
		$id = "";
		$fecha = "";
		$numero = "";
		$caratula = "";
		$origen = "";
		$voces = "";
		$texto = "";
		$fuente = "";		
	}//$result
	$db->Close();
	echo $id."@".$fecha."@".$numero."@".$caratula."@".$origen."@".$voces."@".$texto."@".$fuente;
}

if($funcion=="modificaFallo"){
	//echo "ENTRO";
	$fe = explode("/",$fecha);
	$alta = date('YmdHis');
	$fecha = $fe[2].$fe[1].$fe[0];
	$query = "UPDATE bol_fallos SET fecha = '$fecha',
	                                numero = '$numero',
									caratula = '$caratula',
									origen = '$origen',
									voces = '$voces',									
									fuente = '$fuente',
									modifica = '$alta',
									texto = '$texto' ";									  
	$query.="WHERE id_fallo = '$id'";
	//echo "\n".$query."\n";	
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	if($result){echo "1";}
	else{
		echo "0";
		echo "\n".$query."\n";
	}
	$db->Close();
}
?>
<?php
if($funcion=="listBorraFallos"){
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_fallos WHERE fecha = '".$fecha."'";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()=0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_fallo'];
				$numero = $result->fields['numero'];
				$caratula = $result->fields['caratula'];
				$caratula = "Caratula: ".strtoupper($caratula)."<br>";
				$origen = $result->fields['origen'];
				$voces = $result->fields['voces'];
				$voces = "<li><strong>".strtoupper($voces)."</strong><br>";
				$fuente = $result->fields['fuente'];		
				$link = "<a href='javascript:eliminaFallo(".$id.")'>Eliminar</a></li><br>";	
				$mostrar .= $voces.$caratula.$link;
				$result->MoveNext();
			}//end while (!$result->EOF)
			$inicio="<ul>";
			$fin="</ul>";
			echo $inicio.$mostrar.$fin;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()=0
	$db->Close();
}

if($funcion=="borraFallo"){	
	$query = "DELETE FROM bol_fallos WHERE id_fallo = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	$db->Close();
	echo $registros;
}

?>
<?php
//****
if($funcion=="fallosTodos"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_fallos ORDER BY ".$campo." ".$metodo;
	//echo $query;
	//exit;
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$cantidad="";
		$inicio = "";
		$fila = "";
		$fin = "";	
	}else{//$result->RecordCount()=0
		$i=0;
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$i= $i+1;
				$id = $result->fields['id_fallo'];
				$fecha = $result->fields['fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				$voces = $result->fields['voces'];
				$voces = "<strong>".strtoupper($voces)."</strong>";
				$caratula = $result->fields['caratula'];
				$caratula = strtolower($caratula);
				$caratula = ucwords($caratula);
				$link = "<a href='javascript:abrirFallo(".$id.")'>Ver</a>";	
				$fila .= "<tr id='".$i."'>
							<!--<td class='rightAlign'>".$i."</td>-->
							<td>".$fecha."</td>
							<td>".$voces."</td>
							<td>".$caratula."</td>
							<td>".$link."</td>
						 </tr>";
				$result->MoveNext();				
			}//end while (!$result->EOF)
			
			$cantidad = "<hr><br><strong>&nbsp;Registros: ".$result->RecordCount()."</strong><br><br>";
			$inicio = '<table id="miTabla" cellpadding="0" cellpadding="0">
						<thead>
								<!--<th>Id</th>-->
								<th width="13%">
									<a href="javascript:fallosTodos(\'fecha\',\'ASC\')" class="linkImg">
										<img src="images/icon-table-sort-asc.png" />
									</a>									
									Fecha
									<a href="javascript:fallosTodos(\'fecha\',\'DESC\')" class="linkImg">
										<img src="images/icon-table-sort-desc.png" />
									</a>
									
								</th>		
								<th width="50%">
									<a href="javascript:fallosTodos(\'voces\',\'ASC\')" class="linkImg">
										<img src="images/icon-table-sort-asc.png" />
									</a>
									Voces
									<a href="javascript:fallosTodos(\'voces\',\'DESC\')" class="linkImg">
										<img src="images/icon-table-sort-desc.png" />
									</a>
								</th>
								<th width="35%">
									<a href="javascript:fallosTodos(\'caratula\',\'ASC\')" class="linkImg">
										&nbsp;<img src="images/icon-table-sort-asc.png" />&nbsp;
									</a>
									Carátula
									<a href="javascript:fallosTodos(\'caratula\',\'DESC\')" class="linkImg">
										&nbsp;<img src="images/icon-table-sort-desc.png" />&nbsp;
									</a>
								</th>
								<th width="2%">Ver</th>
										
						</thead>
					<tbody>';
			$fin = '</tbody>
						<tfoot>
							<tr>
								<!--<td></td>-->
								<td></td>
								<td></td>
								<td></td>	
								<td></td>					
							</tr>
						</tfoot>
					</table><br>';

		}//$result->RecordCount()>0
	}//$result->RecordCount()=0	
	$tabla = $cantidad.$inicio.$fila.$fin;
	echo $tabla;
}

if($funcion=="filtrar"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	if($campo=="fecha"){
		$fe = explode("/",$filtro);
		$fecha = $fe[2].$fe[1].$fe[0];
		$query = "SELECT * FROM bol_fallos WHERE ".$campo." = '".$fecha."'";
	}else{
		$query = "SELECT * FROM bol_fallos WHERE ".$campo." LIKE '%".$filtro."%'";
	}
	//echo $query;
	//exit;	
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$fila = "";			
	}else{//$result->RecordCount()=0
		while (!$result->EOF){
				$id = $result->fields['id_doctrina'];
				$fecha = $result->fields['fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				$voces = $result->fields['doc_titulo'];
				$voces = "<strong>".strtoupper($voces)."</strong>";
				$caratula = $result->fields['caratula'];
				$caratula = strtolower($caratula);
				$caratula = ucwords($caratula);
				$link = "<a href='javascript:abrirFallo(".$id.")'>Ver</a>";	
				$fila .= "<tr id='".$i."'>
							<td>".$fecha."</td>
							<td>".$voces."</td>
							<td>".$caratula."</td>
							<td>".$link."</td>
						 </tr>";
				$result->MoveNext();
		}				
	}//$result->RecordCount()=0
	
	$cantidad = "<hr><br><strong>&nbsp;Encontrados: ".$result->RecordCount()."</strong><br><br>";
	$inicio = '<table id="miTabla" cellpadding="0" cellpadding="0">
						<thead>
								<th width="13%">Fecha</th>		
								<th width="50%">Voces</th>
								<th width="35%">Caratula</th>
								<th width="2%">Ver</th>										
						</thead>
					<tbody>';
		$fin = '</tbody>
						<tfoot>
							<tr>								
								<td></td>
								<td></td>
								<td></td>	
								<td></td>					
							</tr>
						</tfoot>
				</table><br>';	
	$tabla = $cantidad.$inicio.$fila.$fin;
	echo $tabla;
}

if($funcion=="consultar"){
//echo $autor;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	if($fecha!=""){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];		
		$sqlFe = " AND fecha = '".$fecha."'";
	}else{$sqlFe = "";}
	
	if($numero!=""){
		$nu = explode(" ",$numero);
		$longNu = count($nu);
		for($i=0; $i<$longNu; $i++){
			$sqlNu .= " AND numero LIKE '%".$nu[$i]."%'";					
		}				
	}else{$sqlNu="";}	
	
	if($caratula!=""){
		$ca = explode(" ",$caratula);
		$longCa = count($ca);
		for($i=0; $i<$longCa; $i++){
			$sqlCa .= " AND caratula LIKE '%".$ca[$i]."%'"; 
		}
	}else{$sqlCa="";}
	
	if($origen!=""){		
		$or = explode(" ",$origen);
		$longOr = count($or);
		for($i=0; $i<$longOr; $i++){
			$sqlOr .= " AND origen LIKE '%".$or[$i]."%'";
		}
	}else{$sqlOr="";}
		
	if($fuente!=""){
		$fu = explode(" ",$fuente);
		$longFu = count($fu);
		for($i=0; $i<$longFu; $i++){
			$sqlFu .= " AND fuente LIKE '%".$fu[$i]."%'";
		}
	}else{$sqlFu="";}
	
	if($voces!=""){		
		$vo = explode(" ",$voces);
		$longVo = count($vo);
		for($i=0; $i<$longVo; $i++){
			$sqlVo .= " AND voces LIKE '%".$vo[$i]."%'";
		}
	}else{$sqlOr="";}
	//echo $sqlFu; exit;
	
	$query = "SELECT * FROM bol_fallos WHERE id_fallo > 0".$sqlFe.$sqlNu.$sqlCa.$sqlOr.$sqlFu;	
	//echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()==0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_fallo'];
				$fecha = $result->fields['fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				if($sqlFe!=""){
					$fecha = '<span style="background-color:#F2C8A6; font-size:90%; font-weight:bold; ">'.$fecha."</span>: ";
				}else{
					$fecha = $fecha.": ";
				}
				$fecha = "<li>".$fecha;
				
				$numero = $result->fields['numero'];
				$numero = resaltar($numero, $nu, '#6EB1EA');//manda: texto, vector con la/s paralabras a resaltar y color.
				$numero = "<ul><li>".strtoupper($numero)."  ";
				
				$caratula = $result->fields['caratula'];
				$caratula = resaltar($caratula, $ca, '#6EB1EA');
				$caratula = strtoupper($caratula)."<br>";
				
				$voces = $result->fields['voces'];
				$voces = resaltar($voces, $vo, '#EF9586');//manda: texto, vector con la/s paralabras a resaltar y color.
				$voces = "<li><strong>".strtoupper($voces)."</strong><br>";
				
				
				$origen = $result->fields['origen'];
				$origen = resaltar($origen, $or, '#6EEAE5');
				$origen = "<li>Origen: ".strtoupper($origen)."<br>";
				//$origen = ucwords($origen)."<br>";
				
				$fuente = $result->fields['fuente'];
				$fuente = resaltar($fuente, $fu, '#F0EC93');
				$fuente = strtoupper($fuente)."<br>";	
				//echo  $autor; exit;				
				$link = "<a href='javascript:verTexto(".$id.")'>Ver</a><br></ul>";	
				//$mostrar .= $titulo.$autor.$fecha.$fuente.$link;
				$mostrar .= $voces.$numero.$caratula.$origen.$fecha.$fuente.$link;
				
				$result->MoveNext();
			}//end while (!$result->EOF)
			$inicio="<ul>";
			$fin="</ul>";			
			$encontrados = $result->RecordCount()." Encontrados.";
			echo $encontrados.$inicio.$mostrar.$fin;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()==0
}

if($funcion=="consultarTexto"){
	$te = explode(" ",$texto);//vector a buscar
	$query = "SELECT texto FROM bol_fallos WHERE id_fallo = $id";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$texto="0";		
	}else{
		if($result->RecordCount()==1){
			$texto = $result->fields['texto'];
			$texto = resaltar($texto,$te,'#CBF8F4');			
		}else{
			if($result->RecordCount()>1){
				$texto = "2";
			}
		}
	}
	echo $texto;
	
}
*/
?>
