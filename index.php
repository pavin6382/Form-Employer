<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employeedb";

// Connect
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

// === Insert New Employee ===
if (isset($_POST['save_btn'])) {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $email = $_POST['email'];
    $number = $_POST['number'];

    // Image Upload
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $image_name = time().'_'.$_FILES['image']['name'];
        if(!is_dir('uploads')){ mkdir('uploads', 0777, true); }
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$image_name);
    }

    $stmt = $conn->prepare("INSERT INTO employees (name, designation, address, dob, from_date, to_date, email, number, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssss", $name, $designation, $address, $dob, $from_date, $to_date, $email, $number, $image_name);
    $stmt->execute();
    $stmt->close();
}

// === Update Employee ===
if (isset($_POST['update_btn'])) {
    $id = $_POST['update_id'];
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $address = $_POST['address'];
    $dob = $_POST['dob'];
    $from_date = $_POST['from_date'];
    $to_date = $_POST['to_date'];
    $email = $_POST['email'];
    $number = $_POST['number'];

    // Check if new image uploaded
    $image_name = $_POST['existing_image'] ?? '';
    if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
        $image_name = time().'_'.$_FILES['image']['name'];
        if(!is_dir('uploads')){ mkdir('uploads', 0777, true); }
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$image_name);
    }

    $stmt = $conn->prepare("UPDATE employees SET name=?, designation=?, address=?, dob=?, from_date=?, to_date=?, email=?, number=?, image=? WHERE id=?");
    $stmt->bind_param("sssssssssi", $name, $designation, $address, $dob, $from_date, $to_date, $email, $number, $image_name, $id);
    $stmt->execute();
    $stmt->close();
}

// === Fetch Employee for Editing ===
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

// === Import CSV to DB ===
if(isset($_POST['import_csv'])){
    if(isset($_FILES['csv_file'])){
        $file = $_FILES['csv_file']['tmp_name'];

        function convertDate($dateStr) {
            $dateObj = DateTime::createFromFormat('d-m-Y', $dateStr);
            return $dateObj ? $dateObj->format('Y-m-d') : null;
        }

        if(($handle = fopen($file,"r")) !== FALSE){
            $row = 0;
            while(($data = fgetcsv($handle,1000,",")) !== FALSE){
                if($row==0){ $row++; continue; } // Skip Heading

                $name = $data[0];
                $designation = $data[1];
                $address = $data[2];
                $dob = convertDate($data[3]);
                $from_date = convertDate($data[4]);
                $to_date = convertDate($data[5]);
                $email = $data[6];
                $number = $data[7];

                $stmt = $conn->prepare("INSERT INTO employees 
                (name, designation, address, dob, from_date, to_date, email, number) 
                VALUES (?,?,?,?,?,?,?,?)");

                $stmt->bind_param("ssssssss",$name,$designation,$address,$dob,$from_date,$to_date,$email,$number);
                $stmt->execute();
                $stmt->close();
                $row++;
            }
            fclose($handle);
            echo "<p style='color:green; text-align:center;'>✅ CSV Data Imported Successfully!</p>";
        }
    }
}
// header("Location: home.html");
// exit;

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employees Form</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="Employer_form">
    <h1>Welcome Employers</h1>

    <!-- CSV Import -->
    <form method="post" enctype="multipart/form-data" style="margin-bottom:20px; text-align:center;">
        <input type="file" name="csv_file" accept=".csv" required>
        <button type="submit" name="import_csv">Import CSV</button>
    </form>

    <form id="empForm" method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="update_id" value="<?= $editData['id'] ?? '' ?>">
        <input type="hidden" name="existing_image" value="<?= $editData['image'] ?? '' ?>">

        <input type="text" name="name" placeholder="Enter Your Name" value="<?= $editData['name'] ?? '' ?>" required><br>

        <select name="designation" required>
            <option value="" disabled <?= empty($editData) ? 'selected' : '' ?>>Designation</option>
            <option <?= ($editData['designation'] ?? '')=='Mobile Developer'?'selected':'' ?>>Mobile Developer</option>
            <option <?= ($editData['designation'] ?? '')=='Web Developer'?'selected':'' ?>>Web Developer</option>
            <option <?= ($editData['designation'] ?? '')=='Digital Marketing'?'selected':'' ?>>Digital Marketing</option>
        </select><br>

        <textarea name="address" placeholder="Enter Your Address" required><?= $editData['address'] ?? '' ?></textarea><br>
        <input type="date" name="dob" value="<?= $editData['dob'] ?? '' ?>" required><br>

        <!-- NEW: From & To Dates -->
        <label>From Date:</label><br>
        <input type="date" name="from_date" value="<?= $editData['from_date'] ?? '' ?>" required><br>
        <label>To Date:</label><br>
        <input type="date" name="to_date" value="<?= $editData['to_date'] ?? '' ?>" required><br>

        <input type="email" name="email" placeholder="Enter Your Email" value="<?= $editData['email'] ?? '' ?>" required><br>
        <input type="number" name="number" placeholder="Enter Your Number" value="<?= $editData['number'] ?? '' ?>" required><br>

        <!-- Image Upload -->
        <input type="file" id="image" name="image" accept="image/*" onchange="validateImage(this)">
        <small id="imgError" style="color:red; display:none;">⚠️ Not supported image size (use passport-size photo)</small>

        <script>
        document.getElementById('image').addEventListener('change', function() {
            const file = this.files[0];
            const errorMsg = document.getElementById('imgError');
            errorMsg.style.display = 'none';

            if (file) {
                const img = new Image();
                img.src = URL.createObjectURL(file);

                img.onload = function() {
                    const width = img.width;
                    const height = img.height;
                    if (width === 934 && height === 1280) {
                        errorMsg.style.display = 'none';
                    } else {
                        errorMsg.style.display = 'block';
                        document.getElementById('image').value = "";
                    }
                    URL.revokeObjectURL(img.src);
                };
            }
        });
        </script>

        <?php if($editData){ ?>
            <button type="submit" name="update_btn">Update</button>
        <?php } else { ?>
            <button type="submit" name="save_btn">Save</button>
        <?php } ?>
        <button type="reset">Clear</button>
    </form>
</div>

<div style="text-align: center; margin-top: 20px;">
    <a href="Employes_data.php"><button type="button">Employees Data</button></a>
    <form action="Employes_details.php" method="get" style="display:inline;">
        <button type="submit">Employees Details</button>
    </form>
</div>
<a href="home.html"><button><--Back</button></a>
</body>
</html>
