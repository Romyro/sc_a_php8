<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php");
include('../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php

$falloensc=""; $todos=''; $duplicados=""; $existentes=""; $altas='';
$du=0; $ex=0; $al=0; $s=0;
			
			
$sql = "SELECT cor_fallos.id, cor_fallos.fallo, cor_fallos.fecha, ";
$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.tipo, ";
$sql.= "cor_fallos.libro, cor_fallos.fojas, cor_fallos.alta ";
$sql.= "FROM cor_fallos, cor_sumarios ";
$sql.= "WHERE cor_fallos.fallo = cor_sumarios.fallo ";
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
	
		if($can2>1){//ERROR: Registro DUPLICADO EN sc_fallos
			$du++;
			$duplicados.= 'Expediente: '.$expediente.' - Fecha: '.$fecha.' DUPLICADO<br>'; 
		}//($can2>1)
		if($can2==1){//EL FALLO YA EXISTE EN sc_fallos
			$falloensc = $res2->fields['fallo']; //echo $falloensc; exit;
			$sql3 = "UPDATE cor_fallos SET falloensc = '$falloensc' ";
			$sql3.= "WHERE id = '$id' "; //echo $sql3; exit;
			$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
			$afecta3 = $db->Affected_Rows(); //echo $afecta3; exit;
			$ex++;
			$existentes.= 'Expediente: '.$expediente.' - Fecha: '.$fecha.' EXISTENTE ANTERIORMENTE<br>';
		}//($can==1)
		if($can2==0){//NO EXISTE el fallo en sc_fallos - Dar de alta en sc_fallos
			//Buscar fallo mayor en sc_fallos
			$sql3 = "SELECT fallo FROM sc_fallos ";
			$sql3.= "WHERE id = (SELECT MAX(id) FROM sc_fallos)"; //echo $sql3; exit;
			$res3 = $db->Execute($sql3) or die("Error in: $sql3. " . $db->ErrorMsg());
			$can3 = $res3->RecordCount();
			$falloensc = $res3->fields['fallo'];	
			$falloensc++; //echo $falloensc; //exit;						
			$sql3 = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, alta) ";
			$sql3.= "VALUES('$falloensc', '$fecha', '$expediente', '$actor', '$magistrados', 'SC1', '1', '1', '$tipo', '$libro', '$fojas', '$alta')";  //echo $sql3.'<br>'; //exit;
			$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
			$afecta3 = $db->Affected_Rows(); //echo $afecta2; exit;	
			if($afecta3==1){$al++; 	
				$falloensc = $falloensc + 0;		
				$sql4 = "UPDATE cor_fallos SET falloensc = '$falloensc' WHERE id = '$id' "; //echo $sql4;  //exit;
				$res4 = $db->Execute($sql4) or die("Error en: $sql4. " . $db->ErrorMsg());	
				$afecta4 = $db->Affected_Rows();	$al++;		//echo $afecta4; exit;
			}		
		}//($can==0)
		if($can2==0 OR $can2==1){//$s++;
			$sql3 = "SELECT * FROM cor_sumarios WHERE cor_sumarios.fallo LIKE '".$id."' ";	
			$sql3.= "AND cor_sumarios.voces LIKE '.%' ";
			//echo $sql3; //exit;
			$res3 = $db->Execute($sql3) or die("Error in: $sql3. " . $db->ErrorMsg());
			$can3 = $res3->RecordCount(); //echo $can3; exit;
			if($can3 > 0){
				while(!$res3->EOF){					
					$sumario = $res3->fields['sumario']; //echo $sumario." "; //exit;
					$materia = $res3->fields['materia']; //echo $materia." ";
					$voces = $res3->fields['voces']; //echo $voces." ";
					$texto = $res3->fields['texto']; $texto = addslashes($texto); 
					//echo "<br>".$texto."<hr>";
					//VERIFICAR QUE NO ESTÉ EL SUMARIO YA GRABADO
					$sql4 = "SELECT * FROM sc_sumarios WHERE materia LIKE '".$materia."' ";
					$sql4.= "AND voces LIKE '".$voces."' ";
					$sql4.= "AND texto LIKE '".$texto."' ";
					$sql4.= "AND origen LIKE '1' ";
					$res4 = $db->Execute($sql4) or die("Error in: $sql4. " . $db->ErrorMsg());
					$can4 = $res4->RecordCount(); //echo $can3; exit;
					if($can4==0){					
						//Grabar en sc_sumarios
						$que = "INSERT INTO sc_sumarios (materia, voces, texto, fallo, origen, alta) ";
						$que.= "VALUES('$materia', '$voces', '$texto', '$falloensc', '1', '$alta')"; 
						//echo $que; exit;
						$rec = $db->Execute($que) or die("Error en: $que. " . $db->ErrorMsg());	
						$afec = $db->Affected_Rows(); //echo $afec; //exit;
						if($afec==1){$s++; 
							$que = "SELECT sumario FROM sc_sumarios ";
							$que.= "WHERE sumario = (SELECT MAX(sumario) FROM sc_sumarios)";
							$rec = $db->Execute($que) or die("Error in: $que. " . $db->ErrorMsg());
							$cac = $rec->RecordCount();
							if($cac==1){
								$sumensc = $rec->fields['sumario'];	
								$que2 = "UPDATE cor_sumarios SET sumensc = '$sumensc' WHERE sumario = '$sumario' "; echo $que2."<br>";
								$rec2 = $db->Execute($que2) or die("Error en: $que2. " . $db->ErrorMsg());	
							}						
						}
					}
			
					$res3->MoveNext(); 
				}//while(!$res2->EOF)			
			}//($can3 > 0)
			//exit;
			
			
		}//($can2==0 OR $can2==1)
		$res->MoveNext(); 
	}//while(!$res->EOF)
}//($can>0)

$todos = 'Fallos Procesados: '.$can.'<hr>';
$todos.= 'Altas: '.$al.'<br>'.$altas;
$todos.= '<hr>Existentes con Anterioridad: '.$ex.'<br>'.$existentes;
$todos.= '<hr>Duplicados: '.$du.'<br>'.$duplicados;
$todos.= 'Sumarios dados de alta: '.$s;
echo $todos;


exit;





?>