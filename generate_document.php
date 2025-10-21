<?php
// This file creates a downloadable HTML document with travel details.

// Start session to access cart data.
session_start();

// Set headers to make the browser download the file.
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="Travel_Itinerary.html"');

// Get cart items from the form data.
$cartItemsJson = isset($_POST['cartItems']) ? $_POST['cartItems'] : '[]';
$cartItems = json_decode($cartItemsJson, true);

// Get total amount from the form data.
$totalAmount = isset($_POST['totalAmount']) ? $_POST['totalAmount'] : '0.00';

// Get travel route details from the form data.
$fromLocation = isset($_POST['fromLocation']) ? $_POST['fromLocation'] : 'N/A';
$toLocation = isset($_POST['toLocation']) ? $_POST['toLocation'] : 'N/A';
$distance = isset($_POST['distance']) ? $_POST['distance'] : 'N/A';
$duration = isset($_POST['duration']) ? $_POST['duration'] : 'N/A';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Itinerary & Booking Confirmation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1, h2, h3 {
            color: #0056b3;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            margin-top: 20px;
        }
        h1 {
            text-align: center;
            color: #007bff;
            border-bottom: 3px solid #007bff;
            padding-bottom: 15px;
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 25px;
        }
        .item {
            background-color: #f9f9f9;
            border: 1px solid #eee;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        .item h4 {
            margin-top: 0;
            color: #333;
        }
        .item p {
            margin: 5px 0;
            font-size: 0.95em;
        }
        .total {
            text-align: right;
            font-size: 1.5em;
            font-weight: bold;
            color: #28a745;
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #eee;
        }
        .route-info {
            display: flex;
            justify-content: space-around;
            background: #e9f7ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #cceeff;
        }
        .route-detail {
            text-align: center;
            flex: 1;
            padding: 0 10px;
        }
        .route-detail .label {
            font-size: 0.85em;
            color: #666;
            margin-bottom: 5px;
        }
        .route-detail .value {
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Travel Itinerary & Booking Confirmation</h1>

        <div class="section">
            <h2>Your Travel Route</h2>
            <div class="route-info">
                <div class="route-detail">
                    <div class="label">From</div>
                    <div class="value"><?php echo htmlspecialchars($fromLocation); ?></div>
                </div>
                <div class="route-detail">
                    <div class="label">To</div>
                    <div class="value"><?php echo htmlspecialchars($toLocation); ?></div>
                </div>
                <div class="route-detail">
                    <div class="label">Distance</div>
                    <div class="value"><?php echo htmlspecialchars($distance); ?></div>
                </div>
                <div class="route-detail">
                    <div class="label">Time</div>
                    <div class="value"><?php echo htmlspecialchars($duration); ?></div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Your Booked Items</h2>
            <?php if (!empty($cartItems)): ?>
                <?php foreach ($cartItems as $item): ?>
                    <div class="item">
                        <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                        <p><strong>Type:</strong> <?php echo htmlspecialchars($item['type']); ?></p>
                        <p><strong>Price:</strong> <?php echo htmlspecialchars($item['priceDisplay']); ?></p>
                        <?php if ($item['type'] === 'vehicle' && isset($item['calculatedPrice'])): ?>
                            <p><strong>Calculated Price (with distance):</strong> $<?php echo number_format($item['calculatedPrice'], 2); ?></p>
                        <?php endif; ?>
                        <?php if (isset($item['sellerDetails'])): ?>
                            <p><strong>Seller:</strong> <?php echo htmlspecialchars($item['sellerDetails']['businessName']); ?></p>
                            <p><strong>Contact:</strong> <?php echo htmlspecialchars($item['sellerDetails']['contact_no']); ?></p>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($item['sellerDetails']['email']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No items found in your cart.</p>
            <?php endif; ?>
        </div>

        <div class="total">
            Total Amount: $<?php echo htmlspecialchars(number_format($totalAmount, 2)); ?>
        </div>
    </div>
</body>
</html>