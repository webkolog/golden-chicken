<?php

/*
 * Golden Chicken MailSender
 * 
 * Version 1.0.0
 * 
 * Copyright (c) 2015 Ali Mantar (http://webkolog.net)
 * 
 * Licensed under the MIT license (http://mit-license.org/)
 * 
 */

include_once("class.phpmailer.php");

class MailSender {

    public function __construct() {
        
    }

    public static function sendMail($toMail, $toName = FALSE, $mailSubject, $mailMessage, $fromMail = FALSE, $fromName = FALSE, $p_signature = FALSE) {
        $signature = "

---------
Hello
Web: www." . SITE_DOMAIN . "
Info: " . SITE_INFO_MAIL . "
E-Mail: " . SITE_SUPPORT_MAIL . "
Company Name: " . COMPANY_ADDRESS;
        $Signature = ($p_signature ? $p_signature : $signature);
        
        //echo nl2br(str_replace('\r\n', '<br>', $mailMessage.$Signature));
        /*
        $toName = $toName ? $toName : $toMail;
          $mail = new PHPMailer();
          $mail->IsSMTP();
          $mail->CharSet = "UTF-8";
          $mail->SMTPAuth = true;
          $mail->Port = 587;
          $mail->Host = MAIL_HOST;
          $mail->Username = MAIL_USER;
          $mail->Password = MAIL_PASS;
          if ($fromMail) {
          $fromName = $fromName ? $fromName : $fromMail;
          $mail->SetFrom($fromMail, $fromName);
          } else {
          $mail->SetFrom(SITE_MAIL, SITE_TITLE);
          }
          $mail->Subject = $mailSubject;
          $mail->MsgHTML(nl2br(str_replace('\r\n', '<br>', $mailMessage.$Signature)));
          $mail->IsHTML(true);
          $mail->AddAddress($toMail, $toName);

          if (!$mail->Send()) {
          echo $mail->ErrorInfo;
          return FALSE;
          } else {
          return TRUE;
          }
          */
    }

}
