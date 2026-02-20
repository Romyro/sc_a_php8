<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>
* {
  box-sizing: border-box;
}

.col-container {
  display: table;
  width: 100%;
}
.col {
  display: table-cell;
  padding: 16px;
}

@media only screen and (max-width: 600px) {
  .col { 
    display: block;
    width: 100%;
  }
}
</style>
</head>
<body>

<!--
<h2>Responsive Equal Height Columns</h2>
<p>Resize the browser window to see the result. The columns will automatically stack on screens smaller than 600px.</p>
-->
<div class="col-container">
  <div id="menu" class="col" style="background:orange; width:28%">
    <h2>Column 1</h2>
    <p>Hello World</p>
  </div>

  <div  id="btn" class="col" style="background:yellow; width:2%; vertical-align:middle;">
    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  </div>

  <div id="main"  class="col" style="background:orange; width:70%;">
    <h2>Column 3</h2>
    <p>Some other text..</p>
    <p>Some other text..</p>
  </div>
</div>


<script type="text/livescript" language="javascript">





function openNav(){
	
	}


function closeNav() {
  document.getElementById("menu").style.display = "none";
  document.getElementById("main").style.width = "88%";
 // document.getElementById("main").style.marginLeft= "50px";
 // document.body.style.backgroundColor = "white";
}

</script>
</body>
</html>
