<?php
ini_set('display error', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include('connect.php');
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid ID provided.");
}

$id = intval($_GET['id']);
//fetch record
$sql = "SELECT * FROM registration WHERE id = $id LIMIT 1";
$query = mysqli_query($conn, $sql);
if (!$query) {
    die("Query Error: " . mysqli_error($conn));

}
$data = mysqli_fetch_assoc($query);
if (!$data) {
    die("Record not found for ID: $id");
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Slip - <?php echo $data['fullname']; ?></title>
<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 40px;
        }

        .slip-box {
            width: 420px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 25px;
        }

        p {
            font-size: 16px;
            margin: 10px 0;
        }

        p strong {
            width: 140px;
            display: inline-block;
            color: #34495e;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background: #007bff;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        @media print {
            button {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
            .slip-box {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>

<div class="slip-box">
    <h2>Registration Slip</h2>

    <p><strong>ID:</strong> <?php echo $data['id']; ?></p>
    <p><strong>Name:</strong> <?php echo $data['name']; ?></p>
    <p><strong>Email:</strong> <?php echo $data['email']; ?></p>
    <p><strong>Phone:</strong> <?php echo $data['phone']; ?></p>
    <p><strong>Organization:</strong> <?php echo $data['organization']; ?></p>
    <p><strong>Ticket:</strong> <?php echo $data['ticket']; ?></p>

    <button onclick="window.print()">Print Slip</button>
</div>

</body>
</html>

    
</head>
 
</html>

