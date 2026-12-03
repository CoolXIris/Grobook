<?php

namespace App\Services;

use App\Enums\PublicationStatus;
use App\Enums\RevisionStage;
use App\Enums\TimelineAction;
use App\Enums\Role;
use App\Models\Publication;
use App\Models\PublicationFile;
use App\Models\QualityCard;
use App\Models\Revision;
use App\Models\TimelineEvent;
use App\Models\User;
use App\Notifications\PublicationWorkflowNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PublicationWorkflow
{
    public function __construct(
        private KartuKendaliGenerator $kartuKendali,
        private GoogleDriveStorage $googleDrive,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function submit(User $user, array $attributes, string $driveLink, UploadedFile $file): Publication
    {
        return DB::transaction(function () use ($user, $attributes, $driveLink, $file) {
            $publication = Publication::create([
                ...$attributes,
                'user_id' => $user->id,
                'team_id' => $user->team_id,
                'status' => PublicationStatus::Diajukan,
                'submitted_at' => now(),
            ]);

            $publication->update([
                'number' => sprintf('PUB-%s-%05d', now()->format('Y'), $publication->id),
            ]);

            $this->storeFile($publication, $file, $driveLink, $user, 1);
            $this->record($publication, $user, TimelineAction::Submitted, 'Pengajuan publikasi '.$publication->type->label());
            $this->notify($publication, [$publication->team->ketuaTim], 'Pengajuan naskah baru', "{$publication->number} telah diajukan oleh tim pembuat naskah dan menunggu review Anda.");

            return $publication;
        });
    }

    /**
     * @param  array<int, array{status: string, note: ?string}>  $answers
     */
    public function approveContent(Publication $publication, User $ketuaTim, array $answers): QualityCard
    {
        return DB::transaction(function () use ($publication, $ketuaTim, $answers) {
            $card = QualityCard::create([
                'publication_id' => $publication->id,
                'user_id' => $ketuaTim->id,
                'approved_at' => now(),
            ]);

            foreach ($answers as $itemId => $answer) {
                $card->answers()->create([
                    'checklist_item_id' => $itemId,
                    'status' => $answer['status'],
                    'note' => null,
                ]);
            }

            $card->update(['pdf_path' => $this->kartuKendali->generate($card)]);

            $publication->update(['status' => PublicationStatus::ReviewDls]);
            $this->record($publication, $ketuaTim, TimelineAction::ContentApproved, 'Kartu kendali kualitas diisi dan naskah disetujui untuk lanjut ke review Petugas DLS.');
            $this->notify($publication, $this->publicationAuthors($publication)->concat($this->usersWithRole(Role::PetugasDls)), 'Naskah diteruskan ke Petugas DLS', "{$publication->number} disetujui Ketua Tim dan membutuhkan review layout non-konten oleh Petugas DLS.");

            return $card;
        });
    }

    public function requestRevision(Publication $publication, User $requester, string $comment, ?UploadedFile $file = null): Revision
    {
        return DB::transaction(function () use ($publication, $requester, $comment, $file) {
            $stage = match ($publication->status) {
                PublicationStatus::Diajukan => RevisionStage::KetuaTim,
                PublicationStatus::ReviewDls => RevisionStage::Dls,
                PublicationStatus::ReviewAkhir => RevisionStage::KetuaDls,
                default => throw new \LogicException('Publikasi tidak dalam tahap yang dapat direvisi.'),
            };

            $filePath = null;
            $originalName = null;

            if ($file !== null) {
                $originalName = $file->getClientOriginalName();
<<<<<<< HEAD
                $driveFileName = ($publication->number ?? 'PUB-'.$publication->id).'-revisi-'.$originalName;
                $filePath = $this->documentStorage->storeUploadedPdf($file, 'revisions/'.$publication->id, $driveFileName);
=======
                $filePath = $this->googleDrive->uploadUploadedFile(
                    $file,
                    'Revisi '.$publication->number.' - '.$originalName,
                );
>>>>>>> 1470a103982915b49fd423c012e3dbdd16cba649
            }

            $revision = Revision::create([
                'publication_id' => $publication->id,
                'requested_by' => $requester->id,
                'stage' => $stage,
                'comment' => $comment,
                'file_path' => $filePath,
                'original_name' => $originalName,
            ]);

            $publication->update(['status' => match ($stage) {
                RevisionStage::KetuaTim => PublicationStatus::RevisiKetuaTim,
                RevisionStage::Dls => PublicationStatus::RevisiDls,
                RevisionStage::KetuaDls => PublicationStatus::RevisiKetuaDls,
            }]);

            $this->record($publication, $requester, TimelineAction::RevisionRequested, $comment, [
                'stage' => $stage->value,
                'revision_id' => $revision->id,
            ]);
            $this->notify($publication, $this->publicationAuthors($publication), 'Naskah perlu direvisi', "{$publication->number} perlu direvisi. Catatan: {$comment}");

            return $revision;
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function resubmit(Publication $publication, User $user, array $attributes, string $driveLink, ?UploadedFile $file = null): Publication
    {
        return DB::transaction(function () use ($publication, $user, $attributes, $driveLink, $file) {
            $publication->update($attributes);

            if ($file !== null) {
                $version = (int) $publication->files()->max('version') + 1;
                $this->storeFile($publication, $file, $driveLink, $user, $version);
            } else {
                $publication->latestFile->update(['drive_link' => $driveLink]);
            }

            $openRevision = $publication->openRevision;
            $openRevision?->update(['resolved_at' => now()]);

            $publication->update([
                'status' => $openRevision?->stage->returnStatus() ?? PublicationStatus::Diajukan,
            ]);

            $this->record($publication, $user, TimelineAction::Resubmitted, 'Naskah hasil revisi diajukan ulang.');
            $recipients = $openRevision?->stage === RevisionStage::KetuaTim
                ? collect([$publication->team->ketuaTim])
                : $this->usersWithRole(Role::PetugasDls);
            $this->notify($publication, $recipients, 'Naskah revisi diajukan ulang', "{$publication->number} telah diperbaiki oleh tim pembuat naskah dan siap ditinjau kembali.");

            return $publication;
        });
    }

    public function forwardToFinal(Publication $publication, User $petugas): Publication
    {
        return DB::transaction(function () use ($publication, $petugas) {
            $publication->update(['status' => PublicationStatus::ReviewAkhir]);
            $this->record($publication, $petugas, TimelineAction::ForwardedToFinal, 'Layout dan non-konten sesuai, naskah diteruskan ke Ketua DLS untuk pengecekan akhir.');
            $this->notify($publication, $this->publicationAuthors($publication)->concat(collect([$publication->team->ketuaTim]))->concat($this->usersWithRole(Role::KetuaDls)), 'Naskah masuk pengecekan akhir', "{$publication->number} lolos review layout dan non-konten, lalu diteruskan ke Ketua DLS untuk pengecekan final.");

            return $publication;
        });
    }

    public function approveFinal(Publication $publication, User $ketuaDls): Publication
    {
        return DB::transaction(function () use ($publication, $ketuaDls) {
            $publication->update([
                'status' => PublicationStatus::Selesai,
                'completed_at' => now(),
            ]);

            $this->record($publication, $ketuaDls, TimelineAction::FinalApproved, 'Pengecekan akhir disetujui. Naskah siap diunggah ke portal publikasi pusat.');
            $this->notify($publication, $this->publicationAuthors($publication)->concat(collect([$publication->team->ketuaTim]))->concat($this->usersWithRole(Role::PetugasDls))->concat($this->usersWithRole(Role::KetuaDls)), 'Naskah publikasi disetujui', "{$publication->number} telah disetujui dan siap dipublikasikan.");

            return $publication;
        });
    }

    private function storeFile(Publication $publication, UploadedFile $file, string $driveLink, User $user, int $version): PublicationFile
    {
        $originalName = $file->getClientOriginalName();
        $driveFileName = ($publication->number ?? 'PUB-'.$publication->id).'-v'.$version.'-'.$originalName;

        return PublicationFile::create([
            'publication_id' => $publication->id,
            'version' => $version,
<<<<<<< HEAD
            'file_path' => $this->documentStorage->storeUploadedPdf($file, 'publications/'.$publication->id, $driveFileName),
            'original_name' => $originalName,
=======
            'file_path' => $this->googleDrive->uploadUploadedFile(
                $file,
                'Naskah '.$publication->number.' - v'.$version.'.pdf',
            ),
            'original_name' => $file->getClientOriginalName(),
>>>>>>> 1470a103982915b49fd423c012e3dbdd16cba649
            'drive_link' => $driveLink,
            'uploaded_by' => $user->id,
        ]);
    }

    /**
     * @param  array<string, mixed>|null  $metadata
     */
    private function record(Publication $publication, User $user, TimelineAction $action, ?string $description = null, ?array $metadata = null): TimelineEvent
    {
        return TimelineEvent::create([
            'publication_id' => $publication->id,
            'user_id' => $user->id,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }

    /** @return \Illuminate\Support\Collection<int, User> */
    private function publicationAuthors(Publication $publication): \Illuminate\Support\Collection
    {
        return User::query()
            ->where(function ($query) use ($publication): void {
                $query->whereKey($publication->user_id)
                    ->orWhere(function ($members) use ($publication): void {
                        $members->where('team_id', $publication->team_id)
                            ->where('role', Role::TimNaskah->value);
                    });
            })
            ->get();
    }

    /** @return \Illuminate\Support\Collection<int, User> */
    private function usersWithRole(Role $role): \Illuminate\Support\Collection
    {
        return User::where('role', $role->value)->get();
    }

    /** @param iterable<User|null> $recipients */
    private function notify(Publication $publication, iterable $recipients, string $title, string $message): void
    {
        $recipientIds = collect($recipients)
            ->filter()
            ->unique('id')
            ->pluck('id')
            ->all();
        if ($recipientIds === []) {
            return;
        }

        DB::afterCommit(function () use ($publication, $recipientIds, $title, $message): void {
            User::whereKey($recipientIds)->get()->each(
                fn (User $recipient) => $recipient->notify(new PublicationWorkflowNotification($publication, $title, $message)),
            );
        });
    }
}
