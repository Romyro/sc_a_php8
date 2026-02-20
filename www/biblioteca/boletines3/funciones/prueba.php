<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$intervalo = 35;
$hoy = date("Y-m-d"); 
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
$sql = "SELECT MIN(fecha) as fecha ";
$sql.= "FROM bol_doctrina WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY)"; 
//echo $sql; exit;

$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	

$diaD = $res->fields['fecha'];	 //echo "diaD ".$diaD; exit;

$sql = "SELECT MIN(fecha) as fecha ";
$sql.= "FROM bol_fallo WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY)"; 
$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
$diaF = $res->fields['fecha'];	

echo $diaD." ".$diaF; exit;


$query = "(SELECT DISTINCT fecha FROM bol_doctrina ";	
//$query.= "WHERE fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY))"; 
$query.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
$query.= "UNION ";
$query.= "(SELECT DISTINCT fecha FROM bol_fallo ";	
//$query.= "WHERE fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY)) "; 
$query.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY)) "; 
$query.= "ORDER BY fecha DESC "; //	echo $query; exit;	
$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());	
$antes = "";
if($result->RecordCount()>0){
	while(!$result->EOF){
		$dia = $result->fields['fecha'];	
		$ddd = date('Ymd', strtotime($dia));	
		$fecha = date('d/m/Y', strtotime($dia));				
		$antes.= "<li class='submenu'><a href='#' onclick='javascript:verDiario(".$ddd.")'>".$fecha."</a></li>";			
		$result->MoveNext();
	}//end while (!$result->EOF)
	$result->MoveFirst();
	$primero = $result->fields['fecha'];	
	$primero = date('Ymd', strtotime($primero));					
}
	
echo $antes."@@".$primero;


exit;
?>

<?php

$texto = "{\rtf1\ansi\deff0{\fonttbl{\f0 Times New Roman;}}\deflang2058\widowctrl {\header\pard\qr\plain\f0{\noproof\i La dame} p.\chpgn\par}\lang1036\fs36 {\pard\qc\f1\fs60\b\i La dame\par} {\pard\sb300\li900 Toc toc Il a ferm\'e9 la porte\line Les lys du jardin sont fl\'e9tris\line Quel est donc ce mort  emporte \par} {\pard\sb300\li900 Tu viens de toquer \'e0 sa porte\line  Et trotte trotte\line Trotte la petite souris \par} {\pard\sb900\li900\scaps\fs44 \endash  Guillaume Apollinaire, {\i Alcools}\par} \page\lang1033\fs32  {\pard\b\ul\fs40 Vocabulary\par} {\pard\li300\fi-150{\noproof\b toc }{\i(n.m.)} \endash  tap; knock\par} {\pard\li300\fi-150{\noproof\b lys }{\i(n.m.)} \endash  lily\par} {\pard\li300\fi-150{\noproof\b fl\'e9trir } {\i(v.itr.)} \endash  to wilt; for a flower or beauty to fade;  for a plant to wither\par} {\pard\li300\fi-150{\noproof\b mort } {\i(adj., here used as a masc. noun)} \endash  dead\par} {\pard\li300\fi-150{\noproof\b emporter }  {\i(v.tr.)} \endash  to take a person or thing [somewhere];  to take\~[out/away/etc.] or carry\~[away] a thing\par}  {\pard\li300\fi-150{\noproof\b toquer } {\i(v.itr.)} \endash  to tap; to knock\par} {\pard\li300\fi-150{\noproof\b trotter } {\i(v.itr.)} \endash  to trot; to scurry\par} {\pard\li300\fi-150{\noproof\b souris }{\i(n.f.)} \endash  mouse\par} {\pard\sb200\b\ul\fs40 Free Translation\par} {\pard Click click He closed the door / Garden lilies faded / Which body is today // You just tapped on the door / And tip toe / Taps the little mouse \line  \_Translation Sean M. Burke, 2001  \par} }";
  
?>
<?php
$allow = '<p><ul><li><b><strong>';

$str = '<p style="text-align:center">Paragraph</p><strong>Bold</strong><br/><span style="color:red">Red</span><h1>Header</h1>';
echo '<textarea id="dos">'.$str.'</textarea><br>';
$result = strip_tags($str,$allow);
$result = clean_inside_tags($result,$allow);

echo '<textarea id="uno">'.$result.'</textarea>';

//Clean the inside of the tags
function clean_inside_tags($txt,$tags){
   
    preg_match_all("/<([^>]+)>/i",$tags,$allTags,PREG_PATTERN_ORDER);

    foreach ($allTags[1] as $tag){
        $txt = preg_replace("/<".$tag."[^>]*>/i","<".$tag.">",$txt);
    }

    return $txt;
}
/*<a href="<? php echo $texto; ?>" title="fff" target="_self">prueba</a>*/
?>
