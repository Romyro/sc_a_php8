<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
	<ul>
		<li><a href="http://www.jtricks.com/javascript/navigation/fixed_menu.html" target="_blank">http://www.jtricks.com/javascript/navigation/fixed_menu.html</a></li>
		<li>http://www.jtricks.com/javascript/navigation/floating_close.html</li>
		<li>http://www.jtricks.com/javascript/navigation/floating.html</li>
		<li><a href="http://allwebco-templates.com/support/S_script_floating.htm" target="_blank">http://allwebco-templates.com/support/S_script_floating.htm</a></li>
		<li><a href="http://www.javascript-fx.com/submitscripts/float/float.html" target="_blank">http://www.javascript-fx.com/submitscripts/float/float.html</a></li>
		<li><a href="http://jsfiddle.net/tZAxG/4/embedded/result/" target="_blank">http://jsfiddle.net/tZAxG/4/embedded/result/</a></li>
		<li><a href="http://www.quackit.com/css/codes/css_floating_menu.cfm" target="_blank">http://www.quackit.com/css/codes/css_floating_menu.cfm</a></li>
	</ul>
    <div id="fixeddiv" style="  
        position:absolute;  
        width:200px;height:50px;right:10px;top:200px;  
        padding:16px;background:#FFFFFF;  
        border:2px solid #2266AA">  
    This is a (Javascript/CSS) Fixed menu.  
    </div>  

    Insert the following code after 



<div id="cuerpo">
<!--esFallo-->				
	<div id="esFallo">
		<div id="menuF" class="lineaTop">
			<ul><li><a href="#" onClick="menu('a')">Cancelar</a></li>
			<li><a id="leli" href="#" onclick="eliminaF()" >Eliminar Fallo</a></li>
			<li><a id="lmod" href="#" onClick="editaF()" >Modificar Fallo</a></li>
			</ul>
		</div><!-- class="lineaTop"-->
		<div id="elFallo"></div>
	</div><!-- id="esFallo" -->
	
<!--sonDatosF-->
	<div id="sonDatosF">
		<div id="dTip" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>Tipo:</label></div></div>
			<div class="c75l"><div class="subc"><select id="tipo" ><option selected="" value="0">Seleccionar</option><option value="S">Sentencia</option><option value="P">Plenario</option><option value="CP">Corte en Pleno</option><option value="A">Auto</option></select></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('tipo')"></div></div>				
		</div>
		
		<div id="dNum" class="subcolumns" >
			<div class="c15l"><div class="subcr"><label>N&uacute;mero:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="numero" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('numero')"></div></div>				
		</div>
		
		<div id="dFec" class="subcolumns">			
			<div class="c15l"><div class="subcr"><label>Fecha:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="fecha" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value=".." class="x" id="lanzador"></div></div>
		</div>	
		
		<div id="dCar" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Car&aacute;tula:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="caratula" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('caratula')"></div></div>				
		</div>
		
		<div id="dJuez" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Juez:</label></div></div>
			<div class="c75l"><div class="subc" id="esJuez"><input type="text" id="juez" class="cfallo">			</div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('juez')"></div></div>				
		</div>
		
		<div id="dLib" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Libro:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="libro" class="cfallo" maxlength="4"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('libro')"></div></div>												
		</div>
		
		<div id="dFoj" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Fojas:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="fojas" class="cfallo" maxlength="3"></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('fojas')"></div></div>												
		</div>
		
		<div id="dUbi" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Ubicaci&oacute;n:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="ubicacion" class="cfallo" disabled></div></div>	
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x"></div></div>												
		</div>
		
		<div id="dWeb" class="subcolumns">
			<div class="c15l"><div class="subcr"><label>Web:</label></div></div>
			<div class="c75l"><div class="subc"><input type="text" id="www" class="cfallo"></div></div>
			<div class="c10r"><div class="subcl"><input type="button" value="X" class="x" onclick="borra('www')"></div></div>				
		</div>		
		
		<div id="botoneraF" class="subcolumns">
			<div class="c15l"><div class="subcr">&nbsp;</div></div>
			<div class="c75l"><div class="subc">			
              <input id="babmF" value="Grabar"class="boton" type="button">              
              <input id="bLimpiarF" value="Limpiar" class="boton" onClick="limpiar('f')" type="button">             
              <input id="bCancelarF" value="Cancelar" class="boton" type="button">			  
			</div></div>
			<div class="c10l"><div class="subcr">&nbsp;</div></div>
		</div><!--botoneraF-->		
	</div><!--sonDatosF-->		

<!--sonSumarios-->	
	<div id="sonSumarios">
		<div id="menuS" class="lineaTop">
			<ul><li><a id="lneoS" href="#" onClick="lneoS()" >Cargar Nuevo Sumario</a></li>
				<li><a href="#" onClick="">Cancelar</a></li>
			</ul>
		</div><!-- class="lineaTop"-->
		<div id="losSumarios"></div>
	</div><!--sonSumarios-->

