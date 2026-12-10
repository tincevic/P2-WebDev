<?php
    include "includes/db.php";
    $id = $_GET['id'] ?? 0;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $products = $pdo->query("SELECT * FROM products")->fetchAll();
    $product = $stmt->fetch();
    if (!$product) { # is there a valid product ID being requested? if not, send user to error page
        header("Location: error.php");
        exit;
    }
    $title = "Purchasing " . $product['name'] . " | The Wrecka Stow"; # find product name and put it in page title
    $dir = ""; # directory for style.css and asset linking
    include "includes/header.php";
?>
            <h2>Purchasing: <?php echo $product['name']; ?></h2><!--return product name from db-->

            <form action="thanks.php" method="post" class="formulier"><!--when form is submitted, go to thanks.php-->
                <input type="hidden" name="product_id" value="<?php echo$product['id']; ?>">
                <div class="field">
                    <label for="Firstname">First name:</label>
                    <input type="text" id="Firstname" name="Firstname" placeholder="Prince" required>
                </div>
                <div class="field">
                    <label for="Surname">Surname:</label>
                    <input type="text" id="Surname" name="Surname" placeholder="Rogers Nelson" required>
                </div>
                <div class="field">
                    <label for="E-mail">E-mail:</label>
                    <input type="email" id="E-mail" name="E-mail" placeholder="prince@3121.com" required>
                </div>
                <div class="field">
                    <label for="Amount">Amount:</label>
                    <input type="number" id="Amount" name="Amount" placeholder="1" min="1" max="10"required><!--bar user from purchasing more than 10 or less than 1-->
                </div>
                <div class="field">
                    <input type="checkbox" id="Terms" name="Terms" required>
                    <label for="Terms">I agree to the terms and conditions</label>
                </div>
                <div class="field check">
                    <input type="submit" value="Submit" class="button"><!--submit button; sends form data to thanks.php-->
                </div>
            </form>
        </div> <!--end of content-->
<?php include "includes/footer.php"; ?>