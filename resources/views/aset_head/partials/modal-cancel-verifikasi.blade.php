<!-- Modal Konfirmasi Pembatalan Verifikasi -->
<div class="modal fade" id="modalCancelVerifikasi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content border-0 shadow-lg rounded-4">

      <div class="modal-header border-0 pb-0">
        <div class="d-flex align-items-center">
          <div class="bg-warning-subtle text-warning rounded-circle d-flex align-items-center justify-content-center me-2"
               style="width:44px;height:44px;">
            <i class="bi bi-exclamation-triangle-fill fs-4"></i>
          </div>
          <h5 class="modal-title fw-semibold text-warning">Konfirmasi Pembatalan Verifikasi</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>

      {{-- FORM DI DALAM MODAL --}}
      <form id="formCancelVerifikasiModal" method="POST">
        @csrf
        {{-- Tidak pakai @method di sini; kita spoof via JS agar fleksibel --}}

        <div class="modal-body pt-4">
          <div class="alert alert-warning small py-2 px-3 mb-0 border-0 rounded-3">
            <i class="bi bi-info-circle me-1"></i>
            Setelah dibatalkan, aset akan kembali ke status <strong>Revisi</strong>.
          </div>

          <p class="fs-6 mt-4 text-dark">
            Apakah Anda yakin ingin <strong class="text-warning">membatalkan persetujuan</strong>
            untuk aset <strong id="cancelAsetNama" class="text-warning">-</strong>?
          </p>
        </div>

        <div class="modal-footer border-0 justify-content-end gap-2 pb-4">
          <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning px-4 text-white">Ya, Batalkan</button>
        </div>
      </form>

    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
  const modalEl = document.getElementById('modalCancelVerifikasi');
  const confirmBtn = document.getElementById('btnConfirmCancel');
  let cancelUrl = null;
  let asetNama = null;

  // Ketika modal dibuka
  modalEl.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    cancelUrl = button?.closest('form')?.getAttribute('action'); // ambil URL dari form dropdown
    asetNama = button?.getAttribute('data-nama') || '-';
    document.getElementById('cancelAsetNama').textContent = asetNama;
  });

  // Ketika klik "Ya, Batalkan"
  confirmBtn.addEventListener('click', function () {
    if (!cancelUrl) {
      console.warn('URL cancel tidak ditemukan.');
      return;
    }

    // Spinner di tombol
    const oldHtml = confirmBtn.innerHTML;
    confirmBtn.disabled = true;
    confirmBtn.innerHTML = `
      <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
      Membatalkan...
    `;

    $.ajax({
      url: cancelUrl,
      method: 'POST', // sesuai permintaanmu, POST murni
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json'
      },
      success: function (resp) {
        const modal = bootstrap.Modal.getInstance(modalEl);
        modal.hide();

        // reload DataTable
        if (window.asetHeadDt) window.asetHeadDt.ajax.reload(null, false);

        window.showGlobalToast(
          resp?.message || resp?.success || 'Verifikasi berhasil dibatalkan.',
          'success',
          3000,
          'Berhasil!'
        );
      },
      error: function (xhr) {
        let msg = 'Gagal membatalkan verifikasi.';
        if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;
        window.showGlobalToast(msg, 'danger', 3500, 'Gagal!');
        console.error('Cancel verifikasi error:', xhr.responseText);
      },
      complete: function () {
        confirmBtn.disabled = false;
        confirmBtn.innerHTML = oldHtml;
      }
    });
  });
});
</script>
@endpush
