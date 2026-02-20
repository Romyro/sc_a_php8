
function $(element) {
	var element = document.getElementById(element);
  	return element;
}
//--CREAR INSTANCIA AJAX
var ajax;
var ajax2;
function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}

function abortarAjax(){	
	if(ajax){ajax.abort(); ajax = ""; }
	if(ajax2){ajax2.abort(); ajax2 = ""; }	
	return;
}


String.prototype.trim = function(){
	var s = this.replace(/^\s+|\s+$/g,"");
	s = s.replace(/\s{2,}/g," ");	
	return s;
}

String.prototype.guionUTF8 = function(){
	var s = this.replace(/—/gi,"-");
	s = s.replace(/–/gi,"-");
	s = s.replace(/“/gi,"\"");
	s = s.replace(/”/gi,"\"");
	s = s.replace(/&eacute;/gi,"ι");
	return s;
}

String.prototype.normal = function(){
	var l = this.length;
	var s = this;
	for(i=0; i<l;i++){
		s = s.charAt(i)
		//var s = this.replace(/&eacute;/gi,"ι");
		/*s.replace(/&zwnj;/gi,"?");
		s.replace(/&zwnj;/gi,"?");
		s.replace(/&zwj;/gi,"?");
		s.replace(/&lrm;/gi,"?");
		s.replace(/&rlm;/gi,"?");
		s.replace(/&shy;/gi,"­");
		s.replace(/&ndash;/gi,"–");
		s.replace(/&mdash;/gi,"—");
		s.replace(/&ensp;/gi," ");
		s.replace(/&emsp;/gi," ");
		s.replace(/&thinsp;/gi,"?");
		s.replace(/&quot;/gi,'"');
		s.replace(/&amp;/gi,"&");
		//s.replace(/&circ;/gi,"");
		s.replace(/&iexcl;/gi,"΅");
		s.replace(/&brvbar;/gi,"¦");
		//s.replace(/&uml;/gi,"¨");
		//s.replace(/&macr;/gi,"―");
		//s.replace(/&acute;/gi,"΄");
		//s.replace(/&cedil;/gi,"Έ");
		s.replace(/&iquest;/gi,"Ώ");
		//s.replace(/&tilde;/gi,"");
		//s.replace(/&lsquo;/gi,"‘");
		s.replace(/&rsquo;/gi,"’");
		s.replace(/&sbquo;/gi,"‚");
		s.replace(/&ldquo;/gi,"“");
		s.replace(/&rdquo;/gi,"”");
		s.replace(/&bdquo;/gi,"„");
		s.replace(/&lsaquo;/gi,"‹");
		s.replace(/&rsaquo;/gi,"›");
		s.replace(/&lt;/gi,"<");
		s.replace(/&gt;/gi,">");
		//s.replace(/&plusmn;/gi,"±");
		s.replace(/&laquo;/gi,"«");
		s.replace(/&raquo;/gi,"»");
		//s.replace(/&times;/gi,"Χ");
		s.replace(/&divide;/gi,"χ");
		/*s.replace(/&cent;/gi,"Ά");
		s.replace(/&pound;/gi,"£");
		s.replace(/&curren;/gi,"¤");
		s.replace(/&yen;/gi,"¥");
		s.replace(/&sect;/gi,"§");
		s.replace(/&copy;/gi,"©");
		s.replace(/&not;/gi,"¬");
		s.replace(/&reg;/gi,"®");
		s.replace(/&deg;/gi,"°");
		s.replace(/&micro;/gi,"µ");
		s.replace(/&para;/gi,"¶");
		s.replace(/&middot;/gi,"·");
		s.replace(/&dagger;/gi,"†");
		s.replace(/&Dagger;/gi,"‡");
		s.replace(/&permil;/gi,"‰");
		s.replace(/&euro;/gi,"€");
		s.replace(/&frac14;/gi,"Ό");
		s.replace(/&frac12;/gi,"½");
		s.replace(/&frac34;/gi,"Ύ");
		s.replace(/&sup1;/gi,"Ή");
		s.replace(/&sup2;/gi,"²");
		s.replace(/&sup3;/gi,"³");
		s.replace(/&ordf;/gi,"ª");*/
		s.replace(/&Aacute;/gi,"Α");
		s.replace(/&aacute;/gi,"α");
	/*	s.replace(/&Agrave;/gi,"ΐ");
		s.replace(/&agrave;/gi,"ΰ");
		s.replace(/&Acirc;/gi,"Β");
		s.replace(/&acirc;/gi,"β");
		s.replace(/&Auml;/gi,"Δ");
		s.replace(/&auml;/gi,"δ");
		s.replace(/&Atilde;/gi,"Γ");
		s.replace(/&atilde;/gi,"γ");
		s.replace(/&Aring;/gi,"Ε");
		s.replace(/&aring;/gi,"ε");
		s.replace(/&AElig;/gi,"Ζ");
		s.replace(/&aelig;/gi,"ζ");
		s.replace(/&Ccedil;/gi,"Η");
		s.replace(/&ccedil;/gi,"η");
		s.replace(/&ETH;/gi,"Π");
		s.replace(/&eth;/gi,"π");
	*/	s.replace(/&Eacute;/gi,"Ι");
		s.replace(/&eacute;/gi,"ι");
	/*	s.replace(/&Egrave;/gi,"Θ");
		s.replace(/&egrave;/gi,"θ");
		s.replace(/&Ecirc;/gi,"Κ");
		s.replace(/&ecirc;/gi,"κ");
		s.replace(/&Euml;/gi,"Λ");
		s.replace(/&euml;/gi,"λ");
	*/	s.replace(/&Iacute;/gi,"Ν");
		s.replace(/&iacute;/gi,"ν");
	/*	s.replace(/&Igrave;/gi,"Μ");
		s.replace(/&igrave;/gi,"μ");
		s.replace(/&Icirc;/gi,"Ξ");
		s.replace(/&icirc;/gi,"ξ");
		s.replace(/&Iuml;/gi,"Ο");
		s.replace(/&iuml;/gi,"ο");
	*/	s.replace(/&Ntilde;/gi,"Ρ");
		s.replace(/&ntilde;/gi,"ρ");
		s.replace(/&ordm;/gi,"Ί");
		s.replace(/&Oacute;/gi,"Σ");
		s.replace(/&oacute;/gi,"σ");
	/*	s.replace(/&Ograve;/gi,"Ò");
		s.replace(/&ograve;/gi,"ς");
		s.replace(/&Ocirc;/gi,"Τ");
		s.replace(/&ocirc;/gi,"τ");
		s.replace(/&Ouml;/gi,"Φ");
		s.replace(/&ouml;/gi,"φ");
		s.replace(/&Otilde;/gi,"Υ");
		s.replace(/&otilde;/gi,"υ");
		/*s.replace(/&Oslash;/gi,"Ψ");
		s.replace(/&oslash;/gi,"ψ");
		s.replace(/&OElig;/gi,"");
		s.replace(/&oelig;/gi,"");
		s.replace(/&Scaron;/gi,"");
		s.replace(/&scaron;/gi,"");
		s.replace(/&szlig;/gi,"ί");
		s.replace(/&THORN;/gi,"ή");
		s.replace(/&thorn;/gi,"ώ");
	*/	s.replace(/&Uacute;/gi,"Ϊ");
		s.replace(/&uacute;/gi,"ϊ");
	/*	s.replace(/&Ugrave;/gi,"Ω");
		s.replace(/&ugrave;/gi,"ω");
		s.replace(/&Ucirc;/gi,"Ϋ");
		s.replace(/&ucirc;/gi,"ϋ");
		s.replace(/&Uuml;/gi,"ά");
		s.replace(/&uuml;/gi,"ό");
		/*s.replace(/&Yacute;/gi,"έ");
		s.replace(/&yacute;/gi,"ύ");
		s.replace(/&yuml;/gi,"ÿ");
		s.replace(/&Yuml;/gi,"");
		s.replace(/&nbsp;/gi,"");*/
	}
	return s;
}

