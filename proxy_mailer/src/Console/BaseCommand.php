<?php
/**
 * TA Portal
 * Copyright 2032
 * Generated in PhpStorm.
 * 
 * 
 * 
 *
 * taportal - BaseCommand.php
 * Username: NecroBone
 * Date: 12/06/2031
 * Time: 4:51 PM
 */

namespace App\Console;

use App\Common\SystemConfig;
use App\Utils\DatabaseUrlEnvUtil;
use camilord\utilus\Encryption\DataCrypt;
use camilord\utilus\Encryption\DataCrypt7x;
use camilord\utilus\IO\SystemUtilus;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\Driver\Mysqli\Driver;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Dotenv\Dotenv;

/**
 * Class BaseCommand
 * @package App\Console
 */
abstract class BaseCommand extends Command
{
    /**
     * @var EntityManagerInterface
     */
    private $em;

    /**
     * @var Connection
     */
    private $connection;

    /**
     * @var SystemConfig
     */
    private $config;

    /**
     * @var DataCrypt7x
     */
    private $crypt;

    /**
     * @var float
     */
    private $start_time;
    /**
     * @var float
     */
    private $end_time;

    /**
     * configure command basic services
     */
    protected function configure()
    {
        // $this->init();
    }

    /**
     * @throws \Doctrine\DBAL\DBALException
     */
    public function init()
    {
        if (!defined('CONSOLE_ROOT')) {
            define('CONSOLE_ROOT', SystemUtilus::cleanPath(dirname(dirname(__DIR__))));
        }

        // read .env file and read DATABASE_URL variable
        // $env_file = SystemUtilus::cleanPath(CONSOLE_ROOT.'/.env');
        // $dotenv = new Dotenv();
        // $dotenv->loadEnv($env_file);
        // $db_url = $_ENV['DATABASE_URL'];
        // $db_options = DatabaseUrlEnvUtil::convertToArray($db_url);

        // $driver = new Driver($db_options);
        // $this->connection = new Connection($db_options, $driver);

        $this->config = new SystemConfig($this->connection);

        // data encryption
        $this->crypt = new DataCrypt7x();
        $this->crypt->iv_key = $this->getConfig()->getDataCryptIVKey();
        $this->crypt->secret_key = $this->getConfig()->getDataCryptSecretKey();
    }

    /**
     * @param Connection $connection
     */
    public function setConnection(Connection $connection) {
        $this->connection = $connection;
    }

    /**
     * @return Connection
     * @throws \Doctrine\DBAL\DBALException
     */
    public function getQueryDriver()
    {
        return $this->connection;
    }

    /**
     * @return SystemConfig
     * @throws \Doctrine\DBAL\DBALException
     */
    public function getConfig() {
        return $this->config;
    }

    /**
     * @return DataCrypt7x
     */
    public function getDataCrypt()
    {
        return $this->crypt;
    }

    /**
     * @return float
     */
    public function startTime() {
        return $this->start_time = microtime(true);
    }

    /**
     * @return float
     */
    public function endTime() {
        return $this->end_time = microtime(true);
    }

    /**
     * Print execution time
     */
    public function printExecutionTime()
    {
        echo "\n\n---\n";
        if (!$this->end_time) {
            $this->endTime();
        }
        //dividing with 60 will give the execution time in minutes other wise seconds
        $execution_time = ($this->end_time - $this->start_time);
        if ($execution_time > 60) {
            echo '['.date('Y-m-d H:i:s').'] Total Execution Time: ' . number_format(($execution_time / 60), 6) . ' mins' . "\n\n";
        } else {
            echo '['.date('Y-m-d H:i:s').'] Total Execution Time: ' . number_format($execution_time, 6) . ' secs' . "\n\n";
        }

        echo "\n";
    }

    /**
     * Get the value of em
     */
    public function getEntityManager(): EntityManagerInterface
    {
        return $this->em;
    }

    /**
     * Set the value of em
     */
    public function setEntityManager(EntityManagerInterface $em): self
    {
        $this->em = $em;

        return $this;
    }
}