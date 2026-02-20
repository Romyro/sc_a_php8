<?php error_reporting(E_ALL);
echo "https://manuales.guebs.com/php/function.password-hash.html.<br><hr><br>";



$salt = mcrypt_create_iv(22, MCRYPT_DEV_URANDOM);
$salt = base64_encode($salt);
$salt = str_replace('+', '.', $salt);
$hash = crypt('rasmuslerdorf', '$2y$10$'.$salt.'$');

echo $hash;

//$prueba = password_hash("rasmuslerdorf", PASSWORD_DEFAULT);
//echo $prueba;
/*echo password_hash("rasmuslerdorf", PASSWORD_DEFAULT);

$options = [
    'cost' => 7,
    'salt' => 'BCryptRequires22Chrcts',
];
echo password_hash("rasmuslerdorf", PASSWORD_BCRYPT, $options);*/
?>
