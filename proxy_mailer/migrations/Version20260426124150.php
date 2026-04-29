<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260426124150 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $q = "CREATE TABLE `mailbox` (
                `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `account_id` int unsigned NOT NULL,
                `hash_id` varchar(64) NOT NULL,
                `recipient` varchar(250) NOT NULL,
                `cc` varchar(250) DEFAULT NULL,
                `bcc` varchar(250) DEFAULT NULL,
                `subject` varchar(250) NOT NULL,
                `message` text,
                `attempts` int DEFAULT '0',
                `last_error` text NULL,
                `created` datetime NOT NULL,
                `sent` datetime DEFAULT NULL,
                `deleted` datetime DEFAULT NULL
              )";
        $this->addSql($q);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs

    }
}
