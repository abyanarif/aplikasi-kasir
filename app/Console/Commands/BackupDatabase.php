<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class BackupDatabase extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'db:backup-local
                            {--keep=30 : Number of days to retain old backup files (default: 30)}
                            {--quiet-ok : Suppress success output (useful for batch script silent mode)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a timestamped local backup of the SQLite database and prune backups older than --keep days.';

    /**
     * Execute the console command.
     *
     * Behaviour:
     *  1. Resolves the active SQLite database path from config.
     *  2. Ensures storage/backups/ directory exists (creates recursively if needed).
     *  3. Copies database.sqlite → storage/backups/sqlite-backup-Y-m-d_H-i-s.sqlite
     *  4. Deletes any backup files older than --keep days (default 30).
     *  5. Reports result to the console.
     */
    public function handle(): int
    {
        // ── 1. Resolve database path ──────────────────────────────────────
        $dbPath = config('database.connections.sqlite.database');

        if (!$dbPath) {
            $this->error('[db:backup-local] DB_CONNECTION is not SQLite or database path is not configured.');
            return self::FAILURE;
        }

        // Expand the Laravel helper database_path() value if it was used as default
        if (strpos($dbPath, ':memory:') !== false) {
            $this->error('[db:backup-local] In-memory SQLite databases cannot be backed up.');
            return self::FAILURE;
        }

        if (!File::exists($dbPath)) {
            $this->error("[db:backup-local] Database file not found at: {$dbPath}");
            return self::FAILURE;
        }

        // ── 2. Ensure backup directory exists ────────────────────────────
        $backupDir = storage_path('backups');

        if (!File::exists($backupDir)) {
            File::makeDirectory($backupDir, 0755, true);
            $this->line("[db:backup-local] Created backup directory: {$backupDir}");
        }

        // ── 3. Copy database file with timestamp ─────────────────────────
        $timestamp  = Carbon::now()->format('Y-m-d_H-i-s');
        $backupFile = "{$backupDir}/sqlite-backup-{$timestamp}.sqlite";

        try {
            // File::copy is atomic on same-volume copies; safe for SQLite with WAL mode
            File::copy($dbPath, $backupFile);

            $sizeMb = round(filesize($backupFile) / 1024 / 1024, 2);

            if (!$this->option('quiet-ok')) {
                $this->info("[db:backup-local] ✔  Backup created: sqlite-backup-{$timestamp}.sqlite ({$sizeMb} MB)");
            }
        } catch (\Exception $e) {
            $this->error("[db:backup-local] ✘  Backup FAILED: " . $e->getMessage());
            return self::FAILURE;
        }

        // ── 4. Prune backups older than --keep days ───────────────────────
        $keepDays = (int) $this->option('keep');
        $cutoff   = Carbon::now()->subDays($keepDays)->timestamp;
        $pruned   = 0;

        foreach (File::files($backupDir) as $file) {
            // Only consider our own backup files
            if (!str_starts_with($file->getFilename(), 'sqlite-backup-')) {
                continue;
            }
            if ($file->getMTime() < $cutoff) {
                File::delete($file->getPathname());
                $pruned++;
                $this->line("[db:backup-local]    Pruned old backup: " . $file->getFilename());
            }
        }

        if ($pruned > 0) {
            $this->line("[db:backup-local] Pruned {$pruned} backup(s) older than {$keepDays} day(s).");
        }

        return self::SUCCESS;
    }
}
