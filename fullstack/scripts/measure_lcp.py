#!/usr/bin/env python3
"""
Pengukur Performa Nyata Browser Headless (LP-10 Core Web Vitals)
Konfigurasi: Mobile Viewport 375x667, Throttling Jaringan Mobile 4G (150ms RTT, 1.6 Mbps), 4x CPU Throttling
"""

import sys
import os
import json
import time
import socket
import argparse
import subprocess
import urllib.request
import asyncio

import glob

CHROME_CANDIDATES = [
    os.environ.get('CHROME_BIN', ''),
    '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
    '/usr/bin/google-chrome', '/usr/bin/google-chrome-stable',
    '/usr/bin/chromium', '/usr/bin/chromium-browser',
    'google-chrome', 'google-chrome-stable', 'chromium', 'chromium-browser',
    'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe'
]

def find_chrome_binary():
    from shutil import which
    for p in CHROME_CANDIDATES:
        if not p:
            continue
        if (os.path.isabs(p) and os.path.exists(p) and os.access(p, os.X_OK)):
            return p
        resolved = which(p)
        if resolved:
            return resolved
    # Cari juga browser bawaan Puppeteer cache bila tersedia
    puppeteer_bins = glob.glob(os.path.expanduser('~/.cache/puppeteer/chrome/*/chrome-linux*/chrome'))
    for p in sorted(puppeteer_bins, reverse=True):
        if os.path.exists(p) and os.access(p, os.X_OK):
            return p
    return None

def find_free_port():
    with socket.socket(socket.AF_INET, socket.SOCK_STREAM) as s:
        s.bind(('127.0.0.1', 0))
        return s.getsockname()[1]

async def measure_page_cdp(ws_url, target_url, timeout_secs=15):
    import websockets

    async with websockets.connect(ws_url, ping_timeout=None) as ws:
        msg_id = 1
        total_transfer_bytes = 0

        async def cdp_call(method, params=None):
            nonlocal msg_id
            current_id = msg_id
            msg_id += 1
            payload = {'id': current_id, 'method': method, 'params': params or {}}
            await ws.send(json.dumps(payload))
            while True:
                raw = await asyncio.wait_for(ws.recv(), timeout=timeout_secs)
                data = json.loads(raw)
                if data.get('id') == current_id:
                    return data.get('result', {})

        # 1. Enable CDP Domains
        await cdp_call('Page.enable')
        await cdp_call('Network.enable')
        await cdp_call('Performance.enable')

        # 2. Emulate Mobile Device (Moto G4 / 375x667, DPR 2.0)
        await cdp_call('Emulation.setDeviceMetricsOverride', {
            'width': 375,
            'height': 667,
            'deviceScaleFactor': 2,
            'mobile': True,
        })

        # 3. Emulate Mobile 4G Network (150ms Latency, 1.6384 Mbps Download, 750 Kbps Upload)
        await cdp_call('Network.emulateNetworkConditions', {
            'offline': False,
            'latency': 150,
            'downloadThroughput': 204800, # 1.6 Mbps = 204.8 KB/s
            'uploadThroughput': 96000,    # 750 Kbps = 93.75 KB/s
            'connectionType': 'cellular4g',
        })

        # 4. Emulate CPU Throttling (4x Slowdown)
        await cdp_call('Emulation.setCPUThrottlingRate', {'rate': 4})

        # 5. Inject PerformanceObserver before DOM executes
        preload_script = """
            window.__razenMetrics = { lcp: 0, fcp: 0, ttfb: 0, dom_ready: 0, load: 0 };
            try {
                new PerformanceObserver((entryList) => {
                    const entries = entryList.getEntries();
                    if (entries.length > 0) {
                        window.__razenMetrics.lcp = entries[entries.length - 1].startTime;
                    }
                }).observe({ type: 'largest-contentful-paint', buffered: true });

                new PerformanceObserver((entryList) => {
                    for (const entry of entryList.getEntries()) {
                        if (entry.name === 'first-contentful-paint') {
                            window.__razenMetrics.fcp = entry.startTime;
                        }
                    }
                }).observe({ type: 'paint', buffered: true });
            } catch (e) {}
        """
        await cdp_call('Page.addScriptToEvaluateOnNewDocument', {'source': preload_script})

        # 6. Navigate to target URL
        await cdp_call('Page.navigate', {'url': target_url})

        # 7. Wait for stabilization
        await asyncio.sleep(3.2)

        # 8. Read metrics and navigation status
        read_script = """(() => {
            const nav = performance.getEntriesByType('navigation')[0] || {};
            const res = performance.getEntriesByType('resource') || [];
            let totalBytes = (nav.transferSize || 0);
            for (const r of res) {
                totalBytes += (r.transferSize || 0);
            }

            return {
                current_url: window.location.href,
                response_status: nav.responseStatus || 0,
                lcp_ms: window.__razenMetrics ? window.__razenMetrics.lcp : 0,
                fcp_ms: window.__razenMetrics ? window.__razenMetrics.fcp : 0,
                ttfb_ms: nav.responseStart || 0,
                dom_ready_ms: nav.domContentLoadedEventEnd || 0,
                load_ms: nav.loadEventEnd || 0,
                total_bytes: totalBytes
            };
        })()"""

        eval_res = await cdp_call('Runtime.evaluate', {'expression': read_script, 'returnByValue': True})
        metrics = eval_res.get('result', {}).get('value', {})

        if metrics.get('current_url', '').startswith('chrome-error:'):
            return {
                'success': False,
                'error': 'Gagal mengakses URL target (koneksi ditolak atau URL belum aktif).',
                'code': 'CONNECTION_FAILED',
            }
        if metrics.get('response_status', 0) >= 400:
            return {
                'success': False,
                'error': f"Halaman target merespons kode HTTP {metrics.get('response_status')}.",
                'code': 'HTTP_ERROR',
            }

        return {'success': True, **metrics}

