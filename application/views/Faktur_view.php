<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ujikom | Faktur</title>
    <link href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
</head>
<style>
    footer {
        position: relative;
        bottom: 0;
        width: 100%;
        background-color: #343a40;
        color: white;
        padding: 10px 0;
        text-align: center;
    }
</style>

<body>
    <?php $this->load->view('navbar');
    ?>
    <div class="container">
        <h3>Faktur Data</h3>
        <br />
        <button class="btn btn-success" onclick="add_faktur()"><i class="glyphicon glyphicon-plus"></i> Add Faktur</button>
        <br />
        <br />
        <table id="table" class="table table-striped table-bordered" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No Faktur</th>
                    <th>Tanggal Faktur</th>
                    <th>Due Date</th>
                    <th>Metode Bayar</th>
                    <th>PPN</th>
                    <th>DPP</th>
                    <th>TOTAL</th>
                    <th>CUSTOMER</th>
                    <th>PERUSAHAAN</th>
                    <th style="width:125px;">Action</th>
                </tr>
            </thead>
            <tbody>
            </tbody>

            <tfoot>
                <tr>
                    <th>No Faktur</th>
                    <th>Tanggal Faktur</th>
                    <th>Due Date</th>
                    <th>Metode Bayar</th>
                    <th>PPN</th>
                    <th>DPP</th>
                    <th>TOTAL</th>
                    <th>CUSTOMER</th>
                    <th>PERUSAHAAN</th>
                    <th>Action</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <script src="<?php echo base_url('assets/jquery/jquery-2.1.4.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/bootstrap/js/bootstrap.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>



    <script>
        var totalHarga = 0; // Variable to store the total price
        var ppnRate = 0.1; // Example: 10% PPN
        var dpRate = 0.1; // Example: 10% DP (Down Payment)

        // Function to add product row to the table
        function addproduk() {
            // Generate unique ID for the row
            var rowId = 'product_row_' + Date.now();

            // Append new row to the table
            $('#detailfaktur').append(`
            <tr id="${rowId}">
                <!-- Product select dropdown -->
                <td>
                    <select name="product_id[]" class="form-control" onchange='getProduk(this.value)' oninput="updateTotal()">
                        <option value="">Select Product</option>
                        <?php foreach ($produk as $key) { ?>
                            <option value="<?= $key->id_produk ?>"><?= $key->nama_produk ?></option>
                        <?php } ?>
                    </select>
                </td>
                <!-- Quantity input -->
                <td><input type="number" name="product_qty[]" placeholder="Quantity" class="form-control" oninput="updateTotal()"></td>
                <!-- Price input (based on selected product) -->
                <td><input type="number" name="product_price[]" id='price${rowId}' placeholder="Price" class="form-control" readonly></td>
                <!-- Action button to remove the product -->
                <td><button type="button" class="btn btn-danger" onclick="removeProduct('${rowId}')">Remove</button></td>
            </tr>
        `);;
        };


        function getProduk(x) {
            // Get the selected product ID from the dropdown
            $.ajax({
                url: "<?php echo site_url('faktur/getProduk') ?>", // Update the endpoint accordingly
                type: "POST",
                dataType: "JSON",
                data: {
                    "id": x
                },
                success: function(data) {
                    $('input[name="product_price[]"]').val(data.price);
                    console.log(data.price);

                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error fetching data from ajax');
                }
            });

            // Set the price input field with the selected product's price

            // Recalculate total when the product is selected
            updateTotal();
        }



        // Function to remove a product row from the table
        function removeProduct(rowId) {
            $('#' + rowId).remove(); // Remove the product row
            updateTotal(); // Recalculate total after removal
        }

        // Function to update total, ppn, dp and grand total
        function updateTotal() {
            totalHarga = 0; // Reset total price

            // Iterate over each product row in the table
            $('#detail_faktur_table tbody tr').each(function() {
                var qty = $(this).find('input[name="product_qty[]"]').val(); // Get the quantity
                var price = $(this).find('input[name="product_price[]"]').val(); // Get the price

                // If quantity and price are valid, calculate total price for this product
                if (qty > 0 && price > 0) {
                    totalHarga += (qty * price); // Add to total
                }
            });

            // Calculate PPN as 10% of Total Harga
            var ppn = totalHarga * 0.1; // Assuming PPN is 10%

            // Calculate DP as 10% of Total Harga
            var dp = totalHarga * 0.1; // Assuming DP is 10%

            // Calculate Grand Total
            var grandTotal = totalHarga + ppn - dp; // Grand Total: Total Harga + PPN - DP

            // Update fields in the form
            $('[name="ppn"]').val(ppn.toFixed(2)); // Display PPN
            $('[name="dp"]').val(dp.toFixed(2)); // Display DP
            $('[name="grand_total"]').val(grandTotal.toFixed(2)); // Display Grand Total
        }


        d
    </script>


    <script type="text/javascript">
        var save_method; // For save method string
        var table;
        $(document).ready(function() {
            // Initialize DataTable with AJAX request to fetch data
            table = $('#table').DataTable({
                "processing": true,
                "serverSide": true,
                "ajax": {
                    "url": "<?php echo site_url('faktur/ajax_list') ?>",
                    "type": "POST"
                },
                "columnDefs": [{
                    "targets": [-1], // Last column (Actions) should not be orderable
                    "orderable": false
                }],
            });
        });

        // Function to add new faktur
        function add_faktur() {
            save_method = 'add';
            $('#form')[0].reset(); // Reset form
            $('#modal_form').modal('show'); // Show modal
            $('.modal-title').text('Add Faktur');
        }

        // Function to edit existing faktur
        function edit_faktur(no_faktur) {
            save_method = 'update';
            $('#form')[0].reset(); // Reset form

            // Get the data of the faktur by ID via AJAX
            $.ajax({
                url: "<?php echo site_url('faktur/ajax_edit/') ?>/" + no_faktur, // Update the endpoint accordingly
                type: "GET",
                dataType: "JSON",
                success: function(data) {
                    // Populate the form with fetched data
                    $('[name="id"]').val(data.faktur.no_faktur);
                    $('[name="tgl_faktur"]').val(data.faktur.tgl_faktur);
                    $('[name="due_date"]').val(data.faktur.due_date);
                    $('[name="metode_bayar"]').val(data.faktur.metode_bayar);
                    $('[name="ppn"]').val(data.faktur.ppn);
                    $('[name="dp"]').val(data.faktur.dp);
                    $('[name="grand_total"]').val(data.faktur.grand_total);
                    $('[name="user"]').val(data.faktur.user);
                    $('[name="id_customer"]').val(data.faktur.id_customer);
                    $('[name="id_perusahaan"]').val(data.faktur.id_perusahaan);

                    // Populate the product details in the modal
                    var detailsHtml = '';
                    data.detail_faktur.forEach(function(item) {
                        detailsHtml += `
                        <tr>
                            <td>${item.id_produk}</td>
                            <td>${item.qty}</td>
                            <td>${item.price}</td>
                            <td><button type="button" class="btn btn-danger btn-sm" onclick="remove_detail(${item.id_detail_faktur})">Remove</button></td>
                        </tr>`;
                    });

                    $('#detail_faktur_table tbody').html(detailsHtml);
                    $('#modal_form').modal('show'); // Show modal with data
                    $('.modal-title').text('Edit Faktur');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error fetching data from ajax');
                }
            });
        }

        // Function to reload the DataTable
        function reload_table() {
            table.ajax.reload(null, false);
        }

        // Function to save or update faktur
        function save() {
            var url;
            if (save_method == 'add') {
                url = "<?php echo site_url('faktur/ajax_add') ?>"; // Adjust to the correct URL
            } else {
                url = "<?php echo site_url('faktur/ajax_update') ?>"; // Adjust to the correct URL
            }

            $.ajax({
                url: url,
                type: "POST",
                data: $('#form').serialize(), // Send form data
                dataType: "JSON",
                success: function(data) {
                    $('#modal_form').modal('hide');
                    reload_table();
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert('Error adding / updating data');
                }
            });
        }

        // Function to delete faktur
        function delete_faktur(no_faktur) {
            if (confirm('Are you sure you want to delete this data?')) {
                $.ajax({
                    url: "<?php echo site_url('faktur/ajax_delete') ?>/" + no_faktur, // Adjust to your endpoint
                    type: "POST",
                    dataType: "JSON",
                    success: function(data) {
                        $('#modal_form').modal('hide');
                        reload_table();
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        alert('Error deleting data');
                    }
                });
            }
        }

        // Function to remove product detail from the faktur
        function remove_detail(id_detail_faktur) {
            if (confirm('Are you sure you want to remove this product detail?')) {
                // Your logic to remove the detail product from the modal (can be via AJAX or just client-side removal)
                $('#detail_faktur_table tbody tr').each(function() {
                    var rowId = $(this).attr('data-id');
                    if (rowId == id_detail_faktur) {
                        $(this).remove(); // Remove the row
                    }
                });
            }
        }
    </script>


    <!-- Faktur Modal -->
    <div class="modal fade" id="modal_form" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Faktur Form</h3>
                </div>
                <div class="modal-body form">
                    <form action="#" id="form" enctype="multipart/form-data" class="form-horizontal">
                        <input type="hidden" value="" name="id" />
                        <div class="form-body">
                            <div class="form-group">
                                <label class="control-label col-md-3">No Faktur</label>
                                <div class="col-md-9">
                                    <input name="no_faktur" placeholder="No Faktur" class="form-control" type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Tanggal Faktur</label>
                                <div class="col-md-9">
                                    <input name="tgl_faktur" placeholder="Tanggal Faktur" class="form-control" type="date">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Due Date</label>
                                <div class="col-md-9">
                                    <input name="due_date" placeholder="Due Date" class="form-control" type="date">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Metode Bayar</label>
                                <div class="col-md-9">
                                    <input name="metode_bayar" placeholder="Metode Bayar" class="form-control" type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Customer</label>
                                <div class="col-md-9">
                                    <select name="id_customer" class='form-control' id="">
                                        <option value="">Pilih</option>
                                        <?php foreach ($customer as $key) { ?>
                                            <option value="<?= $key->id_customer ?>"><?= $key->nama_customer ?></option>
                                        <?php    } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Perusahaan</label>
                                <div class="col-md-9">
                                    <select name="id_perusahaan" class='form-control' id="">
                                        <option value="">Pilih</option>
                                        <?php foreach ($perusahaan as $key) { ?>
                                            <option value="<?= $key->id_perusahaan ?>"><?= $key->nama_perusahaan ?></option>
                                        <?php    } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3">Produk</label>
                                <div class="col-md-9">
                                    <!-- Button to add new product row -->
                                    <button type="button" class="btn btn-primary" onclick="addproduk()">Add Product</button>
                                </div>
                            </div>

                            <!-- Table to display products with direct input for product details -->
                            <h4>Produk</h4>
                            <table id="detail_faktur_table" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th>Quantity</th>
                                        <th>Harga</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id='detailfaktur'>
                                    <!-- Product details will go here dynamically -->
                                </tbody>
                            </table>

                            <!-- Other fields for total calculation -->
                            <div class="form-group">
                                <label class="control-label col-md-3">PPN</label>
                                <div class="col-md-9">
                                    <input name="ppn" readonly placeholder="PPN" class="form-control" type="number">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">DP</label>
                                <div class="col-md-9">
                                    <input name="dp" readonly placeholder="DP" class="form-control" type="number">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3">Grand Total</label>
                                <div class="col-md-9">
                                    <input name="grand_total" readonly placeholder="Grand Total" class="form-control" type="number">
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