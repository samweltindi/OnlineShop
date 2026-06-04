<?php
//display error(disable on a production server)
error_reporting(E_ALL);
ini_set('display_errors',1);
require_once "db.php";
$errors = [];
$success = "";
if(isset($_POST['submit'])){
    //sanitize and validate input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $role = "User";
    if(empty($name)){
        $errors[] = "Name is required";
    }
    if(empty($email)){
        $errors[] = "Email is required";
    }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
      $errors[] = "Invalid email format";
    }
    if(empty($password)){
        $errors[]="Password is required";
    }
    elseif(strlen($password) < 8){
        $errors[] ="Password must be at least 8 characters";
    }
    if(empty($phone)){
        $errors[] = "Phone number is required";
    }elseif(!preg_match('/\+?[0-9\s\-]{7,20}$/',$phone)){
        $errors[] ="Invalid phone number format";
    }
    if(empty($address)){
        $errors[] = "Address is required";
    }
    //checking for dublicate email
    if(empty($errors)){
        $checkStmt = $conn->prepare("select id from users where email = ?");
        $checkStmt->bind_param("s",$email);
        $checkStmt->execute();
        $checkStmt->store_result();
        if($checkStmt->num_rows>0){
            $errors[] = "An account with this email already exists";
        }
        $checkStmt->close();
    }
    
    //Hash the password and insert the data
    if(empty($errors)){
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        //prepared statement
        $statement = $conn->prepare("Insert into users(name,email,password,phone,address,role) values(?,?,?,?,?,?)");
        $statement->bind_param("ssssss",$name,$email,$hashedPassword,$phone,$address,$role);
        if($statement->execute()){
            $success = "Account registered successfully!<a href='login.php'>Login here</a>.";
        }
        else{
            //log the real error server side, show generic message to user
            error_log("Registration to database error: ".$statement->error);
            $errors[] = "Something went wrong. Please try again later.";
        }
        $statement->close();

    }
  $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="w idth=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="register.css">
</head>
<body>
    <a class="shoplink" href="index.php">Shop</a>
    <div class="container">
        <h1>Create Account</h1>
        <div class="subtitle">Join us today!</div>
        
        <form action="register.php" method="post">
            <div class="form-group"> 
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name here..." required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email here...">
            </div>
            <div class="form-group">
                <label>Password *</label>
                <input type="password" name="password" placeholder="Enter password here" required>
            </div>
            <div class="form-group">
                <label>Phone number *</label>
                <input type="tel" name="phone" placeholder="Enter your phone number"  required>
            </div>
            <div class="form-group">
                <label>Address *</label>
                <textarea name="address" rows="3" style="width: 100%; padding:10px;border:2px solid #e0e0e0; border-radius:5px; font-family:inherit;"
                placeholder="Enter your address here" ></textarea>
            </div>
        <button type="submit" name="submit">Register Now</button>
    <div class="login-link">
    Already have an account? <a href="login.php">Login here</a>
    </div>   
    </form>
    
    </div>
</body>
</html>