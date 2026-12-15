$(function () {
    const stripe = Stripe('pk_test_51UhxBdRqLX2tfzapJLELUlTDXCjz2wkh0jGf0dZG0Aij0iPIX6g1bGT0BNiYTxARsz13Bt8IoXUFwTkcNhwCWBdB0030Gm6faZ');
    const elements = stripe.elements();
    const style = {
        base: {
            fontSize: '16px',
            color: '#32325d'
        }
    }
    const cardNumber = elements.create('cardNumber', { style });
    cardNumber.mount('#card-number');

    const cardExpiry = elements.create('cardExpiry', { style });
    cardExpiry.mount('#card-expiry');

    const cardCvc = elements.create('cardCvc', { style });
    cardCvc.mount('#card-cvc');
    $('#payment-form').on('submit', async function (e) {
        e.preventDefault();
        const totalAmount = Number($("#totalAmount").text().match(/\d+(?:\.\d+)?/))
        console.log(totalAmount);


        const payBtn = $('#pay-btn');
        payBtn.prop('disabled', true).text('Processing...');
        $('#card-errors').text('');

        const { paymentMethod, error } = await stripe.createPaymentMethod({
            type: 'card',
            card: cardNumber,
        });
        if (error) {
            $('#card-errors').text(error.message);
            payBtn.prop('disabled', false).text('Pay Now');
            return;
        }
        sendOrder({ action: 'order-item', paymentMethodId: paymentMethod.id });

        function sendOrder(data) {
            $.ajax({
                url: '/public/index.php?page=users/order',
                method: "post",
                dataType: "json",
                data: data,
                success: async function (response) {
                    if (response.action === '1' || response.success === true) {
                        alert(response.message || 'Payment successful');
                        window.location.href = response.redirect || '/public/index.php?page=home';
                        return;
                    }
                    if (response.requires_action && response.client_secret) {
                        const result = await stripe.handleNextAction({ clientSecret: response.client_secret });
                        if (result.error) {
                            $('#card-errors').text(result.error.message);
                            payBtn.prop('disabled', false).text('Pay Now');
                        } else {
                            sendOrder({ action: 'confirm', paymentIntentId: result.paymentIntent.id });
                        }
                        return;
                    }
                    $('#card-errors').text(response.message || 'Payment failed. Please try again.');
                    payBtn.prop('disabled', false).text('Pay Now');
                },
                error: function (jqXHR) {
                    $('#card-errors').text(jqXHR.responseJSON?.message ?? 'Payment failed. Please try again.');
                    payBtn.prop('disabled', false).text('Pay Now');
                }
            })
        }
    })
})