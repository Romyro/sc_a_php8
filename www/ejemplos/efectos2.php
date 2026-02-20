<html>
<!--http://bluecrims.wordpress.com/javascript-fade-effect-on-div-text-with-opacity/-->
<head>
 
<script type="text/javascript">
<!--
var testObj;
 
 
function initFade() {
testObj = document.getElementById("testDIV");
 
    for (var i=0;i<11;i++)
        setTimeout('setOpacity('+i+')',100*i);
    return false;
}
 
function setOpacity(value)
{
    testObj.style.opacity = value/10;
    testObj.style.filter = 'alpha(opacity=' + value*10 + ')';
}
// -->
</script>
<style type="text/css">
.soap {
    zoom: 1; /* necessary for IE */
    filter:progid:DXImageTransform.Microsoft.Alpha(opacity=1);
    -moz-opacity: 0.4;
}
 
</style>
</head>
<body>
<p><a href="#" id="tryIt" onclick="initFade()">Try it here</a>.</p>
<div id="testDIV" class="soap">This is <strong>text</strong> in a DIV.</div>
</body>
</html>