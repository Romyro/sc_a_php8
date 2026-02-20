$(document).ready(function () {
	for (let i = 1; i <= 12; i++) {
		let angle = (i * 30) * (Math.PI / 180);
		let x = 50 + Math.sin(angle) * 40;
		let y = 50 - Math.cos(angle) * 40;
		$('.clock').append(`<div class='number' style='position: absolute; left: ${x}%; top: ${y}%; transform: translate(-50%, -50%);'>${i}</div>`);
	}
	function updateClock() {
		let now = new Date();
		let hours = now.getHours() % 12;
		let minutes = now.getMinutes();
		let seconds = now.getSeconds();
		
		let hourDeg = (hours * 30) + (minutes / 2);
		let minuteDeg = minutes * 6;
		let secondDeg = seconds * 6;
		
		$('#hour').css('transform', `translateX(-50%) rotate(${hourDeg}deg)`);
		$('#minute').css('transform', `translateX(-50%) rotate(${minuteDeg}deg)`);
		$('#second').css('transform', `translateX(-50%) rotate(${secondDeg}deg)`);
	}
	setInterval(updateClock, 1000);
	updateClock();
});

// Fin Reloj