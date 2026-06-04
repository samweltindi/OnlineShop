<?php 
//display error(disable on a production server)
error_reporting(E_ALL);
ini_set('display_errors',1);
//session start
session_start();
//include database connection
require_once "db.php";
//fetch all categories
$sql_category = "select * from categories order by name asc";
$result_category = mysqli_query($conn,$sql_category);
//check if query succeeded
if(!$result_category){
  error_log("category query failed: ".mysqli_error($conn));
  $result_category = false;
}
//handles category filter with prepared statement
$category_name = null;
$result_product_category = null;
if(isset($_GET['category_name'])){
  $category_name = trim($_GET['category_name']);
  //using prepared statement to prevent SQL injection
  $sql_product_category = "select * from products where category_name =? and stock > 0";
  $statement = mysqli_prepare($conn,$sql_product_category);
  mysqli_stmt_bind_param($statement,"s",$category_name);
  mysqli_stmt_execute($statement);
  $result_product_category = mysqli_stmt_get_result($statement);
}
else{
$sql_product_category = "select * from products where stock > 0";
$result_product_category = mysqli_query($conn, $sql_product_category);
}
//check product query result
if(!$result_product_category){
  error_log("product query failed: ".mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>African Heritage Store | Premium Quality Products</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <div class="header-container">
        <div class="logo">
            <a href="index.php">🛍️ <span>African Heritage</span></a>
        </div>
        
        <nav class="category-nav">
            <?php while($row_category = mysqli_fetch_assoc($result_category)){ ?>
                <a href="index.php?category_name=<?php echo urlencode($row_category['name']); ?>">
                    <?php echo htmlspecialchars($row_category['name']); ?>
                </a>
            <?php } ?>
        </nav>
        
        <div class="user-nav">
            <?php if(!isset($_SESSION['user_id'])){ ?>
                <a href="login.php">Login</a>
                <a href="register.php">Sign up</a>
            <?php } else { ?>
                <a href="userdashboard.php">Dashboard</a>
                <a href="logout.php">Logout</a>
            <?php } ?>
        </div>
    </div>
</header>

<section class="hero">
    <h1>Discover African Excellence</h1>
    <p>Handcrafted quality products | Authentic designs | Worldwide shipping</p>
</section>

<main class="main">
    <h2 class="section-title">Featured Products</h2>
    
    <div class="products-grid">
        <?php if(mysqli_num_rows($result_product_category) > 0){ ?>
            <?php while($row_product_category = mysqli_fetch_assoc($result_product_category)){ ?>
                <div class="product-card">
                    <img class="product-image" 
                         src="image/<?php echo htmlspecialchars($row_product_category['image']); ?>" 
                         alt="<?php echo htmlspecialchars($row_product_category['name']); ?>">
                    
                    <div class="product-info">
                        <h3 class="product-title"><?php echo htmlspecialchars($row_product_category['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars($row_product_category['description']); ?></p>
                        <span class="product-stock">📦 In stock: <?php echo $row_product_category['stock']; ?></span>
                        <div class="product-price">
                            KSh <?php echo number_format($row_product_category['price'], 2); ?>
                            <small>KES</small>
                        </div>
                        
                        <?php if(isset($_SESSION['user_id'])){ ?>
                            <form action="singleorder.php" method="get">
                                <input type="number" name="product_id" value="<?php echo $row_product_category['id']; ?>" hidden>
                                <input type="number" name="product_price" value="<?php echo $row_product_category['price']; ?>" hidden>
                                <input type="number" 
                                       name="quantity" 
                                       class="quantity-input"
                                       placeholder="Quantity" 
                                       min="1" 
                                       max="<?php echo $row_product_category['stock']; ?>"
                                       required>
                                <input type="submit" name="submit" class="buy-btn" value="🛒 Add to cart"> 
                            </form>
                        <?php } else { ?>
                            <a href="login.php" class="buy-btn">🔒 Login to Buy</a>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="no-products">
                <p>No products available at the moment. Please check back later!</p>
            </div>
        <?php } ?>
    </div>
</main>

<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> African Heritage Store. All rights reserved.</p>
    <p style="margin-top: 0.5rem; font-size: 0.8rem;">Premium quality products from Africa</p>
</footer>

</body>
</html>