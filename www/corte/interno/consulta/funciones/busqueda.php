<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//${$clave} = $valor;
	//echo $clave." = ".$valor."\n";
}
?>
<?php
if($funcion=="armaSql"){
	//voces;texto;materia;numero;caratula;cota;fecha;libro;fojas;preopinante;
	//Datos para la tabla cor_sumarios
	//Voces
	$sqlVoces=consulta($voces,'voces','cor_sumarios');
	//Texto
	$sqlTexto=consulta($texto,'texto','cor_sumarios');	
	//Materia
	if($materia!="0"){		
		$sqlMateria = " AND cor_sumarios.materia LIKE '%".$materia."%'";		
		//echo $sqlMateria; exit;
	}else{$sqlMateria="";}	
	
	$sqlSum = $sqlVoces.$sqlTexto.$sqlMateria;
	
	//Datos para la tabla cor_fallos
	//Número
	//$sqlNumero = consulta($numero,'expediente','cor_fallos');	
	if($numero!=""){$sqlNumero = " AND cor_fallos.expediente LIKE '".$numero."'";}
	else{$sqlNumero="";}
	//Caratula - solamente en el campo actor los otros no se usan
	$sqlCaratula = consulta($caratula,'actor','cor_fallos');	
	//Fecha, tambien toma la cota temporal
	if($cota!="0"){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];
		$sqlFecha = " AND cor_fallos.fecha ".$cota." '".$fecha."'";
	}else{$sqlFecha = "";}	
	//Libro
	$sqlLibro = consulta($libro,'libro','cor_fallos');
	//Fojas
	$sqlFojas = consulta($fojas,'fojas','cor_fallos');
	//Preopinante
	if($preopinante!=""){$sqlPreopinante = " AND cor_fallos.magistrados LIKE '".$preopinante."%'";}
	else{$sqlPreopinante="";}
	
	$sqlFal = $sqlNumero.$sqlCaratula.$sqlFecha.$sqlLibro.$sqlFojas.$sqlPreopinante;
	
	//Queda abierta la futura consulta de referencias normativas
	$sqlRef = "";
	
	/*if($sqlSum!="" AND $sqlFal!=""){
		$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
		$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
		$sql.= $sqlFal.$sqlSum;
	}else{//($sqlSum!="" AND $sqlFal!="")
		if($sqlSum!="" AND $sqlFal==""){
			$sql = "SELECT * FROM cor_sumarios WHERE sumario > 0 ";
			$sql.= $sqlSum;
		}else{//($sqlSum!="" AND $sqlFal=="")
			if($sqlSum=="" AND $sqlFal!=""){
				$sql = "SELECT * FROM cor_fallos WHERE id > 0 ";
				$sql.= $sqlFal;
			}//($sqlSum=="" AND $sqlFal!="")
		}//($sqlSum!="" AND $sqlFal=="")
	}//($sqlSum!="" AND $sqlFal!="")
	*/
	$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo";
	$sql.= $sqlFal.$sqlSum." ";
	$sql.= "ORDER BY cor_fallos.fecha ";
	echo $sql;
}

function consulta($cadena,$campo,$tabla){//campo de consulta
	if($cadena!=""){		
		$ca = explode(" ",$cadena);
		$long = count($ca);
		for($i=0;$long>$i;++$i){
			//echo $i." - ".$vo[$i]."   ";    		
			$sql .= " AND ".$tabla.".".$campo." LIKE '%".$ca[$i]."%'";
		}//for		
	}else{$sql="";}	
	return $sql;
}

/*
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM materias";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		while (!$result->EOF){
			$id_materia = $result->fields['id_materia'];	
			$materia = $result->fields['materia'];
			$mat = strtoupper($materia);
			$cuerpo.= "<option value='".$mat."'>".$mat."</option>";
			//$cuerpo.= '<option value="'.$mat.'>"'.$mat.'</option>';				
			//'<option value="'..'">'..''
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="materia" id="materia" class="">';
	$cuerpo = "<option value='0'>&nbsp;</option>".$cuerpo;
	$fin = '</select>';
	//echo $cuerpo;exit;
	echo $inicio.$cuerpo.$fin;
}

function formaSum($sumario,$materia,$thesauro,$voces,$texto){
	$materia = "<span>Materia: ".$materia."</span>";
	$voces = "<p class='block'>".$voces."</p><br>";
	$texto = "<p class='block'>".$texto."</p><br>";
	$sumario = $materia.$voces.$texto;
	echo $sumario;
}
?>
<?php
/*
<select name="dd">
  <option value="dd">dd</option>
</select>
*/
?>