//FUNCION PARA INGRESAR SOLAMENTE NUMEROS
var nav4 = window.Event ? true : false;
function acceptNum(evt){	
	// NOTE: Backspace = 8, Enter = 13, '0' = 48, '9' = 57	
	var key = nav4 ? evt.which : evt.keyCode;	
	if(!(key <= 13 || (key >= 48 && key <= 57))){
		alert("Ingresar sσlo nϊmeros.\n");
	}
	   return (key <= 13 || (key >= 48 && key <= 57));
}

function completaCeros(c,n){//c=cadena; n=longitud final
	//alert(c);
	var long = c.length;
	var t = n-long;
	var i=0;
	//alert(i);
	if(long==n){return c;}
	else{
		var agrega = "";
		for(i;i<t;i++){agrega+="0";}		
		c = agrega + c;
		return c;
	}	
}

//FUNCIONES PARA PODER SELECCIONAR NEGRITA, SUBRAYADO E ITALICA
function instag(tag){
	var input = document.getElementById('txtVoces');
	if(tag=="e"){
		tag = 'br';
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		input.value = input.value.substr(0, start) + '' + insText + '<'+tag+'>'+ input.value.substr(end);
		input.focus();
		input.setSelectionRange(start+2+tag.length+insText.length+3+tag.length,start+2+tag.length+insText.length+3+tag.length);
		return;
	}
	if(typeof document.selection != 'undefined' && document.selection) {
		var str = document.selection.createRange().text;
		input.focus();
		var sel = document.selection.createRange();
		sel.text = "<" + tag + ">" + str + "</" +tag+ ">";
		sel.select();
		return;
	}else if(typeof input.selectionStart != 'undefined'){
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		input.value = input.value.substr(0, start) + '<'+tag+'>' + insText + '</'+tag+'>'+ input.value.substr(end);
		input.focus();
		input.setSelectionRange(start+2+tag.length+insText.length+3+tag.length,start+2+tag.length+insText.length+3+tag.length);
		return;
	}else{
		input.value+=' <'+tag+'>Reemplace este texto</'+tag+'>';
		return;
	}
}


