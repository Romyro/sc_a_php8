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
foreach($_POST AS $clave => $valor){//${$clave} = $valor;
	${$clave} = utf8_decode($valor);//echo $clave." = ".$valor."\n";
}//exit;

function esTabla($t){
	switch($t){
		case "SC": $t = "sc"; break;
		case "JCI": $t = "jc"; break;
		case "JQU": $t = "jc"; break;
		default: $t = "cc"; break;
	}
	return $t;
}

if($funcion=="consultar"){
	$ta=esTabla($tabla);		
	$taFal=$ta."_fallos";
	$taSum=$ta."_sumarios";
	$taRel=$ta."_relaciones";
	$taRef=$ta."_referencias";
	
	
	$camposFal = $taFal.".id,";
	$camposFal.= $taFal.".fallo,";
	$camposFal.= $taFal.".fecha,";
	$camposFal.= $taFal.".expediente,";
	$camposFal.= $taFal.".actor,";
	$camposFal.= $taFal.".demandado,";
	$camposFal.= $taFal.".objeto,";
	$camposFal.= $taFal.".magistrados,";
	$camposFal.= $taFal.".disidentes,";
	if($ta=="sc"){$camposFal.= $taFal.".sala,";}
	$camposFal.= $taFal.".instancia,";
	$camposFal.= $taFal.".circunscripcion,";
	$camposFal.= $taFal.".tipo,";
	$camposFal.= $taFal.".libro,";
	$camposFal.= $taFal.".fojas,";
	$camposFal.= $taFal.".existefallo,";
	$camposFal.= $taFal.".web";
	
	$camposSum = $taSum.".sumario, ".$taSum.".materia, ".$taSum.".thesauro, ".$taSum.".voces, ".$taSum.".texto, ".$taSum.".fallo";
	
	$camposRef = $taRef.".id, ".$taRef.".norma, ".$taRef.". descripcion, ".$taRef.". numero, ";
	$camposRef.= $taRef.".articulo, ".$taRef.". tipo, ".$taRef.". ano, ".$taRef.". inciso, ".$taRef.". provincia,  ".$taRef.".sumario";
	
	
	if(isset($libre)){
		$li = explode(" ",$libre);
		$longL = count($li);
		$sqlLibre = "";
		for($i=0;$i<$longL;$i++){
			$sqlLibre.= " AND CONCAT(".$taSum.".materia,".$taSum.".thesauro,".$taSum.".voces,".$taSum.".texto) LIKE '%".$li[$i]."%'"; 			
		}//for
	}else{$sqlLibre="";}// echo $sqlLibre; exit;
	
	if(isset($tesauro)){
		$te = explode("-",$tesauro);
		$longT = count($te);
		$sqlTesauro ="";
		for($i=0;$i<$longT;$i++){
			$sqlTesauro.= " AND ((CONCAT(".$taSum.".thesauro,".$taSum.".voces) LIKE '".trim($te[$i])."%') OR ("; 			
			$sqlTesauro.= "CONCAT(".$taSum.".thesauro,".$taSum.".voces) LIKE '%-".trim($te[$i])."%'))"; 
																											  
		}//for
	}else{$sqlTesauro="";}// echo $sqlTesauro;exit;
		
	if(isset($materia)){
		$sqlMateria ="";
		$sqlMateria.= " AND ".$taSum.".materia LIKE '%".$materia."%'"; 
	}else{$sqlMateria="";}// echo $sqlMateria;exit;
	
	if(isset($instancia) AND isset($circunscripcion)){
		$sqlInstancia = "";
		$sqlInstancia.= " AND ".$taFal.".instancia LIKE '".$instancia."'";
		$sqlInstancia.= " AND ".$taFal.".circunscripcion LIKE '".$circunscripcion."'";
	}else{$sqlInstancia = "";} //echo "sqlInstancia: ".$sqlInstancia; exit;

	if(isset($expediente)){
		//$sqlExpediente ="";
		$sqlExpediente = " AND ".$taFal.".expediente LIKE '".$expediente."'"; 
	}else{$sqlExpediente="";}// echo $sqlExpediente;exit;

	if(isset($partes)){
		$pa = explode(" ",$partes);
		$longP = count($pa);
		$sqlPartes = "";
		for($i=0;$i<$longP;$i++){
			$sqlPartes.= " AND CONCAT(".$taFal.".actor,".$taFal.".demandado,".$taFal.".objeto) LIKE '%".trim($pa[$i])."%'"; 			
		}//for
	}else{$sqlPartes="";}// echo $sqlPartes; exit;

	if(isset($preopinante)){
		$pr = explode(" ",$preopinante);				
		$sqlPreopinante = " AND ".$taFal.".magistrados LIKE '".trim($pr[0])."%'"; 					
	}else{$sqlPreopinante="";}// echo $sqlPreopinante; exit;

	if(isset($cota)){		
		if(isset($fecha)){
			$fe = explode("/",$fecha);
			$fecha = $fe[2].$fe[1].$fe[0];
			$sqlFecha = " AND ".$taFal.".fecha ".$cota." '".$fecha."'"; 
		}else{$sqlFecha="";}
	}else{$sqlFecha="";} //echo $sqlFecha; exit;
	
	if(isset($ubica)){//libro, fojas 	
		if(isset($libro)){
			$sqlUbicacion = " AND ".$taFal.".libro LIKE '".$ubica.$libro."'";
			if(isset($fojas)){$sqlUbicacion.= " AND ".$taFal.".fojas LIKE '".$fojas."'";}
		}else{$sqlUbicacion="";}		
	}else{$sqlUbicacion="";} //echo $sqlUbicacion; exit;
	
	if(isset($ley)){//referencias normativas
		$normativa = explode("@@",$ley);
		$norma = $normativa[0];
		$descripcion = $normativa[1];
		$numero = $normativa[2];
		
		$sqlNorma = " AND ".$taRef.".norma LIKE '".$norma."'";
		$sqlNorma.= " AND ".$taRef.".numero LIKE '".$numero."'";
		if($articulo!="0" AND $articulo!=""){
			$sqlNorma.= " AND ".$taRef.".articulo LIKE '".$articulo."'";
		}
	}else{$sqlNorma="";} //echo utf8_encode($sqlNorma); exit;
	
	$sqlFallo = $sqlInstancia.$sqlExpediente.$sqlPartes.$sqlPreopinante.$sqlFecha.$sqlUbicacion;
	//echo "<br>".$sqlFallo; exit;
	
	$sqlSumario = $sqlMateria.$sqlTesauro.$sqlLibre;
	//echo "<br>".$sqlSumario; exit;
	
	$sqlReferencia = $sqlNorma; //echo "<br>".$sqlReferencia; exit;
		
	if($sqlReferencia==""){
		$sqlFinal = "SELECT ".$camposFal.", ".$camposSum." ";
		$sqlFinal.= "FROM ".$taFal.", ".$taRel.", ".$taSum." ";
		$sqlFinal.= "WHERE ".$taFal.".fallo = ".$taRel.".fallo ";
		$sqlFinal.= "AND ".$taSum.".sumario = ".$taRel.".sumario ";
		$sqlFinal.= $sqlFallo.$sqlSumario; 
		$sqlFinal.= " ORDER BY fecha DESC ";
	}else{
		$sqlFinal = "SELECT ".$camposFal.", ".$camposSum." ";
		$sqlFinal.= "FROM ".$taFal.", ".$taRel.", ".$taSum.", ".$taRef." ";
		$sqlFinal.= "WHERE ".$taFal.".fallo = ".$taRel.".fallo ";
		$sqlFinal.= "AND ".$taSum.".sumario = ".$taRel.".sumario ";
		$sqlFinal.= "AND ".$taSum.".sumario = ".$taRef.".sumario ";
		$sqlFinal.= $sqlFallo.$sqlSumario.$sqlReferencia; 
		$sqlFinal.= " ORDER BY fecha DESC ";
	}// echo $sqlFinal; exit;
	
	//EJECUTAR CONSULTA
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = $sqlFinal; //echo $query; exit;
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
						//$sala = $result->fields['sala'];
						//$circunscripcion = $result->fields['circunscripcion'];
						$circ = $res->fields['circ'];
						//$breve = $result->fields['breve'];
						//$bd = $result->fields['bd'];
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
				
		    	/************************************/
				/* CONSULTAR REFERENCIAS NORMATIVAS */
				/************************************/
				$query2 = "SELECT * FROM ".$taRef." ";
				$query2.= "WHERE ".$taRef.".sumario LIKE '".$sumario."' "; //echo $query2; exit;
				$result2 = $db->Execute($query2) or die("Error en consulta: $query2. " . $db->ErrorMsg());
				$total2 = $result2->RecordCount();
				$normativas = "";
				
				if($total2 > 0){
//					$normativas = "Normativa<br>";
					while(!$result2->EOF){
						$id = $result2->fields['id'];
						$norma = $result2->fields['norma'];
						$descripcion = $result2->fields['descripcion'];
						$numero = $result2->fields['numero'];
						$articulo = $result2->fields['articulo'];
						$inciso = $result2->fields['inciso'];	
						$normativa = armaNorma($id,$norma,$descripcion,$numero,$articulo,$inciso);
						$normativas.= $normativa; //echo $normativas; exit;
						$result2->MoveNext();
					}//while(!$result2->EOF)
				}				
				/************************************/
				/* FIN REFERENCIAS NORMATIVAS */
				/************************************/
				
				//MANDAMOS TODOS LOS DATOS PARA ARMAR EL REGISTRO, INCLUSO LAS REFERENCIAS 
				//NORMATIVAS, HAYAN O NO.
				$registro = armaReg($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$existefallo,$web,$sumario,$materia,$tesauro,$voces,$texto,$tabla,$normativas);				
//				$registro = guiones($registro);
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

function armaNorma($id,$norma,$descripcion,$numero,$articulo,$inciso){
	/*$e = "norma: ".$norma."<br>";
	$e.= "descripcion: ".$descripcion."<br>";
	$e.= "numero: ".$numero."<br>";
	$e.= "articulo: ".$articulo."<br>";
	echo $e; exit;*/
	
	if($norma=="LEY"){
		$nor = $descripcion." ".$numero;
	}else{
		if($norma=="CON" OR $norma=="CONM"){
			$nor = $descripcion;
		}else{
			if($numero==0 OR $numero==""){
				$nor = $descripcion;
			}else{
				$nor= $descripcion. " -Ley ".$numero."-";
			}
		}
	}
	
	//if($numero!=""){$nor.= " Ley ".$numero; }
	if($articulo!=""){
		$nor.= " art.: ".$articulo;
		if($inciso!=""){
			$nor.= " inc.: ".$inciso;
		}
	}
	$norma= "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;*&nbsp; ".$nor."<br>";
	return $norma;
}

function armaReg($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$existefallo,$web,$sumario,$materia,$tesauro,$voces,$texto,$tabla,$normativas){
	$reg = ""; //"<div id=subReg>";
	$link = "";
//materia	
	if($materia==""){$materia="Sin Consignar";}
	else{$materia=strtoupper($materia); $materia=sinBlancos($materia);}
	//$reg.= "<div align='right' style='padding-right:2%; '><span class='eti'>Materia: </span>";
	$reg.= "<div align='right' style='padding-right:2%; '><span class='eti'>&nbsp;</span>";
	$reg.= "<span class='resp'>".$materia."&nbsp;&nbsp;</span></div>";
//voces	
	$vo="";
	if($tesauro!=""){$vo=strtoupper($tesauro);}
	if($voces!=""){$vo.=" - ".strtoupper($voces);}
	$vo=sinBlancos($vo);
	$reg.= "<p class=tex>";
	$reg.= "<span class='eti'>Voces:</span><br>";
	$reg.= "<span class='resp'>".$vo."</span></p>";
//texto
	$reg.= "<p class=tex><span class='eti'>Texto: </span><br>";
	$reg.= sinBlancos($texto)."</p>";
//expediente	
	$expte = sinBlancos($actor);
	if($demandado!=""){$expte.= " - ".sinBlancos($demandado);}
	if($objeto!=""){$expte.= " ".sinBlancos($objeto);}	
	$expte = sinBlancos($expte);
	$expte = $expediente." - ".strtoupper($expte); //echo $expte; exit;
	$reg.= "<span class='eti'>Expte.: </span>";
	//$reg.= "<p class='tex'>";
	//$reg.= "<span class='respu'>".$expte."</span></p>"; //echo $reg; exit;
	$reg.= "<span class='expte'>".$expte."</span><br>";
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
	//$reg.= "<p class='tex'><span class='eti'>Fecha: </span><span class='respu'>".$fecha;
	$reg.= "<span class='eti'>Fecha: </span><span class='respu'>".$fecha;
	$reg.=  $ti."</span><br>";
//tribunal
	$tri = strtoupper($tribunal);
	//$reg.= "<p class='tex'><span class='eti'>Tribunal: </span>";
	$reg.= "<span class='eti'>Tribunal: </span>";
	$reg.= "<span class='respu'>".$tri."</span><br>";
//magistrados	
	$mag = strtoupper($magistrados);	
	if($disidentes!=""){$mag.= " - ".strtoupper($disidentes);}
	$mag = sinBlancos($magistrados);
	//$reg.= "<p class='tex'><span class='eti'>Magistrados: </span>";
	$reg.= "<span class='eti'>Magistrados: </span>";
	$reg.= "<span class='respu'>".$mag."</span><br>";
//ubicación	
	if($fojas=="000"){$ubi="No Proporcionada Por El Tribunal De Origen.";}
	else{$ubi="L".$libro;}
	//$reg.= "<p class='tex'><span class='eti'>Ubicación: </span><span class='respu'>".$ubi."-";
	$reg.= "<span class='eti'>Ubicación: </span><span class='respu'>".$ubi."-";
	$reg.= $fojas."</span><br>";
	
//normativas
	if($normativas!=""){
		$reg.= "<span class='eti'>Normativa:</span><br>";
		//$reg.= '<ul style="margin:0;">';
		$reg.= "<span class='respu'>".$normativas."</span>";
		//$reg.= $normativas;
//		$reg.= '</ul>';
	}
//	
	$reg.="</p>";
	$reg = normalHtml($reg);
//Links texto completo del fallo	y para seleccionar par imprimir
//Link Ver Fallo
	$eF = $existefallo;
	if($tabla=="sc_fallos" OR $tabla=="cc_fallos"){
		switch($eF){
			case "s":
				$link = '<a href="fallo.php?fallo='.$fallo.'&ta='.$tabla.'" target="_blank" >';
				$link.= 'Fallo Completo</a>&nbsp;&nbsp;&nbsp;';				
			break;
			case "w":
				$link = '<a href="'.$web.'" target="_blank" >Fallo Completo</a>   &nbsp;&nbsp;&nbsp;';
			break;
			case "m": $link = ""; break;
			case "n": $link = ""; break;
			case "v": $link = ""; break;
		}		
	}else{$link="";}
//Link Seleccionar
	$elige= '<div id="loElige">'.$link.'<a href="consulta.php" onclick="elig(\''.$sumario.'\',\''.$tabla.'\',\''.$vo.'\'); return false" >Seleccionar</a></div>';
	$reg.=$elige;
//************************
//	$reg.= '</div> <!--subReg-->';
	
	$reg = guiones($reg);
	$reg = sinBlancos($reg);
	return $reg;
}


if($funcion=="falloTexto"){
	//fallo, ta	
	$query = "SELECT f_completo FROM ".$ta." ";
	$query.= "WHERE fallo LIKE '".$fallo."'"; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()>0){
		$f_completo = $result->fields['f_completo'];
	}else{$f_completo="";}
	echo utf8_encode($f_completo);
}

?>
