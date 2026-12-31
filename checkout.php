
<?php
include("dbc.php");
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: register.php");
    exit;
}

$user = $_SESSION["username"];
$subtotal = 0;
$address = "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FireBun | Checkout</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --red: #e6392f;
            --red-dark: #c52b23;
            --black: #222222;
            --muted: #777777;
            --bg: #f7f7f5;
            --white: #ffffff;
            --border: #ececea;
            --green: #21865b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--black);
            min-height: 100vh;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* NAVBAR */

        .navbar {
            height: 76px;
            padding: 0 7%;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            color: var(--red);
            font-size: 29px;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .logo span {
            color: var(--black);
        }

        .back-link {
            color: #555;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .back-link:hover {
            color: var(--red);
        }

        /* PAGE INTRO */

        .page-heading {
            max-width: 1100px;
            margin: 0 auto;
            padding: 42px 24px 30px;
        }

        .eyebrow {
            color: var(--red);
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .page-heading h1 {
            font-size: clamp(29px, 4vw, 39px);
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -1.3px;
        }

        .page-heading h1 span {
            color: var(--red);
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 9px;
        }

        /* MAIN LAYOUT */

        .checkout-container {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto 65px;
            padding: 0 24px;
            display: grid;
            grid-template-columns: minmax(0, 1.5fr) minmax(300px, 0.85fr);
            gap: 25px;
            align-items: start;
        }

        .left-column,
        .right-column {
            min-width: 0;
        }

        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 5px 24px rgba(0, 0, 0, 0.025);
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 19px;
            margin-bottom: 8px;
            border-bottom: 1px solid var(--border);
        }

        .step-number {
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #fff0ee;
            color: var(--red);
            font-size: 12px;
            font-weight: 800;
        }

        .card-heading h2 {
            font-size: 16px;
            font-weight: 700;
        }

        .card-subtitle {
            color: var(--muted);
            font-size: 11px;
            margin-top: 2px;
        }

        /* ORDERED PRODUCTS */

        .products-list {
            max-height: 440px;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 4px;
        }

        .products-list::-webkit-scrollbar {
            width: 5px;
        }

        .products-list::-webkit-scrollbar-thumb {
            background: #d6d6d3;
            border-radius: 10px;
        }

        .product {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px 0;
            border-bottom: 1px solid #f0efed;
        }

        .product:last-child {
            border-bottom: none;
        }

        .product-image {
            width: 76px;
            height: 76px;
            flex-shrink: 0;
            overflow: hidden;
            border-radius: 12px;
            background: #f3f0ec;
        }

        .product-image img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            flex: 1;
            min-width: 0;
        }

        .product-info h3 {
            font-size: 13px;
            font-weight: 700;
            line-height: 1.5;
            overflow-wrap: anywhere;
        }

        .product-info p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .product-price {
            color: var(--red);
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        .empty-message {
            padding: 25px 0;
            color: var(--muted);
            font-size: 13px;
        }

        /* DELIVERY DETAILS */

        .delivery-info {
            background: #faf9f7;
            border: 1px solid #f0efec;
            border-radius: 12px;
            padding: 20px;
        }

        .info-row {
            margin-bottom: 18px;
        }

        .info-row:last-child {
            margin-bottom: 0;
        }

        .info-label {
            display: block;
            color: var(--muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        /* BILL SUMMARY */

        .bill-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin: 17px 0;
            color: var(--muted);
            font-size: 12px;
        }

        .bill-row span:last-child {
            color: var(--black);
            font-weight: 600;
            white-space: nowrap;
        }

        .bill-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-top: 19px;
            margin-top: 21px;
            border-top: 1px dashed #d9d7d2;
            font-size: 15px;
            font-weight: 800;
        }

        .bill-total span:last-child {
            color: var(--red);
            font-size: 23px;
            white-space: nowrap;
        }

        .currency {
            font-size: 11px;
            font-weight: 500;
        }

        /* PAYMENT */

        .payment-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 17px;
            margin: 20px 0;
            border: 1px solid #f2d9d4;
            background: #fff8f6;
            border-radius: 12px;
        }

        .payment-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .payment-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: #ffe8e3;
            font-size: 20px;
        }

        .payment-box h3 {
            font-size: 12px;
            font-weight: 700;
        }

        .payment-box p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        .payment-label {
            background: #ffe5e0;
            color: var(--red-dark);
            padding: 6px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
        }

        /* CONFIRM ORDER */

        .confirm-btn {
            display: block;
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 10px;
            background: var(--red);
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s,
                        box-shadow 0.2s;
        }

        .confirm-btn:hover {
            background: var(--red-dark);
            transform: translateY(-2px);
            box-shadow: 0 7px 18px rgba(230, 57, 47, 0.18);
        }

        .confirm-btn:focus-visible {
            outline: 3px solid #f4aaa4;
            outline-offset: 3px;
        }

        .secure-note {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            margin-top: 15px;
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            line-height: 1.7;
        }

        .secure-note span {
            color: var(--green);
            font-weight: 800;
        }

        /* FOOTER */

        footer {
            padding: 23px 20px;
            text-align: center;
            background: var(--white);
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 11px;
        }

        footer span {
            color: var(--red);
            font-weight: 800;
        }

        /* TABLET */

        @media (max-width: 800px) {
            .checkout-container {
                grid-template-columns: minmax(0, 1fr);
                max-width: 650px;
            }

            .right-column {
                display: flex;
                flex-direction: column;
            }
        }

        /* MOBILE */

        @media (max-width: 480px) {
            .navbar {
                height: 65px;
                padding: 0 5%;
            }

            .logo {
                font-size: 25px;
            }

            .back-link {
                font-size: 11px;
            }

            .page-heading {
                padding: 30px 18px 25px;
            }

            .page-heading h1 {
                font-size: 29px;
            }

            .checkout-container {
                padding: 0 13px;
                margin-bottom: 35px;
            }

            .card {
                padding: 18px 15px;
                border-radius: 13px;
                margin-bottom: 16px;
            }

            .card-heading h2 {
                font-size: 14px;
            }

            .product {
                gap: 11px;
            }

            .product-image {
                width: 61px;
                height: 61px;
            }

            .product-info h3 {
                font-size: 12px;
            }

            .product-price {
                font-size: 12px;
            }

            .bill-total span:last-child {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->

    <header class="navbar">
        <a href="index.php" class="logo">Fire<span>Bun.</span></a>
        <a href="index.php" class="back-link">← Continue Shopping</a>
    </header>

    <!-- PAGE HEADING -->

    <section class="page-heading">
        <div class="eyebrow">Almost there!</div>
        <h1>Review Your <span>Order.</span></h1>
        <p>Double-check your food, delivery details and total before placing your order.</p>
    </section>

    <main class="checkout-container">

        <!-- LEFT COLUMN -->

        <section class="left-column">

            <!-- ORDERED ITEMS -->

            <div class="card">
                <div class="card-heading">
                    <div class="step-number">01</div>
                    <div>
                        <h2>Your Order</h2>
                        <p class="card-subtitle">Here's what you're getting</p>
                    </div>
                </div>

                <div class="products-list">

                    <?php
                    if ($_SESSION["username"]) {
                        $sql = "select * from tmp_table where user='".$user."'";
                        $res = $conn->query($sql);

                        if ($res->num_rows > 0) {
                            while ($row = mysqli_fetch_assoc($res)) {
                                $name = $row["name"];
                                $subtotal += $row["price"];
                    ?>

                    <div class="product">
                        <div class="product-image">
                            <img
                                src="img/menu/<?php echo htmlspecialchars($row["image"]); ?>"
                                alt="<?php echo htmlspecialchars($row["name"]); ?>"
                            >
                        </div>

                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($row["name"]); ?></h3>
                            <p>Quantity: 1</p>
                        </div>

                        <div class="product-price">
                            Rs. <?php echo number_format((float)$row["price"]); ?>
                        </div>
                    </div>

                    <?php
                            }
                        } else {
                            echo '<p class="empty-message">Your cart is empty. Add something delicious first!</p>';
                        }
                    }
                    ?>

                </div>
            </div>

            <!-- DELIVERY DETAILS -->

            <?php
            $sql = "select * from user where name='".$_SESSION['username']."'";
            $res = $conn->query($sql);

            if ($res->num_rows > 0) {
                $num = 0;

                while ($row = mysqli_fetch_assoc($res)) {
                    if ($num == 0) {
            ?>

            <div class="card">
                <div class="card-heading">
                    <div class="step-number">02</div>
                    <div>
                        <h2>Delivery Details</h2>
                        <p class="card-subtitle">Where should we deliver?</p>
                    </div>
                </div>

                <div class="delivery-info">

                    <div class="info-row">
                        <span class="info-label">Customer Name</span>
                        <div class="info-value">
                            <?php echo $_SESSION["username"]; ?>
                        </div>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Email Address</span>
                        <div class="info-value">
                            <?php echo $row["email"]; ?>
                        </div>
                    </div>

                    <div class="info-row">
                        <span class="info-label">Delivery Address</span>
                        <div class="info-value">
                            <?php echo $row["adress"]; ?>
                        </div>
                    </div>

                </div>
            </div>

            <?php
                        $address = $row["adress"];
                    }

                    $num += 1;
                }
            }
            ?>

        </section>

        <!-- RIGHT COLUMN -->

        <aside class="right-column">

            <!-- BILL SUMMARY -->

            <div class="card">
                <div class="card-heading">
                    <div class="step-number">03</div>
                    <div>
                        <h2>Order Summary</h2>
                        <p class="card-subtitle">Your final bill</p>
                    </div>
                </div>

                <div class="bill-row">
                    <span>Subtotal</span>
                    <span>Rs. <?php echo number_format($subtotal); ?></span>
                </div>

                <div class="bill-row">
                    <span>Delivery Fee</span>
                    <span>Rs. 100</span>
                </div>

                <div class="bill-total">
                    <span>Total to Pay</span>
                    <span>
                        <span class="currency">Rs.</span>
                        <?php echo number_format($subtotal + 100); ?>
                    </span>
                </div>
            </div>

            <!-- PAYMENT AND CONFIRMATION -->

            <div class="card">
                <div class="card-heading">
                    <div class="step-number">04</div>
                    <div>
                        <h2>Payment Method</h2>
                        <p class="card-subtitle">Simple and convenient</p>
                    </div>
                </div>

                <div class="payment-box">
                    <div class="payment-left">
                        <div class="payment-icon">💵</div>
                        <div>
                            <h3>Cash on Delivery</h3>
                            <p>Pay when your food arrives.</p>
                        </div>
                    </div>

                    <span class="payment-label">COD</span>
                </div>

                <form action="checkoutsql.php" method="POST">

                    <input
                        type="hidden"
                        name="name"
                        value="<?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <input
                        type="hidden"
                        name="price"
                        value="<?php echo $subtotal + 100; ?>"
                    >

                    <input
                        type="hidden"
                        name="address"
                        value="<?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?>"
                    >

                    <button
                        type="submit"
                        name="confirm_order"
                        class="confirm-btn"
                    >
                        Confirm Order &nbsp; →
                    </button>

                </form>

                <p class="secure-note">
                    <span>✓</span>
                    Review your order before confirming.
                </p>
            </div>

        </aside>

    </main>

    <!-- FOOTER -->

    <footer>
        © 2026 <span>FireBun</span>. Made for burger lovers.
    </footer>

</body>
</html>
