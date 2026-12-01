<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\AgendaKegiatan;
use App\Models\Berita;
use App\Models\GaleriAlbum;
use App\Models\JadwalEkaristi;
use App\Models\Renungan;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogObserver
{
    /**
     * Handle model created event.
     */
    public function created(Model $model): void
    {
        $info = $this->resolveModelInfo($model);
        if (!$info) {
            return;
        }

        ActivityLog::record(
            event: 'CREATE',
            module: $info['module'],
            description: "Menambahkan data {$info['module']} baru: '{$info['label']}' (ID: {$model->getKey()})."
        );
    }

    /**
     * Handle model updated event.
     */
    public function updated(Model $model): void
    {
        $info = $this->resolveModelInfo($model);
        if (!$info) {
            return;
        }

        // Jangan catat jika hanya view_count atau updated_at yang berubah
        $dirty = array_keys($model->getDirty());
        $ignored = ['view_count', 'updated_at', 'remember_token'];
        $meaningfulChanges = array_diff($dirty, $ignored);

        if (empty($meaningfulChanges)) {
            return;
        }

        $desc = "Memperbarui data {$info['module']}: '{$info['label']}' (ID: {$model->getKey()}).";
        if (in_array('status', $dirty) && isset($model->status)) {
            $desc = "Mengubah status {$info['module']} '{$info['label']}' menjadi '{$model->status}'.";
        } elseif (in_array('status_aktif', $dirty) && isset($model->status_aktif)) {
            $statusText = $model->status_aktif ? 'Aktif' : 'Nonaktif';
            $desc = "Mengubah status {$info['module']} '{$info['label']}' menjadi {$statusText}.";
        }

        ActivityLog::record(
            event: 'UPDATE',
            module: $info['module'],
            description: $desc
        );
    }

    /**
     * Handle model deleted event.
     */
    public function deleted(Model $model): void
    {
        $info = $this->resolveModelInfo($model);
        if (!$info) {
            return;
        }

        ActivityLog::record(
            event: 'DELETE',
            module: $info['module'],
            description: "Menghapus data {$info['module']}: '{$info['label']}' (ID: {$model->getKey()})."
        );
    }

    /**
     * Resolve human-friendly module and label.
     */
    protected function resolveModelInfo(Model $model): ?array
    {
        if ($model instanceof Berita) {
            return ['module' => 'Berita', 'label' => $model->judul ?? 'Berita #' . $model->id];
        }

        if ($model instanceof Renungan) {
            return ['module' => 'Renungan', 'label' => $model->judul ?? 'Renungan #' . $model->id];
        }

        if ($model instanceof JadwalEkaristi) {
            return ['module' => 'Jadwal Misa', 'label' => $model->nama_perayaan ?? 'Jadwal #' . $model->id];
        }

        if ($model instanceof AgendaKegiatan) {
            return ['module' => 'Agenda', 'label' => $model->nama_kegiatan ?? 'Agenda #' . $model->id];
        }

        if ($model instanceof GaleriAlbum) {
            return ['module' => 'Galeri', 'label' => $model->judul ?? 'Album #' . $model->id];
        }

        if ($model instanceof User) {
            return ['module' => 'User', 'label' => ($model->name ?? 'User') . ' (' . ($model->email ?? '') . ')'];
        }

        return null;
    }
}