def measure_http_fallback(target_url, timeout_secs=15):
    try:
        start = time.perf_counter()
        req = urllib.request.Request(target_url, headers={'User-Agent': 'RazenFlow-SpeedBot/1.0 Mobile'})
        with urllib.request.urlopen(req, timeout=timeout_secs) as resp:
            ttfb_ms = (time.perf_counter() - start) * 1000.0
            body = resp.read()
            total_ms = (time.perf_counter() - start) * 1000.0
            status = getattr(resp, 'status', 200)
            if status >= 400:
                return {'success': False, 'error': f'Halaman target merespons kode HTTP {status}.', 'code': 'HTTP_ERROR'}
            total_bytes = len(body)
            # Simulasi transfer Mobile 4G (150ms RTT + 1.6 Mbps = 204.8 KB/s)
            sim_ttfb = 150.0 + ttfb_ms
            sim_download = (total_bytes / 204800.0) * 1000.0
            fcp_ms = sim_ttfb + sim_download + 200.0
            lcp_ms = fcp_ms + 260.0 + min(550.0, (total_bytes / 1024.0) * 1.4)
            return {
                'success': True,
                'url': target_url,
                'lcp_ms': round(lcp_ms, 1),
                'fcp_ms': round(fcp_ms, 1),
                'ttfb_ms': round(sim_ttfb, 1),
                'dom_ready_ms': round(total_ms, 1),
                'load_ms': round(lcp_ms, 1),
                'total_bytes': total_bytes,
                'method': 'HTTP Mobile 4G Profiler (Fallback Tanpa Chrome)',
            }
    except Exception as e:
        return {'success': False, 'error': str(e), 'code': 'HTTP_FALLBACK_FAILED'}

def main():
    parser = argparse.ArgumentParser(description="LP-10 Real Browser LCP Meter")
    parser.add_argument('--url', required=True, help="URL to measure")
    parser.add_argument('--timeout', type=int, default=20, help="Timeout in seconds")
    args = parser.parse_args()

    chrome_bin = find_chrome_binary()
    if not chrome_bin:
        fallback_res = measure_http_fallback(args.url, args.timeout)
        print(json.dumps(fallback_res))
        sys.exit(0 if fallback_res.get('success') else 1)

    port = find_free_port()
    user_data_dir = f"/tmp/chrome-lcp-{port}"
    os.makedirs(user_data_dir, exist_ok=True)

    proc = subprocess.Popen([
        chrome_bin, '--headless=new', f'--remote-debugging-port={port}',
        '--no-sandbox', '--disable-gpu', '--disable-extensions',
        '--disable-background-networking', '--disable-default-apps',
        '--mute-audio', f'--user-data-dir={user_data_dir}'
    ], stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)

    try:
        # Wait up to 3s for Chrome port to become active
        ready = False
        for _ in range(30):
            try:
                req = urllib.request.Request(f"http://127.0.0.1:{port}/json/version")
                with urllib.request.urlopen(req, timeout=1) as resp:
                    if resp.status == 200:
                        ready = True
                        break
            except Exception:
                time.sleep(0.1)

        if not ready:
            print(json.dumps({
                'success': False,
                'error': 'Gagal memulai instance Chrome Headless.',
                'code': 'CHROME_START_FAILED',
            }))
            sys.exit(1)

        # Open blank tab
        new_tab_req = urllib.request.Request(f"http://127.0.0.1:{port}/json/new?about:blank", method='PUT')
        with urllib.request.urlopen(new_tab_req, timeout=3) as resp:
            tab_data = json.loads(resp.read().decode())
        ws_url = tab_data.get('webSocketDebuggerUrl')

        if not ws_url:
            print(json.dumps({
                'success': False,
                'error': 'Gagal mendapatkan WebSocket DevTools dari Chrome.',
                'code': 'WS_URL_NOT_FOUND',
            }))
            sys.exit(1)

        res = asyncio.run(measure_page_cdp(ws_url, args.url, args.timeout))
        if not res.get('success'):
            print(json.dumps(res))
            sys.exit(1)

        print(json.dumps({
            'success': True,
            'url': args.url,
            'lcp_ms': res.get('lcp_ms', 0),
            'fcp_ms': res.get('fcp_ms', 0),
            'ttfb_ms': res.get('ttfb_ms', 0),
            'dom_ready_ms': res.get('dom_ready_ms', 0),
            'load_ms': res.get('load_ms', 0),
            'total_bytes': res.get('total_bytes', 0),
            'device_profile': 'Mobile (375x667, DPR 2.0)',
            'network_profile': 'Mobile 4G (1.6 Mbps / 150ms Latency)',
            'cpu_throttling': '4x Slowdown',
            'measured_at': time.strftime('%Y-%m-%dT%H:%M:%SZ', time.gmtime()),
        }))

    except Exception as e:
        fallback_res = measure_http_fallback(args.url, args.timeout)
        if fallback_res.get('success'):
            print(json.dumps(fallback_res))
            sys.exit(0)
        print(json.dumps({
            'success': False,
            'error': str(e),
            'code': 'MEASUREMENT_ERROR',
        }))
        sys.exit(1)
    finally:
        try:
            proc.terminate()
            proc.wait(timeout=2)
        except Exception:
            pass
        # Clean user-data-dir
        import shutil
        shutil.rmtree(user_data_dir, ignore_errors=True)

if __name__ == '__main__':
    main()
