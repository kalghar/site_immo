<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250829135030 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE photo DROP CONSTRAINT fk_14b78418549213ec');
        $this->addSql('DROP SEQUENCE property_id_seq CASCADE');
        $this->addSql('CREATE SEQUENCE listing_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE listing (id INT NOT NULL, owner_id INT NOT NULL, category_id INT NOT NULL, title VARCHAR(100) NOT NULL, description TEXT NOT NULL, transaction_type VARCHAR(20) NOT NULL, property_type VARCHAR(50) NOT NULL, address VARCHAR(255) DEFAULT NULL, zipcode VARCHAR(5) NOT NULL, city VARCHAR(100) NOT NULL, surface INT NOT NULL, rooms INT NOT NULL, bedrooms INT DEFAULT NULL, price DOUBLE PRECISION NOT NULL, availability DATE DEFAULT NULL, equipments TEXT DEFAULT NULL, status VARCHAR(20) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_CB0048D47E3C61F9 ON listing (owner_id)');
        $this->addSql('CREATE INDEX IDX_CB0048D412469DE2 ON listing (category_id)');
        $this->addSql('COMMENT ON COLUMN listing.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN listing.updated_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE listing ADD CONSTRAINT FK_CB0048D47E3C61F9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE listing ADD CONSTRAINT FK_CB0048D412469DE2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE property DROP CONSTRAINT fk_8bf21cde12469de2');
        $this->addSql('ALTER TABLE property DROP CONSTRAINT fk_8bf21cde7e3c61f9');
        $this->addSql('DROP TABLE property');
        $this->addSql('DROP INDEX idx_14b78418549213ec');
        $this->addSql('ALTER TABLE photo RENAME COLUMN property_id TO listing_id');
        $this->addSql('ALTER TABLE photo ADD CONSTRAINT FK_14B78418D4619D1A FOREIGN KEY (listing_id) REFERENCES listing (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_14B78418D4619D1A ON photo (listing_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE photo DROP CONSTRAINT FK_14B78418D4619D1A');
        $this->addSql('DROP SEQUENCE listing_id_seq CASCADE');
        $this->addSql('CREATE SEQUENCE property_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE property (id INT NOT NULL, owner_id INT NOT NULL, category_id INT NOT NULL, title VARCHAR(100) NOT NULL, description TEXT NOT NULL, property_type VARCHAR(50) NOT NULL, address VARCHAR(255) DEFAULT NULL, zipcode VARCHAR(5) NOT NULL, city VARCHAR(100) NOT NULL, surface INT NOT NULL, rooms INT NOT NULL, bedrooms INT DEFAULT NULL, price DOUBLE PRECISION NOT NULL, availability DATE DEFAULT NULL, equipments TEXT DEFAULT NULL, status VARCHAR(20) NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, transaction_type VARCHAR(20) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX idx_8bf21cde12469de2 ON property (category_id)');
        $this->addSql('CREATE INDEX idx_8bf21cde7e3c61f9 ON property (owner_id)');
        $this->addSql('COMMENT ON COLUMN property.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('COMMENT ON COLUMN property.updated_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('ALTER TABLE property ADD CONSTRAINT fk_8bf21cde12469de2 FOREIGN KEY (category_id) REFERENCES category (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE property ADD CONSTRAINT fk_8bf21cde7e3c61f9 FOREIGN KEY (owner_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE listing DROP CONSTRAINT FK_CB0048D47E3C61F9');
        $this->addSql('ALTER TABLE listing DROP CONSTRAINT FK_CB0048D412469DE2');
        $this->addSql('DROP TABLE listing');
        $this->addSql('DROP INDEX IDX_14B78418D4619D1A');
        $this->addSql('ALTER TABLE photo RENAME COLUMN listing_id TO property_id');
        $this->addSql('ALTER TABLE photo ADD CONSTRAINT fk_14b78418549213ec FOREIGN KEY (property_id) REFERENCES property (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX idx_14b78418549213ec ON photo (property_id)');
    }
}
