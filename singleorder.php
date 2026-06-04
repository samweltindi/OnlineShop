<?php 
//display error 
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
include "db.php";
if(isset($_SESSION['user_id'])){
   if(isset($_GET['submit'])){
        $user_id = $_SESSION['user_id'];
        $product_quantity = $_GET['quantity'];
        $product_id = $_GET['product_id'];
        $price = $_GET['product_price'];
        $total_amount = $product_quantity*$price;
        $sql = "insert into single_order(user_id,product_id,product_quantity,total_amount) values('$user_id','$product_id','$product_quantity','$total_amount')";
        $result = mysqli_query($conn,$sql);
        if(!$result){
            echo "Error: {$conn->$sql}";
        }
        else{
            //updates the number of stock
            $payment_method="cashon";
            $order_id = mysqli_insert_id($conn);
            $sql_payment = "insert into payments(order_id,user_id,total_amount,payment_method) values('$order_id','$user_id','$total_amount','$payment_method')";
            $result_payment = mysqli_query($conn,$sql_payment);
            if(!$result_payment){
                echo "Error!:{$conn->error}";
            }
            $sql_update_stock = "update products set stock =stock-$product_quantity where id = '$product_id'";
            $result_stock = mysqli_query($conn,$sql_update_stock);
            echo "order added successfully!<a href='index.php'>buy more</a>";
            if(!$result_stock){
                echo "Error!:{$conn->error}";
            }
        }

        }
}
else{
    header("Location:index.php");
}
?>