<?php
//FALLOS
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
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
	$taFal = "jc_fallos";
	$camposFal = $taFal.".id_fallo,";
	$camposFal.= $taFal.".fecha,";
	$camposFal.= $taFal.".numero,";
	$camposFal.= $taFal.".caratula,";
	$camposFal.= $taFal.".juez,";
	$camposFal.= $taFal.".instancia,";
	$camposFal.= $taFal.".circunscripcion,";
	$camposFal.= $taFal.".tipo,";
	$camposFal.= $taFal.".materia,";
	$camposFal.= $taFal.".voces,";
	$camposFal.= $taFal.".web";	
	
	if(isset($libre)){
		$li = explode(" ",$libre);
		$longL = count($li);
		$sqlLibre = "";
		for($i=0;$i<$longL;$i++){
			$sqlLibre.= " AND CONCAT(".$taFal.".materia,".$taFal.".voces) LIKE '%".$li[$i]."%'"; 			
		}//for
	}else{$sqlLibre="";}// echo $sqlLibre; exit;
	
	if(isset($tesauro)){
		$te = explode("-",$tesauro);
		$longT = count($te);
		$sqlTesauro ="";
		for($i=0;$i<$longT;$i++){
			$sqlTesauro.= " AND ".$taFal.".voces LIKE '%".trim($te[$i])."%'"; 
		}//for
	}else{$sqlTesauro="";}// echo $sqlTesauro;exit;
		
	if(isset($materia)){
		$sqlMateria ="";
		$sqlMateria.= " AND ".$taFal.".materia LIKE '%".$materia."%'"; 
	}else{$sqlMateria="";}// echo $sqlMateria;exit;
	
	if(isset($instancia) AND isset($circunscripcion)){
		$sqlInstancia = "";
		$sqlInstancia.= " AND ".$taFal.".instancia LIKE '".$instancia."'";
		$sqlInstancia.= " AND ".$taFal.".circunscripcion LIKE '".$circunscripcion."'";
	}else{$sqlInstancia = "";} //echo "sqlInstancia: ".$sqlInstancia; exit;

	if(isset($expediente)){
		//$sqlExpediente ="";
		$sqlExpediente = " AND ".$taFal.".numero LIKE '".$expediente."'"; 
	}else{$sqlExpediente="";}// echo $sqlExpediente;exit;

	if(isset($partes)){
		$pa = explode(" ",$partes);
		$longP = count($pa);
		$sqlPartes = "";
		for($i=0;$i<$longP;$i++){
			$sqlPartes.= " AND ".$taFal.".caratula LIKE '%".trim($pa[$i])."%'"; 			
		}//for
	}else{$sqlPartes="";}// echo $sqlPartes; exit;

	if(isset($preopinante)){
		$pr = explode(" ",$preopinante);				
		$sqlPreopinante = " AND ".$taFal.".juez LIKE '".trim($pr[0])."%'"; 					
	}else{$sqlPreopinante="";}// echo $sqlPreopinante; exit;

	if(isset($cota)){		
		if(isset($fecha)){
			$fe = explode("/",$fecha);
			$fecha = $fe[2].$fe[1].$fe[0];
			$sqlFecha = " AND ".$taFal.".fecha ".$cota." '".$fecha."'"; 
		}else{$sqlFecha="";}
	}else{$sqlFecha="";} //echo $sqlFecha; exit;
	
	$sqlFallo = $sqlLibre.$sqlTesauro.$sqlMateria.$sqlInstancia.$sqlExpediente.$sqlPartes.$sqlPreopinante.$sqlFecha;
	$sqlFinal = "SELECT * FROM jc_fallos ";
	$sqlFinal.= "WHERE id_fallo > 0 ";
	$sqlFinal.= $sqlFallo;
	$sqlFinal.= " ORDER BY fecha DESC ";
	//echo "<br>".$sqlFallo; exit;
	
	//EJECUTAR CONSULTA
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = $sqlFinal; // echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount();
	
	if($total > 0){
		// execute query	// get 5 rows, starting from row 0 SelectLimit($query, 5, 0) 	
		//$mostrar: cantidad de registros a mostrar
		$result = $db->SelectLimit($query, $mostrar, $desde) or die("Error in query: $query. " . $db->ErrorMsg());
		$encontrados = $result->RecordCount();	
		//iterate through resultset	
		if($encontrados > 0){
			$registros="";
			while(!$result->EOF){
				$id_fallo = $result->fields['id_fallo']; //echo $id_fallo; exit;
				$fecha = $result->fields['fecha']; $fecha = date('d/m/Y',strtotime($fecha));//echo $fecha; exit;
				$numero = $result->fields['numero']; //echo $expediente."<br>"; //exit;
				$caratula = $result->fields['caratula']; //echo $actor."<br>"; //exit;
				$juez = $result->fields['juez']; //echo $magistrados."<br>"; //exit;
				$instancia = $result->fields['instancia']; //echo $instancia."<br>"; exit;
				$circunscripcion = $result->fields['circunscripcion']; //echo $circunscripcion."<br>"; //exit;
				$tipo = $result->fields['tipo']; //echo $tipo."<br>"; //exit;
				$materia = $result->fields['materia']; //echo $materia."<br>"; //exit;
				$voces = $result->fields['voces']; //echo $voces."<br>"; //exit;
				$web = $result->fields['web']; //echo $web."<br>"; //exit;
				
				//Consultar Nombre del Tribunal y determinar TABLA a la que pertenece el registro
				$que = "SELECT juzgado, circ FROM tribunales WHERE breve LIKE '".$instancia."' ";
				$que.= "AND circunscripcion LIKE '".$circunscripcion."'"; //echo $que; exit;
				$res = $db->Execute($que) or die ("ERROR: $que. ".$db->ErrorMsg());
				if($res->RecordCount()==1){
					$juzgado = $res->fields['juzgado'];
					$circ = $res->fields['circ'];
					$tribunal = $juzgado." - ".$circ;
				}
				//Fin Consulta Nombre del Tribunal
				
				$registro = armaReg($id_fallo,$fecha,$numero,$caratula,$juez,$tribunal,$tipo,$web,$materia,$voces);				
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

function armaReg($id_fallo,$fecha,$numero,$caratula,$juez,$tribunal,$tipo,$web,$materia,$voces){
	$reg = "";//"<div id=esRegistro>";
//materia	
	if($materia==""){$materia="Sin Consignar";}
	else{$materia=strtoupper($materia); $materia=sinBlancos($materia);}
	$reg.= "<div align='right' style='padding-right:2%; '><span class='eti'>&nbsp;</span>";
	$reg.= "<span class='resp'>".$materia."&nbsp;&nbsp;</span></div>";
//voces	
	$vo="";
	$vo.= strtoupper($voces);
	$vo=sinBlancos($vo);
	$reg.= "<p class=tex>";
	$reg.= "<span class='eti'>Voces:</span><br>";
	$reg.= "<span class='resp'>".$vo."</span><br><br>";
//expediente	
	$expte = sinBlancos($caratula);
	$expte = sinBlancos($expte);
	$expte = strtoupper($expte);	
	$reg.= "<span class='eti'>Expte.: </span>";
	$reg.= "<span class='respu'>".$numero." - ".$expte."</span><br>";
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
	$reg.= "<span class='eti'>Fecha: </span><span class='respu'>".$fecha;
	$reg.=  $ti."</span><br>";
//tribunal
	$tri = strtoupper($tribunal);
	$reg.= "<span class='eti'>Tribunal: </span>";
	$reg.= "<span class='respu'>".$tri."</span><br>";
//magistrados	
	$mag = strtoupper($juez);	
	$mag = sinBlancos($juez);
	$reg.= "<span class='eti'>Juez: </span>";
	$reg.= "<span class='respu'>".$mag."</span></p>";
	$reg = normalHtml($reg);
//Link texto completo del fallo	
	$link = '<a href="'.$web.'" target="_blank" >Fallo Completo</a>&nbsp;&nbsp;&nbsp;';	
	//$reg.= $link;
//Casilla para seleccionar
$tabla = "jc";
	$elige= '<div id="loElige">'.$link.'<a href="index.php" onclick="elig(\''.$id_fallo.'\',\''.$tabla.'\',\''.$vo.'\'); return false" >Seleccionar</a></div>';
	$reg.=$elige;
//************************

	$reg = guiones($reg);
	$reg = sinBlancos($reg);
	return $reg;
}




/****************************************/
if($funcion=="falloTexto"){
	//fallo, ta	
	$query = "SELECT f_completo FROM ".$ta." ";
	$query.= "WHERE fallo LIKE '".$fallo."'"; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()>0){
		$f_completo = $result->fields['f_completo'];
	}else{$f_completo="";}
	echo $f_completo;
}

?>
