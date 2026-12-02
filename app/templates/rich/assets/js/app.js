const updateOnline = $("#online_update");

if (updateOnline) {
	update();

	function update() {
		$.get(domain + "online/", (ret) => {
			updateOnline.html(ret);
		})
	}

	setInterval(() => {
		update();
	}, 5000);
}

// NOTIFICATIONS
function noty(text, type, sound = undefined, volume = 0.5) {
	if (type == 'success') {
		iziToast.success({
			class: 'izi_toast_success',
			message: text,
			backgroundColor: '#24541f',
			messageColor: '#85f479',
			progressBar: true,
			progressBarColor: '#85f479',
			progressBarEasing: 'linear',
			messageSize: '16',
			position: 'topCenter',
			close: false,
			closeOnEscape: true,
			closeOnClick: false,
			displayMode: '0',
			transitionIn: 'fadeInDown', // bounceInLeft, bounceInRight, bounceInUp, bounceInDown, fadeIn, fadeInDown, fadeInUp, fadeInLeft, fadeInRight or flipInX.
			transitionOut: 'fadeOutRight', // fadeOut, fadeOutUp, fadeOutDown, fadeOutLeft, fadeOutRight, flipOutX
			transitionInMobile: 'fadeInUp',
			transitionOutMobile: 'fadeOutDown',
			timeout: 2500,
			onOpening: function () {
				if (sound != undefined) {
					var toastSound = new Audio(sound);
					toastSound.volume = volume; // устанавливаем громкость
					toastSound.play();
				}
			},

		});
	} else {
		iziToast.error({
			class: 'izi_toast_success',
			message: text,
			backgroundColor: '#5c2828',
			messageColor: '#eb645d',
			progressBar: true,
			progressBarColor: '#eb645d',
			progressBarEasing: 'linear',
			messageSize: '16',
			position: 'topCenter',
			close: false,
			closeOnEscape: true,
			closeOnClick: false,
			displayMode: '0',
			transitionIn: 'fadeInDown',
			transitionOut: 'fadeOutRight',
			transitionInMobile: 'fadeInUp',
			transitionOutMobile: 'fadeOutDown',
			timeout: 2500,
			onOpening: function () {
				if (sound != undefined) {
					var toastSound = new Audio(sound);
					toastSound.volume = volume; // устанавливаем громкость
					toastSound.play();
				}
			},
		});
	}
};

// TIPPY
const instance = tippy('[data-tippy-content]', {
	placement: 'right',
	arrow: false,
	animation: 'fade',
	theme: 'rich',
	allowHTML: true
});

async function choose_theme(key) {
	try {
		const response = await fetch(`/app/templates/rich/colors-${key}.json`);
		const json = await response.json();
		let css = '';
		for (let key in json) {
			css += `${key}: ${json[key]};`;
		}
		document.getElementById('include').innerHTML = `:root{${css}}`;
		noty('Палитра изменена', 'success', '/storage/assets/sounds/success2.mp3', 0.05);
		const activeLink = document.querySelector(`a[data-palette="${key}"]`);
		const links = document.querySelectorAll('a[data-palette]');
		links.forEach(link => link.classList.remove('palette_active'));
		activeLink.classList.add('palette_active');

		$('#include').attr('data-present', key);
		await $.ajax({
			url: location.href,
			method: "GET",
			data: {
				"palette": key
			},
		});

		const linkText = activeLink.dataset.text;
		const p_el = document.getElementById('current_theme');
		p_el.textContent = linkText;

	} catch (error) {
		noty('Палитра не найдена', 'error', '/storage/assets/sounds/error.mp3', 0.2);
	}
}

// modal window color palette
$("[data-openmodal").click(function (e) {
	let modal = $("#" + $(e.currentTarget).data("openmodal"));
	modal.hasClass("show-modal") ? modal.removeClass("show-modal") : modal.addClass("show-modal");
	$('body,html').addClass('hidescroll');
});

$(".close-button").on("click", (e) => {
	$(".show-modal").removeClass("show-modal");
	$('body, html').removeClass('hidescroll');
});

window.addEventListener("click", (e) => {
	if (event.target === document.querySelector(".show-modal")) {
		$(".show-modal").removeClass("show-modal");
		$('body, html').removeClass('hidescroll');
	}
});

