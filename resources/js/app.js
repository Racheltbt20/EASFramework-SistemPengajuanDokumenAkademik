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