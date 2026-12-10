<?php
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['product_id'])) { # if the page is accessed directly (so not via POST), return back to homepage
        header("Location: index.php");
        exit;
    }

    include "includes/db.php";
    $dir = ""; # directory for style.css and asset linking
    $title = "Thank You! | The Wrecka Stow"; # page title

    $name = htmlspecialchars($_POST['Firstname'] ?? '');
    $surname = htmlspecialchars($_POST['Surname'] ?? '');
    $email = htmlspecialchars($_POST['E-mail'] ?? '');
    $amount = (int) ($_POST['Amount'] ?? 1);
    $product_id = (int) $_POST['product_id'];
    if ($amount < 1 || $amount > 10 || !isset($_POST['Terms'])) { # error validation
        header("Location: error.php");
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_POST['product_id'] ?? 0]);
    $product = $stmt->fetch();
    if (!$product) { # check if product was sent. if not, send user to error page
        header("Location: error.php");
        exit;
    }

    $total = $amount * $product['price']; # calculate total based on product price * amount of what product was purchased
    $stmt = $pdo->prepare("INSERT INTO purchases (product_id, firstname, surname, email, amount) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $product_id,
        $name,
        $surname,
        $email,
        $amount,
    ]);

    include "includes/header.php"; # merge it all into one PHP block
?>
            <h2>Thank you, <?php echo $name; ?>!</h2><!--return name submitted in form-->
            <?php
                $colors = ['#ff4757', '#ffa502', '#2ed573', '#1e90ff', '#ff6b81', '#a55eea', '#eccc68'];
            ?>

            <div class="confetti">
                <?php for ($i = 0; $i < 50; $i++): ?>
                    <?php
                        $left = rand(0, 100);
                        $duration = rand(3, 5); // 2.5s tot 6.5s
                        $delay = (rand(0, 5)); // 0s tot -5.0s zodat confetti direct op het scherm zichtbaar is
                        $color = $colors[array_rand($colors)];
                    ?>
                    <span style="left: <?= $left ?>%; background-color: <?= $color ?>; animation-duration: <?= $duration ?>s; animation-delay: <?= $delay ?>s;"></span>
                <?php endfor; ?>
            </div>
            <p class="princefont">Your purchase of <?php echo $product['name']; ?> has been received.</p><!--return product purchased in form. using custom font since one of the products has it-->
            
            <p>
                Amount: <?php echo htmlspecialchars($amount); ?><br>
                Total: &euro; <?php echo number_format($total, 2, ',', '.'); ?>
            </p>
        </div> <!--end of content-->
<?php include "includes/footer.php"; ?>