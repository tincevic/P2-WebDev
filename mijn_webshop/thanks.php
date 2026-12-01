<?php
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['product_id'])) { # if the page is accessed directly (so not via POST), return back to homepage
        header("Location: index.php");
        exit;
    }

    include "includes/db.php";
    $dir = ""; # directory for style.css and asset linking
    $title = "Thank You! | The Wrecka Stow"; # page title

    $name = htmlspecialchars($_POST['Firstname'] ?? '');
    $amount = (int) ($_POST['Amount'] ?? 1);

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_POST['product_id'] ?? 0]);
    $product = $stmt->fetch();

    include "includes/header.php"; # merge it all into one PHP block
?>
            <h2>Thank you, <?php echo $name; ?>!</h2><!--return name submitted in form-->
            <p>Your purchase of <strong><?php echo $product['name']; ?></strong> has been received.</p><!--return product purchased in form-->
            
            <?php $total = $amount * $product['price']; ?><!--calculate total based on product price * amount of what product was purchased-->
            <p>
                Amount: <?php echo htmlspecialchars($amount); ?><br>
                Total: &euro; <?php echo number_format($total, 2, ',', '.'); ?>
            </p>
        </div> <!--end of content-->
<?php include "includes/footer.php"; ?>