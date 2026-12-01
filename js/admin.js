jQuery(document).ready(function(){
    // autosize(jQuery('.options-field textarea'));

    if(jQuery('.media-field').length){
    	jQuery('.media-field').each(function(i){
    		GLOBALbindMediaSelector(jQuery(this));
    	})
    }

    if(jQuery('.options-field select[multiple]').length){
    	jQuery('.options-field select[multiple]').each(function(){
    		jQuery(this).chosen();
    	})
    }

    if(jQuery('#global_box_id .block-check input').length){
    	jQuery('#global_box_id .block-check input').on('change', function(){
    		if($(this).is(':checked')){
    			jQuery(this).closest('.block-field').addClass('checked');
    		}else{
    			jQuery(this).closest('.block-field').removeClass('checked');
    		}
    	})
    }

    if(jQuery('.button-add-link-item').length){
        var clonable = jQuery('.options-link-item.clonable');
        clonable.find('input').removeAttr('id')
        clonable.find('input').removeAttr('name')
        // Ocultar la fila plantilla clonable; se mostrará el clon al pulsar "Add document"
        clonable.hide()
        // Si no hay items visibles aún, crear uno automáticamente para facilitar el flujo
        if (jQuery('.options-link-item:not(.clonable)').length === 0) {
            var auto = clonable.clone();
            auto.removeClass('clonable')
            clonable.before(auto)
            auto.css('display', 'none')
            GLOBALChangeLinkFieldsIndex(auto, 0)
            GLOBALbindMediaSelector(auto.find('.media-field'))
            GLOBALbindLinkItem(auto)
            auto.slideDown()
        }
    	jQuery('.button-add-link-item').click(function(e){
    		e.preventDefault();
    		var clone = clonable.clone()
    		console.log('created clone', clone)
    		clone.removeClass('clonable')
    		clonable.before(clone)
    		clone.css('display', 'none')
    		GLOBALChangeLinkFieldsIndex(clone, (jQuery('.options-link-item:not(.clonable)').length - 1))
    		GLOBALbindMediaSelector(clone.find('.media-field'))
    		GLOBALbindLinkItem(clone)
    		clone.slideDown()
    	})
    }

    if(jQuery('.options-link-item').length){
    	jQuery('.options-link-item').each(function(i){
    		GLOBALbindLinkItem(jQuery(this));
    	})
    }

});

function GLOBALbindLinkItem(link_item){
	var clear_link_btn = link_item.find('.button-clear-link-item')
	clear_link_btn.click(function(e){
		e.preventDefault();
		link_item.slideUp(function(){
			link_item.remove()
			var current_items = jQuery('.options-link-item:not(.clonable)')
			if(current_items.length){
				current_items.each(function(new_index){
					GLOBALChangeLinkFieldsIndex(jQuery(this), new_index)
				})
			}
		})
	})
}

function GLOBALbindMediaSelector(media_field){
    var select_btn = media_field.find('.button-select');
    var is_document = select_btn.hasClass('is-document');
    var clear_btn = media_field.find('.button-clear');
    var image_input = media_field.find('input[type="text"]');
	clear_btn.click(function(e){
		e.preventDefault();
		media_field.find('.preview').remove()
		media_field.find('input').val('0')

	});
	    select_btn.click(function(e){
        e.preventDefault();
        var image_frame;
        if(image_frame){ image_frame.open(); }
        // No filtramos por tipo para evitar que algunos entornos oculten PDFs; validamos después

		// Define image_frame as wp.media object
		        image_frame = wp.media({
            frame: 'select',
            title: is_document ? 'Seleccionar PDF' : 'Seleccionar archivo',
            button: { text: is_document ? 'Usar PDF' : 'Usar archivo' },
            multiple : false
        });

		        // Guardar selección inmediatamente
        image_frame.on('select', function(){
            var selection = image_frame.state().get('selection');
            var attachment = selection && selection.first ? selection.first() : null;
            if (!attachment) { return; }
            var data = (typeof attachment.toJSON === 'function') ? attachment.toJSON() : attachment;
            media_field.find('.preview').remove();
            var isPdf = (data && (
                data.subtype === 'pdf' ||
                data.mime === 'application/pdf' ||
                (typeof data.url === 'string' && /\.pdf(\?|$)/i.test(data.url))
            ));
            if (is_document && !isPdf) {
                alert('Por favor selecciona un archivo PDF.');
                return;
            }
            image_input.val(data.id);
            if (is_document) {
                media_field.append('<a class="preview" href="'+data.url+'" target="_blank"><i class="dashicons-before dashicons-media-document"></i> '+(data.title || 'Documento')+'</a>');
            } else if (data.type == 'image') {
                media_field.append('<img src="'+data.url+'" class="preview" />');
            } else if (data.type == 'audio') {
                media_field.append('<audio controls class="preview"><source src="'+data.url+'" type="audio/mpeg"></audio>');
            }
        });

        image_frame.on('open',function() {
            // // On open, get the id from the hidden input
            // // and select the appropiate images in the media manager
            var selection =  image_frame.state().get('selection');
            var currentId = parseInt(image_input.val(), 10);
            if (currentId && currentId > 0) {
                var att = wp.media.attachment(currentId);
                att.fetch();
                selection.add(att ? [att] : []);
            }
        });

		image_frame.open();
	});
}


function GLOBALChangeLinkFieldsIndex(item, new_index) {
	var media_field = item.find('div.media-field')
	var text_field = item.find('.options-field.text')
	var new_name = 'global_links['+new_index+'][attach_id]'
	media_field.find('input').attr('name', new_name)
	media_field.find('input').attr('id', new_name)
	new_name = 'global_links['+new_index+'][label]'
	text_field.find('input').attr('name', new_name)
}

