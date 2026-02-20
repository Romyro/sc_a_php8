<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">

<html>
<head>
	<title>PRUEBA</title>
	<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">	
	<script language="JavaScript" type="text/javascript" src="richtext.js"></script>
</head>
<body>

<form name="RTEDemo" action="demo.htm" method="post" onsubmit="return submitForm();">

  <script language="JavaScript" type="text/javascript">
	<!--
	function submitForm() {
		//make sure hidden and iframe values are in sync before submitting form
		//to sync only 1 rte, use updateRTE(rte)
		//to sync all rtes, use updateRTEs
		//updateRTE('rte1');
		updateRTEs();
		alert("rte1 = " + document.RTEDemo.rte1.value);	
		//change the following line to true to submit form
		return false;
	}

	//Usage: initRTE(imagesPath, includesPath, cssFile)
	initRTE("images/", "", "");
	//-->
  </script>
 

	<script language="JavaScript" type="text/javascript">
	<!--
	//Usage: writeRichText(fieldname, html, width, height, buttons, readOnly)
		writeRichText('rte1', 'here&#39;s the "<em>preloaded</em> <b>content</b>"', 520, 200, true, false);
	
	//-->
	</script>


	<p><input type="submit" name="submit" value="Submit"></p>
</form>

</body>
</html>