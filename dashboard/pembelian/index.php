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
        $nama_pembeli = mysqli_real_escape_string($db, $_POST['nama_pembeli']);

        $query = "INSERT INTO pembelian (nama_pembeli) VALUES ('$nama_pembeli')";
        mysqli_query($db, $query);
        $id_pembelian = mysqli_insert_id($db);

        foreach ($_POST['jumlah'] as $id_menu => $jumlah) {
            $jumlah = (int)$jumlah;
            $id_menu = (int)$id_menu;

            if ($jumlah > 0) {
                $query = "INSERT INTO pesanan (id_pembelian, id_menu, jumlah) VALUES ('$id_pembelian', '$id_menu', '$jumlah')";
                mysqli_query($db, $query);
            }
        }

        header("Location: /CRUD/dashboard/pembelian/");
        exit;
    }

    if (isset($_POST['action']) && $_POST['action'] == 'edit') {
        $id_pem = mysqli_real_escape_string($db, $_POST['id']);
        $p_value = mysqli_real_escape_string($db, $_POST['p_value']);
        $query = "UPDATE pembelian SET progress='$p_value' WHERE id='$id_pem'";
        mysqli_query($db, $query);
        header("Location: /CRUD/dashboard/pembelian/");
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pembelian | <?php echo htmlspecialchars($_SESSION['username']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Dashboard Pembelian</h1>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 gap-4" style="width: 100vh;">

        <?php
            $sql = "SELECT * FROM pembelian";
            $result = mysqli_query($db, $sql);
            $row = mysqli_num_rows($result);

            if($row > 0) {
                while($r = mysqli_fetch_array($result)) {
                    $datetime = explode(' ', $r['created_at']);
                    $date = $datetime[0];
                    $time = $datetime[1];
                    if($r['progress'] != 3) {
        ?>
        <div class="col">
            <div class="card" style="width: 18rem; height: fit-content;">
                <div class="card-header d-flex justify-content-between">
                    In Name : <?php echo $r['nama_pembeli'];?>
                    <?php
                        if($r['progress'] == 0) {
                            echo '<span class="badge rounded-pill text-bg-danger">Not Ready</span>';
                        } elseif($r['progress'] == 1) {
                            echo '<span class="badge rounded-pill text-bg-warning">Pending</span>';
                        } elseif($r['progress'] == 2) {
                            echo '<span class="badge rounded-pill text-bg-success">Ready</span>';
                        }
                    ?>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <p class="card-text">
                            ID: <?php echo $r['id'];?> <br>
                            Date: <?php echo $date; ?> <br>
                            Time: <?php echo $time; ?>
                        </p>
                    </li>
                    <li class="list-group-item">
                        <table style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $id_pem = $r['id'];
                                    $sql_pes = "SELECT pesanan.*, menu.nama_menu, menu.harga_menu FROM pesanan LEFT JOIN menu ON pesanan.id_menu=menu.id WHERE id_pembelian='$id_pem'";
                                    $result_pes = mysqli_query($db, $sql_pes);
                                    $row_pes = mysqli_num_rows($result_pes);
                                    $total = 0;

                                    if($row_pes > 0) {
                                        while($r_pes = mysqli_fetch_array($result_pes)) {
                                            $subtotal = $r_pes['harga_menu'] * $r_pes['jumlah'];
                                            $total += $subtotal;
                                ?>
                                <tr>
                                    <td><?php echo $r_pes['nama_menu']; ?></td>
                                    <td><?php echo $r_pes['jumlah']; ?></td>
                                    <td><?php echo rupiah($subtotal); ?></td>
                                </tr>
                                <?php
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                    </li>
                    <li class="list-group-item">
                        <h5 class="card-title">Total : <?php echo rupiah($total); ?></h5>
                    </li>
                </ul>
                <div class="card-footer">
                    <?php
                        if($r['progress'] == 0) {
                            echo '
                                <form action="index.php" method="POST">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="id" value="' . $r["id"] . '">
                                    <input type="hidden" name="p_value" value="1">
                                    <button type="submit" class="btn btn-primary">Process</button>
                                </form>
                            ';
                        } elseif($r['progress'] == 1) {
                            echo '
                                <form action="index.php" method="POST">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="id" value="' . $r["id"] . '">
                                    <input type="hidden" name="p_value" value="2">
                                    <button type="submit" class="btn btn-success">Done</button>
                                </form>
                            ';
                        } elseif($r['progress'] == 2) {
                            echo '
                                <form action="index.php" method="POST">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="id" value="' . $r["id"] . '">
                                    <input type="hidden" name="p_value" value="3">
                                    <button type="submit" class="btn btn-danger">Clear</button>
                                </form>
                            ';;
                        }
                    ?>
                </div>
            </div>
        </div>
        <?php
                    }
                }
            }
        ?>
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
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Insert Pembelian</h1>
                    </div>
                    <div class="modal-body">
                        <div class="d-grid gap-0 row-gap-2">
                            <input type="text" name="nama_pembeli" class="form-control" placeholder="Nama Pembeli" aria-label="Nama Pembeli" aria-describedby="basic-addon1" required>
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Nama Menu</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Jumlah</th>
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
                                            <input type="number" name="jumlah[<?php echo $r['id']; ?>]" class="form-control" placeholder="Jumlah" min="0" value="0">
                                        </td>
                                    </tr>
                                    <?php
                                            }
                                        }
                                    ?>
                                </tbody>
                            </table>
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
</body>
</html>