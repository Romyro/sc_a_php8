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
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;

function armaNorma($id,$norma,$descripcion,$numero,$articulo,$inciso){
	if($descripcion==""){$nor = $norma;
	}else{$nor = $descripcion;}
	if($numero!=""){$nor.= " Ley ".$numero;}
	if($articulo!=""){
		$nor.= " art.: ".$articulo;
		if($inciso!=""){
			$nor.= " inc.: ".$inciso;
		}
	}
	$nor.= "<br>";
	return $nor;
}

function armaJuz($idf,$fec,$num,$car,$juez,$tri,$tip,$mat,$voz){
	$reg = ""; 
//materia	
	if($mat==""){$mat="Materia Sin Consignar";}
	else{$mat=strtoupper($mat); $mat=sinBlancos($mat);}
	$reg.= "<div align='right' style='padding-right:2%; '>";
	$reg.= $mat."&nbsp;&nbsp;</div><br>";
//voces	
	if($voz!=""){$voz=strtoupper($voz);}
	$voz=sinBlancos($voz);
	$reg.= $voz.'<div class="masimprimir" >';
//expediente	
	$car = sinBlancos($car);
	$reg.= $num."&nbsp;-&nbsp;".$car."<br>";
//fecha - tipo	
	if($tip=""){
		$ti = " - ";
		switch($tipo){	
			case "S": $ti.= "SENTENCIA"; break;
			case "A": $ti.= "AUTO"; break;
			default: $ti.= "";		
		}
	}else{$ti="";}
	if($fec!=""){$fec = date('d/m/Y',strtotime($fec)); }
	$reg.= "<label>Fecha: </label>".$fec;
	$reg.=  $ti."<br>";
//tribunal
	$tri = strtoupper($tri);
	$reg.= "<label>Tribunal: </label>";
	$reg.= "".$tri."<br>";
//magistrados	
	$juez = strtoupper($juez);	
	$juezreg = sinBlancos($juez);
	$reg.= "<label>Juez: </label>";
	$reg.= "".$juez."</div>";
	return $reg;
}

function armaRegI($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$recurso,$sumario,$materia,$tesauro,$voces,$texto,$tabla){
	$reg = ""; $mas = "";
//materia	
	if($materia==""){$materia="Materia Sin Consignar";}
	else{$materia=strtoupper($materia); $materia=sinBlancos($materia);}
	$reg.= "<div align='right' style='padding-right:2%; '>";
	$reg.= $materia."&nbsp;&nbsp;</div><br>";
//voces	
	$vo="";
	if($tesauro!=""){$vo=strtoupper($tesauro);}
	if($voces!=""){
		if($vo!=""){$vo.=" - ".strtoupper($voces); }
		else{$vo.= strtoupper($voces); }
	}
		
	$vo=sinBlancos($vo);
	
	$reg.= $vo."<br><br>";
//texto
	$reg.= sinBlancos($texto)."<br>";
//expediente	
	$expte = sinBlancos($actor);
	if($demandado!=""){$expte.= " - ".sinBlancos($demandado);}
	if($objeto!=""){$expte.= " ".sinBlancos($objeto);}	
	$expte = sinBlancos($expte);
	$expte = '<div class="masimprimir">'.$expediente." - ".strtoupper($expte);
	
	$reg.= "".$expte."<br>"; //echo $mas;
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
	$reg.= "<label>Fecha: </label>".$fecha;
	$reg.=  $ti."<br>";
//tribunal
	$tri = strtoupper($tribunal);
	$reg.= "<label>Tribunal: </label>";
	$reg.= "".$tri."<br>";
//magistrados	
	$mag = strtoupper($magistrados);	
	if($disidentes!=""){$mag.= " - ".strtoupper($disidentes);}
	$mag = sinBlancos($magistrados);
	$reg.= "<label>Magistrados: </label>";
	$reg.= "".$mag."<br>";
//ubicación	
	if($libro!="000" AND $libro!=""){
		$ubi="L".$libro; 
		$reg.= "<label>Ubicación: </label>".$ubi;
		if($fojas!=""){
			$reg.= "-".$fojas; 
		}
	}
	if($recurso!=""){
		$reg.= "<label>".$recurso."</label>";
	}
	//if($fojas=="000"){$ubi="No Proporcionada Por El Tribunal De Origen.";}
	//else{$ubi="L".$libro;}
	//$reg.= "<label>Ubicación: </label>".$ubi."-";
	//$reg.= $fojas."";
	$reg = normalHtml($reg);
	$reg = guiones($reg);
	$reg = sinBlancos($reg);
	$reg.= '</div>';
	return $reg;
}

