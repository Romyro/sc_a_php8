
///////////////////////////
//
// Funciones JQUERY
//
///////////////////////////
// OVERWRITES old selecor
jQuery.expr[':'].contains = function (a, i, m) {
    return jQuery(a).text().toUpperCase()
      .indexOf(m[3].toUpperCase()) >= 0;
};

jQuery.extend({
    highlight: function (node, re, nodeName, className) {
        if (node.nodeType === 3) {
            var match = node.data.match(re);
            if (match) {
                var highlight = document.createElement(nodeName || 'span');
                highlight.className = className || 'highlight';
                var wordNode = node.splitText(match.index);
                wordNode.splitText(match[0].length);
                var wordClone = wordNode.cloneNode(true);
                highlight.appendChild(wordClone);
                wordNode.parentNode.replaceChild(highlight, wordNode);
                return 1; //skip added node in parent
            }
        } else if ((node.nodeType === 1 && node.childNodes) && // only element nodes that have children
                !/(script|style)/i.test(node.tagName) && // ignore script and style nodes
                !(node.tagName === nodeName.toUpperCase() && node.className === className)) { // skip if already highlighted
            for (var i = 0; i < node.childNodes.length; i++) {
                i += jQuery.highlight(node.childNodes[i], re, nodeName, className);
            }
        }
        return 0;
    }
});

jQuery.fn.unhighlight = function (options) {
    var settings = { className: 'highlight', element: 'span' };
    jQuery.extend(settings, options);

    return this.find(settings.element + "." + settings.className).each(function () {
        var parent = this.parentNode;
        parent.replaceChild(this.firstChild, this);
        parent.normalize();
    }).end();
};

