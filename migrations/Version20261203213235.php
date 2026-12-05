<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261203213235 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE directors (id INT AUTO_INCREMENT NOT NULL, firstname VARCHAR(60) NOT NULL, lastname VARCHAR(60) NOT NULL, nationality VARCHAR(100) NOT NULL, birth_date DATE NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE films ADD director_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE films ADD CONSTRAINT FK_CEECCA51899FB366 FOREIGN KEY (director_id) REFERENCES directors (id) ON DELETE SET NULL');
        $this->addSql('CREATE INDEX IDX_CEECCA51899FB366 ON films (director_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE directors');
        $this->addSql('ALTER TABLE films DROP FOREIGN KEY FK_CEECCA51899FB366');
        $this->addSql('DROP INDEX IDX_CEECCA51899FB366 ON films');
        $this->addSql('ALTER TABLE films DROP director_id');
    }
}