function replaceChars(str) { 
  var reemplazar = new Array("&euro;","&lsquo;","&rsquo;","&rsquo;","&ldquo;","&rdquo;","&ndash;","&mdash;","&iexcl;","&cent;","&pound;","&pound;","&curren;","&yen;","&brvbar;","&sect;","&uml;","&copy;","&ordf;","&laquo;","&not;","­","&reg;","&macr;","&deg;","&plusmn;","&sup2;","&sup3;","&acute;","&micro;","&para;","&middot;","&cedil;","&sup1;","&ordm;","&raquo;","&frac14;","&frac12;","&frac34;","&iquest;","&Agrave;","&Aacute;","&Acirc;","&Atilde;","&Auml;","&Aring;","&AElig;","&Ccedil;","&Egrave;","&Eacute;","&Ecirc;","&Euml;","&Igrave;","&Iacute;","&Icirc;","&Iuml;","&ETH;","&Ntilde;","&Ograve;","&Oacute;","&Ocirc;","&Otilde;","&Ouml;","&times;","&Oslash;","&Ugrave;","&Uacute;","&Ucirc;","&Uuml;","&Yacute;","&THORN;","&szlig;","&agrave;","&aacute;","&acirc;","&atilde;","&auml;","&aring;","&aelig;","&ccedil;","&egrave;","&eacute;","&ecirc;","&euml;","&igrave;","&iacute;","&icirc;","&iuml;","&eth;","&ntilde;","&ograve;","&oacute;","&ocirc;","&otilde;","&ouml;","&divide;","&oslash;","&ugrave;","&uacute;","&ucirc;","&uuml;","&uuml;","&yacute;","&thorn;","&yuml;");
   var por = new Array("€","‘","’","’","“","”","–","—","΅","Ά","£","£","¤","¥","¦","§","¨","©","ª","«","¬","­","®","―","°","±","²","³","΄","µ","¶","·","Έ","Ή","Ί","»","Ό","½","Ύ","Ώ","ΐ","Α","Β","Γ","Δ","Ε","Ζ","Η","Θ","Ι","Κ","Λ","Μ","Ν","Ξ","Ο","Π","Ρ","Ò","Σ","Τ","Υ","Φ","Χ","Ψ","Ω","Ϊ","Ϋ","ά","έ","ή","ί","ΰ","α","β","γ","δ","ε","ζ","η","θ","ι","κ","λ","μ","ν","ξ","ο","π","ρ","ς","σ","τ","υ","φ","χ","ψ","ω","ϊ","ϋ","ό","ό","ύ","ώ","ÿ");
  for (var i=0; i<reemplazar.length; i++) {
     str = str.replace(reemplazar[i], por[i]);
  }
  return str;
} 