jQuery.fn.highlight = function (words, options) {
    var settings = { className: 'highlight', element: 'span', caseSensitive: false, wordsOnly: false };
    jQuery.extend(settings, options);
    
    if (words.constructor === String) {
        words = [words];
    }
    words = jQuery.grep(words, function(word, i){
      return word != '';
    });
    words = jQuery.map(words, function(word, i) {
      return word.replace(/[-[\]{}()*+?.,\\^$|#\s]/g, "\\$&");
    });
    if (words.length == 0) { return this; };

    var flag = settings.caseSensitive ? "" : "i";
    var pattern = "(" + words.join("|") + ")";
    if (settings.wordsOnly) {
        pattern = "\\b" + pattern + "\\b";
    }
    var re = new RegExp(pattern, flag);
    
    return this.each(function () {
        jQuery.highlight(this, re, settings.element, settings.className);
    });
};


///////////////////////////
//
// Funciones LOCALES
//
///////////////////////////

function chequeoHash() {		
	hu = window.location.search.substring(1);
	gy = hu.split("&");
	for (i=0;i<gy.length;i++) 
	{
		ft = gy[i].split("=");
		if (ft[0] == "hash") 
		{
			var hash = decodeURIComponent(ft[1]);
			window.location = "#" + hash;
			return;
		}
	}
}
	
function getQueryString(name) { 
	name = name.replace(/[\[]/, "\\\[").replace(/[\]]/, "\\\]");   
	var regexS = "[\\?&]" + name + "=([^&#]*)";   
	var regex = new RegExp(regexS);
	var results = regex.exec(window.location.search);   
	if(results == null)     
		return "";   
	else     
		return decodeURIComponent(results[1].replace(/\+/g, " ")); 
}	
	
function convertDate() {
	function pad(s) { return (s < 10) ? '0' + s : s; }
	var d = new Date(); 
	return [pad(d.getDate()), pad(d.getMonth() + 1), d.getFullYear()].join('/') + " " + [pad(d.getHours()), pad(d.getMinutes()), d.getSeconds()].join(':');
}

function Redirect(vinculo,vinculoORG) {
if (vinculo != "") {
           // alert(vinculo );
           
            if ( vinculo != null && vinculo.indexOf("eolgestion.errepar.com/") == -1 && ( vinculo.indexOf(".docxhtml") != -1 || (vinculo.indexOf("errepar.com/sitios/") != -1 && vinculo.indexOf(".docx") != -1) || ( vinculo.substr(24,5) == ".docx" ) ) ) {
	            //var vinculoLimpio = vinculo.substr(vinculo.indexOf(".docxhtml") - 17).replace("/", "");	  
	            var vinculoLimpio = vinculoORG.indexOf(".docxhtml") == -1 ? vinculoORG.substr(vinculoORG.substr(0,vinculoORG.indexOf(".docx")).lastIndexOf("/") + 1) : vinculoORG.substr(vinculoORG.substr(0,vinculoORG.indexOf(".docxhtml")).lastIndexOf("/") + 1).replace(".docxhtml",".docx");
	            //var vinculoLimpio = vinculo.substr(vinculo.lastIndexOf("/") + 1).replace("/", "").replace(".docxhtml",".docx");
	            //var urlDestino = "http://" + window.location.hostname + "/sitios/Erreius/docs/" + vinculoLimpio;
				var urlDestino = "http://" + window.location.hostname + "/sitios/Suscriptores/Pages/Redirect.aspx?k=" + vinculoLimpio;
	            //alert(urlDestino);
	            //window.top.location = urlDestino;
				window.open(urlDestino);
	            return false;
	            
			}else if(vinculo.indexOf(".pdf") != -1 && vinculo.indexOf("eolgestion.errepar.com/") != -1){
				var documento = vinculo.substring(vinculo.indexOf(".com/")+4, vinculo.length);
				//alert(documento);
				var usuario = getCookie('suscriptor');
				//alert(usuario);
				

				if(window.location.hostname.indexOf("afip") != -1){

					documento = "http://errepar.afip.gob.ar/_forms/eolAFIP.aspx?returnurl=" + documento;
				}else if(usuario!=null){
					documento = "http://eol.errepar.com/_forms/eolerreius.aspx?s=" +  usuario + "&u=" + documento + "&h=" + window.location.hostname;
				}else{
					documento = vinculo;
				}
				
				window.open(documento);
				return false;
				
			}else{
				//window.location = vinculo;
				return true;
			}
	        
        }else{ // si vinculo es vacio
            return false;
        } // fin si vinculo no es vacio
}


$(document).ready(function () {

    // inicio la busqueda de la consulta "k" (HighLight)
    resaltar();

    // incrusto el menu
    $("#menuContainer").load("../Menu/Menu.html", function(){
    	if(document.getElementById("footerErrepar") != null) { 
			$("#documento").append($("#footerErrepar").html());
		}
		if(getQueryString("wd")=="10") {
			$("#header").attr("id","headerEOL");
			$("#isoLogo").attr("id","isoLogoEOL");
			$("#decoracion").attr("id","decoracionEOL");
			$("#decoracionEOL").html("<img title=\"Cerrar sesión\" onclick=\"javascript:window.location='http://eol.errepar.com/sitios/eolbusqueda/_layouts/Signout_form.aspx'\" style=\"cursor:pointer;float:right;margin-top:4px;margin-right:4px\" src=\"/sitios/ver/Menu/img/cerrarsesion.png\" />");
			$("#documento").css("top","90px");			
		}
    });

    // seteo las variables de jquery
    $.fx.speeds._default = 500;

    // Oculto los textos anteriores
    // toggleTextoAnterior();

    // Reestructurador de vinculos
    setTimeout(function(){ chequeoHash(); } , 1500);
    
    $('#documento').click(function (event) {

        var target = (window.event) ? window.event.srcElement /* for IE */ : event.target;
        var vinculo = "";
		var vinculoORG = "";
		if(target.href != null){
            vinculo = target.href.toLowerCase();
            vinculoORG = target.attributes["href"].value;
		}else if(target.parentElement.href != null){
            vinculo = target.parentElement.href.toLowerCase();
            vinculoORG = target.parentElement.attributes["href"].value;
		}
		
		/*if(vinculoORG.lastIndexOf("/") + 1 == vinculoORG.length) {
			vinculoORG = vinculoORG.substr(0, vinculoORG.lastIndexOf("/"));
		}*/

        if (vinculo != "") {
                   
            if ( vinculo != null && vinculo.indexOf(document.location.pathname) == -1 && ( vinculo.indexOf(".docxhtml") != -1 || (vinculo.indexOf("errepar.com/sitios/") != -1 && vinculo.indexOf(".docx") != -1) || ( vinculo.substr(24,5) == ".docx" ) ) ) {
	            //var vinculoLimpio = vinculo.substr(vinculo.indexOf(".docxhtml") - 17).replace("/", "");	  
				if (vinculo.indexOf("eolgestion.errepar.com/") == -1){
	            var vinculoLimpio = vinculoORG.indexOf(".docxhtml") == -1 ? vinculoORG.substr(vinculoORG.substr(0,vinculoORG.indexOf(".docx")).lastIndexOf("/") + 1) : vinculoORG.substr(vinculoORG.substr(0,vinculoORG.indexOf(".docxhtml")).lastIndexOf("/") + 1).replace(".docxhtml",".docx");
	            //var vinculoLimpio = vinculo.substr(vinculo.lastIndexOf("/") + 1).replace("/", "").replace(".docxhtml",".docx");
	            //var urlDestino = "http://" + window.location.hostname + "/sitios/Erreius/docs/" + vinculoLimpio;
				var urlDestino = "http://" + window.location.hostname + "/sitios/Suscriptores/Pages/Redirect.aspx?k=" + vinculoLimpio;
	            //alert(urlDestino);
	            //window.top.location = urlDestino;
	            if(getQueryString("wd")=="10") { 
					if(urlDestino.indexOf("?") != -1)  {
						if (urlDestino.indexOf("#") != -1) {
							urlDestino = urlDestino.replace("#","&wd=10#");
						} else {
							urlDestino += "&wd=10"; 
						}
					} else if(urlDestino.indexOf("#") != -1) {
						urlDestino = urlDestino.replace("#","?wd=10#");
					} else {
						urlDestino += "?wd=10";
					}
	            }
				window.open(urlDestino);
	            return false;
				}else{
	            
			//}else if(vinculo.indexOf(".pdf") != -1 && vinculo.indexOf("eolgestion.errepar.com/") != -1){
			//}else if(vinculo.indexOf("eolgestion.errepar.com/") != -1){
				var documento = vinculo.substring(vinculo.indexOf(".com/")+4, vinculo.length);
				//alert(documento);
				var usuario = getCookie('suscriptor');
				//alert(usuario);
				

				if(window.location.hostname.indexOf("afip") != -1){

					documento = "http://errepar.afip.gob.ar/_forms/eolAFIP.aspx?returnurl=" + documento;
					
				}else if(usuario!=null){
					documento=documento.substring(documento.indexOf("/sitios/eolgestion/")+19);
					documento = "http://eol.errepar.com/_forms/eolerreius.aspx?s=" +  usuario + "&u=" + documento + "&h=" + window.location.hostname;
					documento=documento.replace("docxhtml","docx");
				}else{
					documento = vinculo;
				}				
				window.open(documento);
				return false;
				}
				
			}else{
				//window.location = vinculo;
				return true;
			}
	        
        }else{ // si vinculo es vacio
            return false;
        } // fin si vinculo no es vacio

    }); // fin Body Click
    
	$(".linkCorrelacion").click(function(e){
		e.preventDefault();
		var host = "http://" + window.location.hostname;
		var target = this;
		var link = target.href;
		var urlDestino = link.substr(0, link.indexOf(".html")) + ".html";
		var hostLink = urlDestino.substr(0, urlDestino.indexOf("/sitios"));
		if(host == "http://erreiusgestion.errepar.com" && hostLink == "http://eolgestion.errepar.com" || host == "http://erreius.errepar.com" && hostLink == "http://eol.errepar.com") {
			host = hostLink;
		}
		urlDestino = urlDestino.substr(urlDestino.indexOf("/sitios"));		
		window.open(host + urlDestino.replace(hostLink , host));
	});


});

function AbrirCorrelaciones() {
	$("#correlacionesDialog").dialog({
		width: 761,
		title: "Correlaciones"
	});	
}

///////////////////////////
//
// Resaltar de busqueda
// 
///////////////////////////

var kw = [];
var qsParm = {};

function resaltar() {

    //////
    // tomo las variables querystring 
    //////

    var querystring = window.location.search.replace('?', '').split('&');
    for (var i = 0; i < querystring.length; i++) {
        var name = querystring[i].split('=')[0];
        var value = querystring[i].split('=')[1];
        qsParm[name] = $.trim(value);
    }

    //////
    // manipulo el texto obtenido en k 
    //////

    if (qsParm['k'] != null) {
        var kk = qsParm['k'].toLowerCase();
        kk = kk.replace(/\s/g, "%20"); // si vienen espacios convierto a %20

        // stop words
        kk = kk.replace(/%20a/g, "");
        kk = kk.replace(/%20y/g, "");

        kk = kk.replace(/%20al/g, "");
        kk = kk.replace(/%20la/g, "");
        kk = kk.replace(/%20de/g, "");
        kk = kk.replace(/%20en/g, "");
        kk = kk.replace(/%20no/g, "");
        kk = kk.replace(/%20el/g, "");
        kk = kk.replace(/%20le/g, "");

        kk = kk.replace(/%20del/g, "");
        kk = kk.replace(/%20las/g, "");
        kk = kk.replace(/%20los/g, "");
        kk = kk.replace(/%20por/g, "");
        kk = kk.replace(/%20que/g, "");

        //alert(kk);

        var kw = kk.split("%20");

        //////
        // ilumino cada palabra 
        //////
		
        for (var i = kw.length - 1; i >= 0; i--) {
            if (kw[i].length > 2) {
				$('#documento').highlight(kw[i]);
            }
        }
 		$(".highlight").css({ backgroundColor: "#FFFF88" });
   }
}


///////////////////////////
//
// Buscar Inicio para redireccionar al buscador
// 
///////////////////////////

function inicio() {
    window.location = "http://" + window.location.hostname + "/sitios/suscriptores";
}


///////////////////////////
//
// ###  BUSCAR ###
// 
///////////////////////////

function buscar(texto, separador, titulo) {
    var HitDiv = "hitdiv" + titulo.substr(0, 3);
    var AcoDiv = "accordion" + titulo.substr(0, 3);
    $("#documento").css('margin-left', 350);

    if ($("#" + HitDiv).length) { // Si existe el dialogo lo abro
        var elem = $("#" + HitDiv);
        var posicion = elem.position();
        window.scrollTo(posicion.left, posicion.top);
        $("#" + HitDiv).dialog("open");

    } else { // Si NO existe el dialogo lo creo

        // agregamos los divs a la pagina del dialogo y acordion..
        $("body").append('<div id="' + HitDiv + '" class="hitdiv"><div id="' + AcoDiv + '"></div></div>');

        // indicamos efecto 'dialogo'
        $("#" + HitDiv).dialog({
            autoOpen: false,
            width: 350,
            height: 600,
            position: "left",
            show: "fade",
            hide: "fade",
            close: function (event, ui) { $("#documento").css('margin-left', 0); }
            //modal: true
        });


        // Busqueda
        $("p:contains('" + texto + "')").each(function (ia) {
            //this.style.backgroundColor = "red"; // TODO :: comentar esto al final del desarrollo
            this.id = "xx" + HitDiv + ia;
            art = $(this).text();
            if (art.indexOf(separador) != -1) {
                var posSeparador = art.indexOf(separador);
                $("#" + AcoDiv).append('<h3><a href="javascript:foco(\'xx' + HitDiv + '\',\'' + ia + '\');">' + art.substr(0, posSeparador + 60) + '</a></h3><div style="display:none">' + art.substr(posSeparador + 1, 250) + ' <a href="javascript:foco(\'xx' + HitDiv + '\',\'' + ia + '\');">Ver</a></div>'); // + ' <a href="#' + HitDiv + ia + '">Ver</a></div>');
                //$(this).before("<a name='xx" + HitDiv + ia + "' />");
            }
        });

        if ($("#" + AcoDiv + " > h3").size() == 0) { $("#" + AcoDiv).append('<div>No se encontr&oacute; el texto buscado</div>'); }

        // indicamos efecto 'accordion' una vez lleno
        /*
        $("#" + AcoDiv).accordion({
        autoHeight: false,
        navigation: true
        });
        */

        // Abro el dialogo
        $("#" + HitDiv).dialog({ title: titulo });
        $("#" + HitDiv).dialog("open");
    }
}


///////////////////////////
//
// Foco
// 
///////////////////////////

function foco(HitDiv, indice) {
    //$("#" + HitDiv.replace('xx', '')).dialog("close");
    var elem = $("#" + HitDiv + indice);
    //var posicion = elem.position();
    elem.attr("tabindex", -1).focus();
    elem.effect("highlight", {}, 10000);
}
function Ir(texto) {
    if ($("p:contains('" + texto + "')").length) {
        var elem = $("p:contains('" + texto + "'):first");
        //var posicion = elem.position();
        elem.attr("tabindex", -1).focus();
        elem.effect("highlight", {}, 10000);
    }
}


///////////////////////////
//
// Botones Fijos del documento
// 
///////////////////////////

function ubicacion() {
    var ArchivoOrigen = document.getElementById("ArchivoOrigen").value;
    var uri = "http://" + window.location.hostname + "/sitios/eolgestion/paginas/ubicaciondocumento.aspx?id=/sitios/eolGestion/" + ArchivoOrigen;
    window.open(uri, "", "width=397,height=380,scrollbars=YES;Resizable=NO;Menubar=NO;Titlebar=NO;Toolbar=NO;location=NO;Directories=NO");
}
function abuscar() {
    if ($('#campo').css('display') == "none") {
        $("#campo").show("slow");
    } else if ($("#inputcampo").val().length > 2 && $("#inputcampo").val() != $("#inputcampo")[0].defaultValue) {
        buscarEntrada($.trim($("#inputcampo").val()));
    }
}
function buscarEntrada(entrada) {
    $("#accordionBus").remove();
    $("#hitdivBus").remove();
    $('p[id*="xxhitdivBus"]').attr("id", "");
    buscar(entrada, ' ', 'Buscar:' + entrada);
}
function imprimir() {
    window.print();
}


///////////////////////////
//
// Texto anterior
// 
///////////////////////////

function toggleTextoAnterior() {
    $("#mostrarTextoAnterior").toggle();
    $("#ocultarTextoAnterior").toggle();

    $("p[class*='textoanterior']").each(function (i) {
        $(this).toggle();
        //$(this).css("background-color", "red");
    });
}

///////////////////////////
//
// Descargar
// 
///////////////////////////

function descargar() {
    var uri = "http://erreius.errepar.com/sitios/erreius/" + $("#ArchivoOrigen").val();
	//alert (uri);
    window.location.replace(uri);
	//window.location =uri;
}


///////////////////////////
//
// Funciones para encoding de xor
// 
///////////////////////////

function xor_str(palabra)
{
	var to_enc = palabra;
	var xor_key=1;
	var the_res="";//the result will be here
	for(i=0;i<to_enc.length;++i)
	{
	   the_res+=String.fromCharCode(xor_key^to_enc.charCodeAt(i));
	}
	return the_res;
}


///////////////////////////
//
// Funciones para Cookies
// 
///////////////////////////

function getCookie(c_name)
{
var i,x,y,ARRcookies=document.cookie.split(";");
for (i=0;i<ARRcookies.length;i++)
{
  x=ARRcookies[i].substr(0,ARRcookies[i].indexOf("="));
  y=ARRcookies[i].substr(ARRcookies[i].indexOf("=")+1);
  x=x.replace(/^\s+|\s+$/g,"");
  if (x==c_name)
    {
    return unescape(y);
    }
  }
}

