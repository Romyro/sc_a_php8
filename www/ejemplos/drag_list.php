<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
<link rel="Stylesheet" href="/ejemplos/drag_list_files/div_mov.css" type="text/css">
<!--http://www.pagecolumn.com/javascript/drag_list.htm-->
</head>

<body>

<ul id="mio" class="mio">
	<li id="li1">uno - <a onClick="sube(this)">sube</a> <a id="a01" onClick="baja(this)">baja</a> </li>
	<li id="li2">dos - <a onClick="sube(this)">sube</a> <a id="a02" onClick="baja(this)">baja</a> </li>
	<li id="li3">tres - <a onClick="sube()">sube</a> <a id="a03" onClick="baja(this)">baja</a> </li>
	<li id="li3">cuatro - <a onClick="sube()">sube</a> <a onClick="baja()">baja</a> </li>
	<li id="li3">cinco - <a onClick="sube()">sube</a> <a onClick="baja()">baja</a> </li>
</ul>

<script>
function baja(t){
	var g = t.id
	alert(g)
}



</script>


<div class="cont">
	<ul id="demo1">
		<li>List0</li>
		<li>List1</li>
		<li>List2</li>
		<li>List3</li>
		<li>List4</li>	
	</ul>
</div>


<div class="contx">
	<ul id="dex">
		<li>List0</li>
		<li>List1</li>
		<li>List2</li>
		<li>List3</li>
		<li>List4</li>
	</ul>
</div>
    
<script>

function addEvent ( obj, type, fn ) {
  if ( obj.attachEvent ) {
    obj["e"+type+fn] = fn;
    obj[type+fn] = function() { obj["e"+type+fn]( window.event ); }
    obj.attachEvent( "on"+type, obj[type+fn] );
  } else
    obj.addEventListener( type, fn, false );
}

function removeEvent ( obj, type, fn ) {
      if ( obj.detachEvent ) {
        obj.detachEvent( "on"+type, obj[type+fn] );
		    obj[type+fn] = null;
      } else
        obj.removeEventListener( type, fn, false );
}

Function.prototype.bind = function(obj) {
    var _method = this;
    return function() {
        return _method.apply(obj, arguments);
    };    
}

function getstyle(elem, prop) {
	if(document.defaultView){
		return document.defaultView.getComputedStyle(elem, null).getPropertyValue(prop);
	}else if(elem.currentStyle){
		var prop = prop.replace(/-(\w)/gi, function($0,$1){return $1.toUpperCase(); });
		return elem.currentStyle[prop];
	}else return null;
}
	
function $(id) { 
    var $ =  (typeof id  =="string") ? document.getElementById(id) : id;
    this.start ={};
    $.start = function() {
        var left = getstyle($,"left");
	    var top =  getstyle($,"top");	 
	    $.start.left = (left=="auto") ? 0 : parseInt(left);
	    $.start.top = (top=="auto") ? 0 : parseInt(top);
    }

    $.move = function(settings,callbk) {
    var _this = this;var t;
    var left = getstyle(this,"left");
	var top =  getstyle(this,"top");	 
	this.start.left = (left=="auto") ? 0 : parseInt(left);
	this.start.top = (top=="auto") ? 0 : parseInt(top);    
    if(settings.to.top == _this.start.top) { // x 
    	var descend = (settings.to.left>_this.start.left) ? false : true;         
        var s = Math.min(_this.start.left,settings.to.left); 
        var d = Math.max(_this.start.left,settings.to.left); 
		for (i = s; i <= d; i++){
			(function(j){
				var delay = (descend==true) ? (d-j)*settings.delay/(d - s) : (j-s)*settings.delay/(d - s);
				setTimeout(function(){ 
						_this.style.left = j+"px"; 
						if (descend==false&&j==d&&callbk!=undefined) {callbk.call(_this);} 
                    	else if (descend==true&&callbk!=undefined&&j==s) {callbk.call(_this);} 
				},delay); 
              })(i); 
         } 
	}else if (settings.to.left == _this.start.left) {  // y 
        var descend = (settings.to.top>_this.start.top) ? false : true;
        var s = Math.min(_this.start.top,settings.to.top);
        var d = Math.max(_this.start.top,settings.to.top);      
        var el = document.getElementById("re");
        for (i = s; i <= d; i++) {
          (function(j) {
                var delay = (descend==true) ? (d-j)*settings.delay/(d - s) : (j-s)*settings.delay/(d - s); 
                 setTimeout(function() {  
				 	_this.style.top = j+"px";
                    if (descend==false&&j==d&&callbk!=undefined) {callbk.call(_this);}
                    else if (descend==true&&callbk!=undefined&&j==s) {callbk.call(_this);}
                 },delay);
            })(i); 
        }
    }else {
        var descend = (settings.to.left>_this.start.left) ? false : true;
        var s = Math.min(_this.start.left,settings.to.left);
        var d = Math.max(_this.start.left,settings.to.left);
        var k = (settings.to.top - _this.start.top)/(settings.to.left - _this.start.left);
        var b = settings.to.top  - k*settings.to.left;        
            for (i = s; i <= d; i++) {
              (function(j) {
                    var delay = (descend==true) ? (d-j)*settings.delay/(d - s) : (j-s)*settings.delay/(d - s); 
                      setTimeout(function() {  
                         _this.style.left = j+"px";
                          _this.style.top = k*j+b+"px";
                          if (descend==false&&j==d&&callbk!=undefined) {callbk.call(_this);}
                          else if (descend==true&&callbk!=undefined&&j==s) {callbk.call(_this);}
                          },delay);
                         
                })(i); 
            }
    }
};

    
    $.drag = function(){this.onmousedown = this._mouseDown.bind(this); };
    

    $._mouseDown = function(e) {
		    e = e || window.event;	
		    this.onselectstart=function(){return false};
    		this.start();
		    this._event_docMouseMove = this._docMouseMove.bind(this);		
		    this._event_docMouseUp = this._docMouseUp.bind(this);	    		
		    addEvent(document, 'mousemove', this._event_docMouseMove);	
		    	 
    		if (this.onstart) this.onstart();	  
    		  
		    this.x = e.clientX||e.PageX;
		    
		    this.y = e.clientY||e.pageY;
    		this.left = this.start.left;
    		this.top =this.start.top;
		   
 		    addEvent(document, 'mouseup', this._event_docMouseUp);
            
            return false;	
        };
        
    $._docMouseMove = function(e) {
           
	        this.setValuesClick(e);	   
	         if (this.ondrag) 
	         this.ondrag();
        };
        
    $._docMouseUp = function(e) {
     if (this.onstop&&this.parentNode.id!="demo")  this.onstop();
     removeEvent(document, 'mousemove', this._event_docMouseMove);
             
     removeEvent(document, 'mouseup', this._event_docMouseUp);   
    };
     
    $.setValuesClick = function(e){ 
        
        this.mouseX = e.clientX||0;
        this.mouseY = e.clientY||0;
	    this.X = this.left+ this.mouseX - this.x;	
	    this.Y = this.top + this.mouseY - this.y;
	    this.style.left = this.X+"px";
	    this.style.top = this.Y +"px";		    
    };

    return $;  
}


