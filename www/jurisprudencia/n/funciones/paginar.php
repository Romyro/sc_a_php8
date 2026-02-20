<?php
/* 
V4.80 8 Mar 2006  (c) 2000-2007 John Lim (jlim#natsoft.com.my). All rights reserved.
  Released under both BSD license and Lesser GPL library license. 
  Whenever there is any discrepancy between the two licenses, 
  the BSD license will take precedence. 
  Set tabs to 4 for best viewing.
	
  Latest version is available at http://adodb.sourceforge.net
*/

error_reporting(E_ALL);

include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("adodb-paginador.inc.php"); 
//include("../../adodb/adodb-pager.inc.php"); 
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

$driver = 'mysql';
//$sql ='SELECT * FROM sc_fallos WHERE expediente > 0';
$sql = "SELECT sc_fallos.fallo, sc_fallos.fecha, sc_fallos.expediente, sc_fallos.actor, sc_fallos.demandado, sc_fallos.objeto, sc_fallos.magistrados, sc_fallos.instancia, sc_fallos.circunscripcion, sc_fallos.tipo, sc_fallos.libro, sc_fallos.fojas, sc_fallos.existefallo, sc_fallos.web, sc_sumarios.sumario, sc_sumarios.materia, sc_sumarios.thesauro, sc_sumarios.voces, sc_sumarios.texto, sc_sumarios.fallo FROM sc_fallos AS sc_fallos INNER JOIN sc_sumarios AS sc_sumarios ON (sc_fallos.fallo = sc_sumarios.fallo) WHERE ((CONCAT(sc_sumarios.thesauro,sc_sumarios.voces) LIKE 'ROBO%') OR (CONCAT(sc_sumarios.thesauro,sc_sumarios.voces) LIKE '%-ROBO%')) ORDER BY fecha DESC ";

if (empty($driver) or $driver == 'mysql') {
	$db = NewADOConnection('mysql');
	$db->Connect('linjus2', 'aeluani', '22529898', 'jurisprudencia') or die ('No es posible conectar!'); 
}

//$db->pageExecuteCountRows = false;

$db->debug = true;

if (0) {
$rs = &$db->Execute($sql);
include_once('../toexport.inc.php');
print "<pre>";
print rs2csv($rs); # return a string

print '<hr />';
$rs->MoveFirst(); # note, some databases do not support MoveFirst
print rs2tab($rs); # return a string

print '<hr />';
$rs->MoveFirst();
rs2tabout($rs); # send to stdout directly
print "</pre>";
}

$pager = new ADODB_Pager($db,$sql);
$pager->showPageLinks = true;
$pager->linksPerPage = 10;
$pager->cache = 60;
$pager->Render($rows=7);
?>