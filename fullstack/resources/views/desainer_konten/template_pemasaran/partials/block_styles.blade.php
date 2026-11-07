{{-- Pengaturan Gaya Visual Per Blok --}}
@php
    $gaya = $blok['gaya'] ?? [];
    $warnaLatar = $gaya['warna_latar'] ?? 'putih';
    $perataan = $gaya['perataan'] ?? 'tengah';
    $spasi = $gaya['spasi'] ?? 'normal';
    
    $pilihanWarna = [
        'putih' => 'Putih Bersih',
        'abu' => 'Abu-abu Terang',
        'biru_muda' => 'Biru Muda Lembut',
        'navy' => 'Biru Navy Merek',
        'gelap' => 'Gelap Pekat',
    ];
    
    $pilihanPerataan = [
        'tengah' => 'Rata Tengah',
        'kiri' => 'Rata Kiri',
    ];
    
    $pilihanSpasi = [
        'normal' => 'Spasi Standar (Normal)',
        'rapat' => 'Spasi Padat (Rapat)',
        'longgar' => 'Spasi Lega (Longgar)',
    ];
@endphp

<div class="mt-3 pt-3 border-t border-[#F1F5F9] space-y-2.5">
    <div class="flex items-center gap-1.5 text-[11px] font-bold text-[#1D2F8C]">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
        </svg>
        <span>Pengaturan Gaya Tampilan Bagian</span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
        <div>
            <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Warna Latar</label>
            <x-custom-select
                name="susunan_blok[{{ $index }}][gaya][warna_latar]"
                :options="$pilihanWarna"
                :value="$warnaLatar"
                placeholder="Pilih Latar..."
            />
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Perataan Teks</label>
            <x-custom-select
                name="susunan_blok[{{ $index }}][gaya][perataan]"
                :options="$pilihanPerataan"
                :value="$perataan"
                placeholder="Pilih Perataan..."
            />
        </div>
        <div>
            <label class="block text-[11px] font-semibold text-[#64748B] mb-1">Spasi Vertikal</label>
            <x-custom-select
                name="susunan_blok[{{ $index }}][gaya][spasi]"
                :options="$pilihanSpasi"
                :value="$spasi"
                placeholder="Pilih Spasi..."
            />
        </div>
    </div>
</div>

