<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Online Mobile Shop</title>
    <style>
        /* --- CSS (Design & Styling) --- */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
        }
        header {
            background-color: #fff;
            padding: 15px 40px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        header img {
            height: 40px;
        }
        .back-btn {
            color: #0056b3;
            text-decoration: none;
            font-weight: 600;
        }
        .checkout-wrapper {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
        }
        @media (max-width: 768px) {
            .checkout-wrapper {
                grid-template-columns: 1fr;
            }
        }
        .card {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        h2 {
            margin-top: 0;
            border-bottom: 2px solid #eaeaea;
            padding-bottom: 10px;
            color: #222;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 15px;
        }
        .form-group textarea {
            resize: vertical;
            height: 80px;
        }
        
        #card-details-section {
            background: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #007bff;
            border-radius: 4px;
            margin-top: 15px;
        }
        .card-row {
            display: flex;
            gap: 15px;
        }
        .card-row .form-group {
            flex: 1;
        }

        .order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #f1f1f1;
        }
        .order-item img {
            width: 50px;
            height: 50px;
            object-fit: contain;
            margin-right: 15px;
        }
        .order-item-details {
            display: flex;
            align-items: center;
        }
        .totals-section {
            margin-top: 20px;
            font-size: 16px;
        }
        .totals-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .grand-total {
            font-size: 20px;
            font-weight: bold;
            color: #28a745;
            border-top: 2px dashed #ddd;
            padding-top: 15px;
            margin-top: 15px;
        }
        .place-order-btn {
            background-color: #28a745;
            color: white;
            border: none;
            width: 100%;
            padding: 15px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 20px;
        }
        .place-order-btn:hover {
            background-color: #218838;
        }

        /* Success Screen Styling */
        .success-card {
            text-align: center;
            max-width: 600px;
            margin: 50px auto;
            padding: 40px;
        }
        .success-icon {
            font-size: 60px;
            color: #28a745;
            margin-bottom: 20px;
        }
        .shop-more-btn {
            display: inline-block;
            margin-top: 20px;
            color: #fff;
            background: #007bff;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <header>
        <img src="image/02.png" alt="Online Mobile Shop Logo" onerror="this.src='https://via.placeholder.com/150x40?text=Mobile+Shop';">
        <a href="view.php" class="back-btn" id="header-back-btn">← Back to Cart</a>
    </header>

    <main class="checkout-wrapper" id="checkout-main-content" style="display: none;">
        <div class="card">
            <h2>Shipping & Billing Details</h2>
            <form id="checkout-form" onsubmit="event.preventDefault(); handlePlaceOrder();">
                <div class="form-group">
                    <label for="name">Full Name *</label>
                    <input type="text" id="name" required placeholder="John Doe">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" required placeholder="john@example.com">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" required placeholder="9876543210">
                </div>

                <div class="form-group">
                    <label for="address">Full Delivery Address *</label>
                    <textarea id="address" required placeholder="House No, Street, Landmark, City..."></textarea>
                </div>

                <div class="form-group">
                    <label for="payment">Payment Method *</label>
                    <select id="payment" required>
                        <option value="COD">Cash on Delivery (COD)</option>
                        <option value="CARD">Credit / Debit Card</option>
                    </select>
                </div>

                <div id="card-details-section" style="display: none;">
                    <h3 style="margin-top: 0; font-size: 16px; color: #007bff;">Card Details</h3>
                    <div class="form-group">
                        <label for="card-number">Card Number</label>
                        <input type="text" id="card-number" placeholder="1234 5678 9101 1121" maxlength="19">
                    </div>
                    <div class="card-row">
                        <div class="form-group">
                            <label for="card-expiry">Expiry Date</label>
                            <input type="text" id="card-expiry" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="form-group">
                            <label for="card-cvv">CVV</label>
                            <input type="password" id="card-cvv" placeholder="123" maxlength="3">
                        </div>
                    </div>
                </div>

                <button type="submit" class="place-order-btn">Confirm & Place Order</button>
            </form>
        </div>

        <div class="card" style="height: fit-content;">
            <h2>Order Summary</h2>
            <div id="summary-items-container"></div>

            <div class="totals-section">
                <div class="totals-row">
                    <span>Subtotal</span>
                    <span id="summary-subtotal">₹0</span>
                </div>
                <div class="totals-row">
                    <span>Shipping Charges</span>
                    <span style="color: #28a745; font-weight: 600;">FREE</span>
                </div>
                <div class="totals-row grand-total">
                    <span>Total Amount</span>
                    <span id="summary-grand-total">₹0</span>
                </div>
            </div>
        </div>
    </main>

    <div id="empty-checkout-msg" style="display: none;">
        <div class="card" style="max-width: 500px; margin: 50px auto; text-align: center;">
            <h2>Your Cart is Empty!</h2>
            <p>You cannot proceed to checkout without adding products to your cart.</p>
            <a href="Home.php" class="shop-more-btn">Shop Mobiles Now</a>
        </div>
    </div>

    <div id="order-success-section" style="display: none;">
        <div class="card success-card">
            <div class="success-icon">✓</div>
            <h2 style="color: #28a745; margin-bottom: 10px;">Order Successfully Placed!</h2>
            
            <p style="font-size: 18px; color: #111; font-weight: bold; background-color: #eafaf1; padding: 10px; border-radius: 4px; display: inline-block;">
                Aapka order successfully add ho chuka hai.
            </p>
            
            <p style="font-size: 15px; color: #555; margin-top: 15px;">Thank you <strong id="success-user-name"></strong>, aapka order humein mil gaya hai.</p>
            <p style="color: #777; font-size: 14px;">Order ki updates <span id="success-user-email"></span> par bhej di jayengi.</p>
            
            <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; font-weight: bold; color: #28a745; font-size: 18px;">
                Total Amount: <span id="success-total-amount"></span> (via <span id="success-payment-method"></span>)
            </div>
            
            <p style="color: #666; font-size: 14px;">Aapka mobile agle 3-5 working days mein deliver ho jayega.</p>
            <a href="Home.php" class="shop-more-btn" style="background: #28a745;">Continue Shopping</a>
        </div>
    </div>

    <script>
        const CART_KEY = 'oms_cart';
        
        const mainContent = document.getElementById('checkout-main-content');
        const emptyMsg = document.getElementById('empty-checkout-msg');
        const successSection = document.getElementById('order-success-section');
        const backBtn = document.getElementById('header-back-btn');
        
        const itemsContainer = document.getElementById('summary-items-container');
        const subtotalEl = document.getElementById('summary-subtotal');
        const grandTotalEl = document.getElementById('summary-grand-total');
        
        const paymentSelect = document.getElementById('payment');
        const cardSection = document.getElementById('card-details-section');
        const cardInputs = cardSection.querySelectorAll('input');

        let currentOrderTotal = "₹0";

        // कार्ड सेक्शन शो/हाइड करना
        paymentSelect.addEventListener('change', (e) => {
            if (e.target.value === 'CARD') {
                cardSection.style.display = 'block';
                cardInputs.forEach(input => input.setAttribute('required', 'true'));
            } else {
                cardSection.style.display = 'none';
                cardInputs.forEach(input => {
                    input.removeAttribute('required');
                    input.value = '';
                });
            }
        });

        function getCartItems() {
            try { return JSON.parse(localStorage.getItem(CART_KEY)) || {}; }
            catch(e) { return {}; }
        }

        // कार्ट समरी लोड करना
        function loadCheckoutSummary() {
            const cart = getCartItems();
            const cartArray = Object.values(cart);

            if (cartArray.length === 0) {
                mainContent.style.display = 'none';
                emptyMsg.style.display = 'block';
                successSection.style.display = 'none';
                return;
            }

            mainContent.style.display = 'grid';
            emptyMsg.style.display = 'none';
            successSection.style.display = 'none';
            itemsContainer.innerHTML = '';
            
            let grandTotal = 0;

            cartArray.forEach(item => {
                const itemTotal = item.price * item.qty;
                grandTotal += itemTotal;

                let imagePath = item.img || `image/02.png`;

                const div = document.createElement('div');
                div.className = 'order-item';
                div.innerHTML = `
                    <div class="order-item-details">
                        <img src="${imagePath}" alt="${item.title}" onerror="this.src='image/02.png';">
                        <div>
                            <strong style="font-size: 15px;">${item.title}</strong><br>
                            <span style="font-size: 13px; color: #666;">Qty: ${item.qty} × ₹${item.price.toLocaleString('en-IN')}</span>
                        </div>
                    </div>
                    <div>
                        <strong>₹${itemTotal.toLocaleString('en-IN')}</strong>
                    </div>
                `;
                itemsContainer.appendChild(div);
            });

            currentOrderTotal = `₹${grandTotal.toLocaleString('en-IN')}`;
            subtotalEl.textContent = currentOrderTotal;
            grandTotalEl.textContent = currentOrderTotal;
        }

        // ऑर्डर सबमिट होने पर ट्रिगर होने वाला फंक्शन
        function handlePlaceOrder() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const paymentMethod = document.getElementById('payment').value;

            // डेटा को सक्सेस स्क्रीन में रेंडर करना
            document.getElementById('success-user-name').textContent = name;
            document.getElementById('success-user-email').textContent = email;
            document.getElementById('success-total-amount').textContent = currentOrderTotal;
            document.getElementById('success-payment-method').textContent = paymentMethod === 'COD' ? 'Cash on Delivery (COD)' : 'Credit/Debit Card';

            // फॉर्म छुपाकर सक्सेस मैसेज स्क्रीन दिखाना
            mainContent.style.display = 'none';
            backBtn.style.display = 'none';
            successSection.style.display = 'block';

            // लोकल स्टोरेज कार्ट को तुरंत डिलीट करना
            localStorage.removeItem(CART_KEY);
        }

        document.addEventListener('DOMContentLoaded', loadCheckoutSummary);
    </script>
</body>
</html>