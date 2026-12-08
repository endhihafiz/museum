<?php

namespace App\Observers;

use App\Models\KunjunganDetail;

class KunjunganDetailObserver
{
    /**
     * Handle the KunjunganDetail "created" event.
     */
    public function created(KunjunganDetail $kunjunganDetail): void
    {
        $this->syncKunjunganCategory($kunjunganDetail);
    }

    /**
     * Handle the KunjunganDetail "updated" event.
     */
    public function updated(KunjunganDetail $kunjunganDetail): void
    {
        $this->syncKunjunganCategory($kunjunganDetail);
    }

    /**
     * Handle the KunjunganDetail "deleted" event.
     */
    public function deleted(KunjunganDetail $kunjunganDetail): void
    {
        $this->syncKunjunganCategory($kunjunganDetail);
    }

    /**
     * Sync category count to kunjungan table
     */
    private function syncKunjunganCategory(KunjunganDetail $kunjunganDetail): void
    {
        if ($kunjunganDetail->kunjungan) {
            $kategori = $kunjunganDetail->kategori;
            $total = $kunjunganDetail->kunjungan->details()
                ->where('kategori', $kategori)
                ->sum('jumlah');

            $kunjunganDetail->kunjungan->update([$kategori => $total]);
        }
    }
}