function draglist() {

}

draglist.prototype = {

dragX: function(lists) {
 
 var widthli = lists[0].offsetWidth;
 for (i=0;i<lists.length;i++) {
     $(lists[i]).drag();
     
     $(lists[i]).onstart = function(){
     index = getIndex(lists,this);
     }
     
      $(lists[i]).ondrag = function() {
            this.style.zIndex =100; 
            n = parseInt(this.X/widthli);
            fh = (this.X>0) ? -1 : 1; 
            var yu = this.X % widthli;
             
            if (yu <widthli/2) {
		           if (index+n< lists.length&&index+n>-1&&lists[index+n].style.left=="0px"&&n!=0) {
		              lists[index+n].style.left = fh*widthli+"px"; 
		           }         	
		           else {
                       if (fh==1&&index+n>0) lists[index+n-1].style.left = "0px";
                       if (fh==-1&&index+n+1<lists.length) lists[index+n+1].style.left = "0px";	   
		           }	
            }
      }
      //dragend
      $(lists[i]).onstop = function() {
             this.style.zIndex =1;   
             if (n==undefined) return;
             if (fh==1) { 
                 if (index+n<0) {   
                     this.parentNode.insertBefore(this, lists[0]);
                     this.style.left =(this.X +index*widthli)+"px"; }
                 else {
                     this.parentNode.insertBefore(this, lists[index+n]);
                     this.style.left = (this.X - n*widthli)+"px"; }
                 }
             else if (fh==-1) {
                 if (index+n+1>lists.length-1) { 
                     this.parentNode.appendChild(this);
                     this.style.left = (this.X-(lists.length-1-index)*widthli)+"px";
                 }
                 else {
                 this.parentNode.insertBefore(this, lists[index+n+1]);
                 this.style.left = (this.X - n*widthli)+"px";}
             }
              
             for (i=0;i<lists.length;i++) {
                if (this!=lists[i]) lists[i].style.left = "0px";
             }

             n=undefined;
             this.move({delay:200,to:{left:0,top:0}},function(){
                 this.style.left = "0px";
                 this.style.top = "0px";    
            });

            }
 }

},

dragY: function(lists) {
 
    var heightli = lists[0].offsetHeight;
    for (i=0;i<lists.length;i++) {
        $(lists[i]).drag();
        $(lists[i]).onstart = function(){
        index = getIndex(lists,this);
        }

        $(lists[i]).ondrag = function() {
            this.style.zIndex =100; 
            n = parseInt(this.Y/heightli);
            fh = (this.Y>0) ? -1 : 1; 
            var yu = this.Y % heightli; 
            if (yu <heightli/2) {
		           if (index+n< lists.length&&index+n>-1&&lists[index+n].style.top=="0px"&&n!=0) {
		              lists[index+n].style.top = fh*heightli+"px"; 
		           }         	
		           else {
                       if (fh==1&&index+n>0) lists[index+n-1].style.top = "0px";
                       if (fh==-1&&index+n+1<lists.length) lists[index+n+1].style.top = "0px";	   
		           }	
            }
        }
            
            //dragend
        $(lists[i]).onstop = function() {
             this.style.zIndex =1;   
             if (n==undefined) return;
             if (fh==1) { 
                 if (index+n<0) {   
                     this.parentNode.insertBefore(this, lists[0]);
                     this.style.top =(this.Y +index*heightli)+"px"; }
                 else {
                     this.parentNode.insertBefore(this, lists[index+n]);
                     this.style.top = (this.Y - n*heightli)+"px"; }
                 }
             else if (fh==-1) {
                 if (index+n+1>lists.length-1) { 
                     this.parentNode.appendChild(this);
                     this.style.top = (this.Y-(lists.length-1-index)*heightli)+"px";
                 }
                 else {
                 this.parentNode.insertBefore(this, lists[index+n+1]);
                 this.style.top = (this.Y - n*heightli)+"px";}
             }
              
             for (i=0;i<lists.length;i++) {
                if (this!=lists[i]) lists[i].style.top = "0px";
             }

             n=undefined;
             this.move({delay:200,to:{left:0,top:0}},function(){
                 this.style.left = "0px";
                 this.style.top = "0px";    
            });

            }
           //stopend
        }
        //list end
    },//method end
    
dragYY: function(lists) {
    
    
	for (i=0;i<lists.length;i++) {
		$(lists[i]).drag();
	    lists[i].style.top = "0px";
        $(lists[i]).onstart = function(){
			index = getIndex(lists,this);
			
        }
         var _n =0; var n;var h;
        $(lists[i]).ondrag = function() {
			var heightli = lists[0].offsetHeight;
			this.style.zIndex =100; 
            fh = (this.Y>0) ? -1 : 1; 
           
            n = getindexbyheight(fh,index,lists,lists[i],this.Y)[0];
            h = getindexbyheight(fh,index,lists,lists[i],this.Y)[1];
			if (n==undefined) return;
            if (n!=_n) {
				 if (index+n< lists.length&&index+n>-1&&lists[index+n].style.top=="0px") {
					   lists[index+n].style.top = fh*this.offsetHeight+"px"; }
				 else {
                       if (fh==1&&index+n>0) lists[index+n-1].style.top = "0px";
                       if (fh==-1&&index+n+1<lists.length) lists[index+n+1].style.top = "0px";	   
		           }
             _n = n;
            }
        
        }//drag end
        
         $(lists[i]).onstop = function() {
         
         this.style.zIndex =1;   
             if (n==undefined) return;
             if (fh==1) { 
                 if (index+n<0) {   
                     this.parentNode.insertBefore(this, lists[0]);
                  }
                 else 
                     this.parentNode.insertBefore(this, lists[index+n]);
                     this.style.top =(this.Y -h-this.offsetHeight)+"px"; 
                 }
             else if (fh==-1) {
                 if (index+n+1>lists.length-1) { 
                     this.parentNode.appendChild(this); 
                 }
                 else
                    this.parentNode.insertBefore(this, lists[index+n+1]);
                        this.style.top = (this.Y - h+this.offsetHeight)+"px";
             }
              
             for (i=0;i<lists.length;i++) {
                if (this!=lists[i]) lists[i].style.top = "0px";
             }

             n=undefined;
           this.move({delay:200,to:{left:0,top:0}},function(){
              this.style.left = "0px";
              this.style.top = "0px";    
           });

         }
        

	} //listend
  }    
}


