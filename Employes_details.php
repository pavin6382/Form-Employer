<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employeedb";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

// Fetch names for dropdown
$nameResult = $conn->query("SELECT id, name FROM employees ORDER BY name ASC");

// Delete Action
if (isset($_POST['delete_btn'])) {
    $id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM employees WHERE id=?");
    $stmt->bind_param("i",$id);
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

// View selected employee
$employeeData = null;
if (isset($_POST['view']) && !empty($_POST['employee_id'])) {
    $id = $_POST['employee_id'];
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employeeData = $result->fetch_assoc();
    $stmt->close();
}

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

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Employees Details</title>
<link rel="stylesheet" href="style1.css">
<style>
body { font-family: Arial; text-align:center; padding:20px; }
h2 { color:#ffffff; }
form { margin:20px; }
select, button { padding:5px 10px; font-size:14px; }
table { margin:20px auto; border-collapse: collapse; width:90%; }
th, td { border:1px solid #393232ff; padding:8px; text-align:left; }
th { background:black; color:white; }
button { cursor:pointer; }
img { width:60px; height:60px; object-fit:cover; border-radius:4px; }
</style>
</head>
<body>

<h2>Employees Details</h2>

<form method="post" enctype="multipart/form-data">
    <label>Select Employee:</label>
    <select name="employee_id" required>
        <option value="">-- Choose Name --</option>
        <?php
        if ($nameResult->num_rows>0){
            while($row=$nameResult->fetch_assoc()){
                $sel = (isset($_POST['employee_id']) && $_POST['employee_id']==$row['id']) ? 'selected' : '';
                echo "<option value='{$row['id']}' $sel>{$row['name']}</option>";
            }
        }
        ?>
    </select>
    <button type="submit" name="view">Submit</button>
</form>

<?php if ($employeeData){ ?>
<table>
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
<tr>
    <td><?= $employeeData['id'] ?></td>
    <td>
        <?php if(!empty($employeeData['image'])): ?>
            <img src="uploads/<?= $employeeData['image'] ?>" alt="Employee Image">
        <?php else: ?>
            N/A
        <?php endif; ?>
    </td>
    <td><?= htmlspecialchars($employeeData['name']) ?></td>
    <td><?= htmlspecialchars($employeeData['designation']) ?></td>
    <td><?= htmlspecialchars($employeeData['address']) ?></td>
    <td><?= $employeeData['dob'] ?></td>
    <td><?= $employeeData['from_date'] ?></td>
    <td><?= $employeeData['to_date'] ?></td>
    <td><?= htmlspecialchars($employeeData['email']) ?></td>
    <td><?= htmlspecialchars($employeeData['number']) ?></td>
    <td style="display:flex; gap:5px;">
        <form method='GET' action='view_employee.php'>
            <input type='hidden' name='id' value="<?= $employeeData['id'] ?>">
            <button type='submit' name='view_btn'>View</button>
        </form>
        <form method="post" action="index.php">
            <input type="hidden" name="edit_id" value="<?= $employeeData['id'] ?>">
            <button type="submit" name='edit_btn'>Edit</button>
        </form>
        <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure to delete?');">
            <input type="hidden" name="delete_id" value="<?= $employeeData['id'] ?>">
            <button type="submit" name="delete_btn">Delete</button>
        </form>
    </td>
</tr>
</table>
<?php } ?>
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
