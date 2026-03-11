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
            <h3>Category</h3>
        </div>
        <div class="page-heading">
            <section class="section">
                <div class="card">
                    <div class="card-header align-items-end">
                        <div class="buttons">
                            <button class="btn btn-primary" id="btn-create-category">
                                + Category
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped" id="category_table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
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
        const category_table = $('#category_table');
        const loading = '<div class="spinner-border text-dark" role="status"><span class="visually-hidden">Loading...</span></div>';
        const frame = $('#frame');

        category_table.DataTable({
            'ajax': '<?= site_url('category/category_show') ?>'
        })

        $(document).on('click', '#btn-create-category', function () {
            frame.find('.modal-title').html('Create Category');
            frame.find('.modal-body').html(loading);
            frame.modal('show');
            $.get('<?= site_url('category/category_add') ?>', function (response) {
                frame.find('.modal-body').html(response);
            });
        });

        $(document).on('submit', '#form-create-category', function (e) {
            $('.btn-submit').prop('disabled', true);
            $('.btn-submit').html(loading);
            e.preventDefault();
            formData = new FormData(this);

            $.ajax({
                url: "<?= site_url('category/category_save') ?>",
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
                        category_table.DataTable().ajax.reload();
                    } else {
                        toastr.error(response.message, 'Failed');
                    }
                })
                .fail(function () {
                    toastr.error('An error occurred on the server.', 'Failed');
                });
        });

        $(document).on('click', '.btn-edit-category', function () {
            let id_category = $(this).data('id');
            frame.find('.modal-title').html('Edit Category');
            frame.find('.modal-body').html(loading);
            frame.modal('show');
            $.get('<?= site_url('category/category_edit/') ?>' + id_category, function (response) {
                frame.find('.modal-body').html(response);
            });
        });

        $(document).on('submit', '#form-edit-category', function (e) {
            $('.btn-submit').prop('disabled', true);
            $('.btn-submit').html(loading);
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "<?= site_url('category/category_update') ?>",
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
                        category_table.DataTable().ajax.reload();
                    } else {
                        toastr.error(response.message, 'Failed');
                    }
                })
                .fail(function () {
                    toastr.error('An error occurred on the server.', 'Failed');
                });
        });

        $(document).on("click", ".btn-delete-category", function () {
            let id_category = $(this).data("id");
            let url = "<?= site_url('category/category_delete'); ?>";

            bootbox.confirm({
                message: "Do you want to delete this category?",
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
                            id_category: id_category
                        }, function (response) {
                            if (response.status == "success") {
                                toastr.success(response.message, 'Success');
                                frame.modal('hide');
                                category_table.DataTable().ajax.reload();
                            } else {
                                toastr.error(response.message, 'Failed');   
                            }
                        });
                    }
                }
            });
        });
    })
</script>