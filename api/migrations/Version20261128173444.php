<?php declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261128173444 extends AbstractMigration {
    public function getDescription(): string {
        return 'Rename "download" table to "audio_download';
    }

    public function up(Schema $schema): void {
        $this->addSql('ALTER TABLE download RENAME TO audio_download');
    }

    public function down(Schema $schema): void {
        $this->addSql('ALTER TABLE audio_download RENAME TO download');
    }
}
