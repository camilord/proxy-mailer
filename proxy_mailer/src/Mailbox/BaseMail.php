<?php

namespace App\Mailbox;

use App\Common\SystemConfig;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;

abstract class BaseMail
{
    private SystemConfig $config;
    private Connection $connection;

    public function __construct(private EntityManagerInterface $em)
    {
        $this->connection = $em->getConnection();
        $this->config = new SystemConfig($this->connection);
    }

    public function getEntityManager(): EntityManagerInterface {
        return $this->em;
    }

    /**
     * Get the value of config
     */
    public function getConfig(): SystemConfig
    {
        return $this->config;
    }

    /**
     * Get the value of connection
     */
    public function getConnection(): Connection
    {
        return $this->connection;
    }

    public function getDb(): Connection
    {
        return $this->connection;
    }
}