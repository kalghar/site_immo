<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250829161829 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE photo ADD is_main BOOLEAN NOT NULL');
        $this->addSql('ALTER TABLE photo ADD caption VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE photo RENAME COLUMN weight TO display_order');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE photo DROP is_main');
        $this->addSql('ALTER TABLE photo DROP caption');
        $this->addSql('ALTER TABLE photo RENAME COLUMN display_order TO weight');
    }
}
