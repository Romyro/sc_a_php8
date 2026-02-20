
<!DOCTYPE html> 
<html lang="en"> 
  
<head> 
    <meta charset="utf-8"> 
    <meta name="viewport" 
          content="width=device-width, initial-scale=1"> 
    <style> 
        div { 
            width: 400px; 
            height: 130px; 
            border: 2px solid black; 
            padding: 15px; 
            position: absolute; 
            left: 27%; 
        } 
    </style> 
</head> 
  
<body> 
    <center> 
        <h1 style="color:green;padding:13px;"> 
          GeeksforGeeks 
        </h1> 
        <h3> 
          Force input field to take only numbers as an input 
        </h3> 
    </center> 
  
    <div class="container"> 
        <form name="inputnumber" 
              autocomplete="off"> 
            <b>Register No:</b> 
            <input type="text" 
                   onkeypress="return onlyNumberKey(event)" 
                   maxlength="11" 
                   size="50%" /> 
  
            <br> 
            <br> 
            <b>Ph. Number:</b> 
            <input type="tel" 
                   size="50%" 
                   onkeypress="return onlyNumberKey(event)" /> 
  
            <br> 
            <br> 
            <center> 
                <b>Age:</b> 
                <input type="number" 
                       placeholder=" Only 12+ allowed" 
                       min="12" /> 
                <input type="submit"
                       value="Submit" 
                       onclick="return detailssubmit()"> 
            </center> 
        </form> 
    </div> 
</body> 
<script> 
    function onlyNumberKey(evt) { 
          
        // Only ASCII charactar in that range allowed 
     /*   var ASCIICode = (evt.which) ? evt.which : evt.keyCode 
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57)) 
            return false; 
        return true; */
		
		
		var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var patron = /^[0-9\-\/]+$/;	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
	var p = patron.test(te);	
	//alert(p);
	return p;
    } 
</script> 
<script> 
    function detailssubmit() { 
        alert("Your details were Submitted"); 
    } 
</script> 
  
</html> 
