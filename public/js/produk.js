$(function () {
    const form = $('#produkForm');
    const modalElement = document.getElementById('produkModal');
    const modal = new bootstrap.Modal(modalElement);
    const numberFormat = new Intl.NumberFormat('id-ID');
    let previewObjectUrl;
    let table;

    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: 'toast-top-right',
        timeOut: 3500
    };

    if (window.produkFlashMessage) {
        toastr.success(window.produkFlashMessage);
    }

    function clientValidationMessage(input) {
        if (input.validity.valueMissing) {
            return 'Bagian ini wajib diisi.';
        }

        if (input.validity.tooShort) {
            return `Minimal ${input.minLength} karakter.`;
        }

        if (input.validity.rangeUnderflow) {
            return `Nilai minimal adalah ${input.min}.`;
        }

        if (input.validity.stepMismatch) {
            return 'Masukkan nilai bilangan bulat.';
        }

        return 'Periksa kembali nilai yang dimasukkan.';
    }

    function clearValidation() {
        form.removeClass('was-validated');
        form.find('.is-invalid').removeClass('is-invalid');
        form.find('.invalid-feedback').text('');
    }

    function clearImagePreview() {
        if (previewObjectUrl) {
            URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = null;
        }

        $('#imagePreview').attr('src', '');
        $('#imagePreviewWrap').addClass('d-none');
    }

    function showImagePreview(url) {
        if (url) {
            $('#imagePreview').attr('src', url);
            $('#imagePreviewWrap').removeClass('d-none');
        }
    }

    function showValidationErrors(errors) {
        clearValidation();

        Object.entries(errors).forEach(([field, messages]) => {
            const input = form.find(`[name="${field}"]`);
            input.addClass('is-invalid');
            input.siblings('.invalid-feedback').text(messages[0]);
        });
    }

    function updateSummary() {
        if (!table) {
            return;
        }

        const products = table.rows().data().toArray();
        const categories = new Set(products.map((product) => product.kategori));
        const totalStock = products.reduce((total, product) => total + Number(product.stok), 0);

        $('#totalProduk').text(numberFormat.format(products.length));
        $('#totalStok').text(numberFormat.format(totalStock));
        $('#totalKategori').text(numberFormat.format(categories.size));
    }

    table = $('#produkTable').DataTable({
        ajax: {
            url: window.produkConfig.dataUrl,
            dataSrc: 'data',
            error: function () {
                toastr.error('Data produk gagal dimuat. Periksa koneksi database lalu muat ulang halaman.');
            }
        },
        columns: [
            {
                data: 'gambar_url',
                orderable: false,
                searchable: false,
                render: function (url, type, product) {
                    if (type !== 'display') {
                        return url || '';
                    }

                    if (!url) {
                        return '<span class="product-image-placeholder" aria-label="Belum ada gambar">—</span>';
                    }

                    const image = $('<img>')
                        .addClass('product-thumbnail')
                        .attr('src', url)
                        .attr('alt', `Gambar ${product.nama_produk}`)
                        .attr('loading', 'lazy');

                    return image.prop('outerHTML');
                }
            },
            { data: 'nama_produk', render: $.fn.dataTable.render.text() },
            {
                data: 'kategori',
                render: function (data, type) {
                    if (type !== 'display') {
                        return data;
                    }

                    return $('<span>').addClass('category-pill').text(data).prop('outerHTML');
                }
            },
            {
                data: 'deskripsi',
                className: 'description-cell',
                render: $.fn.dataTable.render.text()
            },
            {
                data: 'harga',
                render: function (data, type) {
                    const price = Number(data);

                    return type === 'display' ? `Rp${numberFormat.format(price)}` : price;
                }
            },
            {
                data: 'stok',
                render: function (data, type) {
                    const stock = Number(data);

                    return type === 'display' ? `${numberFormat.format(stock)} unit` : stock;
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                className: 'text-end text-nowrap',
                render: function (data, type, product) {
                    if (type !== 'display') {
                        return '';
                    }

                    return `<button type="button" class="btn btn-sm btn-outline-success js-edit-product" data-id="${Number(product.id)}">Edit</button>
                        <button type="button" class="btn btn-sm btn-outline-danger js-delete-product ms-1" data-id="${Number(product.id)}">Hapus</button>`;
                }
            }
        ],
        order: [[0, 'asc']],
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50],
        language: {
            emptyTable: 'Belum ada produk. Klik “Tambah produk” untuk mulai.',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ produk',
            infoEmpty: 'Belum ada produk',
            infoFiltered: '(disaring dari _MAX_ produk)',
            lengthMenu: 'Tampilkan _MENU_ produk',
            loadingRecords: 'Memuat data...',
            processing: 'Memproses...',
            search: 'Cari:',
            zeroRecords: 'Produk yang dicari tidak ditemukan',
            paginate: {
                first: 'Pertama',
                last: 'Terakhir',
                next: 'Berikutnya',
                previous: 'Sebelumnya'
            }
        },
        drawCallback: updateSummary,
        initComplete: updateSummary
    });
    updateSummary();

    $('#addProductButton').on('click', function () {
        form[0].reset();
        clearImagePreview();
        clearValidation();
        form.attr('action', window.produkConfig.storeUrl);
        $('#produkMethod').val('POST');
        $('#produkModalTitle').text('Tambah Produk');
        $('#saveProductButton').text('Simpan produk').prop('disabled', false);
        modal.show();
    });

    $('#produkTable').on('click', '.js-edit-product', function () {
        const productUrl = window.produkConfig.showUrl.replace('__ID__', Number($(this).data('id')));

        $.ajax({
            url: productUrl,
            headers: { Accept: 'application/json' }
        }).done(function (product) {
            form[0].reset();
            clearImagePreview();
            clearValidation();
            form.attr('action', window.produkConfig.updateUrl.replace('__ID__', Number(product.id)));
            $('#produkMethod').val('PUT');
            $('#produkModalTitle').text('Edit Produk');
            $('#saveProductButton').text('Simpan perubahan').prop('disabled', false);

            ['nama_produk', 'kategori', 'deskripsi', 'harga', 'stok'].forEach((field) => {
                form.find(`[name="${field}"]`).val(product[field]);
            });
            showImagePreview(product.gambar_url);

            modal.show();
        }).fail(function () {
            toastr.error('Data produk gagal dimuat. Silakan coba lagi.');
        });
    });

    $('#gambar').on('change', function () {
        const file = this.files[0];

        clearImagePreview();

        if (file) {
            previewObjectUrl = URL.createObjectURL(file);
            showImagePreview(previewObjectUrl);
        }
    });

    form.on('submit', function (event) {
        event.preventDefault();
        clearValidation();

        if (!form[0].checkValidity()) {
            form.addClass('was-validated');
            form.find(':input[required]').each(function () {
                if (!this.checkValidity()) {
                    $(this).addClass('is-invalid');
                    $(this).siblings('.invalid-feedback').text(clientValidationMessage(this));
                }
            });
            toastr.error('Mohon periksa kembali isian formulir.');
            return;
        }

        const saveButton = $('#saveProductButton');
        saveButton.prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: new FormData(form[0]),
            processData: false,
            contentType: false,
            headers: { Accept: 'application/json' }
        }).done(function (response) {
            modal.hide();
            table.ajax.reload(updateSummary);
            toastr.success(response.message);
        }).fail(function (xhr) {
            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                showValidationErrors(xhr.responseJSON.errors);
                toastr.error('Mohon periksa pesan kesalahan pada formulir.');
                return;
            }

            toastr.error(xhr.responseJSON?.message || 'Produk gagal disimpan. Silakan coba lagi.');
        }).always(function () {
            saveButton.prop('disabled', false);
        });
    });

    $('#produkTable').on('click', '.js-delete-product', function () {
        const productId = Number($(this).data('id'));

        Swal.fire({
            title: 'Hapus produk?',
            text: 'Data produk yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#b42318',
            cancelButtonColor: '#68776d',
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: window.produkConfig.deleteUrl.replace('__ID__', productId),
                type: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': window.produkConfig.csrfToken
                }
            }).done(function (response) {
                table.ajax.reload(updateSummary);
                toastr.success(response.message);
            }).fail(function (xhr) {
                toastr.error(xhr.responseJSON?.message || 'Produk gagal dihapus. Silakan coba lagi.');
            });
        });
    });
});
