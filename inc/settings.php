<?php
global $schema_settings;
$schema_settings = array(
    // === INFORMACIÓN BÁSICA ===
    "phone" => array(
        "label" => "Teléfono",
        "type" => "text"
    ),
    "address" => array(
        "label" => "Dirección completa",
        "type" => "text"
    ),
    "email" => array(
        "label" => "Email",
        "type" => "text"
    ),
    
    // === SEO - INFORMACIÓN DE LA EMPRESA ===
    "company_name" => array(
        "label" => "Nombre de la Empresa (SEO)",
        "type" => "text"
    ),
    "company_description" => array(
        "label" => "Descripción de la Empresa (máx 160 caracteres)",
        "type" => "textarea"
    ),
    "company_logo" => array(
        "label" => "URL del Logo (para Schema)",
        "type" => "text"
    ),
    
    // === SEO - UBICACIÓN ===
    "street_address" => array(
        "label" => "Calle y número",
        "type" => "text"
    ),
    "city" => array(
        "label" => "Ciudad",
        "type" => "text"
    ),
    "state" => array(
        "label" => "Departamento",
        "type" => "text"
    ),
    "postal_code" => array(
        "label" => "Código Postal",
        "type" => "text"
    ),
    "country" => array(
        "label" => "País (código ISO: CO)",
        "type" => "text"
    ),
    "latitude" => array(
        "label" => "Latitud (Google Maps)",
        "type" => "text"
    ),
    "longitude" => array(
        "label" => "Longitud (Google Maps)",
        "type" => "text"
    ),
    
    // === SEO - HORARIOS ===
    "opening_hours" => array(
        "label" => "Horario (ej: Lu-Vi 08:00-18:00, Sa 09:00-13:00)",
        "type" => "text"
    ),
    
    // === SEO - REDES SOCIALES ===
    "facebook_url" => array(
        "label" => "URL de Facebook",
        "type" => "text"
    ),
    "instagram_url" => array(
        "label" => "URL de Instagram",
        "type" => "text"
    ),
    "youtube_url" => array(
        "label" => "URL de YouTube",
        "type" => "text"
    ),
    "linkedin_url" => array(
        "label" => "URL de LinkedIn",
        "type" => "text"
    ),
    
    // === SEO - GOOGLE REVIEWS ===
    "google_place_id" => array(
        "label" => "Google Place ID",
        "type" => "text"
    ),
    "google_reviews_rating" => array(
        "label" => "Calificación Google (ej: 4.8)",
        "type" => "text"
    ),
    "google_reviews_count" => array(
        "label" => "Número de reseñas Google",
        "type" => "text"
    ),
    
    // === SEO - PRODUCTOS ===
    "show_prices_schema" => array(
        "label" => "Mostrar precios en Schema (SEO)",
        "type" => "checkbox"
    ),
    "currency_code" => array(
        "label" => "Código de moneda (COP)",
        "type" => "text"
    ),
    // Configuración Cloudflare para adjuntos de garantías/devoluciones
    "cloudflare_enabled" => array(
        "label" => "Habilitar Cloudflare para adjuntos",
        "type" => "checkbox"
    ),
    "cloudflare_account_id" => array(
        "label" => "Cloudflare Account ID",
        "type" => "text"
    ),
    "cloudflare_api_token" => array(
        "label" => "Cloudflare API Token",
        "type" => "text"
    ),
    "cloudflare_bucket_name" => array(
        "label" => "R2 Bucket Name",
        "type" => "text"
    ),
    "cloudflare_public_url" => array(
        "label" => "R2 Public URL (ej: https://pub-xxx.r2.dev)",
        "type" => "text"
    ),
    "cloudflare_access_key_id" => array(
        "label" => "R2 S3 Access Key ID",
        "type" => "text"
    ),
    "cloudflare_secret_access_key" => array(
        "label" => "R2 S3 Secret Access Key",
        "type" => "text"
    ),
    "cloudflare_s3_endpoint" => array(
        "label" => "R2 S3 Endpoint (ej: https://xxx.r2.cloudflarestorage.com)",
        "type" => "text"
    ),
);

/*
Settings page
*/

class MySettingsPage
{

    public function __construct()
    {
        add_action( 'admin_menu', array( $this, 'add_plugin_page' ) );
        add_action( 'admin_init', array( $this, 'page_init' ) );
        if(isset($_POST['settings_sent'])){
            $this->save();
        }
    }

    public function add_plugin_page()
    {
        add_menu_page(
            'Settings', 
            'GLOBAL', 
            'edit_posts', 
            'global-setting-admin', 
            array( $this, 'create_admin_page' )
        );        
    }
  
    public function create_admin_page()
    {
        global $options;
    
        ?>
        <div class="wrap">  
            <form method="post">
                <?php if(isset($_POST['settings_sent'])){ ?>
                <div id="setting-error-settings_updated" class="updated settings-error">
                  <p><strong>Settings updated</strong></p>
                </div>
                <?php }else{ ?>
                  <input type="hidden" name="settings_sent" value="1" />
                  <?php
                  wp_nonce_field( 'theme_settings_nonce', 'settings_nonce' );
                  settings_fields( 'global_option_group' );   
                  do_settings_sections( 'global-setting-admin' );
                  submit_button(); 
                  ?>   
                <?php } ?>


                  
            </form>
        </div>
        <?php
    }
  
