<?php error_reporting(E_ALL);
//header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
//include("basicas.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
echo "ARREGLAR tabla bib_acordadas pasando los arreglos a bib_acordadas_copy<br>&nbsp;<br>";

$sql = "SELECT MAX(alta) as mayor FROM bib_acordadas_copy ";



$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); 
echo "sql: ".$sql."<br>";
echo "can: ".$can."<br>&nbsp;<br>&nbsp;<br>&nbsp;<hr>&nbsp;<br>&nbsp;<br>";
$mayor = $res->fields['mayor'];

//exit;


$sql = "SELECT * FROM bib_acordadas ";
//$sql.= "WHERE numero LIKE '%rp%' ";
$sql.= "WHERE fe_carga > '".$mayor."' ";
//$sql.= "AND modi > '".$mayor."' ";
//$sql.= "AND id_acordada < 10 ";
$sql.= "ORDER BY id_acordada ASC ";


$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
$can = $res->RecordCount(); 
echo "sql: ".$sql."<br>";
echo "can: ".$can."<br>&nbsp;<br>&nbsp;<br>&nbsp;<hr>&nbsp;<br>&nbsp;<br>";
exit;
if($can<1){exit; }

$bis=0; $ac=0; $civ=0; $fis=0; $pre=0; $def=0; $pen=0; $fam=0;
while(!$res->EOF){
	$id = $res->fields['id_acordada'];
	$fecha = $res->fields['fe_publica'];
	$tema = trim($res->fields['tema']);
	//define('CHARSET', 'UTF-8');
///define('REPLACE_FLAGS', ENT_COMPAT | ENT_XHTML);
	//$tema =  htmlspecialchars($tema, REPLACE_FLAGS, CHARSET);
	$tema = addslashes($tema); //exit;
	$numero = trim($res->fields['numero']);
	$fe_carga = trim($res->fields['fe_carga']);	
	//echo "id: ".$id." <br>N&deg;: ".$numero." | Fecha: ".$fecha." | Tema: ".$tema." | Fecha carga: ".$fe_carga."<br>&nbsp;<hr>&nbsp;<br>"; //exit;
	
	
	$subnum=""; $tipo=""; $n=0; 
	$pos = strpos($numero," ");
	if($pos !== false){
		$N = explode(" ",$numero);
		switch (strtoupper(trim($N[1]))){
			case "BIS": $subnum = "bis"; $tipo="ACO"; $n=$N[0]; $bis++; $ac++; 
				break;
			
			case "UG": $tipo="GCI"; $n=$N[0]; $civ++;
				break;
			
			case "RF": $tipo="MPF"; $n=$N[0]; $fis++;
				break;
			
			case "RP": $tipo="RES"; $n=$N[0]; $pre++;
				break;
			
			case "RD": $tipo="MPD"; $n=$N[0]; $def++;
				break;
			
			case "GP": $tipo="GPE"; $n=$N[0]; $pen++;
				break;
			
			case "GF": $tipo="GFA"; $n=$N[0]; $fam++;
				break;
		//	case "RP": $ti = "Resoluci&oacute;n de Presidencia: "; break;
//			case "UG": $ti = "Gesti&oacute;n y Control Civil: "; break;
//			case "GP": $ti = "Gesti&oacute;n y Control Penal: "; break;
//			case "RD": $ti = "Ministerio Público de la Defensa: "; break;
//			case "RF": $ti = "Ministerio Público Fiscal: "; break;
		//	case "": $ti = "Acordada"; break;
		//	default: $ti = "Acordada"; break;
		}//switch	
		//echo '<span style="color:red;">	'.$subnum.'</span>';		
	}else{//($pos !== false)
		$n = $numero; $tipo = "ACO"; $ac++;
	}//($pos !== false)
	$alta = date('YmdHis');
	
	$query = "INSERT INTO bib_acordadas_copy (tipo, fecha, numero, ";
	if($subnum!=""){$query.= "subnum, "; }
	$query.= "tema, alta) ";
	$query.= "VALUES ('$tipo', '$fecha', '$n', ";
	if($subnum!=""){$query.= "'$subnum', "; }
	$query.= "'$tema', '$alta')";	//echo "\n".$query."\n"; exit;
//	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); 
	if($registros==1){
		$sq = "UPDATE bib_acordadas SET modi = '$alta' ";
		$sq.= "WHERE id_acordada = '$id' ";
		$re = $db->Execute($sq) or die("Error en consulta: $sq. " . $db->ErrorMsg());
	}
	
	//echo $query."<br>&nbsp;<hr>&nbsp;<br>";
	
	//echo "id: ".$id." <br>N&deg;: ".$numero." | Fecha: ".$fecha." | Tema: ".$tema." | Fecha carga: ".$fe_carga."<br>&nbsp;";
	//echo '<span style="color:red;">Tipo: '.$tipo." | N&deg;: ".$n." | subnum: ".$subnum.'</span>';
	//echo '<br>&nbsp;<hr>&nbsp;<br>';
	$res->MoveNext();
}//while
	/*echo "ACO: $ac <br>";
	echo "BIS: $bis<br>"; 
	echo "CIV: $civ<br>"; 
	echo "MPF: $fis<br>"; 
	echo "RES: $pre<BR>";
	echo "MPD: $def<br>";
	echo "PENAL: $pen<br>";
	echo "FLIA: $fam<br>";*/
	echo "fin";
	
