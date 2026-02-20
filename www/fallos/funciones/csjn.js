
function loadIframe(iframeName, url) {
    if ( window.frames[iframeName] ) {
        window.frames[iframeName].location = url;   
        return false;
    }
    return true;
}

// assign new url to iframe element's src property
function changeIframeSrc(id, url) {
    if (!document.getElementById) return;
    var el = document.getElementById(id);
    if (el && el.src) {
        el.src = url;
        return false;
    }
    return true;
}


function openNav() {
  document.getElementById("mySidenav").style.width = "30%";
  document.getElementById("main").style.marginLeft = "30%";
  document.getElementById("abrir").style.display = "none"; 
  document.getElementById("cerrar").style.display = "block"; 
  document.getElementById("contenido").style.display = "block";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "28px";
  document.getElementById("main").style.marginLeft= "28px";
  document.getElementById("abrir").style.display = "block"; 
  document.getElementById("cerrar").style.display = "none"; 
  document.getElementById("contenido").style.display = "none";
}