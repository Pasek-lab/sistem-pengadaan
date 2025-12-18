{{-- Modal untuk edit data user --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">

      {{-- Form edit user (method PUT ke server) --}}
      <form id="editForm" method="POST" action="#">
        @csrf
        @method('PUT')
        <input type="hidden" name="form_type" value="edit">

        {{-- Header modal --}}
        <div class="modal-header">
          <h5 class="modal-title">Edit User</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        {{-- Body modal --}}
        <div class="modal-body">
          <div class="row g-3">
            {{-- Input Nama --}}
            <div class="col-md-6">
              <label class="form-label">Nama</label>
              <input id="editName" name="name" type="text" class="form-control" required>
            </div>

            {{-- Input Username --}}
            <div class="col-md-6">
              <label class="form-label">Username</label>
              <input id="editUsername" name="username" type="text" class="form-control" required>
            </div>

            {{-- Input Email --}}
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input id="editEmail" name="email" type="email" class="form-control" required>
            </div>

            {{-- Input Password (opsional, bisa kosong) --}}
            <div class="col-md-6">
              <label class="form-label">Password (opsional)</label>
              <div class="input-group">
                <input name="password" type="password" class="form-control" id="passwordInput"
                  minlength="8" placeholder="Kosongkan jika tidak diubah">
                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                  <i class="bi bi-eye-slash"></i>
                </button>
              </div>
            </div>


            {{-- Select Kategori --}}
            <div class="col-md-6">
              <label class="form-label">Kategori</label>
              <select id="editCategory" name="category" class="form-select">
                <option value="">— Pilih —</option>
                @foreach ($categories as $c)
                <option value="{{ $c }}">{{ ucfirst($c) }}</option>
                @endforeach
              </select>
            </div>

            {{-- Input Identitas --}}
            <div class="col-md-6">
              <label class="form-label">Identitas</label>
              <input id="editIdentitas" name="identitas" type="text" class="form-control">
            </div>

            {{-- Select Status aktif/nonaktif --}}
            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select id="editStatus" name="status" class="form-select" required>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
              </select>
            </div>
          </div>

          {{-- Checkbox roles global --}}
          <label class="form-label mb-2 mt-3">Roles (Global)</label>
          <div class="row g-2">
            @foreach ($roles as $r)
            <div class="col-sm-6 col-md-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="e-role-{{ $r->id }}" name="roles[]" value="{{ $r->name }}">
                <label class="form-check-label" for="e-role-{{ $r->id }}">{{ $r->name }}</label>
              </div>
            </div>
            @endforeach
          </div>
        </div>

        {{-- Footer modal --}}
        <div class="modal-footer">
          <button class="btn btn-light" data-bs-dismiss="modal" type="button">Batal</button>
          <button class="btn btn-primary" type="submit">Update</button>
        </div>
      </form>

    </div>
  </div>
</div>