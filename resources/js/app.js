import $ from 'jquery';
window.$ = window.jQuery = $;

$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // ========================================
    // Halaman Data Mahasiswa
    // ========================================
    if ($('#student-list').length) {
        const $list = $('#student-list');
        const $rows = $('#student-rows');
        const indexUrl = $list.data('url');
        const storeUrl = $list.data('store-url');
        const updateUrlTemplate = $list.data('update-url');
        const deleteUrlTemplate = $list.data('delete-url');

        const $modal = $('#student-modal');
        const $confirmModal = $('#confirm-modal');
        const $form = $('#student-form');

        let currentParams = Object.fromEntries(new URLSearchParams(window.location.search));
        const shouldOpenCreate = currentParams.action === 'create';
        delete currentParams.action;
        let searchTimer = null;
        let pageTimer = null;
        let daftar = {};
        let deleteId = null;
        let lastPage = 1;

        function showAlert(message, type = 'success') {
            const styles = {
                success: 'bg-emerald-50 text-emerald-700',
                error: 'bg-rose-50 text-rose-700',
            };

            $('#alert-container').html(
                $('<div class="px-4 py-3 rounded-xl mb-4 flex justify-between items-start gap-3">')
                    .addClass(styles[type])
                    .append($('<div class="flex-1">').text(message))
                    .append(
                        $('<button type="button" class="font-bold px-1 hover:opacity-70 shrink-0">&times;</button>')
                            .on('click', function () { $(this).parent().remove(); })
                    )
            );
        }

        function renderRows(students, meta) {
            $rows.empty();
            daftar = {};

            if (students.length === 0) {
                $rows.append('<tr><td colspan="6" class="px-4 py-4 text-center text-slate-500">Belum ada data mahasiswa.</td></tr>');
                return;
            }

            $.each(students, function (index, student) {
                daftar[student.id] = student;
                const nomor = (meta.current_page - 1) * meta.per_page + index + 1;

                const $tr = $('<tr class="border-b border-slate-100 hover:bg-slate-50">');
                $tr.append($('<td class="px-4 py-2">').text(nomor));
                $tr.append($('<td class="px-4 py-2">').text(student.npm));
                $tr.append($('<td class="px-4 py-2">').text(student.nama));
                $tr.append($('<td class="px-4 py-2">').text(student.jurusan));
                $tr.append($('<td class="px-4 py-2">').text(student.angkatan));

                const $aksi = $('<td class="px-4 py-2"><div class="flex gap-2 justify-center"></div></td>');
                $aksi.find('div')
                    .append($('<button type="button" class="btn-edit px-3 py-1 rounded-lg bg-teal-50 text-teal-600 hover:bg-teal-100 text-sm">Edit</button>').data('id', student.id))
                    .append($('<button type="button" class="btn-hapus px-3 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-sm">Hapus</button>').data('id', student.id));

                $tr.append($aksi);
                $rows.append($tr);
            });
        }

        function renderPaginationInfo(meta) {
            const from = meta.total === 0 ? 0 : (meta.current_page - 1) * meta.per_page + 1;
            const to = Math.min(meta.current_page * meta.per_page, meta.total);

            $('#pagination-info').text(`Menampilkan ${from} sampai ${to} dari ${meta.total} data`);

            $('#page-input').attr('max', meta.last_page).val(meta.current_page);
            $('#page-total').text(meta.last_page);

            $('#page-prev').prop('disabled', meta.current_page <= 1);
            $('#page-next').prop('disabled', meta.current_page >= meta.last_page);
        }

        function updateSortIcons(sort, direction) {
            $('.sort-th').each(function () {
                const col = $(this).data('column');
                $(this).find('.sort-icon').text(col === sort ? (direction === 'asc' ? '↑' : '↓') : '');
            });
        }

        function loadList(params) {
            currentParams = params;

            $.get(indexUrl, params, function (res) {
                renderRows(res.data, res);
                renderPaginationInfo(res);
                updateSortIcons(res.sort, res.direction);
                $('#search-reset').toggleClass('hidden', !res.search);

                lastPage = res.last_page;
            });
        }

        function goToPage(page) {
            page = Math.max(1, Math.min(page, lastPage));
            loadList($.extend({}, currentParams, { page: page }));
        }

        function openModal(title) {
            $('#student-modal-title').text(title);
            $('.field-error').addClass('hidden').text('');
            $('#student-form input, #student-form select').removeClass('border-rose-400 focus:ring-rose-400');
            $modal.removeClass('hidden');
        }

        function closeModal() {
            $modal.addClass('hidden');
            $form[0].reset();
            $('#student-id').val('');
        }

        // ===== Sorting =====
        $list.on('click', '.sort-th', function () {
            const col = $(this).data('column');
            const params = $.extend({}, currentParams);

            if (params.sort === col && params.direction === 'asc') {
                params.direction = 'desc';
            } else if (params.sort === col && params.direction === 'desc') {
                delete params.sort;
                delete params.direction;
            } else {
                params.sort = col;
                params.direction = 'asc';
            }

            params.page = 1;
            loadList(params);
        });

        // ===== Search =====
        $('#search-form').on('submit', function (e) {
            e.preventDefault();
            loadList($.extend({}, currentParams, { search: $('#search-input').val(), page: 1 }));
        });

        $('#search-input').on('keyup', function () {
            clearTimeout(searchTimer);
            const search = $(this).val();

            searchTimer = setTimeout(function () {
                loadList($.extend({}, currentParams, { search: search, page: 1 }));
            }, 400);
        });

        $('#search-reset').on('click', function () {
            $('#search-input').val('');
            loadList({});
        });

        // ===== Pagination =====
        $('#page-prev').on('click', function () { goToPage((currentParams.page || 1) * 1 - 1); });
        $('#page-next').on('click', function () { goToPage((currentParams.page || 1) * 1 + 1); });

        $('#page-input').on('keyup', function () {
            clearTimeout(pageTimer);
            const val = parseInt($(this).val(), 10);

            pageTimer = setTimeout(function () {
                if (!isNaN(val)) goToPage(val);
            }, 400);
        });

        // ===== Modal Tambah/Edit =====
        $('#btn-tambah').on('click', function () {
            closeModal();
            openModal('Tambah Mahasiswa');
        });

        $(document).on('click', '.btn-edit', function () {
            const s = daftar[$(this).data('id')];

            $('#student-id').val(s.id);
            $('#npm').val(s.npm);
            $('#nama').val(s.nama);
            $('#modal-jurusan').val(s.jurusan);
            $('#angkatan').val(s.angkatan);

            openModal('Edit Mahasiswa');
        });

        $('#student-modal-close, #student-modal-cancel').on('click', closeModal);

        // Klik di luar modal -> tutup
        $modal.on('click', function (e) {
            if (e.target === this) closeModal();
        });

        // ===== Submit form (Tambah / Edit) =====
        $form.on('submit', function (e) {
            e.preventDefault();
            $('.field-error').addClass('hidden').text('');
            $('#student-form input, #student-form select').removeClass('border-rose-400 focus:ring-rose-400');

            const id = $('#student-id').val();

            $.ajax({
                url: id ? updateUrlTemplate.replace(':id', id) : storeUrl,
                type: id ? 'PUT' : 'POST',
                data: $form.serialize(),
                success: function (res) {
                    closeModal();
                    showAlert(res.message);
                    loadList(currentParams);
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function (field, pesan) {
                            $(`[name="${field}"]`).addClass('border-rose-400 focus:ring-rose-400');
                            $(`.field-error[data-field="${field}"]`).text(pesan[0]).removeClass('hidden');
                        });
                    } else {
                        showAlert('Terjadi kesalahan di server.', 'error');
                    }
                }
            });
        });

        // ===== Hapus (modal konfirmasi) =====
        $(document).on('click', '.btn-hapus', function () {
            deleteId = $(this).data('id');
            $confirmModal.removeClass('hidden');
        });

        $('#confirm-cancel').on('click', function () {
            deleteId = null;
            $confirmModal.addClass('hidden');
        });

        // Klik area di luar modal -> tutup
        $confirmModal.on('click', function (e) {
            if (e.target === this) {
                deleteId = null;
                $confirmModal.addClass('hidden');
            }
        });

        $('#confirm-delete').on('click', function () {
            $.ajax({
                url: deleteUrlTemplate.replace(':id', deleteId),
                type: 'DELETE',
                success: function (res) {
                    $confirmModal.addClass('hidden');
                    showAlert(res.message);
                    loadList(currentParams);
                },
                error: function () {
                    showAlert('Gagal menghapus data.', 'error');
                }
            });
        });

        // ===== Load pertama kali =====
        $('#search-input').val(currentParams.search || '');
        loadList(currentParams);

        if (shouldOpenCreate) {
            closeModal();
            openModal('Tambah Mahasiswa');
            history.replaceState(null, '', indexUrl);
        }
    }

    // ========================================
    // Halaman Jenis Surat
    // ========================================
    if ($('#jenis-surat-list').length) {
        const $list = $('#jenis-surat-list');
        const $rows = $('#jenis-surat-rows');
        const indexUrl = $list.data('url');
        const storeUrl = $list.data('store-url');
        const updateUrlTemplate = $list.data('update-url');
        const deleteUrlTemplate = $list.data('delete-url');

        const $modal = $('#jenis-surat-modal');
        const $confirmModal = $('#confirm-modal');
        const $form = $('#jenis-surat-form');

        let currentParams = Object.fromEntries(new URLSearchParams(window.location.search));
        let searchTimer = null;
        let pageTimer = null;
        let daftar = {};
        let deleteId = null;
        let lastPage = 1;

        function showAlert(message, type = 'success') {
            const styles = {
                success: 'bg-emerald-50 text-emerald-700',
                error: 'bg-rose-50 text-rose-700',
            };

            $('#alert-container').html(
                $('<div class="px-4 py-3 rounded-xl mb-4 flex justify-between items-start gap-3">')
                    .addClass(styles[type])
                    .append($('<div class="flex-1">').text(message))
                    .append(
                        $('<button type="button" class="font-bold px-1 hover:opacity-70 shrink-0">&times;</button>')
                            .on('click', function () { $(this).parent().remove(); })
                    )
            );
        }

        function renderRows(items, meta) {
            $rows.empty();
            daftar = {};

            if (items.length === 0) {
                $rows.append('<tr><td colspan="5" class="px-4 py-4 text-center text-slate-500">Belum ada jenis surat.</td></tr>');
                return;
            }

            $.each(items, function (index, item) {
                daftar[item.id] = item;
                const nomor = (meta.current_page - 1) * meta.per_page + index + 1;

                const $tr = $('<tr class="border-b border-slate-100 hover:bg-slate-50">');
                $tr.append($('<td class="px-4 py-2">').text(nomor));
                $tr.append($('<td class="px-4 py-2">').text(item.nama));
                $tr.append($('<td class="px-4 py-2">').text(item.kode));
                $tr.append($('<td class="px-4 py-2 max-w-xs truncate">').text(item.deskripsi || '-'));

                const $aksi = $('<td class="px-4 py-2"><div class="flex gap-2 justify-center"></div></td>');
                $aksi.find('div')
                    .append($('<button type="button" class="btn-edit px-3 py-1 rounded-lg bg-teal-50 text-teal-600 hover:bg-teal-100 text-sm">Edit</button>').data('id', item.id))
                    .append($('<button type="button" class="btn-hapus px-3 py-1 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 text-sm">Hapus</button>').data('id', item.id));

                $tr.append($aksi);
                $rows.append($tr);
            });
        }

        function renderPaginationInfo(meta) {
            const from = meta.total === 0 ? 0 : (meta.current_page - 1) * meta.per_page + 1;
            const to = Math.min(meta.current_page * meta.per_page, meta.total);

            $('#pagination-info').text(`Menampilkan ${from} sampai ${to} dari ${meta.total} data`);
            $('#page-input').attr('max', meta.last_page).val(meta.current_page);
            $('#page-total').text(meta.last_page);
            $('#page-prev').prop('disabled', meta.current_page <= 1);
            $('#page-next').prop('disabled', meta.current_page >= meta.last_page);
        }

        function updateSortIcons(sort, direction) {
            $('.sort-th').each(function () {
                const col = $(this).data('column');
                $(this).find('.sort-icon').text(col === sort ? (direction === 'asc' ? '↑' : '↓') : '');
            });
        }

        function loadList(params) {
            currentParams = params;

            $.get(indexUrl, params, function (res) {
                renderRows(res.data, res);
                renderPaginationInfo(res);
                updateSortIcons(res.sort, res.direction);
                $('#search-reset').toggleClass('hidden', !res.search);
                lastPage = res.last_page;
            });
        }

        function goToPage(page) {
            page = Math.max(1, Math.min(page, lastPage));
            loadList($.extend({}, currentParams, { page: page }));
        }

        function openModal(title) {
            $('#jenis-surat-modal-title').text(title);
            $('.field-error').addClass('hidden').text('');
            $form.find('input, textarea').removeClass('border-rose-400 focus:ring-rose-400');
            $modal.removeClass('hidden');
        }

        function closeModal() {
            $modal.addClass('hidden');
            $form[0].reset();
            $('#jenis-surat-id').val('');
        }

        // ===== Sorting =====
        $list.on('click', '.sort-th', function () {
            const col = $(this).data('column');
            const params = $.extend({}, currentParams);

            if (params.sort === col && params.direction === 'asc') {
                params.direction = 'desc';
            } else if (params.sort === col && params.direction === 'desc') {
                delete params.sort;
                delete params.direction;
            } else {
                params.sort = col;
                params.direction = 'asc';
            }

            params.page = 1;
            loadList(params);
        });

        // ===== Search =====
        $('#search-form').on('submit', function (e) {
            e.preventDefault();
            loadList($.extend({}, currentParams, { search: $('#search-input').val(), page: 1 }));
        });

        $('#search-input').on('keyup', function () {
            clearTimeout(searchTimer);
            const search = $(this).val();
            searchTimer = setTimeout(function () {
                loadList($.extend({}, currentParams, { search: search, page: 1 }));
            }, 400);
        });

        $('#search-reset').on('click', function () {
            $('#search-input').val('');
            loadList({});
        });

        // ===== Pagination =====
        $('#page-prev').on('click', function () { goToPage((currentParams.page || 1) * 1 - 1); });
        $('#page-next').on('click', function () { goToPage((currentParams.page || 1) * 1 + 1); });

        $('#page-input').on('keyup', function () {
            clearTimeout(pageTimer);
            const val = parseInt($(this).val(), 10);
            pageTimer = setTimeout(function () {
                if (!isNaN(val)) goToPage(val);
            }, 400);
        });

        // ===== Modal Tambah/Edit =====
        $('#btn-tambah').on('click', function () {
            closeModal();
            openModal('Tambah Jenis Surat');
        });

        $(document).on('click', '.btn-edit', function () {
            const item = daftar[$(this).data('id')];

            $('#jenis-surat-id').val(item.id);
            $('#nama').val(item.nama);
            $('#kode').val(item.kode);
            $('#deskripsi').val(item.deskripsi);

            openModal('Edit Jenis Surat');
        });

        $('#jenis-surat-modal-close, #jenis-surat-modal-cancel').on('click', closeModal);

        $modal.on('click', function (e) {
            if (e.target === this) closeModal();
        });

        // ===== Submit form (Tambah / Edit) =====
        $form.on('submit', function (e) {
            e.preventDefault();
            $('.field-error').addClass('hidden').text('');
            $form.find('input, textarea').removeClass('border-rose-400 focus:ring-rose-400');

            const id = $('#jenis-surat-id').val();

            $.ajax({
                url: id ? updateUrlTemplate.replace(':id', id) : storeUrl,
                type: id ? 'PUT' : 'POST',
                data: $form.serialize(),
                success: function (res) {
                    closeModal();
                    showAlert(res.message);
                    loadList(currentParams);
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        $.each(xhr.responseJSON.errors, function (field, pesan) {
                            $(`[name="${field}"]`).addClass('border-rose-400 focus:ring-rose-400');
                            $(`.field-error[data-field="${field}"]`).text(pesan[0]).removeClass('hidden');
                        });
                    } else {
                        showAlert('Terjadi kesalahan di server.', 'error');
                    }
                }
            });
        });

        // ===== Hapus (modal konfirmasi) =====
        $(document).on('click', '.btn-hapus', function () {
            deleteId = $(this).data('id');
            $confirmModal.removeClass('hidden');
        });

        $('#confirm-cancel').on('click', function () {
            deleteId = null;
            $confirmModal.addClass('hidden');
        });

        $confirmModal.on('click', function (e) {
            if (e.target === this) {
                deleteId = null;
                $confirmModal.addClass('hidden');
            }
        });

        $('#confirm-delete').on('click', function () {
            $.ajax({
                url: deleteUrlTemplate.replace(':id', deleteId),
                type: 'DELETE',
                success: function (res) {
                    $confirmModal.addClass('hidden');
                    showAlert(res.message);
                    loadList(currentParams);
                },
                error: function () {
                    showAlert('Gagal menghapus data.', 'error');
                }
            });
        });

        // ===== Load pertama kali =====
        $('#search-input').val(currentParams.search || '');
        loadList(currentParams);
    }

    // ========================================
    // Halaman Pengajuan Surat
    // ========================================
    if ($('#pengajuan-list').length) {
        const $list = $('#pengajuan-list');
        const $rows = $('#pengajuan-rows');
        const role = $list.data('role');
        const isAdmin = role === 'admin';

        const indexUrl = $list.data('url');
        const storeUrl = $list.data('store-url');
        const statusUrlTemplate = $list.data('status-url');
        const downloadUrlTemplate = $list.data('download-url');

        const $pengajuanModal = $('#pengajuan-modal');
        const $prosesModal = $('#proses-modal');

        let currentParams = Object.fromEntries(new URLSearchParams(window.location.search));
        const shouldOpenCreate = currentParams.action === 'create';
        delete currentParams.action;
        let searchTimer = null;
        let pageTimer = null;
        let daftar = {};
        let lastPage = 1;

        const statusLabel = {
            diajukan: 'Diajukan',
            disetujui: 'Disetujui',
            ditolak: 'Ditolak',
        };

        const statusBadge = {
            diajukan: 'bg-amber-50 text-amber-700',
            disetujui: 'bg-emerald-50 text-emerald-700',
            ditolak: 'bg-rose-50 text-rose-700',
        };

        function showAlert(message, type = 'success') {
            const styles = {
                success: 'bg-emerald-50 text-emerald-700',
                error: 'bg-rose-50 text-rose-700',
            };

            $('#alert-container').html(
                $('<div class="px-4 py-3 rounded-xl mb-4 flex justify-between items-start gap-3">')
                    .addClass(styles[type])
                    .append($('<div class="flex-1">').text(message))
                    .append(
                        $('<button type="button" class="font-bold px-1 hover:opacity-70 shrink-0">&times;</button>')
                            .on('click', function () { $(this).parent().remove(); })
                    )
            );
        }

        function renderRows(items, meta) {
            $rows.empty();
            daftar = {};

            const colspan = isAdmin ? 6 : 5;

            if (items.length === 0) {
                $rows.append(`<tr><td colspan="${colspan}" class="px-4 py-4 text-center text-slate-500">Belum ada pengajuan.</td></tr>`);
                return;
            }

            $.each(items, function (index, p) {
                daftar[p.id] = p;
                const nomor = (meta.current_page - 1) * meta.per_page + index + 1;

                const $tr = $('<tr class="border-b border-slate-100 hover:bg-slate-50">');
                $tr.append($('<td class="px-4 py-2">').text(nomor));

                if (isAdmin) {
                    $tr.append($('<td class="px-4 py-2">').html(`${$('<div>').text(p.student.nama).html()}<br><span class="text-xs text-slate-400">${p.student.npm}</span>`));
                }

                $tr.append($('<td class="px-4 py-2">').text(p.jenis_surat.nama));
                $tr.append($('<td class="px-4 py-2 max-w-xs truncate">').text(p.keperluan));

                const $statusTd = $('<td class="px-4 py-2">');
                $statusTd.append(
                    $('<span class="text-xs px-3 py-1 rounded-full">')
                        .addClass(statusBadge[p.status])
                        .text(statusLabel[p.status])
                );
                $tr.append($statusTd);

                $tr.append($('<td class="px-4 py-2">').text(new Date(p.created_at).toLocaleDateString('id-ID')));

                const $aksi = $('<td class="px-4 py-2 text-center"><div class="flex gap-2 justify-center"></div></td>');
                const $aksiInner = $aksi.find('div');

                if (isAdmin && p.status === 'diajukan') {
                    $aksiInner.append(
                        $('<button type="button" class="btn-proses px-3 py-1 rounded-lg bg-teal-50 text-teal-600 hover:bg-teal-100 text-sm">Proses</button>')
                            .data('id', p.id)
                    );
                }

                if (p.status === 'disetujui') {
                    $aksiInner.append(
                        $('<a target="_blank" class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-sm">Unduh PDF</a>')
                            .attr('href', downloadUrlTemplate.replace(':id', p.id))
                    );
                }

                if ($aksiInner.children().length === 0) {
                    $aksiInner.html('<span class="text-slate-300 text-sm">-</span>');
                }

                $tr.append($aksi);

                $rows.append($tr);
            });
        }

        function renderPaginationInfo(meta) {
            const from = meta.total === 0 ? 0 : (meta.current_page - 1) * meta.per_page + 1;
            const to = Math.min(meta.current_page * meta.per_page, meta.total);

            $('#pagination-info').text(`Menampilkan ${from} sampai ${to} dari ${meta.total} data`);
            $('#page-input').attr('max', meta.last_page).val(meta.current_page);
            $('#page-total').text(meta.last_page);
            $('#page-prev').prop('disabled', meta.current_page <= 1);
            $('#page-next').prop('disabled', meta.current_page >= meta.last_page);
        }

        function updateSortIcons(sort, direction) {
            $('.sort-th').each(function () {
                const col = $(this).data('column');
                $(this).find('.sort-icon').text(col === sort ? (direction === 'asc' ? '↑' : '↓') : '');
            });
        }

        function loadList(params) {
            currentParams = params;

            $.get(indexUrl, params, function (res) {
                renderRows(res.data, res);
                renderPaginationInfo(res);
                updateSortIcons(res.sort, res.direction);
                $('#search-reset').toggleClass('hidden', !res.search);
                lastPage = res.last_page;
            });
        }

        function goToPage(page) {
            page = Math.max(1, Math.min(page, lastPage));
            loadList($.extend({}, currentParams, { page: page }));
        }

        // ===== Sorting =====
        $list.on('click', '.sort-th', function () {
            const col = $(this).data('column');
            const params = $.extend({}, currentParams);

            if (params.sort === col && params.direction === 'asc') {
                params.direction = 'desc';
            } else if (params.sort === col && params.direction === 'desc') {
                delete params.sort;
                delete params.direction;
            } else {
                params.sort = col;
                params.direction = 'asc';
            }

            params.page = 1;
            loadList(params);
        });

        // ===== Search =====
        $('#search-form').on('submit', function (e) {
            e.preventDefault();
            loadList($.extend({}, currentParams, { search: $('#search-input').val(), page: 1 }));
        });

        $('#search-input').on('keyup', function () {
            clearTimeout(searchTimer);
            const search = $(this).val();
            searchTimer = setTimeout(function () {
                loadList($.extend({}, currentParams, { search: search, page: 1 }));
            }, 400);
        });

        $('#search-reset').on('click', function () {
            $('#search-input').val('');
            loadList($.extend({}, currentParams, { search: '', page: 1 }));
        });

        // ===== Filter status (admin) =====
        $('#status-filter').on('change', function () {
            loadList($.extend({}, currentParams, { status: $(this).val(), page: 1 }));
        });

        // ===== Pagination =====
        $('#page-prev').on('click', function () { goToPage((currentParams.page || 1) * 1 - 1); });
        $('#page-next').on('click', function () { goToPage((currentParams.page || 1) * 1 + 1); });

        $('#page-input').on('keyup', function () {
            clearTimeout(pageTimer);
            const val = parseInt($(this).val(), 10);
            pageTimer = setTimeout(function () {
                if (!isNaN(val)) goToPage(val);
            }, 400);
        });

        // ===== Mahasiswa: buka modal ajukan surat =====
        if (!isAdmin) {
            $('#btn-tambah').on('click', function () {
                $('#pengajuan-form')[0].reset();
                $('.field-error').addClass('hidden').text('');
                $pengajuanModal.removeClass('hidden');
            });

            $('#pengajuan-modal-close, #pengajuan-modal-cancel').on('click', function () {
                $pengajuanModal.addClass('hidden');
            });

            $pengajuanModal.on('click', function (e) {
                if (e.target === this) $pengajuanModal.addClass('hidden');
            });

            $('#pengajuan-form').on('submit', function (e) {
                e.preventDefault();
                $('.field-error').addClass('hidden').text('');

                $.ajax({
                    url: storeUrl,
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function (res) {
                        $pengajuanModal.addClass('hidden');
                        showAlert(res.message);
                        loadList(currentParams);
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (field, pesan) {
                                $(`.field-error[data-field="${field}"]`).text(pesan[0]).removeClass('hidden');
                            });
                        } else {
                            showAlert('Terjadi kesalahan di server.', 'error');
                        }
                    }
                });
            });
        }

        // ===== Admin: buka modal proses pengajuan =====
        if (isAdmin) {
            $(document).on('click', '.btn-proses', function () {
                const p = daftar[$(this).data('id')];

                $('#proses-id').val(p.id);
                $('#proses-nama').text(p.student.nama);
                $('#proses-npm').text(p.student.npm);
                $('#proses-jenis').text(p.jenis_surat.nama);
                $('#proses-keperluan').text(p.keperluan);
                $('#proses-status').val('disetujui');
                $('#catatan_admin').val(p.catatan_admin || '');
                $('.field-error').addClass('hidden').text('');

                $prosesModal.removeClass('hidden');
            });

            $('#proses-modal-close, #proses-modal-cancel').on('click', function () {
                $prosesModal.addClass('hidden');
            });

            $prosesModal.on('click', function (e) {
                if (e.target === this) $prosesModal.addClass('hidden');
            });

            $('#proses-form').on('submit', function (e) {
                e.preventDefault();
                $('.field-error').addClass('hidden').text('');

                const id = $('#proses-id').val();

                $.ajax({
                    url: statusUrlTemplate.replace(':id', id),
                    type: 'PATCH',
                    data: $(this).serialize(),
                    success: function (res) {
                        $prosesModal.addClass('hidden');
                        showAlert(res.message);
                        loadList(currentParams);
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            $.each(xhr.responseJSON.errors, function (field, pesan) {
                                $(`.field-error[data-field="${field}"]`).text(pesan[0]).removeClass('hidden');
                            });
                        } else {
                            showAlert('Terjadi kesalahan di server.', 'error');
                        }
                    }
                });
            });
        }

        // ===== Export XLSX ikutin filter aktif =====
        if (isAdmin) {
            $('#btn-export').on('click', function (e) {
                e.preventDefault();
                const params = new URLSearchParams();
                if (currentParams.search) params.set('search', currentParams.search);
                if (currentParams.status) params.set('status', currentParams.status);

                window.location.href = $(this).attr('href') + (params.toString() ? '?' + params.toString() : '');
            });
        }

        // ===== Load pertama kali =====
        $('#search-input').val(currentParams.search || '');
        loadList(currentParams);

        if (shouldOpenCreate && !isAdmin) {
            $('#btn-tambah').trigger('click');
            history.replaceState(null, '', indexUrl);
        }
    }

    // ========================================
    // Halaman Login
    // ========================================
    if ($('#login-form').length) {
        const $form = $('#login-form');
        const $btn = $('#login-btn');
        const $alertContainer = $('#login-alert-container');

        function showLoginAlert(type, html) {
            const styles = {
                error: 'bg-rose-50 text-rose-700',
                warning: 'bg-amber-50 text-amber-700',
            };

            $alertContainer.html(
                $('<div class="px-4 py-3 rounded-xl mb-4 flex justify-between items-start gap-3">')
                    .addClass(styles[type])
                    .append($('<div class="flex-1">').html(html))
            );
        }

        function lockBtn() {
            $btn.prop('disabled', true).addClass('opacity-50 cursor-not-allowed');
        }

        function unlockBtn() {
            $btn.prop('disabled', false).removeClass('opacity-50 cursor-not-allowed');
        }

        function startCountdown(seconds) {
            const endTime = Date.now() + seconds * 1000;

            showLoginAlert('warning', 'Terlalu banyak percobaan login. Coba lagi dalam <span id="countdown" class="font-bold"></span>.');
            lockBtn();

            function tick() {
                const remaining = Math.max(0, Math.ceil((endTime - Date.now()) / 1000));

                if (remaining <= 0) {
                    $alertContainer.empty();
                    unlockBtn();
                    return;
                }

                const m = String(Math.floor(remaining / 60)).padStart(2, '0');
                const s = String(remaining % 60).padStart(2, '0');
                $('#countdown').text(`${m}:${s}`);
                setTimeout(tick, 1000);
            }

            tick();
        }

        if (window.__initialLockoutSeconds) {
            startCountdown(window.__initialLockoutSeconds);
        }

        $form.on('submit', function (e) {
            e.preventDefault();
            $alertContainer.empty();

            $.ajax({
                url: $form.attr('action'),
                type: 'POST',
                data: $form.serialize(),
                success: function (res) {
                    window.location.href = res.redirect;
                },
                error: function (xhr) {
                    $('#password').val('');

                    if (xhr.status === 429) {
                        startCountdown(xhr.responseJSON.lockout_seconds);
                    } else {
                        showLoginAlert('error', xhr.responseJSON?.message || 'Terjadi kesalahan di server.');
                    }
                }
            });
        });
    }
});