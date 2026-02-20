<?php // content="text/plain; charset=utf-8"
require_once('jpgraph/jpgraph.php');
require_once('jpgraph/jpgraph_pie.php');
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');


$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

$P = array("20111231-20130101","20121231-20130701","20130631-20140101"); //Periodos semestres desde 2012
$T = array("Primera\n%.1f%%","Quinta\n%.1f%%","Cuarta\n%.1f%%","Tercera\n%.1f%%","Segunda\n%.1f%%");
$Tr= array("1CC1","1CC5","1CC4","1CC3","1CC2"); 
$S = array(); //sumarios
$Le = array(); //leyendas vector de vectores
$L = array(); //vector por periodo
//echo implode('; ', substr_replace($Tr, '', 0, 1))."\n";

//exit;
//* Consultar tablas y Procesar Datos
//*************************************************************************

//* Leer cantidad de sumarios por semestres y por cámara
//* Generar un vector de vectores con los datos
for($p=0;$p<count($P);$p++){//echo count($P); exit;
	$D = "Data".$p; //echo D; exit;
	$D = array();	
	$F = explode("-",$P[$p]); //fechas de los periodos
	$L = "Leye".$p;
	$L = array(); //Leyenda del grafico	
	//array_push($L," Cam. - Sum. \n");
	for($t=0;$t<count($Tr);$t++){// echo count($Tr); exit;
		$sql = "SELECT cam_fallos.numero FROM cam_sumarios, cam_fallos WHERE ";
		$sql.= "cam_sumarios.id_fallo = cam_fallos.id_fallo AND cam_fallos.tribunal LIKE ";
		$sql.= "'".$Tr[$t]."' "; //echo $Tr[$t]."<br>";
		$sql.= "AND cam_fallos.alta > '".$F[0]."' ";
		$sql.= "AND cam_fallos.alta < '".$F[1]."' "; //echo $sql."<br>"; //exit;		
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can."<br><br>";  //exit;	//Cantidad de Sumarios
		$aux = substr_replace($Tr[$t], '', 0, 1)." - ".$can; 		
		$L[] = $aux;
		$D[] = $can;
	}//for($t=0;$t<count($Tr);$t++)	
	$S[] = $D;
	sort($L);
	array_unshift($L,"---------");
	array_unshift($L,"Cam - Sum");
	$Le[] = $L;	
} 
//print_r($S); 
//print_r($Le); exit;



//**************************//
//*  DATOS COMUNES
//**************************

$size=0.23;	//ancho del círculo	 
$lp=0.7; //label position
$pix=0;  //explode all slices 2 pixels
$co='#FFFFFF'; //color de la etiqueta
$coc= '#F7F7DD'; //color del círculo interno
$x=0.20; $y=0.40; //coordenadas del centro de cada círculo
$xt=20; $yt=0.7;
$Co=array('#1F77B4','#FF7F0E','#AEC7E8','#FFBB78','#2CA02C'); //color de cada porción
$Titulo=array("2do Semestre 2012","1er Semestre 2013","2do Semestre 2013"); //título de cada gráfico
//$Tnum = array("CC1","CC5","CC4","CC3","CC2");

//**************************

$graph = new PieGraph(780,500); 
//$graph->SetScale('textlin');

$graph->title->Set("JURISPRUDENCIA");
$graph->title->SetMargin(16);

