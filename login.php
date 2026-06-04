<?php
require_once "db.php";
session_start();
if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "select * from users where email = '$email'";
    $result = mysqli_query($conn,$sql);
if($result->num_rows>0)
        {
            $row = mysqli_fetch_assoc($result);
            if($row['password'] == $password){
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_role'] = $row['role'];
                if($_SESSION['user_role'] == "Admin"){
                    header("Location: Admin/dashboard.php");
                }
                else{
                    header("Location: index.php");
                    exit();
                }

            }
            else{
                echo "Wrong password";
            }
        }
        else{
            echo "Please register!";
        }
}
/*
if(isset($_POST['submit'])){
    //input valiation and sanitization
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'];
    //Check for empty inputs
if(empty($email) || empty($password)){
    echo "Email and password are required.";
    exit();
}
//Prepared statement to prevent sql injection
    $sql = "select * from users where email = ?";
    $statement = mysqli_prepare($conn,$sql);
    if($statement){
        //bind parameters(s=string)
        mysqli_stmt_bind_param($statement,"s",$email);
        //execute the statement
        mysqli_stmt_execute($statement);
        //get the result
        $result = mysqli_stmt_get_result($statement);
        //checks if user exists
        if(mysqli_num_rows($result)>0){
            $row = mysqli_fetch_assoc($result);
            //verify if password using password_verify() for hashed password
            if(password_verify($password,$row['password'])){
                //regenerate session id to prevent session fixation
                session_regenerate_id(true);
                //store user data in session
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['user_email'] = $row['email'];
                $_SESSION['user_role'] = $row['role'];
                //redirect based on role 
                if($_SESSION['user_role'] === "Admin")
                    {
                        header("Location: Admin/dashboard.php");
                        exit();
                    }
                    elseif($_SESSION['user_role'] === "User"){
                        header("Location: userdashboard.php");
                        exit();
                    }
                    else{
                        header("Location: index.php");
                        exit();
                    }
            }else{
                //generate error message
                echo "Invalid email or password";
                header("Location: login.php");
                exit();
            }
            //close the statement
            mysqli_stmt_close($statement);
        }
        else{
            echo "Database error. Please try again later";
            header("Location: login.php");
            exit();
        }

    }
}*/
    
    
            

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
       /* .login{
            position: fixed;
            top: 35%;
            left: 35%;
            padding: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: darkgray;
        }
        .login input{
            display: block;
            border-radius: 15px 50px;
            margin-top: 10px;
            margin-bottom: 5px;
            padding: 10px;
        }
        .login a{
            color: darkgreen;
            margin-left: 5px;
        }
        .button{
            border: 2px solid darkblue;
            background-color: darkorange;
            width: 100%;
        }
            */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            max-width: 420px;
            width: 100%;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
            overflow: hidden;
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }
        
        .login-header h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .login-header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        .login-body {
            padding: 40px 30px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 14px;
        }
        
        .input-group {
            position: relative;
        }
        
        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        
        .input-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        
        .input-group input.error {
            border-color: #e74c3c;
        }
        
        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .error-message::before {
            content: "⚠️";
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            border-left: 4px solid #28a745;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .success-message::before {
            content: "✅";
        }
        
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .signup-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }
        
        .signup-link p {
            color: #666;
            font-size: 14px;
        }
        
        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            margin-left: 5px;
            transition: color 0.3s ease;
        }
        
        .signup-link a:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .forgot-password {
            text-align: right;
            margin-top: -15px;
            margin-bottom: 20px;
        }
        
        .forgot-password a {
            color: #999;
            text-decoration: none;
            font-size: 12px;
            transition: color 0.3s ease;
        }
        
        .forgot-password a:hover {
            color: #667eea;
        }
        
        @media (max-width: 480px) {
            .login-header {
                padding: 30px 20px;
            }
            
            .login-header h1 {
                font-size: 28px;
            }
            
            .login-body {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <!--
    <div class="login">
    <form action="login.php" method="post">
        <input type="email" name="email" placeholder="Enter your email here" reguired>
        <input type="password" name="password" placeholder="Enter your password here">
        <input class="button" type="submit" name="submit" value="login">
        <p>Don't Registered yet! <a href="register.php">Sign up</a></p>
    </form>
    </div>
-->
      <div class="login-container">
        <div class="login-header">
            <h1>Welcome Back! 👋</h1>
            <p>Login to your account</p>
        </div>
        
        <div class="login-body">
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">📧 Email Address</label>
                    <div class="input-group">
                        <input type="email" id="email" name="email" 
                               placeholder="Enter your email here"
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                               required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">🔒 Password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" 
                               placeholder="Enter your password here"
                               required>
                    </div>
                </div>
                
                <div class="forgot-password">
                    <a href="forgot_password.php">Forgot password?</a>
                </div>
                
               <!-- <button type="submit" name="login" class="login-btn">Login →</button> -->
                <input class="login-btn" type="submit" name="submit" value="login">
                
                <div class="signup-link">
                    <p>Don't have an account? <a href="register.php">Sign up now</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>