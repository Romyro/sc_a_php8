<?php
/**
********************* variable de ingreso ********************
			$id    = identificación del usuario;
			$tabla = base de datos con la que trabaja;
***************************************************************
**/

/*include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); */

error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

$tabla =  "cor"; $id="51";
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}

// .................... FUNCIONES ..............................

function borrar($x) {
global $id;

if ($x==1) {$arch = $id ."_camaras.zip";}
if ($x==2) {$arch = $id ."_corte.zip";}
$todo = $id .".zip";
$abre=opendir('/dat/www/jurisprudencia/interno/saij/archivos');
	while (($file = readdir($abre))!==false) {
		if ($file == $arch || $file == $todo) {
					$bor = unlink("/dat/www/jurisprudencia/interno/saij/archivos/" .$file);
					}	
	} // fin while
}

function procesa_referencias() {
global $Pr;
global $REFERENCIAS;
$lin = "";
$s   = "\r\n";
$punt = $Pr;

$norma	=	$REFERENCIAS->Fields("norma") .$s;
$ano	=	$REFERENCIAS->Fields("ano");
$prov	=	$REFERENCIAS->Fields("provincia");
$numero =	$REFERENCIAS->Fields("numero");
$art	=	$REFERENCIAS->Fields("articulo");
$inc	=	$REFERENCIAS->Fields("inciso");
$sumario=	$REFERENCIAS->Fields("sumario") .$s;

$es = fputs($punt,"#TIPO_NORMA:\r\n");
	$es = fputs($punt,$norma);

if ($ano) {
			$es = fputs($punt,"#ANO_NORMA:\r\n");
			$es = fputs($punt,$ano .$s);
			}

if ($prov) {
			$es = fputs($punt,"#PROVINCIA_NORMA:\r\n");
			$es = fputs($punt,$provincia .$s);
			}
			
if ($numero) {
			$es = fputs($punt,"#NUMERO_NORMA:\r\n");
			$es = fputs($punt,$numero .$s);
			}
			else {$es = fputs($punt,"000000" .$s);}

if ($art) {
			$es = fputs($punt,"#ARTICULO_NORMA:\r\n");
			$es = fputs($punt,$art .$s);
			}
			else {$es = fputs($punt,"0000" .$s);}
			
if ($inc) {
			$es = fputs($punt,"#INCISO_NORMA:\r\n");
			$es = fputs($punt,$inc .$s);
			}

$es = fputs($punt,"#SUMARIO:\r\n");
$es = fputs($punt,$sumario);
}

//******************************************

function procesa_sumario() {
global $Ps;
global $SUMARIO;
global $REFERENCIAS;
global $ref;
$s   = "\r\n";
$punt = $Ps;

$sumario_numero		=	$SUMARIO->Fields("sumario") .$s;
$fichero			=	$SUMARIO->Fields("fichero") .$s;
$materia			=	$SUMARIO->Fields("materia") .$s;
$thesauro			=	$SUMARIO->Fields("thesauro");	
$voces				=	$SUMARIO->Fields("voces") .$s;
$texto				=	$SUMARIO->Fields("texto") .$s;

// $referencias		=	procesa_referencias($sumario_numero);

$es = fputs($punt,"#NUMERO_SUMARIO:\r\n");
	$es = fputs($punt,$sumario_numero);

$es = fputs($punt,"#FICHERO_INTERNO:\r\n");
	$es = fputs($punt,$fichero);

$es = fputs($punt,"#MATERIA:\r\n");
	$es = fputs($punt,$materia);

$es = fputs($punt,"#VOCES:\r\n");
	$es = fputs($punt,$thesauro);
	if ($voces) {$es = fputs($punt," " .$voces);}
		else {$es = fputs($punt,$s);}

$es = fputs($punt,"#TEXTO:\r\n");
	$es = fputs($punt,$texto);

}

//******************************************

function procesa_num_sumario($yy) {
	$lin = "";
	$arra = explode("-",$yy);
		for ($i=0;$i < count($arra); $i++) {
							if ($i > 0) {$lin .="\r\n";}
							$lin .= $arra[$i];
							} // fin del for
	$lin .="\r\n";
	return $lin;
}
//******************************************

