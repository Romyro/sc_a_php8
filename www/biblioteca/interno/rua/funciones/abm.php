<?php error_reporting(E_ALL);
//header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('formato.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php

if($funcion=="buscaEP"){
	//idE,inv,tit,aut,edi,aaa,pag,isb,obs,accion
	$salida = "";
	$sql = "SELECT rua_ejemplares.*, ";
	$sql.= "rua_prestamos.id_prestamo, rua_prestamos.id_usuario, rua_prestamos.fecha, ";
	$sql.= "rua_clientes.* ";
	$sql.= "FROM rua_ejemplares ";
	$sql.= "LEFT JOIN rua_prestamos ON rua_ejemplares.inventario = rua_prestamos.inventario "; 
	$sql.= "LEFT JOIN rua_clientes ON rua_prestamos.id_usuario = rua_clientes.id_cliente ";

	if(isset($inv) AND $inv>0){$sql.= "WHERE rua_ejemplares.inventario LIKE '".$inv."' "; }
	else{
		$sql.= "WHERE rua_ejemplares.inventario > 0 ";
		
		if(isset($tit) AND $tit!=""){
			$pos  = strpos($tit," ");
			if($pos !== false){
				$Tit = explode(" ",$tit);				
				for($i=0;$i<count($Tit);$i++){$sql.= "AND rua_ejemplares.titulo LIKE '%".$Tit[$i]."%' "; }				
			}else{$sql.= "AND rua_ejemplares.titulo LIKE '%".$tit."%' ";}			
		}//(isset($tit) AND $tit!="")
			
				
		if(isset($aut) AND $aut!=""){
			$pos  = strpos($aut," ");
			if($pos !== false){
				$Aut = explode(" ",$aut);				
				for($i=0;$i<count($Aut);$i++){$sql.= "AND rua_ejemplares.autor LIKE '%".$Aut[$i]."%' "; }				
			}else{$sql.= "AND rua_ejemplares.autor LIKE '%".$aut."%' "; }			
		}		
	}//(isset($inv) AND $inv>0)
	//echo $sql;// exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	//$salida = "<div class='row'><div class='c100l'><span class='etiqueta'>Coincidencias: ".$can."</span></div></div>";
	if($can>0){		
		$salida = muestraE($db,$res,$can,$accion);
	}//($can>0)
	
	
	echo $salida;
}

	


if($funcion=="buscaE"){
	//idE,inv,tit,aut,edi,aaa,pag,isb,obs,accion
	$v = "";
	$salida = "";
	
	if($accion=="info"){
		$sql = "SELECT MAX(inventario) AS maximo FROM rua_ejemplares ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){$salida =  $res->fields['maximo']; }
	 
	}else{//($accion=="info")
	
		$sql = "SELECT * FROM rua_ejemplares ";
		if(isset($idE) AND $idE>0){$sql.= "WHERE id_ejemplar LIKE ".$idE."' "; }
		else{
			if(isset($inv) AND $inv>0){$sql.= "WHERE inventario LIKE '".$inv."' "; }
			else{$sql.= "WHERE id_ejemplar > 0 "; }
			if(isset($tit) AND $tit!=""){$sql.= "AND titulo LIKE '%".$tit."%' "; }
			if(isset($edi) AND $edi!=""){$sql.= "AND editorial LIKE '%".$edi."%' "; }
			if(isset($aaa) AND $aaa!=""){$sql.= "AND aaaa LIKE '".$aaa."' "; }
			if(isset($obs) AND $obs!=""){$sql.= "AND observaciones LIKE '%".$obs."%' "; } //echo $sql; exit;			
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$can = $res->RecordCount(); //echo $can; exit;
			
			if($accion=="editaE"){	
				if($can==0){$salida = "0##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##Inventario inexistente"; }		
				if($can==1){$salida = muestraE($db,$res,$can,$accion); }
				if($can>1){$salida= "0##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##ERROR: más de un registro con el mismo número de inventario"; }
			}//($accion=="editaE")
			
			if($accion=="bajaE"){			
				if($can==1){$salida = muestraE($db,$res,$can,$accion); }
				//else{$salida = "0##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##".$v."##ERROR: más de un registro con el mismo número de inventario"; }
			}//($accion=="modificaE")		
			
			
			
				
		}//isset($idE) AND $idE>0)					
	}//($accion=="info")
	echo $salida;

}


