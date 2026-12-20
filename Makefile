# SPOT-RAZEN Makefile
# Orchestrasi 3 service: Fullstack (Laravel + Vite), API (FastAPI), dan WA Gateway (Baileys)

SHELL := /bin/bash

# Pastikan path Node/NPM dari nvm terdeteksi jika tersedia
NVM_NODE_BIN := $(shell ls -1d $(HOME)/.nvm/versions/node/* 2>/dev/null | tail -n 1)/bin
export PATH := $(NVM_NODE_BIN):$(PATH)

CONCURRENTLY := $(shell if [ -f fullstack/node_modules/.bin/concurrently ]; then echo "fullstack/node_modules/.bin/concurrently"; elif command -v concurrently >/dev/null 2>&1; then echo "concurrently"; elif command -v npx >/dev/null 2>&1; then echo "npx --yes concurrently"; fi)

.PHONY: help install setup dev run stop \
        install-fullstack install-api install-wa \
        dev-fullstack dev-vite dev-api dev-wa dev-queue dev-services dev-all \
        test test-fullstack test-api migrate seed \
        tunnel tunnel-domain

help:
	@echo "================================================================="
	@echo " 🚀 SPOT-RAZEN (Razen Smart Service) - Development Commands"
	@echo "================================================================="
	@echo "  make dev (atau make run)      - Jalankan AI (:8991) & WA Gateway (:8992) bersamaan"
	@echo "                                  (Laravel sudah otomatis aktif di Nginx :8990)"
	@echo "  make dev-services             - Alias untuk menjalankan AI + WA"
	@echo "  make dev-all                  - Jalankan semua service termasuk Artisan & Vite dev"
	@echo ""
	@echo " Perintah Individual Service:"
	@echo "  make dev-api                  - Jalankan FastAPI AI service saja (:8991)"
	@echo "  make dev-wa                   - Jalankan WhatsApp Gateway saja (:8992)"
	@echo "  make dev-fullstack            - Jalankan Laravel via php artisan serve (:8000)"
	@echo "  make dev-vite                 - Jalankan Vite dev server saja (:5173)"
	@echo ""
	@echo " Tunneling & Domain:"
	@echo "  make tunnel                   - Quick tunnel publik untuk Nginx (:8990)"
	@echo "  make tunnel-domain            - Jalankan tunnel domain crashyet.tech"
	@echo ""
	@echo " Database & Utility:"
	@echo "  make migrate                  - Jalankan migrasi database Laravel"
	@echo "  make seed                     - Jalankan seeder database demo"
	@echo "  make test                     - Jalankan unit & feature tests"
	@echo "  make stop                     - Hentikan proses di port 8000, 8001, 8002, 5173"
	@echo "================================================================="

# --- Instalasi Dependensi ---

install-fullstack:
	@echo "📦 Menginstall dependensi fullstack (PHP Composer & Node)..."
	cd fullstack && composer install && npm install

install-api:
	@echo "📦 Menyiapkan virtual environment dan menginstall dependensi api (Python)..."
	cd api && ([ -d .venv ] || python3 -m venv .venv) && .venv/bin/pip install -r requirements.txt

install-wa:
	@echo "📦 Menginstall dependensi wa-service (Node.js/Baileys)..."
	cd wa-service && npm install

install: install-fullstack install-api install-wa
	@echo "✅ Semua dependensi berhasil diinstall!"

setup: install

# --- Menjalankan Service ---

dev: dev-services

run: dev

dev-services:
	@if [ -n "$(CONCURRENTLY)" ]; then \
		$(CONCURRENTLY) --kill-others \
			--names "AI_API,WA_GW" \
			--prefix-colors "blue.bold,green.bold" \
			"cd api && ( [ -f .venv/bin/python ] && .venv/bin/python main.py || python3 main.py )" \
			"cd wa-service && npm run dev"; \
	else \
		echo "ℹ️  Menjalankan AI (:8001) & WA Service (:8002) di background (Ctrl+C untuk menghentikan)..."; \
		trap 'kill 0' SIGINT SIGTERM EXIT; \
		(cd api && ( [ -f .venv/bin/python ] && .venv/bin/python main.py || python3 main.py )) & \
		(cd wa-service && npm run dev) & \
		wait; \
	fi

dev-all:
	@if [ -n "$(CONCURRENTLY)" ]; then \
		$(CONCURRENTLY) --kill-others \
			--names "LARAVEL,VITE,AI_API,WA_GW" \
			--prefix-colors "red.bold,magenta.bold,blue.bold,green.bold" \
			"cd fullstack && php artisan serve --port=8000 --host=0.0.0.0" \
			"cd fullstack && npm run dev" \
			"cd api && ( [ -f .venv/bin/python ] && .venv/bin/python main.py || python3 main.py )" \
			"cd wa-service && npm run dev"; \
	else \
		echo "ℹ️  Menjalankan semua service di background (Ctrl+C untuk menghentikan semua)..."; \
		trap 'kill 0' SIGINT SIGTERM EXIT; \
		(cd fullstack && php artisan serve --port=8000) & \
		(cd fullstack && npm run dev) & \
		(cd api && ( [ -f .venv/bin/python ] && .venv/bin/python main.py || python3 main.py )) & \
		(cd wa-service && npm run dev) & \
		wait; \
	fi

dev-fullstack:
	cd fullstack && php artisan serve --port=8000

dev-vite:
	cd fullstack && npm run dev

dev-api:
	cd api && ( [ -f .venv/bin/python ] && .venv/bin/python main.py || python3 main.py )

dev-wa:
	cd wa-service && npm run dev

dev-queue:
	cd fullstack && php artisan queue:work --sleep=1 --tries=3

# --- Database ---

migrate:
	cd fullstack && php artisan migrate

seed:
	cd fullstack && php artisan db:seed

# --- Testing ---

test-fullstack:
	cd fullstack && php artisan test

test-api:
	cd api && ( [ -f .venv/bin/pytest ] && .venv/bin/pytest || pytest )

test: test-fullstack test-api

# --- Hentikan Port Nyangkut ---

stop:
	@echo "Menghentikan proses di port 8000, 8001, 8002, 5173, 8990, 8991, 8992..."
	@fuser -k 8000/tcp 2>/dev/null || true
	@fuser -k 8001/tcp 2>/dev/null || true
	@fuser -k 8002/tcp 2>/dev/null || true
	@fuser -k 5173/tcp 2>/dev/null || true
	@fuser -k 8990/tcp 2>/dev/null || true
	@fuser -k 8991/tcp 2>/dev/null || true
	@fuser -k 8992/tcp 2>/dev/null || true
	@echo "Selesai."
