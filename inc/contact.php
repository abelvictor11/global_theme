<?php
add_action( 'wp_ajax_global_contact_send', 'global_contact_send' );
add_action( 'wp_ajax_nopriv_global_contact_send', 'global_contact_send' );

function global_contact_send() {
	$options_json = get_option('global_option_name');
	$OPTIONS = isset($options_json) ? json_decode($options_json, true) : array();
	$response = array(
		'error' => 1,
		'msg' => __('Ocurrió un error, intenta de nuevo', 'global')
	);
	// echo json_encode($response);
	// die();
	if (!isset($_POST['session_id']) && (isset($_POST['person_altdrss']) && !strlen($_POST['person_altdrss'])) ) {
		$name = isset($_POST['person_name']) ? validateData($_POST['person_name'], 'text') : null;
		$email = isset($_POST['person_email']) ? validateData($_POST['person_email'], 'email') : null;
		$phone = isset($_POST['person_phone']) ? validateData($_POST['person_phone'], 'phone') : null;
		$message = isset($_POST['person_message']) ? validateData($_POST['person_message'], 'message') : null;
		if(!$name || !$email){
			// http_response_code(403);
			$response['msg'] = __('Por favor completa los campos requeridos', 'global');
		}else{
			$html = '';
			$html .= '<p><strong>Name:</strong> '.$name.'</p>';
			$html .= '<p><strong>Email:</strong> '.$email.'</p>';
			if($phone){
				$html .= '<p><strong>Phone:</strong> '.$phone.'</p>';
			}
			if($message){
				$html .= '<p><strong>Message:</strong> '.$message.'</p>';
			}
			// require_once __DIR__ . "/PHPMailer/PHPMailerAutoload.php";
			// $mail = new PHPMailer;
			// $mail->isSMTP();
			// $mail->SMTPDebug = 0;
			// $mail->CharSet = "UTF-8";
			// $mail->SMTPAuth = true;
			// $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
			// $mail->Host = SMTP_HOST;
			// $mail->SMTPSecure = SMTP_SECURE;
			// $mail->Port = SMTP_PORT;
			// $mail->Username = SMTP_USERNAME;
			// $mail->Password = SMTP_PASSWORD;
			// $mail->addAddress(TO_EMAIL, TO_NAME);
			// $mail->Subject = TO_SUBJECT;
			// $mail->msgHTML($html);
			// $mail_sent = $mail->send();
			$headers = array('Content-Type: text/html; charset=UTF-8');
			$to_email = isset($OPTIONS['email']) && !empty($OPTIONS['email']) ? $OPTIONS['email'] : get_option('admin_email');
			$mail_sent = wp_mail($to_email, 'Contacto desde globalpacificsas.com', $html, $headers);
			if ($mail_sent) {
				$response['error'] = 0;
				$response['msg'] = __('Gracias, hemos recibido su mensaje', 'global');
			}else{
				// http_response_code(403);
				// $response['msg'] = "Oops! Something went wrong and we couldn't send your message.";
			}
		}
	}else{
		// http_response_code(403);
		$response['msg'] = __('Ocurrió un error enviando el mensaje', 'global');
	}
	echo json_encode($response);
	die();
}


function validateData($value, $type = null){
	switch ($type) {	
		case 'email':
		$lower_email = strtolower($value);
		$nospace_email=preg_replace('/\s+/', '', $lower_email);
		return  filter_var($nospace_email, FILTER_VALIDATE_EMAIL);
		case 'number':
		return  strlen($value) ? intval($value) : null;       
		case 'checkbox':
		$nvalue = isset($value) && !empty($value) && !is_null($value) ? 'on' : null;
		return   $nvalue;
		case 'phone':
		$phone = isset($value) ? htmlspecialchars(strip_tags($value), ENT_QUOTES, 'UTF-8') : null;  
		return  strlen($phone) > 5 ? $phone : null;
		default:  
		return  isset($value) ? sanitize($value) : null;  
	}  
}

function cleanInput($input) {
	$search = array(
		'@<script[^>]*?>.*?</script>@si',   // Strip out javascript
		'@<[\/\!]*?[^<>]*?>@si',            // Strip out HTML tags
		'@<style[^>]*?>.*?</style>@siU',    // Strip style tags properly
		'@<![\s\S]*?--[ \t\n\r]*>@'         // Strip multi-line comments
	);
	$output = preg_replace($search, '', $input);
	return $output;
}

function sanitize($input) {
	$output = cleanInput($input);
	return $output;
}