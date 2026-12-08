<?php
    $title = "The Wrecka Stow";
    $dir = ""; # directory for style.css and asset linking

    include "includes/db.php";

    $products = $pdo->query("SELECT * FROM products")->fetchAll(); # fetch all products from database

    include "includes/header.php";
?>
            <div class="row"> <!--this row contains all the products. generate one div for each product and read from db-->
                <?php foreach ($products as $product) { ?>
                <div class="product">
                    <div class="flip">
                        <div class="flip-inside">
                            <div class="front">
                                <div class="product-image">
                                    <img src="images/<?php echo $product['image']; ?>.jpg" alt="<?php echo $product['name']; ?>">
                                </div>
                                <h3><?php echo $product['name'] ?></h3>
                                <div class="product-footer">
                                    <p class="price">&euro; <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
                                </div>
                            </div>
                            <div class="back">
                                <h3><?php echo $product['name'] ?></h3>
                                <p><?php echo $product['description'] ?></p>
                                <div class="product-footer">
                                    <p class="price">&euro; <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
                                    <a href="detail.php?id=<?php echo $product['id']; ?>" class="view-btn">View</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>    
        </div>
<?php include "includes/footer.php"; ?>