$(document).ready(function () {
    let orderId = '';
    $("#coupons").on('submit', function (evt) {
        var c_code = $(".c_code").val();
        if (c_code == '') {
            $(".c_code").css({"border-color": "#ff6347", "border-width": "2px", "border-style": "solid"});
            return false;
        }
    });

    $("#paymentfrm").on("submit", function (e) {
        e.preventDefault();
        //console.log(34234324); return ;

        var isChecked = $("input[name=paypal]:checked").length;
        var chkVal = $("input[name=paypal]:checked").val();

        if (isChecked < 0) {
            alert("Please check payement type");
            return false;
        }
        $("#loader1").show();
        bookItems().then(function (resp) {
            if (resp.status == "false") {
                errorConfiramation(resp.message, "checkout-delivery.php");
                return false;
            }
            if (resp.payment_type == 'paypal') {
                $("#loader1").hide();
                window.location = "paypal-payment?orderid=" + resp.oid;
            }
        }).fail(function (error) {
            $("#loader1").hide();
            console.error(error);
        });
    });
});


const bookItems = () => {
    let chkVal = $("input[name=paypal]:checked").val();
    let cartData = {"payment_type": chkVal};
    let response = $.ajax({
        type: 'POST',
        contentType: 'application/json',
        url: 'action/cart-data',
        dataType: "json",
        data: JSON.stringify(cartData),
    });
    return response;
}


//Stripe Integration
let elements = stripe.elements();
let style = {
    base: {
        color: '#32325d',
        lineHeight: '24px',
        fontFamily: '"Helvetica Neue", Helvetica, sans-serif',
        fontSmoothing: 'antialiased',
        fontSize: '16px',
        '::placeholder': {
            color: '#aab7c4'
        }
    },
    invalid: {
        color: '#fa755a',
        iconColor: '#fa755a'
    }
};
const card = elements.create('card', {style: style});
card.mount('#card-element');
card.addEventListener('change', function (event) {
    var displayError = document.getElementById('card-errors');
    if (event.error) {
        displayError.textContent = event.error.message;
    } else {
        displayError.textContent = '';
    }
});// Handle form submission
const form = document.getElementById('payment-form');
form.addEventListener('submit', function (event) {
    event.preventDefault();
    $("#loader").show();
    stripe.createToken(card).then(function (result) {
        if (result.error) {
            $("#loader").hide();
            // Inform the user if there was an error
            var errorElement = document.getElementById('card-errors');
            errorElement.textContent = result.error.message;
        } else {
            bookItems().done(function (resp) {

                if (resp.status == "true") {
                    orderId = resp.oid;
                    stripeTokenHandler(result.token);
                }
                if (resp.status == "false") {
                    $("#loader").hide();
                    errorConfiramation(resp.message, "checkout-delivery.php");
                    return false;
                }

            }).fail(function (error) {
                $("#loader").hide();
                console.error(error);
            })
        }
    });
});

function stripeTokenHandler(token) {

    const payment_type = $("input[name=paypal]:checked").val();
    const chargeable_amount = $('input[name="total_amount"]').val();
    const order_id = $('input[name="order_id"]').val();
    const test = $('input[name="test"]').val() ?? 0;
    $("#loader").show();
    $.post("action/charge", {
        'token': token,
        'payment_type': payment_type,
        'amount': chargeable_amount,
        'orderid': order_id,
        'test': test
    })
        .done(function (data) {
            $("#loader1").hide();
            $("#loader").hide();
            let jsonObj = JSON.parse(data);
            if (jsonObj.status == 'true') {
                let url = `https://nicolaflorist.co.uk/success.php?order_id=${jsonObj.order_id}&total_amount=${jsonObj.total_amount}&currency=${jsonObj.currency}`;
                confirmationMessage(jsonObj.message, url);
                // confirmationMessage(jsonObj.message, "https://nicolaflorist.co.uk/shp-success");
            }
            if (jsonObj.status != 'true') {
                //errorPrompt(jsonObj.message);
                errorConfiramation(jsonObj.message, "https://www.nicolaflorist.co.uk/checkout-delivery");
                return false;
            }
        }).fail(function (resp) {
        $("#loader").hide();
        $("#loader1").hide();
        console.log(resp);
    });

    //form.appendChild(hiddenInput);// Submit form
    //form.submit();
}

const checkPaymentType = evt => {
    let frmElement = document.getElementById('paySubmit');
    let shpElement = document.getElementById('payment-form');
    if ('shp' === evt) {
        $("#payment-form").show();
        $("#paySubmit").hide();
    } else {
        $("#payment-form").hide();
        $("#paySubmit").show();
    }
}

const successPrompt = (message) => {
    swal({
        //title: "Good job!",
        text: message,
        icon: "success",
        button: "OK",
        html: true
    });
}

const confirmationMessage = (message, rediretUrl) => {
    swal({
        //title: "Good job!",
        text: message,
        icon: "success",
        button: "OK",
        html: true
    }).then(() => {
        //window.location.href = 'shp-success';
        window.location.href = rediretUrl;
    });
}

const errorConfiramation = (message, rediretUrl) => {
    swal({
        //title: "Good job!",
        text: message,
        icon: "error",
        button: "OK",
        html: true
    }).then(() => {
        //window.location.href = 'shp-success';
        window.location.href = rediretUrl;
    });
}

const errorPrompt = (message) => {
    swal({
        //title: "Good job!",
        text: message,
        icon: "error",
        button: "OK",
        html: true
    });
}