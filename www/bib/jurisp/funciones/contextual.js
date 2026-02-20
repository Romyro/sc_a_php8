//(function() {
  
	"use strict";

	//////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////////////
	//
	// H E L P E R    F U N C T I O N S
	//
	//////////////////////////////////////////////////////////////////////////////
	//////////////////////////////////////////////////////////////////////////////
	
	/**
	* Function to check if we clicked inside an element with a particular class
	* name.
	* 
	* @param {Object} e The event
	* @param {String} className The class name to check against
	* @return {Boolean}
	*/


	function clickInsideElement( e, className ) {
		var el = e.srcElement || e.target;
	
		if ( el.classList.contains(className) ) {
			return el;
		} else {
			while ( el = el.parentNode ) {
				if ( el.classList && el.classList.contains(className) ) {
					return el;
				}
			}
		}
	
		return false;
	}

/**
* Get's exact position of event.
* 
* @param {Object} e The event passed in
* @return {Object} Returns the x and y position
*/
	function getPosition(e) {
		var posx = 0;
		var posy = 0;

		if (!e) var e = window.event;

		if (e.pageX || e.pageY) {
			posx = e.pageX;
			posy = e.pageY;
		} else if (e.clientX || e.clientY) {
			posx = e.clientX + document.body.scrollLeft + document.documentElement.scrollLeft;
			posy = e.clientY + document.body.scrollTop + document.documentElement.scrollTop;
		}

		return {
			x: posx,
			y: posy
		}
	}

//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////
//
// C O R E    F U N C T I O N S
//
//////////////////////////////////////////////////////////////////////////////
//////////////////////////////////////////////////////////////////////////////

	/**
	* Variables.
	
	var contextMenuClassName = "context-menu";
	var contextMenuItemClassName = "context-menu__item";
	var contextMenuLinkClassName = "context-menu__link";
	var contextMenuActive = "context-menu--active";
	
	var taskItemClassName = "task";
	var taskItemInContext;
	
	var clickCoords;
	var clickCoordsX;
	var clickCoordsY;

	var menu = document.querySelector("#context-menu");
	var menuItems = menu.querySelectorAll(".context-menu__item");
	var menuState = 0;
	var menuWidth;
	var menuHeight;
	var menuPosition;
	var menuPositionX;
	var menuPositionY;
	
	var windowWidth;
	var windowHeight;
*/
/**
* Initialise our application's code.
*/
	function init() {
		verificarPosibilidades();
		contextListener();
		clickListener();
		keyupListener();
		resizeListener();
	}

/**
* Listens for contextmenu events.
*/
	function contextListener() {
		document.addEventListener( "contextmenu", function(e) {
			taskItemInContext = clickInsideElement( e, taskItemClassName );			
			if ( taskItemInContext ) {
				e.preventDefault();
				toggleMenuOn();
				positionMenu(e);
			} else {
				taskItemInContext = null;
				toggleMenuOff();
			}
		});
	}

/**
* Listens for click events.
*/
	function clickListener() {
		document.addEventListener( "click", function(e) {
			var clickeElIsLink = clickInsideElement( e, contextMenuLinkClassName );

			if ( clickeElIsLink ) {
				e.preventDefault();
				menuItemListener( clickeElIsLink );
			} else {
				var button = e.which || e.button;
				if ( button === 1 ) {
					toggleMenuOff();
				}
			}
		});
	}

/**
* Listens for keyup events.
*/
	function keyupListener() {
		window.onkeyup = function(e) {
			if ( e.keyCode === 27 ) {
				toggleMenuOff();
				
			}
		}
	}

/**
* Window resize event listener
*/
	function resizeListener() {
		window.onresize = function(e) {
			toggleMenuOff();
		};
	}

/**
* Turns the custom context menu on.
*/
	function toggleMenuOn() {
		if ( menuState !== 1 ) {
			menuState = 1;
			menu.classList.add( contextMenuActive );
		}
	}

/**
* Turns the custom context menu off.
*/
	function toggleMenuOff() {
		if ( menuState !== 0 ) {
			menuState = 0;
			menu.classList.remove( contextMenuActive );
		}
	}
	

	
	function toggleTooltipOn() {
		if ( tooltipState !== 1 ) {
			tooltipState = 1;
			tooltip.classList.add( tooltipActive );
			setTimeout(function () {	
				toggleTooltipOff();
			}, 1000); // Execute something() 2 second later.
		}
	}
	
	
	function toggleTooltipOff() {
		if ( tooltipState !== 0 ) {
			tooltipState = 0;
			tooltip.classList.remove( tooltipActive );
		}
	}

