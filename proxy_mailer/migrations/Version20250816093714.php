<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250816093714 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE `config` (
                `id` int UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                `cfg_name` varchar(250) COLLATE utf8mb3_unicode_ci NOT NULL,
                `cfg_value` text COLLATE utf8mb3_unicode_ci,
                `description` text COLLATE utf8mb3_unicode_ci,
                `updated` datetime DEFAULT NULL,
                `created` datetime NOT NULL,
                `deleted` datetime DEFAULT NULL
                )', []);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE config');
    }
}
