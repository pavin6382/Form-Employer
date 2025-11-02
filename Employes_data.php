<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employeedb";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Delete Action
if (isset($_POST['delete_btn'])) {
    $delete_id = $_POST['delete_id'];
    $sql = "DELETE FROM employees WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();
}

// Insert Action
if (isset($_POST['save_btn'])) {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $address = $_POST['address'];

    // ✅ Convert DATE formats for DB insert
    $dob = !empty($_POST['dob']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['dob']))) : NULL;
    $from_date = !empty($_POST['from_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['from_date']))) : NULL;
    $to_date = !empty($_POST['to_date']) ? date('Y-m-d', strtotime(str_replace('/', '-', $_POST['to_date']))) : NULL;

    $email = $_POST['email'];
    $number = $_POST['number'];

    $image_name = null;
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        if (!is_dir('uploads')) { mkdir('uploads', 0777, true); }
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/' . $image_name);
    }

    $stmt = $conn->prepare("INSERT INTO employees (name, designation, address, dob, from_date, to_date, email, number, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $name, $designation, $address, $dob, $from_date, $to_date, $email, $number, $image_name);
    $stmt->execute();
    $stmt->close();
}
// Update Action with Image
if (isset($_POST['update_btn'])) {
    $update_id = $_POST['update_id'];
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $email = $_POST['email'];
    $number = $_POST['number'];

    // Handle image upload
    $imageName = $_POST['existing_image'] ?? null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        if(!is_dir($targetDir)) { mkdir($targetDir, 0777, true); }
        $imageName = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
    }

    $sql = "UPDATE employees SET name=?, designation=?, address=?, dob=?, from_date=?, to_date=?, email=?, number=?, image=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssssi", $name, $designation, $address, $dob, $from_date, $to_date, $email, $number, $imageName, $update_id);
    $stmt->execute();
    $stmt->close();
}
// ✅ Fetch selected row for editing
// If edit clicked, fetch employee row for prefilling
$editData = null;
if (isset($_POST['edit_btn'])) {
    $edit_id = $_POST['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result_edit = $stmt->get_result();
    $editData = $result_edit->fetch_assoc();
    $stmt->close();
}



// ✅ Display employees with formatted dates
$result = $conn->query("
SELECT id, name, designation, address,
DATE_FORMAT(dob, '%d-%m-%Y') AS dob,
DATE_FORMAT(from_date, '%d-%m-%Y') AS from_date,
DATE_FORMAT(to_date, '%d-%m-%Y') AS to_date,
email, number, image
FROM employees ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Saved Employees</title>
<style>
body {
    background: linear-gradient(5deg, #052c05, #0c3b3b);
    font-family: Arial, sans-serif;
    color: #000;
    height: 80rem;
}
h2 { text-align: center; color: #fff; }
table { width: 95%; margin: 20px auto; border-collapse: collapse; background: #fff; }
th, td { border: 1px solid #000; padding: 8px; text-align: center; }
#searchInput { padding: 8px; width: 300px; border-radius: 5px; border: 2px solid #7a8989; }
button { padding: 6px 12px; border-radius: 5px; border: none; cursor: pointer; background: #544e4e; color: #fff; }
button:hover { background: #7d7d7d; }
img { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; }
</style>
</head>
<body>

<h2>Saved Employees Data</h2>

<div style="text-align:center; margin:20px;">
    <input type="text" id="searchInput" placeholder="Search by Name..." onkeyup="liveSearch()">
    <button onclick="window.location.href=window.location.pathname">Show All</button>
</div>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Image</th>
    <th>Name</th>
    <th>Designation</th>
    <th>Address</th>
    <th>DOB</th>
    <th>From Date</th>
    <th>To Date</th>
    <th>Email</th>
    <th>Number</th>
    <th>Action</th>
</tr>
</thead>
<tbody id="employeeTable">
<?php
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()){
        echo "<tr>
                <td>{$row['id']}</td>
                <td>";
        if($row['image']) { echo "<img src='uploads/{$row['image']}'>"; }
        echo "</td>
                <td>{$row['name']}</td>
                <td>{$row['designation']}</td>
                <td>{$row['address']}</td>
                <td>{$row['dob']}</td>
                <td>{$row['from_date']}</td>
                <td>{$row['to_date']}</td>
                <td>{$row['email']}</td>
                <td>{$row['number']}</td>
                <td style='display:flex; justify-content:center; gap:5px;'>
                    <form method='GET' action='view_employee.php'>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <button type='submit'>View</button>
                    </form>
                    <form method='POST' action='index.php'>
    <input type='hidden' name='edit_id' value='{$row['id']}'>
    <button type='submit' name='edit_btn'>Edit</button>
</form>

                    <form method='POST' action='' onsubmit=\"return confirm('Are you sure to delete?');\">
                        <input type='hidden' name='delete_id' value='{$row['id']}'>
                        <button type='submit' name='delete_btn'>Delete</button>
                    </form>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='11'>No data found</td></tr>";
}
$conn->close();
?>
</tbody>
</table>

<script>
function liveSearch() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let rows = document.querySelectorAll("#employeeTable tr");
    rows.forEach(row => {
        let nameCell = row.cells[2];
        if (nameCell) {
            row.style.display = nameCell.innerText.toLowerCase().includes(input) ? "" : "none";
        }
    });
}
</script>
<a href="index.php">
    <button style="
      background:#2c3e50;
      color:white;
      padding:8px 14px;
      border:none;
      border-radius:6px;
      cursor:pointer;
      font-size:15px;
    ">
⬅ Back
    </button>
</a>

</body>
</html>
