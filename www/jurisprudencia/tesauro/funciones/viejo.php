<?php 
//$voces = "ABOGADO — BASE REGULATORIA — IMPUGNACION - ARBITRARIEDAD"; echo $voces."<br>";
//echo str_replace("—","-",$voces); exit;
?>
<?php

include("../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {//${$clave} = $valor;	
	${$clave} = utf8_decode($valor);//echo $clave." = ".$valor."\n";	
}
//exit;
?>
<?php
//******************************************************************************
// METODO POST
//******************************************************************************
if($funcion=="buscaV"){
	$aux = 0;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	/***********************************************/
	/* PRIMERA OPCION
	/***********************************************/
	$sql = "SELECT sc_sumarios.sumario, sc_sumarios.thesauro, sc_sumarios.voces ";
	$sql.= "FROM sc_fallos, sc_sumarios ";
	$sql.= "WHERE sc_fallos.fallo = sc_sumarios.fallo ";
	$sql.= "AND sc_fallos.sala LIKE '1' ";
	$sql.= "AND sc_sumarios.sumario > 1099 "; 
	$sql.= "AND sc_sumarios.sumario < 1150 ";
	$sql.= "ORDER BY sc_sumarios.sumario ";	//echo $sql; exit;
	
	/***********************************************/
	/* SEGUNDA OPCION
	/***********************************************/
	/*
	$sql = "SELECT DISTINCT thesauro FROM sc_sumarios ";
	$sql.= "ORDER BY thesauro ";
	*/
	
	/***********************************************/
	/* TERCERA OPCION
	/***********************************************/
	/*
	$sql = "SELECT sumario, thesauro, voces FROM sc_sumarios ";
	$sql.= "WHERE sumario > 21999 "; 
	$sql.= "AND sumario < 23000 ";
	$sql.= "ORDER BY sc_sumarios.sumario "; //echo $sql; exit;
	*/
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg()); 
	$can= $res->RecordCount(); //echo "Reg. de sc_sumarios: ".$can."<br>"; exit;
	$ji=0; //insertados
	$ju=0; //actualizados
	
	/***********************************************/
	/* PRIMERA OPCION
	/***********************************************/
	
	if($can>0){ 		
		while(!$res->EOF){ 
					
			$ids=""; $tesauro=""; $voces=""; 
			$ids = $res->fields['sumario'];
			$tesauro = trim($res->fields['thesauro']);
			$voces = trim($res->fields['voces']); //echo $voces."<br>"; exit;
			//echo "sumario=".$ids." tesauro=".$tesauro." voces=".$voces."<br>"; 			
			if($voces!=""){
				$voces = str_replace("—","-",$voces);
				$Vo = array();
				$Vo = explode("-",$voces);
				if($tesauro!=""){					
					array_unshift($Vo, $tesauro); //print_r($Vo); //exit;
				}
				$lVo = count($Vo);
				if($lVo>0){					
					//if($lVo<3){echo $voces."<br>Long: ".$lVo."<br>"; echo $Vo[$lVo-1]."<br>********<br>";  }				
					//print_r($Vo);
					for($i=0;$i<$lVo;$i++){
						$voz="";
						$voz = trim($Vo[$i]); //echo $i." : ".$voz."<br>";
						//echo "voz=".$voz."<br>";
						if($voz!=""){
							$sql2 = "SELECT * FROM vo_viejo1 WHERE voz LIKE '".$voz."' ";
							$res2 = $db->Execute($sql2) or die("Error in sql2: $sql2. ".$db->ErrorMsg());
							$can2 = $res2->RecordCount(); 
							//echo "sql2= ".$sql2." can2= ".$can2."<br>";
							$id_vo = $res2->fields['id_vo'];
							$vo_c = $res2->fields['cant'];	//echo $vo_c; exit;
							$c_v = $vo_c + 1; 
							//echo "id_vo = ".$id_vo." vo_c = ".$vo_c." c_v = ".$c_v."<br>";
							if($can2==0){//Insertar
								$sql3 = "INSERT INTO vo_viejo1 (voz, cant, ids) VALUES('$voz',1,'$ids')";
								//echo $sql3; exit;
								$res3 = $db->Execute($sql3) or die("ERROR en: $sql3.".$db->ErrorMsg());
								$afe = $db->Affected_Rows();
								if($afe>0){$ji++; } //echo "sql3=".$sql3."<br>"; //exit;
							}
							
							if($can2>0){//Modificar campo cant
								//echo $voz."<br>";
								//echo "id_vo = ".$id_vo." vo_c = ".$vo_c." c_v = ".$c_v."<br>";
								$sql3 = "UPDATE vo_viejo1 SET cant = '$c_v' "; 
								$sql3.= "WHERE id_vo LIKE '".$id_vo."' "; 
								//echo "sql3=".$sql3."<br>"; //exit;
								$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
								$afe3 = $db->Affected_Rows();
								if($afe3>0){$ju++; }														
							}//($can2>0)
							
						}//($voz!="")
					}//for						
				}//($lVo>0)
			}//($voces!="")
			//echo "<hr>";
			$res->MoveNext();	
		}//while(!$res->EOF)
	}//($can>0)
	
	/***********************************************/
	/* SEGUNDA OPCION
	/***********************************************/
	/*
	if($can>0){
		while(!$res->EOF){ 
			$tesauro=""; 			
			$tesauro = trim($res->fields['thesauro']);
			$sql2 = "INSERT INTO vo_viejo2 (voz) VALUES('$tesauro')";
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql3." . $db->ErrorMsg());
			$afe2 = $db->Affected_Rows();
			if($afe2>0){$ji++; }
			$res->MoveNext();	
		}//while(!$res->EOF)
	}
	*/
	
	
	
	/***********************************************/
	/* TERCERA OPCION
	/***********************************************/
	/*if($can>0){ 		
		while(!$res->EOF){ 
			//if($aux==1000 OR $aux==5000 OR $aux==10000 OR $aux==15000 OR $aux==20000 OR $aux==25000){
				//echo $aux." Registros de sc_sumarios.<br>";
				//$aux=0;
			//}else{$aux++; }
			
			$ids=""; $tesauro=""; $voces=""; $fallo="";
			$ids = $res->fields['sumario'];
			$tesauro = trim($res->fields['thesauro']);
			$voces = trim($res->fields['voces']); //echo $voces."<br>"; exit;
			$fallo = $res->fields['fallo'];	
			//echo "sumario=".$ids." tesauro=".$tesauro." voces=".$voces." fallo=".$fallo."<br>"; 
			if($voces!=""){
				$voces = str_replace("—","-",$voces);
				$Vo = array();
				$Vo = explode("-",$voces);
				$lVo = count($Vo);
				if($lVo>0){					
					//if($lVo<3){echo $voces."<br>Long: ".$lVo."<br>"; echo $Vo[$lVo-1]."<br>********<br>";  }				
					//print_r($Vo);
					for($i=0;$i<$lVo;$i++){
						$voz="";
						$voz = trim($Vo[$i]); //echo $i." : ".$voz."<br>";
						//echo "voz=".$voz."<br>";
						if($voz!=""){
							$sql2 = "SELECT * FROM vo_viejo WHERE voz LIKE '".$voz."' ";
							$res2 = $db->Execute($sql2) or die("Error in sql2: $sql2. ".$db->ErrorMsg());
							$can2 = $res2->RecordCount(); 
							//echo "sql2= ".$sql2." can2= ".$can2."<br>";
							$id_vo = $res2->fields['id_vo'];
							$vo_c = $res2->fields['cant'];	//echo $vo_c; exit;
							$c_v = $vo_c + 1; 
							//echo "id_vo = ".$id_vo." vo_c = ".$vo_c." c_v = ".$c_v."<br>";
							
							if($can2==0){//Insertar
								$sql3 = "INSERT INTO vo_viejo (voz, cant, ids) VALUES('$voz',1,'$ids')";
								
								$res3 = $db->Execute($sql3) or die("ERROR en: $sql3.".$db->ErrorMsg());
								$afe = $db->Affected_Rows();
								if($afe>0){$ji++; } //echo "sql3=".$sql3."<br>"; //exit;
							}
							
							if($can2>0){//Modificar campo cant
								//echo $voz."<br>";
								//echo "id_vo = ".$id_vo." vo_c = ".$vo_c." c_v = ".$c_v."<br>";
								$sql3 = "UPDATE vo_viejo SET cant = '$c_v' "; 
								$sql3.= "WHERE id_vo LIKE '".$id_vo."' "; 
								//echo "sql3=".$sql3."<br>"; //exit;
								$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
								$afe3 = $db->Affected_Rows();
								if($afe3>0){$ju++; }														
							}//($can2>0)
							
						}//($voz!="")
					}//for						
				}//($lVo>0)
			}//($voces!="")
			//echo "<hr>";
			$res->MoveNext();	
		}//while(!$res->EOF)
	}//($can>0)
	*/
	
	$db->Close();
	echo "Voces agregadas: ".$ji."<br>";
	echo "Registros Actualizados: ".$ju."<br> FIN"; 
	//echo 'Agregados: '.$can.'<br>Agregar: '.$i.'<br>Existentes: '.$j.'<br>'.$b.'<hr>'.$a;
}

