<?php // content="text/plain; charset=utf-8"
require_once ('../jpgraph/jpgraph.php');
require_once ('../jpgraph/jpgraph_pie.php');

// Some data

$T = array("Primera\n%.1f%%","Segunda\n%.1f%%","Tercera\n%.1f%%",
	     "Cuarta\n%.1f%%","Quinta\n%.1f%%");
$size=0.22;		 
$lp=0.7; //SetLabelPos(0.7)	 
$pix=2;  //Explode all slices 2 pixels
$co='#FFFFFF'; //SetColor($co)

$data = array(40,21,17,14,23);

$graph = new PieGraph(780,500);
//$graph->SetShadow();
//Titulo
$graph->title->Set("JURISPRUDENCIA");
$graph->title->SetMargin(16); // Add a margin from the top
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
 $p1->ShowBorder(false);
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
?>



