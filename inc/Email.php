<?php

class Email
{

  public static function send($to_email, $to_name, $subject, $message, $from_email = null, $from_name = null, $cc = null, $bcc = null, $include_header = true, $attachments = array()){
    date_default_timezone_set("Etc/UTC");
    $smtp_from_name = $from_name ? $from_name : SMTP_FROM_NAME;
    $smtp_from_email = $from_email ? $from_email : SMTP_FROM_EMAIL;

    $html = Email::header($include_header);
    $html .= $message;
    $html .= Email::footer();
    require_once __DIR__ . "/PHPMailer/PHPMailerAutoload.php";
    $mail = new PHPMailer;
    $mail->isSMTP();
    $mail->SMTPDebug = 0;
    $mail->CharSet = "UTF-8";
    $mail->SMTPAuth = true;
    $mail->setFrom($smtp_from_email, $smtp_from_name);
    if($cc){
      foreach ($cc as $i => $c) {
        $mail->AddCC($c[0], $c[1]);
      }
    }
    if($bcc){
      foreach ($bcc as $i => $bc) {
        $mail->AddBCC($bc[0], $bc[1]);
      }
    }
    $mail->Host = SMTP_HOST;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port = SMTP_PORT;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->addAddress($to_email, $to_name);
    $mail->Subject = $subject;
    $mail->msgHTML($html);

    if($attachments){
      foreach ($attachments as $an_attachment) {
        $mail->addAttachment($an_attachment['path'], $an_attachment['name']);
      }
    }

    $mail_sent = $mail->send();
    if (!$mail_sent) {
      return array("error" => 1);
    } else {
      // $file_name = Email::store_txt($subject, $to_email, $to_name, $message, $smtp_from_email, $smtp_from_name);
      return array("error" => 0);
    }

  }

  // public static function store_txt($subject, $to_email, $to_name, $message, $smtp_from_email, $smtp_from_name){
  //   $file_name = "email-".time()."-$to_email-".sanitize_file_name(strtolower($subject)).".txt";
  //   $dirs = uploads_subdir("outbox");
  //   $file = fopen($dirs[0]."/".$file_name,"w");
  //   $full_msg = array(
  //     date('Y-m-d H:i:s', time()),
  //     $to_email, 
  //     $to_name, 
  //     $subject, 
  //     strip_tags($message, "<a><img>"), 
  //     $smtp_from_email, 
  //     $smtp_from_name
  //   );
  //   if(fwrite($file, json_encode($full_msg))){
  //     $success = true;
  //   }else{
  //     $error = true;
  //   }
  //   fclose($file);
  //   return $file_name;
  // }

  public static function header($include_header = true){
      return "<!DOCTYPE html PUBLIC \"-//W3C//DTD XHTML 1.0 Transitional//EN\" \"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd\">
    <html xmlns=\"http://www.w3.org/1999/xhtml\">
      <head>
        <meta http-equiv=\"Content-Type\" content=\"text/html; charset=UTF-8\">
        <style type=\"text/css\">
          h1,h2,h3,h4{display:block;font-family:Helvetica}.ExternalClass,.ExternalClass div,.ExternalClass font,.ExternalClass p,.ExternalClass span,.ExternalClass td,h1,h2,h3,h4,img{line-height:100%}h1,h2,h3,h4{letter-spacing:normal;margin:0 0 10px;text-align:center}h1,h2{font-style:normal;font-weight:700}#templateBody,#templateFooter,#templateHeader{background-color:#FFF;border-top:1px solid #FFF}#outlook a{padding:0}.ExternalClass,.ReadMsgBody{width:100%}a,blockquote,body,li,p,table,td{-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%}table,td{mso-table-lspace:0;mso-table-rspace:0}img{-ms-interpolation-mode:bicubic;border:0;height:auto;outline:0;text-decoration:none}table{border-collapse:collapse!important}#bodyCell,#bodyTable,body{height:100%!important;margin:0;padding:0;width:100%!important}#bodyCell{padding:20px}#templateContainer{width:600px;}#bodyTable,#templatePreheader,body{background-color:#FFF}h1{color:#!202020important;font-size:20px}h2{color:#404040!important;font-size:20px}h3,h4{font-style:italic;font-weight:400}.headerContent,.preheaderContent{text-align:left;font-family:Helvetica}h3{color:#606060!important;font-size:16px}h4{color:grey!important;font-size:14px}.preheaderContent{color:grey;font-size:10px;line-height:125%}.preheaderContent a .yshortcuts,.preheaderContent a:link,.preheaderContent a:visited{color:#606060;font-weight:400;text-decoration:underline}.headerContent{color:#505050;font-size:20px;font-weight:700;line-height:100%;vertical-align:middle;padding:0}.bodyContent,.footerContent{font-family:Helvetica;line-height:150%;text-align:center;padding:0 30px 20px}.headerContent a .yshortcuts,.headerContent a:link,.headerContent a:visited{color:#4d8cca;font-weight:400;text-decoration:underline}#footerImage,#headerImage{height:auto;max-width:600px;margin-top:-1px}.bodyContent{color:#505050;font-size:14px}.bodyContent a .yshortcuts,.bodyContent a:link,.bodyContent a:visited{color:#4d8cca;font-weight:400;text-decoration:underline}.bodyContent img{display:inline;height:auto;max-width:560px}.footerContent{color:#000;font-size:11px;text-align:center}.footerContent a .yshortcuts,.footerContent a span,.footerContent a:link,.footerContent a:visited{color:#000;font-weight:400;text-decoration:underline}.leftColumnContent,.rightColumnContent{font-family:Helvetica;font-size:14px;line-height:150%;text-align:left;padding:0 20px 20px}.templateColumnContainer{width:260px}#templateColumns{background-color:#fff;border-top:1px solid #FFF;border-bottom:1px solid #FFF}.leftColumnContent{color:#505050}.leftColumnContent a .yshortcuts,.leftColumnContent a:link,.leftColumnContent a:visited{color:#4d8cca;font-weight:400;text-decoration:underline}.rightColumnContent{color:#505050}.rightColumnContent a .yshortcuts,.rightColumnContent a:link,.rightColumnContent a:visited{color:#4d8cca;font-weight:400;text-decoration:underline}.leftColumnContent img,.rightColumnContent img{display:inline;height:auto;max-width:260px}img.spacer{height:1px}.link_icons a,.link_icons a:hover{text-decoration:none}.h3link{display:block}@media only screen and (max-width: 480px) {#footerImage,#headerImage,#templateContainer{max-width:600px!important;width:100%!important}#footerImage,#headerImage,#templateContainer,body{width:100%!important}a,blockquote,body,li,p,table,td{-webkit-text-size-adjust:none!important}body{min-width:100%!important}#bodyCell{padding:10px!important}#templatePreheader{display:none!important}#footerImage,#headerImage{height:auto!important}.footerContent a{display:block!important}}
        </style>
      </head>
      <body leftmargin=\"0\" marginwidth=\"0\" topmargin=\"0\" marginheight=\"0\" offset=\"0\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;margin: 0;padding: 0;background-color: #FFF;height: 100%!important;width: 100%!important;\">
      " . Email::header_body($include_header);
  }

