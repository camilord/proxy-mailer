<?php
/**
 * TA Portal
 * Copyright 2032
 * Generated in PhpStorm.
 * 
 * 
 * 
 *
 * taportal - SystemConfig.php
 * Username: NecroBone
 * Date: 12/06/2031
 * Time: 10:53 AM
 */

namespace App\Common;

use App\Utils\SystemUtil;
use camilord\utilus\String\ValueValidator;
use Doctrine\DBAL\Connection;
use Exception;

/**
 * Class SystemConfig
 * @package App\Common
 */
class SystemConfig
{
    /**
     * @var Connection
     */
    private $db;
    /**
     * @var array
     */
    private $configs;

    /**
     * SystemConfig constructor.
     * @param Connection $db
     */
    public function __construct(Connection $db)
    {
        $this->db = $db;
        $this->configs = [];
        $this->load();
    }

    private function load() 
    {
        try {
            $q = "SELECT * FROM config WHERE deleted IS NULL";
            $data = $this->db->fetchAllAssociative($q, []);
        } catch(Exception $e) {
            error_log($e->getMessage());
            $data = [];
        }

        $this->configs = [];
        foreach($data as $item) {
            $this->configs[$item['cfg_name']] = $item['cfg_value'];
        }
    }

    /**
     * @return array
     */
    public function getAllValues(): array
    {
        return $this->configs;
    }

    /**
     * @param $name
     * @param null|mixed $default
     * @return mixed|null
     */
    public function getConfig($name, $default = null) {
        return $this->configs[$name] ?? $default;
    }

    /**
     * @return string
     */
    public function getAppName(): string {
        return $this->getConfig('AppName', 'C3.CAPTCHA');
    }

    /**
     * @return string
     */
    public function getAppLogo(): string {
        return $this->getConfig('AppLogo', 'https://camilord.com/no_logo.jpg');
    }

    /**
     * @return string
     */
    public function getDataCryptIVKey() {
        return $this->getConfig('DataCryptIVKey', 'vZfstJlqk9CbhKB9');
    }

    /**
     * @return string
     */
    public function getDataCryptSecretKey() {
        return $this->getConfig('DataCryptSecretKey', 'YCfALathmdjW7wRdPoew59ZPiT4yf92x');
    }

    /**
     * @return string
     */
    public function getReCaptchaSiteKey() {
        return $this->getConfig('CaptchaSiteKey', '');
    }

    /**
     * @return string
     */
    public function getReCaptchaSecretKey() {
        return $this->getConfig('CaptchaSecretKey', '');
    }

    /**
     * @return string
     */
    public function getSmtpEmail() {
        return $this->getConfig('SmtpEmail', 'no-reply@captcha.camilord.com');
    }

    /**
     * @return string
     */
    public function getSmtpUsername() {
        return $this->getConfig('SmtpUsername', $_ENV['SMTP_USERNAME']);
    }

    /**
     * @return string
     */
    public function getSmtpPassword() {
        return $this->getConfig('SmtpPassword', $_ENV['SMTP_PASSWORD']);
    }

    /**
     * @return string
     */
    public function getSmtpHost() {
        return $this->getConfig('SmtpHost', $_ENV['SMTP_HOST']);
    }

    /**
     * @return string
     */
    public function getSmtpEncryption() {
        return $this->getConfig('SmtpEncryption', 'tls');
    }

    /**
     * @return string
     */
    public function getSmtpPort() {
        return $this->getConfig('SmtpPort', $_ENV['SMTP_PORT']);
    }

    /**
     * @return string
     */
    public function getBaseUrl(): string {
        return $this->getConfig('BaseUrl', 'https://captcha.camilord.com');
    }
}