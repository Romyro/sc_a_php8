<?php
error_reporting(E_ALL);
//header('Content-Type: text/html; charset=UTF-8');
require 'fpdf.php';

$logo = '';
class PDF extends FPDF{
// Cabecera de página
	function Header(){
    	// Logo
    	//$this->Image('logo.png',10,8,33);
		$this->Image('../../../bib/images/logo.png',10,5,50);
    	// Arial bold 15
    	$this->SetFont('Arial','B',15);
    	// Movernos a la derecha
   	 	//$this->Cell(80);
		// Título
		//$this->Cell(30,10,'Title',1,0,'C');
		$this->Cell(0,10,'','B',0);
		// Salto de línea
		$this->Ln(15);
	}

// Pie de página
	function Footer(){
		// Posición: a 1,5 cm del final
		$this->SetY(-15);
		// Arial italic 8
		$this->SetFont('Arial','I',8);
		// Número de página
		$this->Cell(0,10,''.$this->PageNo().'/{nb}',0,0,'C');
	}
}

// Creación del objeto de la clase heredada
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',10);
for($i=1;$i<=40;$i++)
    $pdf->Cell(0,10,'Imprimiendo línea número '.$i,0,1,'L');
$pdf->Output();
?>