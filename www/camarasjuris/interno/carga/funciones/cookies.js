// JavaScript Document

function grabarCookie(c_name,value,exdays){
	 
	var exdate=new Date();
	exdate.setDate(exdate.getDate() + exdays);
	var c_value=escape(value) + ((exdays==null) ? "" : "; expires="+exdate.toUTCString());
	//var x = c_name + "=" + c_value; alert(x); return;
	document.cookie=c_name + "=" + c_value;
	document.getElementById('f1').action = "carga.php";
	document.getElementById('f1').submit();
	return;	
}

function checkCookie(){
	var username = "";
	username=leerCookie("usuario");
  	if(username!=null && username!=""){return username; }
	else{return false;}  	
}

function leerCookie(c_name){
	var i,x,y,ARRcookies=document.cookie.split(";");
	for (i=0;i<ARRcookies.length;i++){
		x=ARRcookies[i].substr(0,ARRcookies[i].indexOf("="));
  		y=ARRcookies[i].substr(ARRcookies[i].indexOf("=")+1);
	  	x=x.replace(/^\s+|\s+$/g,"");
  		if (x==c_name){
			return unescape(y);
		}
	}
}

