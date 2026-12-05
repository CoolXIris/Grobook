<?php

namespace App\Http\Controllers;

use App\Models\PublicationFile;
use App\Models\QualityCard;
use App\Models\Revision;
use App\Services\GoogleDriveStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    public function publicationFile(PublicationFile $publicationFile, GoogleDriveStorage $storage): BinaryFileResponse|StreamedResponse|RedirectResponse
    {
        Gate::authorize('view', $publicationFile->publication);

        if ($driveUrl = $storage->driveViewUrl($publicationFile->file_path)) {
            return redirect()->away($driveUrl);
        }

        return $storage->response($publicationFile->file_path, $publicationFile->original_name, 'application/pdf');
    }

    public function revisionFile(Revision $revision, GoogleDriveStorage $storage): BinaryFileResponse|StreamedResponse|RedirectResponse
    {
        Gate::authorize('view', $revision->publication);

        abort_if($revision->file_path === null, 404);

        if ($driveUrl = $storage->driveViewUrl($revision->file_path)) {
            return redirect()->away($driveUrl);
        }

        return $storage->response($revision->file_path, $revision->original_name ?? 'detail-revisi.pdf', 'application/pdf');
    }

    public function qualityCard(QualityCard $qualityCard, GoogleDriveStorage $storage): BinaryFileResponse|StreamedResponse|RedirectResponse
    {
        Gate::authorize('view', $qualityCard->publication);

        abort_if($qualityCard->pdf_path === null, 404);

        if ($driveUrl = $storage->driveViewUrl($qualityCard->pdf_path)) {
            return redirect()->away($driveUrl);
        }

        return $storage->response($qualityCard->pdf_path, 'Kartu Kendali '.$qualityCard->publication->number.'.pdf', 'application/pdf');
    }
}
