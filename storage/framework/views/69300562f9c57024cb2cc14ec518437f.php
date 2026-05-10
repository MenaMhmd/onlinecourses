<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Secure Checkout · Laravel Masterclass | Clickmartx</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,700;0,9..144,900;1,9..144,400&family=Cabinet+Grotesk:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #0a0f1e;
            --navy-2: #121929;
            --teal: #0d8a8a;
            --teal-l: #12b5b5;
            --teal-pale: #e4f6f6;
            --gold: #e0a030;
            --gold-pale: #fdf4e0;
            --red: #e03030;
            --green: #18a060;
            --smoke: #f8f6f1;
            --white: #ffffff;
            --ink: #0f1117;
            --mid: #4a5568;
            --muted: #8a96a8;
            --border: #e8e4dc;
            --radius-card: 20px;
            --shadow-sm: 0 12px 32px rgba(0, 0, 0, 0.05), 0 2px 4px rgba(0, 0, 0, 0.02);
            --shadow-lg: 0 20px 44px -12px rgba(0, 0, 0, 0.2);
        }

        body {
            font-family: 'Cabinet Grotesk', sans-serif;
            background: linear-gradient(145deg, #f1efea 0%, #faf9f5 100%);
            color: var(--ink);
            min-height: 100vh;
        }

        /* minimalist navbar */
        .checkout-nav {
            background: rgba(10, 15, 30, 0.96);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 100;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0 5%;
            height: 68px;
            display: flex;
            align-items: center;
        }

        .nav-container {
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--gold), #f0c060);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-weight: 900;
            color: var(--navy);
        }

        .brand-name {
            font-family: 'Fraunces', serif;
            font-weight: 900;
            color: #fff;
            letter-spacing: -0.3px;
        }

        .secure-badge {
            font-size: 0.8rem;
            background: rgba(255, 255, 255, 0.1);
            padding: 6px 14px;
            border-radius: 40px;
            color: #ddd;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* main grid */
        .checkout-container {
            max-width: 1280px;
            margin: 40px auto 60px;
            padding: 0 5%;
            display: grid;
            grid-template-columns: 1fr 440px;
            gap: 40px;
            align-items: start;
        }

        /* left: form */
        .form-section {
            background: var(--white);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .form-header {
            padding: 28px 32px 12px 32px;
            border-bottom: 1px solid var(--border);
        }

        .form-header h1 {
            font-family: 'Fraunces', serif;
            font-size: 1.8rem;
            font-weight: 900;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .form-header p {
            color: var(--muted);
            font-size: 0.85rem;
        }

        .payment-methods {
            padding: 20px 32px 8px 32px;
            display: flex;
            gap: 18px;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
        }

        .method-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--smoke);
            border-radius: 40px;
            padding: 8px 18px;
            font-weight: 500;
            font-size: 0.85rem;
            cursor: pointer;
            border: 1.5px solid transparent;
            transition: all 0.2s;
        }

        .method-chip i {
            font-size: 1.1rem;
        }

        .method-chip.active {
            background: white;
            border-color: var(--teal);
            color: var(--teal);
            box-shadow: 0 2px 8px rgba(13, 138, 138, 0.1);
        }

        .payment-form {
            padding: 28px 32px 32px;
        }

        .input-group {
            margin-bottom: 22px;
        }

        .label-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--mid);
        }

        .label-row span:first-child {
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 14px 16px;
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 0.9rem;
            border: 1.5px solid var(--border);
            border-radius: 14px;
            background: #fff;
            transition: all 0.2s;
        }

        .input-group input:focus,
        .input-group select:focus {
            outline: none;
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(13, 138, 138, 0.1);
        }

        .row-2col {
            display: flex;
            gap: 16px;
        }

        .row-2col .input-group {
            flex: 1;
        }

        .card-icons {
            display: flex;
            gap: 8px;
            margin-top: 6px;
        }

        .card-icons i {
            font-size: 1.3rem;
            color: #a0aaba;
        }

        .billing-toggle {
            background: var(--smoke);
            border-radius: 16px;
            padding: 16px;
            margin: 16px 0 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.85rem;
            cursor: pointer;
            border: 1px solid var(--border);
        }

        .btn-pay {
            width: 100%;
            background: linear-gradient(105deg, var(--navy) 0%, #1c283e 100%);
            border: none;
            padding: 18px;
            font-family: 'Cabinet Grotesk', sans-serif;
            font-size: 1rem;
            font-weight: 800;
            color: white;
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 14px;
            box-shadow: 0 8px 20px rgba(10, 15, 30, 0.15);
        }

        .btn-pay:hover {
            background: linear-gradient(105deg, var(--teal) 0%, #0d6e6e 100%);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(13, 138, 138, 0.25);
        }

        .secure-note {
            margin-top: 24px;
            text-align: center;
            font-size: 0.7rem;
            color: var(--muted);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        /* right: order summary */
        .order-summary {
            background: var(--white);
            border-radius: var(--radius-card);
            border: 1px solid var(--border);
            overflow: hidden;
            position: sticky;
            top: 88px;
            box-shadow: var(--shadow-lg);
        }

        .summary-header {
            background: #fefcf9;
            padding: 22px 24px;
            border-bottom: 1px solid var(--border);
        }

        .summary-header h3 {
            font-family: 'Fraunces', serif;
            font-weight: 800;
            font-size: 1.3rem;
        }

        .course-row {
            display: flex;
            gap: 16px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .course-img {
            width: 70px;
            height: 70px;
            border-radius: 12px;
            background: #eef2f5;
            object-fit: cover;
        }

        .course-info h4 {
            font-size: 0.95rem;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .course-info p {
            font-size: 0.75rem;
            color: var(--teal);
        }

        .price-details {
            padding: 16px 24px;
        }

        .price-line {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 0.88rem;
            color: var(--mid);
        }

        .price-line.total {
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--ink);
            border-top: 1px solid var(--border);
            padding-top: 14px;
            margin-top: 10px;
        }

        .total-value {
            font-family: 'Fraunces', serif;
            font-weight: 900;
            font-size: 1.4rem;
            color: var(--navy);
        }

        .discount-badge {
            background: var(--gold-pale);
            padding: 10px 14px;
            border-radius: 14px;
            margin: 4px 24px 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.8rem;
        }

        .discount-badge i {
            color: var(--gold);
        }

        .coupon {
            margin: 8px 24px 24px;
            display: flex;
            gap: 8px;
        }

        .coupon input {
            flex: 1;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 40px;
            font-size: 0.8rem;
        }

        .coupon button {
            background: none;
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 0 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .guarantee {
            background: var(--teal-pale);
            margin: 0 24px 24px;
            padding: 12px;
            border-radius: 16px;
            display: flex;
            gap: 10px;
            font-size: 0.7rem;
            color: var(--teal);
            align-items: center;
        }

        /* modal */
        .modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(5px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
        }

        .modal-card {
            background: white;
            border-radius: 32px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            padding: 32px 24px;
            box-shadow: var(--shadow-lg);
        }

        .modal-card i {
            font-size: 3rem;
            color: var(--green);
            background: #e0f5ec;
            padding: 18px;
            border-radius: 60px;
        }

        .modal-card h3 {
            margin: 20px 0 8px;
            font-family: 'Fraunces', serif;
        }

        .modal-card button {
            margin-top: 24px;
            background: var(--teal);
            border: none;
            padding: 12px 24px;
            border-radius: 40px;
            font-weight: 700;
            color: white;
            cursor: pointer;
        }

        @media (max-width: 860px) {
            .checkout-container {
                grid-template-columns: 1fr;
                gap: 28px;
            }

            .order-summary {
                position: static;
            }

            .form-header h1 {
                font-size: 1.5rem;
            }

            .payment-methods {
                gap: 10px;
            }
        }

        @media (max-width: 560px) {
            .row-2col {
                flex-direction: column;
                gap: 0;
            }

            .form-header,
            .payment-form,
            .payment-methods {
                padding-left: 20px;
                padding-right: 20px;
            }
        }

        .error-shake {
            animation: shake 0.2s ease-in-out 0s 2;
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-4px);
            }

            75% {
                transform: translateX(4px);
            }
        }
    </style>
</head>

<body>

    <nav class="checkout-nav">
        <div class="nav-container">
            <a href="courses.html" class="brand">
                <div class="brand-mark">EN</div>
                <span class="brand-name">Clickmartx</span>
            </a>
            <div class="secure-badge"><i class="fas fa-lock"></i> SSL secured checkout</div>
        </div>
    </nav>

    <div class="checkout-container">

        <div class="form-section">
            <div class="form-header">
                <h1>Complete your enrollment</h1>
                <p>Secure payment — start learning today</p>
            </div>

            <!-- Payment method selector -->
            <div class="payment-methods" id="paymentMethods">
                <div class="method-chip active" data-method="card"><i class="fab fa-cc-visa"></i> <i class="fab fa-cc-mastercard"></i> Credit Card</div>
                <div class="method-chip" data-method="paypal"><i class="fab fa-paypal"></i> PayPal</div>
                <div class="method-chip" data-method="apple"><i class="fab fa-apple-pay"></i> Apple Pay</div>
            </div>

            <!-- Dynamic form (credit card default) -->
            <div id="paymentFormContainer" class="payment-form">
                <!-- will be injected with JS but we write default html for credit card -->
                <div id="cardForm">
                    <div class="input-group">
                        <div class="label-row"><span>Card Number</span><span>▸▸▸▸</span></div>
                        <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19">
                        <div class="card-icons"><i class="fab fa-cc-visa"></i><i class="fab fa-cc-mastercard"></i><i class="fab fa-cc-amex"></i></div>
                    </div>
                    <div class="row-2col">
                        <div class="input-group">
                            <div class="label-row"><span>Expiry date</span></div>
                            <input type="text" id="expiry" placeholder="MM / YY">
                        </div>
                        <div class="input-group">
                            <div class="label-row"><span>CVV / CVC</span></div>
                            <input type="text" id="cvv" placeholder="123">
                        </div>
                    </div>
                    <div class="input-group">
                        <div class="label-row"><span>Cardholder name</span></div>
                        <input type="text" id="cardName" placeholder="John Doe">
                    </div>
                </div>
                <div id="paypalForm" style="display: none;">
                    <div class="billing-toggle" style="justify-content:center; gap:8px; background:#f0f2f5;">
                        <i class="fab fa-paypal fa-2x" style="color:#003087;"></i>
                        <span style="font-weight:500;">You will be redirected to PayPal to complete payment securely.</span>
                    </div>
                    <div class="input-group">
                        <div class="label-row"><span>Email address</span></div>
                        <input type="email" id="paypalEmail" placeholder="your@email.com">
                    </div>
                </div>
                <div id="appleForm" style="display: none;">
                    <div class="billing-toggle" style="justify-content:center; background:#000; color:white; border-radius:40px;">
                        <i class="fab fa-apple"></i> <span>Pay with Apple Pay (simulated)</span>
                    </div>
                    <p style="margin-top:16px; font-size:0.8rem; text-align:center;">Touch ID / Face ID will be requested on your device.</p>
                </div>

                <!-- same billing address checkbox -->
                <div class="billing-toggle" id="billingToggle">
                    <i class="fas fa-address-card"></i> <span>Billing address same as payment info</span> <i class="fas fa-chevron-down" style="margin-left:auto; font-size:0.7rem;"></i>
                </div>
                <div id="billingAddress" style="display: none; margin-top: 16px;">
                    <div class="input-group"><input type="text" placeholder="Street address"></div>
                    <div class="row-2col">
                        <div class="input-group"><input type="text" placeholder="City"></div>
                        <div class="input-group"><input type="text" placeholder="ZIP code"></div>
                    </div>
                    <div class="input-group"><select>
                            <option>Egypt</option>
                            <option>USA</option>
                            <option>UAE</option>
                        </select></div>
                </div>

                <button class="btn-pay" id="payButton"><i class="fas fa-bolt"></i> Pay $200 securely</button>
                <div class="secure-note">
                    <i class="fas fa-shield-alt"></i> Your data is encrypted <span>·</span> <i class="fas fa-undo-alt"></i> 30-day refund guarantee
                </div>
            </div>
        </div>

        <!-- RIGHT: ORDER SUMMARY (consistent with course page) -->
        <div class="order-summary">
            <div class="summary-header">
                <h3>Order summary</h3>
            </div>
            <div class="course-row">
                <img class="course-img" src="https://images.unsplash.com/photo-1593720213428-28a5b9e94613?w=150&q=80" alt="Laravel">
                <div class="course-info">
                    <h4>Laravel Full Stack Development Masterclass</h4>
                    <p>Mohamed Khalil · 180 lessons</p>
                </div>
            </div>
            <div class="price-details">
                <div class="price-line"><span>Original price</span><span>$2,000</span></div>
                <div class="price-line"><span>Discount (90%)</span><span style="color:var(--green);">- $1,800</span></div>
                <div class="discount-badge" id="couponMsg">
                    <span><i class="fas fa-tag"></i> Welcome offer applied</span>
                    <span>SAVE90</span>
                </div>
                <div class="coupon">
                    <input type="text" id="couponCode" placeholder="Promo code">
                    <button id="applyCouponBtn">Apply</button>
                </div>
                <div class="price-line total">
                    <span>Total due</span>
                    <span class="total-value" id="totalAmount">$200</span>
                </div>
            </div>
            <div class="guarantee">
                <i class="fas fa-clock"></i>
                <span>Full lifetime access · 30-day money-back guarantee</span>
            </div>
        </div>
    </div>

    <!-- Modal success -->
    <div id="successModal" class="modal">
        <div class="modal-card">
            <i class="fas fa-check-circle"></i>
            <h3>Payment successful!</h3>
            <p>Your enrollment is confirmed. You can now access the full course.</p>
            <button id="closeModalBtn">Go to Dashboard</button>
        </div>
    </div>

    <script>
        // payment method toggling
        const methodChips = document.querySelectorAll('.method-chip');
        const cardFormDiv = document.getElementById('cardForm');
        const paypalFormDiv = document.getElementById('paypalForm');
        const appleFormDiv = document.getElementById('appleForm');
        const payButton = document.getElementById('payButton');

        function showPaymentMethod(method) {
            cardFormDiv.style.display = 'none';
            paypalFormDiv.style.display = 'none';
            appleFormDiv.style.display = 'none';
            if (method === 'card') cardFormDiv.style.display = 'block';
            else if (method === 'paypal') paypalFormDiv.style.display = 'block';
            else if (method === 'apple') appleFormDiv.style.display = 'block';

            // update button text accordingly
            if (method === 'card') payButton.innerHTML = '<i class="fas fa-bolt"></i> Pay $200 securely';
            else if (method === 'paypal') payButton.innerHTML = '<i class="fab fa-paypal"></i> Proceed with PayPal';
            else payButton.innerHTML = '<i class="fab fa-apple"></i> Pay with Apple Pay';
        }

        methodChips.forEach(chip => {
            chip.addEventListener('click', () => {
                methodChips.forEach(c => c.classList.remove('active'));
                chip.classList.add('active');
                const method = chip.dataset.method;
                showPaymentMethod(method);
            });
        });

        // billing toggle
        const billingToggle = document.getElementById('billingToggle');
        const billingAddressDiv = document.getElementById('billingAddress');
        billingToggle.addEventListener('click', () => {
            const isVisible = billingAddressDiv.style.display === 'block';
            billingAddressDiv.style.display = isVisible ? 'none' : 'block';
        });

        // COUPON LOGIC
        let discountApplied = false;
        let finalPrice = 200;
        const totalSpan = document.getElementById('totalAmount');
        const couponMsgDiv = document.getElementById('couponMsg');

        function applyCoupon(code) {
            if (code === 'EXTRA10') {
                if (!discountApplied) {
                    finalPrice = 180;
                    totalSpan.innerText = '$180';
                    couponMsgDiv.innerHTML = '<span><i class="fas fa-tag"></i> Coupon EXTRA10 applied</span><span style="color:var(--green);">-10%</span>';
                    discountApplied = true;
                    return true;
                } else {
                    alert('Coupon already used');
                    return false;
                }
            } else if (code === 'LARAVEL20') {
                if (!discountApplied) {
                    finalPrice = 160;
                    totalSpan.innerText = '$160';
                    couponMsgDiv.innerHTML = '<span><i class="fas fa-tag"></i> LARAVEL20 applied</span><span style="color:var(--green);">-$40</span>';
                    discountApplied = true;
                    return true;
                } else {
                    alert('Coupon already active');
                    return false;
                }
            } else if (code !== '') {
                alert('Invalid or expired coupon code');
                return false;
            }
            return false;
        }

        document.getElementById('applyCouponBtn').addEventListener('click', () => {
            const codeInput = document.getElementById('couponCode');
            const code = codeInput.value.trim();
            if (code === '') return;
            applyCoupon(code);
            codeInput.value = '';
        });

        // Payment validation (simulate)
        function validateCardForm() {
            const cardNum = document.getElementById('cardNumber').value.replace(/\s/g, '');
            const expiry = document.getElementById('expiry').value;
            const cvv = document.getElementById('cvv').value;
            const name = document.getElementById('cardName').value.trim();
            if (!cardNum || cardNum.length < 13) return false;
            if (!expiry.match(/^\d{2}\s*\/\s*\d{2}$|^\d{2}\/\d{2}$/)) return false;
            if (!cvv || cvv.length < 3) return false;
            if (name.length < 2) return false;
            return true;
        }

        function validatePaypal() {
            const email = document.getElementById('paypalEmail');
            if (!email.value.includes('@')) return false;
            return true;
        }

        function getActiveMethod() {
            let active = 'card';
            methodChips.forEach(chip => {
                if (chip.classList.contains('active')) active = chip.dataset.method;
            });
            return active;
        }

        // helper to show error shake
        function shakeField(fieldId) {
            const el = document.getElementById(fieldId);
            if (el) {
                el.classList.add('error-shake');
                setTimeout(() => el.classList.remove('error-shake'), 500);
            }
        }

        payButton.addEventListener('click', (e) => {
            e.preventDefault();
            const method = getActiveMethod();
            let isValid = false;
            if (method === 'card') {
                isValid = validateCardForm();
                if (!isValid) {
                    if (!document.getElementById('cardNumber').value.replace(/\s/g, '')) shakeField('cardNumber');
                    if (!document.getElementById('expiry').value) shakeField('expiry');
                    if (!document.getElementById('cvv').value) shakeField('cvv');
                    alert('Please fill card details correctly.');
                    return;
                }
            } else if (method === 'paypal') {
                isValid = validatePaypal();
                if (!isValid) {
                    alert('Please enter a valid PayPal email');
                    return;
                }
            } else if (method === 'apple') {
                isValid = true; // apple simulated
            }

            // Simulate processing
            const btn = payButton;
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Processing...';
            btn.disabled = true;

            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.disabled = false;
                // show success modal
                const modal = document.getElementById('successModal');
                modal.style.display = 'flex';
            }, 1200);
        });

        // close modal and redirect (simulate)
        document.getElementById('closeModalBtn').addEventListener('click', () => {
            document.getElementById('successModal').style.display = 'none';
            alert("🎉 Welcome to Clickmartx! Redirecting to your dashboard (demo).\nYou have been enrolled in Laravel Full Stack Masterclass.");
            // optional redirect
            // window.location.href = "dashboard.html";
        });

        // helper to format card number with spaces
        const cardNumberInput = document.getElementById('cardNumber');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', (e) => {
                let val = e.target.value.replace(/\s/g, '');
                if (val.length > 16) val = val.slice(0, 16);
                let formatted = '';
                for (let i = 0; i < val.length; i++) {
                    if (i > 0 && i % 4 === 0) formatted += ' ';
                    formatted += val[i];
                }
                e.target.value = formatted;
            });
        }
        const expiryInput = document.getElementById('expiry');
        if (expiryInput) {
            expiryInput.addEventListener('input', (e) => {
                let val = e.target.value.replace(/\D/g, '');
                if (val.length >= 2) {
                    val = val.slice(0, 2) + '/' + val.slice(2, 4);
                }
                e.target.value = val;
            });
        }
        const cvvInput = document.getElementById('cvv');
        if (cvvInput) {
            cvvInput.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/\D/g, '').slice(0, 4);
            });
        }

        // set default price if something changes
        finalPrice = 200;
        totalSpan.innerText = '$200';

        // small update: close modal on outside click
        window.onclick = (event) => {
            const modal = document.getElementById('successModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        };
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\itschool\resources\views/payment.blade.php ENDPATH**/ ?>