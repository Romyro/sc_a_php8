<?php 
require_once('jpgraph/jpgraph.php');
require_once('jpgraph/jpgraph_pie.php');
require_once('jpgraph/jpgraph_pie3d.php');
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');


$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$T = array("1CC1","1CC2","1CC3","1CC4","1CC5","1CC6","2CC1","2CC2");
$T = array("1CC1","1CC2","1CC3","1CC4","1CC5","1CF1");
$R = array(); //resulociones
$S = array(); //sumarios
	
for($t=0;($t<count($T));$t++){	
	$d.= "Tribunal: ".$T[$t]."<br>";
	$sql = "SELECT cam_fallos.numero, cam_sumarios.voces FROM cam_sumarios, cam_fallos WHERE ";
	$sql.= "cam_sumarios.id_fallo = cam_fallos.id_fallo AND cam_fallos.tribunal LIKE ";
	$sql.= "'".$T[$t]."'"; 
	$sql.= "AND cam_fallos.fecha > '20121231' ";
	$sql.= "AND cam_fallos.fecha < '20140701' "; //echo $sql."<br>"; //exit;		
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can."<br>"; exit;			
	if($can>0){
		$sql2 = "SELECT DISTINCT cam_fallos.id_fallo FROM cam_fallos, cam_sumarios ";
		$sql2.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";			
		$sql2.= "AND cam_fallos.tribunal LIKE ";
		$sql2.= "'".$T[$t]."'"; 
		$sql2.= "AND cam_fallos.fecha > '20121231' ";
		$sql2.= "AND cam_fallos.fecha < '20140701' ";//echo $sql2."<br>"; exit;
		$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2."<br>"; exit;			
		$d.= "Cantidad de Resoluciones: ".$can2."<br>"; 
		array_push($R,$can2);			
		$d.= "Cantidad de Sumarios: ".$can."<br>"; 
		array_push($S,$can);	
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
                "Familia\n(%.1f%%)");
$graph->Add($p1);
$p1->ShowBorder();
$p1->SetSize(0.3);
$p1->SetCenter(0.5,0.2);
$p1->title->Set("Resoluciones Fichadas");
$p1->SetLabels($labels);
$p1->SetLabelPos(0.4);
$p1->value->SetColor('#FFFFFF');

$p2 = new PiePlot3d($S);
$graph->Add($p2);
$p2->ShowBorder();
$p2->SetSize($size);
$p2->SetCenter(0.53,0.68);
$p2->title->Set("Sumarios Cargados");
$p2->SetLabels($labels);
$p2->SetLabelPos(0.4);
$p2->value->SetColor('#FFFFFF');
$graph->legend->Pos(0.1,0.05);
$graph->Stroke();
?>