?>




<?php
/*if($funcion=="buscar"){
	$acordadas = "";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$sql = "SELECT * FROM bib_acordadas WHERE id_acordada > 0 ";
	if(isset($id) AND $id < 0){$sql = "SELECT * FROM bib_acordadas WHERE id_acordada LIKE '".$id."' "; }
	if(isset($tipo) AND $tipo=="ACO"){$sql.= "AND (numero > 0 OR numero LIKE '%bis') "; }
	if(isset($tipo) AND $tipo=="RES"){$sql.= "AND numero LIKE '%rp' "; }
	if(isset($tipo) AND $tipo=="GCI"){$sql.= "AND numero LIKE '%ug' "; }
	if(isset($tipo) AND $tipo=="GPE"){$sql.= "AND numero LIKE '%gp' "; }
	if(isset($tipo) AND $tipo=="MPD"){$sql.= "AND numero LIKE '%rd' "; }
	if(isset($tipo) AND $tipo=="MPF"){$sql.= "AND numero LIKE '%rf' "; }
	if(isset($numero) AND $numero!=""){$sql.= "AND numero LIKE '".$numero."%' "; } //echo $sql;
	$sql.= "ORDER BY numero DESC ";
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; //exit;
	
	if($can > 0){
			$acordadas = armaAcordada($db,$res,$can,$accion);
			echo $acordadas; exit;
			//$acordada.= $acor."<br><hr>";
			
	}
	//$db->Close;
	//echo $can."@@".bien($acordada);
}




function armaAcordada($db,$re,$ca,$accion){
	$sale = "Coincidencias: ".$ca;
	while(!$re->EOF){
		$id = $re->fields['id_acordada'];
		$num = trim($re->fields['numero']);
		$sub = trim($re->fields['subnum']);
		$tip = trim($re->fields['tipo']);
		$fec = date('d/m/Y',strtotime($re->fields['fe_publica']));
		$tem = $re->fields['tema'];	
	
		if($accion=="consulta"){
			$sale.= '<div>';
			$pos  = strpos($num," ");
			if($pos !== false){
				$N = explode(" ",$num);				
				$sale.= '<div class="renglon">';
				switch (strtoupper(trim($N[1]))){
					case "RP": $ti = "Resoluci&oacute;n de Presidencia: "; break;
					case "UG": $ti = "Gesti&oacute;n y Control Civil: "; break;
					case "GP": $ti = "Gesti&oacute;n y Control Penal: "; break;
					case "RD": $ti = "Ministerio Público de la Defensa: "; break;
					case "RF": $ti = "Ministerio Público Fiscal: "; break;
				//	case "": $ti = "Acordada"; break;
				//	default: $ti = "Acordada"; break;
				}				
				$sale.= $ti." ".$N[0];
				$sale.= '</div>';			
			}else{
				$sale.= '<div class="renglon">';
				$sale.= '<span class="eti">Acordada: '.$num.'</span>';
				$sale.= '</div>';	 
			}
				
			$sale.='</div>';		
		}//$accion=="consulta"	
		$sale.= '<div class="renglon"><span class="eti">Fecha: </span>'.$fec.'</div>';
		$sale.= '<div class="renglon"><span class="eti">Tema: </span><br>'.$tem.'</div>';
		$sale.= '<div class="renglon">link</div><hr>';
		$re->MoveNext();
	}
	return $sale;
}*/
?>