<div class="modal fade" id="modalUpdateStatus" tabindex="-1" aria-labelledby="modalUpdateStatusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"><!-- dibuat lg agar ruang cukup -->
        <div class="modal-content border-0 shadow-sm">
            <div class="modal-header">
                <h5 class="modal-title fw-semibold" id="modalUpdateStatusLabel">
                    <i class="bi bi-check-square me-1"></i> Form Update Status
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Action URL akan diisi oleh JavaScript --}}
            <form id="formUpdateStatus" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="row">
                        {{-- 1. Select Status --}}
                        <div class="col-md-12 mb-3">
                            <label for="update_status" class="form-label">Status Pengadaan</label>
                            {{-- Field ini akan diisi val() oleh JS --}}
                            <select name="status" id="update_status" class="form-select" required>
                                <option value="0">Dibuat</option>
                                <option value="1">Diajukan</option>
                                <option value="2">Revisi</option>
                                <option value="3">Disetujui</option>
                                <option value="4">BAST-0</option>
                                <option value="5">BAST</option>
                                <option value="6">Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        {{-- File BAST (opsional, tetap ada sesuai kebutuhanmu) --}}
                        <div class="col-md-12 mb-3 mt-1">
                            <label for="update_file_bast" class="form-label">Upload File BAST (Opsional)</label>
                            <input type="file" name="file_bast" id="update_file_bast" class="form-control">
                            <div class="form-text">Kosongkan jika tidak ingin mengubah file.</div>
                            <div class="mt-2" id="updateCurrentFileWrap" style="display:none;">
                                File saat ini: <a href="#" id="updateCurrentFileLink" target="_blank">Lihat
                                    File</a>
                            </div>
                        </div>
                    </div>

                    <!-- ================== JADWAL (muncul saat status=3) ================== -->
                    <div id="update_jadwal_wrap" class="d-none border-top mt-3 pt-3">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="fw-semibold text-primary mb-0">Jadwal Pengadaan</h5>
                            <button type="button" id="btnAddJadwalRowUpdate" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> Tambah Kegiatan
                            </button>
                        </div>

                        <div id="jadwalListUpdate" class="vstack gap-2">
                            <!-- Template baris awal -->
                            <div class="card border-200 shadow-sm">
                                <div class="card-body">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-1">
                                            <label class="form-label">No<span class="text-danger">*</span></label>
                                            <input type="number" min="1" class="form-control jadwal-urutan"
                                                name="jadwal[0][urutan]" placeholder="1">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Kegiatan<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control jadwal-kegiatan"
                                                name="jadwal[0][kegiatan]" placeholder="Contoh: Pendaftaran Vendor">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Mulai<span class="text-danger">*</span></label>
                                            <input type="date" class="form-control jadwal-start"
                                                name="jadwal[0][timestamp_start]">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Selesai</label>
                                            <input type="date" class="form-control jadwal-end"
                                                name="jadwal[0][timestamp_end]">
                                            <div class="invalid-feedback"></div>
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-light border removeJadwalRowUpdate"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /Template baris awal -->
                        </div>

                        <input type="hidden" name="with_schedule" id="with_schedule_update" value="0">
                    </div>
                    <!-- ================== /JADWAL ================== -->
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function() {
        const modal = document.getElementById('modalUpdateStatus');
        const form = document.getElementById('formUpdateStatus');
        const statusEl = document.getElementById('update_status');
        const fileInput = document.getElementById('update_file_bast');
        const fileWrap = document.getElementById('updateCurrentFileWrap');
        const fileLink = document.getElementById('updateCurrentFileLink');

        const wrap = document.getElementById('update_jadwal_wrap');
        const list = document.getElementById('jadwalListUpdate');
        const btnAdd = document.getElementById('btnAddJadwalRowUpdate');
        const withSched = document.getElementById('with_schedule_update');

        let rowIndex = 0; // [FIX 1] Ubah ke 0 agar lebih konsisten
        let _currentJadwal = [];

        // ========== Helpers ==========
        function escapeHtml(str) {
            if (str === undefined || str === null) return '';
            return String(str)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // "YYYY-MM-DD HH:MM(:SS)" | "YYYY-MM-DDTHH:MM(:SS)" -> "YYYY-MM-DDTHH:MM:SS" (untuk input datetime-local)
        function toInputDateTime(dbStr) {
            if (!dbStr) return '';
            let s = String(dbStr).trim().replace(' ', 'T');
            // tambah detik kalau belum ada
            if (/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test(s)) s += ':00';
            // buang milidetik/zone
            s = s.replace(/\.\d+Z?$/, '').replace(/Z$/, '');
            return s;
        }

        function toInputDate(dbStr) {
            if (!dbStr) return '';
            return String(dbStr).substring(0, 10); // Ambil "YYYY-MM-DD"
        }

        function setRequiredInside(container, required) {
            const reqInputs = container.querySelectorAll('.jadwal-kegiatan, .jadwal-urutan, .jadwal-start');
            reqInputs.forEach(inp => required ? inp.setAttribute('required', 'required') : inp.removeAttribute(
                'required'));
        }

        function buildRow(idx, data = {}) {
            const card = document.createElement('div');
            card.className = 'card border-200 shadow-sm';

            const jadwalId = data.id || '';

            card.innerHTML = `

            <input type="hidden" name="jadwal[${idx}][id]" value="${jadwalId}">
            
      <div class="card-body">
        <div class="row g-3 align-items-end">
          <div class="col-md-1">
            <label class="form-label">No<span class="text-danger">*</span></label>
            <input type="number" min="1" class="form-control jadwal-urutan"
                   name="jadwal[${idx}][urutan]" placeholder="1"
                   value="${escapeHtml(data.urutan ?? '')}">
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-md-4">
            <label class="form-label">Kegiatan<span class="text-danger">*</span></label>
            <input type="text" class="form-control jadwal-kegiatan"
                   name="jadwal[${idx}][kegiatan]" placeholder="Contoh: Pendaftaran Vendor"
                   value="${escapeHtml(data.kegiatan ?? '')}">
            <div class="invalid-feedback"></div>
          </div>

          <div class="col-md-3">
            <label class="form-label">Mulai<span class="text-danger">*</span></label>
            <input type="date" class="form-control jadwal-start"
                    name="jadwal[${idx}][timestamp_start]"
                    value="${toInputDate(data.timestamp_start ?? '')}">
            <div class="invalid-feedback"></div>
            </div>

            <div class="col-md-3">
                <label class="form-label">Selesai</label>
                        {{-- UBAH JADI SEPERTI INI --}}
                <input type="date" class="form-control jadwal-end"
                    name="jadwal[${idx}][timestamp_end]"
                    value="${toInputDate(data.timestamp_end ?? '')}">
            <div class="invalid-feedback"></div>
            </div>

          <div class="col-md-1 text-end">
            <button type="button" class="btn btn-light border removeJadwalRowUpdate" title="Hapus">
              <i class="bi bi-trash"></i>
            </button>
          </div>
        </div>
      </div>
    `;
            return card;
        }

        // [BARU] Fungsi terpisah untuk mengisi list
        function populateJadwalList() {
            list.innerHTML = ''; // Selalu bersihkan list
            rowIndex = 0; // Selalu reset index

            if (Array.isArray(_currentJadwal) && _currentJadwal.length > 0) {
                // Ada data, loop dan build
                _currentJadwal.forEach(item => {
                    const row = buildRow(rowIndex++, item);
                    list.appendChild(row);
                });
            } else {
                // Tidak ada data, beri 1 baris kosong
                const row = buildRow(rowIndex++);
                list.appendChild(row);
            }
            // Pastikan required diset untuk semua baris
            setRequiredInside(list, true);
        }

        function showScheduleSection(show) {
            if (show) {
                wrap.classList.remove('d-none');
                withSched.value = '1';
                setRequiredInside(wrap, true);
            } else {
                wrap.classList.add('d-none');
                withSched.value = '0';
                setRequiredInside(wrap, false);
            }
        }

        // ========== Events ==========
        // Tambah baris
        btnAdd?.addEventListener('click', () => {
            const row = buildRow(rowIndex++);
            list.appendChild(row);
            setRequiredInside(row, true);
        });

        // Hapus baris (delegation)
        list.addEventListener('click', (e) => {
            const btn = e.target.closest('.removeJadwalRowUpdate');
            if (!btn) return;
            const card = btn.closest('.card');
            if (card && list.children.length > 1) {
                card.remove();
            } else if (card) {
                card.querySelectorAll('input').forEach(i => i.value = '');
            }
        });

        // Toggle tampilan jadwal saat status berubah
        statusEl?.addEventListener('change', () => {
            const currentStatus = String(statusEl.value);
            const show = ['3', '4', '5'].includes(currentStatus);
            showScheduleSection(show);

            if (show) {
                populateJadwalList(); // Panggil fungsi populate
            } else {
                list.innerHTML = ''; // Kosongkan list jika disembunyikan
                rowIndex = 0;
            }
        });

        // === Hydrate saat modal dibuka dari tombol ===
        modal?.addEventListener('show.bs.modal', function(ev) {
            const trigger = ev.relatedTarget; // tombol yang men-trigger modal
            if (!trigger) return;

            // 1) Form action
            const action = trigger.getAttribute('data-action') || '#';
            form.setAttribute('action', action);

            // 2) Status
            const statusVal = trigger.getAttribute('data-current-status') ?? '';
            if (statusVal !== '') {
                statusEl.value = String(statusVal);
            }

            // 3) File BAST lama (opsional)
            const fileUrl = trigger.getAttribute('data-file-bast') || '';
            if (fileUrl) {
                fileWrap.style.display = '';
                fileLink.setAttribute('href', fileUrl);
            } else {
                fileWrap.style.display = 'none';
                fileLink.setAttribute('href', '#');
            }

            // 4) Jadwal (JSON di data-jadwal)
            _currentJadwal = []; // Selalu reset penyimpan
            const raw = trigger.getAttribute('data-jadwal');
            if (raw) {
                try {
                    _currentJadwal = JSON.parse(raw); // Simpan ke penyimpan
                } catch (_) {
                    /* biarkan _currentJadwal = [] */
                }
            }

            // Tampilkan/sembyikan section jadwal sesuai status
            const currentStatus = String(statusEl.value);
            const show = ['3', '4', '5'].includes(currentStatus);
            showScheduleSection(show);

            // Populate list HANYA JIKA statusnya sudah 'Disetujui'
            if (show) {
                populateJadwalList();
            } else {
                // Jika belum, pastikan list kosong
                list.innerHTML = '';
                rowIndex = 0;
            }
        });

        // Saat submit: jika jadwal tidak ditampilkan, nonaktifkan input jadwal
        form?.addEventListener('submit', function() {
            if (withSched.value !== '1') {
                list.querySelectorAll('input').forEach(i => i.disabled = true);
            }
        });
    })();
</script>
