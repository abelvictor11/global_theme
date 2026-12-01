
jQuery(document).ready(function($) {
    // Función para el acordeón
    function initCategoriesAccordion() {
        $('.custom-categories-accordion .toggle').off('click').on('click', function(e) {
            e.preventDefault();
            
            var $this = $(this);
            var $children = $this.closest('li').find('.children');
            
            // Toggle de la clase activa
            $this.toggleClass('active');
            
            // Toggle de la visibilidad de subcategorías
            if ($children.is(':visible')) {
                $children.slideUp();
            } else {
                $children.slideDown();
            }
        });
    }
    
    // Inicializar el acordeón
    initCategoriesAccordion();
    
    // Reinicializar después de cargas AJAX (si es necesario)
    $(document).ajaxComplete(function() {
        setTimeout(initCategoriesAccordion, 100);
    });
});