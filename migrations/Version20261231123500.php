<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261231123500 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE encadrant (id INT AUTO_INCREMENT NOT NULL, departement VARCHAR(255) NOT NULL, user_id INT NOT NULL, UNIQUE INDEX UNIQ_4ED03CAA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE entreprise (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, ville VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_D19FA606C6E55B5 (nom), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE etudiant (id INT AUTO_INCREMENT NOT NULL, numero_apogee VARCHAR(10) NOT NULL, user_id INT NOT NULL, UNIQUE INDEX UNIQ_717E22E3D8F0BE6C (numero_apogee), UNIQUE INDEX UNIQ_717E22E3A76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE journal_activite (id INT AUTO_INCREMENT NOT NULL, date DATETIME NOT NULL, action VARCHAR(255) NOT NULL, objet VARCHAR(255) NOT NULL, user_id INT NOT NULL, INDEX IDX_68C5F8ACA76ED395 (user_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE livrable (id INT AUTO_INCREMENT NOT NULL, version SMALLINT NOT NULL, nom_fichier VARCHAR(255) NOT NULL, chemin_fichier VARCHAR(255) NOT NULL, taille INT NOT NULL, date_depot DATETIME NOT NULL, statut VARCHAR(20) NOT NULL, commentaire LONGTEXT DEFAULT NULL, date_relecture DATETIME DEFAULT NULL, projet_id INT NOT NULL, deposant_id INT NOT NULL, INDEX IDX_9E78008CC18272 (projet_id), INDEX IDX_9E78008C5B1E2C (deposant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE membre_projet (id INT AUTO_INCREMENT NOT NULL, note_individuelle NUMERIC(4, 2) DEFAULT NULL, projet_id INT NOT NULL, etudiant_id INT NOT NULL, INDEX IDX_CA1C0910C18272 (projet_id), INDEX IDX_CA1C0910DDEAB1A3 (etudiant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE projet (id INT AUTO_INCREMENT NOT NULL, reference VARCHAR(20) NOT NULL, titre VARCHAR(255) NOT NULL, type VARCHAR(10) NOT NULL, description LONGTEXT DEFAULT NULL, statut VARCHAR(20) NOT NULL, date_attribution DATE DEFAULT NULL, date_limite_rapport DATE DEFAULT NULL, note_soutenance NUMERIC(4, 2) DEFAULT NULL, remarques LONGTEXT DEFAULT NULL, date_publication DATETIME DEFAULT NULL, entreprise_id INT DEFAULT NULL, encadrant_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_50159CA9AEA34913 (reference), INDEX IDX_50159CA9A4AEAFEA (entreprise_id), INDEX IDX_50159CA9FEF1BA4 (encadrant_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE salle (id INT AUTO_INCREMENT NOT NULL, code VARCHAR(20) NOT NULL, batiment VARCHAR(100) DEFAULT NULL, UNIQUE INDEX UNIQ_4E977E5C77153098 (code), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE soutenance (id INT AUTO_INCREMENT NOT NULL, date_debut DATETIME NOT NULL, date_fin DATETIME NOT NULL, statut VARCHAR(20) NOT NULL, projet_id INT NOT NULL, salle_id INT NOT NULL, president_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_4D59FF6EC18272 (projet_id), INDEX IDX_4D59FF6EDC304035 (salle_id), INDEX IDX_4D59FF6EB40A33C7 (president_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE soutenance_encadrant (soutenance_id INT NOT NULL, encadrant_id INT NOT NULL, INDEX IDX_A0A5660BA59B3775 (soutenance_id), INDEX IDX_A0A5660BFEF1BA4 (encadrant_id), PRIMARY KEY (soutenance_id, encadrant_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nom_complet VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE encadrant ADD CONSTRAINT FK_4ED03CAA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE etudiant ADD CONSTRAINT FK_717E22E3A76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE journal_activite ADD CONSTRAINT FK_68C5F8ACA76ED395 FOREIGN KEY (user_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE livrable ADD CONSTRAINT FK_9E78008CC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)');
        $this->addSql('ALTER TABLE livrable ADD CONSTRAINT FK_9E78008C5B1E2C FOREIGN KEY (deposant_id) REFERENCES etudiant (id)');
        $this->addSql('ALTER TABLE membre_projet ADD CONSTRAINT FK_CA1C0910C18272 FOREIGN KEY (projet_id) REFERENCES projet (id)');
        $this->addSql('ALTER TABLE membre_projet ADD CONSTRAINT FK_CA1C0910DDEAB1A3 FOREIGN KEY (etudiant_id) REFERENCES etudiant (id)');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT FK_50159CA9A4AEAFEA FOREIGN KEY (entreprise_id) REFERENCES entreprise (id)');
        $this->addSql('ALTER TABLE projet ADD CONSTRAINT FK_50159CA9FEF1BA4 FOREIGN KEY (encadrant_id) REFERENCES encadrant (id)');
        $this->addSql('ALTER TABLE soutenance ADD CONSTRAINT FK_4D59FF6EC18272 FOREIGN KEY (projet_id) REFERENCES projet (id)');
        $this->addSql('ALTER TABLE soutenance ADD CONSTRAINT FK_4D59FF6EDC304035 FOREIGN KEY (salle_id) REFERENCES salle (id)');
        $this->addSql('ALTER TABLE soutenance ADD CONSTRAINT FK_4D59FF6EB40A33C7 FOREIGN KEY (president_id) REFERENCES encadrant (id)');
        $this->addSql('ALTER TABLE soutenance_encadrant ADD CONSTRAINT FK_A0A5660BA59B3775 FOREIGN KEY (soutenance_id) REFERENCES soutenance (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE soutenance_encadrant ADD CONSTRAINT FK_A0A5660BFEF1BA4 FOREIGN KEY (encadrant_id) REFERENCES encadrant (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE encadrant DROP FOREIGN KEY FK_4ED03CAA76ED395');
        $this->addSql('ALTER TABLE etudiant DROP FOREIGN KEY FK_717E22E3A76ED395');
        $this->addSql('ALTER TABLE journal_activite DROP FOREIGN KEY FK_68C5F8ACA76ED395');
        $this->addSql('ALTER TABLE livrable DROP FOREIGN KEY FK_9E78008CC18272');
        $this->addSql('ALTER TABLE livrable DROP FOREIGN KEY FK_9E78008C5B1E2C');
        $this->addSql('ALTER TABLE membre_projet DROP FOREIGN KEY FK_CA1C0910C18272');
        $this->addSql('ALTER TABLE membre_projet DROP FOREIGN KEY FK_CA1C0910DDEAB1A3');
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY FK_50159CA9A4AEAFEA');
        $this->addSql('ALTER TABLE projet DROP FOREIGN KEY FK_50159CA9FEF1BA4');
        $this->addSql('ALTER TABLE soutenance DROP FOREIGN KEY FK_4D59FF6EC18272');
        $this->addSql('ALTER TABLE soutenance DROP FOREIGN KEY FK_4D59FF6EDC304035');
        $this->addSql('ALTER TABLE soutenance DROP FOREIGN KEY FK_4D59FF6EB40A33C7');
        $this->addSql('ALTER TABLE soutenance_encadrant DROP FOREIGN KEY FK_A0A5660BA59B3775');
        $this->addSql('ALTER TABLE soutenance_encadrant DROP FOREIGN KEY FK_A0A5660BFEF1BA4');
        $this->addSql('DROP TABLE encadrant');
        $this->addSql('DROP TABLE entreprise');
        $this->addSql('DROP TABLE etudiant');
        $this->addSql('DROP TABLE journal_activite');
        $this->addSql('DROP TABLE livrable');
        $this->addSql('DROP TABLE membre_projet');
        $this->addSql('DROP TABLE projet');
        $this->addSql('DROP TABLE salle');
        $this->addSql('DROP TABLE soutenance');
        $this->addSql('DROP TABLE soutenance_encadrant');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
