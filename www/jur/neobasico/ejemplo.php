<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');


$texto = 'Si bien en la Dirección Provincial de Vialidad existe un responsable directo del manejo y administración de los fondos permanentes de la tesorería, persona que es la habilitada y principal responsable del manejo de los mismos y como tal encargada de la rendición parcial y periódica de cuentas, también hay un titular de la repartición con responsabilidad genérica y propia de la gestión que asume el deber de control y previsión, siendo esa persona el Administrador del Organismo  (<a class="menlace" target="_blank" title="Idem: Sup. Corte 65821  -  SILVANO, JORGE RAÚL C/ PROVINCIA DE MENDOZA P/ ACCIÓN PROCESAL ADMINISTRATIVA, 02/02/2001" href="http://www2.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php?fallo=01199159&t=SC">LS 299-279</a> ). Voto en minoría del Dr. Gómez.';
echo "<br>$texto<br>";

$scActor = 'SILVANO, JORGE RAÚL C/ PROVINCIA DE MENDOZA P/ ACCIÓN PROCESAL ADMINISTRATIVA';
$scFecha = '02/02/2001';
$scTipo = 'S';
$scLibro = 'S299';
$scFojas = '279';
$mantieneF = '01199159';


			// Extraer el texto sin el enlace
			$patron_texto_sin_enlace = '/^(.*?)<a[^>]*class="menlace"[^>]*>.*?<\/a>/s';
			if (preg_match($patron_texto_sin_enlace, $texto, $coincidencias_texto)) {
				echo "<hr>";
				print_r($coincidencias_texto);
				echo "<hr>";
				$texto_sin_enlace = $coincidencias_texto[1]; // Obtener el texto sin el enlace		
				echo "<br>texto sin enlace: ".$texto_sin_enlace."<br>";		
			} 
			
			// Extraer el enlace completo
			$patron_enlace_completo = '/<a[^>]*class="menlace"[^>]*>.*?<\/a>/s';
			if (preg_match($patron_enlace_completo, $texto, $coincidencias_enlace)) {
				$enlace_completo = $coincidencias_enlace[0]; // Obtener el enlace completo
				echo "<br>Enlace completo: $enlace_completo<br>";
			}			
			
			// Extraer texto del enlace
			$patron_texto_enlace = '/>(.*?)<\/a>/s';
			if (preg_match($patron_texto_enlace, $enlace_completo, $coincidencias_texto_enlace)) {
				$texto_enlace = $coincidencias_texto_enlace[1]; // Obtener el texto del enlace
				echo "<br>Texto del enlace: $texto_enlace<br>";
			}
			
			//$sq01 = "SELECT f.actor, f.fecha, f.tipo, f.libro, f.fojas 
//					 FROM sc_fallos AS f 
//					 WHERE fallo LIKE '".$mantieneF."' ";
//			$re01 = $db->Execute($sq01) or die("Error en: $sq01. " . $db->ErrorMsg());	
//			$ca01 = $re01->RecordCount();
//			if ( $ca01 == 1 ){
//				$scActor = $scFecha = $scLibro = $scFojas = "";
				//if(isset($re01->fields["actor"])){$scActor = $re01->fields["actor"]; }	
//				if(isset($re01->fields['fecha'])){$scFecha = date("d/m/Y",strtotime($re01->fields['fecha'])); }
//				if(isset($re01->fields["libro"])){$scLibro = $re01->fields["libro"]; }
//				if(isset($re01->fields["fojas"])){$scFojas = $re01->fields["fojas"]; }
				
				if ( $scLibro != "" && $scLibro != "S000" && $scLibro != "A000" && $scFojas != "" && $scFojas != "000" ) {
					$idem = 'L'.substr(trim($scLibro),0,1).' '.substr(trim($scLibro),1,4).'-'.$scFojas;
				} else {
					$A = explode(" ",$scActor);
					$idem = ucwords(strtolower($A[0]))."..., ".$scFecha; 
				}
				echo "idem: ".$idem."<br>";
				echo "texto_enlace: ".$texto_enlace."<br>"; //exit;
				if ( strtolower($texto_enlace) != strtolower($idem) ){
					//echo "entro";
						// Modificar el texto del enlace
    					$patron = '/>' . preg_quote($texto_enlace) . '</'; // Construir la expresión regular
    					$reemplazo = '>' . $idem . '<'; // Construir la cadena de reemplazo    
    					$enlace =  preg_replace($patron_texto_sin_enlace, $reemplazo, $enlace_completo);
						  
				} else { $enlace = $enlace_completo; }
			//}
			
			$tt =  preg_replace($patron_texto_sin_enlace, $enlace_completo, $texto); echo "<br>tt: $tt<br>";
			$texto = $texto_sin_enlace;
		//echo "<br>patrón: $patron_texto_sin_enlace "; 
		
		echo "texto sin enlace: ".$texto."<br>" ;
		echo "enlace: ". $enlace; 

exit;
?>


<!DOCTYPE html>
<html>

<head>
	<title>
		GeeksforGeeks
	</title>
</head>

<body>
	<style>
		p {
			color: green;
		}
	</style>
	<p>
		How to trigger a file download when
		clicking an HTML button or JavaScript?
	<p>
		<textarea id="text">
			Welcome to GeeksforGeeks
		</textarea>
		<br />
		<input type="button" id="btn" value="Download" />
        
        <a id="btn" href="fallos/SC/231221_FcMEF.pdf" download="archivo.pdf">Descargar PDF</a>
        
<script>


/*function download(file, text) {

//creating an invisible element

var element = document.createElement('a');
element.setAttribute('href',
	'data:text/plain;charset=utf-8, '
	+ encodeURIComponent(text));
element.setAttribute('download', file);
document.body.appendChild(element);
element.click();

document.body.removeChild(element);
}

// Start file download.

document.getElementById("btn")
.addEventListener("click", function () {
	var text = 
			document.getElementById("text").value;
	var filename = "GFG.txt";

	download(filename, text);
}, false);


*/
function descargarPDF(url) {
    // Crear un enlace temporal
    var link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', 'nombre_del_archivo.pdf');

    // Simular un clic en el enlace
    link.style.display = 'none'; // Ocultar el enlace
    document.body.appendChild(link);
    link.click();

    // Limpiar el enlace temporal
    document.body.removeChild(link);
}

// Llamar a la función con la URL del archivo PDF que deseas descargar
descargarPDF('https://www2.jus.mendoza.gov.ar/fallos/SC/231221_FcMEF.pdf');


</script>
</body>

</html>
