<?php

namespace App\Mail;

use camilord\utilus\Net\Qurl;

class ProxyMailer
{
    const BASE_URL = 'https://proxy-mailer.sample.com/api';

    public function send(
        string $host, string $username, string $password,
        string $recipient, string $subject, string $message,
        ?string $cc = null, ?string $bcc = null
    ) {
        $url = self::BASE_URL.'/receive';
        return $this->post(
            $url, [
                // mail credentials
                'host' => $host,
                'username' => $username,
                'password' => $password,
                // mail components
                'recipient' => $recipient,
                'subject' => $subject,
                'message' => $message,
                'cc' => $cc,
                'bcc' => $bcc
            ]
        );
    }

    /**
     * @param $url
     * @param array $postdata
     * @param bool $str
     * @return mixed
     */
    private function post(string $url, array $postdata = [], bool $str = false) 
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, FALSE);
        curl_setopt($curl, CURLOPT_HEADER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)");
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($curl, CURLOPT_URL, $url); # this is where you are requesting POST-method form results (working with secure connection using cookies after auth)
        curl_setopt($curl, CURLOPT_POST, true);
        if (is_array($postdata) && count($postdata) > 0) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $postdata); # form params that'll be used to get form results
        } else {
            curl_setopt($curl, CURLOPT_POSTFIELDS, array());
        }
        $serverResponse = curl_exec($curl);
        // curl_close($curl);

        if ($str) {
            return $serverResponse;
        } else {
            return json_decode($serverResponse, true);
        }
    }
}