// user menu
$(function () {
	$("#profMenuOpen").click(function () {
		if ($(".notification-wrapper").hasClass('modalActive')) {
			$(".notification-wrapper").animate({
					opacity: "0"
				}, 100, "linear"),
				function () {
					$(this).removeClass("modalActive")
				};
			if (!$(".user__menu").hasClass('modalActive')) {
				$(".user__menu").animate({
					opacity: "1"
				}, 100, "linear").addClass('modalActive');
				$(".popup-ind").addClass('active');
			} else {
				$('.user__menu').animate({
					opacity: "0"
				}, 100, "linear", function () {
					$(this).removeClass("modalActive");
				});
				$(".popup-ind").removeClass('active');
			}
		} else {
			if (!$(".user__menu").hasClass('modalActive')) {
				$(".user__menu").animate({
					opacity: "1"
				}, 100, "linear").addClass('modalActive');
				$(".popup-ind").addClass('active');
			}
			// else {
			// 	$('.user__menu').animate({
			// 		opacity: "0"
			// 	}, 100, "linear", function () {
			// 		$(this).removeClass("modalActive");
			// 	});
			// 	$(".popup-ind").removeClass('active');
			// }
		}
	});
});
// close user menu 
$(document).mouseup(function (e) {
	if ($(".user__menu").hasClass('modalActive')) {
		var popup = $('.user__menu');
		if (e.target != popup[0] && popup.has(e.target).length === 0) {
			$('.user__menu').animate({
				opacity: "0"
			}, 100, "linear", function () {
				$(this).removeClass("modalActive");
			});
			$(".popup-ind").removeClass('active');
		}
	}
});
// notifications
$("#notifyOpen").click(function () {
	if ($(".user__menu").hasClass('modalActive')) {
		$(".user__menu").animate({
				opacity: "0"
			}, 100, "linear"),
			function () {
				$(this).removeClass("modalActive")
			};
		$(".popup-ind").removeClass('active');

		if (!$(".notification-wrapper").hasClass('modalActive')) {
			$(".notification-wrapper").animate({
				opacity: "1"
			}, 100, "linear").addClass('modalActive');
		} else {
			$('.notification-wrapper').animate({
				opacity: "0"
			}, 100, "linear", function () {
				$(this).removeClass("modalActive");
			});
		}
	} else {
		if (!$(".notification-wrapper").hasClass('modalActive')) {
			$(".notification-wrapper").animate({
				opacity: "1"
			}, 100, "linear").addClass('modalActive');
		} else {
			$('.notification-wrapper').animate({
				opacity: "0"
			}, 100, "linear", function () {
				$(this).removeClass("modalActive");
			});
		}
	}
});
// close notifications
$(document).mouseup(function (e) {
	if ($(".notification-wrapper").hasClass('modalActive')) {
		var popup = $('.notification-wrapper');
		if (e.target != popup[0] && popup.has(e.target).length === 0) {
			$('.notification-wrapper').animate({
				opacity: "0"
			}, 100, "linear", function () {
				$(this).removeClass("modalActive");
			});
		}
	}
});

// search
const searchIcon = document.querySelector('.search-icon');
const navigationMenu = document.querySelector('.navigation_nemu');
const searchPlayers = document.querySelector('.search_players');
const playersBlock = document.querySelector('.modal_users_container');

searchIcon.addEventListener('click', function () {
	navigationMenu.classList.toggle('hide_nav');
	searchPlayers.classList.toggle('show_sp');
	playersBlock.classList.toggle('hide_block_players');
});

// PC MENU Закрыть по клику на пустое место вне меню
$(document).on("click", (e) => {
	if ($(e.target).closest(".dropdown").length === 0)
		$(".dropdown").removeClass("show");
})
// Открыть по клику/скрыть по клику на саму себя/скрыть при клике на другую кнопку
$('[data-opendrop]').click((e) => {
	let el = e.currentTarget,
		parent = $(el).parent();
	let hasClass = parent.hasClass("show");
	$(".dropdown").removeClass("show");
	hasClass ? parent.removeClass("show") : parent.addClass("show");
})

//MOBILE MENU
$('.header_burger').click(function (event) {
	$('.header_burger,.nav_header_menu').toggleClass('mmactive');
	$('body,html').toggleClass('poshelnahuiscroll');
});