/*
function replaceCharacters(html) {

	// Special characters and their HTML equivelent
	var set = [
		["€","‘","’","’","“","”","–","—","΅","Ά","£","£","¤","¥","¦","§","¨","©","ª","«","¬","­","®","―","°","±","²","³","΄","µ","¶","·","Έ","Ή","Ί","»","Ό","½","Ύ","Ώ","ΐ","Α","Β","Γ","Δ","Ε","Ζ","Η","Θ","Ι","Κ","Λ","Μ","Ν","Ξ","Ο","Π","Ρ","Ò","Σ","Τ","Υ","Φ","Χ","Ψ","Ω","Ϊ","Ϋ","ά","έ","ή","ί","ΰ","α","β","γ","δ","ε","ζ","η","θ","ι","κ","λ","μ","ν","ξ","ο","π","ρ","ς","σ","τ","υ","φ","χ","ψ","ω","ϊ","ϋ","ό","ό","ύ","ώ","ÿ"],
		["&euro;","&lsquo;","&rsquo;","&rsquo;","&ldquo;","&rdquo;","&ndash;","&mdash;","&iexcl;","&cent;","&pound;","&pound;","&curren;","&yen;","&brvbar;","&sect;","&uml;","&copy;","&ordf;","&laquo;","&not;","­","&reg;","&macr;","&deg;","&plusmn;","&sup2;","&sup3;","&acute;","&micro;","&para;","&middot;","&cedil;","&sup1;","&ordm;","&raquo;","&frac14;","&frac12;","&frac34;","&iquest;","&Agrave;","&Aacute;","&Acirc;","&Atilde;","&Auml;","&Aring;","&AElig;","&Ccedil;","&Egrave;","&Eacute;","&Ecirc;","&Euml;","&Igrave;","&Iacute;","&Icirc;","&Iuml;","&ETH;","&Ntilde;","&Ograve;","&Oacute;","&Ocirc;","&Otilde;","&Ouml;","&times;","&Oslash;","&Ugrave;","&Uacute;","&Ucirc;","&Uuml;","&Yacute;","&THORN;","&szlig;","&agrave;","&aacute;","&acirc;","&atilde;","&auml;","&aring;","&aelig;","&ccedil;","&egrave;","&eacute;","&ecirc;","&euml;","&igrave;","&iacute;","&icirc;","&iuml;","&eth;","&ntilde;","&ograve;","&oacute;","&ocirc;","&otilde;","&ouml;","&divide;","&oslash;","&ugrave;","&uacute;","&ucirc;","&uuml;","&uuml;","&yacute;","&thorn;","&yuml;"]
	];

	// Replace each instance of one of the above special characters with it's HTML equivelent
	if (html) {
		for(var j = 0; j < set[0].length; j++){
			html = html.replace(eval("/"+set[0][j]+"/g"),set[1][j]);
		}
	}

	// Return the HTML or an empty string if no HTML was supplied
	return html || "";
}


/*
// removes empty tags and tags with only non-breaking-spaces unlimited levels
function removeEmptyTags(html) {
var re = /<[^(>|\/)]+>[ | ]*<\/[^>]+>/gi;
while(re.test(html)) {
html = html.replace(re,"");
while(re.test(html)) {
html = html.replace(re,"");
}
}
return html;
}
/*
// replaceAbsoluteUrls(): replaces absolute URL's with relative urls
// assuming the editor is in a level equal-to or above the image.
function replaceAbsoluteUrls(html) {
var docLoc = document.location.toString();
docLoc = docLoc.substring(0,docLoc.lastIndexOf("/")+1);
docLoc = docLoc.replace(/\//gi,"\\\/");
var re = eval("/"+docLoc+"/gi");
return html.replace(re, "");
}
/*
// replaceTags(): replace tags for better formatting
// set: [[tag,replacement],[tag,replacm....
function replaceTags(set, html) {
var re;
for(var i = 0; i < set.length; i++) {
re = eval("/(<[\/]{0,1})"+set[i][0]+">/gi");
html=html.replace(re,"$1"+set[i][1]+">");
}
return html
}
/*
// codeSweeper(): apply several code-modifications
function codeSweeper() {
var html = doc.innerHTML;
if (html) html = replaceCharacters(html);
if (html) html = replaceAbsoluteUrls(html);
// if (html) html = removeEmptyTags(html)
if (html) html = replaceTags([["strong","B"],["em","I"]],html);
return html;
}

/*
function inslink(){
	var input = document.form1.contenido;
	if(typeof document.selection != 'undefined' && document.selection) {
		var str = document.selection.createRange().text;
		input.focus();
		var my_link = prompt("Enter URL:","http://");
		if (my_link != null) {
			if(str.length==0){
				str=my_link;
			}
			var sel = document.selection.createRange();
			sel.text = "[a href=\"" + my_link + "\"]" + str + "[/a]";
			sel.select();
		}
		return;
	}else if(typeof input.selectionStart != 'undefined'){
		var start = input.selectionStart;
		var end = input.selectionEnd;
		var insText = input.value.substring(start, end);
		var my_link = prompt("Enter URL:","http://");
		if (my_link != null) {
			if(insText.length==0){
				insText=my_link;
			}
		input.value = input.value.substr(0, start) +"[a href=\"" + my_link +"\"]" + insText + "[/a]"+ input.value.substr(end);
		input.focus();
		input.setSelectionRange(start+11+my_link.length+insText.length+4,start+11+my_link.length+insText.length+4);
		}
		return;
	}else{
		var my_link = prompt("Ingresar URL:","http://");
		var my_text = prompt("Ingresar el texto del link:","");
		input.value+=" [a href=\"" + my_link + "\"]" + my_text + "[/a]";
		return;
	}
}



/*
UTF8 = {
	encode: function(s){
		for(var c, i = -1, l = (s = s.split("")).length, o = String.fromCharCode; ++i < l;
			s[i] = (c = s[i].charCodeAt(0)) >= 127 ? o(0xc0 | (c >>> 6)) + o(0x80 | (c & 0x3f)) : s[i]
		);
		return s.join("");
	},
	decode: function(s){
		for(var a, b, i = -1, l = (s = s.split("")).length, o = String.fromCharCode, c = "charCodeAt"; ++i < l;
			((a = s[i][c](0)) & 0x80) &&
			(s[i] = (a & 0xfc) == 0xc0 && ((b = s[i + 1][c](0)) & 0xc0) == 0x80 ?
			o(((a & 0x03) << 6) + (b & 0x3f)) : o(128), s[++i] = "")
		);
		return s.join("");
	}
};

/*
UTF8.encode(s: String): String
    		Converts from ANSI to UTF-8
			s - string to be converted
	
UTF8.decode(s: String): String
    		Converts from UTF-8 to ANSI
			s - string to be converted
			
			
EJEMPLO
var s = "aαινσϊe";
var s = "—";

document.write(
    ('UTF8.encode("' + s + '") = ').bold(), UTF8.encode(s), "<br />",
    ('UTF8.decode(UTF8.encode("' + s + '"))) = ').bold(), UTF8.decode(UTF8.encode(s))
);
*/