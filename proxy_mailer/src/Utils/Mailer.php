<?php
/**
 * TA Portal
 * Copyright 2022
 * Generated in PhpStorm.
 * Developer: Camilo Lozano III - www.camilord.com
 *                              - github.com/camilord
 *                              - linkedin.com/in/camilord
 *
 * taportal - Mailer.php
 * Username: Camilo
 * Date: 20/01/2021
 * Time: 9:05 PM
 */

namespace App\Utils;

use App\Common\Constants;
use App\Common\SystemConfig;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Class Mailer
 * @package App\Utils
 */
class Mailer
{
    /**
     * @var PHPMailer
     */
    private $mailer;
    /**
     * @var SystemConfig
     */
    private $config;

    /**
     * @var string
     */
    private $error_message;

    /**
     * Mailer constructor.
     * @param SystemConfig $config
     */
    public function __construct(SystemConfig $config)
    {
        $this->config = $config;
        $this->mailer = new PHPMailer(true);
    }

    /**
     * @return string
     */
    public function getErrorMessage(): string
    {
        return $this->error_message;
    }

    /**
     * @param string $error_message
     * @return $this
     */
    public function setErrorMessage(string $error_message): Mailer
    {
        $this->error_message = $error_message;
        return $this;
    }

    /**
     * @param string $recipient
     * @param string $subject
     * @param string $message_body
     * @param string|null $attachment
     * @param string|null $cc
     * @param string|null $bcc
     * @return bool
     */
    public function send(
        string $recipient, string $subject,
        string $message_body, ?string $attachment = null,
        ?string $cc = null, ?string $bcc = null
    ) {
        try {
            //Server settings
            $this->mailer->SMTPDebug = SMTP::DEBUG_OFF;                         //Enable verbose debug output
            $this->mailer->isSMTP();                                            //Send using SMTP
            $this->mailer->Host       = $this->config->getSmtpHost();           //Set the SMTP server to send through - namecheap: business65.web-hosting.com
            $this->mailer->SMTPAuth   = true;                                   //Enable SMTP authentication
            $this->mailer->Username   = $this->config->getSmtpEmail();          //SMTP username
            $this->mailer->Password   = $this->config->getSmtpPassword();       //SMTP password
            $this->mailer->SMTPSecure = $this->config->getSmtpEncryption();           //Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
            $this->mailer->Port       = $this->config->getSmtpPort();                                    //TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

            //Recipients
            $this->mailer->setFrom($this->config->getSmtpEmail(), Constants::ApplicationName);
            $this->mailer->addAddress($recipient);     //Add a recipient
            $this->mailer->addReplyTo(Constants::SupportEmailAddress, Constants::ApplicationName.' Support Team');
            if (filter_var($cc, FILTER_VALIDATE_EMAIL)) {
                $this->mailer->addCC($cc);
            }
            if (filter_var($bcc, FILTER_VALIDATE_EMAIL)) {
                $this->mailer->addBCC($bcc);
            }

            //Attachments
            if (file_exists($attachment)) {
                $this->mailer->addAttachment($attachment);         //Add attachments
                //$this->mailer->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
            }

            //Content
            $this->mailer->isHTML(true);                                  //Set email format to HTML
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = $message_body;
            $this->mailer->AltBody = $message_body;

            $this->setErrorMessage('Message has been sent');
            $result = $this->mailer->send();

            if ($result) {
                $this->setErrorMessage('Message sent');
                return true;
            } else {
                $this->setErrorMessage('Error! Unable to send your email. Reason: Unknown');
                return false;
            }
        } catch (\Exception $e) {
            $this->setErrorMessage("Message could not be sent. Mailer Error: {$this->mailer->ErrorInfo}");
            return false;
        }
    }
}