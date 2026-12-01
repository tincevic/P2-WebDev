<?php
    http_response_code(404);
    $title = "Not Found | The Wrecka Stow";
    $dir = "";

    include "includes/db.php";

    $products = $pdo->query("SELECT * FROM products")->fetchAll();

    include "includes/header.php";
    
?>
    <h2>Page not found!</h2>
    <p>The page you were looking for doesn't exist (anymore). Check the link again, or <a href="index.php">go back to the home page</a>.</p>
<?php include "includes/footer.php"; ?>

<!-- !!!! NOT DONE !!!! -->