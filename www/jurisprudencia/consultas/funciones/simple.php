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
	${$clave} = utf8_decode(trim($valor));
	//echo $clave." = ".$valor."\n";
} //exit;


if($funcion=="generaSql"){
	// libre, tesauro, instancia, circunscripcion, cota, fecha, 
	
	$scFal = "sc_fallos".".id, ";
	$scFal.= "sc_fallos".".fallo, ";
	$scFal.= "sc_fallos".".fecha, ";
	$scFal.= "sc_fallos".".expediente, ";
	$scFal.= "sc_fallos".".actor, ";
	$scFal.= "sc_fallos".".demandado, ";
	$scFal.= "sc_fallos".".objeto, ";
	$scFal.= "sc_fallos".".magistrados, ";
	$scFal.= "sc_fallos".".disidentes, ";
	$scFal.= "sc_fallos".".instancia, ";
	//$scFal.= "sc_fallos".".sala, ";
	$scFal.= "sc_fallos".".circunscripcion, ";
	$scFal.= "sc_fallos".".tipo, ";
	$scFal.= "sc_fallos".".libro, ";
	$scFal.= "sc_fallos".".fojas, ";
	//$scFal.= "sc_fallos".".f_completo, ";
	$scFal.= "sc_fallos".".existefallo, ";
	$scFal.= "sc_fallos".".web, ";
	
	$scSum = "sc_sumarios".".sumario, ";
	$scSum.= "sc_sumarios".".materia, ";
	$scSum.= "sc_sumarios".".thesauro, ";
	$scSum.= "sc_sumarios".".voces, ";
	$scSum.= "sc_sumarios".".texto, ";
	$scSum.= "sc_sumarios".".fallo ";
	
	/*$scRel = "sc_relaciones".".id_relaciones, ";
	$scRel.= "sc_relaciones".".fallo, ";
	$scRel.= "sc_relaciones".".sumario, ";*/
	
	/*
	$scRef = "sc_referencias".".id, ";
	$scRef.= "sc_referencias".".norma, ";
	$scRef.= "sc_referencias".".descripcion, ";
	$scRef.= "sc_referencias".".numero, ";
	$scRef.= "sc_referencias".".articulo, ";
	$scRef.= "sc_referencias".".tipo, ";
	$scRef.= "sc_referencias".".ano, ";
	$scRef.= "sc_referencias".".inciso, ";*/
	
	$camposSC = $scFal.$scSum;
	
	$ccFal = "cc_fallos".".id, ";
	$ccFal.= "cc_fallos".".fallo, ";
	$ccFal.= "cc_fallos".".fecha, ";
	$ccFal.= "cc_fallos".".expediente, ";
	$ccFal.= "cc_fallos".".actor, ";
	$ccFal.= "cc_fallos".".demandado, ";
	$ccFal.= "cc_fallos".".objeto, ";
	$ccFal.= "cc_fallos".".magistrados, ";
	$ccFal.= "cc_fallos".".disidentes, ";
	$ccFal.= "cc_fallos".".instancia, ";
	//$ccFal.= "cc_fallos".".sala, ";
	$ccFal.= "cc_fallos".".circunscripcion, ";
	$ccFal.= "cc_fallos".".tipo, ";
	$ccFal.= "cc_fallos".".libro, ";
	$ccFal.= "cc_fallos".".fojas, ";
	//$ccFal.= "cc_fallos".".f_completo, ";
	$ccFal.= "cc_fallos".".existefallo, ";
	$ccFal.= "cc_fallos".".web, ";
	
	$ccSum = "cc_sumarios".".sumario, ";
	$ccSum.= "cc_sumarios".".materia, ";
	$ccSum.= "cc_sumarios".".thesauro, ";
	$ccSum.= "cc_sumarios".".voces, ";
	$ccSum.= "cc_sumarios".".texto, ";
	$ccSum.= "cc_sumarios".".fallo ";
	
	/*$ccRel = "cc_relaciones".".id_relaciones, ";
	$ccRel.= "cc_relaciones".".fallo, ";
	$ccRel.= "cc_relaciones".".sumario, ";*/
	/*
	$ccRef = "cc_referencias".".id, ";
	$ccRef.= "cc_referencias".".norma, ";
	$ccRef.= "cc_referencias".".descripcion, ";
	$ccRef.= "cc_referencias".".numero, ";
	$ccRef.= "cc_referencias".".articulo, ";
	$ccRef.= "cc_referencias".".tipo, ";
	$ccRef.= "cc_referencias".".ano, ";
	$ccRef.= "cc_referencias".".inciso, ";*/
	
	$camposCC = $ccFal.$ccSum;
/***************************************************/	
	$sqlLibreSC="";
	$sqlLibreCC="";
	if(isset($libre)){
		$li = explode(" ",$libre);
		$longL = count($li);
		$sqlLibre = "";
		for($i=0;$i<$longL;$i++){
			//$sqlLibre.= " AND CONCAT(".$taSum.".materia,".$taSum.".thesauro,".$taSum.".voces,".$taSum.".texto) LIKE '%".$li[$i]."%'"; 		
			$sqlLibreSC.= " AND CONCAT(sc_sumarios.materia,sc_sumarios.thesauro,sc_sumarios.voces,sc_sumarios.texto) LIKE '%".$li[$i]."%'"; 	
			$sqlLibreCC.= " AND CONCAT(cc_sumarios.materia, cc_sumarios.thesauro,cc_sumarios.voces, cc_sumarios.texto) LIKE '%".$li[$i]."%'"; 	
		}//for
	}else{
		$sqlLibreSC="";
		$sqlLibreCC="";
	}// echo $sqlLibre; exit;
	
	$sqlTesauroSC="";
	$sqlTesauroCC="";
	if(isset($tesauro)){
		$te = explode("-",$tesauro);
		$longT = count($te);
		$sqlTesauro ="";
		for($i=0;$i<$longT;$i++){			
			$sqlTesauroSC.= " AND ((CONCAT(sc_sumarios.thesauro,sc_sumarios.voces) LIKE '".trim($te[$i])."%') OR ("; 
			$sqlTesauroSC.= "CONCAT(sc_sumarios.thesauro,sc_sumarios.voces) LIKE '%-".trim($te[$i])."%'))"; 
			
			$sqlTesauroCC.= " AND ((CONCAT(cc_sumarios.thesauro,cc_sumarios.voces) LIKE '".trim($te[$i])."%') OR (";
			$sqlTesauroCC.= "CONCAT(cc_sumarios.thesauro,cc_sumarios.voces) LIKE '%-".trim($te[$i])."%'))"; 			
		}//for
	}else{
		$sqlTesauroSC="";
		$sqlTesauroCC="";
	}// echo $sqlTesauro;exit;
		
	$sqlInstanciaSC = "";
	$sqlInstanciaCC = "";
	if(isset($instancia) AND isset($circunscripcion)){
		if($instancia!="SC" AND $instancia!="SC1" AND $instancia!="SC2"){
			//$sqlInstanciaSC = " AND sc_fallos.instancia LIKE '".$instancia."'";		
			//$sqlInstanciaSC.= " AND sc_fallos.circunscripcion LIKE '".$circunscripcion."'";
			$sqlInstanciaSC = " AND sc_fallos.instancia LIKE 'CC%'";	
			$sqlInstanciaCC = " AND cc_fallos.instancia LIKE '".$instancia."'";
			$sqlInstanciaCC.= " AND cc_fallos.circunscripcion LIKE '".$circunscripcion."'";		
		}else{
			$sqlInstanciaSC = " AND sc_fallos.instancia LIKE 'SC%'";	
			$sqlInstanciaCC = " AND cc_fallos.instancia LIKE 'SC'";
			$sqlInstanciaCC.= " AND cc_fallos.circunscripcion LIKE '%'";		
		}
	}else{
		$sqlInstanciaSC = "";
		$sqlInstanciaCC = "";
	} //echo "sqlInstancia: ".$sqlInstancia; exit;
	
	$sqlFechaSC=""; 
	$sqlFechaCC="";
	if(isset($cota)){		
		if(isset($fecha)){
			$fe = explode("/",$fecha);
			$fecha = $fe[2].$fe[1].$fe[0];
			$sqlFechaSC = " AND sc_fallos.fecha ".$cota." '".$fecha."'";
			$sqlFechaCC = " AND cc_fallos.fecha ".$cota." '".$fecha."'"; 
		}else{$sqlFechaSC=""; $sqlFechaCC="";}
	}else{$sqlFechaSC=""; $sqlFechaCC="";} //echo $sqlFecha; exit;
/****************************************/

	$sqlSC = "SELECT ".$camposSC." ";
	$sqlSC.= "FROM sc_fallos, sc_sumarios, sc_relaciones ";
	$sqlSC.= "WHERE sc_fallos.fallo = sc_relaciones.fallo ";
	$sqlSC.= "AND sc_relaciones.sumario = sc_sumarios.sumario";
	$sqlSC.= $sqlLibreSC;
	$sqlSC.= $sqlTesauroSC;
	$sqlSC.= $sqlInstanciaSC;
	$sqlSC.= $sqlFechaSC;	
//	echo $sqlSC; exit;
	$sqlCC = "SELECT ".$camposCC." ";
	$sqlCC.= "FROM cc_fallos, cc_sumarios, cc_relaciones ";
	$sqlCC.= "WHERE cc_fallos.fallo = cc_relaciones.fallo ";
	$sqlCC.= "AND cc_relaciones.sumario = cc_sumarios.sumario";
	$sqlCC.= $sqlLibreCC;
	$sqlCC.= $sqlTesauroCC;
	$sqlCC.= $sqlInstanciaCC;
	$sqlCC.= $sqlFechaCC;	
//	echo $sqlCC; exit;

	$sql = "(".$sqlSC.") UNION (".$sqlCC.")";//echo $sql; exit;
	$sql.= " ORDER BY fecha DESC ";
	//EJECUTAR CONSULTA
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = $sql; //echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount();
	if($total > 0){
		// execute query	// get 5 rows, starting from row 0 SelectLimit($query, 5, 0) 	
		//$mostrar: cantidad de registros a mostrar
		$result = $db->SelectLimit($query, $mostrar, $desde) or die("Error in query: $query. " . $db->ErrorMsg());
		$encontrados = $result->RecordCount();	
		//iterate through resultset	
		if($encontrados > 0){
			while(!$result->EOF){
				$id_fallo = $result->fields['id']; //echo $id_fallo; exit;
				$fecha = $result->fields['fecha']; $fecha = date('d/m/Y',strtotime($fecha));//echo $fecha; exit;
				$expediente = $result->fields['expediente']; //echo $expediente."<br>"; //exit;
				$actor = $result->fields['actor']; //echo $actor."<br>"; //exit;
				$demandado = $result->fields['demandado']; //echo $demandado."<br>"; //exit;
				$objeto = $result->fields['objeto']; //echo $objeto."<br>"; //exit;
				$magistrados = $result->fields['magistrados']; //echo $magistrados."<br>"; //exit;
				$disidentes = $result->fields['disidentes']; //echo $disidentes."<br>"; //exit;
				$instancia = $result->fields['instancia']; //echo $instancia."<br>"; exit;
				//$sala = $result->fields['sala'];
				$circunscripcion = $result->fields['circunscripcion']; //echo $circunscripcion."<br>"; //exit;
				$tipo = $result->fields['tipo']; //echo $tipo."<br>"; //exit;
				$libro = $result->fields['libro']; //echo $libro."<br>"; //exit;
				$fojas = $result->fields['fojas']; //echo $fojas."<br>"; //exit;
				$existefallo = $result->fields['existefallo']; //echo $existefallo."<br>"; //exit;
				$web = $result->fields['web']; //echo $web."<br>"; //exit;
				$sumario = $result->fields['sumario']; //echo $sumario."<br>"; //exit;
				$materia = $result->fields['materia']; //echo $materia."<br>"; //exit;
				$tesauro = $result->fields['thesauro']; //echo $tesauro."<br>"; //exit;
				$voces = $result->fields['voces']; //echo $voces."<br>"; //exit;
				$texto = $result->fields['texto']; //echo $texto."<br>"; //exit;
				$fallo = $result->fields['fallo']; //echo $fallo."<br>"; //exit;
				
				//Consultar Nombre del Tribunal y determinar TABLA a la que pertenece el registro
				if($instancia!="SC" AND $instancia!="SC1" AND $instancia!="SC2"){
					$tabla = "cc_fallos";
					$que = "SELECT juzgado, circ FROM tribunales WHERE breve LIKE '".$instancia."' ";
					$que.= "AND circunscripcion LIKE '".$circunscripcion."'"; //echo $que; exit;
					$res = $db->Execute($que) or die ("ERROR: $que. ".$db->ErrorMsg());
					if($res->RecordCount()==1){
						$juzgado = $res->fields['juzgado'];
						$circ = $res->fields['circ'];
						$tribunal = $juzgado." - ".$circ;
					}
				}else{//($instancia!="SC")					
					$tabla = "sc_fallos";
					$tribunal = "SUPREMA CORTE DE JUSTICIA ";
					/*switch($sala){
						case "1": $tribunal.= "- SALA UNO"; break;
						case "2": $tribunal.= "- SALA DOS"; break;
						case "3": $tribunal.= "- SALA TRES"; break;
					}*/
				}		
				
				$registro = armaReg($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$existefallo,$web,$sumario,$materia,$tesauro,$voces,$texto,$tabla);
					
				$result->MoveNext();
			}//while
		}//($encontrados > 0)
	}else{//($total > 0)
		$encontrados="0";
		$registro="";
	}//($total > 0)
	$db->Close();
	echo utf8_encode($total."@@".$encontrados."@@".$registro."@@".$sql);
}



