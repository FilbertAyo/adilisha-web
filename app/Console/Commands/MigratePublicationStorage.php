<?php

namespace App\Console\Commands;

use App\Models\Report;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MigratePublicationStorage extends Command
{
    protected $signature = 'publications:migrate-storage
                            {--dry-run : Preview changes without modifying files}
                            {--delete-old : Remove files from public disk after successful copy}';

    protected $description = 'Migrate publication documents from public disk to private local disk';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $deleteOld = (bool) $this->option('delete-old');
        $privateDisk = Storage::disk(config('publications.document_disk'));
        $publicDisk = Storage::disk('public');
        $targetDirectory = config('publications.document_directory');

        $reports = Report::query()->whereNotNull('file_path')->get();

        if ($reports->isEmpty()) {
            $this->info('No reports with documents found.');

            return self::SUCCESS;
        }

        $migrated = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($reports as $report) {
            $oldPath = $report->file_path;

            if (str_starts_with($oldPath, $targetDirectory.'/')) {
                $this->line("Skipping report #{$report->id}: already on private disk.");
                $skipped++;

                continue;
            }

            if (! $publicDisk->exists($oldPath) && ! $privateDisk->exists($oldPath)) {
                $this->warn("Report #{$report->id}: file not found at {$oldPath}");
                $failed++;

                continue;
            }

            if ($privateDisk->exists($oldPath) && ! $publicDisk->exists($oldPath)) {
                $this->line("Skipping report #{$report->id}: file already on private disk.");
                $skipped++;

                continue;
            }

            $fileName = basename($oldPath);
            $newPath = $targetDirectory.'/'.$fileName;

            if ($dryRun) {
                $this->info("[dry-run] Would migrate report #{$report->id}: {$oldPath} -> {$newPath}");
                $migrated++;

                continue;
            }

            $privateDisk->makeDirectory($targetDirectory);

            if ($publicDisk->exists($oldPath)) {
                $contents = $publicDisk->get($oldPath);
                $privateDisk->put($newPath, $contents);
            } else {
                $newPath = $oldPath;
            }

            $report->update(['file_path' => $newPath]);

            if ($deleteOld && $publicDisk->exists($oldPath)) {
                $publicDisk->delete($oldPath);
            }

            $this->info("Migrated report #{$report->id}: {$oldPath} -> {$newPath}");
            $migrated++;
        }

        $this->newLine();
        $this->info("Done. Migrated: {$migrated}, Skipped: {$skipped}, Failed: {$failed}");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
