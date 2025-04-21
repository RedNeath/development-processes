<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250421185249 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DELETE FROM access_token WHERE patoune_user_id IS NULL');
        $this->addSql('ALTER TABLE access_token CHANGE patoune_user_id patoune_user_id INT NOT NULL');
        $this->addSql('DROP EVENT IF EXISTS delete_old_access_tokens;');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE access_token CHANGE patoune_user_id patoune_user_id INT DEFAULT NULL');
        $this->addSql('CREATE EVENT IF NOT EXISTS delete_old_access_tokens ON SCHEDULE EVERY 1 DAY DO DELETE FROM access_token WHERE expiry_date < NOW() - INTERVAL 30 DAY');
    }
}
