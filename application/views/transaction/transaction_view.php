<?php
$this->load->view('layouts/header');
$this->load->view('layouts/sidebar'); ?>


<div id="app">
    <div id="main">
        <header class="mb-3">
            <a href="#" class="burger-btn d-block d-xl-none">
                <i class="bi bi-justify fs-3"></i>
            </a>
        </header>
        <div class="page-heading">
            <h3>Transaction</h3>
        </div>
        <div class="page-heading">
            <section class="section">
                <div class="card">
                    <div class="card-header align-items-end">
                        <div class="buttons">
                            <button class="btn btn-primary" id="btn-create-transaction">
                                + Transaction
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped" id="transaction_table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Product</th>
                                    <th>Transaction</th>
                                    <th>Price</th>
                                    <th>action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>

            </section>
        </div>
    </div>
</div>


<div id="frame" class="modal" tabindex="-1" sris-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modal title</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal_dinamis">
                <div class="modal-body">
                    <p>Modal body text goes here.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('layouts/footer') ?>

<script>
    $(document).ready(function () {
        const transaction_table = $('#transaction_table');
        const loading = '<div class="spinner-border text-dark" role="status"><span class="visually-hidden">Loading...</span></div>';
        const frame = $('#frame');

        transaction_table.DataTable({
            'ajax': '<?= site_url('transaction/transaction_show') ?>'
        })

        $(document).on('click', '#btn-create-transaction', function () {
            frame.find('.modal-title').html('Create Transaction');
            frame.find('.modal-body').html(loading);
            frame.modal('show');
            $.get('<?= site_url('transaction/transaction_add') ?>', function (response) {
                frame.find('.modal-body').html(response);
            });
        });

        $(document).on('submit', '#form-create-transaction', function (e) {
            $('.btn-submit').prop('disabled', true);
            $('.btn-submit').html(loading);
            e.preventDefault();
            formData = new FormData(this);

            $.ajax({
                url: "<?= site_url('transaction/transaction_save') ?>",
                type: "POST",
                data: formData,
                dataType: 'json',
                contentType: false,
                processData: false,
            })
                .done(function (response) {
                    if (response.status == 'success') {
                        toastr.success(response.message, 'Success');
                        frame.modal('hide');
                        transaction_table.DataTable().ajax.reload();
                    } else {
                        toastr.error(response.message, 'Failed');
                    }
                })
                .fail(function () {
                    toastr.error('An error occurred on the server.', 'Failed');
                });
        });

        $(document).on("click", ".btn-delete-transaction", function () {
            let id_transaction = $(this).data("id");
            let url = "<?= site_url('transaction/transaction_delete'); ?>";

            bootbox.confirm({
                message: "Do you want to delete this transaction?",
                buttons: {
                    confirm: {
                        label: "Delete",
                        className: "btn-danger"
                    },
                    cancel: {
                        label: "Cancel",
                        className: "btn-outline-dark"
                    }
                },
                callback: function (result) {
                    if (result) {
                        $.post(url, {
                            id_transaction: id_transaction
                        }, function (response) {
                            if (response.status == "success") {
                                toastr.success(response.message, 'Success');
                                frame.modal('hide');
                                transaction_table.DataTable().ajax.reload();
                            } else {
                                toastr.error(response.message, 'Failed');
                            }
                        });
                    }
                }
            });
        });

        $(document).ready(function () {

            function count() {
                // 1. Ambil elemen option yang dipilih
                let product = $('#id_product').find(':selected');

                // 2. Ambil data dari atribut data-
                let price = product.data('price') || 0;
                let stock = product.data('stock') || 0;
                let quantity = $('#total_transaction').val() || 0;

                // 3. Tampilkan sisa stock ke layar
                $('#available_stock').val(stock);

                // 4. Cek agar tidak quantity melebihi stock
                if (parseInt(quantity) > parseInt(stock)) {
                    toastr.warning('Quantity exceeds available stock.', 'Failed');
                    $('#total_transaction').val(stock); // Paksa ke angka stock maksimal
                    quantity = stock;
                }

                // 5. Hitung total dan tampilkan
                let result = price * quantity;
                $('#total_price').val(result);
            }

            // Jalankan fungsi saat product dipilih ATAU jumlah diketik
            $(document).on('change keyup', '#id_product, #total_transaction', function () {
                count();
            });

        });
    })
</script>