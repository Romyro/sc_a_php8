<?php error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>

<?php 

if($funcion=="buscaCli"){//idC,ape,nom,tip,dni,tra,loc,dop,dol,accion
	$salida="";
	$sql = "SELECT * FROM rua_clientes ";
	$sql.= "WHERE id_cliente > 0 ";
	if(isset($idC) AND $idC > 0){$sql.= "AND id_cliente LIKE '".$idC. "' ";}
	if(isset($ape) AND $ape != ""){$sql.= "AND apellido LIKE '".$ape. "%' ";}
	if(isset($nom) AND $nom != ""){$sql.= "AND nombre LIKE '%".$nom. "%' ";}
	//if(isset($tip) AND $tip != ""){$sql.= "AND tip LIKE '".$tipe. " ";}
	if(isset($dni) AND $dni != ""){$sql.= "AND dni LIKE '".$dni. "' ";}
	if(isset($tra) AND $tra != ""){$sql.= "AND trabajo LIKE '%".$tra. "%' ";}
	if(isset($loc) AND $loc != ""){$sql.= "AND localidad LIKE '%".$loc. "%' ";}
	if(isset($dop) AND $dop != ""){$sql.= "AND dom_part LIKE '%".$dop. "%' ";}
	if(isset($dol) AND $dol != ""){$sql.= "AND dom_lab LIKE '%".$dol. "%' ";} 
	
	$sql.= "ORDER BY apellido, nombre "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can;
	$salida = muestraCli($db,$res,$can,$accion);
	
	echo $salida;
}


function muestraCli($db,$re,$ca,$acc){
	$sale = ""; 
	$v="";//vacio
	
	if($ca==0 AND $acc="listaCli"){
	//	$sale = "<div>ENcontrados: ".$ca."</div>";
	//	$sale.= "<div class='lista'>";
		$sale.= "<a onclick='"; 
		$sale.= "SabmC(\"altaCli\")'>Agregar usuario</a>";
	//	$sale.= "</div>";	
					
		return $sale;	
	}
	
	
	
	
	while(!$re->EOF){				
		$id= $re->fields['id_cliente'];
		$ap = $re->fields['apellido']; 
		$no = $re->fields['nombre']; 
		$ti = $re->fields['tipo'];
		$dn = $re->fields['dni'];
		$origen = $re->fields['nacionalidad'];
		$na = $re->fields['nace']; if($na!=""){$na = date("d/m/Y",strtotime($na));}
		$tr = $re->fields['trabajo'];
		$dp = $re->fields['dom_part'];
		$lo = $re->fields['localidad'];
		$tp = $re->fields['tel_part'];
		$cp = $re->fields['cel_part'];
		$ma = $re->fields['mail'];
		$dl = $re->fields['dom_lab'];
		$tl = $re->fields['tel_lab'];
		$ob = $re->fields['observaciones'];
		
		if($acc=="editaCli"){
			if(trim($ti)==""){$ti="Otr"; }
			$sale = $id."@@".$ap."@@".$no."@@".$ti."@@".$dn."@@".$origen."@@".$na."@@".$dp."@@".$lo."@@".$tp."@@".$cp."@@".$ma."@@".$tr."@@".$dl."@@".$tl."@@".$ob;
		}
		
		if($acc=="listaCli"){		//(idC,ape,nom,tip,dni,tra,loc,dop,dol,accion)	
			$sale.="<div class='lista'>";
			$sale.="<a onclick='"; 
			$sale.= "buscaCli(\"".$id."\",\"".$ap."\",\"".$no."\",\"".$ti."\",\"".$dn."\",\"".$v."\",\"".$v."\",\"".$v."\",\"".$v."\",\"veCli\"";
			//,\"".$ap"\",\"".$no."\",\"".$ti."\",\"".$dn."\",\"".$tr."\",\"".$lo."\",\"".$do."\",\"".$do."\",\"".$acc."\")";
			$sale.=")'>".trim($ap).", ".trim($no);
			$sale.="</a>";
			$sale.="</div>";	
		}//($acc="listaCli")
		
		if($acc=="veCli"){
			$sale = "<div class='renglon'>".$ap.", ".$no."</div>"; //echo $sale."Si"; exit;
			$sale.= "<div class='renglon'>";
			if($dn!=""){
				if($ti!=""){$sale.=$ti." "; }
				else{$sale.="<span style='etiqueta'>Doc: </span>"; }
				$sale.= $dn." ";
			}
			if($na!=""){$sale.="<span style='etiqueta'>Fecha de Nacimiento: </span>".$na." ";}
			$sale.="</div>";
			
			$sale.= "<div class='renglon'><span style='etiqueta'>Domicilio: </span>".$dp." ";
			if($lo!=""){$sale.= "<span style='etiqueta'>Localidad: </span>".$lo." "; }
			$sale.= "</div>";
			
			$sale.= "<div class='renglon'><span style='etiqueta'>Tel&eacute;fono </span>";
			if($cp!=""){$sale.="<div class='renglon'><span style='etiqueta'>Celular: </span>".$cp." ";}
			if($tp!=""){$sale.="<div class='renglon'><span style='etiqueta'>Fijo: </span>".$tp." ";}
			$sale.="</div>";
			
			if($ma!=""){$sale.="<div class='renglon'><span style='etiqueta'>Email: </span>".$ma."</div>";}
			$sale.="<div class='renglon'>DATOS LABORALES</div>";
			if($tr!=""){$sale.="<div class='renglon'><span style='etiqueta'>Trabaja en: </span>".$tr."</div>"; }
			$sale.="<div class='renglon'>";
			if($dl!=""){$sale.="<span style='etiqueta'>Domiclio Laboral: </span>".$dl." "; }
			if($tl!=""){$sale.="<span style='etiqueta'>Tel. Laboral: </span>".$tl." "; }
			$sale.="</div>";
			if($ob!=""){$sale.="<div class='renglon'><span style='etiqueta'>Observaciones: </span><br>".$ob."</div>"; }
			//echo $sale; exit;
			
		}//($acc=="veCli")
		
		
		if($acc=="listaCliPre"){
		//	$sale.="<div class='lista'>";
			$sale.="<a onclick='"; 
			$sale.= "eligeCli(\"".$id."\",\"".$ap."\",\"".$no."\",\"".$ti."\",\"".$dn."\")";
			$sale.="'>".trim($ap).", ".trim($no);
			$sale.="</a>";
		//	$sale.="</div>";	
		}//($acc=="listaCliPre")
		
		
		$re->MoveNext();
	}//while(!$re->EOF){
	
	if($acc=="listaCli"){$sale = "<div>Encontrados ".$ca."</div>".$sale;}
	
	if($acc=="veCli"){
		$menu = "<ul class='menuh'><li><a onclick='"; 
		$menu.= "buscaCli(\"".$id."\",\"".$ap."\",\"".$no."\",\"".$ti."\",\"".$dn."\",\"".$v."\",\"".$v."\",\"".$v."\",\"".$v."\",\"editaCli\"";
		$menu.=")'>Modificar</a></li></ul>";
		$sale = $sale.$menu;
	}
	
	
	return $sale;
	
}

?>