function procesa_tipo($xx) {

switch ($xx) {
	case "A"  : $lin = "Interlocutorio";break;
	case "S"  : $lin = "Sentencia";break;
	case "P"  : $lin = "Plenario";break;
	case "CP" : $lin = "Corte en Pleno";break;
	} // fin del switch
return $lin;
}

// ****************************************

function procesa_fallo() {
global $Pf; echo "Pf: ".$Pf."<br>";
$punt = $Pf;
global $FALLO; echo "FALLO".$FALLO; //exit;
//global $ORIGEN;
$s   = "\r\n";

$fallo			=	$FALLO->Fields("fallo") .$s;
//$tribunal		=	$ORIGEN->Fields("nombre") .$s;
$sala			=	$FALLO->Fields("sala") .$s;
$circunscripcion=	$FALLO->Fields("circunscripcion") .$s;
$provincia		=	"MENDOZA" .$s;
$tipo			=	procesa_tipo($FALLO->Fields("tipo")) .$s;
$expediente		=	$FALLO->Fields("expediente") .$s;
$actor			=	strtoupper($FALLO->Fields("actor")) .$s;
$demandado		=	strtoupper($FALLO->Fields("demandado")) .$s;
$sobre			=	strtoupper($FALLO->Fields("objeto")) .$s;
$ubicacion		=	$FALLO->Fields("libro") ."-" .$FALLO->Fields("fojas") .$s;
$fecha			=	$FALLO->Fields("fecha") .$s;
$magistrados	=	strtoupper($FALLO->Fields("magistrados")) .$s;
//$disidentes		=	strtoupper($FALLO->Fields("disidentes")) .$s;
//$referencias	=	$FALLO->Fields("referencias") .$s;
//$sumarios		=	procesa_num_sumario($FALLO->Fields("relacionados"));
echo "Entro<br>"; exit;

$es = fputs($punt,"#NUMERO_FALLO:\r\n");
	$es = fputs($punt,$fallo);
	echo "es: ".$es; exit;
//$es = fputs($punt,"#TRIBUNAL:\r\n");
//	$es = fputs($punt,$tribunal);
	
$es = fputs($punt,"#CIRCUNSCRIPCION:\r\n");
	$es = fputs($punt,$circunscripcion);

if ($FALLO->Fields("sala")) {
			$es = fputs($punt,"#SALA:\r\n");
			$es = fputs($punt,$sala);
			}

$es = fputs($punt,"#PROVINCIA:\r\n");
	$es = fputs($punt,$provincia);

$es = fputs($punt,"#FECHA:\r\n");
	$es = fputs($punt,$fecha);
			
/*$es = fputs($punt,"#TIPO_FALLO:\r\n");
	$es = fputs($punt,$tipo);
	
$es = fputs($punt,"#UBICACION:\r\n");
	$es = fputs($punt,$ubicacion);
	*/
$es = fputs($punt,"#MAGISTRADOS:\r\n");
	$es = fputs($punt,$magistrados);
/*
if ($FALLO->Fields("disidentes")) {
						$es = fputs($punt,"#DISIDENTES:\r\n");
						$es = fputs($punt,$disidentes);
						}
*/	
$es = fputs($punt,"#EXPEDIENTE:\r\n");
	$es = fputs($punt,$expediente);
	
$es = fputs($punt,"#ACTOR:\r\n");
	$es = fputs($punt,$actor);

if ($FALLO->Fields("demandado")) {
					$es = fputs($punt,"#DEMANDADO:\r\n");
					$es = fputs($punt,$demandado);
					}

$es = fputs($punt,"#SOBRE:\r\n");
	$es = fputs($punt,$sobre);
exit;
/*if ($FALLO->Fields("referencias")) {
					$es = fputs($punt,"#REFERENCIAS:\r\n");
					$es = fputs($punt,$referencias);
					}

$es = fputs($punt,"#SUMARIOS_RELACIONADOS:\r\n");
	$es = fputs($punt,$sumarios);
*/
	
} // fin procesafallo;


// ........................ INICIO DEL PROGRAMA ...........................

