<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php

function abmTerminos2($db,$voces,$origen,$id_sumario){
	$afectados = 0;	
	//return $origen; 
	if($origen=="modifica"){
		//Borrar las voces que estaban antes			
		$sql4 = "SELECT voces FROM corte_sumarios WHERE id_sumario LIKE '".$id_sumario."' ";
		$res4 = $db->Execute($sql4) or die("ERROR en: $sql4." . $db->ErrorMsg());
		$can4 = $res4->RecordCount(); 
		$vocesAntes =  $res4->fields['voces']; 
		$VocesAntes =  explode('-', $vocesAntes);
		$longVA = count($VocesAntes); //echo $longVA; exit;
		
		for($i=0;$i<$longVA;$i++){   
			$vA = $VocesAntes[$i];
			$sql5 = "SELECT * FROM corte_terminos WHERE termino LIKE '".$vA."' ";
			$res5 = $db->Execute($sql5) or die("ERROR en: $sql5." . $db->ErrorMsg());
			$can5 = $res5->RecordCount(); //echo $can5."<br>";
			if($can5>0){						
				$id_t = $res5->fields['id_termino'];
				$cant = $res5->fields['cant']; 
				$cant = $cant - 1; 
				if($cant==0){
					$sql3 = "DELETE FROM corte_terminos WHERE id_termino = ".$id_t." ";
					$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());					
				}//($cant==0)
				if($cant>0){
					$sql3 = "UPDATE corte_terminos SET cant = '$cant' ";
					$sql3.= "WHERE id_termino = '$id_t' ";			
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());									
				}//($cant>0)				
			}//if($can5>0)
		}//for($i=0;$i<$longVA;$i++)
		
		//Ahora ALTA DE LAS NUEVAS VOCES
		$Voces =  explode('-', $voces);
		$longV = count($Voces);	
		for($i=0;$i<$longV;$i++) {    	
			$v = $Voces[$i];
			$sql2 = "SELECT * FROM corte_terminos WHERE termino LIKE '".$v."' "; 
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); 					
			if($can2>0){						
				$id_t = $res2->fields['id_termino'];
				$cant = $res2->fields['cant']; 
				$cant = $cant + 1;
				$sql3 = "UPDATE corte_terminos SET cant = '$cant' ";
				$sql3.= "WHERE id_termino = '$id_t' ";			
				$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());		
			}//if($can2>0)
			if($can2==0){						
				$sql3 = "INSERT INTO corte_terminos (termino, cant) "; 
				$sql3.= "VALUES('$v', '1')";	
				$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());		
			}//if($can2==0)
		}//for		
	}//($origen=="modifica")
	
	if($origen=="alta" OR $origen=="borra"){
		$Voces =  explode('-', $voces);
		$longV = count($Voces);	
		for ($i=0;$i<$longV;$i++) {    	
			$v = $Voces[$i]; 
			$sql2 = "SELECT * FROM corte_terminos WHERE termino LIKE '".$v."' "; 
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); 		
			
			if($origen=="alta"){			
				if($can2>0){						
					$id_t = $res2->fields['id_termino'];
					$cant = $res2->fields['cant']; 
					$cant = $cant + 1;
					$sql3 = "UPDATE corte_terminos SET cant = '$cant' ";
					$sql3.= "WHERE id_termino = '$id_t' ";			
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());		
					$afectados = $db->Affected_Rows();				
				}//if($can2>0)
				if($can2==0){						
					$sql3 = "INSERT INTO corte_terminos (termino, cant) "; 
					$sql3.= "VALUES('$v', '1')";	
					$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());			
					$afectados = $db->Affected_Rows();				
				}//if($can2==0)
			}//($origen=="alta")
			
			if($origen=="borra"){
				if($can2>0){						
					$id_t = $res2->fields['id_termino'];
					$cant = $res2->fields['cant']; 
					$cant = $cant - 1;
					if($cant==0){
						$sql3 = "DELETE FROM corte_terminos WHERE id_termino = ".$id_t." ";
						$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
						$afectados = $db->Affected_Rows(); //(filas afectadas) 	
					}//($cant==0)
					if($cant>0){
						$sql3 = "UPDATE corte_terminos SET cant = '$cant' ";
						$sql3.= "WHERE id_termino = '$id_t' ";			
						$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());		
						$afectados = $db->Affected_Rows();				
					}//($cant>0)				
				}//if($can2>0)
			}//($origen=="borra")
						
		}//for
	}	
	return $afectados;	
}

?>