/**
* Positions the menu properly.
* 
* @param {Object} e The event
*/
	function positionMenu(e) {
		clickCoords = getPosition(e);
		clickCoordsX = clickCoords.x;
		clickCoordsY = clickCoords.y;
		
		menuWidth = menu.offsetWidth + 4;
		menuHeight = menu.offsetHeight + 4;
	
		windowWidth = window.innerWidth;
		windowHeight = window.innerHeight;
		
	//	menu.style.left = clickCoordsX + "px";
		menu.style.top = clickCoordsY + "px";
		
		if ( (windowWidth - clickCoordsX) < menuWidth ) {
			menu.style.left = windowWidth - menuWidth + "px";
		} else {
			menu.style.left = clickCoordsX + "px";
		}
	/*
		if ( (windowHeight - clickCoordsY) < menuHeight ) {
			menu.style.top = windowHeight - menuHeight + "px";
		} else {
			menu.style.top = clickCoordsY + "px";
		}
	*/
	}
	
	
	function verificarPosibilidades(){		
		var hay_Selec = document.getElementById("sonElegidos").hasChildNodes();
		
		var enlace_ver = document.getElementById("context_ver");
		if (hay_Selec == false) {
			enlace_ver.setAttribute("data-action", "nohabil");
			enlace_ver.className = "context-menu__nohabil";
		} else {			
			enlace_ver.setAttribute("data-action", "Ver");
			enlace_ver.className = "context-menu__link";
		}
		
		var enlace_copiar = document.getElementById("context_copiar");
		if ( selection_txt == "" ) {
			enlace_copiar.setAttribute("data-action", "nohabil");
			enlace_copiar.className = "context-menu__nohabil";
		} else {			
			enlace_copiar.setAttribute("data-action", "Copiar");
			enlace_copiar.className = "context-menu__link";
		}
		
	}
	

/**
* Dummy action function that logs an action when a menu item link is clicked
* 
* @param {HTMLElement} link The link that was clicked
*/
	function menuItemListener( link ) {
		console.log( "Task ID - " + taskItemInContext.getAttribute("data-id") + ", Task action - " + link.getAttribute("data-action"));
		
		if ( link.getAttribute("data-action") == "Ver" ) {
			$("#esSeleccion").css("display","block");
		}
		
		if ( link.getAttribute("data-action") == "Todo" ) {
			var T = document.getElementById("esRespuesta").getElementsByClassName("chk_fs");
			var i = 0;
			for (i=0; i < T.length; i++ ){
				T[i].checked = true;
				eligeFS(T[i]);
			}
			verificarPosibilidades();
		}
		
		
		if ( link.getAttribute("data-action") == "Copiar" ) {
			
  			alPortapapeles(selection_txt);
			tooltip.style.left = clickCoordsX + "px";
			tooltip.style.top = (clickCoordsY - 32) + "px";
			toggleTooltipOn();
		}
		
		
		if ( link.getAttribute("data-action") == "Imprimir" ) {		
			//window.print()
			tempImprimir("","ficha")
		}
		
		if ( link.getAttribute("data-action") == "Consultar" ) {
			volverConsulta();
		}
		
		/*if ( link.getAttribute("data-action") == "copiarAll" ) {
			CopyHTMLToClipboard()
		}*/
		toggleMenuOff();
	}

/**
* Run the app.
*/
//	init();



//})();

		
		
		
function GetSelectedText(e) {
	if (window.getSelection) {
        selection_txt = window.getSelection();
    } else if (window.document.getSelection) {
        selection_txt = window.document.getSelection();
    } else if (window.document.selection) {
        selection_txt = window.document.selection.createRange().text;
    }

    return selection_txt;  
}
        
		
function alPortapapeles(texto){
	var textarea = document.createElement('textarea');
	document.body.appendChild(textarea);
	textarea.value = texto
	textarea.select();
	textarea.setSelectionRange(0, 99999);
	document.execCommand('copy');
	document.body.removeChild(textarea);		
}
		
		
		
function CopyHTMLToClipboard() { 
   
       if (window.getSelection) {  // all browsers, except IE before version 9
                var selectionRange = window.getSelection ();                                        
                alert ("The text content of the selection:\n" + selectionRange.toString ());
            } 
            else {
                if (document.selection.type == 'None') {
                    alert ("No content is selected, or the selected content is not available!");
                }
                else {
                    var textRange = document.selection.createRange ();
                    alert ("The text content of the selection:\n" + textRange.text);
                }
            }
}    		
		
		
	