<?php declare(strict_types=1);

namespace DoctrineMigrations;

use App\Enum\DownloadState;
use App\Enum\DownloadTypes;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261128180059 extends AbstractMigration {
    public function getDescription(): string {
        return 'Recreate download_view view';
    }

    public function up(Schema $schema): void{
        $waiting = DownloadState::Waiting->value;
        $running = DownloadState::Running->value;
        $audio = DownloadTypes::Audio->value;
        $video = DownloadTypes::Video->value;
        // $this->addSql(<<<SQL
        //     CREATE VIEW download_view AS
        //     SELECT
        //         type,
        //         id,
        //         link,
        //         file_name,
        //         error,
        //         state,
        //         created_at,
        //         CASE
        //             WHEN state IN ('$waiting', '$running') THEN
        //                 COALESCE(
        //                     SUM(CASE WHEN state IN ('$waiting', '$running') THEN 1 ELSE 0 END)
        //                         OVER (ORDER BY created_at, id
        //                             ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING),
        //                     0
        //                 )
        //         END AS queue_position
        //     FROM (
        //         SELECT 'audio' AS type, id, link, file_name, error, state, created_at FROM audio_download
        //         UNION ALL
        //         SELECT 'video' AS type, id, link, file_name, error, state, created_at FROM video_download
        //     )
        // SQL
        // );
        $this->addSql(<<<SQL
            CREATE VIEW download_view AS
            SELECT
                type,
                id,
                link,
                file_name,
                error,
                state,
                created_at,
                COALESCE(
                    SUM(CASE WHEN state IN ('$waiting', '$running') THEN 1 ELSE 0 END)
                        OVER (ORDER BY created_at, id
                            ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING),
                    0
                ) AS queue_position
            FROM (
                SELECT '$audio' AS type, id, link, file_name, error, state, created_at FROM audio_download
                UNION ALL
                SELECT '$video' AS type, id, link, file_name, error, state, created_at FROM video_download
            )
        SQL
        );
    }

    public function down(Schema $schema): void{
        $this->addSql('DROP VIEW download_view');
    }
}
