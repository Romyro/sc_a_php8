<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>prueba altura</title>
<style>
body{ background:#4A90E2;}

textarea{  
  display: block;
  box-sizing: border-box;
  overflow: auto;

  padding: 0px;
  width: 150px;
  font-size: 16px;
  margin: 50px auto;
  border-radius: 6px;
  box-shadow: 2px 2px 8px rgba(black, .3);
  border: 0;
}

textarea.autoExpand{  
  overflow: auto;
}
</style>

</head>

<body>
	
	  
<textarea class="autoExpand" rows='3' data-min-rows='3' placeholder='Auto-Expanding Textarea' id="prueba"></textarea>
<p> Más</p>
<textarea rows='3' placeholder='No Auto-Expanding Textarea'></textarea>

	
		
<a href="#">uno</a>
<a href="#">dos</a>
<a href="#">tres</a>
		



<script language="javascript" type="text/javascript">
/*if (document.addEventListener) {
  document.addEventListener("paste", myFunction);
} else if (document.attachEvent) {
  document.attachEvent("onpaste", myFunction);
}*/
/*var x = document.getElementById("txtElegido");
if (x.addEventListener) {
  x.addEventListener("click", myFunction);
} else if (x.attachEvent) {
  x.attachEvent("onclick", myFunction);
}

function myFunction() {
  alert("Hello World!");
}*/
var enlaces = document.querySelectorAll('a');

enlaces.forEach(
	function(en){//alert(en.innerHTML);
		en.addEventListener('click', agrega);
	}
);


function agrega(e){
	//alert(e.target.innerHTML);
	var antes = document.getElementById('prueba').value;
	document.getElementById('prueba').value = antes + e.target.innerHTML;
	document.getElementById('prueba').style.height = document.getElementById('prueba').scrollHeight + 'px';
}


var autoExpand = document.querySelectorAll(':scope textarea.autoExpand');

function debounced(e){
  //this.scrollHeight - this.scrollTop === this.clientHeight
   alert(e.target.style.height);
  alert(e.target.scrollHeight);
  e.target.style.height = e.target.scrollHeight + 'px';
}

autoExpand.forEach(function(el){
//alert(el.id);
  el.addEventListener('input', debounced);
 });

</script>
</body>
</html>
