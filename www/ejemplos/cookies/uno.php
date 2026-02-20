<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8"> 
	<meta http-equiv="content-type" content="text/html; charset=UTF-8" >
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>JS COOKIES</title>
	
<script>
function setCookie(cname,cvalue,exdays) {
  var d = new Date();
  d.setTime(d.getTime() + (exdays*24*60*60*1000));
  var expires = "expires=" + d.toGMTString();
  document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
}

function getCookie(cname) {
  var name = cname + "=";
  var decodedCookie = decodeURIComponent(document.cookie);
  var ca = decodedCookie.split(';');
  for(var i = 0; i < ca.length; i++) {
    var c = ca[i];
    while (c.charAt(0) == ' ') {
      c = c.substring(1);
    }
    if (c.indexOf(name) == 0) {
      return c.substring(name.length, c.length);
    }
  }
  return "";
}

function checkCookie() {
  var user=getCookie("username");
  if (user != "") {
    alert("Welcome again " + user);
  } else {
     user = prompt("Please enter your name:","");
     if (user != "" && user != null) {
       setCookie("username", user, 30);
     }
  }
}
</script>
	
</head>

<body onload="checkCookie()"></body>


<p>
  <?php
//if(count($_COOKIE) > 0) {echo "Cookies are enabled."; } 
//else {echo "Cookies are disabled."; }


if(!isset($_COOKIE[$cookie_name])) {
    echo "Cookie named '" . $cookie_name . "' is not set!";
} else {
    echo "Cookie '" . $cookie_name . "' is set!<br>";
    echo "Value is: " . $_COOKIE[$cookie_name];
}




?>
</p>
<p>&nbsp;</p>
<h2>Syntax</h2>
<div>
  <div> setcookie(<em>name, value, expire, path, domain, secure, httponly</em>);</div>
</div>
<h2>Parameter Values</h2>
<table>
  <tbody>
    <tr>
      <th>Parameter</th>
      <th>Description</th>
    </tr>
    <tr>
      <td><em>name</em></td>
      <td>Required. Specifies the name of the cookie</td>
    </tr>
    <tr>
      <td><em>value</em></td>
      <td>Optional. Specifies the value of the cookie</td>
    </tr>
    <tr>
      <td><em>expire</em></td>
      <td>Optional. Specifies when the cookie expires. The value:   time()+86400*30, will set the cookie to expire in 30 days. If this   parameter is omitted or set to 0, the cookie will expire at the end of   the session (when the browser closes). Default is 0</td>
    </tr>
    <tr>
      <td><em>path</em></td>
      <td>Optional. Specifies the server path of the cookie.      If set to "/", the cookie will be available within the entire   domain. If set to "/php/", the cookie will only be available within the   php directory and all sub-directories of php. The default value is the   current directory that the cookie is being set in</td>
    </tr>
    <tr>
      <td><em>domain</em></td>
      <td>Optional. Specifies the domain name of the cookie. To make the   cookie available on all subdomains of example.com, set domain to   "example.com". Setting it to www.example.com will make the cookie only   available in the www subdomain</td>
    </tr>
    <tr>
      <td><em>secure</em></td>
      <td>Optional. Specifies whether or not the cookie should only be   transmitted over a secure HTTPS connection. TRUE indicates that the   cookie will only be set if a secure connection exists. Default is FALSE</td>
    </tr>
    <tr>
      <td><em>httponly</em></td>
      <td>Optional. If set to TRUE the cookie will be accessible only   through the HTTP protocol (the cookie will not be accessible by   scripting languages). This setting can help to reduce identity theft   through XSS attacks. Default is FALSE</td>
    </tr>
  </tbody>
</table>
<hr>
<div id="midcontentadcontainer">
  <div id="snhb-mid_content-0"></div>
</div>
<hr>
<h2>Technical Details</h2>
<table>
  <tbody>
    <tr>
      <th>Return Value:</th>
      <td>TRUE on success. FALSE on failure</td>
    </tr>
    <tr>
      <th>PHP Version:</th>
      <td>4+</td>
    </tr>
    <tr>
      <th>PHP Changelog:</th>
      <td>PHP 5.5 - A Max-Age attribute was included in the Set-Cookie header sent to the client<br>
        PHP 5.2 - The httponly parameter was added</td>
    </tr>
  </tbody>
</table>
<hr>
<p>&nbsp; </p>
<h2>More Examples</h2>
<div>
  <h3>Example</h3>
  <p>Several expire dates for cookies:</p>
  <div> &lt;?php<br>
    $value = "Hello world!";<br>
    <br>
    // cookie will expire when the browser close<br>
    setcookie("myCookie", $value);<br>
    <br>
    // cookie will expire in 1 hour<br>
    setcookie("myCookie", $value, time() + 3600);<br>
    <br>
    // cookie will expire in 1 hour, and will only be available<br>
    // within the php directory + all sub-directories of php<br>
    setcookie("myCookie", $value, time() + 3600, "/php/");<br>
    ?&gt; <br>
    &lt;html&gt;<br>
    &lt;body&gt;<br>
    <br>
    ...some code...<br>
    <br>
    &lt;/body&gt;<br>
    &lt;/html&gt; </div>
</div>
<h3>Example</h3>
<p>To modify a cookie, just set (again) the cookie using the setcookie() function:</p>
<div> &lt;?php<br>
  $cookie_name = "user";<br>
  $cookie_value = "Alex Porter";<br>
  setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");<br>
  ?&gt;<br>
  &lt;html&gt;<br>
  &lt;body&gt;<br>
  <br>
  &lt;?php<br>
  if(!isset($_COOKIE[$cookie_name])) {<br>
  echo "Cookie named '" . $cookie_name . "' is not set!";<br>
  } else {<br>
  echo "Cookie '" . $cookie_name . "' is set!&lt;br&gt;";<br>
  echo "Value is: " . $_COOKIE[$cookie_name];<br>
  }<br>
  ?&gt;<br>
  <br>
  &lt;/body&gt;<br>
  &lt;/html&gt; </div>
<h3>Example</h3>
<p>To delete a cookie, use the setcookie() function with an expiration date in the past:</p>
<div> &lt;?php<br>
  // set the expiration date to one hour ago<br>
  setcookie("user", "", time() - 3600);<br>
  ?&gt;<br>
  &lt;html&gt;<br>
  &lt;body&gt;<br>
  <br>
  &lt;?php<br>
  echo "Cookie 'user' is deleted.";<br>
  ?&gt;<br>
  <br>
  &lt;/body&gt;<br>
  &lt;/html&gt;</div>
<h3>Example</h3>
<p>Create a small script that checks whether cookies are enabled. First,   try to create a test cookie with the setcookie() function, then count   the $_COOKIE array variable:</p>
<div> &lt;?php<br>
  setcookie("test_cookie", "test", time() + 3600, '/');<br>
  ?&gt;<br>
  &lt;html&gt;<br>
  &lt;body&gt;<br>
  <br>
  &lt;?php<br>
  if(count($_COOKIE) &gt; 0) {<br>
  echo "Cookies are enabled.";<br>
  } else {<br>
  echo "Cookies are disabled.";<br>
  }<br>
  ?&gt;<br>
  <br>
  &lt;/body&gt;<br>
  &lt;/html&gt;</div>
<hr>
<div id="mypagediv2"></div>
<script type="text/javascript">

</script>
</body>
</html>
