<?php 
//error display
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include "../db.php";
if(isset($_SESSION['user_id'])){
    //fetching categories from the database
    $sql1 = "select * from categories";
    $result1 = mysqli_query($conn,$sql1);
    if($_SESSION['user_role'] == "Admin"){
     if(isset($_POST['submit']))
        {
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $stock = $_POST['stock'];
            $image =$_FILES['image']['name'];
            $temp_location = $_FILES['image']['tmp_name'];
            $upload_location = "../image/";
            $category_name = $_POST['category_name'];
            $sql = "insert into products(name,description,price,stock,image,
            category_name) values('$name','$description','$price','$stock','$image','$category_name')";
            $result = mysqli_query($conn,$sql);
            if(!$result){
                echo "Error!: {$conn->error}";
            }
            else{
                echo "product added successfully!";
                //moving the image from temporary location to the server
                move_uploaded_file($temp_location,$upload_location.$image);
            }
        }
    }
    else{
        echo "go for user dashboard";
    }

}
else{
    header("Location: ../index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
       .dashboard_sidebar{
    
        position: fixed;
        top: 0;
        background-color: darkcyan;
        width: 200px;
        height: 100%;
       }
       .dashboard_sidebar ul li{
        list-style: none;
        text-align: center;
        
        
       }
       .dashboard_sidebar ul li a{
        text-decoration: none;
        color: white;
        display: block;
        padding: 10px;
       }
       .dashboard_sidebar ul li a:hover{
        background-color: black;
}
.dashboard_main{
    position: relative;
   padding: 30px;
   margin-top: 10px;
   left: 45%;
}
.dashboard_main input{
    display: block;
    margin: 10px;
    padding: 20px;
    border-left: lightcoral; 
    
    border-radius: 15px 50px;

}
.dashboard_main textarea{
    display: block;
    margin: 10px;
    padding: 20px;
    width: 30%;
    border-radius: 15px 50px;
}
.dashboard_main select{
    display: inline-block;
    margin: 10px;
    padding: 20px;
    border-radius: 15px 50px;

}
.button{
    width: 15%;
    background-color: green;
    border-radius: 15px 50px;
    border-left: 2px solid lightcoral;
    border-right: 2px solid lightcoral;
}
    </style>
</head>
<body>
    <div class="dashboard_sidebar">
        <ul>
            <li><a href="AddProduct.php">Add product</a></li>
            <li><a href="displayproduct.php">View products</a></li>
            <li><a href="vieworders.php">View orders</a></li>
            <li><a href="../logout.php">logout</a></li>
        </ul>

    </div>
    <div class="dashboard_main">
        <form action="AddProduct.php" method="post" enctype="multipart/form-data">
            <input type="text" name="name" placeholder="Enter product name" required>
            <textarea name="description" placeholder="Enter description"></textarea>
            <input type="number" name="price" placeholder="Enter price here!">
             <input type="number" name="stock" placeholder="Enter stock number">
             <h2>Upload image here!</h2>
             <input type="file" name="image">
             
            <select name="category_name"> 
                <?php while($row = mysqli_fetch_assoc($result1)) {?>
                <option value="<?php echo $row['name']; ?>"> <?php echo $row['name']; ?></option>
                <?php } ?>
            </select>
            
            <input class="button" type="submit" name="submit" value="add product">
        </form>

    </div>
</body>
</html>