for($i=0;$i<count($S);$i++){	
//Graficos
	$p = "p".$i;
	$p = new PiePlotC($S[$i]);
	$p->SetSize($size);
	$p->SetCenter($x,$y);
	$p->title->Set($Titulo[$i]);
	$p->value->SetColor($co);
	$p->SetSliceColors($Co);	
	$cs=0; //$cs=cantidad de sumarios
	$p->midtitle->SetFont(FF_FONT1,FS_BOLD);
	$p->midtitle->Set("Total de\nSumarios\n".$cs);
	$p->SetMidColor($coc);
	$p->SetLabelType(PIE_VALUE_PER);
	$p->SetLabels($T);
	$p->SetLabelPos($lp);
	$p->ShowBorder(false);	
	$p->ExplodeAll($pix);
	$graph->Add($p);		
	$x = $x + 0.30;
//Leyendas al pie del gráfico
	
	$tex = implode("\n",$Le[$i]); //echo $tex."<br>"; //exit;
	$txt = "txt".$i;
	$txt = 	new Text($tex);
	$txt->SetFont(FF_FONT1,FS_BOLD);
	//$txt->SetPos(5,0.7);
	$txt->SetPos($xt,$yt);
	$xt = $xt + 255;
	$yt = $yt + 0.1;
	//$txt->SetAlign('center','bottom');
	//$txt->SetAlign('left','bottom');
	$txt->SetBox($coc,'#F5F5F5');
	$txt->SetShadow();
	$graph->AddText($txt);
}//($i=0;$i<count($S);$i++)


/*$txt = new Text("Note: This is an example of image map. Hold\nyour mouse over the slices to see the values.\nThe URL just points back to this page");
$txt->SetFont(FF_FONT1,FS_BOLD);
$txt->SetPos(0.5,0.97,'center','bottom');
$txt->SetBox($coc,'#F5F5F5');
$txt->SetShadow();
$graph->AddText($txt);*/
$graph->StrokeCSIM();



/*
$data = array(40,21,17,14,23);
//Crear Gráficos
$p1 = new PiePlotC($data);
$p1->SetSize($size);
$p1->SetCenter(0.20,0.40);
$p1->title->Set("2012 - 2do Semestre");
$p1->value->SetColor($co);
// Setup the title on the center circle
$p1->midtitle->Set("Total de\nSumarios\n500");
// Set color for mid circle
$p1->SetMidColor('yellow');
// Use percentage values in the legends values (This is also the default)
$p1->SetLabelType(PIE_VALUE_PER);
// The label array values may have printf() formatting in them. The argument to the
// form,at string will be the value of the slice (either the percetage or absolute
// depending on what was specified in the SetLabelType() above.
$p1->SetLabels($T);
// This method adjust the position of the labels. This is given as fractions
// of the radius of the Pie. A value < 1 will put the center of the label
// inside the Pie and a value >= 1 will pout the center of the label outside the
// Pie. By default the label is positioned at 0.5, in the middle of each slice.
$p1->SetLabelPos($lp);
// Uncomment this line to remove the borders around the slices
// $p1->ShowBorder(false);
// Add drop shadow to slices
//$p1->SetShadow();
// Explode all slices 2 pixels
$p1->ExplodeAll($pix);
//////////
$p2 = new PiePlotC($data);
$p2->SetSize($size);
$p2->SetCenter(0.50,0.40);
$p2->title->Set("2013 - 1er Semestre");
$p2->value->SetColor($co);
$p2->midtitle->Set("Test mid\nRow 1\nRow 2");
$p2->SetMidColor('yellow');
$p2->SetLabelType(PIE_VALUE_PER);
$p2->SetLabels($T);
$p2->SetLabelPos($lp);
$p2->ExplodeAll($pix);
/////
$p3 = new PiePlotC($data);
$p3->SetSize($size);
$p3->SetCenter(0.80,0.40);
$p3->title->Set("2013 - 2do Semestre");
$p3->value->SetColor($co);
$p3->midtitle->Set("Test mid\nRow 1\nRow 2");
$p3->SetMidColor('yellow');
$p3->SetLabelType(PIE_VALUE_PER);
$p3->SetLabels($T);
$p3->SetLabelPos($lp);
$p3->ExplodeAll($pix);
$graph->Add($p1);
$graph->Add($p2);
$graph->Add($p3);
//$graph->Add($p4);
// .. and send the image on it's marry way to the browser
$graph->StrokeCSIM();
*/
?>



