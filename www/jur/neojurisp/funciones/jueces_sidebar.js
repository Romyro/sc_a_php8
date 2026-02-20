
function openNav() {	
	$(".sidebar").css("left","0");
	$(".maneja_sidebar").css("left","28%");
	$(".main").css("margin-left","30%");
	$(".main").css("padding-left","5px");
	$("#b_open").css("display","none");
	$("#b_close").css("display","inline-block");
}

function closeNav() {	
	$(".sidebar").css("left","-28%");
	$(".maneja_sidebar").css("left","0");
	$(".main").css("margin-left","0");
	$(".main").css("padding-left","0");
	$("#b_open").css("display","inline-block");
	$("#b_close").css("display","none");
}
