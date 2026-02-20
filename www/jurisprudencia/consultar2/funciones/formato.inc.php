<?php
GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;
$ADODB_ROUND=4; // rounding
$gSQLMaxRows = 1000; // max no of rows to download
$gSQLBlockRows=20; // max no of rows per table block

function rs2html(&$rs,$ztabhtml=false,$zheaderarray=false,$htmlspecialchars=true,$tabla,&$db,&$busqueda,$echo = true){ //echo "tabla: ".$tabla."<br>"; 

	$rows=0; $fila=''; 
	//echo $tabla; exit;
	if($tabla=="SC"){$ta = "sc"; }
	else{
		if($tabla=="CCI" OR $tabla=="CCR" OR $tabla=="CAC" OR $tabla=="TPM" OR $tabla=="LAB" OR $tabla=="JCO" OR $tabla=="CAF"){$ta = "cc";}
		else{$ta=""; }
	}
	//$docnt = false;
	GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;
	if(!$rs){printf(ADODB_BAD_RS,'rs2html'); return false; }
	
	$typearr = array();
	$campos = array(); //nombres de los campos
	$ncols = $rs->FieldCount(); //echo "<br>ncols: ".$ncols."<br>";
	
	for($i=0; $i<$ncols; $i++){	
		$field = $rs->FetchField($i);
		if($field){
			$fname = htmlspecialchars($field->name);	//echo $fname;
			$campos[$i] = $fname;
			$typearr[$i] = $rs->MetaType($field->type,$field->max_length);
 			//print " $field->name $field->type $typearr[$i] ";			
		}else{$fname = 'Field '.($i+1); $typearr[$i] = 'C'; }
		if(strlen($fname)==0) $fname = '&nbsp;';
	}//for($i=0; $i<$ncols; $i++)
	
	$numoffset = isset($rs->fields[0]) || isset($rs->fields[1]) || isset($rs->fields[2]);
	
	$fMat="";	$fTes=""; $fTex=""; $fOri=""; $fExp=""; $fFec=""; $fTri=""; $fMag=""; $fUbi=""; $fNor=""; $fLin=""; $fRecurso="";
	$fEscan = ""; $ori="";
	
	while (!$rs->EOF) {
		$t=""; $e=""; $f=""; $ti=""; $tri=""; $sa=""; $lib=""; $ub=""; $fo="";
		for($i=0; $i < $ncols; $i++){
			if($i===0) $v=($numoffset) ? $rs->fields[0] : reset($rs->fields);
			else $v = ($numoffset) ? $rs->fields[$i] : next($rs->fields); 
			$type = $typearr[$i];			
			$campo = $campos[$i]; 			//if($campo=="libro"){echo $campo."<br>"; }
			switch($type) {
				case 'D': 
					if(!empty($v)){if(!strpos($v,':')){$v = $rs->UserDate($v,"d/m/Y");}} 
					if(empty($v)) $v = "-";
					break;				
				case 'T': if(!empty($v)){if(!strpos($v,':')){$v = $rs->UserDate($v,"d/m/Y, h:i:s");}} break;
				default: $v = trim($v); break;
			}//switch	
			//if($campo=="libro"){//echo $campo."<br>"; }
			//echo "<br>campo: ".$campo.", ";
			//echo "<br>v: ".$v.""; //echo "<br>type: ".$type.""; 
//			exit;
			//}
						
			if($campo=="materia"){$fMat = '<span class="materia">'.strtoupper($v).'</span>'; }						
						
			if($campo=="thesauro" || $campo=="voces"){
				if($t!="" && $v!=""){$t.= " - ".strtoupper($v); }
				else{if($t=="" && $v!="" ){$t = strtoupper($v); }}
			}			
			$fTes = '<span class="tesauro"><label>Voces:</label><br>'.normalHtml(guiones($t)).'</span>';
			
			if($campo=="texto"){$fTex = '<span class="texto"><label>Texto:</label><br>'.normalHtml($v).'</span>'; }
						
			
			if($campo=="origen"){
				switch($v){
					case "0": $ori="Oficina de Jurisprudencia."; break;
					case "1": $ori="Tribunal de Origen."; break;
					//default: $ori=""; break;
				}				
			}			
			
			
			if($ori==""){$fOri = ""; }
			else{
				//if($campo=="fallo"){$fOri = '<span class="masdatos"  style="color:#660033; "><label>Fuente : </label>'.$ori.'</span>'; }
				$fOri = '<span class="masdatos"  style="color:#660033; "><label>Fuente.: </label>'.$ori.'</span>'; 
			}
						
			
						
			//para juzgados civiles			
			if($campo=="numero" || $campo=="caratula"){
				
				if($e!="" && $v!=""){$e.= " - ".strtoupper($v); }
				else{if($e=="" && $v!=""){$e = $v;}}
			}//($campo=="caratula")
						
			
			if($campo=="expediente" || $campo=="actor"){
				if($e!="" && $v!=""){$e.= " - ".strtoupper($v); }
				else{if($e=="" && $v!=""){$e = $v;}}
			}
			if($campo=="demandado" || $campo=="objeto"){
				if($e!="" && $v!=""){$e.= " ".strtoupper($v); }
				else{if($e=="" && $v!=""){$e = $v;}}
			}			
			$fExp = '<span class="masdatos"><label>Expte.: </label>'.normalHtml($e).'</span>';
			
			if($campo=="fecha"){$f=$v; }
			if($campo=="tipo"){
				switch($v){
					case "S": $ti = "SENTENCIA"; break;
					case "A": $ti = "AUTO"; break;
					case "CP": $ti = "CORTE EN PLENO"; break;
					case "P": $ti = "PLENARIO"; break;
					default: $ti = ""; break;
				}
				if($ti!=""){
					if($f!=""){$f.= " - ".$ti; }
					else{$f = $ti; }
				}
			}
			$fFec = '<span class="masdatos"><label>Fecha: </label>'.$f.'</span>';
			
			if($campo=="instancia"){
				if($v!=""){//echo $busqueda; exit;
					if($busqueda=="SIMPLE"){//CASOS DE BUSQUEDA SIMPLE
						if($v=="SC"){$ta = "sc"; }
						else{$ta = "cc"; }
					}
				
					$ins=substr($v,0,2);
					$filtro = ""; //PARCHE PARA ESPECIFICAR LA TABLA EN CASO DE BUSQEDA SIMPLE ya que $ta=""; va a depender del resultado de la UNION VA A SER NECESARIO MÁS ADELANTE CUANDO HAYA QUE MOSTRAR EL FALLO COMPETO O SELECCIONAR EL SUMARIO
					switch($ins){
						case "SC": $tri= "SUPREMA CORTE"; $filtro = "sc"; break;
						case "CC": $tri= "C&Aacute;MARA EN LO CIVIL"; $filtro = "cc"; break;
						case "CR": $tri= "C&Aacute;MARA EN LO CRIMINAL"; $filtro = "cc"; break;
						case "CA": $tri= "C&Aacute;MARA DE APELACIÓN EN LO CRIMINAL"; $filtro = "cc"; break;
						case "CM": $tri= "C&Aacute;MARA PENAL DE MENORES"; $filtro = "cc"; break;
						case "CF": $tri= "C&Aacute;MARA DE APELACIONES DE FAMILIA"; $filtro = "cc"; break;
						case "CT": $tri= "C&Aacute;MARA LABORAL"; $filtro = "cc"; break;
						case "CO": $tri= "JUZGADO EN LO CORRECCIONAL"; $filtro = "cc"; break;
						case "JC": $tri= "JUZGADO EN LO CIVIL"; $filtro = "jc"; break;
						case "JQ": $tri= "JUZGADO EN LO CONCURSAL"; $filtro = "jc"; break;
						case "TR": $tri= "TRIBUNAL TRIBUTARIO"; $filtro = "jc"; break;
						case "GC": $tri= "TRIBUNAL DE GESTION ASOCIADA"; $filtro = "jc"; break;
					}
					
					
					
					
					
					
					$num=substr($v,2); //echo $num; exit;
					//if($num!="" AND $tri!="SUPREMA CORTE" AND $tri!="TRIBUNAL TRIBUTARIO"){$tri=$num."&deg; ".$tri; }
					
					//if($e=="13-04259682-9"){echo "SI"; exit; }
					
					if($num!="" AND $tri!="SUPREMA CORTE"){//echo $tri; exit;
						if($tri=="TRIBUNAL TRIBUTARIO" AND $num=="0"){$tri = "TRIBUNAL DE GESTION ASOCIADA EN LO TRIBUTARIO"; }
						else{$tri=$num."&deg; ".$tri; }
					}
					
					else{
						//if($tri=="TRIBUNAL TRIBUTARIO"){echo $num; exit;
							//$trib_sec = explode(".", $num); //tribunal y secretaría solo de tributarios
							//$tri = $trib_sec[0]."&deg; ".$tri." - SECRETARIA ".$trib_sec[1];
						//}						
					}
				}
			}
			if($tri!="SUPREMA CORTE" AND $campo=="circunscripcion" AND $v!=""){//echo $tri;
				switch($v){
					case "1": $tri.= " - PRIMERA"; break;
					case "2": $tri.= " - SEGUNDA"; break;
					case "3": $tri.= " - TERCERA"; break;
					case "4": $tri.= " - CUARTA"; break;
				}				
				$tri.= " CIRCUNSCRIPCI&Oacute;N";
			}			
			
			//PARCHE PARA COMPETENCIA	
			$competencia = "";
			if ( $campo == "competencia" ){
				switch($v){
					case "ORI": $sa = " - COMPETENCIA ORIGINARIA"; break;
					case "EXT": $sa = " - COMPETENCIA EXTRAORDINARIA"; break;
					default: $sa = ""; break;
				}
			}					
			// Fin parche
						
			if($campo=="sala" and $v!=0 and $competencia==""){$sa = $tri." - SALA N&deg; ".$v; }		
			
		//	echo $tri; exit;			
			$fTri = '<span class="masdatos"><label>Tribunal: </label>'.$tri." ".$sa.'</span>'; //echo $tri; exit;
			
			if($campo=="magistrados"){$fMag='<span class="masdatos"><label>Magistrado/s: </label>'.$v.'</span>';}
			if($campo=="juez"){$fMag='<span class="masdatos"><label>Juez: </label>'.$v.'</span>';}
			//
			if($campo=="recurso" AND $v!=""){	//echo $campo." - ".$v; //exit;		
				$fRecurso='<span class="masdatos" style="font-weight:bold; ">'.$v.'</span>'; }
			if($campo=="recurso" AND $v==""){$fRecurso=""; }
//echo $campo.'<br>'; exit;		

		if($campo=="libro"){
			if($v!=""){//$u  =substr($v,0,1);
				$lib = substr($v,1);
				$lib = (integer) $lib;
				if($lib==0){
					$ub = "No proporcionada por el Tribunal de Origen"; 
					$ub = "";
				}else{
					$ub="L".$v; 
				}
			}else{
				$ub = "No proporcionada por el Tribunal de Origen"; 
				$ub = "";
			}
		}		
						
			if($campo=="fojas"){
				if($v!=""){//$fo = integer($v);
					if($lib>0){$ub.="-".$v;}
					else{$ub = ""; }
				}				
			}			
			
			if($campo=="ubicacion"){if($v!=""){$ub=$v; } }			
			
			if($ub!=""){
				$fUbi='<span class="masdatos"><label>Ubicaci&oacute;n: </label>'.$ub.'</span>';
			}else{$fUbi=""; }
			
			
						
			$sumario = ""; //echo "ta: ".$ta; exit;
			if($campo=="sumario"){
				$sum = $v; $fNor="";			
				if($ta!=""){
					include_once('normas.inc.php');
					$normas = new ADODB_normas($db,$v,$ta);
					$normativas = $normas->ADODB_BuscaNormas($db,$v,$ta);  //echo $normativas; exit;
					if($normativas!=""){
						$fNor.= '<span class="masdatos"><label>Normativa:</label><br>'.$normativas.'</span>';
					}					
				}			
			}//($campo=="sumario")
			
			if($campo=="fallo"){$fallo = $v; }
			if($campo=="id_fallo"){$id_fallo = $v; }// para jc
			
			if($campo=="escaneado"){//para corte nada más				 
				if($v!=""){$fEscan = '<a href="../escaneados/'.$v.'" title="Fallo" target="_self">Fallo Escaneado</a>';	}
			}
			
			if($campo=="existefallo"){		//echo $campo; exit;
				//if($v=="e"){$fLin = $escaneado; }
				//echo "v= ".$v." - ta: ".$ta; exit;
				if($v=="s" AND $ta!=""){ 
					$fLin = '<a href="fallo.php?fallo='.$fallo.'&amp;ta='.$ta.'" title="Ver Fallo" target="_blank">Fallo Completo</a>';
				}						
				if($v=="w"){	//echo $fallo; exit;
					if($fallo!=""){						
						include_once('fallocompleto.inc.php');
						//$filtro se definió con el campo instancia
						$web = new ADODB_webs($db,$fallo,$filtro);
						$fLin = $web->ADODB_esWeb($db,$fallo,$filtro);			
						$fLin = '<a href="'.$fLin.'" title="Ver Fallo" target="_blank">Fallo Completo</a>';	
					}
				}		
				if($v=="n" OR $v==""){$fLin = ""; }		
			}//($campo=="existefallo")		
			
			//para web de juzgados civiles
			if($campo=="web"){
				if($v!=""){
					$fLin = '<a href="'.$v.'" title="Ver Fallo" target="_blank">Fallo Completo</a>';	
				}//($v!="")
			}//($campo=="web")
		}// for($i=0; $i < $ncols; $i++)
		
		$seleccion = "";
		//echo $ta; exit;
		if($filtro!="jc"){
			$seleccion = '<a id="link_'.$sum.$ta.'" onclick="elig(\''.$sum.'\',\''.$ta.'\',\''. $t.'\')" class="l_elige">Seleccionar</a>';}
		else{
			if($filtro=="jc"){
				$ta="jc"; 
				$seleccion = '<a id="link_'.$id_fallo.$ta.'" onclick="elig(\''.$id_fallo.'\',\''.$ta.'\',\''. $t.'\')" class="l_elige">Seleccionar</a>';				
			}
		}
		
		$links = '<span class="links">'.$fLin.$fEscan.'&nbsp;&nbsp;&nbsp;'.$seleccion.'</span>'; 		
		
		$fila.= '<div class="fila">'.$fMat.$fTes.$fTex.$fExp.$fFec.$fTri.$fMag.$fUbi.$fOri.$fRecurso.$fNor.$links.'</div>';
		
		$rs->MoveNext();
	}//while
	
	$fila = normalHtml($fila);
	echo utf8_encode($fila);
}


?>