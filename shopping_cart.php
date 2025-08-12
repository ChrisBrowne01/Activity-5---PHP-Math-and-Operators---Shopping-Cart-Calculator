<!DOCTYPE html>
<html>
<body>
  <?php
  # Shopping Cart Calculator

  # --- 1. Functions ---
  // Function to calculate total price for a product
  function calculateProductTotal($price, $quantity) {
    return $price * $quantity;
  }

  // Function to calculate total after discount
  function applyDiscount($subtotal, $discountThreshold, $discountRate) {

  }

  # --- 2. Product & Quantity Setup  ---
  // Store product information (name, price, quantity).
  $products = [
    'apple' => [
      'price' => 0.50,
      'quantity' => 15
    ],
    'banana' => [
      'price' => 0.30,
      'quantity' => 71
    ],
    'orange' => [
      'price' => 0.60,
      'quantity' => 3
      ]
  ];

  // Create variables to store the quantity of each product.
  $itemTotals = [];

  # 3. --- Itemized Bill & Subtotal Calculation ---
  echo "<h2>Shopping Cart Summary:</h2>";

  foreach ($products as $name => $details) {
    $productTotal = calculateProductTotal($details['price'], $details['quantity']);
    $itemTotals[] = $productTotal; // Add product total to array

    // Display the itemized bill line
    echo "$name: £" . number_format($productTotal, 2) . " (" . $details['quantity'] . " @ £" . number_format($details['price'], 2) . " each)<br>";
  }
  
  // Calculate the subtotal using array_sum()
  $subtotal = array_sum($itemTotals);
  echo "<br>Subtotal: £" . number_format($subtotal, 2) . "<br>";

  # 4. --- Discount Logic ---
  $discountThreshold = 20; // Threshold £20.00 
  $discountRate = 0.10; // discount rate: 10%

  // Check if the subtotal is greater than the threshold 
  if ($subtotal >= $discountThreshold) {
    $discountAmount = ($subtotal * $discountRate);
    $finalTotal = $subtotal - $discountAmount;
    echo "Discount Applied (10%): -£" . number_format($discountAmount, 2) . "<br>";
    echo "Total after discount: £" . number_format($finalTotal, 2) . "<br>";
  } else {
    $finalTotal = $subtotal;
    echo "Total: £" . number_format($finalTotal, 2) . "<br>";
  }   
  
  // 5. --- Utilize PHP Math Functions ---  
  echo "<h3>Math Functions Demonstration:</h3>";
  echo "PI value: " . number_format(pi(), 15) . "<br>";
  echo "Minimum price: £" . number_format(min(array_column($products, 'price')), 2) . "<br>";
  echo "Maximum price: £" . number_format(max(array_column($products, 'price')), 2) . "<br>";
  echo "Rounded total: £" . number_format(round($finalTotal, 1), 2) . "<br>";
  echo "Random number between 1 and 10: " . rand(1, 10) . "<br><br>";

  # 8. Error Handling (Optional):

  //     - Implement basic error handling to deal with invalid input (e.g., negative quantities).

  # 9. Test Your Script:

  //     - Run your PHP script and test it with different quantities and product combinations.

  # 10. Extend the Project (Optional):

  //     - Add more products to the cart.
  //     - Implement a function to calculate tax.
  //     - Create a loop to allow multiple customers to use the calculator.

  ?>
  </body>
</html>