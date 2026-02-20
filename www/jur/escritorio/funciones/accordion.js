$( function() {	
	var acc = $(".accordion");
	var i_accordion;
	
	for (i_accordion = 0; i_accordion < acc.length; i_accordion++) {
	  acc[i_accordion].addEventListener("click", function() {
		this.classList.toggle("active");
		var panel = this.nextElementSibling;
		if (panel.style.maxHeight) {
		  panel.style.maxHeight = null;
		} else {
		  panel.style.maxHeight = panel.scrollHeight + "px";
		} 
	  });
	}

});

