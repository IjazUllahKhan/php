<?php
include 'db.php';

$limit = 5;
$page = isset($_POST['page']) ? $_POST['page'] : 1;
$start = ($page - 1) * $limit;
$search = isset($_POST['search']) ? $_POST['search'] : "";

// SEARCH CONDITION
$where = "";
if($search != ""){
    $where = "WHERE name LIKE '%$search%' OR email LIKE '%$search%'";
}

// MAIN QUERY (DESC ORDER)
$res = $conn->query("SELECT * FROM users $where ORDER BY id DESC LIMIT $start,$limit");

echo "<table class='table table-bordered table-hover'>
<tr class='table-dark'>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Position</th>
<th>Action</th>
</tr>";

while($row = $res->fetch_assoc()){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['name']}</td>
<td>{$row['email']}</td>
<td>{$row['phone']}</td>
<td>{$row['position']}</td>
<td>
<button class='btn btn-warning btn-sm editBtn'
data-id='{$row['id']}'
data-name='{$row['name']}'
data-email='{$row['email']}'
data-phone='{$row['phone']}'
data-position='{$row['position']}'>Edit</button>

<button class='btn btn-danger btn-sm deleteBtn' data-id='{$row['id']}'>Delete</button>
</td>
</tr>";
}

echo "</table>";

// TOTAL COUNT (FIXED)
$totalData = $conn->query("SELECT COUNT(*) as total FROM users $where")->fetch_assoc();
$total = $totalData['total'];

$pages = ceil($total / $limit);

// PAGINATION WITH ACTIVE CLASS
echo "<nav><ul class='pagination justify-content-center'>";

for($i = 1; $i <= $pages; $i++){
    $active = ($i == $page) ? "active" : "";

    echo "<li class='page-item $active'>
    <a href='#' class='page-link' data-page='$i'>$i</a>
    </li>";
}

echo "</ul></nav>";
?>