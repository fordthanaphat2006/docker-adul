<?php
include("./conn.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบบริหารงานบุคคล</title>
    <link rel="stylesheet" href="./assets/bootstrap-5.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="./assets/icons-1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="./assets/datatable/datatables.min.css">
    <link rel="shortcut icon" href="./favicon.ico" type="image/x-icon">
</head>

<body>
<div id="msg"></div>
    <div class="container text-center mt-3">
        <div class="row">
            <div class="col-md-3 col-lg-3">
                <?php require_once("./sidebar.php");   ?>
            </div>
            <div class="col-md-9 col-lg-9">
                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-12 text-start">
                        <h1 class="text-center">ข้อมูล คำนำหน้า prefix</h1>
                        <button id="btnAdd" type="button" class="btn btn-primary my-2 btn-sm" data-bs-toggle="modal"
                            data-bs-target="#prefixModal"><i class="bi bi-floppy2"></i> เพิ่มคำนำหน้า</button>
                        <table id="prefixTable" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>รายละเอียด</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bootstrap modal -->
    <div class="modal fade" id="prefixModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-center">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalLabel">เพิ่ม ข้อมูล</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="prefixForm">
                    <div class="modal-body">
                        <input type="hidden" id="prefixId">
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">คำนำหน้า</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="prename" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">บันทึก</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- bootstrap modal -->
    <script src="./assets/datatable/jquery-3.7.1.js"></script>
    <script src="./assets/bootstrap-5.3.7/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/datatable/dataTables.js"></script>

    <script>
        const modal = new bootstrap.Modal(document.getElementById('prefixModal'));
        let table;
        $(document).ready(function() {

            const modalheader = $('#prefixModal .modal-header');

            $('#btnAdd').click(() => {
                $('#prefixForm')[0].reset();
                $('#prefixId').val('');
                $('#ModalLabel').html('<i class="bi bi-floppy2"></i> เพิ่มข้อมูล');
                modalheader.removeClass('bg-warning').addClass('bg-success text-white');
                modalheader.find('.btn-close').addClass('btn-close-white');
                modal.show();
            });
            $('#prefixTable tbody').on('click', '.btnEdit', function() {
                const row = table.row($(this).parents('tr')).data();
                $('#prefixId').val(row.preid);
                $('#prename').val(row.prename);
                $('#ModalLabel').html('<i class="bi bi-pencil-square"></i> แก้ไขข้อมูล');
                modalheader.removeClass('bg-success').addClass('bg-warning');
                modalheader.find('.btn-close').removeClass('btn-close-white');
                modal.show();
            });
            $('#prefixTable tbody').on('click', '.btnDel', function() {
                const id = $(this).data('id');
                if (confirm('ต้องการลบข้อมูลนี้ใช่หรือไม่ ?')) {

                    fetch(`./api/prefix.php?id=${id}`, {
                            method: 'DELETE'
                        })
                        .then(res => res.json())
                        .then(res => {
                            alert('ลบข้อมูลเรียบร้อย?');
                            table.ajax.reload();
                        })
                        .catch(err => console.error(err));
                }
            });
            $('#prefixForm').submit(function(e) {
                e.preventDefault();
                const data = {
                    id: $('#prefixId').val() || null,
                    prename: $('#prename').val()
                };
                const method = data.id ? 'PUT' : 'POST';
                const url = data.id ? `./api/prefix.php?id=${data.id}` : './api/prefix.php';
                fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(data)
                    })
                    .then(res => res.json())
                    .then(res => {
                        modal.hide();
                        table.ajax.reload();
                    })
                    .catch(err => {
                        document.getElementById("#msg").innerHTML = err.message;
                    });
            });
            table = $('#prefixTable').DataTable({
                "processing": true,
                "serverSide": false,
                "ajax": {
                    "url": "./api/prefix.php",
                    "dataSrc": "data"
                },
                "columns": [{
                        "data": null,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        },
                        className: 'text-center'
                    },

                    {
                        "data": "prename"
                    },
                    {
                        "data": null,
                        render: function(data) {
                            return `<button class = "btn btn-sm btn-warning btnEdit" data-id = "${data.preid}" > <i class = "bi bi-pencil-square" > </i></button >
                                    <button class = "btn btn-sm btn-danger btnDel" data-id = "${data.preid}" > <i class = "bi bi-trash" > </i></button >
                                    `;
                        },
                        className: 'text-center'
                    }

                ],
                language: {
                    url: './assets/datatable/th.json',
                },
            })
        })
    </script>
</body>

</html>