<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250323134329 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE patoune_user (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(255) NOT NULL, email_address VARCHAR(255) NOT NULL, phone_number VARCHAR(20) DEFAULT NULL, profile_picture VARCHAR(255) DEFAULT NULL, biography LONGTEXT DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('DELETE FROM access_token'); // On vide la table des token pour pouvoir mettre à jour le schéma.
        $this->addSql('ALTER TABLE access_token ADD patoune_user_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE access_token ADD CONSTRAINT FK_B6A2DD687DB167 FOREIGN KEY (patoune_user_id) REFERENCES patoune_user (id)');
        $this->addSql('CREATE INDEX IDX_B6A2DD687DB167 ON access_token (patoune_user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE access_token DROP FOREIGN KEY FK_B6A2DD687DB167');
        $this->addSql('DROP TABLE patoune_user');
        $this->addSql('DROP INDEX IDX_B6A2DD687DB167 ON access_token');
        $this->addSql('ALTER TABLE access_token DROP patoune_user_id');
    }
}