function armaReg($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$existefallo,$web,$sumario,$materia,$tesauro,$voces,$texto,$tabla){
	$reg = "";//"<div id=esRegistro>";
//materia	
	if($materia==""){$materia="Sin Consignar";}
	else{$materia=strtoupper($materia); $materia=sinBlancos($materia);}
	$reg.= "<div align='right' style='padding-right:2%; '><span class='eti'></span>";
	$reg.= "<span class='resp'>".$materia."</span></div>";
//voces	
	$vo="";
	if($tesauro!=""){$vo=strtoupper($tesauro);}
	if($voces!=""){$vo.=" - ".strtoupper($voces);}
	$vo=sinBlancos($vo);
	$reg.= "<p class=tex>";
	$reg.= "<span class='eti'>Voces:</span><br>";
	$reg.= "<span class='resp'>".$vo."</span><br><br>";
//texto
	$reg.= "<span class='eti'>Texto: </span><br>";
	$reg.= sinBlancos($texto)."<br><br>";
//expediente	
	$expte = sinBlancos($actor);
	if($demandado!=""){$expte.= " - ".sinBlancos($demandado);}
	if($objeto!=""){$expte.= " ".sinBlancos($objeto);}
	$expte= " - ".strtoupper($expte);
	$reg.= "<span class='eti'>Expte.: </span>";
	$reg.= "<span class='respu'>".$expediente.$expte."</span><br>";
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
	$mag = strtoupper($magistrados);	
	if($disidentes!=""){$mag.= " - ".strtoupper($disidentes);}
	$mag = sinBlancos($magistrados);
	$reg.= "<span class='eti'>Magistrados: </span>";
	$reg.= "<span class='respu'>".$mag."</span><br>";
//ubicación	
	if($fojas=="000"){$ubi="No Proporcionada Por El Tribunal De Origen.";}
	else{$ubi="L".$libro;}
	$reg.= "<span class='eti'>Ubicación: </span><span class='respu'>".$ubi."-";
	$reg.= $fojas."</span></p>";
//Link texto completo del fallo	
	$eF = $existefallo;
	$link="";
	if($tabla=="sc_fallos" OR $tabla=="cc_fallos"){
		switch($eF){
			case "s":				
				$link = '<a href="fallo.php?fallo='.$fallo.'&ta='.$tabla.'" target="_blank" >';
				$link.= 'Fallo Completo</a>&nbsp;&nbsp;&nbsp;';				
			break;
			case "w":
				$link = '<a href="'.$web.'" target="_blank" >Fallo Completo</a>&nbsp;&nbsp;&nbsp;';
			break;
			case "m": $link = ""; break;
			case "n": $link = ""; break;
			case "v": $link = ""; break;
		}		
	}else{$link="";}
	
//Link/s para seleccionar
	$elige= '<div id="loElige">'.$link.'<a href="index.php" onclick="elig(\''.$sumario.'\',\''.$tabla.'\',\''.$vo.'\'); return false" >Seleccionar</a></div>';
	$reg.=$elige;
//************************

	$reg = guiones($reg);
	$reg = sinBlancos($reg);
	return $reg;
}

?>