<?php

namespace App\Console\Commands;

use App\Models\PublicationFile;
use App\Models\QualityCard;
use App\Models\Revision;
use App\Services\GoogleDriveStorage;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MigrateFilesToGoogleDrive extends Command
{
    protected $signature = 'files:migrate-to-google-drive {--delete-local : Delete each local copy after its Drive reference is saved}';

    protected $description = 'Move existing manuscript, revision, and quality-card PDFs to Grobook’s connected Google Drive';

    public function handle(GoogleDriveStorage $storage): int
    {
        try {
            $storage->assertConfigured();
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $deleteLocal = (bool) $this->option('delete-local');

        if ($deleteLocal && ! $this->confirm('Delete local copies after uploads to Grobook’s connected Google Drive are confirmed?', false)) {
            $this->warn('Migrasi dibatalkan; salinan lokal tidak diubah.');

            return self::SUCCESS;
        }

        $summary = [0, 0, 0];

        $this->migrateModel(
            PublicationFile::class,
            'file_path',
            fn (PublicationFile $file): string => 'Naskah '.$file->publication->number.' - v'.$file->version.'.pdf',
            $storage,
            $deleteLocal,
            $summary,
        );

        $this->migrateModel(
            Revision::class,
            'file_path',
            fn (Revision $revision): string => 'Revisi '.$revision->publication->number.' - '.($revision->original_name ?? 'detail-revisi.pdf'),
            $storage,
            $deleteLocal,
            $summary,
        );

        $this->migrateModel(
            QualityCard::class,
            'pdf_path',
            fn (QualityCard $card): string => 'Kartu Kendali '.$card->publication->number.' - v'.$card->id.'.pdf',
            $storage,
            $deleteLocal,
            $summary,
        );

        [$migrated, $skipped, $failed] = $summary;
        $this->newLine();
        $this->info("Migrasi selesai: {$migrated} file dipindahkan, {$skipped} dilewati, {$failed} gagal.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @param  class-string<Model>  $modelClass
     * @param  callable(Model): string  $name
     * @param  array{int, int, int}  $summary
     */
    private function migrateModel(
        string $modelClass,
        string $column,
        callable $name,
        GoogleDriveStorage $storage,
        bool $deleteLocal,
        array &$summary,
    ): void {
        $modelClass::query()
            ->with('publication')
            ->whereNotNull($column)
            ->orderBy('id')
            ->chunkById(100, function ($records) use ($column, $name, $storage, $deleteLocal, &$summary): void {
                foreach ($records as $record) {
                    $oldPath = $record->{$column};

                    if ($storage->isDrivePath($oldPath)) {
                        $summary[1]++;

                        continue;
                    }

                    if (! Storage::disk('local')->exists($oldPath)) {
                        $this->error("File lokal tidak ditemukan untuk record {$record->getKey()}: {$oldPath}");
                        $summary[2]++;

                        continue;
                    }

                    try {
                        $absolutePath = Storage::disk('local')->path($oldPath);
                        $drivePath = $storage->uploadLocalFile($absolutePath, $name($record), 'application/pdf');

                        $record->forceFill([$column => $drivePath])->save();

                        if ($deleteLocal) {
                            Storage::disk('local')->delete($oldPath);
                        }

                        $this->line("Dipindahkan: {$oldPath}");
                        $summary[0]++;
                    } catch (Throwable $exception) {
                        $this->error("Gagal memindahkan record {$record->getKey()}: {$exception->getMessage()}");
                        $summary[2]++;
                    }
                }
            });
    }
}