<!--sonDatosS-->	
<div id="sonDatosS" style="background-color:#FBCC9D; ">
	<div class="subcolumns">		
		<div id="izquierdaS" class="c50l">				
			<div id="dMateria" class="subcolumns">
				<div class="c100l"><div class="subcl"><label>Materia:</label><br>			
				<select id="materia"><option value="0">Seleccionar...</option><option value="DERECHO ADMINISTRATIVO">DERECHO ADMINISTRATIVO</option><option value="DERECHO AMBIENTAL">DERECHO AMBIENTAL</option><option value="DERECHO CIVIL">DERECHO CIVIL</option><option value="DERECHO COMERCIAL">DERECHO COMERCIAL</option><option value="DERECHO CONSTITUCIONAL">DERECHO CONSTITUCIONAL</option><option value="DERECHO DE LA SEGURIDAD SOCIAL">DERECHO DE LA SEGURIDAD SOCIAL</option><option value="DERECHO DEL TRABAJO">DERECHO DEL TRABAJO</option><option value="DERECHO MINERO">DERECHO MINERO</option><option value="DERECHO PENAL">DERECHO PENAL</option><option value="DERECHO PROCESAL ADMINISTRATIVO">DERECHO PROCESAL ADMINISTRATIVO</option><option value="DERECHO PROCESAL AMBIENTAL">DERECHO PROCESAL AMBIENTAL</option><option value="DERECHO PROCESAL CIVIL">DERECHO PROCESAL CIVIL</option><option value="DERECHO PROCESAL COMERCIAL">DERECHO PROCESAL COMERCIAL</option><option value="DERECHO PROCESAL CONSTITUCIONAL">DERECHO PROCESAL CONSTITUCIONAL</option><option value="DERECHO PROCESAL LABORAL">DERECHO PROCESAL LABORAL</option><option value="DERECHO PROCESAL MINERO">DERECHO PROCESAL MINERO</option><option value="DERECHO PROCESAL PENAL">DERECHO PROCESAL PENAL</option><option value="DERECHO PROCESAL TRIBUTARIO">DERECHO PROCESAL TRIBUTARIO</option><option value="DERECHO TRIBUTARIO">DERECHO TRIBUTARIO</option></select>
				</div></div>
			</div><!--dMateria-->
			
			<div id="lasVoces"></div><!--lasVoces-->
			
			<div id="dSum" class="subcolumns">
				<div class="c100l"><div class="subcl"><label>Texto:</label><br>
				<textarea id="texto" cols="" rows="" class="cfallo"></textarea></div></div>
			</div><!--dSum-->	
			
			<div id="dIdS" class="subcolumns">
				<div class="c15l"><div class="subcr"><label>Sumario:</label></div></div>
				<div class="c75l"><div class="subcl"><label id="idS"></label></div></div>
				<div class="c10r"><div class="subcl">&nbsp;</div></div>
			</div><!--dIdS-->
			
			<div id="botoneraS" class="subcolumns"><div class="c100l"><div class="subc">		
			  <input id="babmS" value="Grabar" class="boton" type="button">			
			  <input id="bLimpiarS" value="Limpiar" class="boton" onclick="limpiar('s')" type="button">
				<input id="bCancelarS" value="Cancelar" class="boton" onclick="cancelarS()" type="button">
			</div></div></div><!--botoneraS-->		
		</div><!--izquierdaS-->
		
		<div id="derechaS" class="c50r">		
			<div id="dVoces" class="subcolumns">
				<div class="c100l"><div class="subcl"><label>Voces:</label><br><select id="sMetodo" size="1" name="sMetodo"><option value="1">Que Comience con...</option><option value="3">Que Contenga...</option><option value="2">Que Sea Igual a...</option></select><br><input type="text" id="voz" class="cfallo"></div></div>			
			</div><!--dVoces-->
					
			<div class="subcolumns">
				<div class="c100l"><div class="subc">
					<input type="button" class="boton" value="Buscar" onclick="buscaVoz()" >
					<input type="button" class="boton" value="Limpiar" onclick="limpiaT()" > 
				</div></div>			
			</div>
					
			<div id="contador"><span id="txtCanV">Coincidencias: </span><span id="canVoces"></span></div>
			<div id="listadoV">Listado de Voces</div>
		</div><!--derechaS-->	
	
	
	
	
	
	
	
	</div><!--subcolumns-->
	
	
	

</div><!--sonDatosS-->
			
</div><!--cuerpo-->

<script type="text/javascript"><!--
/* Script by: www.jtricks.com
 * Version: 20071127
 * Latest version:
 * www.jtricks.com/javascript/navigation/fixed_menu.html
 */
fixedMenuId = 'fixeddiv';

