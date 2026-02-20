<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html dir="ltr" xml:lang="en" lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" /> 
	<title>Showme hideme</title>
	<script type="text/javascript">
		function init()
		{
			if(document.getElementById && document.createTextNode)
			{
				var mn=document.getElementById('mainnav');
				var as=mn.getElementsByTagName('a');
				for (var i=0;i<as.length;i++)
				{
					as[i].onclick=function(){show(this);return false}
					as[i].onkeypress=function(){show(this);return false}
				}		
				hidem();
			}
		}  
		function show(l)
		{
			hidem();
			var id=l.href.match(/#(\w.+)/)[1];
			document.getElementById(id).style.display='block';
		}
		function hidem()
		{
			for (var i=0;i<document.getElementsByTagName('div').length;i++)
			{
				document.getElementsByTagName('div')[i].style.display='none';
			}
		}
		window.onload=init;  
	 </script>
</head>
<body>
<ul id="mainnav">
	<li><a href="#why">Why</a></li>
	<li><a href="#now">Now</a></li>
	<li><a href="#brown">Brown</a></li>
	<li><a href="#cow">Cow</a></li>
</ul>
<div id="why">...why data...</div>
<div id="now">...now data...</div>
<div id="brown">...brown data...</div>
<div id="cow">...cow data...</div>
</body>
</html>