//*** CAMARA ***/	
if ($tabla == "cam") {
	$bb = borrar(1);
	$sum = "cc_sumarios";
	$fal = "cc_fallos";
	$ref = "cc_referencias"; 
	$ext = "ca";

		$Ff = "/dat/www/documental/jurisprudencia/descarga/archivos/" .$id ."_" .$ext ."fal.txt";
		$Ss = "/dat/www/documental/jurisprudencia/descarga/archivos/" .$id ."_" .$ext ."sum.txt";
		$Rr = "/dat/www/documental/jurisprudencia/descarga/archivos/" .$id ."_" .$ext ."ref.txt";
	} 
//*** Fin Cámara ***//

//*** CORTE ***//
if ($tabla == "cor") {
	//$bb = borrar(2);
	$sum = "sc_sumarios";
	$fal = "sc_fallos";
	//$ref = "sc_referencias";
	$ext = "co";
		$Ff = "/dat/www/jurisprudencia/interno/saij/archivos/" .$id ."_" .$ext ."fal.txt";
		$Ss = "/dat/www/jurisprudencia/interno/saij/archivos/" .$id ."_" .$ext ."sum.txt";
		//$Rr = "/dat/www/jurisprudencia/interon/saij/archivos/" .$id ."_" .$ext ."ref.txt";
	} 
	echo "Ff: ".$Ff."<br>"; // exit;
//*** Fin Corte ***//
$Pf = fopen($Ff,"w");
//echo $Pf; exit;
//$Ps = fopen($Ss,"w");
//$Pr = fopen($Rr,"w");

	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$sql = "SELECT * FROM sc_fallos WHERE sc_fallos.id > 11204";
	$res = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
	$FALLO = $res;
	$can = $res->RecordCount();
	if($can > 0){
		while (!$res->EOF){
			$a = procesa_fallo();
		
			exit;
			$result->MoveNext();			
		}//while
	}//($can>0)
	
/*
   $FALLO=$jurisprudencia->Execute("SELECT * FROM $fal") or DIE($jurisprudencia->ErrorMsg());
   $FALLO_numRows=0;
   $FALLO__totalRows=$FALLO->RecordCount();
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $FALLO_numRows = $FALLO_numRows + $Repeat1__numRows;
		while (($Repeat1__numRows-- != 0) && (!$FALLO->EOF)) {
			$trib = $FALLO->Fields("instancia");
			$circ = $FALLO->Fields("circunscripcion");
			$ORIGEN=$jurisprudencia->Execute("SELECT * FROM juris_origen where tribunal='$trib' and circunscripcion='$circ'") or DIE($jurisprudencia->ErrorMsg());
			$a = procesa_fallo();
			$Repeat1__index++;
			$FALLO->MoveNext();
			}
*/


// ********** PROCESA SUMARIOS ********

   $SUMARIO=$jurisprudencia->Execute("SELECT * FROM $sum") or DIE($jurisprudencia->ErrorMsg());
   $SUMARIO_numRows=0;
   $SUMARIO__totalRows=$SUMARIO->RecordCount();
   $Repeat1__numRows = -1;
   $Repeat1__index= 0;
   $SUMARIO_numRows = $SUMARIO_numRows + $Repeat1__numRows;
  		while (($Repeat1__numRows-- != 0) && (!$SUMARIO->EOF)) {
				$a = procesa_sumario();
				$Repeat1__index++;
				$SUMARIO->MoveNext();
				}

// ********** PROCESA REFERENCIAS NORMATIVAS ********

		$REFERENCIAS=$jurisprudencia->Execute("SELECT * FROM $ref") or DIE($jurisprudencia->ErrorMsg());
		$REFERENCIAS_numRows=0;
		$REFERENCIAS__totalRows=$REFERENCIAS->RecordCount();
		$Repeat2__numRows = -1;
		$Repeat2__index= 0;
		$REFERENCIAS_numRows = $REFERENCIAS_numRows + $Repeat2__numRows;
  		while (($Repeat2__numRows-- != 0) && (!$REFERENCIAS->EOF)) {
			$a = procesa_referencias();
			$Repeat2__index++;
			$REFERENCIAS->MoveNext();
			}

// ********** FIN REFERENCIAS NORMATIVAS ********




	$SUMARIO->Close();
	$FALLO->Close();
	$ORIGEN->Close();
	$REFERENCIAS->Close();

header("location:ingreso.php?estado=yes&clave=$clave&usuario=$usuario&Vid=$id");
?>