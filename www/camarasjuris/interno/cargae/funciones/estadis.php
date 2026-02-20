<?php error_reporting(E_ALL);
include("../../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="estadVoces"){
	$sql=""; $can=0; 
	$d = "";//datos
	$T = array("1CC1","1CC2","1CC3","1CC4","1CC5","1CC6","2CC1","2CC2");
	$R = ""; //resulociones
	$S = ""; //sumarios
	
	for($t=0;($t<count($T));$t++){	
		$d.= "Tribunal: ".$T[$t]."<br>"; //AÑO 2013
		$sql = "SELECT cam_fallos.numero, cam_sumarios.voces FROM cam_sumarios, cam_fallos WHERE ";
		$sql.= "cam_sumarios.id_fallo = cam_fallos.id_fallo AND cam_fallos.tribunal LIKE ";
		$sql.= "'".$T[$t]."' "; 
		$sql.= "AND cam_fallos.fecha > '20121231' ";
		$sql.= "AND cam_fallos.fecha < '20140101' "; //echo $sql."<br>"; exit;		
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can."<br>"; exit;			
		if($can>0){
			$Voces = array(); 
			$mal=0;
			while(!$res->EOF){
				//$id_sumario = $res->fields['id_sumario'];
				$numero = $res->fields['numero']; 
				$voz = $res->fields['voces']; 
				//Buscar separador "-"
				$pos = strpos($voz, "-");
				if($pos === false){
					$d.= "Num: ".$numero. " sin separador: ".$voz."<br>"; //exit;
					$mal++;
				}else{
					$V = explode("-",$voz);
					for($i=0;$i<(count($V)-1);$i++){
						array_push($Voces,trim($V[$i]));					
					}
				}				
				$res->MoveNext();					
			}//while(!$res->EOF)	
			if($mal>0){
				$d.= "Sumarios con una voz solamente: ".$mal."<hr>"; //exit;
			}else{
				$sql2 = "SELECT DISTINCT cam_fallos.id_fallo FROM cam_fallos, cam_sumarios ";
				$sql2.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
				$sql2.= "AND cam_fallos.tribunal LIKE ";
				$sql2.= "'".$T[$t]."'"; //echo $sql2."<br>"; exit;
				$sql2.= "AND cam_fallos.fecha > '20121231' ";
				$sql2.= "AND cam_fallos.fecha < '20140101' ";
				$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
				$can2 = $res2->RecordCount(); //echo $can2."<br>"; exit;			
				$d.= "Resoluciones Fichadas: ".$can2."<br>"; 
				if($R==""){$R=$can2; }
				else{$R.= "-".$can2; }
				//array_push($R,$can2);			
				$d.= "Sumarios: ".$can."<br>"; 
				if($S==""){$S=$can; }
				else{$S.= "-".$can; }
				//array_push($S,$can);			
				//$d.= "Cantidad de Voces Usadas: ".count($Voces)."<br>"; 
				
				//$Voces = (array_count_values($Voces)); //print_r($Voces); exit;
				//arsort($Voces); //print_r($Voces); exit;
				//foreach($Voces as $clave => $valor) {
					//echo "Voces[" . $clave . "] = " . $valor . "<br>"; //exit;
				//}
				
				$d.= "<br><hr><br>";
			}//($mal!="")
		}//($can>0)	
		
	}//for($t=0;($t<count($T)-1);$t++)
	$db->Close();
	echo $d."@@".$R."@@".$S;
}
	
?>