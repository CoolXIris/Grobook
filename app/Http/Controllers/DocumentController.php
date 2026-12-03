<?php

namespace App\Http\Controllers;

use App\Enums\PublicationStatus;
use App\Models\Publication;
use App\Services\GoogleDriveStorage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class DocumentController extends Controller
{
    public function __construct(private DocumentStorage $documentStorage) {}

    public function index(): View
    {
        $publications = Publication::withStatus(PublicationStatus::Selesai)
            ->with(['user', 'team', 'latestFile', 'latestQualityCard'])
            ->latest('completed_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('documents.index', ['publications' => $publications]);
    }

    public function download(Request $request, Publication $publication, GoogleDriveStorage $storage): BinaryFileResponse|StreamedResponse
    {
        Gate::authorize('downloadDocuments', $publication);

        $publication->load(['latestFile', 'latestQualityCard']);

        $archiveName = 'Dokumen Publikasi '.$publication->number.'.zip';

        if ($publication->final_archive_path !== null && $storage->exists($publication->final_archive_path)) {
            return $storage->response($publication->final_archive_path, $archiveName, 'application/zip', download: true);
        }

        if ($publication->final_archive_path !== null) {
            $publication->update(['final_archive_path' => null]);
        }

        $files = [];

        if ($publication->latestFile !== null && $storage->exists($publication->latestFile->file_path)) {
            $files['Naskah Final - '.$publication->number.'.pdf'] = $publication->latestFile->file_path;
        }

        if ($publication->latestQualityCard?->pdf_path !== null && $storage->exists($publication->latestQualityCard->pdf_path)) {
            $files['Kartu Kendali - '.$publication->number.'.pdf'] = $publication->latestQualityCard->pdf_path;
        }

        abort_if($fileContents === [], 404, 'Dokumen final tidak ditemukan.');

        $zipPath = tempnam(sys_get_temp_dir(), 'grobook-');
        abort_if($zipPath === false, 500, 'File sementara ZIP tidak dapat dibuat.');

        $temporaryFiles = [];
        $zip = new ZipArchive;
        $zipOpened = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        if ($zipOpened !== true) {
            @unlink($zipPath);

            throw new RuntimeException('File ZIP tidak dapat dibuat.');
        }

        try {
            foreach ($files as $name => $path) {
                $localPath = $storage->localPathForZip($path, $temporaryFiles);

                if (! $zip->addFile($localPath, $name)) {
                    throw new RuntimeException('Dokumen gagal ditambahkan ke ZIP.');
                }
            }

            if (! $zip->close()) {
                throw new RuntimeException('File ZIP gagal diselesaikan.');
            }

            $zipOpened = false;
            $archivePath = $storage->uploadLocalFile($zipPath, $archiveName, 'application/zip');
            $publication->update(['final_archive_path' => $archivePath]);
        } finally {
            if ($zipOpened) {
                $zip->close();
            }

            foreach ($temporaryFiles as $temporaryFile) {
                @unlink($temporaryFile);
            }

            @unlink($zipPath);
        }

        return $storage->response($archivePath, $archiveName, 'application/zip', download: true);
    }
}
