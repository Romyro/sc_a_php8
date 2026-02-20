<?php // content="text/plain; charset=utf-8"
require_once('jpgraph/jpgraph.php');
require_once('jpgraph/jpgraph_pie.php');
require_once('jpgraph/jpgraph_pie3d.php');

include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

$Tr= array("1CC1","1CC2","1CC3","1CC4","1CC5","1CF1"); 
$S = array(); //sumarios

//* Consultar tablas y Procesar Datos
//*************************************************************************
//* Leer cantidad de sumarios por cámara
for($t=0;$t<count($Tr);$t++){ //echo count($Tr); exit;
	$sql = "SELECT cam_fallos.numero FROM cam_sumarios, cam_fallos WHERE ";
	$sql.= "cam_sumarios.id_fallo = cam_fallos.id_fallo AND cam_fallos.tribunal LIKE ";
	$sql.= "'".$Tr[$t]."' "; 
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can."<br><br>";  //exit;	//Cantidad de Sumarios
	$S[] = $can;
}//for($t=0;$t<count($Tr);$t++)
 //print_r($S); exit;
?>
<?php

// A new pie graph
$graph = new PieGraph(700,500,'auto');
 // Don't display the border
$graph->SetFrame(false);

// Setup title
//$graph->title->Set("Pie plot with center circle");
//$graph->title->SetFont(FF_FONT1,FS_BOLD,14);
//$graph->title->SetMargin(8); // Add a little bit more margin from the top
 
// Create the pie plot
$p1 = new PiePlotC($S);
// Set size of pie
$p1->SetSize(0.46); 
// Label font and color setup
$p1->value->SetFont(FF_FONT1,FS_BOLD,10);
$p1->value->SetColor('black');
 // Setup the title on the center circle
$su = 0;
for($i=0;$i<count($S);$i++){$su = $su + $S[$i]; }
$p1->midtitle->Set("$su Sumarios\nDesde 2012 a la Fecha");
$p1->midtitle->SetFont(FF_FONT1,FS_NORMAL,10);

// Set color for mid circle
$p1->SetMidColor('#FFF8DC');
$p1->SetMidSize(0.31); 

$p1->ExplodeAll(0); 
$p1->ShowBorder(false);
$p1->SetShadow(false);

// Use percentage values in the legends values (This is also the default)
$p1->SetLabelType(PIE_VALUE_PER); 
// The label array values may have printf() formatting in them. The argument to the
// form,at string will be the value of the slice (either the percetage or absolute
// depending on what was specified in the SetLabelType() above.
$T = array("Primera\n\n$S[0] Sumarios\n\n%.1f%%","Segunda\n\n$S[1] Sumarios\n\n%.1f%%","Tercera\n\n$S[2] Sumarios\n\n%.1f%%","Cuarta\n\n$S[3] Sumarios\n\n%.1f%%","Quinta\n\n$S[4]\n\n%.1f%%","Familia\n\n$S[5] Sumarios\n\n%.1f%%");
$p1->SetLabels($T);
// Add plot to pie graph
$graph->Add($p1); 
// .. and send the image on it's marry way to the browser
$graph->Stroke();
exit; 
?>