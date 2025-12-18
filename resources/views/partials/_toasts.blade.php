{{-- Toast container (kanan atas) --}}
<div id="toastContainer" class="position-fixed top-0 end-0 p-3" style="z-index:1080;">
    {{-- Success Toast (flash session) --}}
    @if (session('success'))
        <div class="toast border-0 shadow-lg fade align-items-center animate-toast" role="alert" aria-live="assertive"
            aria-atomic="true"
            style="background:#f0fdf4;color:#166534;border-left:5px solid #22c55e;border-radius:14px;min-width:320px;">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-start gap-3">
                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                        style="width:36px;height:36px;">
                        <i class="bi bi-check-lg fs-5 text-success"></i>
                    </div>
                    <div>
                        <strong class="d-block mb-1">Berhasil!</strong>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    @endif

    {{-- Error Toast (flash session) --}}
    @if (session('error'))
        <div class="toast border-0 shadow-lg fade align-items-center animate-toast" role="alert" aria-live="assertive"
            aria-atomic="true"
            style="background:#fef2f2;color:#991b1b;border-left:5px solid #ef4444;border-radius:14px;min-width:320px;">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-start gap-3">
                    <div class="bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center"
                        style="width:36px;height:36px;">
                        <i class="bi bi-x-lg fs-5 text-danger"></i>
                    </div>
                    <div>
                        <strong class="d-block mb-1">Gagal!</strong>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    @endif
</div>

{{-- Animasi Toast --}}
<style>
    .animate-toast {
        animation: slideInRight .5s ease, fadeOut .5s ease 5s forwards
    }

    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100%)
        }

        to {
            opacity: 1;
            transform: none
        }
    }

    @keyframes fadeOut {
        to {
            opacity: 0;
            transform: translateX(100%)
        }
    }
</style>

{{-- Script: auto-show flash + helper dinamis --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1) Tampilkan semua toast yang sudah dirender (flash session)
        document.querySelectorAll('#toastContainer .toast').forEach(function(t) {
            new bootstrap.Toast(t, {
                delay: 5000,
                autohide: true
            }).show();
        });

        /*
          2) Helper dinamis global
             window.showGlobalToast(bodyText, type = 'success', delay = 2500, title = '')

             - bodyText : isi pesan dari controller / AJAX
             - type     : 'success' | 'danger' | 'warning' | 'info'
             - delay    : waktu tampil
             - title    : opsional; kalau kosong akan pakai judul default per tipe
        */
        window.showGlobalToast = function(bodyText, type = 'success', delay = 2500, title = '') {
            const container = document.getElementById('toastContainer');
            if (!container) return;

            // palet sesuai versi awal kamu + tambahan defaultTitle
            const palette = {
                success: {
                    bg: '#f0fdf4',
                    fg: '#166534',
                    border: '#22c55e',
                    icon: 'bi-check-lg',
                    circleBg: 'rgba(34,197,94,.12)',
                    defaultTitle: 'Berhasil!'
                },
                danger: {
                    bg: '#fef2f2',
                    fg: '#991b1b',
                    border: '#ef4444',
                    icon: 'bi-x-lg',
                    circleBg: 'rgba(239,68,68,.12)',
                    defaultTitle: 'Gagal!'
                },
                warning: {
                    bg: '#fff7ed',
                    fg: '#9a3412',
                    border: '#fb923c',
                    icon: 'bi-exclamation-triangle',
                    circleBg: 'rgba(251,146,60,.12)',
                    defaultTitle: 'Peringatan'
                },
                info: {
                    bg: '#eff6ff',
                    fg: '#1e40af',
                    border: '#60a5fa',
                    icon: 'bi-info-lg',
                    circleBg: 'rgba(96,165,250,.12)',
                    defaultTitle: 'Informasi'
                }
            };

            const p = palette[type] || palette.success;
            const finalTitle = (title && title.trim() !== '') ? title : p.defaultTitle;
            const finalBody = bodyText || '';

            // elemen toast baru
            const el = document.createElement('div');
            el.className = 'toast border-0 shadow-lg fade align-items-center';
            el.setAttribute('role', 'alert');
            el.setAttribute('aria-live', 'assertive');
            el.setAttribute('aria-atomic', 'true');
            el.style.cssText = `
      background:${p.bg};
      color:${p.fg};
      border-left:5px solid ${p.border};
      border-radius:14px;
      min-width:320px;
    `;

            el.innerHTML = `
      <div class="d-flex">
        <div class="toast-body d-flex align-items-start gap-3">
          <div class="rounded-circle d-flex align-items-center justify-content-center"
               style="width:36px;height:36px;background:${p.circleBg};">
            <i class="bi ${p.icon} fs-5" style="color:${p.fg};"></i>
          </div>
          <div>
            <strong class="d-block mb-1">${finalTitle}</strong>
            <span>${finalBody}</span>
          </div>
        </div>
        <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    `;

            container.appendChild(el);

            const t = new bootstrap.Toast(el, {
                delay: delay,
                autohide: true
            });
            t.show();

            // bersihkan dari DOM setelah hilang
            el.addEventListener('hidden.bs.toast', function() {
                el.remove();
            });
        };
    });
</script>