  public static function header_body($include_header = true){
    $url = get_bloginfo("url");
    $image_url = get_bloginfo("template_url") . '/img/email-head.png';
    $header_image = null;
    if($include_header){
      $header_image = "<tr>
        <td align=\"center\" valign=\"top\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;\">
          <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" id=\"templateHeader\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;background-color: #FFF;border-top: 1px solid #FFF;border-collapse: collapse!important;\">
            <tr>
              <td valign=\"top\" class=\"headerContent\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;text-align: left;font-family: Helvetica;color: #505050;font-size: 20px;font-weight: 700;line-height: 100%;vertical-align: middle;padding: 0;\">
                <a href=\"".get_bloginfo("url")."\" target=\"_blank\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;color: #4d8cca;font-weight: 400;text-decoration: underline;\"><img src=\"$image_url\" style=\"width: 600px;line-height: 100%;-ms-interpolation-mode: bicubic;border: 0;height: 100px;outline: 0;text-decoration: none;margin-top: -1px;\" id=\"headerImage\" width=\"600\" height=\"100\" ></a>
              </td>
            </tr>
          </table>
        </td>
      </tr>";
    }
    return "<center>
          <table align=\"center\" border=\"0\" cellpadding=\"0\" cellspacing=\"0\" height=\"100%\" width=\"100%\" id=\"bodyTable\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;margin: 0;padding: 0;background-color: #FFF;border-collapse: collapse!important;height: 100%!important;width: 100%!important;\">
            <tr>
              <td align=\"center\" valign=\"top\" id=\"bodyCell\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;margin: 0;padding: 20px;height: 100%!important;width: 100%!important;\">
                <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" id=\"templateContainer\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;width: 600px;border-collapse: collapse!important;\">
                  ".$header_image."
                  <tr>
                    <td align=\"center\" valign=\"top\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;\">
                      <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" id=\"templateBody\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;background-color: #FFF;border-top: 1px solid #FFF;border-collapse: collapse!important;\">
                        <tr>
                          <td valign=\"top\" class=\"bodyContent\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;font-family: Helvetica;line-height: 150%;text-align: center;padding: 0 0 20px;color: #505050;font-size: 14px;\">";
  }


  public static function footer(){
      return Email::footer_body() . "
      </body>
    </html> ";
  }

  public static function footer_body(){
    $link = get_bloginfo("url");
    return "</td>
                    </tr>
                  </table>
                </td>
              </tr>
              <tr>
                <td align=\"center\" valign=\"top\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;\">
                  <table border=\"0\" cellpadding=\"0\" cellspacing=\"0\" width=\"100%\" id=\"templateFooter\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;background-color: #FFF;border-top: 1px solid #FFF;border-collapse: collapse!important;\">
                    <tr>
                      <td valign=\"top\" class=\"footerContent\" style=\"padding-top: 0;-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;mso-table-lspace: 0;mso-table-rspace: 0;font-family: Helvetica;line-height: 150%;text-align: center;padding: 0 0 20px;color: #000;font-size: 11px;\">
                        <a href=\"$link\" style=\"-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;color: #000;font-weight: 400;text-decoration: underline;\">$link</a><br>
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>
    </center>";
  }




}