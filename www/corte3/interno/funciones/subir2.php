<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$i=0; $corfalloUpdate=0; $scfalloInsert=0; $existefallo=0; $scsumInsert=0; $corsumUpdate=0;
		
$sql = "SELECT cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ";
$sql.= "cor_sumarios.fallo, cor_sumarios.sumensc ";
$sql.= "FROM cor_fallos, cor_sumarios ";
$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
$sql.= "AND cor_fallos.sala LIKE '1' ";
$sql.= "AND cor_sumarios.voces LIKE '.%' ";
//$sql.= "AND (materia LIKE '%CIVIL%' OR materia LIKE '%ADMINISTRATIVO%')";
//$sql.= "AND cor_fallos.expediente LIKE '104879' ";
//$sql.= "AND cor_sumarios.sumensc IS NULL "; //
//echo $sql; exit;
$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); //echo $can; exit;
if($can>0){
	while(!$res->EOF){	
		$sumario = $res->fields['sumario']; //echo $sumario."<br>";
		$materia = $res->fields['materia']; //echo $materia."<br>";
		$voces = $res->fields['voces']; //echo $voces."<br>";
		$texto = $res->fields['texto']; $texto = addslashes($texto); //echo $texto."<br>";
		$fallo = $res->fields['fallo']; 
		//Buscar el sumario en sc_sumarios
		$sql2 = "SELECT * FROM sc_sumarios ";
		$sql2.= "WHERE materia LIKE '".$materia."' ";
		$sql2.= "AND voces LIKE '".$voces."' ";
		$sql2.= "AND texto LIKE '".$texto."' "; //echo "<br>".$sql2."<br>"; //exit;
		$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2; exit;
		if($can2==0){//El sumario no existe en sc_sumarios
			echo 'El sumario: '.$sumario.' de cor_sumarios no existe en sc_sumarios.<br>';
			//Buscar en cor_fallos el fallo al que corresponde
			$sql3 = "SELECT * FROM cor_fallos WHERE id LIKE '".$fallo."' ";
			$sql3.= "AND cor_fallos.sala LIKE '1' ";
			$res3 = $db->Execute($sql3) or die("Error in: $sql3. " . $db->ErrorMsg());			
			$can3 = $res3->RecordCount(); //echo $can3; exit;
			if($can3==0){echo "MAL<br>"; exit;}//($can3==0)
			if($can3==1){$i++;		//Datos del fallo en cor_fallos
				$id = $res3->fields['id']; 
				$fallo = $res3->fields['fallo']; 		
				$fecha = $res3->fields['fecha']; $fecha = date("Ymd",strtotime($fecha)); 
				$expediente = $res3->fields['expediente']; 
				$actor = $res3->fields['actor']; $actor = addslashes($actor);
				$magistrados = $res3->fields['magistrados']; 
				$tipo = $res3->fields['tipo']; 
				$libro = $res3->fields['libro']; 
				$fojas = $res3->fields['fojas']; 
				$alta = $res3->fields['alta']; 
				//VERIFICAR SI EL FALLO está en sc_fallos
				$sql4 = "SELECT * FROM sc_fallos WHERE expediente LIKE '".$expediente."' ";
				$sql4.= "AND fecha = '".$fecha."' "; //echo $sql4; exit;
				$res4 = $db->Execute($sql4) or die("Error in: $sql4. " . $db->ErrorMsg());			
				$can4 = $res4->RecordCount(); //echo $can4; exit;
				if($can4==1){//El fallo ya está grabado de antes
					$existefallo=1;
					$falloensc = $res4->fields['fallo']; 	
					$que = "UPDATE cor_fallos SET falloensc = '$falloensc' ";
					$que.= "WHERE id = '$id' "; //echo $que; exit;
					$req = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$afectaq = $db->Affected_Rows(); //echo $expediente; exit;
					if($afectaq==1){$corfalloUpdate++; }
				}else{//el fallo no existe en sc_fallos: dar de alta
					$que = "SELECT fallo FROM sc_fallos ";
					$que.= "WHERE id = (SELECT MAX(id) FROM sc_fallos)";
					$req = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());
					$canq = $req->RecordCount();
					$falloensc = $req->fields['fallo'];	
					$falloensc++;	//echo $falloensc; exit;						
					$que = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, alta) ";
					$que.= "VALUES('$falloensc', '$fecha', '$expediente', '$actor', '$magistrados', 'SC1', '1', '1', '$tipo', '$libro', '$fojas', '$alta')"; //echo $sql2.'<br>'; //exit;
					$req = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
					$afectaq = $db->Affected_Rows(); //echo $afecta2; exit;	
					if($afectaq==1){$existefallo=1;
						$scfalloInsert++; 
						//Actualizar cor_fallos
						$que = "UPDATE cor_fallos SET falloensc = '$falloensc' ";
						$que.= "WHERE id = '$id' "; //echo $que; exit;
						$req = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
						$afectaq = $db->Affected_Rows(); //echo $expediente; exit;
						if($afectaq==1){$corfalloUpdate++; }
					}
				}//($can4==1)
				if($existefallo==1){//el fallo ya está grabado en sc_fallos;
					//Grabar sumario en sc_sumarios.
					$que = "INSERT INTO sc_sumarios (materia, voces, texto, fallo, origen, alta) ";
					$que.= "VALUES('$materia', '$voces', '$texto', '$falloensc', '1', '$alta')"; //echo $que; exit;
					$req = $db->Execute($que) or die("Error en: $que. " . $db->ErrorMsg());	
					$afectaq = $db->Affected_Rows(); //echo $afectaq; //exit;
					if($afectaq==1){$scsumInsert++; 
						$que = "SELECT sumario FROM sc_sumarios ";
						$que.= "WHERE sumario = (SELECT MAX(sumario) FROM sc_sumarios)";
						$req = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());
						$caq = $req->RecordCount();
						if($caq==1){
							$sumensc = $req->fields['sumario'];	
							$que2 = "UPDATE cor_sumarios SET sumensc = '$sumensc' WHERE sumario = '$sumario' "; //echo $que2; //exit;
							$req2 = $db->Execute($que2) or die("Error en: $que2. " . $db->ErrorMsg());	
							$afectaq2 = $db->Affected_Rows(); 
							if($afectaq2==1){$corsumUpdate++; }							
						}
					}//($afectaq==1){$scsumInsert++; 					
				}//($existefallo==1)
			}//($can3==1)
		}//($can2==0)
		if($can2>0){echo 'El sumario: '.$sumario.' ya existe en sc_sumarios.<br>';	}
		$res->MoveNext(); 
	}//while(!$res->EOF)
}//($can > 0)
//echo $i;
$todos = '<br>';
$todos.= 'Sumarios Encontrados: '.$can.'<hr>';
$todos.= 'Fallos Actualizados en cor_fallos: '.$corfalloUpdate.'<br>';
$todos.= 'Fallos dados de alta en sc_fallos: '.$scfalloInsert.'<br>';
$todos.= 'Sumarios dados de alta en sc_sumarios: '.$scsumInsert.'<br>';
$todos.= 'Sumarios actualizados en cor_fallos: '.$corsumUpdate.'<br>';
echo $todos;

exit;
?>