var fixedMenu = 
{
    hasInner: typeof(window.innerWidth) == 'number',
    hasElement: document.documentElement != null
       && document.documentElement.clientWidth,

    menu: document.getElementById
        ? document.getElementById(fixedMenuId)
        : document.all
          ? document.all[fixedMenuId]
          : document.layers[fixedMenuId]
};

fixedMenu.computeShifts = function()
{
    fixedMenu.shiftX = fixedMenu.hasInner
        ? pageXOffset
        : fixedMenu.hasElement
          ? document.documentElement.scrollLeft
          : document.body.scrollLeft;
    if (fixedMenu.targetLeft > 0)
        fixedMenu.shiftX += fixedMenu.targetLeft;
    else
    {
        fixedMenu.shiftX += 
            (fixedMenu.hasElement
              ? document.documentElement.clientWidth
              : fixedMenu.hasInner
                ? window.innerWidth - 20
                : document.body.clientWidth)
            - fixedMenu.targetRight
            - fixedMenu.menu.offsetWidth;
    }

    fixedMenu.shiftY = fixedMenu.hasInner
        ? pageYOffset 
        : fixedMenu.hasElement
          ? document.documentElement.scrollTop
          : document.body.scrollTop;
    if (fixedMenu.targetTop > 0)
        fixedMenu.shiftY += fixedMenu.targetTop;
    else
    {
        fixedMenu.shiftY += 
            (fixedMenu.hasElement
            ? document.documentElement.clientHeight
            : fixedMenu.hasInner
              ? window.innerHeight - 20
              : document.body.clientHeight)
            - fixedMenu.targetBottom
            - fixedMenu.menu.offsetHeight;
    }
};

fixedMenu.moveMenu = function()
{
    fixedMenu.computeShifts();

    if (fixedMenu.currentX != fixedMenu.shiftX
        || fixedMenu.currentY != fixedMenu.shiftY)
    {
        fixedMenu.currentX = fixedMenu.shiftX;
        fixedMenu.currentY = fixedMenu.shiftY;

        if (document.layers)
        {
            fixedMenu.menu.left = fixedMenu.currentX;
            fixedMenu.menu.top = fixedMenu.currentY;
        }
        else
        {
            fixedMenu.menu.style.left = fixedMenu.currentX + 'px';
            fixedMenu.menu.style.top = fixedMenu.currentY + 'px';
        }
    }

    fixedMenu.menu.style.right = '';
    fixedMenu.menu.style.bottom = '';
};

fixedMenu.floatMenu = function()
{
    fixedMenu.moveMenu();
    setTimeout('fixedMenu.floatMenu()', 20);
};

// addEvent designed by Aaron Moore
fixedMenu.addEvent = function(element, listener, handler)
{
    if(typeof element[listener] != 'function' || 
       typeof element[listener + '_num'] == 'undefined')
    {
        element[listener + '_num'] = 0;
        if (typeof element[listener] == 'function')
        {
            element[listener + 0] = element[listener];
            element[listener + '_num']++;
        }
        element[listener] = function(e)
        {
            var r = true;
            e = (e) ? e : window.event;
            for(var i = 0; i < element[listener + '_num']; i++)
                if(element[listener + i](e) === false)
                    r = false;
            return r;
        }
    }

    //if handler is not already stored, assign it
    for(var i = 0; i < element[listener + '_num']; i++)
        if(element[listener + i] == handler)
            return;
    element[listener + element[listener + '_num']] = handler;
    element[listener + '_num']++;
};

fixedMenu.supportsFixed = function()
{
    var testDiv = document.createElement("div");
    testDiv.id = "testingPositionFixed";
    testDiv.style.position = "fixed";
    testDiv.style.top = "0px";
    testDiv.style.right = "0px";
    document.body.appendChild(testDiv);
    var offset = 1;
    if (typeof testDiv.offsetTop == "number"
        && testDiv.offsetTop != null 
        && testDiv.offsetTop != "undefined")
    {
        offset = parseInt(testDiv.offsetTop);
    }
    if (offset == 0)
    {
        return true;
    }

    return false;
};

fixedMenu.init = function()
{
    if (fixedMenu.supportsFixed())
        fixedMenu.menu.style.position = "fixed";
    else
    {
        var ob = 
            document.layers 
            ? fixedMenu.menu 
            : fixedMenu.menu.style;

        fixedMenu.targetLeft = parseInt(ob.left);
        fixedMenu.targetTop = parseInt(ob.top);
        fixedMenu.targetRight = parseInt(ob.right);
        fixedMenu.targetBottom = parseInt(ob.bottom);

        if (document.layers)
        {
            menu.left = 0;
            menu.top = 0;
        }
        fixedMenu.addEvent(window, 'onscroll', fixedMenu.moveMenu);
        fixedMenu.floatMenu();
    }
};

fixedMenu.addEvent(window, 'onload', fixedMenu.init);

//--></script>
</body>
</html>






