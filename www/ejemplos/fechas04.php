<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-2">
<title>Documento Sin título</title>
<style>
body {
  margin: 2rem;
}

input {
  padding: 0.25rem 0.5rem;
  font-size: 1rem;
}
</style>
</head>

<body>
<input type="text" id="txtDateOfBirth" >
<!--<input
    type="text"
    name="date"
    placeholder="dd/mm/yyyy"
    onkeyup="
        var v = this.value;
        if (v.match(/^\d{2}$/) !== null) {
            this.value = v + '/';
        } else if (v.match(/^\d{2}\/\d{2}$/) !== null) {
            this.value = v + '/';
        }"
    maxlength="10"
>-->

<script type="text/javascript" language="javascript">
     
document.getElementById("txtDateOfBirth").onkeypress = NumerosFecha;
document.getElementById("txtDateOfBirth").onkeyup = ValidaFecha;

function ValidaFecha(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	
	var cadena = o.value;
	var largo = cadena.length; //alert(largo)
	var dd = "";
	//if(largo == 2){dd = cadena;}
	
	if((largo == 2 || largo == 5) && tecla!=8){o.value = cadena + "/"; }
	if(largo==10){FormatoFecha(cadena);  }
}




function NumerosFecha(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var cadena = o.value;	
	var largo = cadena.length;
	var patron = "";
	if(cadena == "" || largo == 1 ){
		patron = /^[0123]+$/; 
		cadena+= te;
	}
	
	if(largo=>1){
		if(cadena.length==2){patron = /^0[1-9]|[12][0-9]|3[01]+$/;} 
		if(cadena.length>2){
			var F = cadena.split("/");
			if(F.length == 2){
				if(F[1]==""){
					cadena = te;
					patron = /^[01]+$/;
				}else{
					cadena = F[1] + te;
					patron =/^0[1-9]|1[0-2]+$/;
				}
			}//(F.length == 2)
			if(F.length == 3){				
				if(F[2]==""){
					cadena = te;
					patron = /^[12]+$/;
				
				}else{
					cadena = F[2] + te; //alert(cadena);
					if(cadena.length==2){patron = /^19|2[01]$/; }
					if(cadena.length==3){patron = /^19[0-9]|2[01][0-9]$/; }
					if(cadena.length==4){patron = /^19[0-9][0-9]|2[01][0-9][0-9]$/; 
					
					}
					if(cadena.length>4){FormatoFecha(cadena); return; }
					//patron = 
				}
			}//(F.length == 3)
		}
		
	}

	
	
	
	
	
//	patron = /^[0123456789]+$/;
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8 || tecla==32){return true; }
	return patron.test(cadena);
}








         //   function checkvaliddateformat() {  
         //       var dateofbirth = document.getElementById("txtDateOfBirth");  
		 function FormatoFecha(fe){
                var dob = fe.split('/');  
                var dd = dob[0];  
                var mm = dob[1];  
                var yy = dob[2];  
      
                if (dd == '' || mm == '' || yy == '' || isNaN(dd) || isNaN(mm) || isNaN(yy) || dd == 0 || mm == 0 || yy == 0) {  
                    alert("Invalid Date of Birth");  
                    return false;  
                }  
                else {  
                    if (dob.length != 3) {  
                        alert("Please enter Date Of Birth in (dd/mm/yyyy) format");  
                        return false;  
                    }  
                    else {  
                        if ((mm == 4 || mm == 6 || mm == 9 || mm == 11) && dd > 30) {  
                            alert("Please enter Day less than equal to 30");  
                            return false;  
                        }  
                        if ((mm == 1 || mm == 3 || mm == 5 || mm == 7 || mm == 8 || mm == 10 || mm == 12) && dd > 31) {  
                            alert("Please enter Day less than equal to 31");  
                            return false;  
                        }  
                        if (mm == 2) {  
                            var lyear = false;  
                            if ((!(yy % 4) && yy % 100) || !(yy % 400)) {  
                                lyear = true;  
                            }  
                            if ((lyear == false) && (dd >= 29)) {  
                                alert('Invalid date format in February!');  
                                return false;  
                            }  
                            if ((lyear == true) && (dd > 29)) {  
                                alert('Invalid date format in February!');  
                                return false;  
                            }  
                        }  
                        if (parseFloat(dob[1]) > 12) {  
                            alert("Please enter Month less than equal to 12");  
                            return false;  
                        }  
                        if (dob[2].length != 4) {  
                            alert("Please enter Year in Four Digit (yyyy)");  
                            return false;  
                        }  
                    }  
                }  
            }  
      
</script>
</body>
</html>
