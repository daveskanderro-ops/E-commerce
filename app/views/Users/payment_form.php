<?php
include_once(__DIR__ . "/header.php"); ?>
<div class="payment-box">
    <h2>Enter Payment Details</h2>
    <form id="payment-form">

        <div id="card-number"></div>

        <div class="input_block">
            <div id="card-expiry"></div>
            <div id="card-cvc"></div>
        </div>

        <div id="card-errors" role="alert"></div>
        <p id='totalAmount'>Total Price
            <?= $totalAmount ?? 0 ?>
        </p>
        <button type="submit" class="btn" id="pay-btn">Pay Now</button>
    </form>
</div>
<script
    src="/assets/JavaScript/payments.js?v=<?= filemtime(__DIR__ . '/../../../assets/JavaScript/payments.js') ?>"></script>
<?php include_once __DIR__ . "/footer.php"; ?>