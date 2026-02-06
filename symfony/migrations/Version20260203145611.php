<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260203145611 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE vehicle (id INT AUTO_INCREMENT NOT NULL, brand VARCHAR(255) DEFAULT NULL, model VARCHAR(255) DEFAULT NULL, year VARCHAR(255) DEFAULT NULL, registration_number VARCHAR(255) DEFAULT NULL, mileage INT DEFAULT NULL, price_per_day DOUBLE PRECISION DEFAULT NULL, description LONGTEXT DEFAULT NULL, fuel_type VARCHAR(255) DEFAULT NULL, transmission VARCHAR(255) DEFAULT NULL, seats VARCHAR(255) DEFAULT NULL, is_available TINYINT DEFAULT NULL, images VARCHAR(255) DEFAULT NULL, created_at DATE DEFAULT NULL, updated_at DATE DEFAULT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE vehicle');
    }
}
