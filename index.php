<?php
require 'api.php';

$api = new Api();
$services = $api->services();

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $service = $_POST['service'];
    $link = $_POST['link'];
    $quantity = $_POST['quantity'];

    $order = $api->order([
        'service' => $service,
        'link' => $link,
        'quantity' => $quantity
    ]);

    if (isset($order->order)) {
        $message = "✅ Order placed successfully! Order ID: " . $order->order;
    } else {
        $message = "❌ Failed: " . json_encode($order);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>SMM Panel</title>
  <style>
    body {
      font-family: Arial;
      background: #f4f4f4;
      padding: 20px;
    }
    .container {
      background: #fff;
      padding: 20px;
      max-width: 500px;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 0 10px #ccc;
    }
    input, select, button {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
    }
    button {
      background: #28a745;
      color: white;
      border: none;
      cursor: pointer;
    }
    .message {
      margin-top: 15px;
      padding: 10px;
      background: #eee;
    }
  </style>
</head>
<body>

<div class="container">

  <h2>Place Order</h2>

  <?php if ($message): ?>
    <div class="message"><?php echo $message; ?></div>
  <?php endif; ?>

  <form method="POST">

    <!-- Service Dropdown -->
    <label>Select Service</label>
    <select name="service" required>
      <?php foreach ($services as $s): ?>
        <option value="<?php echo $s->service; ?>">
          <?php echo $s->name; ?> ($<?php echo $s->rate; ?>)
        </option>
      <?php endforeach; ?>
    </select>

    <!-- Link -->
    <input type="text" name="link" placeholder="Enter link" required>

    <!-- Quantity -->
    <input type="number" name="quantity" placeholder="Enter quantity" required>

    <!-- Submit -->
    <button type="submit">Submit Order</button>

  </form>

</div>

</body>
</html>
