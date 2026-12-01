<?php
    include "includes/db.php";
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $products = $pdo->query("SELECT * FROM products")->fetchAll();
    $product = $stmt->fetch();
    if (!$product) { # is there a valid product ID being requested? if not, go to error page
        header("Location: error.php");
        exit;
    }
    $title = $product['name'] . " | The Wrecka Stow"; # find product name and put it in page title
    $dir = ""; #  directory for style.css and asset linking
    include "includes/header.php";
?>
            <div class="row">
                <div class="detail-view">
                    <div class="img-container">
                        <img id="large" src="images/<?php echo $product['image']; ?>.jpg" alt="<?php echo $product['name'] ?>"><!--find image and product title for alt in db-->
                        <div class="thumbs">
                            <img class="thumb" src="images/<?php echo $product['image']; ?>.jpg" alt="<?php echo $product['name'] ?>, photo 1">
                            <img class="thumb" src="images/<?php echo $product['image']; ?>-2.jpg" alt="<?php echo $product['name'] ?>, photo 2">
                            <img class="thumb" src="images/<?php echo $product['image']; ?>-3.jpg" alt="<?php echo $product['name'] ?>, photo 3">
                        </div>
                    </div>
                    <script>
                        const large = document.getElementById("large");
                        const thumbs = document.querySelectorAll(".thumb");

                        for (const thumb of thumbs) {
                            thumb.addEventListener("click", function () {
                                large.src = thumb.src;
                            });
                        }
                    </script>
                    <div class="detail-info">
                        <h2><?php echo $product['name'] ?></h2>
                        <p class="price">&euro; <?php echo number_format($product['price'], 2, ',', '.'); ?></p><!--find price in db and format to Dutch standard-->
                        <p class="description"><?php echo $product['description'] ?></p>
                        <strong>Track Listing</strong>
                        <div class="tracklist-container">
                            <?php echo $product['tracklist'] ?><!--find track listing from db. bit lazy so i put html into the db for formatting purposes-->
                        </div>
                        <a href="purchase.php?id=<?php echo $product['id']; ?>" class="buy-btn">Buy Now</a><!--send product ID to purchase form-->
                    </div>
                </div>
            </div>

            <div class="other-products-box">
                <h3 class="center">Other Products</h3>
                <div class="row"><!--list all other products again-->
                    <?php foreach ($products as $product) { ?>
                        <div class="product">
                            <img src="images/<?php echo $product['image']; ?>.jpg" alt="<?php echo $product['name']; ?>">
                            <h3><?php echo $product['name'] ?></h3>
                            <div class="product-footer">
                                <p class="price">&euro; <?php echo number_format($product['price'], 2, ',', '.'); ?></p>
                                <a href="detail.php?id=<?php echo $product['id']; ?>" class="view-btn">View</a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
<?php include "includes/footer.php"; ?>