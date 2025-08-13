<!-- Shopping Cart Calculator -->
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shopping Cart Calculator</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </head>
  <body>
    <?php
    /**
     * Activity 5: PHP Math and Operators - Shopping Cart Calculator
     * This script calculates the total cost of a shopping cart, applies a discount if
     * applicable, and demonstrates various PHP math functions.
     */
    
    # --- 1. Functions ---
    // Get the number of products in the cart
    function cart_product_count($products) {
      return count($products);
    }

    function calculateSubtotal($products) {
      $subtotal = 0;
      foreach ($products as $details) {
        // Handle invalid quantities to ensure they are not negative
        $quantity = max(0, $details['quantity']);
        $subtotal += $details['price'] * $quantity;
      }
      return $subtotal;
    }

    # --- 2. Product Management ---
    // Define an associative array to store product information: name, price, and quantity.
    // This structure is highly scalable for future projects like an e-commerce website.
    $products = [
      'Apple' => [
        'price' => 0.50,
        'quantity' => 35
      ],
      'Banana' => [
        'price' => 0.30,
        'quantity' => 37
      ],
      'Orange' => [
        'price' => 0.60,
        'quantity' => 13
        ]
    ];


    # 3. --- All Calculations ---
    $discountRate = 0.10; // discount rate: 10%
    $discountThreshold = 20; // // Discount applies if subtotal is greater than this amount
    $taxRate = 0.20; // 20% Value Add Rate
  
    // Calculate the subtotal from the products array
    $subtotal = calculateSubtotal($products);
    $finalTotal = $subtotal;
    $discountAmount = 0;
    
    // Check if the subtotal is greater than the threshold 
    if ($subtotal >= $discountThreshold) {
      $discountAmount = $subtotal * $discountRate;
      $finalTotal -= $discountAmount;
    }
    
    // Calculate and add tax
    $taxAmount = $finalTotal * $taxRate;
    $finalTotal += $taxAmount;
    ?>

    <!-- Display the final total, including any discounts and taxes -->
    <div class="container my-5">
      <div class="row">
        <div class="col-md-6">
          <div class="bg-light shadow-sm border-0 rounded-3 p-4">
            <h2>Shopping Cart Calculator:</h2>
            <?php
          # 4. --- Discount Logic & Final Total Calculation ---
          # 3. --- Display Itemized Bill & Calculations ---
          foreach ($products as $name => $details) :
            // Implement error handling for negative quantities
            if ($details['quantity'] < 0) {
              $details['quantity'] = 0;
              echo "<p class='text-danger'>Warning: Invalid quantity for $name. Quantity reset to 0.</p>";
            }
            // Calculate the total price for the current product
            $productTotal = $details['price'] * $details['quantity'];
            // Display the itemized bill line
            echo "$name: £" . number_format($productTotal, 2) . " (" . $details['quantity'] . " @ £" . number_format($details['price'], 2) . " each)<br>";
          endforeach;
          ?>
          <br>
          <hr>
          <p>Subtotal: <span class="text-black float-end">£<?php echo number_format($subtotal, 2) ?></span></p>
          <?php if ($discountAmount > 0) : ?>
            <p>Discount: <span class="text-black float-end">-£<?php echo number_format($discountAmount, 2) ?></span></p>
          <?php endif; ?>
          <p>Tax (<?php echo ($taxRate * 100); ?>%): <span class="text-black float-end">£<?php echo number_format($taxAmount, 2); ?></span></p>
          <h3>Total Price: <span class="text-black float-end"><strong>£<?php echo number_format($finalTotal, 2); ?></strong></span></h3>
          </div>
          
          <!-- 5. --- Utilize PHP Math Functions ---   -->
          <div class="bg-light shadow-sm border-0 rounded-3 m-4 p-4">
            <h3>Math Functions Demonstration:</h3>
            <p>
              PI value: <?php echo pi(); ?><br>
              Minimum price: £<?php echo number_format(min(array_column($products, 'price')), 2); ?><br>
              Maximum price: £<?php echo number_format(max(array_column($products, 'price')), 2); ?><br>
              Rounded total: £<?php echo number_format(round($finalTotal, 1), 2); ?><br>
              Random number between 1 and 1000: <?php echo rand(1, 1000); ?><br><br>
            </p>
          </div>
        </div>
        
        <div class="col-md-6">
          <div class="container bg-light text-left shadow-sm border-1 rounded-3 m-4 p-4">
            <h4>
              Cart <span class="text-black float-end"><i class="fa fa-shopping-cart"></i> <strong>(<?php echo cart_product_count($products) ?> Items)</strong></span>
            </h4>
            <hr>
            <?php foreach ($products as $name => $details) : ?>
              <p>
                <a href='#'><?php echo $name ?></a> 
                <span class="text-secondary float-end"><strong>£<?php echo number_format($details['price'] * $details['quantity'], 2); ?></strong></span>
                <br><small><strong>Qty:</strong> <?php echo $details['quantity'] ?> @ £<?php echo number_format($details['price'], 2) ?> each</small>
                <!-- 8. Implement error handling for negative quantities -->
                <?php if ($details['quantity'] < 0) :
                $details['quantity'] = 0;
                echo "<p class='text-danger'>Warning: Invalid quantity for $name. Quantity reset to 0.</p>";
                endif;
                ?>
              </p>
            <?php endforeach ?>
            <hr>
            <p>
              
          <p>
            Subtotal: <span class="text-black float-end">£<?php echo number_format($subtotal, 2) ?></span><br>
            <?php if ($discountAmount > 0) : ?>
              Discount: <span class="text-black float-end">-£<?php echo number_format($discountAmount, 2) ?></span><br>
            <?php endif; ?>
            Tax (<?php echo ($taxRate * 100); ?>%): <span class="text-black float-end">£<?php echo number_format($taxAmount, 2); ?></span><br>
            <hr>
            Total <span class="text-black float-end"><strong>£<?php echo number_format($finalTotal, 2) ?></strong></span></p>
              <!-- if cart has items, display the Checkout link -->
              <?php if (cart_product_count($products) > 0) : ?>
                <p class="d-grid gap-2 mx-auto">
                  <input class="btn btn-success btn-lg col-md-6 mx-auto" type="submit" value="Continue to checkout" />
                </p>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      
      <?php
      # Potential Improvements:
      /* 8. --- Error Handling (Optional):
       * - Implement basic error handling to deal with invalid input (e.g., negative quantities).
       */

      /* 9. --- Test Your Script ---
      * - Run your PHP script and test it with different quantities and product combinations.
      */

      /* 10. --- Extend the Project (Optional) ---
      * - Add more products to the cart.
      * - Implement a function to calculate tax.
      * - Create a loop to allow multiple customers to use the calculator.
      */

      ?>
  </body>
</html>