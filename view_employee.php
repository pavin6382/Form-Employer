<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employeedb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();
    $stmt->close();
} else {
    die("Invalid Request!");
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employee Details</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #0c3b3b, #052c05);
    color: #fff;
    text-align: center;
    padding: 30px;
}
.card {
    text-align:center;
    background: #fff;
    color: #000;
    width: 400px;
    margin: 50px auto;
    padding: 45px 30px;
    border-radius: 15px;
    box-shadow: 0 0 15px rgba(0,0,0,0.03);
    text-align: left;
}
.card img {
    display: block;
    margin: 0 auto;
    width: 140px;
    height: 140px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #0c3b3b;
    cursor: pointer;
}
h1 {
    text-align: center;
    color: #fff;
}
h2 {
    color: #052c05;
    text-align: center;
    margin-top: 15px;
}
.info {
    margin-top: 20px;
    padding-left:6rem;
}
.info p {
    font-size: 17px;
    margin: 12px 0;
    line-height: 1.6;
    display: block;
}
.info strong {
    color: #0c3b3b;
    font-weight: bold;
}
button {
    display: block;
    width: 100%;
    background: #2c3e50;
    color: white;
    padding: 10px 0;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    margin-top: 20px;
}
button:hover {
    background: #34495e;
}

/* Modal Styles */
#imgModal {
    display: none;
    position: fixed;
    z-index: 1000;
    left:0;
    top:0;
    width:100%;
    height:100%;
    overflow:auto;
    background-color: rgba(0,0,0,0.9);
}
#modalImg {
    display: block;
    margin: 50px auto;
    max-width: 90%;
    max-height: 90%;
    border-radius: 10px;
}
#closeModal {
    position: absolute;
    top:20px;
    right:35px;
    color:white;
    font-size:40px;
    font-weight:bold;
    cursor:pointer;
}
</style>
</head>
<body>
    
<h1> Data view</h1>
<div class="card">
    <?php if ($employee): ?>
        <?php if ($employee['image']): ?>
            <img id="empImg" src="uploads/<?php echo $employee['image']; ?>" alt="Employee Image">
        <?php else: ?>
            <img id="empImg" src="https://via.placeholder.com/150" alt="No Image">
        <?php endif; ?>
      
        <h2><?php echo htmlspecialchars($employee['name']); ?></h2>
        <div class="info">
            <p><strong>Designation:</strong> <?php echo htmlspecialchars($employee['designation']); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($employee['address']); ?></p>
            <p><strong>Date of Birth:</strong> <?php echo htmlspecialchars($employee['dob']); ?></p>
            <p><strong>From Date:</strong> <?php echo htmlspecialchars($employee['from_date']); ?></p>
            <p><strong>To Date:</strong> <?php echo htmlspecialchars($employee['to_date']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($employee['email']); ?></p>
            <p><strong>Number:</strong> <?php echo htmlspecialchars($employee['number']); ?></p>
        </div>
        <a href="Employes_details.php"><button>⬅ Back</button></a>
    <?php else: ?>
        <p>No Employee Found!</p>
        <a href="Employes_details.php"><button>⬅ Back</button></a>
    <?php endif; ?>
</div>

<!-- Modal HTML -->
<div id="imgModal">
    <span id="closeModal">&times;</span>
    <img id="modalImg">
</div>

<script>
const img = document.getElementById("empImg");
const modal = document.getElementById("imgModal");
const modalImg = document.getElementById("modalImg");
const close = document.getElementById("closeModal");

img.onclick = function(){
    modal.style.display = "block";
    modalImg.src = this.src;
}
close.onclick = function(){
    modal.style.display = "none";
}
// click anywhere outside image closes modal
modal.onclick = function(e){
    if(e.target === modal){
        modal.style.display = "none";
    }
}
</script>

</body>
</html>