function armaReg($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$sumario,$materia,$tesauro,$voces,$texto,$tabla){
	$reg = "";//"<div id=esRegistro>";
	//$link = "";
//materia	
	if($materia==""){$materia="Sin Consignar";}
	else{$materia=strtoupper($materia); $materia=sinBlancos($materia);}
	$reg.= "<div align='right' style='padding-right:2%; '>";
	$reg.= $materia."&nbsp;&nbsp;</div><br>";
//voces	
	$vo="";
	if($tesauro!=""){$vo=strtoupper($tesauro);}
	if($voces!=""){$vo.=" - ".strtoupper($voces);}
	$vo=sinBlancos($vo);
	
	$reg.= $vo."<br><br>";
//texto
	$reg.= sinBlancos($texto)."<br><br>";
//expediente	
	$expte = sinBlancos($actor);
	if($demandado!=""){$expte.= " - ".sinBlancos($demandado);}
	if($objeto!=""){$expte.= " ".sinBlancos($objeto);}	
	$expte = sinBlancos($expte);
	$expte = $expediente." - ".strtoupper($expte);
	
	$reg.= "".$expte."<br>";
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
	$reg.= "<label>Fecha: </label>".$fecha;
	$reg.=  $ti."<br>";
//tribunal
	$tri = strtoupper($tribunal);
	$reg.= "<label>Tribunal: </label>";
	$reg.= "".$tri."<br>";
//magistrados	
	$mag = strtoupper($magistrados);	
	if($disidentes!=""){$mag.= " - ".strtoupper($disidentes);}
	$mag = sinBlancos($magistrados);
	$reg.= "<label>Magistrados: </label>";
	$reg.= "".$mag."<br>";
//ubicación	
	if($fojas=="000"){$ubi="No Proporcionada Por El Tribunal De Origen.";}
	else{$ubi="L".$libro;}
	$reg.= "<label>Ubicación: </label>".$ubi."-";
	$reg.= $fojas."";
	$reg = normalHtml($reg);
	$reg = guiones($reg);
	$reg = sinBlancos($reg);
	return $reg;
}

