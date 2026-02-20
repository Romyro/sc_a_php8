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
	$linkR = '<a href="javascript:rechazaSum('.$sumario.','.$id.')">Rechazar Sumario</a>';
	$linkss = "<div align='right' style='padding-right:2%; font-size:70%; '>".$linkM." - ".$linkB." - ".$linkR."</div>";//."    -     ".$linkL;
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
		if($voces!=""){
			//normalizar voces del tesauro
			$todas="";
			$V = explode('-', $voces);
			$longi = count($V); 
			for($i=0;$i<$longi;$i++){
				$voz = trim($V[$i]);
				$todas.= '<div id="'.$voz.'">'.$voz.'&nbsp;&nbsp;&nbsp;';
				$todas.= '<a onclick="subeT(\''.$voz.'\')" class="sube" title="Subir">|Subir|</a>';	
				$todas.= '&nbsp;&nbsp;';
				$todas.= '<a onclick="sacaT(\''.$voz.'\')" class="saca" title="Eliminar">|Borrar|</a></div>';
			}
		}
		
		
		$texto = $result->fields['texto'];	
		$fallo = $result->fields['fallo'];	
	}else{//($result->RecordCount()==1)
		$materia = "";			
		$voces = "";
		$texto = "";	
	}//($result->RecordCount()==1)
	echo utf8_encode($materia."@".$todas."@".$texto);
}

if($funcion=="modificaSum"){
	//materia; voces; texto; sumario;
	$pos = strpos($voces,".");
	//$voces = "<span class='eti'>Voces</span><br><span class='resp'>".strtoupper($voces)."</span><br>";
	if($pos!==0){$voces = '.'.$voces; }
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

?>
