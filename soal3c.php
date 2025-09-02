
<?php
 
$keyword = $_GET['keyword'] ?? "";

 
$sql = "SELECT p.id, p.nama, p.alamat, h.hobi
        FROM person p
        LEFT JOIN hobi h ON p.id = h.person_id";

if ($keyword != "") {
    $keyword = $conn->real_escape_string($keyword);
    $sql .= " WHERE p.nama LIKE '%$keyword%'
              OR p.alamat LIKE '%$keyword%'
              OR h.hobi LIKE '%$keyword%'";
}

$sql .= " ORDER BY p.id";

$result = $conn->query($sql);


$data = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        if (!isset($data[$id])) {
            $data[$id] = [

                'id' => $row['id'],
                'nama' => $row['nama'],
                'alamat' => $row['alamat'],
                'hobi' => []
            ];
        }
        if ($row['hobi']) {
            $data[$id]['hobi'][] = $row['hobi'];
        }
    }
}
?>