if($funcion=="abmE"){
	//idE,inentario,titulo,autor,editorial,aaaa,paginas,isbn,obs,accion
	$salida="";
	
	if($accion=="siBorra"){
		$sql = "DELETE FROM rua_ejemplares WHERE id_ejemplar = ".$idE." "; //echo $sql; exit;	;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe= $db->Affected_Rows();	
		if($afe==1){
			$sql2 = "SELECT MAX(inventario) AS maximo FROM rua_ejemplares ";
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql." . $db->ErrorMsg());
			$salida = "Eliminaci&oacute;n exitosa@@".$res2->fields['maximo'];
		}else{$salida = "No fue posible Eliminar@@0"; }
	}//($accion=="siBorra")
	
	
	if($accion=="modificaE"){
		$modi = date('Y/m/d H:i');
		$sql = "SELECT log FROM rua_ejemplares WHERE id_ejemplar LIKE '".$idE."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$logico = $res->fields['log']."|10.20.3.41 ".$modi; 
		$sql = "UPDATE rua_ejemplares SET titulo = '$titulo',
										  autor = '$autor',
										  editorial = '$editorial',
										  aaaa = '$aaaa',
										  tomo = '$tomo',
										  paginas = '$paginas',
										  isbn = '$isbn',
										  ej_observaciones = '$observaciones', 
										  fmodifica = '$modi', 
										  log = '$logico' ";							  
	 
		$sql.= "WHERE id_ejemplar LIKE '".$idE."' ";
		$sql.= "AND inventario LIKE '".$inventario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$sql = "SELECT * FROM rua_ejemplares WHERE inventario LIKE '".$inventario."' ";		//echo $sql; exit;			
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $ca."<br>";
		$salida = muestraE($db,$res,$can,"verE"); 		
				
	}//($accion=="modificaE")
	
	
	if($accion=="altaE"){
		//Buscar máximo número de inventario 
		$sql = "SELECT MAX(inventario) AS maximo FROM rua_ejemplares ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		
		if($res->fields['maximo']>0){
			$alta=date('YmdHis'); 
			$inv =  $res->fields['maximo'] + 1;
			$sql = "INSERT INTO rua_ejemplares (inventario, titulo, autor, editorial, ej_observaciones, aaaa, tomo, paginas, isbn, ej_fealta) ";
			$sql.= "VALUES ('$inv', '$titulo', '$autor', '$editorial', '$observaciones', '$aaaa', '$tomo', '$paginas', '$isbn', '$alta') "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe= $db->Affected_Rows();	
			if($afe==1){
				$sql2 = "SELECT * FROM rua_ejemplares WHERE inventario LIKE '".$inv."' ";
				$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
				$salida = muestraE($db,$res2,"0",$accion);
				$salida.= "@@".$inv;
			}
			else{$salida = "ERROR al dar de ALTA@@0"; }
		}//($res->fields['maximo']>0)
	}//($accion=="altaE")
	
	echo $salida;

}
/*

function muestraE($db,$re,$ca,$acc){ //return $acc;
	$sale=""; $enlace="";
	
	if($acc=="paraPrestar"){
		$sale = "<div class='row'><div class='c100l'><span class='etiqueta'>Coincidencias: ".$ca."</span></div></div>";	
		$sale.= "<div class='row encabeza'>";
		$sale.= "<div class='c20l'><div class='cen'>Inventario</div></div>";
		$sale.= "<div class='c80l'><div class='izq'>Ejemplar</div></div>";
		$sale.= "</div>";
	}//($acc=="paraPrestar")
	
	
	
	while(!$re->EOF){
		$id = $re->fields['id_ejemplar']; //echo $id; exit;
		$in = $re->fields['inventario'];
		$ti = $re->fields['titulo'];
		$au = $re->fields['autor']; //echo $au; exit;
		$ed = $re->fields['editorial'];
		$ob = $re->fields['ej_observaciones'];
		$aa = $re->fields['aaaa'];
		$pa = $re->fields['paginas'];
		$is = $re->fields['isbn'];
		$to = $re->fields['tomo'];
		
		$idP = 0; $idU = 0; $fe = "";
		if(isset($re->fields['id_prestamo'])){$idP = $re->fields['id_prestamo']; }
		if(isset($re->fields['id_usuario'])){$idU = $re->fields['id_usuario']; }
		if(isset($re->fields['fecha'])){$fe = date("d/m/Y",strtotime($re->fields['fecha'])); }
		
		
		$idC = 0; $ap = ""; $no = ""; $tip = ""; $dn = "";
		if(isset($re->fields['id_cliente'])){$idC = $re->fields['id_cliente'];}		
		if(isset($re->fields['apellido'])){$ap = $re->fields['apellido']; }		
		if(isset($re->fields['nombre'])){$no = $re->fields['nombre']; }
		if(isset($re->fields['tipo'])){$tip = $re->fields['tipo']; }
		if(isset($re->fields['dni'])){$dn = $re->fields['dni']; }
		
		if($acc=="bajaE"){
			$enlace = "<a onclick='confirmaBorra(\"".$id."\")'>Eliminar</a>";		
		}//if($acc=="bajaE")
		
		if($acc=="editaE"){
			$au = trim($au);
			if($au!=""){
				$a_aux = "";
				$pos = strpos($au, ";");
				if($pos === false){
					$a_aux = "<li id='a_".trim($au)."'>";
					$a_aux.= trim($au);
					$a_aux.= "<a class='cerrar' onclick='";
					$a_aux.= "noEligeA(\"".trim($au)."\",\"".trim($au)."\",\"autor\")";					
					$a_aux.= "'>X</a>";
					$a_aux.= "</li>";
				}else{
					$A = array();
					$A = explode(";", $au);
					$i=0;
					for($i=0;$i<count($A);$i++){
						if(trim($A[$i])!=""){
							$a_aux.= "<li id='a_".trim($A[$i])."'>".trim($A[$i])."<a class='cerrar' onclick='";
							$a_aux.= "noEligeA(\"".trim($A[$i])."\",\"".trim($A[$i])."\",\"autor\")";		
							$a_aux.= "'>X</a></li>";
						}
					}						
				}//($pos === false)
				$au = $a_aux;
			}//($au!="")		
			$sale.= $id."##".$in."##".$ti."##".$au."##".$ed."##".$ob."##".$aa."##".$pa."##".$is."##".$to;	
			return $sale;		
		}//($acc=="editaE")
		
		if($acc=="verE" OR $acc=="bajaE" OR $acc=="altaE"){
			$sale.= "<div class='ejemplar'>";
			$sale.= "<div class='renglon titulo'>".$ti.'</div>'; 
			$sale.= "<div class='renglon'><span class='etiqueta'>Autor: </span>".$au."</div>";
			$sale.= "<div class='renglon'><span class='etiqueta'>Inv.: </span>".$in;
			$sale.= " | <span class='etiqueta'>Editorial.: </span>".$ed;
			$sale.= " | <span class='etiqueta'>A&ntilde;o </span>".$aa;
			if($is!=""){$sale.= " | <span class='etiqueta'>Isbn </span>".$is; }
			$sale.= " | <span class='etiqueta'>P&aacute;ginas </span>".$pa."</div>";					
			if($ob!=""){$sale.= "<div class='renglon'><span class='etiqueta'>Observaciones: </span><br>".$ob."</div>"; }		
		}//($acc=="verE"....)
		
		if($acc=="verE"){
			if(isset($re->fields['id_prestamo']) AND $re->fields['id_prestamo'] > 0 ){$sale.= "<div class='renglon'><span class='etiqueta'>PRESTADO: </span></div>"; }
			else{$sale.= "<div class='renglon'><span class='etiqueta'>Disponible: </span></div>";  }
		}
		
		
		if($acc=="paraPrestar"){
			$aux = ""; $auxp="";
			$sale.= "<div class='row'>";
			
			$sale.= "<div class='c20l'><div class='cen'>";
			$sale.= $in."</div></div>";
			
			$sale.= "<div class='c80l'><div class='izq'>";
			$sale.= $ti;
			if($au!=""){$aux = "<br><span class='etiqueta'>Autor: </span>".$au; }
			if($ed!=""){
				if($aux!=""){$aux.= " | "; }
				else{$aux="<br>"; }
				$aux.= "<span class='etiqueta'>Editorial: </span>".$ed;
			}
			if($to!=""){
				if($aux!=""){$aux.= " | "; }
				else{$aux="<br>"; }
				$aux.= "<span class='etiqueta'>Tomo: </span>".$to;
			}			
			if($aa!=""){
				if($aux!=""){$aux.= " | "; }
				else{$aux="<br>"; }
				$aux.= "<span class='etiqueta'>A&ntilde;o: </span>".$aa;
			}
			
			$sale.= $aux;
			
			if($idP>0){
				$sale.= "<br>Prestado  el: ".$fe;
				$sale.= " a: $ap, $no ";
				$sale.= "<br>Vence: ". AddWorkDays($fe, "5");
					
			}else{
			
				$sale.= "<br>Link selecciona";
			}//if($idP>0)
			
			$sale.= "</div></div>"; 			
			
			$sale.= "</div>";
		}//($acc=="paraPrestar")
		
		
		if($acc=="bajaE"){$sale.= "<div class='renglon'>".$enlace."</div>"; }
		if($acc=="altaE"){$sale.= "<div class='renglon'><span class='etiqueta'>ALTA EXITOSA</span></div>"; }
		$sale.= "</div><hr>";
		$re->MoveNext();
	}//while
	
	
	return $sale;
	
}
*/
/*
function AddDays($fecha, $ndiasasumar){
    list($dia, $mes, $año) = explode("/", $fecha);
    $nueva = mktime(0, 0, 0, $mes, $dia, $año) + $ndiasasumar * 24 * 60 * 60;
    $nuevafecha = date("d/m/Y", $nueva);
    return($nuevafecha);
}

*/
/*
function AddWorkDays($fecha, $ndiashabilesasumar){
    $i=0;
    $inhabiles = array('24/12/'.date("Y").'','31/12/'.date("Y"), '09/07/'.date("Y"), '25/07/'.date("Y"));
    while ($i < $ndiashabilesasumar) {
        $fecha = AddDays($fecha, 1);
        list($dia, $mes, $año) = split("/", $fecha);
        if(date("N", mktime(0, 0, 0, $mes, $dia, $año)) != 6 && date("N", mktime(0, 0, 0, $mes, $dia, $año)) != 7){
            if(!in_array($fecha,$inhabiles)){$i += 1;}
        }
    }
    return $fecha;
}
*/
?>