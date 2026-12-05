<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261205152255 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Corrige le sens de la relation Categorie <-> Evenement (la clé étrangère va dans evenement)
        $this->addSql('ALTER TABLE categorie DROP FOREIGN KEY `FK_497DD634FD02F13`');
        $this->addSql('DROP INDEX IDX_497DD634FD02F13 ON categorie');
        $this->addSql('ALTER TABLE categorie DROP evenement_id');
        $this->addSql('ALTER TABLE evenement ADD categorie_id INT NOT NULL, CHANGE date_creation date_creation DATETIME NOT NULL');
        $this->addSql('ALTER TABLE evenement ADD CONSTRAINT FK_B26681EBCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id)');
        $this->addSql('CREATE INDEX IDX_B26681EBCF5E72D ON evenement (categorie_id)');
        // La clé étrangère doit être retirée le temps de modifier la colonne evenement_id (erreur MySQL 1832)
        $this->addSql('ALTER TABLE reservation DROP FOREIGN KEY FK_42C84955FD02F13');
        $this->addSql('ALTER TABLE reservation CHANGE date_reservation date_reservation DATETIME NOT NULL, CHANGE etat etat TINYINT DEFAULT 1 NOT NULL, CHANGE evenement_id evenement_id INT NOT NULL');
        $this->addSql('ALTER TABLE reservation ADD CONSTRAINT FK_42C84955FD02F13 FOREIGN KEY (evenement_id) REFERENCES evenement (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie ADD evenement_id INT NOT NULL');
        $this->addSql('ALTER TABLE categorie ADD CONSTRAINT `FK_497DD634FD02F13` FOREIGN KEY (evenement_id) REFERENCES evenement (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_497DD634FD02F13 ON categorie (evenement_id)');
        $this->addSql('ALTER TABLE evenement DROP FOREIGN KEY FK_B26681EBCF5E72D');
        $this->addSql('DROP INDEX IDX_B26681EBCF5E72D ON evenement');
        $this->addSql('ALTER TABLE evenement DROP categorie_id, CHANGE date_creation date_creation DATE NOT NULL');
        $this->addSql('ALTER TABLE reservation CHANGE date_reservation date_reservation DATE NOT NULL, CHANGE etat etat TINYINT NOT NULL, CHANGE evenement_id evenement_id INT DEFAULT NULL');
    }
}
