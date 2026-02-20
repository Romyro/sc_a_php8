<?php 
require_once('../jpgraph/jpgraph.php');
require_once('../jpgraph/jpgraph_pie.php');
require_once('../jpgraph/jpgraph_pie3d.php');
include("../../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');


$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$T = array("1CC1","1CC2","1CC3","1CC4","1CC5","1CC6","2CC1","2CC2");
$T = array("1CC1","1CC2","1CC3","1CC4","1CC5","1CC6");
$R = array(); //resulociones
$S = array(); //sumarios
	
for($t=0;($t<count($T)-1);$t++){	
	$d.= "Tribunal: ".$T[$t]."<br>";
	$sql = "SELECT cam_fallos.numero, cam_sumarios.voces FROM cam_sumarios, cam_fallos WHERE ";
	$sql.= "cam_sumarios.id_fallo = cam_fallos.id_fallo AND cam_fallos.tribunal LIKE ";
	$sql.= "'".$T[$t]."'"; //echo $sql."<br>"; exit;		
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can."<br>"; exit;			
	if($can>0){
		//$Voces = array(); 
		//$mal=0;
		while(!$res->EOF){
			//$id_sumario = $res->fields['id_sumario'];
			//$numero = $res->fields['numero']; 
			//$voz = $res->fields['voces']; 
			//Buscar separador "-"
			//$pos = strpos($voz, "-");
			//if($pos === false){
				//$d.= "Num: ".$numero. " sin separador: ".$voz."<br>"; //exit;
				//$mal++;
			//}else{
				//$V = explode("-",$voz);
				//for($i=0;$i<(count($V)-1);$i++){
					//array_push($Voces,trim($V[$i]));					
				//}
			//}				
			$res->MoveNext();					
		}//while(!$res->EOF)	
		if($mal>0){
			//$d.= "Sumarios con una voz solamente: ".$mal."<hr>"; //exit;
		}else{
			$sql2 = "SELECT DISTINCT cam_fallos.id_fallo FROM cam_fallos, cam_sumarios ";
			$sql2.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";			
			$sql2.= "AND cam_fallos.tribunal LIKE ";
			$sql2.= "'".$T[$t]."'"; //echo $sql2."<br>"; exit;
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can2."<br>"; exit;			
			$d.= "Cantidad de Resoluciones: ".$can2."<br>"; 
			array_push($R,$can2);			
			$d.= "Cantidad de Sumarios: ".$can."<br>"; 
			array_push($S,$can);			
			//$d.= "Cantidad de Voces Usadas: ".count($Voces)."<br>"; 
			//$Voces = (array_count_values($Voces)); //print_r($Voces); exit;
			//arsort($Voces); //print_r($Voces); exit;
			//foreach($Voces as $clave => $valor) {
				//echo "Voces[" . $clave . "] = " . $valor . "<br>"; //exit;
			//}
			//$d.= "<br><hr><br>";
		}//($mal!="")
	}//($can>0)	
		
}//for($t=0;($t<count($T)-1);$t++)

// Create the Pie Graph.
$graph = new PieGraph(800,500);
$graph->SetShadow();
// Create plots
$size=0.3;
$p1 = new PiePlot3d($R);
$labels = array("Primera\n(%.1f%%)",
                "Segunda\n(%.1f%%)","Tercera\n(%.1f%%)",
                "Cuarta\n(%.1f%%)","Quinta\n(%.1f%%)",
                "Sexta\n(%.1f%%)");
$graph->Add($p1);
$p1->ShowBorder();
//$p1->SetColor('black');
//$p1->ExplodeSlice(0);
$p1->SetSize(0.3);
$p1->SetCenter(0.5,0.2);
//$p1->SetSliceColors(array('#1E90FF','#2E8B57','#ADFF2F','#DC143C','#BA55D3'));
$p1->title->Set("Resoluciones Fichadas");
//$graph->legend->Pos(0.1,0.05);
//$p1->SetLegends(array("Primera","Segunda","Tercera","Cuarta","Quinta","Sexta"));
$p1->SetLabels($labels);
$p1->SetLabelPos(0.4);
$p1->value->SetColor('#FFFFFF');
$p2 = new PiePlot3d($S);
$graph->Add($p2);
$p2->ShowBorder();
//$p2->SetColor('black');
//$p2->ExplodeSlice(0);
$p2->SetSize($size);
$p2->SetCenter(0.53,0.68);
//$p2->SetSliceColors(array('#1E90FF','#2E8B57','#ADFF2F','#DC143C','#BA55D3'));
$p2->title->Set("Sumarios Cargados");
$p2->SetLabels($labels);
$p2->SetLabelPos(0.4);
$p2->value->SetColor('#FFFFFF');
$graph->legend->Pos(0.1,0.05);
//$p2->SetLegends(array("Primera","Segunda","Tercera","Cuarta","Quinta","Sexta"));
$graph->Stroke();
?>