if($funcion=="seleccion"){
	$registros = "";
	if(isset($fichas) AND $fichas!=""){
		//print_r($fichas); exit;
		$fi = explode("@@",$fichas);
		if(isset($fi) AND $fi!=""){
			$f="";
			$fi_size=count($fi); //echo $fi_size; exit;
			for($i=0;$i<$fi_size;$i++){
				//$rest = substr("abcdef", -2);  devuelve "ef"
				$f=$fi[$i];
				$tabla = trim(substr($f,-2)); //echo $tabla; exit;
				//str_replace($cadena_buscada, $cadena_sustituta, $cadena_original [, int &$veces ] )
				$id = trim(str_replace($tabla, "", $f)); //echo $id; exit;
								
				if($tabla=="sc" OR $tabla=="cc"){
				
					//Campos				
					$taFal=$tabla."_fallos";
					$taSum=$tabla."_sumarios";
					$taRel=$tabla."_relaciones";
					$taRef=$tabla."_referencias";
	
					$camposFal = $taFal.".id, ";
					$camposFal.= $taFal.".fallo, ";
					$camposFal.= $taFal.".fecha, ";
					$camposFal.= $taFal.".expediente, ";
					$camposFal.= $taFal.".actor, ";
					$camposFal.= $taFal.".demandado, ";
					$camposFal.= $taFal.".objeto, ";
					$camposFal.= $taFal.".magistrados, ";
					$camposFal.= $taFal.".disidentes, ";
					if($tabla=="sc"){$camposFal.= $taFal.".sala, ";}
					$camposFal.= $taFal.".instancia, ";
					$camposFal.= $taFal.".circunscripcion, ";
					$camposFal.= $taFal.".tipo, ";
					$camposFal.= $taFal.".libro, ";
					$camposFal.= $taFal.".fojas, ";
					$camposFal.= $taFal.".recurso ";
					$camposSum = $taSum.".sumario, ".$taSum.".materia, ".$taSum.".thesauro, ".$taSum.".voces, ".$taSum.".texto, ".$taSum.".fallo "; 
					
					$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
					
					//$query = "SELECT ".$camposFal.", ".$camposSum." ";
					//$query.= "FROM ".$taFal.", ".$taRel.", ".$taSum." ";
					//$query.= "WHERE ".$taFal.".fallo = ".$taRel.".fallo ";
					//$query.= "AND ".$taSum.".sumario = ".$taRel.".sumario ";
					//$query.= "AND ".$taSum.".sumario LIKE '".$id."' "; 
					//Si el sumario pertenece a más de un fallo, elegimos el fallo más reciente
					//$query.= "AND ".$taRel.".fallo = (SELECT MAX(fallo) FROM ".$taRel." WHERE ".$taRel.".sumario LIKE '".$id."' ) "; //echo $query; exit;
					
					
					$query = "SELECT ".$camposFal.", ".$camposSum." ";					
					$query.= "FROM ".$taFal.", ".$taSum." ";
					$query.= "WHERE ".$taFal.".fallo = ".$taSum.".fallo ";
					$query.= "AND ".$taSum.".sumario LIKE '".$id."' "; 					
					$query.= "AND ".$taFal.".fallo LIKE (SELECT ".$taSum.".fallo FROM ".$taSum." ";
					$query.= "WHERE ".$taSum.".sumario LIKE ".$id.")"; //echo $query; exit;

					$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
					$total = $result->RecordCount(); //echo $total; exit;
					
					if($total==1){
						
						$id_fallo = $result->fields['id']; //echo $id_fallo; exit;
						$fecha = $result->fields['fecha']; $fecha = date('d/m/Y',strtotime($fecha));//echo $fecha; exit;
						$expediente = $result->fields['expediente']; //echo $expediente."<br>"; //exit;
						$actor = $result->fields['actor']; //echo $actor."<br>"; //exit;
						$demandado = $result->fields['demandado']; //echo $demandado."<br>"; //exit;
						$objeto = $result->fields['objeto']; //echo $objeto."<br>"; //exit;
						$magistrados = $result->fields['magistrados']; //echo $magistrados."<br>"; //exit;
						$disidentes = $result->fields['disidentes']; //echo $disidentes."<br>"; //exit;
						$instancia = $result->fields['instancia']; //echo $instancia."<br>"; exit;
						if($tabla=="sc"){$sala = $result->fields['sala'];}
						$circunscripcion = $result->fields['circunscripcion']; //echo $circunscripcion."<br>"; //exit;
						$tipo = $result->fields['tipo']; //echo $tipo."<br>"; //exit;
						$libro = $result->fields['libro']; //echo $libro."<br>"; //exit;
						$fojas = $result->fields['fojas']; //echo $fojas."<br>"; //exit;
						$recurso = $result->fields['recurso']; //echo $recurso."<br>"; //exit;
						$sumario = $result->fields['sumario']; //echo $sumario."<br>"; //exit;
						$materia = $result->fields['materia']; //echo $materia."<br>"; //exit;
						$tesauro = $result->fields['thesauro']; //echo $tesauro."<br>"; //exit;
						$voces = $result->fields['voces']; //echo $voces."<br>"; //exit;
						$texto = $result->fields['texto']; //echo $texto."<br>"; //exit;
						$fallo = $result->fields['fallo']; //echo $fallo."<br>"; //exit;
						
						//Consultar Nombre del Tribunal
						if($tabla=="sc"){
							$tribunal = "SUPREMA CORTE DE JUSTICIA";
							if($tipo!= "P"	AND $tipo!="CP"){
								switch($sala){
									case "1": $s = " - SALA UNO"; break;
									case "2": $s = " - SALA DOS"; break;
									case "3": $s = " - SALA TRES"; break;
									default: $s = ""; break;
								}//switch
								$tribunal.= $s;
							}//($tipo!= "P"	AND $tipo!="CP"){
						
						}else{//($tabla=="sc")
							$que = "SELECT juzgado, circ FROM tribunales WHERE breve LIKE '".$instancia."' ";
							$que.= "AND circunscripcion LIKE '".$circunscripcion."'"; //echo $que; exit;
							$res = $db->Execute($que) or die ("ERROR: $que. ".$db->ErrorMsg());
							if($res->RecordCount()==1){
								$juzgado = $res->fields['juzgado'];
								$circ = $res->fields['circ'];
								$tribunal = $juzgado." - ".$circ;
							}						
						}//($tabla=="sc")
						//Fin nombre del Tribunal
						
						//echo $tribunal; exit;
						$registro = armaRegI($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$recurso,$sumario,$materia,$tesauro,$voces,$texto,$tabla);				//echo $registro; exit;
						
						$registro = guiones($registro);//echo $registro; exit;
						
						/************************************/
						/* CONSULTAR REFERENCIAS NORMATIVAS */
						/************************************/
						$query2 = "SELECT * FROM ".$taRef." ";
						$query2.= "WHERE ".$taRef.".sumario LIKE '".$sumario."' "; //echo $query2; exit;
						$result2 = $db->Execute($query2) or die("Error en consulta: $query2. " . $db->ErrorMsg());
						$total2 = $result2->RecordCount(); //echo $total2; exit;
						$normativas = "";
					
						if($total2 > 0){
							$normativas = "<label>Normativa</label><br>";
							while(!$result2->EOF){
								$id = $result2->fields['id'];
								$norma = $result2->fields['norma'];
								$descripcion = $result2->fields['descripcion'];
								$numero = $result2->fields['numero'];
								$articulo = $result2->fields['articulo'];
								$inciso = $result2->fields['inciso'];	
								$normativa = armaNorma($id,$norma,$descripcion,$numero,$articulo,$inciso);
								$normativas.= $normativa;								
								$result2->MoveNext();
							}//while(!$result2->EOF)
						}				
						/************************************/
						/* FIN REFERENCIAS NORMATIVAS */
						/************************************/
						
						$registros.= $registro.'<div class="masimprimir">'.$normativas.'</div><hr>';
					
					}//$total == 1
										
				}//($tabla=="sc" OR $tabla=="cc")
				
				if($tabla=="jc"){
					$query = "SELECT * FROM ".$tabla."_fallos ";
					$query.= "WHERE id_fallo LIKE '".$id."' "; 
					$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
					$total = $result->RecordCount(); //echo $total; exit;
					
					if($total==1){
						$idf = $result->fields['id_fallo'];
						$fec = $result->fields['fecha'];
						$num = $result->fields['numero'];
						$car = $result->fields['caratula'];
						$juez = $result->fields['juez'];
						$ins = $result->fields['instancia'];
						$cir = $result->fields['circunscripcion'];
						$tip = $result->fields['tipo'];
						$mat = $result->fields['materia'];
						$voz = $result->fields['voces'];
						//$web = $result->fields['web'];
						
						//Consultar nombre del Tribunal
						$que = "SELECT juzgado, circ FROM tribunales WHERE breve LIKE '".$ins."' ";
						$que.= "AND circunscripcion LIKE '".$cir."'"; //echo $que; exit;
						$res = $db->Execute($que) or die ("ERROR: $que. ".$db->ErrorMsg());
						if($res->RecordCount()==1){
							$juzgado = $res->fields['juzgado'];
							$circ = $res->fields['circ'];
							$tri = $juzgado." - ".$circ;//echo $tribunal; exit;
						}else{$tri="";}					
						//Fin nombre del Tribunal
						
						$reJuz = armaJuz($idf,$fec,$num,$car,$juez,$tri,$tip,$mat,$voz);				
						$reJuz = guiones($reJuz);//echo $registro; exit;
						$registros.= $reJuz."<hr>";
						
					}//($total==1)				
					
				}//($tabla=="jc")
				
			} //for
			echo utf8_encode($registros);
		}//(isset($fi) AND $fi!="")
	}//(isset($fichas) AND $ fichas!="")
}



