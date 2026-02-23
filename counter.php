<?php
$counter_dir = __DIR__ . "/counter";
$counter_file = $counter_dir . "/counter.txt";

if (!is_dir($counter_dir)) {
    mkdir($counter_dir, 0755, true);
}


if (!file_exists($counter_file)) {
    file_put_contents($counter_file, "0");
}


$count = (int) file_get_contents($counter_file);


$count++;

file_put_contents($counter_file, $count, LOCK_EX);


$display_count = str_pad($count, 6, "0", STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบนับผู้เข้าชม</title>
    <link rel="stylesheet" href="css/counter.css">
</head>

<body>

    <div class="counter-wrapper">
        <div class="counter-box">
            👁 ผู้เข้าชมเว็บไซต์ :
            <span><?php echo $display_count; ?></span>
        </div>
    </div>

</body>

</html>