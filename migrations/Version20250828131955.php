<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250828131955 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE property ADD transaction_type VARCHAR(20) NOT NULL');
        $this->addSql('ALTER TABLE property DROP monthly');
        $this->addSql('ALTER TABLE property RENAME COLUMN type TO property_type');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE property ADD monthly BOOLEAN NOT NULL');
        $this->addSql('ALTER TABLE property DROP transaction_type');
        $this->addSql('ALTER TABLE property RENAME COLUMN property_type TO type');
    }
}
