<?php
    include("../../config.php");
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header("Location: /CRUD/");
        exit;
    }

    function rupiah($angka){
        $hasil_rupiah = "Rp " . number_format($angka,2,',','.');
        return $hasil_rupiah;
    }

    if (isset($_POST['action']) && $_POST['action'] == 'insert') {
        $nama_menu = mysqli_real_escape_string($db, $_POST['nama_menu']);
        $harga_menu = mysqli_real_escape_string($db, $_POST['harga_menu']);
        $query = "INSERT INTO menu (nama_menu, harga_menu) VALUES ('$nama_menu', '$harga_menu')";
        mysqli_query($db, $query);
        header("Location: /CRUD/dashboard/menu/");
    }
    
    if (isset($_POST['action']) && $_POST['action'] == 'edit') {
        $id_menu = mysqli_real_escape_string($db, $_POST['id']);
        $nama_menu = mysqli_real_escape_string($db, $_POST['nama_menu']);
        $harga_menu = mysqli_real_escape_string($db, $_POST['harga_menu']);
        $query = "UPDATE menu SET nama_menu='$nama_menu', harga_menu='$harga_menu' WHERE id='$id_menu'";
        mysqli_query($db, $query);
        header("Location: /CRUD/dashboard/menu/");
    }

    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $id_menu = mysqli_real_escape_string($db, $_POST['id']);
        $query = "DELETE FROM menu WHERE id='$id_menu'";
        mysqli_query($db, $query);
        header("Location: /CRUD/dashboard/menu/");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Menu | <?php echo htmlspecialchars($_SESSION['username']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Dashboard Menu</h1>
    <div class="container-table">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Nama Menu</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    $sql = "SELECT * FROM menu";
                    $result = mysqli_query($db, $sql);
                    $row = mysqli_num_rows($result);

                    $no = 1;

                    if($row > 0) {
                        while($r = mysqli_fetch_array($result)) {
                ?>
                <tr>
                    <th scope="row"><?php echo $no++; ?></th>
                    <td><?php echo $r['nama_menu'] ?></td>
                    <td><?php echo rupiah($r['harga_menu']) ?></td>
                    <td>
                        <button onclick="openEdit(<?php echo $r['id']; ?>, `<?php echo addslashes(htmlspecialchars($r['nama_menu'])); ?>`, <?php echo $r['harga_menu']; ?>)" type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit">Edit</button>
                        <button onclick="openDelete(<?php echo $r['id']; ?>, `<?php echo addslashes(htmlspecialchars($r['nama_menu'])); ?>`)" type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete">Delete</button>
                    </td>
                </tr>
                <?php
                        }
                    }
                ?>
            </tbody>
        </table>
    </div>
    <br>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalInsert">Insert Data</button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

    <!-- modal -->
    <div id="modalInsert" class="modal fade" tabindex="-1" aria-labelledby="modalInsertLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="index.php" method="POST">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Insert Menu</h1>
                    </div>
                    <div class="modal-body">
                        <div class="d-grid gap-0 row-gap-2">
                            <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu" aria-label="Nama Menu" aria-describedby="basic-addon1" required>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_menu" class="form-control" placeholder="Harga Menu" aria-label="Harga Menu" aria-describedby="basic-addon1" min="1" value="1000" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="action" id="formAction" value="insert">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modalEdit" class="modal fade" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="index.php" method="POST">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Menu</h1>
                    </div>
                    <div class="modal-body">
                        <div class="d-grid gap-0 row-gap-2">
                            <input type="text" name="nama_menu" class="form-control" placeholder="Nama Menu" aria-label="Nama Menu" aria-describedby="basic-addon1" id="editName" required>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga_menu" class="form-control" placeholder="Harga Menu" aria-label="Harga Menu" aria-describedby="basic-addon1" min="1" id="editHarga" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="action" id="formAction" value="edit">
                        <input type="hidden" name="id" id="editId">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modalDelete" class="modal fade" tabindex="-1" aria-labelledby="modalDeleteLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="index.php" method="POST">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Menu</h1>
                    </div>
                    <div class="modal-body">
                        <p>Apakah kamu yakin ingin menghapus <span id="deleteName"></span></p>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="action" id="formAction" value="delete">
                        <input type="hidden" name="id" id="deleteId">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Confirm Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEdit(id, name, harga) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editHarga').value = harga;
        }

        function openDelete(id, nama) {
            document.getElementById('deleteId').value = id;
            document.getElementById('deleteName').innerText = nama;
        }
    </script>
</body>
</html>