//var lists = document.getElementById("demo").getElementsByTagName("LI");
var lists1 = document.getElementById("demo1").getElementsByTagName("LI");

var lists2 = document.getElementById("dex").getElementsByTagName("LI");
//var listt =  document.getElementById("dem2").getElementsByTagName("LI");

var dg = new draglist();

//dg.dragY(lists);
dg.dragY(lists1);

dg.dragX(lists2);
//dg.dragYY(listt);

function cal(){
    
    for (i=0;i<listt.length;i++) {

    document.getElementById("res").innerHTML += "List"+i + ",  offsetHeight:"+listt[i].offsetHeight+",  top: "+ listt[i].style.top+"<br>";
    }

}

function getindexbyheight(fh,ind,arry,elem,y) {
	var h = 0; 
	if (fh==-1) {
		for (var i=ind; i < arry.length; i++) {
		   h += arry[i].offsetHeight;
		   if (h-y>arry[i].offsetHeight) return [i-ind-1,h-arry[i].offsetHeight];
		}
		return [i-ind-1,h];	
	}
	else if (fh==1){
		for (var i=ind; i >-1; i--) {
			h -= arry[i].offsetHeight;
			if (h-y<-arry[i].offsetHeight/2)  return [i-ind,h];
		}
		return [i-ind,h];	
	}
	
}
 
function getIndex(arry,elem) {
	for (var i=0; i < arry.length; i++) {
		if (arry[i] == elem) {
		return i;
		}
	}
} 
</script>
</body>
</html>
