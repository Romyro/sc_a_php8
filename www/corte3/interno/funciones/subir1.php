<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
exit;
$falloensc=""; $todos=''; $duplicados=""; $existentes=""; $altas='';
$du=0; $al=0; $an=0; $s=0;			
			
$sql = "SELECT cor_fallos.id, cor_fallos.fallo, cor_fallos.fecha, ";
$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.tipo, ";
$sql.= "cor_fallos.libro, cor_fallos.fojas, cor_fallos.alta ";
$sql.= "FROM cor_fallos, cor_sumarios ";
$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
$sql.= "AND cor_fallos.sala LIKE '1' ";
$sql.= "AND cor_sumarios.voces LIKE '.%' ";
//$sql.= "AND cor_fallos.expediente LIKE '104749' ";
$sql.= "AND cor_sumarios.sumensc IS NULL "; //
//echo $sql; exit;
$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); //echo $can; exit;
if($can>0){
	while(!$res->EOF){	
		$id = $res->fields['id']; 
		$fallo = $res->fields['fallo']; 		
		$fecha = $res->fields['fecha']; $fecha = date("Ymd",strtotime($fecha)); 
		$expediente = $res->fields['expediente']; 
		$actor = $res->fields['actor']; $actor = addslashes($actor);
		$magistrados = $res->fields['magistrados']; 
		$tipo = $res->fields['tipo']; 
		$libro = $res->fields['libro']; 
		$fojas = $res->fields['fojas']; 
		$alta = $res->fields['alta']; 
				
		//Buscar si el fallo está en sc_fallos
		$sql2 = "SELECT fallo FROM sc_fallos ";
		$sql2.= "WHERE sc_fallos.expediente LIKE '".$expediente."' ";
		$sql2.= "AND sc_fallos.fecha = '".$fecha."' "; //echo $sql2; exit;
		$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2; exit;
		if($can2>1){$du++;			
			$duplicados.= 'Expediente: '.$expediente.' - Fecha: '.$fecha.' DUPLICADO<br>'; 
		}
		if($can2==1){
			$falloensc = $res2->fields['fallo']; //echo $falloensc; exit;
			$sql3 = "UPDATE cor_fallos SET falloensc = '$falloensc' ";
			$sql3.= "WHERE id = '$id' "; //echo $sql4; exit;
			$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
			$afecta3 = $db->Affected_Rows(); //echo $afecta4; exit;
			$an++;
			$existentes.= 'Expediente: '.$expediente.' - Fecha: '.$fecha.' EXISTENTE ANTERIORMENTE<br>';
		}//($can2==0)
		if($can2==0){
			//Dar de alta en sc_fallos
			//Buscar fallo mayor en sc_fallos
			$sql3 = "SELECT fallo FROM sc_fallos ";
			$sql3.= "WHERE id = (SELECT MAX(id) FROM sc_fallos)";
			$res3 = $db->Execute($sql3) or die("Error in: $sql3. " . $db->ErrorMsg());
			$can3 = $res3->RecordCount();
			$f_antes = $res3->fields['fallo'];	
			$f_antes++;	//echo $f_antes; exit;						
			$sql3 = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, alta) ";
			$sql3.= "VALUES('$f_antes', '$fecha', '$expediente', '$actor', '$magistrados', 'SC1', '1', '1', '$tipo', '$libro', '$fojas', '$alta')"; //echo $sql2.'<br>'; //exit;
			$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
			$afecta3 = $db->Affected_Rows(); //echo $afecta2; exit;	
			if($afecta3==1){$al++; 			
				$sql4 = "UPDATE cor_fallos SET falloensc = '$f_antes' WHERE id = '$id' "; 
				$res4 = $db->Execute($sql4) or die("Error en: $sql4. " . $db->ErrorMsg());	
				//$afecta4 = $db->Affected_Rows();	$a4++;		
			}		
		}//($can2==0)
		
		if($can==1 OR $can==0){
			//Buscar sumarios que corresponden a dicho fallo
			$sql2 = "SELECT * FROM cor_sumarios WHERE cor_sumarios.fallo = '".$id."' ";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2= $res2->RecordCount();
			if($can2>0){
				while(!$res2->EOF){					
					$sumario = $res2->fields['sumario']; echo $sumario." "; //exit;
					$materia = $res2->fields['materia']; echo $materia." ";
					$voces = $res2->fields['voces']; echo $voces." ";
					$texto = $res2->fields['texto']; $texto = addslashes($texto); echo "<br>".$texto;
				
					$res2->MoveNext(); 
				}//while(!$res2->EOF)			
			}//($can2>0)			
		}//($can==1 OR $can==0)
		
			//Buscar sumarios que corresponden a dicho fallo
			/*$que = "SELECT * FROM cor_sumarios WHERE cor_sumarios.fallo = '".$id."' ";
			$rec = $db->Execute($que) or die("Error en: $que. " . $db->ErrorMsg());	
			$cant= $rec->RecordCount();
			if($cant>0){	
			}//($cant>0)
			if($can2==0){
				
				if($afecta3==1){$a3++; 			
					$sql4 = "UPDATE corfallos1 SET falloensc = '$f_antes' WHERE id = '$id' "; 
					$res4 = $db->Execute($sql4) or die("Error en: $sql4. " . $db->ErrorMsg());	
					$afecta4 = $db->Affected_Rows();	
					$a4++;		
				}
			}//($can2==0)
			
			
			
			
			
			
			*/
			
			
			$que = "INSERT INTO sc_sumarios (materia, voces, texto, fallo, origen, alta) ";
			$que.= "VALUES('$materia', '$voces', '$texto', '$falloensc', '1', '$alta')"; //echo $que; exit;
			$resu = $db->Execute($que) or die("Error en: $que. " . $db->ErrorMsg());	
			$afec = $db->Affected_Rows(); echo $afec; //exit;
			if($afec==1){$s++; 
				$que = "SELECT sumario FROM sc_sumarios ";
				$que.= "WHERE sumario = (SELECT MAX(sumario) FROM sc_sumarios)";
				$resu = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());
				$cans = $resu->RecordCount();
				if($cans==1){
					$sumensc = $resu->fields['sumario'];	
					$que2 = "UPDATE cor_sumarios SET sumensc = '$sumensc' WHERE sumario = '$sumario' "; 
					$resu2 = $db->Execute($que2) or die("Error en: $que2. " . $db->ErrorMsg());	echo $que2; //exit;
				}
			}
		
	
				/*
				$que = "INSERT INTO sc_sumarios (materia, voces, texto, fallo, origen) ";
				$que.= "VALUES('$materia', '$voces', '$texto', '$f_antes', '1')"; 
				$resu = $db->Execute($que) or die("Error en: $que. " . $db->ErrorMsg());	
				$afec = $db->Affected_Rows(); 
				if($afec==1){$s++;
					$que = "SELECT sumario FROM sc_sumarios ";
					$que.= "WHERE sumario = (SELECT MAX(sumario) FROM sc_sumarios)";
					$resu = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());
					$cans = $resu->RecordCount();
					if($cans==1){
						$sumensc = $resu->fields['sumario'];	
						$que2 = "UPDATE cor_sumarios SET sumensc = '$sumensc' WHERE sumario = '$sumario' "; 
						$resu2 = $db->Execute($que2) or die("Error en: $que2. " . $db->ErrorMsg());	
					}
				}
					
				*/
				
			}				
			$altas.= 'Expediente: '.$expediente.' - Fecha: '.$fecha.' GRABADO<br>';			
		//}
		$res->MoveNext(); 
	}
}//($can > 0)
$todos = 'Fallos Procesados: '.$can.'<hr>';
$todos.= 'Altas: '.$al.'<br>'.$altas;
$todos.= '<hr>Existentes con Anterioridad: '.$an.'<br>'.$existentes;
$todos.= '<hr>Duplicados: '.$du.'<br>'.$duplicados;
$todos.= 'Sumarios dados de alta: '.$s;
echo $todos;





exit;
?>