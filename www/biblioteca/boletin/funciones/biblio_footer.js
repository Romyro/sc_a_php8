if(typeof k42 == "undefined"){k42 = false; }

if(k42 == true){
	var k42ResizeFunc;
	
	function k42Resizing(){
		clearTimeout(k42ResizeFunc);
		k42ResizeFunc = setTimeout(browserResize, 500);
	}
	
	if(window.addEventListener){window.addEventListener("resize", k42Resizing); }        	
	else if(window.attachEvent){window.attachEvent("resize", k42Resizing); }
	
}else{
	if(window.addEventListener){window.addEventListener("resize", browserResize); }  		
	else if(window.attachEvent){window.attachEvent("onresize", browserResize);   }   
}

var xbeforeResize = window.innerWidth;
var ybeforeResize = window.innerWidth;
var zbeforeResize = window.innerWidth;
var sbeforeResize = window.innerWidth;
var abeforeResize = window.innerWidth;
/*
alert("xbeforeResize " + xbeforeResize);
alert("ybeforeResize " + ybeforeResize);
alert("zbeforeResize " + zbeforeResize);
alert("sbeforeResize " + sbeforeResize);
alert("abeforeResize " + abeforeResize);
alert(window.innerWidth)
*/

function skyscraperResize(){}

function browserResize(){}

//skyscraperResize();

function open_menu() {}

function close_menu() {}




if(window.addEventListener){
	window.addEventListener("scroll", function(){fix_sidemenu(); });
	window.addEventListener("resize", function(){fix_sidemenu(); });  
	window.addEventListener("touchmove", function(){fix_sidemenu(); });  
	window.addEventListener("load", function(){fix_sidemenu(); });
} else if(window.attachEvent){
	window.attachEvent("onscroll", function(){fix_sidemenu(); });
	window.attachEvent("onresize", function(){fix_sidemenu(); });  
	window.attachEvent("ontouchmove", function(){fix_sidemenu(); });
	window.attachEvent("onload", function(){fix_sidemenu(); });
}


function fix_sidemenu() {
	var w, top;
	w = window.innerWidth || document.documentElement.clientWidth || document.body.clientWidth;	
	
	top = scrolltop();   //alert(top); 
	
	if(w < 993 && w > 600){
		if (top == 0) {
			document.getElementById("sidenav").style.top = "150px";
		}
		if (top > 0 && top < 100) {
			document.getElementById("sidenav").style.top = (150 - top) + "px";      
		}
		
		if (top > 100) {
			document.getElementById("sidenav").style.top = document.getElementById("topnav").offsetHeight + "px";
			document.getElementById("belowtopnav").style.paddingTop = "44px";
			document.getElementById("topnav").style.position = "fixed"; 
			document.getElementById("topnav").style.top = "0";
			document.getElementById("topnav").style.width = "90%";
		} else {
	  		document.getElementById("belowtopnav").style.paddingTop = "0";
	  		document.getElementById("topnav").style.position = "relative";
		}
	
		document.getElementById("leftmenuinner").style.paddingTop = "0"; //SCROLLNYTT
		
	}else {
		if (top == 0) {
	  		document.getElementById("sidenav").style.top = "150px";      
		}
		if (top > 0 && top < 66) {
	  		document.getElementById("sidenav").style.top = (150 - top) + "px";      
		}
		if (top > 66) {
	  		document.getElementById("sidenav").style.top = "44px";
	  		if (w > 992) {document.getElementById("leftmenuinner").style.paddingTop = "44px";} //SCROLLNYTT
	  		document.getElementById("belowtopnav").style.paddingTop = "100px";    
	  		document.getElementById("topnav").style.position = "fixed";
	  		document.getElementById("topnav").style.top = "0";
		} else {
	  		if (w > 992) { document.getElementById("leftmenuinner").style.paddingTop = (150 - top) + "px";} //SCROLLNYTT
	  		document.getElementById("belowtopnav").style.paddingTop = "0";
			document.getElementById("topnav").style.position = "relative";
		}
	}
}


function scrolltop(){
	var top = 0;
	if(typeof(window.pageYOffset) == "number") {
		top = window.pageYOffset;
	} else if (document.body && document.body.scrollTop) {
		top = document.body.scrollTop;
	} else if (document.documentElement && document.documentElement.scrollTop) {
		top = document.documentElement.scrollTop;
	}
	return top;
}