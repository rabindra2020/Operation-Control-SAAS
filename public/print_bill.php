<?php
require_once '../config.php';
require_once '../lib/Database.php';

if (!isset($_GET['id'])) {
    die("Order ID required");
}

$db = Database::getInstance()->getConnection();
$orderId = (int) $_GET['id'];
$restaurantId = $_SESSION['restaurant_id'] ?? 1;

// Fetch Order
$stmt = $db->prepare("SELECT o.*, r.name as restaurant_name, r.address as restaurant_address 
                      FROM orders o 
                      JOIN restaurants r ON o.restaurant_id = r.id 
                      WHERE o.id = ? AND o.restaurant_id = ?");
$stmt->execute([$orderId, $restaurantId]);
$order = $stmt->fetch();

if (!$order) {
    die("Order not found or access denied");
}

// Fetch Items
$stmt = $db->prepare("SELECT oi.*, mi.name as item_name 
                      FROM order_items oi 
                      JOIN menu_items mi ON oi.menu_item_id = mi.id 
                      WHERE oi.order_id = ?");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Bill - Table #
        <?php echo $order['table_number']; ?>
    </title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            padding: 20px;
            margin: 0;
            color: #000;
        }

        .receipt {
            background: #fff;
            width: 300px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            font-size: 1.4rem;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 0.8rem;
        }

        .info {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            margin-bottom: 10px;
        }

        .items {
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .total {
            text-align: right;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem;
            border-top: 2px dashed #000;
            padding-top: 10px;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }

            .receipt {
                box-shadow: none;
                width: 100%;
                border: none;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body onload="window.print()">
    <div class="receipt">
        <div class="header">
            <h2>
                <?php echo htmlspecialchars($order['restaurant_name']); ?>
            </h2>
            <p>
                <?php echo htmlspecialchars($order['restaurant_address']); ?>
            </p>
        </div>

        <div class="info">
            <span>Bill ID: #
                <?php echo $order['id']; ?>
            </span>
            <span>Table:
                <?php echo htmlspecialchars($order['table_number']); ?>
            </span>
        </div>
        <div class="info" style="margin-bottom: 20px;">
            <span>Date:
                <?php echo date('d-M-y', strtotime($order['created_at'])); ?>
            </span>
            <span>Time:
                <?php echo date('H:i', strtotime($order['created_at'])); ?>
            </span>
        </div>

        <div class="items">
            <?php foreach ($items as $item): ?>
                <div class="item-row">
                    <span>
                        <?php echo $item['quantity']; ?>x
                        <?php echo htmlspecialchars($item['item_name']); ?>
                    </span>
                    <span>$
                        <?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="total">
            TOTAL: $
            <?php echo number_format($order['total_amount'], 2); ?>
        </div>

        <div class="footer">
            <p>Thank you for choosing us!</p>
            <p>Visit again soon.</p>
            <p style="margin-top: 10px; font-size: 0.6rem; opacity: 0.5;">Powered by OpControl SaaS</p>
        </div>

        <button onclick="window.close()" class="no-print"
            style="margin-top: 20px; width: 100%; padding: 10px; cursor: pointer;">Close Window</button>
    </div>
</body>

</html>