    public function page_init()
    {        
        register_setting(
            'global_option_group',
            'global_option_name',
            array( $this, 'sanitize' )
        );
        add_settings_section(
            'setting_section_id',
            '',
            array( $this, 'print_section_info' ),
            'global-setting-admin'
        );  
    }

    public function sanitize( $input )
    {
        $new_input = array();
        return $new_input;
    }
  
    public function print_section_info()
    {

        //global $schema;
        global $schema_settings;
        global $OPTIONS;

        ?>
        <?php //screen_icon('options-general'); ?>
        <h2>GLOBAL Settings</h2>

        <?php 
        //$html = '<ul class="global-settings">';
        foreach ($schema_settings as $key => $field) {
            $data = null;
            if(isset($field["multiple"])){
                $data = isset($OPTIONS[$key]) ? $OPTIONS[$key] : array(); 
                if(!is_array($data)){
                    $data = array($OPTIONS[$key]);
                }
            }else{
                $data = isset($OPTIONS[$key]) ? stripslashes($OPTIONS[$key]) : null; 
            }
            //global_form_get_field($key, $field, $data, true, false);
            ?>
            <div class="options-field">
                
            <label><?php echo $field["label"] ?></label>
            <?php if($field["type"] == "json"): ?>
            <textarea class="settings-textarea" name="<?php echo $key ?>"><?php echo $data ?></textarea>
            <?php elseif($field["type"] == "media"): 
                $img = $data ? wp_get_attachment_image_src($data, 'medium') : null;
            ?>
            <img src="<?php echo $img && isset($img[0]) ? $img[0] : '' ?>" class="preview-img key-<?php echo $key ?>" >
            <input type="hidden" value="<?php echo $data ?>" name="<?php echo $key ?>">
            <span class="button button-media" data-key="<?php echo $key ?>">Select image</span>
            <?php elseif(isset($field["input"]) && $field["input"] == "select"): ?>
            <select name="<?php echo $key ?><?php echo isset($field["multiple"]) ? '[]' : '' ?>" <?php echo isset($field["multiple"]) ? 'multiple' : '' ?>>
                <option value=""></option>
                <?php foreach ($field["options"] as $op_key => $option): ?>
                <option value="<?php echo $option[0] ?>" <?php echo in_array($option[0], $data) ? 'selected' : '' ?> ><?php echo $option[1] ?></option>
                <?php endforeach ?>
            </select>
            <?php elseif($field["type"] == "checkbox"): ?>
            <label style="display: flex; align-items: center; gap: 8px; font-weight: normal;">
                <input type="checkbox" name="<?php echo $key ?>" value="1" <?php echo $data ? 'checked' : '' ?>>
                <span>Habilitado</span>
            </label>
            <?php else: ?>
            <input type="<?php echo $field['type'] ?>" value="<?php echo $data ?>" name="<?php echo $key ?>">
            <?php endif ?>
            </div>
            <?php 
    	} 
        ?>
        <?php
    }
    private function save() {
        //check nonce
        if( !isset( $_POST['settings_nonce'] ) || !wp_verify_nonce( $_POST['settings_nonce'], 'theme_settings_nonce' ) ) 
            return;
        global $schema_settings;
        global $OPTIONS;
        global $options_path;
        $options_arr = array();
        foreach ($schema_settings as $key => $field) {
            $old = is_array($OPTIONS) && isset($OPTIONS[$key]) ? $OPTIONS[$key] : null;
            $new = null;
            if(isset($field['multiple'])){
                $new = isset($_POST[$key]) ? $_POST[$key] : array();
                if(!is_array($new)){
                    $new = array($_POST[$key]);
                }
            }elseif($field['type'] == 'checkbox'){
                // Checkbox: si no está en POST, es false; si está, es true
                $new = isset($_POST[$key]) && $_POST[$key] == '1' ? true : false;
            }else{
                $new = isset($_POST[$key]) ? stripslashes($_POST[$key]) : "";
            }
            //$new = isset($_POST[$key]) ? global_filter_var($field['type'], $_POST[$key]) : null;
            //$new = isset($_POST[$key]) ? global_validate_input($field, $_POST[$key] ) : null;
            // Guardar el valor (incluyendo checkboxes que pueden ser false)
            if(isset($field['multiple'])){
                $options_arr[$key] = $new;
            }elseif($field['type'] == 'checkbox'){
                // Siempre guardar el valor del checkbox (true o false)
                $options_arr[$key] = $new;
            }elseif(strlen($new)){
                $options_arr[$key] = $new;
            }                
        }    
        $options_json = json_encode($options_arr, JSON_UNESCAPED_UNICODE);
        if(strlen($options_json) > 2){
            update_option('global_option_name', $options_json);
        }else{
           delete_option('global_option_name');
        }
    }
}
  
if( is_admin() )
    $my_settings_page = new MySettingsPage();
