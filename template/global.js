(function($){let screen_xl = 1366
let screen_lg = 1167
let screen_md = 992
let screen_sm = 768
let screen_xs = 480
let screen_xxs = 320
let is_mac = navigator.appVersion.indexOf('Mac') != -1
let is_home = $('body').hasClass('home')
let is_mobile = false
let is_desktop = false
let mode_changed = true
let resize_event = is_desktop ? 'resize' : 'resize'
let scroll_event = is_desktop ? 'scroll' : 'scroll'
let resize_t = null
let scroll_t = null
let ww = 0
let wh = 0
let dh = 0
let footer_h = 0
let is_archive = $('body').hasClass('archive')

const init = () => {
	resize(true)
	$('html').removeClass('no-js')
	$(window).on(resize_event, function() {
		clearTimeout(resize_t)
		resize_t = setTimeout(function() {
			resize()
		}, 100)
	})
	if(is_archive){
		orderby()
	}
	$('#burger').on('click', function(){
		$('#header .nav-main').slideDown()
		$('html, body').animate({
        scrollTop: 0
    }, 500);
	})
	$('#sidebar-toggle').on('click', function(){
		$('body').toggleClass('sidebar-on')
	})
}

const random_id = () => {
	return '_' + Math.random().toString(36).substr(2, 9);
};const resize = first_resize => {
	ww = $('.w').width()
	wh = $('.w').height()
	let was_mobile = is_mobile
	is_mobile = ww <= screen_md
	is_desktop = !is_mobile
	mode_changed = is_mobile != was_mobile
	footer_h = $('#footer').outerHeight()
	console.log('resizing... is_desktop', is_desktop)
	if (is_desktop) {
		$('html').removeClass('is-mobile')
		$('html').addClass('is-desktop')
	} else {
		$('html').addClass('is-mobile')
		$('html').removeClass('is-desktop')
	}
};const orderby = () => {
	$('select.orderby').each(function(){
		$(this).on('change', function(){
			let by = $(this).val()
			let redir = by == 'menu_order' ? '' : '?orderby='+by
			window.location = ACTUAL_LINK + redir
		})
	})
};$(window).on('load', function() {
})

$(document).ready(function(){
	init()
})})(jQuery);



function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) {
    tabcontent[i].style.display = "none";
  }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) {
    tablinks[i].className = tablinks[i].className.replace(" active", "");
  }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}

// Get the element with id="defaultOpen" and click on it
document.getElementById("defaultOpen").click();