/*
if($funcion=="buscaVoz"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' 
	ORDER BY Termino"; //echo utf8_encode($query); exit;	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	if($result->RecordCount()!=0){ 
		while(!$result->EOF){ 
			$termino = $result->fields['Termino'];
			$seleccion = 'javascript:terminoElegido("'.$termino.'")';
			$encontrado .= "<a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>";  
			$result->MoveNext();	
		}
	}else{$encontrado="0";	}
	$db->Close();
	echo utf8_encode($encontrado);
}

if($funcion=="buscaT2"){		
	$query = "";
	switch($metodo){
		case "1":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."%' "; break;
		case "2":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '".$voz."' "; break;
		case "3":
			$query = "SELECT DISTINCT Termino FROM thesauro WHERE Termino LIKE '%".$voz."%' "; break;
	}
	if($query!=""){$query.= "ORDER BY Termino "; }
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 		
	if($result->RecordCount()!=0){
		while(!$result->EOF){ 
			$termino = $result->fields['Termino'];
			$seleccion = 'javascript:buscaSeleccion("'.$termino.'","si")';
			$encontrado .= "<a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>";  
			$result->MoveNext();	
		}	
		$encontrado = $encontrado;	
	}else{$encontrado="0";}
	$db->Close();
	echo utf8_encode($encontrado);
}

if($funcion=="busTesauro"){		
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM thesauro WHERE thesauro.Termino LIKE '".$voz."' ORDER BY thesauro.Termino";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 		
	if($result->RecordCount()!=0){		
		while(!$result->EOF){ 
			$termino = $result->fields['SecTermino'];//echo $termino."<br>";
			$codRelacion = $result->fields['CodRelacion'];
			//$ter = str_replace  ( mixed $cadena_buscada  , mixed $cadena_sustituta  , mixed $cadena_original  [, int &$veces  ] )
			$funcion = 'javascript:terminoElegido("'.$termino.'")';
			$agregar = "&nbsp;&nbsp;<a href='".$funcion."' style='font-size:10px;text-decoration: underline;'>Agregar</a>";
			$seleccion = 'javascript:buscaSeleccion("'.$termino.'","si")';
			$claMa = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px;";
			$claTg = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px; "; //relación jerárquica
			$claTe = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //relación jerárquica
			$claDa = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //Descriptor asociado
			$claDt = "color: #1724D4;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 75px;";
			$claUp = "color: #8B8C8B;font-size:12px;font-weight:bold;text-decoration: underline;margin:0 0 0 5px;";
			$claTrd = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;";//termino relacionado documentalmente
			$claTr = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;";
			$claUse = "color: #110080;font-size:12px;font-weight:bold;text-decoration: underline;"; //relación gerárquica
			switch($codRelacion){
				case "MA":  $ma = $ma."<a href='".$seleccion."' style='".$claMa."' >$termino</a>".$agregar; break;				
				case "TG": $tg = $tg."<a href='".$seleccion."' style='".$claTg."' >$termino</a>".$agregar."<br>"; break;
				case "UP": $up = $up."<span class='label' style='margin:0 0 0 75px;'>Usado Por:</span><a href='".$seleccion."' style='".$claUp."' >$termino</a><br>"; $j++;break;		
				case "TE": $te = $te."<li><a href='".$seleccion."' style='".$claTe."' >$termino</a>".$agregar."</li>"; break;	
				case "TRD": $trd = $trd."<li><a href='".$seleccion."' style='".$claTrd."' >$termino</a>".$agregar."</li>"; break;			
				case "DA": $da = $da."<li><a href='".$seleccion."' style='".$claDa."' >$termino</a>".$agregar."</li>"; break;	
				case "TR": $tr = $tr."<li><a href='".$seleccion."' style='".$claTr."' >$termino</a>".$agregar."</li>"; $i++;break;	
				case "USE": $use = $use."<a href='".$seleccion."' style='".$claUse."'>$termino</a>".$agregar; $u++;break;							
				case "DT": $dt = "<a href='".$seleccion."' style='".$claDt."' >$termino</a>".$agregar."<br>"; break;	
			}			
			$result->MoveNext();	
		}//end while(!$result->EOF)
		
		if($ma!=""){$ma="<span class='label'>Materia:</span>".$ma."<br>";}
		if($tg!=""){$tg="<span class='label'>Genérico:</span>".$tg;}
		//if($dt!=""){$dt="<span class='label'>Término Determinado:</label>".$dt;}
		if($te!=""){$te="<span class='label'>Término/s Específico/s:</span>".$te;}
		if($trd!=""){$trd="<span class='label'>Término/s Relacionado/s Documentalmente:</span>".$trd;}
		//if($tr!=""){$tr="<span class='label'>Término/s Relacionado/s&</span>".$tr;}
		if($da!=""){$da="<span class='label'>Descriptor/es Asociado/s</span>".$da;}		
		if($j!=0){$usadoPor="<span class='label'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Usado Por:</span>".$up;}	
		if($i!=0){$relacionados="<span class='label'>Término/s Relacionado/s</span><ul>".$tr."</ul>";}	
		if($u!=0){
			//$dt="<a href='".$seleccion."' style='".$claDt."' >$termino</a><br>";
			$usar="<span class='label'>Use:  </span>".$use;
		}
		echo utf8_encode($ma.$tg.$dt.$up."<ul class='ul01'>".$te.$trd.$da.$relacionados.$usar."</ul>");			
	}else{echo "";}	
}
*/
?>