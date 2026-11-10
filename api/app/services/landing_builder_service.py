import json
import logging
import re
from typing import Dict, Any, List
from app.schemas.landing_draft import LandingDraftRequest, LandingDraftResponse
from app.services.llm_service import llm_service

logger = logging.getLogger("razen.ai.landing_builder")


class LandingBuilderService:
    """Layanan penyusunan draf landing page otomatis berbasis profil produk resmi (LP-01)."""

    async def generate_draft(self, req: LandingDraftRequest) -> LandingDraftResponse:
        brand = req.brand_name.strip()
        product = req.product_name.strip()
        desc = (req.description or "").strip()
        target = (req.target_market or "Pelanggan dan mitra profesional").strip()
        area = (req.service_area or "Seluruh Indonesia").strip()
        terms = (req.terms_conditions or "Sesuai ketentuan dan kontrak resmi").strip()

        # Konteks varian resmi (Anti-halusinasi: harga bersumber langsung dari data)
        variants_summary = []
        for v in (req.official_variants or []):
            name = v.get("name", "Varian Standar")
            price = v.get("formatted_price") or f"Rp {int(v.get('price', 0)):,}".replace(",", ".")
            v_terms = v.get("terms") or ""
            variants_summary.append(f"- {name}: {price} ({v_terms})" if v_terms else f"- {name}: {price}")
        variants_text = "\n".join(variants_summary) if variants_summary else "- Paket Standar Resmi (Hubungi tim untuk penawaran)"

        faqs_summary = []
        for f in (req.existing_faqs or []):
            q = f.get("pertanyaan") or f.get("q")
            a = f.get("jawaban") or f.get("a")
            if q and a:
                faqs_summary.append(f"T: {q}\nJ: {a}")
        faqs_text = "\n\n".join(faqs_summary) if faqs_summary else "T: Bagaimana cara melakukan pemesanan?\nJ: Anda dapat memilih varian yang tersedia dan menekan tombol pesan sekarang."

        knowledge_text = "\n".join(req.knowledge_snippets or []) if req.knowledge_snippets else "Dokumen spesifikasi resmi terlampir pada katalog."

        system_prompt = (
            "Anda adalah AI Copywriter profesional untuk RazenFlow Smart Service.\n"
            "TUGAS: Susun draf landing page yang persuasif dan kredibel berdasarkan data produk resmi.\n"
            "ATURAN KETAT ANTI-HALUSINASI (GROUNDING):\n"
            "1. DILARANG MENGARANG harga, diskon persentase, atau angka keuntungan finansial yang tidak ada di data.\n"
            "2. DILARANG membuat klaim garansi uang kembali atau perizinan fiktif.\n"
            "3. Format keluaran WAJIB berupa JSON murni dengan atribut: 'judul', 'tajuk_utama', 'manfaat' (array 3-5 poin), 'item_faq' (array object pertanyaan & jawaban), 'ajakan_bertindak', 'hero_deskripsi', 'cta_catatan'."
        )

        user_content = (
            f"Brand: {brand}\n"
            f"Nama Produk: {product}\n"
            f"Kategori: {req.product_category or 'Layanan Unggulan'}\n"
            f"Deskripsi Resmi: {desc}\n"
            f"Target Pasar: {target}\n"
            f"Wilayah Layanan: {area}\n"
            f"Syarat & Ketentuan Resmi: {terms}\n"
            f"Varian & Harga Resmi:\n{variants_text}\n\n"
            f"FAQ Resmi:\n{faqs_text}\n\n"
            f"Pengetahuan Tambahan:\n{knowledge_text}\n\n"
            "Susun draf landing page dalam format JSON sekarang."
        )

        messages = [
            {"role": "system", "content": system_prompt},
            {"role": "user", "content": user_content}
        ]

        # Panggil LLM dengan perlindungan anggaran harian
        ai_success = False
        parsed_data = {}
        try:
            res = await llm_service.generate_completion(
                messages=messages,
                temperature=0.3,
                max_tokens=1800,
                service_name="landing_builder",
                brand_id=str(req.brand_id) if req.brand_id else None
            )
            raw_content = res.get("content", "")
            json_match = re.search(r"\{[\s\S]*\}", raw_content)
            if json_match:
                parsed_data = json.loads(json_match.group(0), strict=False)
                if parsed_data.get("judul") and parsed_data.get("tajuk_utama"):
                    ai_success = True
        except Exception as e:
            logger.warning(f"AI Landing Builder LLM call failed, fallback used: {e}")
            ai_success = False

        # Jika AI gagal atau tidak menghasilkan JSON valid, gunakan fallback deterministik
        if not ai_success:
            parsed_data = self._generate_deterministic_draft(req)

        # Rakit susunan blok lengkap LP-02
        blocks = self._assemble_lp02_blocks(req, parsed_data)

        manfaat_list = parsed_data.get("manfaat", [])
        if isinstance(manfaat_list, str):
            manfaat_list = [m.strip("- *") for m in manfaat_list.split("\n") if m.strip()]

        faq_items = parsed_data.get("item_faq", [])
        if not faq_items and req.existing_faqs:
            faq_items = req.existing_faqs

        compliance_notes = [
            "Data harga dan spesifikasi dikunci sesuai katalog resmi produk.",
            "Blok harga beroperasi dalam mode otomatis membaca varian produk aktif.",
            "Wajib melalui peninjauan kepatuhan konten sebelum rilis publik."
        ]

        return LandingDraftResponse(
            success=True,
            source="ai" if ai_success else "fallback",
            judul=parsed_data.get("judul", f"Landing Page {product}"),
            tajuk_utama=parsed_data.get("tajuk_utama", f"Solusi Terpadu {product} bersama {brand}"),
            manfaat=manfaat_list,
            item_faq=faq_items,
            ajakan_bertindak=parsed_data.get("ajakan_bertindak", "Konsultasikan Kebutuhan Anda"),
            susunan_blok=blocks,
            compliance_notes=compliance_notes
        )

    def _generate_deterministic_draft(self, req: LandingDraftRequest) -> Dict[str, Any]:
        """Menghasilkan draf deterministik berbasis data profil murni (Fallback Cerdas)."""
        brand = req.brand_name.strip()
        product = req.product_name.strip()
        desc = req.description or f"Layanan terintegrasi dan berkualitas tinggi dari {brand}."

        manfaat = [
            f"Kualitas terjamin dengan standar operasional profesional dari {brand}",
            f"Didukung tim ahli berdedikasi dan responsif melayani wilayah {req.service_area or 'nasional'}",
            f"Transparansi biaya dan ketentuan resmi tanpa biaya tersembunyi",
            f"Solusi dirancang tepat sasaran untuk kebutuhan {req.target_market or 'pelanggan'}"
        ]

        faqs = req.existing_faqs if req.existing_faqs else [
            {"pertanyaan": f"Bagaimana cara memesan layanan {product}?", "jawaban": f"Pilih varian paket yang Anda butuhkan di halaman ini dan klik tombol pesan untuk diproses oleh tim {brand}."},
            {"pertanyaan": f"Apakah layanan mencakup wilayah {req.service_area or 'kami'}?", "jawaban": f"Ya, {product} melayani wilayah {req.service_area or 'seluruh Indonesia'} sesuai ketentuan resmi."},
            {"pertanyaan": "Bagaimana skema pembayaran yang berlaku?", "jawaban": "Kami mendukung berbagai metode pembayaran resmi termasuk transfer bank, virtual account, dan QRIS."}
        ]

        return {
            "judul": f"Landing Page Resmi {product} - {brand}",
            "tajuk_utama": f"Solusi Andal {product} untuk Hasil Maksimal",
            "hero_deskripsi": desc,
            "manfaat": manfaat,
            "item_faq": faqs,
            "ajakan_bertindak": "Pesan Sekarang & Konsultasi Gratis",
            "cta_catatan": "Layanan resmi terverifikasi. Tim kami siap mendampingi kebutuhan Anda."
        }

    def _assemble_lp02_blocks(self, req: LandingDraftRequest, data: Dict[str, Any]) -> List[Dict[str, Any]]:
        """Menyusun 8 blok standar LP-02 dengan keterikatan data resmi."""
        brand = req.brand_name
        product = req.product_name
        preset = req.preset_id or "standar"

        media_url = req.media_urls[0] if req.media_urls else ""
        manfaat_text = "\n".join([f"- {m}" for m in data.get("manfaat", [])])

        faq_text_lines = []
        for item in data.get("item_faq", []):
            q = item.get("pertanyaan") or item.get("q", "")
            a = item.get("jawaban") or item.get("a", "")
            if q and a:
                faq_text_lines.append(f"T: {q} | J: {a}")
        faq_text = "\n".join(faq_text_lines)

        blocks = [
            {
                "tipe": "hero",
                "judul": data.get("tajuk_utama", f"Solusi {product}"),
                "konten": data.get("hero_deskripsi", req.description or f"Solusi andal dan terpercaya dari {brand}."),
                "konfigurasi": {
                    "badge_teks": f"Layanan Resmi {brand}",
                    "tombol_teks": data.get("ajakan_bertindak", "Mulai Sekarang"),
                    "tombol_url": "#checkout",
                    "tombol_sekunder_teks": "Pelajari Selengkapnya",
                    "tombol_sekunder_url": "#manfaat",
                    "gambar_url": media_url
                },
                "gaya": {"tema_warna": "brand", "perataan_teks": "center", "jarak_vertikal": "normal"}
            },
            {
                "tipe": "manfaat",
                "judul": "Keunggulan & Nilai Solusi",
                "konten": manfaat_text,
                "konfigurasi": {},
                "gaya": {"tema_warna": "light", "perataan_teks": "left", "jarak_vertikal": "normal"}
            },
            {
                "tipe": "galeri",
                "judul": "Dokumentasi & Media Layanan",
                "konten": "\n".join(req.media_urls or []),
                "konfigurasi": {
                    "kolom": "3"
                },
                "gaya": {"tema_warna": "white", "perataan_teks": "center", "jarak_vertikal": "normal"}
            },
            {
                "tipe": "testimoni",
                "judul": "Pengalaman Pelanggan Terpercaya",
                "konten": f"Pelanggan di wilayah {req.service_area or 'Indonesia'} merasakan kemudahan dan transparansi layanan {product}.",
                "konfigurasi": {
                    "nama_klien": f"Mitra {req.target_market or 'Pelanggan'} Setia",
                    "jabatan_klien": "Pengguna Terverifikasi",
                    "rating": 5
                },
                "gaya": {"tema_warna": "light", "perataan_teks": "center", "jarak_vertikal": "normal"}
            },
            {
                "tipe": "harga",
                "judul": "Pilihan Paket & Investasi Resmi",
                "konten": "Harga transparan sesuai katalog resmi tanpa biaya tersembunyi.",
                "konfigurasi": {
                    "mode_harga": "otomatis",  # Anti-halusinasi: bind langsung ke ProductVariant!
                    "tombol_checkout_teks": "Pilih Paket Ini"
                },
                "gaya": {"tema_warna": "white", "perataan_teks": "center", "jarak_vertikal": "normal"}
            },
            {
                "tipe": "faq",
                "judul": "Pertanyaan yang Sering Diajukan",
                "konten": faq_text,
                "konfigurasi": {},
                "gaya": {"tema_warna": "light", "perataan_teks": "left", "jarak_vertikal": "normal"}
            },
            {
                "tipe": "hitung_mundur",
                "judul": f"Penawaran Terbatas {product}",
                "konten": "Manfaatkan alokasi kuota dan penawaran periode ini sebelum pendaftaran ditutup.",
                "konfigurasi": {
                    "target_waktu": "2026-12-31T23:59",
                    "teks_kadaluarsa": "Periode promosi telah berakhir. Hubungi kami untuk jadwal berikutnya."
                },
                "gaya": {"tema_warna": "brand", "perataan_teks": "center", "jarak_vertikal": "normal"}
            },
            {
                "tipe": "cta",
                "judul": f"Wujudkan Solusi Terbaik Bersama {brand}",
                "konten": data.get("cta_catatan", "Konsultasikan kebutuhan Anda sekarang bersama konsultan kami."),
                "konfigurasi": {
                    "tombol_teks": data.get("ajakan_bertindak", "Hubungi Kami"),
                    "tombol_url": "#checkout",
                    "subteks": f"Layanan resmi terverifikasi {brand}"
                },
                "gaya": {"tema_warna": "dark", "perataan_teks": "center", "jarak_vertikal": "spacious"}
            }
        ]

        return blocks


landing_builder_service = LandingBuilderService()

