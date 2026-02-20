<?php
//FALLOS
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;

if($funcion=="consultar"){
	if(isset($libre)){
		$li = explode(" ",$libre);
		$longL = count($li);
		$sqlLibre = "";
		for($i=0;$i<$longL;$i++){
			$sqlLibre.= " AND CONCAT(materia,voces,texto) LIKE '%".$li[$i]."%'"; 			
		}//for
	}else{$sqlLibre="";}// echo $sqlLibre; exit;
	
	if(isset($voces)){
		$te = explode("-",$voces);
		$longT = count($te);
		$sqlVoces ="";
		for($i=0;$i<$longT;$i++){
			$sqlVoces.= " AND voces LIKE '%".trim($te[$i])."%'"; 
		}//for
	}else{$sqlVoces="";}// echo $sqlTesauro;exit;
		
	if(isset($materia)){
		$sqlMateria ="";
		$sqlMateria.= " AND materia LIKE '%".$materia."%'"; 
	}else{$sqlMateria="";}// echo $sqlMateria;exit;
	
	if(isset($expediente)){
		//$sqlExpediente ="";
		$sqlExpediente = " AND expediente LIKE '".$expediente."'"; 
	}else{$sqlExpediente="";}// echo $sqlExpediente;exit;

	if(isset($caratula)){
		$ca = explode(" ",$caratula);
		$longC = count($ca);
		$sqlCaratula="";
		for($i=0;$i<$longC;$i++){
			$sqlCaratula.= "AND caratula LIKE '%".trim($ca[$i])."%'"; 
		}//for
	}else{$sqlCaratula="";}// echo $sqlPartes; exit;

	
	//EJECUTAR CONSULTA
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM ot_fallos, ot_sumarios ";
	$query.= "WHERE ot_fallos.id_fallo = ot_sumarios.id_fallo ";
	$query.= $sqlLibre;
	$query.= $sqlVoces;
	$query.= $sqlMateria;
	$query.= $sqlExpediente; 
	$query.= "ORDER BY ot_fallos.fecha DESC ";//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount(); //echo $total; exit;
	if($total > 0){
		// execute query	// get 5 rows, starting from row 0 SelectLimit($query, 5, 0) 	
		//$mostrar: cantidad de registros a mostrar
		$result = $db->SelectLimit($query, $mostrar, $desde) or die("Error in query: $query. " . $db->ErrorMsg());
		$encontrados = $result->RecordCount();
		$registros="";	
		if($encontrados > 0){
			//iterate through resultset	
			while(!$result->EOF){
				$id_fallo = $result->fields['id_fallo']; //echo $id_fallo; exit;
				$fecha = $result->fields['fecha']; $fecha = date('d/m/Y',strtotime($fecha));//echo $fecha; exit;
				$expediente = $result->fields['expediente']; //echo $expediente."<br>"; //exit;
				$caratula = $result->fields['caratula']; //echo $objeto."<br>"; //exit;
				$magistrados = $result->fields['magistrados']; //echo $magistrados."<br>"; //exit;
				$tipo = $result->fields['tipo']; //echo $tipo."<br>"; //exit;
				$origen = $result->fields['origen']; //echo $libro."<br>"; //exit;
				$observaciones = $result->fields['observaciones']; //echo $observaciones."<br>"; //exit;
				$sumario = $result->fields['sumario']; //echo $sumario."<br>"; //exit;
				$materia = $result->fields['materia']; //echo $materia."<br>"; //exit;
				$voces = $result->fields['voces']; //echo $voces."<br>"; //exit;
				$texto = $result->fields['texto']; //echo $texto."<br>"; //exit;
				
				$registro = armaFS($id_fallo,$fecha,$expediente,$caratula,$magistrados,$tipo,$origen,$observaciones,$sumario,$materia,$voces,$texto);				
				//$registro = guiones($registro);		
				$registros.= $registro;
				$result->MoveNext();
			}//while		
		}//($encontrados > 0)
	}else{//($total > 0)
		$encontrados = "";
		$registro = "";		
	}//($total > 0)
	
	$db->Close();
	echo utf8_encode($total."@@".$encontrados."@@".$registros."@@".$query);	
}

function armaFS($idf,$fecha,$expediente,$caratula,$magistrados,$tipo,$origen,$observaciones,$sum,$materia,$voces,$texto){
	$reg = "";//"<div id=esRegistro>";
//materia	
	if($materia==""){$materia="Sin Consignar";}
	else{$materia=strtoupper($materia); $materia=sinBlancos($materia);}
	//$reg.= "<div align='right' style='padding-right:2%; '><span class='eti'>Materia: </span>";
	$reg.= "<div align='right' style='padding-right:2%; '><span class='eti'>&nbsp;</span>";
	$reg.= "<span class='resp'>".$materia."&nbsp;&nbsp;</span></div><br>";
//voces	
	$vo="";
	if($voces!=""){$vo.= strtoupper($voces);}
	$vo=sinBlancos($vo);
	$reg.= "<p class=tex>";
	$reg.= "<span class='eti'>Voces:</span><br>";
	$reg.= "<span class='resp'>".$vo."</span></p><br>";
//texto
	$reg.= "<p class=tex><span class='eti'>Texto: </span><br>";
	$reg.= sinBlancos($texto)."</p><br>";
//expediente	
	$expte = sinBlancos($caratula);
	$expte = $expediente." - ".strtoupper($expte);
	//$reg.= "<p class='tex'><span class='eti'>Expte.: </span><br>";
	$reg.= "<p class='tex'>";
	$reg.= "<span class='respu'>".$expte."</span></p>";
//fecha - tipo	
	if($tipo!=""){
		$ti = " - ";
		switch($tipo){	
			case "S": $ti.= "SENTENCIA"; break;
			case "A": $ti.= "AUTO"; break;
			case "CP": $ti.= "CORTE EN PLENO"; break;
			case "P": $ti.= "PLENARIO"; break;
			default: $ti.= "";		
		}
	}else{$ti="";}
	$reg.= "<p class='tex'><span class='eti'>Fecha: </span><span class='respu'>".$fecha;
	$reg.=  $ti."</span></p>";
//origen
	if($origen!=""){
		$tri = strtoupper($origen);
		$reg.= "<p class='tex'><span class='eti'>Origen: </span>";
		$reg.= "<span class='respu'>".$tri."</span></p>";
	}
//magistrados	
	$mag = strtoupper($magistrados);	
	//if($disidentes!=""){$mag.= " - ".strtoupper($disidentes);}
	$mag = sinBlancos($magistrados);
	$reg.= "<p class='tex'><span class='eti'>Magistrados: </span>";
	$reg.= "<span class='respu'>".$mag."</span></p>";
//observaciones
	if($observaciones!=""){
		$reg.= "<p class='tex'><span class='eti'>Observaciones: </span>";
		$reg.= "<span class='respu'>".$observaciones."</span></p>";
	}
	$reg = guiones($reg);
	$reg = sinBlancos($reg);
	//echo $reg; exit;
	return $reg;
}

?>
