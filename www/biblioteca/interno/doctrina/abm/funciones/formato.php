<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
function armaObra($mfn,$inv,$tit,$aut,$edi,$aa,$tom,$rev,$ubi,$tem,$obss,$pags,$edicion,$isbn,$ori,$val,$est,$dup){

	$cuadro="";
	
	$o= '<div class="obra">'; 
//nº revista
	if($rev!=""){$o.='<div class="renglon"><label>N&deg; Revista: </label>'.$rev.'</div>'; } 
//titulo	
	if($tit!=""){$o.='<div class="renglon"><span class="titulo">'.strtoupper($tit).'</span></div>'; }
//tema
	if($tem!=""){$o.='<div class="renglon"><label>Tema: </label>'.$tem.'</div>'; }
//autor
	if($aut!=""){$o.='<div class="renglon"><label>Autor: </label>'.$aut.'</div>'; }
//editorial 
	if($edi!=""){$o.='<div class="renglon"><label>Editorial: </label>'.$edi.'</div>'; }
//edicion 
	if($edicion!="" AND $edicion!="0"){$o.='<div class="renglon"><label>Edici&oacute;n: </label>'.$edicion.'</div>'; }
//isbn
	if($isbn!=""){$o.='<div class="renglon"><label>Isbn: </label>'.$isbn.'</div>'; }
//observaciones
	if($obss!=""){$o.='<div class="renglon"><label>Observaciones: </label>'.$obss.'</div>'; }
//duplicados
	if($dup!=""){$o.='<div class="renglon"><label>Duplicados: </label><br>'.$dup.'</div>'; }


//año	
	$cuadro='<div class="cuadro"><label>A&ntilde;o: </label>'.$aa.'&nbsp;&nbsp;<label class="separa">|</label>&nbsp;&nbsp;';
//tomo
	if($tom!=""){$cuadro.='<label>Tomo: </label>'.$tom.'&nbsp;&nbsp;<label class="separa">|</label>&nbsp;&nbsp;'; }
//ubicación	
	if($ubi=="R" OR $ubi=="r"){$ubi = "Sala de Lectura"; }
	$cuadro.='<label>Ubicaci&oacute;n: </label>'.$ubi.'&nbsp;&nbsp;<label class="separa">|</label>&nbsp;&nbsp;';	
//nº revista
	//if($rev!=""){$cuadro.='<label>N&deg; Revista: </label>'.$rev.'&nbsp;&nbsp;<label class="separa">|</label>&nbsp;&nbsp;'; }
//páginas
	if($pags>0){$cuadro.='<label>P&aacute;gs: </label>'.$pags.'&nbsp;&nbsp;<label class="separa">|</label>&nbsp;&nbsp;'; }
	$cuadro.='<label>Inv.: </label>'.$inv.'&nbsp;&nbsp;</div>';
	
//estado	
	switch($est){
		case "d": $est='<label class="disponible">Disponible</label>'; break;
		case "p": $est='<label class="prestado">Prestado</label>'; break;
		default: $est='<label class="nose">¿****?</label>'; break;
	}
	
	
	$o.= $cuadro.'<div class="estado">'.$est.'</div>';
		$o.= '</div>';
	
	return $o;	


}

function armaDuplicado($inv,$ubi,$aa,$est){
//inventario	
	$dup.= '<label>Inv.: </label>'.$inv.'&nbsp;&nbsp<label class="separa">&shy;</label>&nbsp;&nbsp';
//ubicacion
	if($ubi=="R" OR $ubi=="r"){$ubi = "Sala de Lectura"; }
	$dup.='<label>Ubicaci&oacute;n: </label>'.$ubi.'&nbsp;&nbsp;<label class="separa">&shy;</label>&nbsp;&nbsp;'; 
//año	
	if($aa > 0){$dup.='<label>A&ntilde;o: </label>'.$aa.'&nbsp;&nbsp;<label class="separa">&shy;</label>&nbsp;&nbsp;'; }
//estado	
	switch($est){
		case "d": $dup.='<label class="disponible">Disponible</label>'; break;
		case "p": $dup.='<label class="prestado">Prestado</label>'; break;
		default: $dup.='<label class="nose">¿****?</label>'; break;
	}
	
	$dup.='<br>';
	return $dup;
	
}


function armaTemario($db,$res,$can,$conLink){echo $conLink; //exit;

	$losT = ""; $i=0; $link = "";
	while(!$res->EOF){	
		$i++;
		$id = $res->fields['id_tema'];
		$inv = $res->fields['inventario'];
		$tit = $res->fields['titulo']; 
		$aut = $res->fields['autor'];
		$tem = $res->fields['tema'];						
		$pag = $res->fields['pagina'];
		$losT.='<div class="renglonoscuro">Tema: '.$i.' de '.$can.'</div>';
		if($tit!=""){$losT.= '<div class="renglon">'.strtoupper($tit).'</div>'; }
		if($tem!=""){$losT.='<div class="renglon"><label>Tema: </label>'.$tem.'</div>'; }
		if($aut==""){$aut="No Consignado"; } 
		if($aut!="" ){$losT.='<div class="renglon"><label>Autor: </label>'.$aut.'&nbsp;&nbsp;<label class="separa">&shy;</label>&nbsp;&nbsp;<label>P&aacute;g.: '.$pag.'</div>'; }
		if(isset($conLink) AND $conLink!=""){	
			switch($conLink){
				case "m": $link= '<a href="#" onclick="editaT(\''.$id.'\'); return false; ">Modificar</a>&nbsp;&nbsp;&nbsp;&nbsp;'; break;
				case "e": $link= '<a href="#" onclick="eliminaT(\''.$id.'\'); return false; ">Eliminar</a>&nbsp;&nbsp;&nbsp;&nbsp;'; break;
			}
			$losT.= '<div class="renglon"><div class="enlace">'.$link.'</div></div>';		
		}//(isset($conlink) AND $conlink!="")
		
		$res->MoveNext();
	}//(!$result3->EOF)		
	return $losT;			
}
?>