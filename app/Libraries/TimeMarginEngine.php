<?php

namespace App\Libraries;

use DateTime;

/**
 * TimeMarginEngine
 * 
 * Mesin kalkulasi selisih waktu dinamis untuk menentukan estimasi waktu tiba,
 * margin keterlambatan, status keterlambatan, dan rekomendasi preskriptif batas
 * jam keberangkatan maksimal.
 */
class TimeMarginEngine
{
    /**
     * Hitung kalkulasi time-margin dan rekomendasi preskriptif
     *
     * @param string $jamBerangkat Format HH:mm (contoh: '10:00')
     * @param string $jamMasuk     Format HH:mm (contoh: '11:00')
     * @param int    $durasiMenit  Durasi perjalanan dalam menit (contoh: 61)
     * @return array
     */
    public function calculate(string $jamBerangkat, string $jamMasuk, int $durasiMenit): array
    {
        // Normalisasi format waktu jika ada detik
        $cleanBerangkat = substr($jamBerangkat, 0, 5);
        $cleanMasuk     = substr($jamMasuk, 0, 5);

        $baseDate = '2026-01-01 ';
        $dtBerangkat = new DateTime($baseDate . $cleanBerangkat . ':00');
        $dtMasuk     = new DateTime($baseDate . $cleanMasuk . ':00');

        // Antisipasi bila jam masuk melintasi tengah malam
        $isOvernight = false;
        if ($dtMasuk < $dtBerangkat && ((int)$dtBerangkat->format('H') >= 18 && (int)$dtMasuk->format('H') < 12)) {
            $dtMasuk->modify('+1 day');
            $isOvernight = true;
        }

        // Jadwal terbalik: jam kuliah lebih awal dari jam berangkat pada hari yang sama
        $jadwalTerbalik = !$isOvernight && $dtMasuk <= $dtBerangkat;

        // 1. Waktu Tiba = Jam Berangkat + Durasi Perjalanan
        $dtTiba = (clone $dtBerangkat)->modify("+{$durasiMenit} minutes");

        // 2. Selisih Waktu = Jam Masuk Kuliah - Waktu Tiba (dalam menit)
        $diffSeconds = $dtMasuk->getTimestamp() - $dtTiba->getTimestamp();
        $selisihMenit = (int) round($diffSeconds / 60);

        // 3. Batas Jam Keberangkatan Maksimal = Jam Masuk - Durasi Perjalanan
        $dtBatasBerangkat = (clone $dtMasuk)->modify("-{$durasiMenit} minutes");
        $batasBerangkatFormat = $dtBatasBerangkat->format('H:i');

        // Batas Keberangkatan Aman (disertai cadangan/buffer mitigasi 10 menit)
        $dtBatasAman = (clone $dtBatasBerangkat)->modify('-10 minutes');
        $batasAmanFormat = $dtBatasAman->format('H:i');

        $formatTiba = $dtTiba->format('H:i');

        if ($dtTiba > $dtMasuk) {
            // Kasus: TERLAMBAT
            $status = 'RISIKO TERLAMBAT!';
            $menitTerlambat = abs($selisihMenit);
            $isLate = true;
            $badgeClass = 'danger';
            $badgeText = 'RISIKO TERLAMBAT!';

            $rekomendasi = [
                'ringkasan' => "Anda diprediksi TERLAMBAT {$menitTerlambat} menit! Estimasi waktu tiba di kampus adalah pukul {$formatTiba}, sedangkan perkuliahan dimulai pukul {$cleanMasuk}.",
                'batas_maksimal' => $batasBerangkatFormat,
                'batas_aman' => $batasAmanFormat,
                'tindakan' => "Untuk memastikan tiba tepat waktu, batas jam keberangkatan maksimal adalah pukul {$batasBerangkatFormat}. Sangat direkomendasikan berangkat pukul {$batasAmanFormat} (10 menit buffer tambahan) untuk mengantisipasi dinamika kemacetan jalan.",
                'selisih_label' => "Keterlambatan: {$menitTerlambat} Menit"
            ];
        } else {
            // Kasus: TEPAT WAKTU (AMAN)
            $status = 'POTENSI TEPAT WAKTU (AMAN)';
            $menitTerlambat = 0;
            $marginAman = $selisihMenit;
            $isLate = false;
            $badgeClass = 'success';
            $badgeText = 'POTENSI TEPAT WAKTU (AMAN)';

            $rekomendasi = [
                'ringkasan' => "Jadwal Anda AMAN. Estimasi waktu tiba di kampus adalah pukul {$formatTiba}, dengan cadangan waktu (time margin) sebesar {$marginAman} menit sebelum kuliah dimulai pukul {$cleanMasuk}.",
                'batas_maksimal' => $batasBerangkatFormat,
                'batas_aman' => $batasAmanFormat,
                'tindakan' => "Batas keberangkatan paling lambat adalah pukul {$batasBerangkatFormat}. Pertahankan jam berangkat saat ini ({$cleanBerangkat}) untuk menjaga cadangan waktu kedatangan Anda.",
                'selisih_label' => "Cadangan Waktu (Margin): +{$marginAman} Menit"
            ];
        }

        return [
            'jam_berangkat'        => $cleanBerangkat,
            'jam_masuk'            => $cleanMasuk,
            'durasi_menit'         => $durasiMenit,
            'waktu_tiba'           => $formatTiba,
            'selisih_menit'        => $selisihMenit,
            'menit_terlambat'      => $menitTerlambat,
            'status_keterlambatan' => $status,
            'is_late'              => $isLate,
            'badge_class'          => $badgeClass,
            'badge_text'           => $badgeText,
            'batas_berangkat'      => $batasBerangkatFormat,
            'batas_aman'           => $batasAmanFormat,
            'jadwal_terbalik'      => $jadwalTerbalik,
            'rekomendasi'          => $rekomendasi,
        ];
    }
}
