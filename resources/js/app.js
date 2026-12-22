import $ from 'jquery';
window.$ = window.jQuery = $;

$(function () {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Pagination
    let pageTimer;
    function initPagination(goToPage) {
        const $input = $('#page-input');
        let page = 1;

        function pindah(n) {
            clearTimeout(pageTimer);
            goToPage(n);
        }

        $('#page-prev').on('click', () => pindah(page - 1));
        $('#page-next').on('click', () => pindah(page + 1));

        $input.on('input', function () {
            clearTimeout(pageTimer);
            this.value = this.value.replace(/\D/g, '');
            if (this.value) pageTimer = setTimeout(() => pindah(Number(this.value)), 400);
        }).on('blur', function () {
            if (!this.value) this.value = page;
        });

        return function (meta) {
            page = Number(meta.current_page);
            const awal = meta.total ? (page - 1) * meta.per_page + 1 : 0;
            const akhir = Math.min(page * meta.per_page, meta.total);
            $('#pagination-info').text(`Menampilkan ${awal} sampai ${akhir} dari ${meta.total} data`);
            $input.val(page);
            $('#page-total').text(meta.last_page);
            $('#page-prev').prop('disabled', page <= 1);
            $('#page-next').prop('disabled', page >= meta.last_page);
        };
    }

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
            if (!students.length) return $rows.html('<tr><td colspan="6" class="py-8 text-center text-slate-500">Tidak ada data mahasiswa.</td></tr>');

            students.forEach((s, i) => {
                daftar[s.id] = s;
                const $tr = $('<tr class="hover:bg-slate-50">').appendTo($rows);
                const sel = isi => $('<td class="hidden px-4 py-3.5 md:table-cell">').text(isi).appendTo($tr);

                sel((meta.current_page - 1) * meta.per_page + i + 1);
                sel(s.npm);
                const $nama = $('<td class="px-4 py-3.5 font-medium text-slate-800 wrap-anywhere">').text(s.nama).appendTo($tr);
                $nama.append($('<p class="mt-1 text-xs text-slate-500 md:hidden">').text(s.npm));
                $nama.append($('<p class="text-xs text-slate-500 md:hidden">').text(s.jurusan + ' · ' + s.angkatan));
                sel(s.jurusan);
                sel(s.angkatan);

                const $aksi = $('<div class="flex flex-col justify-center gap-2 sm:flex-row">');
                const tombol = (label, kelas) => $('<button type="button" class="h-9 w-18 cursor-pointer rounded-md text-sm font-medium transition">').addClass(kelas).text(label).data('id', s.id);

                $aksi.append(tombol('Edit', 'btn-edit bg-teal-700 text-white hover:bg-teal-800'));
                $aksi.append(tombol('Hapus', 'btn-hapus border border-rose-300 text-rose-700 hover:bg-rose-50'));
                $tr.append($('<td class="w-24 px-3 py-3 sm:w-46">').append($aksi));
            });
        }

        const renderPaginationInfo = initPagination(goToPage);

        function updateSortIcons(sort, direction) {
            $('.sort-th').each(function () {
                const col = $(this).data('column');
                $(this).find('.sort-icon').text(col === sort ? (direction === 'asc' ? '↑' : '↓') : '');
            });
        }

        function loadList(params) {
            clearTimeout(pageTimer);
            clearTimeout(searchTimer);
            currentParams = params;

            $.get(indexUrl, params, function (res) {
                if (res.current_page > res.last_page) return loadList({ ...params, page: res.last_page });
                renderRows(res.data, res);
                renderPaginationInfo(res);
                updateSortIcons(res.sort, res.direction);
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
            $('#hapus-nama').text(daftar[deleteId].nama);
            $('#hapus-npm').text(daftar[deleteId].npm);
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
            if (!items.length) return $rows.html('<tr><td colspan="4" class="py-8 text-center text-slate-500">Tidak ada jenis surat.</td></tr>');

            items.forEach((item, i) => {
                daftar[item.id] = item;
                const $tr = $('<tr class="hover:bg-slate-50">').appendTo($rows);
                const sel = isi => $('<td class="hidden px-4 py-3.5 wrap-anywhere md:table-cell">').text(isi).appendTo($tr);

                sel((meta.current_page - 1) * meta.per_page + i + 1);
                const $nama = $('<td class="px-4 py-3.5 font-medium text-slate-800 wrap-anywhere">').text(item.nama).appendTo($tr);
                $nama.append($('<p class="mt-1 text-xs font-normal text-slate-500 md:hidden">').text(item.kode));
                sel(item.kode);

                const $aksi = $('<div class="flex flex-col justify-center gap-2 sm:flex-row">');
                const tombol = (label, kelas) => $('<button type="button" class="h-9 w-18 cursor-pointer rounded-md text-sm font-medium transition">').addClass(kelas).text(label).data('id', item.id);

                $aksi.append(tombol('Edit', 'btn-edit bg-teal-700 text-white hover:bg-teal-800'));
                $aksi.append(tombol('Hapus', 'btn-hapus border border-rose-300 text-rose-700 hover:bg-rose-50'));
                $tr.append($('<td class="w-24 px-3 py-3 sm:w-46">').append($aksi));
            });
        }

        const renderPaginationInfo = initPagination(goToPage);

        function updateSortIcons(sort, direction) {
            $('.sort-th').each(function () {
                const col = $(this).data('column');
                $(this).find('.sort-icon').text(col === sort ? (direction === 'asc' ? '↑' : '↓') : '');
            });
        }

        function loadList(params) {
            clearTimeout(pageTimer);
            clearTimeout(searchTimer);
            currentParams = params;

            $.get(indexUrl, params, function (res) {
                if (res.current_page > res.last_page) return loadList({ ...params, page: res.last_page });
                renderRows(res.data, res);
                renderPaginationInfo(res);
                updateSortIcons(res.sort, res.direction);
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
            $('#pernyataan').val(item.pernyataan);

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
            $('#hapus-nama-surat').text(daftar[deleteId].nama);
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
        const downloadUrlTemplate = $list.data('download-url');

        const $pengajuanModal = $('#pengajuan-modal');

        let currentParams = Object.fromEntries(new URLSearchParams(window.location.search));
        const shouldOpenCreate = currentParams.action === 'create';
        delete currentParams.action;
        let searchTimer = null;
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
            if (!items.length) return $rows.html(`<tr><td colspan="${isAdmin ? 5 : 6}" class="py-8 text-center text-slate-500">Tidak ada pengajuan.</td></tr>`);

            items.forEach((p, i) => {
                const $tr = $('<tr class="border-b border-slate-100 last:border-0 hover:bg-slate-50">').appendTo($rows);
                const sel = (isi, kelas = 'px-4 py-2') => $('<td>').addClass(kelas).text(isi).appendTo($tr);
                const tgl = new Date(p.created_at);

                // Mahasiswa
                if (!isAdmin) {
                    sel((meta.current_page - 1) * meta.per_page + i + 1);
                    sel(p.jenis_surat.nama);
                    sel(p.keperluan, 'px-4 py-2 max-w-xs truncate');
                    sel('').append($('<span class="text-xs px-3 py-1 rounded-full">').addClass(statusBadge[p.status]).text(statusLabel[p.status]));
                    sel(tgl.toLocaleDateString('id-ID'));
                    const $aksi = sel('-', 'px-4 py-2 text-center');
                    if (p.status === 'disetujui') {
                        $aksi.empty().append($('<a target="_blank" class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 text-sm">Unduh PDF</a>').attr('href', downloadUrlTemplate.replace(':id', p.id)));
                    }
                    return;
                }

                // Admin
                daftar[p.id] = p;
                const baru = p.status === 'diajukan';
                const tanggal = tgl.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta' });
                const $nama = sel(p.student.nama, 'px-3 py-4 font-medium text-slate-800 wrap-anywhere');
                $nama.append($('<p class="text-xs font-normal text-slate-500">').text(p.student.npm));
                $nama.append($('<p class="mt-1 text-xs font-normal md:hidden">').text(p.jenis_surat.nama + ' · ' + tanggal));

                sel(p.jenis_surat.nama, 'hidden px-3 wrap-anywhere md:table-cell');
                sel(tanggal, 'hidden px-3 md:table-cell');
                const warna = { diajukan: 'text-amber-700', disetujui: 'text-teal-700', ditolak: 'text-rose-700' };
                sel(statusLabel[p.status] || p.status, 'text-xs font-semibold md:text-sm').addClass(warna[p.status] || '');

                const $btn = $('<button type="button" class="btn-proses h-9 w-18 cursor-pointer rounded-md text-xs font-semibold text-white md:w-21 md:text-sm">');
                $btn.addClass(baru ? 'bg-teal-700 hover:bg-teal-800' : 'bg-slate-700 hover:bg-slate-900');
                sel('', 'text-center').append($btn.data('id', p.id).text(baru ? 'Proses' : 'Detail'));
            });
        }

        const renderPaginationInfo = initPagination(goToPage);

        function updateSortIcons(sort, direction) {
            $('.sort-th').each(function () {
                const col = $(this).data('column');
                $(this).find('.sort-icon').text(col === sort ? (direction === 'asc' ? '↑' : '↓') : '');
            });
        }

        let permintaan;
        function loadList(params) {
            clearTimeout(pageTimer);
            currentParams = params;
            permintaan?.abort();

            permintaan = $.getJSON(indexUrl, params).done(res => {
                lastPage = res.last_page;
                if (res.current_page > lastPage) return goToPage(lastPage);
                renderRows(res.data, res);
                renderPaginationInfo(res);
                updateSortIcons(res.sort, res.direction);
                $('#search-reset').toggleClass('hidden', !isAdmin && !res.search);
            }).fail((_, status) => {
                if (status !== 'abort') $rows.html(`<tr><td colspan="${isAdmin ? 5 : 6}" class="py-6 text-center text-rose-700">Gagal memuat data. Klik Cari untuk mencoba lagi.</td></tr>`);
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
            clearTimeout(searchTimer);
            $('#search-input, #status-filter').val('');
            loadList(isAdmin ? {} : { ...currentParams, search: '', page: 1 });
        });

        // ===== Filter status (admin) =====
        $('#status-filter').on('change', function () {
            loadList($.extend({}, currentParams, { status: $(this).val(), page: 1 }));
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

        // ===== Admin: proses dan detail pengajuan =====
        if (isAdmin) {
            const $modal = $('#proses-modal'), $form = $('#proses-form');
            const $simpan = $form.find('[type="submit"]');
            $('#status-filter').val(currentParams.status || '');

            $list.on('click', '.btn-proses', function () {
                if ($simpan.prop('disabled')) return;
                const p = daftar[$(this).data('id')];
                const baru = p.status === 'diajukan';
                $form[0].reset();
                $('#proses-id').val(p.id);
                $('#proses-error').text('');
                $modal.find('h2').text(baru ? 'Proses Pengajuan' : 'Detail Pengajuan');
                $('#proses-nama').text(p.student.nama);
                $('#proses-npm').text(p.student.npm);
                $('#proses-jenis').text(p.jenis_surat.nama);
                $('#proses-keperluan').text(p.keperluan);
                $('#detail-catatan').text(p.catatan_admin || 'Tidak ada catatan.');
                $('#detail-pdf').attr('href', downloadUrlTemplate.replace(':id', p.id)).toggle(p.status === 'disetujui');
                $('#proses-detail').toggle(!baru);
                $form.toggle(baru);
                $modal.removeClass('hidden');
            });

            function tutup() { $modal.addClass('hidden'); }
            $('#proses-modal-close, #proses-modal-cancel').on('click', tutup);
            $modal.on('click', e => { if (e.target === $modal[0]) tutup(); });
            $(document).on('keydown', e => { if (e.key === 'Escape') tutup(); });

            $form.on('submit', function (e) {
                e.preventDefault();
                if ($simpan.prop('disabled')) return;
                const url = $list.data('status-url').replace(':id', $('#proses-id').val());
                $simpan.prop('disabled', true);

                $.ajax({ url, type: 'PATCH', data: $form.serialize(), dataType: 'json' })
                    .done(res => { tutup(); showAlert(res.message); loadList(currentParams); })
                    .fail(xhr => $('#proses-error').text(xhr.responseJSON?.message || 'Gagal menyimpan keputusan.'))
                    .always(() => $simpan.prop('disabled', false));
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

    // Halaman Ajukan Surat
    if ($('#ajukan-form').length) {
        const $form = $('#ajukan-form');
        const $btn = $form.find('button[type="submit"]');

        $('#keperluan').on('input', function () {
            $('#jumlah-karakter').text(this.value.length);
        }).trigger('input');

        $form.on('submit', function (e) {
            e.preventDefault();
            if ($btn.prop('disabled')) return;

            $('#ajukan-error').text('');
            $btn.prop('disabled', true).text('Mengirim...');

            $.post($form.attr('action'), $form.serialize())
                .done(res => {
                    window.location.href = res.redirect;
                })
                .fail(xhr => {
                    const errors = xhr.responseJSON?.errors;
                    const pesan = errors
                        ? Object.values(errors).flat()[0]
                        : 'Pengajuan gagal dikirim. Silakan coba lagi.';

                    $('#ajukan-error').text(pesan);
                    $btn.prop('disabled', false).text('Kirim Pengajuan');
                });
        });
    }

    // Halaman Riwayat Pengajuan
    if ($('#tabel-riwayat').length) {
        const $hasil = $('#tabel-riwayat');
        const $filter = $('#filter-riwayat');
        const render = initPagination(muat);
        const update = () => render($hasil.find('[data-meta]').data('meta'));
        let xhr, timer;

        function muat(page = 1) {
            clearTimeout(timer);
            xhr?.abort();

            const url = $filter.attr('action') + '?' + $filter.serialize() + '&page=' + page;
            $('#error-riwayat').text('');

            xhr = $.get(url).done(html => {
                $hasil.html(html);
                update();
                history.replaceState(null, '', url);
            }).fail((res, status) => {
                if (status !== 'abort') {
                    update();
                    $('#error-riwayat').text('Riwayat gagal dimuat. Coba lagi.');
                }
            });
        }

        $filter.on('submit', function (e) {
            e.preventDefault();
            muat();
        });

        $filter.on('change', 'select', () => muat());

        $filter.on('input', 'input', () => {
            clearTimeout(timer);
            timer = setTimeout(() => muat(), 350);
        });

        update();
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