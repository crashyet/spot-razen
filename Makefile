.PHONY: dev install run setup stop help

help:
	@echo "Perintah SPOT-RAZEN yang tersedia:"
	@echo "  make install  (atau npm run install:all) - Install dependensi semua 3 folder"
	@echo "  make dev      (atau npm run dev)        - Jalankan ke-3 service bersamaan"
	@echo "  make stop                               - Hentikan proses jika ada port nyangkut"

install:
	npm run install:all

setup: install

dev:
	npm run dev

run: dev

stop:
	@echo "Menghentikan proses di port 8000, 8001, 8002, dan 5173..."
	@fuser -k 8000/tcp 2>/dev/null || true
	@fuser -k 8001/tcp 2>/dev/null || true
	@fuser -k 8002/tcp 2>/dev/null || true
	@fuser -k 5173/tcp 2>/dev/null || true
	@echo "Selesai."
