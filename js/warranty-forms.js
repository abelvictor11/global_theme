/**
 * Sistema de Garantías y Devoluciones - JavaScript
 * Global Pacific S.A.S.
 */

(function($) {
    'use strict';
    
    // Variables globales
    let searchTimeout = null;
    let selectedProduct = null;
    
    // Inicialización
    $(document).ready(function() {
        initProductSearch();
        initFileUpload();
        initFormSubmit('#gp-warranty-form', 'gp_submit_warranty');
        initFormSubmit('#gp-return-form', 'gp_submit_return');
    });
    
    // ======================================================================
    // BÚSQUEDA DE PRODUCTOS
    // ======================================================================
    
    function initProductSearch() {
        const $searchInput = $('#product_search');
        const $resultsContainer = $('#product_search_results');
        
        // Búsqueda con debounce
        $searchInput.on('input', function() {
            const searchTerm = $(this).val().trim();
            
            clearTimeout(searchTimeout);
            
            if (searchTerm.length < 2) {
                $resultsContainer.removeClass('active').empty();
                return;
            }
            
            $resultsContainer.addClass('active').html(
                '<div class="gp-search-loading">' + gpFormsData.strings.searching + '</div>'
            );
            
            searchTimeout = setTimeout(function() {
                searchProducts(searchTerm);
            }, 500);
        });
        
        // Cerrar resultados al hacer click fuera
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.gp-product-search-wrapper').length) {
                $resultsContainer.removeClass('active');
            }
        });
        
        // Remover producto seleccionado
        $(document).on('click', '#remove_product', function() {
            clearSelectedProduct();
        });
    }
    
    function searchProducts(searchTerm) {
        $.ajax({
            url: gpFormsData.ajaxurl,
            type: 'POST',
            data: {
                action: 'gp_search_products',
                search: searchTerm
            },
            success: function(response) {
                displaySearchResults(response);
            },
            error: function() {
                $('#product_search_results').html(
                    '<div class="gp-search-no-results">' + gpFormsData.strings.error + '</div>'
                );
            }
        });
    }
    
    function displaySearchResults(response) {
        const $resultsContainer = $('#product_search_results');
        
        if (!response.success || response.products.length === 0) {
            $resultsContainer.html(
                '<div class="gp-search-no-results">' + gpFormsData.strings.noResults + '</div>'
            );
            return;
        }
        
        let html = '';
        response.products.forEach(function(product) {
            const imageUrl = product.image || gpFormsData.placeholderImage || '';
            html += '<div class="gp-search-result-item" data-product=\'' + JSON.stringify(product) + '\'>';
            if (imageUrl) {
                html += '<img src="' + imageUrl + '" alt="' + product.title + '" class="gp-search-result-image">';
            }
            html += '<div class="gp-search-result-info">';
            html += '<h4>' + product.title + '</h4>';
            html += '<p><strong>SKU:</strong> ' + (product.sku || 'N/A') + '</p>';
            html += '</div>';
            html += '</div>';
        });
        
        $resultsContainer.html(html);
        
        // Click en resultado
        $('.gp-search-result-item').on('click', function() {
            const product = JSON.parse($(this).attr('data-product'));
            selectProduct(product);
        });
    }
    
    function selectProduct(product) {
        selectedProduct = product;
        
        // Llenar campos ocultos
        $('#product_id').val(product.id);
        $('#product_reference').val(product.sku || product.title);
        $('#product_name').val(product.title);
        
        // Mostrar producto seleccionado
        const imageUrl = product.image || '';
        $('#selected_product_image').attr('src', imageUrl);
        $('#selected_product_name').text(product.title);
        $('#selected_product_sku').text(product.sku || 'N/A');
        $('#selected_product_display').fadeIn();
        
        // Limpiar búsqueda
        $('#product_search').val('');
        $('#product_search_results').removeClass('active').empty();
    }
    
    function clearSelectedProduct() {
        selectedProduct = null;
        $('#product_id').val('');
        $('#product_reference').val('');
        $('#product_name').val('');
        $('#selected_product_display').fadeOut();
    }
    
    // ======================================================================
    // MANEJO DE ARCHIVOS
    // ======================================================================
    
    function initFileUpload() {
        // Usar delegación de eventos para manejar múltiples formularios
        $(document).on('click', '.select-files-btn', function() {
            // Encontrar el input file en el mismo wrapper
            $(this).closest('.gp-file-upload-wrapper').find('.gp-attachments-input').click();
        });
        
        // Cuando se seleccionan archivos
        $(document).on('change', '.gp-attachments-input', function() {
            const $input = $(this);
            const files = Array.from(this.files);
            const $wrapper = $input.closest('.gp-file-upload-wrapper');
            const $preview = $wrapper.siblings('.gp-file-preview');
            const $counter = $wrapper.find('.file-count-info');
            
            // Obtener el array de archivos específico de este formulario
            const formId = $input.closest('form').attr('id');
            if (!window.formFiles) window.formFiles = {};
            if (!window.formFiles[formId]) window.formFiles[formId] = [];
            
            addFilesToList(files, formId, $preview, $counter);
            // Limpiar el input para permitir seleccionar el mismo archivo de nuevo
            $input.val('');
        });
    }
    
    function addFilesToList(newFiles, formId, $preview, $counter) {
        const formFiles = window.formFiles[formId];
        
        // Validar cantidad total de archivos
        if (formFiles.length + newFiles.length > 5) {
            showMessage('error', 'Máximo 5 archivos permitidos. Ya tienes ' + formFiles.length + ' archivo(s) seleccionado(s).');
            return;
        }
        
        // Validar cada archivo nuevo
        for (let i = 0; i < newFiles.length; i++) {
            const file = newFiles[i];
            const fileSizeMB = file.size / 1024 / 1024;
            
            // Validar tamaño (25MB)
            if (fileSizeMB > 25) {
                showMessage('error', 'El archivo "' + file.name + '" excede el tamaño máximo de 25MB.');
                continue;
            }
            
            // Evitar archivos duplicados (mismo nombre y tamaño)
            const isDuplicate = formFiles.some(f => 
                f.name === file.name && f.size === file.size
            );
            
            if (isDuplicate) {
                showMessage('error', 'El archivo "' + file.name + '" ya está seleccionado.');
                continue;
            }
            
            // Agregar archivo a la lista
            formFiles.push(file);
        }
        
        // Actualizar vista previa
        updateFilePreview(formId, $preview, $counter);
    }
    
    function updateFilePreview(formId, $preview, $counter) {
        const formFiles = window.formFiles[formId];
        
        $preview.empty();
        
        if (formFiles.length === 0) {
            $counter.text('0 de 5 archivos');
            return;
        }
        
        // Actualizar contador
        $counter.text(formFiles.length + ' de 5 archivos');
        
        // Mostrar cada archivo con botón de eliminar
        formFiles.forEach(function(file, index) {
            const fileIcon = getFileIcon(file.name);
            const $item = $('<div class="gp-file-preview-item" data-index="' + index + '" data-form-id="' + formId + '"></div>');
            
            $item.html(`
                <div class="file-info">
                    <span class="file-icon">${fileIcon}</span>
                    <div class="file-details">
                        <span class="file-name">${file.name}</span>
                        <span class="file-size">${formatFileSize(file.size)}</span>
                    </div>
                </div>
                <button type="button" class="btn-remove-file" data-index="${index}" data-form-id="${formId}" title="Eliminar archivo">
                    <span>✕</span>
                </button>
            `);
            
            $preview.append($item);
        });
        
        // Ya no actualizamos el input file, los archivos se agregan manualmente al FormData
    }
    
    function removeFile(index, formId) {
        const formFiles = window.formFiles[formId];
        formFiles.splice(index, 1);
        
        // Encontrar el preview y counter de este formulario
        const $form = $('#' + formId);
        const $preview = $form.find('.gp-file-preview');
        const $counter = $form.find('.file-count-info');
        
        updateFilePreview(formId, $preview, $counter);
    }
    
    // Event delegation para botones de eliminar
    $(document).on('click', '.btn-remove-file', function() {
        const index = parseInt($(this).data('index'));
        const formId = $(this).data('form-id');
        removeFile(index, formId);
    });
    
    // NOTA: Ya no necesitamos updateFormFilesInput porque agregamos los archivos
    // manualmente al FormData en lugar de actualizar el input file.
    // Esto evita problemas de compatibilidad con DataTransfer en algunos navegadores.
    
    function getFileIcon(filename) {
        const ext = filename.split('.').pop().toLowerCase();
        
        if (['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp', 'svg', 'heic', 'heif'].includes(ext)) {
            return '🖼️';
        } else if (['mp4', 'mov', 'avi', 'wmv', 'flv', 'webm', 'mpg', 'mpeg', 'm4v', '3gp', '3g2', 'mkv', 'ogv'].includes(ext)) {
            return '🎥';
        } else if (['pdf'].includes(ext)) {
            return '📄';
        } else if (['doc', 'docx'].includes(ext)) {
            return '📝';
        }
        return '📎';
    }
    
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }
    
    // ======================================================================
    // ENVÍO DE FORMULARIOS
    // ======================================================================
    
    function initFormSubmit(formSelector, ajaxAction) {
        $(formSelector).on('submit', function(e) {
            e.preventDefault();
            
            const $form = $(this);
            const $submitBtn = $form.find('button[type="submit"]');
            const $messageContainer = $form.find('#form_message');
            
            // Validar formulario
            if (!validateForm($form)) {
                // Ocultar overlay si se mostró antes de la validación
                const overlayId = formSelector === '#gp-warranty-form' ? 
                    '#gp-loading-overlay' : '#gp-loading-overlay-return';
                $(overlayId).removeClass('active');
                $form.removeClass('submitting');
                $submitBtn.prop('disabled', false).removeClass('loading');
                return;
            }
            
            // Preparar datos
            const formData = new FormData(this);
            formData.append('action', ajaxAction);
            formData.append('nonce', gpFormsData.nonce);
            
            // Agregar archivos manualmente desde window.formFiles
            const formId = $form.attr('id');
            if (window.formFiles && window.formFiles[formId] && window.formFiles[formId].length > 0) {
                console.log('GP Forms: Agregando ' + window.formFiles[formId].length + ' archivos manualmente');
                window.formFiles[formId].forEach(function(file, index) {
                    formData.append('attachments[]', file);
                    console.log('Archivo ' + index + ': ' + file.name + ' (' + file.size + ' bytes)');
                });
            } else {
                console.log('GP Forms: No hay archivos en window.formFiles');
            }
            
            // Deshabilitar botón
            $submitBtn.prop('disabled', true).addClass('loading');
            $messageContainer.hide();
            
            // Enviar
            $.ajax({
                url: gpFormsData.ajaxurl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        showMessage('success', response.message, $messageContainer);
                        $form[0].reset();
                        clearSelectedProduct();
                        
                        // Limpiar archivos seleccionados del formulario específico
                        const formId = $form.attr('id');
                        if (window.formFiles && window.formFiles[formId]) {
                            window.formFiles[formId] = [];
                            const $preview = $form.find('.gp-file-preview');
                            const $counter = $form.find('.file-count-info');
                            $preview.empty();
                            $counter.text('0 de 5 archivos');
                        }
                        
                        // Scroll al mensaje
                        $('html, body').animate({
                            scrollTop: $messageContainer.offset().top - 100
                        }, 500);
                    } else {
                        showMessage('error', response.message, $messageContainer);
                    }
                },
                error: function() {
                    showMessage('error', 'Error al enviar la solicitud. Por favor intenta de nuevo.', $messageContainer);
                },
                complete: function() {
                    $submitBtn.prop('disabled', false).removeClass('loading');
                }
            });
        });
    }
    
    // ======================================================================
    // VALIDACIÓN
    // ======================================================================
    
    function validateForm($form) {
        let isValid = true;
        let missingFields = [];
        
        // Validar campos requeridos
        $form.find('[required]').each(function() {
            const $field = $(this);
            const fieldName = $field.attr('name') || $field.attr('id') || 'campo sin nombre';
            
            // Validar checkbox
            if ($field.attr('type') === 'checkbox') {
                if (!$field.is(':checked')) {
                    $field.closest('.gp-checkbox-group').addClass('error');
                    missingFields.push(fieldName);
                    isValid = false;
                } else {
                    $field.closest('.gp-checkbox-group').removeClass('error');
                }
            } else {
                // Validar otros campos
                const value = $field.val().trim();
                
                if (!value) {
                    $field.addClass('error');
                    missingFields.push(fieldName);
                    isValid = false;
                } else {
                    $field.removeClass('error');
                }
            }
        });
        
        // Log para debug
        if (missingFields.length > 0) {
            console.log('Campos faltantes:', missingFields);
        }
        
        // Validar email
        const $email = $form.find('input[type="email"]');
        if ($email.length && $email.val()) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test($email.val())) {
                $email.addClass('error');
                showMessage('error', 'Por favor ingresa un email válido.');
                isValid = false;
            } else {
                $email.removeClass('error');
            }
        }
        
        // Validar producto seleccionado
        const $productReference = $form.find('#product_reference');
        if ($productReference.length && !$productReference.val()) {
            showMessage('error', 'Por favor selecciona un producto de la lista de búsqueda.');
            isValid = false;
        }
        
        // Validar términos y condiciones
        const $termsCheckbox = $form.find('#terms_conditions');
        if ($termsCheckbox.length && !$termsCheckbox.is(':checked')) {
            showMessage('error', 'Debes aceptar los términos y condiciones para continuar.');
            isValid = false;
        }
        
        if (!isValid) {
            showMessage('error', 'Por favor completa todos los campos requeridos.');
        }
        
        return isValid;
    }
    
    // ======================================================================
    // MENSAJES
    // ======================================================================
    
    function showMessage(type, message, $container) {
        if (!$container) {
            $container = $('#form_message');
        }
        
        $container
            .removeClass('success error info')
            .addClass(type)
            .html(message)
            .fadeIn();
        
        // Auto-ocultar mensajes de error después de 5 segundos
        if (type === 'error') {
            setTimeout(function() {
                $container.fadeOut();
            }, 5000);
        }
    }
    
    // ======================================================================
    // UTILIDADES
    // ======================================================================
    
    // Remover clase de error al escribir
    $(document).on('input change', '.gp-form-control', function() {
        $(this).removeClass('error');
    });
    
    // Remover clase de error del checkbox al marcarlo
    $(document).on('change', 'input[type="checkbox"]', function() {
        if ($(this).is(':checked')) {
            $(this).closest('.gp-checkbox-group').removeClass('error');
        }
    });
    
    // Establecer fecha máxima en campos de fecha (hoy)
    const today = new Date().toISOString().split('T')[0];
    $('input[type="date"]').attr('max', today);
    
})(jQuery);
