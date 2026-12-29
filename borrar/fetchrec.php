
<?php
include"dbcon.php";
$result = $conn->query("SELECT * FROM ventas");
$customers = $result->fetch_all(MYSQLI_ASSOC);
$data = array();
foreach($result as $row)
{
    $sub_array = array();
    $sub_array[] = $row['id'];
    $sub_array[] = $row['id_cliente'];
    $sub_array[] = $row['A1'];
        $sub_array[] = $row['T1'];
    $data[] = $sub_array;
}
$output = array(
    'data'      =>   $data
);
echo json_encode($output);
?>
