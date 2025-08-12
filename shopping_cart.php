<!DOCTYPE html>
<html>
<body>
  <?php
  # Shopping Cart Calculator

  // Function to calculate total price for a product
  function calculateProductTotal($price, $quantity) {
    return $price * $quantity;
  }

  // Function to calculate total after discount
  function applyDiscount($total, $discountThreshold, $discountRate) {
    if ($total > $discountThreshold) {
      return $total - ($total * $discountRate);
    }
    return $total;
  }

  # 2. Implement Product Management:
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
  $cart = [];

  # 3. Implement Total Calculation:
  echo "Shopping Cart Summary:<br>";
  foreach ($products as $name => $details) {
    echo "Enter quantity for $name (price: £" . number_format($details['price'], 2) . " each): <br>";
    $quantity = intval(trim($details['quantity']));
    $products[$name]['quantity'] = $quantity;
    $cart[$name] = calculateProductTotal($details['price'], $quantity);
  }
  
  // Calculate the grand total
  $grandTotal = array_sum($cart);
  echo "<br>";
  echo "Subtotal: £" . number_format($grandTotal, 2) . "<br>";

  # 4. Implement Discount Logic:
  // Create a condition using comparison operators to check if the total exceeds a certain amount (e.g., $20).
  // If the condition is met, apply a discount (e.g., 10%) to the total.
  
  $discountThreshold = 19.99;
  $discountRate = 0.1; // discount rate: 10%

  // $grand_total = $sub_total > 19.99 ? $grand_total = $sub_total - ($sub_total * $discount) : $sub_total; 
  $finalTotal = applyDiscount($grandTotal, $discountThreshold, $discountRate);
  
  // Calculate final total
  echo "Total price: £ $finalTotal <br><br>";

  // 5. Utilize PHP Math Functions:  
  echo "Math Functions Demonstration:<br>";
  echo "PI value: " . number_format(pi(), 15) . "<br>";
  echo "Minimum price: £" . number_format(min(array_column($products, 'price')), 2) . "<br>";
  echo "Maximum price: £" . number_format(max(array_column($products, 'price')), 2) . "<br>";
  echo "Rounded total: £" . round($finalTotal, 1) . "<br>";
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