<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250211203139 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE access_token (access_token VARCHAR(512) NOT NULL, token_id VARCHAR(2048) NOT NULL, creation_date DATETIME NOT NULL, expiry_date DATETIME NOT NULL, type VARCHAR(32) NOT NULL, refresh_token VARCHAR(128) NOT NULL, PRIMARY KEY(access_token)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE EVENT IF NOT EXISTS delete_old_access_tokens ON SCHEDULE EVERY 1 DAY DO DELETE FROM access_token WHERE expiry_date < NOW() - INTERVAL 30 DAY');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP EVENT IF EXISTS delete_old_access_tokens');
        $this->addSql('DROP TABLE access_token');
    }
}
