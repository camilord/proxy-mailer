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
 * Date: 15/02/2021
 * Time: 8:32 PM
 */

namespace App\Mailbox;


use App\Common\Constants;
use App\Renderer\Twigger;
use camilord\utilus\Net\Domainus;

/**
 * Class Mailer
 * @package App\Mailbox
 */
class Mailer extends BaseMail
{
    /**
     * @param string $subject
     * @param string $email_template
     * @param string $recipient
     * @param array $data
     * @return int
     * @throws \Doctrine\DBAL\DBALException
     * @throws \Twig\Error\LoaderError
     * @throws \Twig\Error\RuntimeError
     * @throws \Twig\Error\SyntaxError
     */
    public function queue_send(
        string $recipient, string $subject,
        array $data, string $email_template
    ) {
        /*
         * email template
         */
        $subject = Constants::ApplicationName.': '.$subject;
        $twigger = new Twigger();
        $message = $twigger->render('email/'.$email_template, [
            'logo' => Domainus::getBaseURL().'/captcha.png',
            'app_name' => Constants::ApplicationName,
            'app_domain' => Domainus::getBaseURL(),
            'data' => $data
        ]);

        $mailbox = new Mailbox($this->getEntityManager());
        $mail_result = $mailbox->add($recipient, $subject, $message);

        // clean up
        unset($message, $member_data, $user_data, $user, $twigger, $subject, $mailbox);

        return $mail_result;
    }
}