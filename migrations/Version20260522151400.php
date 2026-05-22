<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260522151400 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE reservation_velo (id INT AUTO_INCREMENT NOT NULL, velo_id INT DEFAULT NULL, user_id INT DEFAULT NULL, date DATETIME NOT NULL, INDEX IDX_2370BC9DEC6AC5BD (velo_id), INDEX IDX_2370BC9DA76ED395 (user_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE type_velo (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE velo (id INT AUTO_INCREMENT NOT NULL, type_velo_id INT DEFAULT NULL, num_velo VARCHAR(255) NOT NULL, date_mise_en_circulation DATETIME NOT NULL, en_maintenance TINYINT(1) NOT NULL, INDEX IDX_354971F5C44BAA48 (type_velo_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE reservation_velo ADD CONSTRAINT FK_2370BC9DEC6AC5BD FOREIGN KEY (velo_id) REFERENCES velo (id)');
        $this->addSql('ALTER TABLE reservation_velo ADD CONSTRAINT FK_2370BC9DA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE velo ADD CONSTRAINT FK_354971F5C44BAA48 FOREIGN KEY (type_velo_id) REFERENCES type_velo (id)');
        $this->addSql('ALTER TABLE salle ADD reservable TINYINT(1) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE reservation_velo DROP FOREIGN KEY FK_2370BC9DEC6AC5BD');
        $this->addSql('ALTER TABLE reservation_velo DROP FOREIGN KEY FK_2370BC9DA76ED395');
        $this->addSql('ALTER TABLE velo DROP FOREIGN KEY FK_354971F5C44BAA48');
        $this->addSql('DROP TABLE reservation_velo');
        $this->addSql('DROP TABLE type_velo');
        $this->addSql('DROP TABLE velo');
        $this->addSql('ALTER TABLE salle DROP reservable');
    }
}
