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

    <div class="container text-center mt-3">
        <div id="msg"></div>
        <div class="row">
            <div class="col-md-3 col-lg-3">
                <?php require_once("./sidebar.php");   ?>
            </div>
            <div class="col-md-9 col-lg-9">
                <div class="row justify-content-center">
                    <div class="col-md-12 col-lg-12 text-start">
                        <h1 class="text-center">ข้อมูล employee</h1>
                        <button id="btnAdd" type="button" class="btn btn-primary my-2 btn-sm" data-bs-toggle="modal"
                            data-bs-target="#empModal"><i class="bi bi-floppy2"></i> เพิ่มลูกค้า</button>
                        <table id="employeesTable" class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ลำดับ</th>
                                    <th>คำนำหน้า</th>
                                    <th>ชื่อ</th>
                                    <th>สกุล</th>
                                    <th>email</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- bootstrap modal -->
    <div class="modal fade" id="empModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-center">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ModalLabel">เพิ่ม ข้อมูล</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="employeeForm">
                    <div class="modal-body">
                        <input type="hidden" id="employeeId">
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">คำนำหน้า</label>
                            <div class="col-sm-9">
                                <select class="form-select" id="pre_toid">
                                    <?php

                                    $stmt = $dbh->prepare("SELECT * FROM tbprefix");
                                    $stmt->execute();
                                    $res = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                    foreach ($res as $row) {
                                        echo "<option value=" . $row['preid'] . ">" . $row['prename'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">ชื่อ</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="first_name" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">สกุล</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="last_name" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-2 col-form-label">email</label>
                            <div class="col-sm-10">
                                <input type="email" class="form-control" id="email_address" required>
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
        const modal = new bootstrap.Modal(document.getElementById('empModal'));
        let table;
        $(document).ready(function() {

            const modalheader = $('#empModal .modal-header');

            $('#btnAdd').click(() => {
                $('#employeeForm')[0].reset();
                $('#employeeId').val('');
                $('#ModalLabel').html('<i class="bi bi-floppy2"></i> เพิ่มข้อมูล');
                modalheader.removeClass('bg-warning').addClass('bg-success text-white');
                modalheader.find('.btn-close').addClass('btn-close-white');
                modal.show();
            });
            $('#employeesTable tbody').on('click', '.btnEdit', function() {
                const row = table.row($(this).parents('tr')).data();
                $('#employeeId').val(row.id);
                $('#pre_toid').val(row.pre_toid);
                $('#first_name').val(row.first_name);
                $('#last_name').val(row.last_name);
                $('#email_address').val(row.email_address);
                $('#ModalLabel').html('<i class="bi bi-pencil-square"></i> แก้ไขข้อมูล');
                modalheader.removeClass('bg-success').addClass('bg-warning');
                modalheader.find('.btn-close').removeClass('btn-close-white');
                modal.show();
            });
            $('#employeesTable tbody').on('click', '.btnDel', function() {
                const id = $(this).data('id');
                if (confirm('ต้องการลบข้อมูลนี้ใช่หรือไม่ ?')) {

                    fetch(`./api/employee.php?id=${id}`, {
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
            $('#employeeForm').submit(function(e) {
                e.preventDefault();
                const data = {
                    id: $('#employeeId').val() || null,
                    pre_toid: $('#pre_toid').val(),
                    first_name: $('#first_name').val(),
                    last_name: $('#last_name').val(),
                    email_address: $('#email_address').val()
                };
                const method = data.id ? 'PUT' : 'POST';
                const url = data.id ? `./api/employee.php?id=${data.id}` : './api/employee.php';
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
                        document.getElementById("msg").innerHTML = err.message;
                    });
            });
            table = $('#employeesTable').DataTable({
                "processing": true,
                "serverSide": false,
                "ajax": {
                    "url": "./api/employee.php",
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
                        "data": "first_name"
                    },
                    {
                        "data": "last_name"
                    },
                    {
                        "data": "email_address"
                    },
                    {
                        "data": null,
                        render: function(data) {
                            return `<button class = "btn btn-sm btn-warning btnEdit"
                                            data-id = "${data.id}" > <i class = "bi bi-pencil-square" > </i></button >
                                            <button class = "btn btn-sm btn-danger btnDel"
                                            data-id = "${data.id}" > <i class = "bi bi-trash"> </i></button >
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