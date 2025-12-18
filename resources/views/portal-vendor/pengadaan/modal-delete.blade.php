<div class="modal fade" id="confirmDeleteFileModal" tabindex="-1" aria-labelledby="confirmDeleteFileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4">

            {{-- Header --}}
            <div class="modal-header border-0 pb-0">
                <div class="d-flex align-items-center">
                    <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center me-2"
                        style="width:38px; height:38px;">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    </div>
                    <h5 class="modal-title fw-semibold text-danger" id="confirmDeleteFileModalLabel">
                        Konfirmasi Penghapusan
                    </h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            {{-- Form hapus (via AJAX) --}}
            <form id="deleteFileForm" method="POST" action="#">
                @csrf
                @method('DELETE')

                {{-- Body --}}
                <div class="modal-body pt-3 pb-0">
                    <p class="mb-2">
                        Apakah Anda yakin ingin menghapus file
                        <strong class="delete-target text-danger"></strong>?
                    </p>
                </div>

                {{-- Footer --}}
                <div class="modal-footer border-0 pt-0 justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-danger px-4 d-inline-flex align-items-center" id="btnDeleteFile">
                        <i class="bi bi-trash me-1"></i>
                        <span>Hapus</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const deleteModal  = document.getElementById("confirmDeleteFileModal");
    const deleteForm   = document.getElementById("deleteFileForm");
    const deleteBtn    = document.getElementById("btnDeleteFile");
    const deleteTarget = deleteModal.querySelector(".delete-target");
    let currentModal   = null;

    function getModalInstance() {
        if (!currentModal) {
            currentModal = new bootstrap.Modal(deleteModal);
        }
        return currentModal;
    }

    // === Klik tombol Hapus di tabel ===
    document.querySelectorAll(".btn-delete-file").forEach((btn) => {
        btn.addEventListener("click", function (e) {
            e.preventDefault();

            const fileName = this.dataset.fileName || this.getAttribute("data-file-name") || "";
            const action   = this.dataset.action   || this.getAttribute("data-action");
            const rowId    = this.dataset.rowId    || this.getAttribute("data-row-id");

            // simpan ke form
            deleteForm.action       = action;
            deleteForm.dataset.rowId = rowId;
            deleteTarget.textContent = fileName;

            getModalInstance().show();
        });
    });

    // === Submit form via AJAX ===
    deleteForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const actionUrl = deleteForm.action;
        const rowId     = deleteForm.dataset.rowId;
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");

        const originalHtml = deleteBtn.innerHTML;
        deleteBtn.disabled = true;
        deleteBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            Menghapus...
        `;

        fetch(actionUrl, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json",
                "Content-Type": "application/json",
            },
            body: JSON.stringify({ _method: "DELETE" }),
        })
        .then(async (response) => {
            let data = {};
            try {
                data = await response.json();
            } catch (_) {
                data = {};
            }

            if (!response.ok || data.status === false) {
                throw data;
            }

            // ==== SUKSES ====
            // hapus row di tabel
            if (rowId) {
                const row = document.getElementById(rowId);
                if (row) row.remove();
            }

            // tutup modal
            getModalInstance().hide();

            // toast cantik
            if (typeof showGlobalToast === "function") {
                showGlobalToast(data.message || "Dokumen berhasil dihapus.", "success");
            }

        })
        .catch((error) => {
            console.error(error);

            const msg =
                error?.message ||
                error?.errors?.[0] ||
                "Terjadi kesalahan saat menghapus dokumen. Silakan coba lagi.";

            if (typeof showGlobalToast === "function") {
                showGlobalToast(msg, "danger");
            } else {
                alert(msg);
            }
        })
        .finally(() => {
            deleteBtn.disabled = false;
            deleteBtn.innerHTML = originalHtml;
        });
    });
});
</script>
@endpush
