<?php
//display error 
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include "../db.php";
if(isset($_SESSION['user_id'])){
    //fetching categories from the database
    if($_SESSION['user_role'] == "Admin"){
    $sql = "select * from single_order";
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
                <th>User id</th>
                <th>Product id</th>
                <th>Quantity</th>
                <th>Total amount</th>
                
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)){?>
            <tr>
                <td><?php echo $row['user_id'];?></td>
                <td><?php echo $row['product_id'];?></td>
                <td><?php echo $row['product_quantity'];?></td>
                <td><?php echo $row['total_amount'];?></td>
                
            </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>