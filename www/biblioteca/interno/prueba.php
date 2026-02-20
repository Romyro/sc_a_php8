<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>

</body>

<script>

var num = "  D 12  A3.45     BNMF 6 J";
alert(num);
//num = num.replace(/^\s+|\s+$/ig,"");
//num = num.replace(/\n/ig,"");
//num = num.replace(/\s{1,}/ig,"");	
//num = num.replace(/\./ig,"");
num = num.replace(/\D/ig,"");
alert("ver:"+num);

/*: 12 3.45 6
var s = this.replace(/^\s+|\s+$/ig,"");
	s = s.replace(/\n/ig,"");
	s = s.replace(/\s{2,}/ig," ");	
*/
</script>

</html>
