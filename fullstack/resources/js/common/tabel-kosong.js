// Menjaga pesan "data kosong" pada tabel yang dapat digeser tetap terlihat penuh di layar sempit
const bungkusSelKosong = () => {
    document.querySelectorAll('.overflow-x-auto td[colspan]').forEach((sel) => {
        if (sel.dataset.kosongSiap || sel.closest('tbody')?.rows.length !== 1) return;
        const pembungkus = document.createElement('div');
        pembungkus.className = 'tabel-kosong-tetap';
        while (sel.firstChild) pembungkus.appendChild(sel.firstChild);
        sel.appendChild(pembungkus);
        sel.dataset.kosongSiap = '1';
    });
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bungkusSelKosong);
} else {
    bungkusSelKosong();
}
