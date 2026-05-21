<?php

namespace PHPMaker2021\Xixitivi;

require 'path/to/your/database/connection.php'; 
require 'path/to/your/functions.php'; 
?>
<?php
function customFormatDate($dateString) {
    $timestamp = strtotime($dateString);
    return date("d-m-Y H:i:s", $timestamp);
}
$inactiveCCTV = "
    SELECT
        m.*,
        l.STATUS,
        l.TIME
    FROM
        mst_cctv m
        LEFT JOIN (
            SELECT
                a.*
            FROM
                log_cctv a
            WHERE
                a.id = (SELECT MAX(b.id) FROM log_cctv b WHERE b.id_cctv = a.id_cctv)
        ) l ON m.id = l.id_cctv
    WHERE l.status = 0"; 

$inactiveCCTVData = ExecuteRows($inactiveCCTVQuery);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Inactive</title>
        <link href="./assets/css/paper-dashboard.css?v=2.0.1" rel="stylesheet" />
        <link href="./assets/css/bootstrap.min.css" rel="stylesheet" />
        <body>
        <div class="container">
    <h5>Inactive CCTV Data</h5>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>NVR Name</th>
                <th>CCTV Name</th>
                <th>CCTV IP</th>
                <th>CCTV Status</th>
                <th>Last Update</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($inactiveCCTVs as $inactiveCCTV): ?>
                <tr>
                    <td><?= $inactiveCCTV['nvr_name'] ?></td>
                    <td><?= $inactiveCCTV['cctv_name'] ?></td>
                    <td><?= $inactiveCCTV['cctv_ip'] ?></td>
                    <td><?= $inactiveCCTV['cctv_status']?>
                    <span class='badge badge-pill badge-danger'>Inactive</span></td>
                    <td><?= $inactiveCCTV['last_update'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
        </body>
    </head>
</html>

