<?php

use Stripe\ApiOperations\Retrieve;

 require_once("../resources/config.php");?>
<?php include(TEMPLATE_FRONT . DS . "header.php"); ?>

<?php
if (isset($_GET['session_id'])) {
   
    foreach ($_SESSION as $key => $value) {

        if (str_starts_with($key, 'product_')) {
            unset($_SESSION[$key]);
        }
// clear out cache on checkout
        unset($_SESSION['item_total']);
        unset($_SESSION['item_quantity']);
        unset($_SESSION['checkout_session_id']);

    }
}

try{
    $stripe = new \Stripe\StripeClient($_ENV['STRIPE_SECRET_KEY']);
    $order = $stripe->checkout->sessions->retrieve($_GET['session_id']);

}
catch(Exception $e) {
    http_response_code(400);
    redirect(''. $e->getMessage());
}

?>

<div class="container text-center">
    <div class="jumbotron">
    <?php

        //$customer = $stripe->customers->retrieve($order->customer,params: [])
         $email = $order->customer_details->email; // no actual customer, had to create
        $name  = $order->customer_details->name;
    ?>

    <h1 class="text-center">Payment Successful 🎉</h1>
    <h2 class="text-center"><?= $name ?></h2>
    <p class="text-center">Your order has been processed.</p>
    <p class="text-center">We will send you an email here <mark><?= $email ?></mark><?= $name ?></p>
   </div>
</div>






<?php include(TEMPLATE_FRONT .DS . "footer.php"); ?>