<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>

<style>
.copiedtext {
  position: absolute;
  left: 0; top: 0; right: 0;
  text-align: center;
  opacity: 0;
  transform: translateY(-1em);
  color: #000;
  transition: all .500s;
}
.copied .copiedtext {
  opacity: 1;
  transform: translateY(-2em);
}


/* Some Generic styles */
body {
  text-align: center;
  font-family: "Open Sans", Helvetica, Arial, sans-serif;
  color: #444;
  line-height: 1.6;
}
h1 {
  margin: 1.75em auto 1.25em;
}
textarea,
button {
  font-size: 1em;
  font-family: "Open Sans", Helvetica, Arial, sans-serif;
}
textarea {
  display: block;
  width: 300px;
  max-width: 100%;
  height: 75px;
  margin: 2em auto 1.5em;
  background: #F2F2F6;
  border: 1px solid #ddd;
  padding: 10px 15px;
  resize: vertical;
}
[id="cleared"] {
  margin-top: 4em;
}
textarea:focus {
  border-color: #8fa423;
}
button {
  position: relative;
  padding: 8px 20px;
  border: 0;
  font-size: 0.835em;
  text-transform: uppercase;
  letter-spacing: 0.125em;
  font-weight: bold;
  color: #FFF;
  background: #8fa423;
  transition: background .275s;
}
button:hover,
button:focus {
  background: #74861A;
}

p {
  margin-top: 3.25em;
  font-size: .825em;
  color: #777;
  font-weight: bold;
  letter-spacing: .01em
}

</style>

</head>

<body>
<input name="" type="text">
<p>https://codepen.io/CreativeJuiz/pen/rLPVkP</p>
<p>https://www.creativejuiz.fr/blog/en/tutorials/copy-into-clipboard-with-javascript</p>
<h1>Copy in Clipboard with JavaScript</h1>

<span class="masdatos" style="color:#660033; " title="10000002265" onclick="copiaFallo(10000002265)"><label>Fuente: </label>Tribunal de Origen.</span>

<button id="copy" type="button">Copy in clipboard<span class="copiedtext" aria-hidden="true">Copied</span></button>

<textarea id="cleared" placeholder="Paste your copied content here. Just to test…"></textarea>

<p>Works on Firefox 41+, Chrome 42+, IE9+, Opera 29+, Safari 10+</p>
<script language="javascript" type="text/javascript">

var toCopy  = document.getElementById( 'to-copy' ),
    btnCopy = document.getElementById( 'copy' ),
    paste   = document.getElementById( 'cleared' );

btnCopy.addEventListener( 'click', function(){
var toCopy  = document.getElementById( 'to-copy' );
  toCopy.select();
  paste.value = '';
  
  if ( document.execCommand( 'copy' ) ) {
      btnCopy.classList.add( 'copied' );
    paste.focus();
    
      var temp = setInterval( function(){
        btnCopy.classList.remove( 'copied' );
        clearInterval(temp);
      }, 600 );
    
  } else {
    console.info( 'document.execCommand went wrong…' )
  }
  
  return false;
});

///
function copiaFallo(f){
	//crear objeto 
	var t = document.createElement("INPUT");
	t.setAttribute("type", "text"); 
	t.setAttribute("id", "to-copy");
	document.body.appendChild(t);
	t.value = f;
	t.focus();
	t.addEventListener('focus', vamoaCopiar);
}

function vamoaCopiar(){alert('hola');}
</script>

</body>


</html>
