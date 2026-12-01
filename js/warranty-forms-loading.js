/**
 * Loading para Formularios de Garantías y Devoluciones
 * Muestra spinner mientras se procesa el envío
 */

(function() {
    'use strict';
    
    // Esperar a que el DOM esté listo
    document.addEventListener('DOMContentLoaded', function() {
        
        // Formulario de Garantías
        const warrantyForm = document.getElementById('gp-warranty-form');
        const warrantyOverlay = document.getElementById('gp-loading-overlay');
        
        if (warrantyForm && warrantyOverlay) {
            warrantyForm.addEventListener('submit', function(e) {
                // Validar que el formulario sea válido antes de mostrar loading
                if (warrantyForm.checkValidity()) {
                    // Mostrar overlay
                    warrantyOverlay.classList.add('active');
                    
                    // Agregar clase al formulario
                    warrantyForm.classList.add('submitting');
                    
                    // Deshabilitar botón de envío
                    const submitBtn = warrantyForm.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('loading');
                    }
                    
                    // El formulario se enviará normalmente (POST tradicional)
                    // El loading se ocultará cuando la página se recargue
                }
            });
        }
        
        // Formulario de Devoluciones
        const returnForm = document.getElementById('gp-return-form');
        const returnOverlay = document.getElementById('gp-loading-overlay-return');
        
        if (returnForm && returnOverlay) {
            returnForm.addEventListener('submit', function(e) {
                // Validar que el formulario sea válido antes de mostrar loading
                if (returnForm.checkValidity()) {
                    // Mostrar overlay
                    returnOverlay.classList.add('active');
                    
                    // Agregar clase al formulario
                    returnForm.classList.add('submitting');
                    
                    // Deshabilitar botón de envío
                    const submitBtn = returnForm.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('loading');
                    }
                    
                    // El formulario se enviará normalmente (POST tradicional)
                    // El loading se ocultará cuando la página se recargue
                }
            });
        }
        
        // Ocultar loading si el usuario usa el botón "Atrás" del navegador
        window.addEventListener('pageshow', function(event) {
            if (event.persisted) {
                // La página se cargó desde caché (botón atrás)
                if (warrantyOverlay) warrantyOverlay.classList.remove('active');
                if (returnOverlay) returnOverlay.classList.remove('active');
                if (warrantyForm) warrantyForm.classList.remove('submitting');
                if (returnForm) returnForm.classList.remove('submitting');
            }
        });
    });
})();
