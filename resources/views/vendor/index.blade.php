@extends('layouts.app')
@section('page_title', 'Data Vendor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-secondary">Master Data</a></li>
    <li class="breadcrumb-item active text-black" aria-current="page">Daftar Vendor</li>
@endsection

@section('content')
    @include('partials._toasts')

    <div class="container py-4 bg-white border border-200 rounded-3 shadow-sm mt-3">
        {{-- Header + Aksi --}}
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3 px-2">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCreateVendor">
                <i class="bi bi-plus-circle me-1"></i> Tambah Vendor
            </button>
            <div class="flex-grow-1" style="max-width:520px">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search text-secondary"></i></span>
                    <input id="globalSearchVendor" type="text" class="form-control border-0 bg-light"
                        placeholder="Cari Vendor..." autocomplete="off">
                </div>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive" id="tableWrapVendor">
            <table id="vendorTable" class="table table-hover align-middle mb-0 px-2" style="width:100%">
                <thead class="text-secondary text-uppercase">
                    <tr>
                        <th style="width:5%">No</th>
                        <th>Nama Vendor</th>
                        <th>Telepon</th> {{-- Kolom Baru --}}
                        <th>Alamat</th>
                        <th>PIC</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        {{-- Empty State (Logic diatur oleh JS) --}}
        <div id="emptyStateVendor" class="text-center py-5 d-none">
            <div class="mb-2"><i class="bi bi-building-slash" style="font-size:42px; opacity:.3;"></i></div>
            <h6 class="fw-semibold mb-1">Belum ada data vendor</h6>
        </div>
    </div>

    @include('vendor.modal-create', ['vendorUsers' => $vendorUsers])
    @include('vendor.modal-edit')
    @include('vendor.modal-delete')
@endsection

@push('styles')
    {{-- Style CSS Anda tetap sama seperti file sebelumnya --}}
    <style>
        .dataTables_wrapper .dataTables_info {
            padding-top: 0 !important;
            margin: 0 !important;
        }

        .dataTables_length label {
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .dataTables_wrapper .dataTables_paginate {
            padding-top: .25rem;
        }

        table.dataTable>thead>tr>th {
            border-bottom: 0;
            background: #f8fafc;
        }

        #vendorTable tbody tr:hover {
            background-color: #fafcff;
        }

        div.dataTables_processing {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // 1. DATATABLE (Tetap sama)
            const table = $('#vendorTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('master.vendors.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'nama',
                        name: 'nama'
                    },
                    {
                        data: 'no_telepon',
                        name: 'no_telepon'
                    },
                    {
                        data: 'alamat',
                        name: 'alamat'
                    },
                    {
                        data: 'pic',
                        name: 'pic'
                    },
                    {
                        data: 'status_blacklist',
                        name: 'status_blacklist',
                        className: 'text-center',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                ],
                order: [
                    [1, 'asc']
                ],
                language: {
                    emptyTable: "Tidak ada data vendor."
                },
                dom: "<'position-relative'rt><'dt-footer d-flex flex-column flex-md-row align-items-center justify-content-between mt-4 gap-3'<'dt-left d-flex align-items-center gap-3'l i><'dt-right'p>>",
            });

            // 2. GLOBAL SEARCH (Tetap sama)
            const searchInput = document.getElementById('globalSearchVendor');
            if (searchInput) {
                let t;
                searchInput.addEventListener('input', e => {
                    clearTimeout(t);
                    t = setTimeout(() => table.search(e.target.value).draw(), 250);
                });
            }

            // 3. EDIT MODAL LOGIC (UPDATED)
            $(document).on('click', '.btn-edit', function(e) {
                e.preventDefault();
                const modal = new bootstrap.Modal(document.getElementById('modalEditVendor'));
                const form = document.getElementById('formEditVendor');
                const url = $(this).data('url');
                const updateUrl = $(this).data('update-url');

                fetch(url)
                    .then(response => response.json())
                    .then(data => {
                        if (data.vendor) {
                            form.action = updateUrl;

                            // Isi field data lama
                            $('#edit_nama').val(data.vendor.nama);
                            $('#edit_alamat').val(data.vendor.alamat);
                            $('#edit_pic').val(data.vendor.pic);
                            $('#edit_jabatan_pic').val(data.vendor.jabatan_pic);
                            $('#edit_no_telepon').val(data.vendor.no_telepon);
                            $('#edit_email').val(data.vendor.email);
                            $('#edit_jenis_jasa').val(data.vendor.jenis_jasa);
                            $('#edit_mou').val(data.vendor.mou);

                            // Populate Dropdown User
                            const userSelect = $('#edit_user_id');
                            userSelect.empty();
                            userSelect.append(
                                '<option value="">-- Tidak Ada Akun / Input Manual --</option>');

                            data.vendorUsers.forEach(user => {
                                const isSelected = user.id === data.vendor.user_id;
                                const identitas = user.identitas || '-';
                                const userEmail = user.email || ''; // Pastikan email ada

                                // 🔥 PERUBAHAN PENTING 1: Tambahkan data-name dan data-email ke option
                                userSelect.append(
                                    `<option value="${user.id}" 
                                    data-name="${user.name}" 
                                    data-email="${userEmail}"
                                    ${isSelected ? 'selected' : ''}>
                                    ${user.name} | ${user.username} | ${identitas}
                                </option>`
                                );
                            });

                            // Trigger show modal
                            modal.show();
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Gagal memuat data edit.');
                    });
            });

            // 🔥 PERUBAHAN PENTING 2: Logic Auto-Fill saat Dropdown Edit Berubah
            $('#edit_user_id').on('change', function() {
                // Ambil option yang sedang dipilih
                const selectedOption = $(this).find(':selected');
                const namaUser = selectedOption.data('name');
                const emailUser = selectedOption.data('email');

                // Jika user dipilih (bukan opsi kosong), timpa field PIC dan Email
                if (namaUser) {
                    $('#edit_pic').val(namaUser);
                }
                if (emailUser) {
                    $('#edit_email').val(emailUser);
                }
            });

            // 4. AJAX SUBMIT FORMS (Tetap sama)
            function handleAjaxSubmit(formSelector, modalSelector, method) {
                $(formSelector).on('submit', function(e) {
                    e.preventDefault();
                    const form = $(this);
                    const btn = form.find('button[type="submit"]');
                    const url = method === 'POST' ? "{{ route('master.vendors.store') }}" : form.attr(
                        'action');

                    btn.prop('disabled', true).text('Menyimpan...');

                    $.ajax({
                        url: url,
                        method: method,
                        data: form.serialize(),
                        success: function(response) {
                            $(modalSelector).modal('hide');
                            table.ajax.reload();
                            if (typeof showGlobalToast === 'function') showGlobalToast(response
                                .success, 'success');
                            else alert(response.success);
                        },
                        error: function(xhr) {
                            let errorHtml = '<ul class="mb-0">';
                            if (xhr.responseJSON && xhr.responseJSON.messages) {
                                $.each(xhr.responseJSON.messages, function(key, val) {
                                    errorHtml += `<li>${val[0]}</li>`;
                                    // Tambahkan class is-invalid ke input yang error
                                    $(`${formSelector} #create_${key}, ${formSelector} #edit_${key}`)
                                        .addClass('is-invalid');
                                });
                            } else {
                                errorHtml += '<li>Terjadi kesalahan server.</li>';
                            }
                            errorHtml += '</ul>';
                            $(`${modalSelector} .error-box`).removeClass('d-none').html(
                                errorHtml);
                        },
                        complete: function() {
                            btn.prop('disabled', false).text(method === 'POST' ? 'Simpan' :
                                'Update');
                        }
                    });
                });
            }

            handleAjaxSubmit('#formCreateVendor', '#modalCreateVendor', 'POST');
            handleAjaxSubmit('#formEditVendor', '#modalEditVendor', 'PUT');

            $('#modalCreateVendor, #modalEditVendor').on('hidden.bs.modal', function() {
                $(this).find('form')[0].reset();
                $(this).find('.is-invalid').removeClass('is-invalid');
                $(this).find('.error-box').addClass('d-none').html('');
                $('#edit_user_id').empty();
            });

            // Logic Delete (Tetap sama)
            $('#confirmDeleteModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                $(this).find('#deleteForm').attr('action', button.data('url'));
                $(this).find('.delete-target').html(`<strong>${button.data('name')}</strong>`);
            });
            $('#deleteForm').on('submit', function(e) {
                e.preventDefault();
                const form = $(this);
                $.ajax({
                    url: form.attr('action'),
                    method: 'DELETE',
                    data: form.serialize(),
                    success: function(res) {
                        $('#confirmDeleteModal').modal('hide');
                        table.draw(false);
                        if (typeof showGlobalToast === 'function') showGlobalToast(res.success,
                            'success');
                    },
                    error: function(err) {
                        alert('Gagal hapus');
                    }
                });
            });
        });
    </script>
@endpush
