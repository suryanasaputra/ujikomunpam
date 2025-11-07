<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ujikom | Customer</title>
    <link href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
</head>

<body>
    <?php $this->load->view('navbar');
    ?>

    <div class="container">
        <h3>Customer Data</h3>
        <br />
        <button class="btn btn-success" onclick="add_customer()"><i class="glyphicon glyphicon-plus"></i> Add Customer</button>
        <br />
        <br />
        <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Company</th>
                    <th>Address</th>
                    <th style="width:125px;">Action</th>
                </tr>
            </thead>
            <tbody>
            </tbody>

            <tfoot>
                <tr>
                    <th>Customer Name</th>
                    <th>Company</th>
                    <th>Address</th>
                    <th>Action</th>
                </tr>
            </tfoot>
        </table>

    </div>

    <script src="<?php echo base_url('assets/jquery/jquery-2.1.4.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/bootstrap/js/bootstrap.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>

    <script type="text/javascript">
        var save_method; //for save method string
        var table;
        $(document).ready(function() {
            table = $('#table').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?php echo site_url('customer/ajax_list') ?>",
                    "type": "POST"
                },
                "columnDefs": [{
                    "targets": [-1],
                    "orderable": false,
                }],
            });
        });

        function add_customer() {
            save_method = 'add';
            $('#form')[0].reset();
            $('#modal_form').modal('show');
            $('.modal-title').text('Add Customer');
        }

        function edit_customer(id) {
            save_method = 'update';
            $('#form')[0].reset();

            $.ajax({
                url: "<?php echo site_url('customer/ajax_edit/') ?>/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    $('[name="id"]').val(data.id_customer);
                    $('[name="customerName"]').val(data.nama_customer);
                    // $('[name="company"]').append('<option value="' + data.perusahaan_cust + '">' + data.perusahaan_cust + '</option>');
                    $('[name="address"]').val(data.alamat);
                    $('[name="company"]').val(data.perusahaan_cust); // Pilih option berdasarkan value yang cocok

                    $('#modal_form').modal('show');
                    $('.modal-title').text('Edit Customer');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }

        function reload_table() {
            table.ajax.reload(null, false);
        }

        function save() {
            var url;
            if (save_method == 'add') {
                url = "<?php echo site_url('customer/ajax_add') ?>";
            } else {
                url = "<?php echo site_url('customer/ajax_update') ?>";
            }

            $.ajax({
                url: url,
                type: "POST",
                data: $('#form').serialize(),
                dataType: "JSON",
                success: function(data) {
                    $('#modal_form').modal('hide');
                    reload_table();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }

        function delete_customer(id) {
            if (confirm('Are you sure delete this data?')) {
                $.ajax({
                    url: "<?php echo site_url('customer/ajax_delete') ?>/" + id,
                    type: "POST",
                    dataType: "JSON",
                    success: function(data) {
                        $('#modal_form').modal('hide');
                        reload_table();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert('Error adding / update data');
                    }
                });
            }
        }








        function print_customer(id) {
            // Ambil data dari form modal
            $.ajax({
                url: "<?php echo site_url('customer/ajax_edit/') ?>/" + id,
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    var customerName = data.nama_customer;
                    var company = data.perusahaan_cust;
                    var address = data.alamat;

                    // Buat konten HTML untuk dicetak
                    var printContent = `
        <html>
        <head>
            <title>Print Customer Data</title>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { width: 80%; margin: auto; }
                .header { text-align: center; margin-bottom: 20px; }
                .details { margin-bottom: 20px; }
                .details th, .details td { padding: 8px 12px; border: 1px solid #ddd; }
                .details th { background-color: #f4f4f4; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Customer Details</h1>
                </div>
                <div class="details">
                    <table style="width:100%;">
                        <tr>
                            <th>Customer Name</th>
                            <td>${customerName}</td>
                        </tr>
                        <tr>
                            <th>Company</th>
                            <td>${company}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>${address}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </body>
        </html>
    `;

                    // Buka tab baru dan tulis konten untuk dicetak
                    var printWindow = window.open('', '', 'height=500, width=800');
                    printWindow.document.write(printContent);
                    printWindow.document.close(); // Menutup dokumen baru
                    printWindow.print(); // Memanggil fungsi print di tab baru
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });

        }
    </script>



    <!-- Bootstrap modal -->
    <div class="modal fade" id="modal_form" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Customer Form</h3>
                </div>
                <div class="modal-body form">
                    <form action="#" id="form" class="form-horizontal">
                        <input type="hidden" value="" name="id" />
                        <div class="form-body">
                            <div class="form-group">
                                <label class="control-label col-md-3">Customer Name</label>
                                <div class="col-md-9">
                                    <input required name="customerName" placeholder="Customer Name" class="form-control" type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Company</label>
                                <div class="col-md-9">
                                    <!-- <input name="company" placeholder="Company" class="form-control" type="text"> -->
                                    <select required name="company" class='form-control' id="">
                                        <option value="">-- PILIH -- </option>
                                        <?php foreach ($company as $key) { ?>

                                            <option value="<?= $key->nama_perusahaan; ?>"><?= $key->nama_perusahaan; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Address</label>
                                <div class="col-md-9">
                                    <textarea required name="address" placeholder="Address" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btnSave" onclick="save()" class="btn btn-primary">Save</button>

                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

</body>

</html>