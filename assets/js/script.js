// modal form-step
const steps = document.querySelectorAll('.form-step');
let currentStep = 0;
const updateStep = () => {
	steps.forEach((step, index) => {
		step.classList.toggle('active', index === currentStep);
	});
};
document.querySelector('.next-btn').addEventListener('click', () => {
	if (currentStep < steps.length - 1) {
		currentStep++;
		updateStep();
	}
});
document.querySelector('.back-btn').addEventListener('click', () => {
	if (currentStep > 0) {
		currentStep--;
		updateStep();
	}
});
document.querySelector('.submit-btn').addEventListener('click', () => {
	alert("Form Submitted!");
	// Add form submission logic here (e.g., send to server)
});
// modal form-step
// event-header
document.addEventListener('DOMContentLoaded', function () {
	const eventHeaders = document.querySelectorAll('.event-header');
	eventHeaders.forEach(header => {
		header.addEventListener('click', function () {
			const eventBox = this.closest('.event-box');
			eventBox.classList.toggle('active');
		});
	});
});
$(document).ready(function () {
	$('input[name="flexRadioDefault"]').change(function () {
		const name = $(this).data('name');
		const price = $(this).data('price');
		// Update the summary section
		$('#collapseThree .accordion-body').html(`
<div class="total">
<p>${name}</p>
<p>${price}</p>
</div>
<div class="total">
<p>Taxes</p>
<p>$0.00</p>
</div>
<div class="total total02">
<p>Total</p>
<h6>${price}</h6>
</div>  `);
	});
});
const counters = document.querySelectorAll('.counter-number');
counters.forEach(counter => {
	const updateCount = () => {
		const target = +counter.getAttribute('data-target');
		const current = +counter.innerText.replace(/,/g, '');
		const increment = target / 150;

		if (current < target) {
			counter.innerText = Math.ceil(current + increment).toLocaleString();
			setTimeout(updateCount, 40);
		} else {
			counter.innerText = target.toLocaleString();
		}
	};
	updateCount();
});
flatpickr("#calendarInput", {
	enableTime: true,
	dateFormat: "Y-m-d H:i",
	minDate: "today"
});
document.addEventListener("DOMContentLoaded", function () {
	var myModal = new bootstrap.Modal(document.getElementById('myModal'));
	myModal.show();
});
// single-item-carousel
if ($('.single-item-carousel').length) {
	$('.single-item-carousel').owlCarousel({
		loop: true,
		margin: 30,
		nav: true,
		smartSpeed: 500,
		autoplay: 1000,
		navText: ['<span class="icon-10"></span>', '<span class="icon-11"></span>'],
		responsive: {
			0: {
				items: 1
			},
			480: {
				items: 1
			},
			600: {
				items: 2
			},
			800: {
				items: 2
			},
			1200: {
				items: 3
			}

		}
	});
}
// three-item-carousel
if ($('.three-item-carousel').length) {
	$('.three-item-carousel').owlCarousel({
		loop: true,
		margin: 10,
		nav: true,
		smartSpeed: 500,
		autoplay: 1000,
		navText: ['<span class="icon-10"></span>', '<span class="icon-11"></span>'],
		responsive: {
			0: {
				items: 1
			},
			480: {
				items: 1
			},
			600: {
				items: 2
			},
			800: {
				items: 2
			},
			1200: {
				items: 2
			}

		}
	});
}
$(document).ready(function () {
	$('select:not(.ignore)').niceSelect();
});
// Scroll top button
$('.scroll-top-inner').on("click", function () {
	$('html, body').animate({ scrollTop: 0 }, 500);
	return false;
});
function handleScrollbar() {
	const bHeight = $('body').height();
	const scrolled = $(window).innerHeight() + $(window).scrollTop();
	let percentage = ((scrolled / bHeight) * 100);
	if (percentage > 100) percentage = 100;
	$('.scroll-top-inner .bar-inner').css('width', percentage + '%');
}
/*	=========================================================================
When document is Scrollig, do
========================================================================== */
jQuery(document).on('ready', function () {
	(function ($) {
		// add your functions
		directionswitch();
	})(jQuery);
});
/* ==========================================================================
When document is Scrollig, do
========================================================================== */
$(window).on('scroll', function () {
	headerStyle();
	handleScrollbar();
	if ($(window).scrollTop() > 200) {
		$('.scroll-top-inner').addClass('visible');
	} else {
		$('.scroll-top-inner').removeClass('visible');
	}
});
/* ==========================================================================
When document is loaded, do
========================================================================== */
$(window).on('load', function () {
	handlePreloader();
	enableMasonry();
});
const video = document.getElementById('bgVideo');
const soundToggle = document.getElementById('soundToggle');
const icon = soundToggle.querySelector('i');
soundToggle.addEventListener('click', () => {
	video.muted = !video.muted;
	icon.className = video.muted ? 'fas fa-volume-mute' : 'fas fa-volume-up';
});