/*******************************************/
/*******************************************/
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
			$sqlTesauro.= " AND CONCAT(".$taSum.".thesauro,".$taSum.".voces) LIKE '%".trim($te[$i])."%'"; 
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
		
		$sqlNorma = " AND ".$taRef.".norma LIKE '".$norma."'";
		$sqlNorma.= " AND ".$taRef.".numero LIKE '".$numero."'";
		if($articulo!="0" AND $articulo!=""){
			$sqlNorma.= " AND ".$taRef.".articulo LIKE '".$articulo."'";
		}
	}else{$sqlNorma="";} //echo utf8_encode($sqlNorma); exit;
	
	$sqlFallo = $sqlInstancia.$sqlExpediente.$sqlPartes.$sqlPreopinante.$sqlFecha.$sqlUbicacion;
		
	$sqlSumario = $sqlMateria.$sqlTesauro.$sqlLibre;
		
	$sqlReferencia = $sqlNorma; //echo "<br>".$sqlReferencia; exit;
		
	if($sqlReferencia==""){
		$sqlFinal = "SELECT ".$camposFal.", ".$camposSum." ";
		$sqlFinal.= "FROM ".$taFal.", ".$taRel.", ".$taSum." ";
		$sqlFinal.= "WHERE ".$taFal.".fallo = ".$taRel.".fallo ";
		$sqlFinal.= "AND ".$taSum.".sumario = ".$taRel.".sumario ";
		$sqlFinal.= $sqlFallo.$sqlSumario; 
	}else{
		$sqlFinal = "SELECT ".$camposFal.", ".$camposSum." ";
		$sqlFinal.= "FROM ".$taFal.", ".$taRel.", ".$taSum.", ".$taRef." ";
		$sqlFinal.= "WHERE ".$taFal.".fallo = ".$taRel.".fallo ";
		$sqlFinal.= "AND ".$taSum.".sumario = ".$taRel.".sumario ";
		$sqlFinal.= "AND ".$taSum.".sumario = ".$taRef.".sumario ";
		$sqlFinal.= $sqlFallo.$sqlSumario.$sqlReferencia; 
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
				}		
				
				$registro = armaReg($fallo,$fecha,$expediente,$actor,$demandado,$objeto,$magistrados,$disidentes,$tribunal,$tipo,$libro,$fojas,$existefallo,$web,$sumario,$materia,$tesauro,$voces,$texto,$tabla);				
				$registro = guiones($registro);
				/************************************/
				/* CONSULTAR REFERENCIAS NORMATIVAS */
				/************************************/
					$query2 = "SELECT * FROM ".$taRef." ";
					$query2.= "WHERE ".$taRef.".sumario LIKE '".$sumario."' "; //echo $query2; exit;
					$result2 = $db->Execute($query2) or die("Error en consulta: $query2. " . $db->ErrorMsg());
					$total2 = $result2->RecordCount();
					$normativas = "";
					
					if($total2 > 0){
						$normativas = "<br>Normativa<br>";
						while(!$result2->EOF){
							$id = $result2->fields['id'];
							$norma = $result2->fields['norma'];
							$descripcion = $result2->fields['descripcion'];
							$numero = $result2->fields['numero'];
							$articulo = $result2->fields['articulo'];
							$inciso = $result2->fields['inciso'];	
							$normativa = armaNorma($id,$norma,$descripcion,$numero,$articulo,$inciso);
							$normativas.= $normativa;
							$result2->MoveNext();
						}//while(!$result2->EOF)
					}				
				/************************************/
				/* FIN REFERENCIAS NORMATIVAS */
				/************************************/
				$registros.= $registro.$normativas; 				
				$result->MoveNext();
			}//while		
		}//($encontrados > 0)
	}else{//($total > 0)
		$encontrados = "";
		$registro = "";		
	}//($total > 0)
	
	$db->Close();
	
	echo utf8_encode($total."@@".$encontrados."@@".$registro."@@".$query);	
}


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
