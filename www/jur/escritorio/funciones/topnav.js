function top_Nav() {
	var x = document.getElementById("topMenu");
	if (x.className === "topnav") {
		x.className += " responsive";
	} else {
		x.className = "topnav";
	}
}