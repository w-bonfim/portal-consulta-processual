<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261206175130 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE assunto (cod_assunto INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(200) NOT NULL, PRIMARY KEY (cod_assunto)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE classe (cod_classe INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(100) NOT NULL, PRIMARY KEY (cod_classe)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE movimentacao (id INT AUTO_INCREMENT NOT NULL, data_movimentacao DATETIME NOT NULL, descricao LONGTEXT DEFAULT NULL, processo_id INT NOT NULL, cod_tipo_mov INT NOT NULL, INDEX idx_mov_processo_data (processo_id, data_movimentacao), INDEX IDX_C1BF366AAAA822D2 (processo_id), INDEX IDX_C1BF366A3CC4AF23 (cod_tipo_mov), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE parte (id INT AUTO_INCREMENT NOT NULL, nome VARCHAR(200) NOT NULL, tipo VARCHAR(2) NOT NULL, cpf_cnpj VARCHAR(20) DEFAULT NULL, advogado VARCHAR(1) NOT NULL, INDEX idx_parte_nome (nome), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE polo (cod_polo INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(50) NOT NULL, PRIMARY KEY (cod_polo)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE processo (id INT AUTO_INCREMENT NOT NULL, numero_processo VARCHAR(30) NOT NULL, data_distribuicao DATE NOT NULL, descricao LONGTEXT DEFAULT NULL, data_ultima_mov DATETIME DEFAULT NULL, cod_classe INT NOT NULL, cod_assunto INT NOT NULL, cod_sit INT NOT NULL, UNIQUE INDEX UNIQ_16E5B82DB7F27F4D (numero_processo), INDEX idx_processo_ultima_mov (data_ultima_mov), INDEX IDX_16E5B82DE5F9B05A (cod_classe), INDEX IDX_16E5B82D9927FB74 (cod_assunto), INDEX IDX_16E5B82D94AC4932 (cod_sit), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE processo_parte (id INT AUTO_INCREMENT NOT NULL, processo_id INT NOT NULL, parte_id INT NOT NULL, cod_polo INT NOT NULL, UNIQUE INDEX uniq_processo_parte_polo (processo_id, parte_id, cod_polo), INDEX IDX_7523C5C6AAA822D2 (processo_id), INDEX IDX_7523C5C63BF3F87E (parte_id), INDEX IDX_7523C5C6536F2588 (cod_polo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE situacao (cod_sit INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(50) NOT NULL, slug VARCHAR(30) NOT NULL, UNIQUE INDEX UNIQ_90B2A374989D9B62 (slug), PRIMARY KEY (cod_sit)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tipo_movimento (cod_tipo_mov INT AUTO_INCREMENT NOT NULL, descricao VARCHAR(200) NOT NULL, PRIMARY KEY (cod_tipo_mov)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE movimentacao ADD CONSTRAINT FK_C1BF366AAAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE movimentacao ADD CONSTRAINT FK_C1BF366A3CC4AF23 FOREIGN KEY (cod_tipo_mov) REFERENCES tipo_movimento (cod_tipo_mov)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82DE5F9B05A FOREIGN KEY (cod_classe) REFERENCES classe (cod_classe)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D9927FB74 FOREIGN KEY (cod_assunto) REFERENCES assunto (cod_assunto)');
        $this->addSql('ALTER TABLE processo ADD CONSTRAINT FK_16E5B82D94AC4932 FOREIGN KEY (cod_sit) REFERENCES situacao (cod_sit)');
        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C6AAA822D2 FOREIGN KEY (processo_id) REFERENCES processo (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C63BF3F87E FOREIGN KEY (parte_id) REFERENCES parte (id)');
        $this->addSql('ALTER TABLE processo_parte ADD CONSTRAINT FK_7523C5C6536F2588 FOREIGN KEY (cod_polo) REFERENCES polo (cod_polo)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE movimentacao DROP FOREIGN KEY FK_C1BF366AAAA822D2');
        $this->addSql('ALTER TABLE movimentacao DROP FOREIGN KEY FK_C1BF366A3CC4AF23');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82DE5F9B05A');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D9927FB74');
        $this->addSql('ALTER TABLE processo DROP FOREIGN KEY FK_16E5B82D94AC4932');
        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C6AAA822D2');
        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C63BF3F87E');
        $this->addSql('ALTER TABLE processo_parte DROP FOREIGN KEY FK_7523C5C6536F2588');
        $this->addSql('DROP TABLE assunto');
        $this->addSql('DROP TABLE classe');
        $this->addSql('DROP TABLE movimentacao');
        $this->addSql('DROP TABLE parte');
        $this->addSql('DROP TABLE polo');
        $this->addSql('DROP TABLE processo');
        $this->addSql('DROP TABLE processo_parte');
        $this->addSql('DROP TABLE situacao');
        $this->addSql('DROP TABLE tipo_movimento');
    }
}
