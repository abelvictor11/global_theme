<!-- Loading Overlay -->
<div class="gp-form-loading-overlay" id="gp-loading-overlay-return">
    <div class="gp-loading-content">
        <div class="gp-spinner"></div>
        <div class="gp-loading-text">Enviando solicitud de devolución...</div>
        <div class="gp-loading-subtext">Por favor espera un momento</div>
    </div>
</div>

<div class="gp-warranty-form-container">
    <div class="gp-form-header">
        <h2>Solicitud de Devolución</h2>
        <p>Por favor, diligencia este formulario y envíalo junto con el producto correspondiente. Todos los campos marcados con <span class="required">*</span> son obligatorios.</p>
    </div>
    
    <form id="gp-return-form" class="gp-form" method="POST" action="" enctype="multipart/form-data">
        <!-- Honeypot para spam -->
        <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">
        
        <!-- Campo oculto para identificar el formulario de devolución -->
        <input type="hidden" name="gp_return_submit" value="1">
        
        <!-- Sección: Información del Cliente -->
        <div class="gp-form-section">
            <h3 class="gp-section-title">
                <span class="gp-section-icon">👤</span>
                Información del Cliente
            </h3>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-12">
                    <label for="customer_name">Razón Social (Nombre de la empresa) <span class="required">*</span></label>
                    <input type="text" id="customer_name" name="customer_name" class="gp-form-control" required>
                </div>
            </div>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-6">
                    <label for="customer_email">Email <span class="required">*</span></label>
                    <input type="email" id="customer_email" name="customer_email" class="gp-form-control" required>
                </div>
                <div class="gp-form-group gp-col-6">
                    <label for="customer_phone">Teléfono <span class="required">*</span></label>
                    <input type="tel" id="customer_phone" name="customer_phone" class="gp-form-control" required>
                </div>
            </div>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-6">
                    <label for="customer_id_number">NIT<span class="required">*</span></label>
                    <input type="text" id="customer_id_number" name="customer_id_number" class="gp-form-control" required>
                </div>
                <div class="gp-form-group gp-col-6">
                    <label for="customer_city">Ciudad <span class="required">*</span></label>
                    <input type="text" id="customer_city" name="customer_city" class="gp-form-control" required>
                </div>
            </div>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-12">
                    <label for="customer_address">Dirección <span class="required">*</span></label>
                    <input type="text" id="customer_address" name="customer_address" class="gp-form-control" required>
                </div>
            </div>
        </div>
        
        <!-- Sección: Información del Producto -->
        <div class="gp-form-section">
            <h3 class="gp-section-title">
                <span class="gp-section-icon">📦</span>
                Información del Producto
            </h3>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-6">
                    <label for="product_reference_manual">Referencia del Producto <span class="required">*</span></label>
                    <input type="text" id="product_reference_manual" name="product_reference" class="gp-form-control" placeholder="Ej: REF-001" required>
                    <small style="color: #666;">Ingresa la referencia del producto</small>
                </div>
                <div class="gp-form-group gp-col-6">
                    <label for="product_name_manual">Nombre del Producto <span class="required">*</span></label>
                    <input type="text" id="product_name_manual" name="product_name" class="gp-form-control" placeholder="Ej: Nasa para piscina" required>
                    <small style="color: #666;">Ingresa el nombre del producto</small>
                </div>
                <input type="hidden" id="product_id" name="product_id" value="0">
            </div>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-6">
                    <label for="purchase_date">Fecha de Compra <span class="required">*</span></label>
                    <input type="date" id="purchase_date" name="purchase_date" class="gp-form-control" required>
                </div>
                <div class="gp-form-group gp-col-6">
                    <label for="invoice_number">Número de Factura <span class="required">*</span></label>
                    <input type="text" id="invoice_number" name="invoice_number" class="gp-form-control" required>
                </div>
            </div>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-6">
                    <label for="product_quantity">Cantidad de Artículos <span class="required">*</span></label>
                    <input type="number" id="product_quantity" name="product_quantity" class="gp-form-control" min="1" value="1" required>
                    <small style="color: #666;">Ingresa la cantidad de artículos a devolver</small>
                </div>
            </div>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-12">
                    <label for="reason">Motivo de la Devolución <span class="required">*</span></label>
                    <textarea id="reason" name="reason" class="gp-form-control" rows="5" placeholder="Describa el motivo por el cual desea devolver el producto..." required></textarea>
                </div>
            </div>
        </div>
        
        <!-- Sección: Archivos Adjuntos -->
        <div class="gp-form-section">
            <h3 class="gp-section-title">
                <span class="gp-section-icon">📎</span>
                Archivos Adjuntos
            </h3>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-12">
                    <label for="attachments">Incluya imágenes y/o videos explicando la falla</label>
                    <p class="gp-help-text">Puede adjuntar fotos del producto, factura, videos, etc. (Máximo 5 archivos, 25MB cada uno)</p>
                    <div class="gp-file-upload-wrapper">
                        <button type="button" class="gp-btn-upload select-files-btn">
                            <span class="upload-icon">📎</span> Seleccionar Archivos
                        </button>
                        <input type="file" id="attachments" name="attachments[]" class="gp-form-control-file gp-attachments-input" style="display: none;" multiple accept="image/*,video/*,.pdf,.doc,.docx">
                        <span class="file-count-info">0 de 5 archivos</span>
                    </div>
                    <div class="gp-file-preview"></div>
                </div>
            </div>
            
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-12">
                    <label for="equipment_serial">Serial del Equipo</label>
                    <input type="text" id="equipment_serial" name="equipment_serial" class="gp-form-control" placeholder="Ej: SN123456789">
                    <small style="color: #666;">Ingresa el número de serial del equipo si está disponible</small>
                </div>
            </div>
        </div>
        
        <!-- Términos y Condiciones -->
        <div class="gp-form-section">
            <div class="gp-form-row">
                <div class="gp-form-group gp-col-12">
                    <div class="gp-info-box" style="background: #f8f9fa; padding: 20px; margin-bottom: 20px; border-radius: 4px;">
                        <h4 style="margin-top: 0; color: #333; font-size: 16px; margin-bottom: 12px;">📋 Información Importante sobre Garantías y Devoluciones</h4>
                        <p style="margin: 0; line-height: 1.6; color: #333; font-size: 14px;">
                            Ten en cuenta que los <strong>costos de envío y embalaje deberán ser asumidos por el cliente</strong>, tanto para los artículos que requieran revisión por garantía como para aquellos que se deseen devolver.
                        </p>
                        <p style="margin: 12px 0 0 0; line-height: 1.6; color: #333; font-size: 14px;">
                            Todos los <strong>cambios y devoluciones deben gestionarse dentro de los 30 días calendario</strong> posteriores a la fecha de compra. Para que la solicitud de devolución sea aceptada, el producto debe estar en las mismas condiciones en que fue entregado, sin uso, y conservar su empaque original y etiquetado intacto.
                        </p>
                    </div>
                    <div class="gp-checkbox-group">
                        <input type="checkbox" id="terms_conditions" name="terms_conditions" required>
                          <label for="terms_conditions">
                            He leído y acepto las <a href="/wp-content/uploads/Garantias-2026-1.pdf" target="_blank">condiciones de garantía</a> y <a href="/wp-content/uploads/Devoluciones-2026-1.pdf" target="_blank">las condiciones de devolución</a> descritas<span class="required">*</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Botón de Envío -->
        <div class="gp-form-actions">
            <button type="submit" class="gp-btn gp-btn-primary" id="submit_return">
                <span class="gp-btn-text">Enviar Solicitud de Devolución</span>
                <span class="gp-btn-loader" style="display:none;">
                    <span class="gp-spinner"></span> Enviando...
                </span>
            </button>
        </div>
        
        <!-- Mensajes -->
        <div id="form_message" class="gp-form-message" style="display:none;"></div>
    </form>
</div>
