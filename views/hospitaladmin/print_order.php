<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header('Location: /project/index/login.php');
    exit;
}

// Include database configuration
require_once '../../config/database.php';

// Include models
require_once '../../models/hospitaladmin/HospitalAdminsTestKitOrders.php';
require_once '../../models/hospitaladmin/HospitalAdminsMedsOrders.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

if (!$db) {
    die('Database connection failed');
}

// Initialize models
$orderModel = new HospitalAdminsTestKitOrders($db);
$medOrderModel = new HospitalAdminsMedsOrders($db);

// Get the hospital name associated with the logged-in admin
$hospital_name = $_SESSION['affiliated_hospital'] ?? '';

$id = $_GET['id'] ?? 0;
$type = $_GET['type'] ?? 'test_kit';

if ($type === 'test_kit') {
    $order = $orderModel->getById($id, $hospital_name);
    $orderType = 'Test Kit Order';
    $itemType = $order['test_type'] ?? 'N/A';
} else {
    $order = $medOrderModel->getById($id, $hospital_name);
    $orderType = 'Medication Order';
    $itemType = $order['medication_name'] ?? 'N/A';
}

if (!$order) {
    die('Order not found');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $orderType; ?> - <?php echo $order['order_id']; ?></title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 40px;
            line-height: 1.6;
            color: #333;
            background: #f8f9fa;
        }

        .order-form {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .header .subtitle {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }

        .content {
            padding: 40px;
        }

        .order-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .detail-group {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #dc2626;
        }

        .detail-group h3 {
            margin: 0 0 15px 0;
            color: #dc2626;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .detail-row {
            display: flex;
            margin-bottom: 12px;
            align-items: flex-start;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .label {
            font-weight: bold;
            min-width: 120px;
            color: #374151;
            font-size: 14px;
        }

        .value {
            flex: 1;
            color: #111827;
            font-size: 14px;
        }

        .address {
            line-height: 1.5;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            color: white;
            font-weight: bold;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-pending { background-color: #f59e0b; }
        .status-delivered { background-color: #10b981; }
        .status-cancelled { background-color: #ef4444; }
        .status-started_delivery { background-color: #3b82f6; }

        .footer {
            background: #f8f9fa;
            padding: 20px 40px;
            border-top: 1px solid #e5e7eb;
            text-align: center;
        }

        .print-button {
            background: #dc2626;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .print-button:hover {
            background: #b91c1c;
        }

        @media print {
            body {
                background: white;
                margin: 0;
                padding: 20px;
            }

            .order-form {
                box-shadow: none;
                margin: 0;
            }

            .print-button {
                display: none;
            }

            .header {
                background: #dc2626 !important;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
        }

        @media (max-width: 768px) {
            .order-details {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .content {
                padding: 20px;
            }

            .header {
                padding: 20px;
            }

            .header h1 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="order-form">
        <div class="header">
            <h1><?php echo $orderType; ?></h1>
            <div class="subtitle">Order Tracking System</div>
        </div>

        <div class="content">
            <div class="order-details">
                <div class="detail-group">
                    <h3>Order Information</h3>
                    <div class="detail-row">
                        <span class="label">Order ID:</span>
                        <span class="value"><?php echo htmlspecialchars($order['order_id']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Patient Code:</span>
                        <span class="value"><?php echo htmlspecialchars($order['patient_code']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label"><?php echo $type === 'test_kit' ? 'Test Type' : 'Medication'; ?>:</span>
                        <span class="value"><?php echo htmlspecialchars($itemType); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Quantity:</span>
                        <span class="value"><?php echo htmlspecialchars($order['count']); ?></span>
                    </div>
                </div>

                <div class="detail-group">
                    <h3>Delivery Details</h3>
                    <div class="detail-row">
                        <span class="label">Address:</span>
                        <span class="value address"><?php echo htmlspecialchars($order['delivery_address']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Order Date:</span>
                        <span class="value"><?php echo htmlspecialchars($order['order_date']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Delivery Date:</span>
                        <span class="value"><?php echo $order['delivery_date'] ? htmlspecialchars($order['delivery_date']) : 'Not delivered'; ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Status:</span>
                        <span class="value">
                            <span class="status-badge status-<?php echo $order['delivery_status']; ?>">
                                <?php echo htmlspecialchars($order['delivery_status']); ?>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer">
            <button class="print-button" onclick="window.print()">Print / Save as PDF</button>
            <div style="margin-top: 10px; font-size: 12px; color: #6b7280;">
                Generated on: <?php echo date('Y-m-d H:i:s'); ?>
            </div>
        </div>
    </div>

    <script>
        // Auto-trigger print dialog when page loads (optional)
        // Uncomment the line below if you want automatic print dialog
        // window.onload = function() { window.print(); };
    </script>
</body>
</html>