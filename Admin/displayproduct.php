<?php
//display error 
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include "../db.php";
if(isset($_SESSION['user_id'])){
    //fetching categories from the database
    if($_SESSION['user_role'] == "Admin"){
    $sql = "select * from products";
    $result = mysqli_query($conn,$sql);
    
            if(!$result){
                echo "Error!: {$conn->error}";
            }
            else{
                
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
        }
       table{
        width: 100%;
        border:none;
        margin-left: 200px;

       }
       th{
        border-top: 4px solid darkblue;
       }
       tr,th,td{
        padding: 10px;
        text-align: center;
        border-bottom: 2px solid blue;
       }
       td{
        background-color: lightblue;
       }
       .update{
        background-color: lightgreen;
        text-decoration: none;
        padding: 10px;
       }
       .delete{
        background-color: lightcoral;
        text-decoration: none;
        padding: 10px;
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
    <table>
        <thead>
            <tr>
                <th>Product title</th>
                <th>Product description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Image</th>
                <th>Category name</th>
                <th>Action</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)){?>
            <tr>
                <td><?php echo $row['name'];?></td>
                <td><?php echo $row['description'];?></td>
                <td><?php echo $row['price'];?></td>
                <td><?php echo $row['stock'];?></td>
                <td><img src="../image/<?php echo $row['image']; ?>" alt=""></td>
                <td><?php echo $row['category_name'];?></td>
                <td><a class="update" href="updateproduct.php?product_id=<?php echo $row['id'];?>">Update</a></td>
                <td><a class="delete" href="deleteproduct.php?product_id=<?php echo $row['id'];?>">Delete</a></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>