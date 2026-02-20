<?php
error_reporting(E_ALL);
// Variables de ingreso: accion=tribunal || usuario || id=del usuario; ***

$coneccion = "juris_descarga"; //echo $coneccion; exit;
//require("../../../../documental/adodb/adodb.inc.php");
//require("../../../../documental/Connections/jurisprudencia.php");

require("../../../adodb/adodb.inc.php");
require('../../../../Connections/jurisprudencia.php');  

   $cam=$jurisprudencia->Execute("SELECT count(*) as Tcam  FROM cc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $cam_numRows=0;
   $cam__totalRows=$cam->RecordCount();

   $Cor=$jurisprudencia->Execute("SELECT count(*) as Tcor  FROM sc_sumarios") or DIE($jurisprudencia->ErrorMsg());
   $Cor_numRows=0;
   $Cor__totalRows=$Cor->RecordCount();
   //echo $Cor__totalRows; exit;

if ($accion == "camara") {
			$archivo = " " .$id ."_ca*.txt";
			$destino = " " .$id ."_camaras.zip";
			$activar =$id ."_camaras.zip";
			}
if ($accion == "corte")  {
			$archivo = " " .$id ."_co*.txt";
			$destino = " " .$id ."_corte.zip";
			$activar =$id ."_corte.zip";
			}
if ($accion == "todo")   {
			$archivo = " " .$id ."*.txt";
			$destino = " " .$id .".zip";
			$activar =$id .".zip";
			}

$ejecuta = exec("zip -mTD" . $destino .$archivo);

$tabla = $accion;
if ($tabla == "todo") {$tabla = "camara y corte";}
$hoy = date("Y-m-d");
$Tcam = $cam->Fields("Tcam");
$Tcor = $Cor->Fields("Tcor");
if ($accion == 'camara') {$Ttot = $Tcam;}
if ($accion == 'corte')  {$Ttot = $Tcor;}
if ($accion == 'todo')   {$Ttot = $Tcam + $Tcor;}

$lin = " SET usuario='" .$id ."',base='" .$tabla ."',ingreso='" .$hoy ."',total_extraccion='" .$Ttot ."'";

$genera=$jurisprudencia->Execute("INSERT INTO extraer_detalle $lin") or DIE($jurisprudencia->ErrorMsg());

header("location: ../ingreso.php?activar=" .$activar ."&accion=extraer&Vid=" .$id ."&usuario=" .$usuario);

$cam->Close();
$Cor->Close();
	
?>