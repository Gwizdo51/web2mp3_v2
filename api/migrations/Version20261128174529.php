<?php declare(strict_types=1);

namespace DoctrineMigrations;

use App\Enum\DownloadState;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261128174529 extends AbstractMigration {
    public function getDescription(): string {
        return 'Drop download_view view';
    }

    public function up(Schema $schema): void {
        $this->addSql('DROP VIEW download_view');
    }

    public function down(Schema $schema): void {
        $waiting = DownloadState::Waiting->value;
        $running = DownloadState::Running->value;
        $this->addSql(<<<SQL
            CREATE VIEW download_view AS
            SELECT d1.*, (
                SELECT COUNT(*)
                FROM download d2
                WHERE d2.created_at < d1.created_at
                AND d2.state IN ('$waiting', '$running')
            ) as queue_position
            FROM download d1
            SQL
        );
    }
}
