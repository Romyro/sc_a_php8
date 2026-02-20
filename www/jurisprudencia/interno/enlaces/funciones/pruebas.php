<?php error_reporting(E_ALL);
//include("../../../../adodb/adodb.inc.php"); 
//include('../../../../Connections/conex.php');
//$db = NewADOConnection("mysql"); 
//$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>


<?php
// Crear un manejador cURL

$wwwsi = 'http://www2.jus.mendoza.gov.ar/listas/proveidos/vertexto.php?ide=7798618895';
$wwwno = 'http://www2.jus.mendoza.gov.ar/siccom/expedientes/resultados/vertextos.php?fojas=2930&expediente=0103020052038&origen=010302';
?>

<?php



$urlexists = url_exists($wwwno);
echo $urlexists;
function url_exists( $url = NULL ) {

    if( empty( $url ) ){
        return false;
    }

    $ch = curl_init( $url );
 //	echo $ch; exit;
    // Establecer un tiempo de espera
    curl_setopt( $ch, CURLOPT_TIMEOUT, 5 );
    curl_setopt( $ch, CURLOPT_CONNECTTIMEOUT, 5 );

    // Establecer NOBODY en true para hacer una solicitud tipo HEAD
    curl_setopt( $ch, CURLOPT_NOBODY, true );
    // Permitir seguir redireccionamientos
    curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, true );
    // Recibir la respuesta como string, no output
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );

    // Descomentar si tu servidor requiere un user-agent, referrer u otra configuración específica
    // $agent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36';
    // curl_setopt($ch, CURLOPT_USERAGENT, $agent)

    $data = curl_exec( $ch );
	
    // Obtener el código de respuesta
    $httpcode = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
    //cerrar conexión
    curl_close( $ch );

    // Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
    $accepted_response = array( 200, 301, 302 );
    if( in_array( $httpcode, $accepted_response ) ) {
        return 1;
    } else {
        return 0;
    }

}


//$ch = curl_init('http://www.example.com/');
/*$ch = curl_init($wwwsi); //echo $ch; exit;
// Ejecutar
curl_exec($ch);
// Verificar si ocurrió algún error
if (!curl_errno($ch)) {
  $info = curl_getinfo($ch);
 // echo 'Took ', $info['total_time'], ' seconds to send a request to ', $info['url'], "\n";
 echo "ERROR";
}else{"sin error"; }

// Close handle
curl_close($ch);
*/

/*
// Crear un manejador cURL
//$ch = curl_init('http://www.example.com/');
$ch = curl_init($wwwno);
// Ejecutar
curl_exec($ch);

// Comprueba el código de estado HTTP
if (!curl_errno($ch)) {
  switch ($http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE)) {
    case 200:  # OK
      break;
    default:
      echo 'Unexpected HTTP code: ', $http_code, "\n";
  }
}

// Close handle
curl_close($ch);*/
?>



<?php
// Crear un recurso curl en una dirección no existente
/*$ch = curl_init($wwwno);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

if(curl_exec($ch) === false)
{
    echo 'Curl error: ' . curl_error($ch);
}
else
{
    echo 'Operación completada sin errores';
}

// Cerrar recurso
curl_close($ch);*/
?>


<?php


/*// Crear un recurso curl en una dirección no existente
$ch = curl_init($wwwno);

// Ejecutar
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_exec($ch);

// Comprobar si occurió algún error
if(curl_errno($ch))
{
    echo 'Curl error: ' . curl_error($ch);
}

// Cerrar recurso
curl_close($ch);*/
?>

