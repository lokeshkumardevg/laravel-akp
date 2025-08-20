<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Razorpay Payment</title>
</head>
<body>
    <form action="{{ route('payment.success') }}" method="POST">
        @csrf
        <script src="https://checkout.razorpay.com/v1/checkout.js"
                data-key="{{ env('RAZORPAY_KEY') }}"
                data-amount="{{ $order->amount }}"
                data-currency="INR"
                data-order_id="{{ $order->id }}"
                data-buttontext="Pay Now"
                data-name="Your Company Name"
                data-description="Razorpay payment"
                data-image="path/to/your/logo.png"
                data-theme.color="#ff7529">
        </script>
        <input type="hidden" name="order_id" value="{{ $order->id }}">
    </form>
</body>
</html>
