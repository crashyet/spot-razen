<?php

namespace App\Contracts;

/**
 * Kontrak Antarmuka Penyedia Penemuan Lead (LD-01, LD-03).
 * Memungkinkan penambahan penyedia data pihak ketiga berlisensi tanpa mengubah modul lain.
 */
interface LeadDiscoveryProviderInterface
{
    /**
     * Nama unik pengenal penyedia (misal: 'google_places', 'mock_directory').
     */
    public function getIdentifier(): string;

    /**
     * Nama tampilan penyedia data.
     */
    public function getDisplayName(): string;

    /**
     * Mencari calon lead bisnis berdasarkan kata kunci, lokasi, radius, dan kuota.
     *
     * @param array $criteria ['query' => string, 'location' => string, 'radius_km' => ?int, 'limit' => int, 'merek_id' => int]
     * @return array
     */
    public function search(array $criteria): array;

    /**
     * Memeriksa kuota pemakaian harian penyedia.
     */
    public function getQuotaStatus(): array;
}

