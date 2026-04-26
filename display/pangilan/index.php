<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panggilan</title>
</head>
<body>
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
    <?php
                }
            }
        }
    ?>
</body>
</html>