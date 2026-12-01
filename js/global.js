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
let is_contact = $('body').hasClass('page-contacto')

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
	
	// Toggle submenús en móvil (acordeón)
	$('#header .menu-primary .menu-item-has-children > a').on('click', function(e){
		if(is_mobile) {
			e.preventDefault()
			let parent = $(this).parent()
			parent.toggleClass('open')
			parent.find('> .sub-menu').slideToggle(300)
		}
	})
	$('#sidebar-toggle').on('click', function(){
		$('body').toggleClass('sidebar-on')
	})
	if(is_contact){
		contact()
	}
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
	resizeYoutubes()
}

const resizeYoutubes = () => {
	$('.wp-block-embed-youtube').each(function(){
		let container = $(this)
		let iframe = container.find('iframe')
		let original_w = iframe.attr('width')
		let original_h = iframe.attr('height')
		let new_w = container.width()
		let resized = new_w / original_w
		let new_h = Math.round(original_h * resized)
		iframe.width(new_w)
		iframe.height(new_h)
	})
};const orderby = () => {
	$('select.orderby').each(function(){
		$(this).on('change', function(){
			let by = $(this).val()
			let redir = by == 'menu_order' ? '' : '?orderby='+by
			window.location = ACTUAL_LINK + redir
		})
	})
};const contact = () => {
	let form = $('#contact-form')
	$('input[name="session_id"]').remove()
	form.on('submit', function(e){
		e.preventDefault()
		e.stopPropagation()
		let formData = form.serialize()
		formData += '&action=global_contact_send'
		form.find('input, textarea, button').attr('disabled', 'disabled')
		form.find('small').remove()
		console.log('sending', formData)
		$.ajax({
	    type: 'POST',
	    url: form.attr('action'),
	    data: formData,
	    dataType: 'JSON'
		})
		.done(function(response) {
			console.log('done!', response)
			let msg_type = response.error ? 'danger' : 'success'
	    form.prepend('<small class="'+msg_type+'" style="display: none">'+response.msg+'</small>')
	    form.find('small').slideDown()
		  form.find('input, textarea, button').removeAttr('disabled')
	    if(!response.error){
		    form.find('input, textarea').val('')
	    }
	    scrollToHash('#contact-form')
		})
		.fail(function(data) {
			console.log('fail', data)
	    let error_msg = data.responseText !== '' ? data.responseText : data
	    form.prepend('<small class="danger" style="display: none">'+error_msg+'</small>')
	    form.find('small').slideDown()
		  form.find('input, textarea, button').removeAttr('disabled')
	    scrollToHash('#contact-form')
		});
		return false
	})
}
const scrollToHash = (hash) => {
	let target = $(hash)
	if(target.length) {
		$('html, body').animate({
			scrollTop: target.offset().top - 100
		}, 500)
	}
}

;$(window).on('load', function() {
})

$(document).ready(function(){
	init()
})})(jQuery);