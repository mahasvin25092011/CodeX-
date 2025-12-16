<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $mobile  = htmlspecialchars(trim($_POST['mobile']));
    $address = htmlspecialchars(trim($_POST['address']));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile </title>
    <link rel="icon" type="image/png" href="photos\logo.png">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f6fc;
        }

        .box {
            width: 90%;
            max-width: 500px;
            margin: 50px auto;
            justify-content: center;
            background: #ffffff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #28a745;
            margin-bottom: 20px;
        }

        .row {
            display: flex;
            justify-content: space-between;
            background: #f8f9fa;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .label {
            font-weight: bold;
            color: #007bff;
        }

        .value {
            color: #333;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            text-decoration: none;
            background: #007bff;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
        }

        .back a:hover {
            background: #0056b3;
        }
    </style>
</head>

<body >

<div class="box">
    <h2> Profile Updated Successfully</h2>

    <div class="row">
        <div class="label">Name</div>
        <div class="value"><?php echo $name; ?></div>
    </div>

    <div class="row">
        <div class="label">Email</div>
        <div class="value"><?php echo $email; ?></div>
    </div>

    <div class="row">
        <div class="label">Mobile</div>
        <div class="value"><?php echo $mobile; ?></div>
    </div>

    <div class="row">
        <div class="label">Address</div>
        <div class="value"><?php echo $address; ?></div>
    </div>

    <div class="back">
        <a href="customer.html"> Edit Profile</a>
        <a href="home.html">Go back</a>
    </div>
</div>

</body>
</html>

