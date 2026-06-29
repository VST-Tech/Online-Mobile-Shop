<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/cart.css">
    <title>Your Cart - Online Mobile Shop</title>
    <style>
        /* डिलीट बटन के लिए अतिरिक्त सुंदर स्टाइल */
        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: background 0.2s ease;
        }
        .delete-btn:hover {
            background-color: #bd2130;
        }
        .cart-table th:last-child, .cart-table td:last-child {
            text-align: center; /* एक्शन कॉलम को सेंटर अलाइन करने के लिए */
        }
    </style>
</head>
<body>

    <header>
        <img src="image/02.png" alt="Online Mobile Shop Logo">
        <a href="Home.php" style="color: #333; margin-left: 20px; text-decoration: none; font-weight: bold;">← Back to Shop</a>
    </header>

    <main class="cart-wrapper">
        <h1>Shopping Cart</h1>
        
        <div id="cart-container">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th> </tr>
                </thead>
                <tbody id="cart-items-body">
                </tbody>
            </table>
            
            <div class="cart-total-section">
                Total Amount: <span id="cart-grand-total">₹0</span>
            </div>
            
            <div style="text-align: right;">
                <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
            </div>
        </div>

        <div id="empty-cart-msg" class="empty-message" style="display: none;">
            Your cart is empty. <a href="Home.php">Click here to shop mobiles.</a>
        </div>
    </main>

    <script>
        (() => {
            const CART_KEY = 'oms_cart';
            const itemsBody = document.getElementById('cart-items-body');
            const grandTotalEl = document.getElementById('cart-grand-total');
            const cartContainer = document.getElementById('cart-container');
            const emptyMsg = document.getElementById('empty-cart-msg');

            // 1. LocalStorage से कार्ट डेटा लोड करना
            function getCartItems() {
                try {
                    return JSON.parse(localStorage.getItem(CART_KEY)) || {};
                } catch(e) {
                    return {};
                }
            }

            // 2. कार्ट डेटा को LocalStorage में वापस सेव करना
            function saveCartItems(cart) {
                localStorage.setItem(CART_KEY, JSON.stringify(cart));
            }

            // 3. आइटम डिलीट करने का फंक्शन
            window.deleteCartItem = (productId) => {
                const cart = getCartItems();
                if (cart[productId]) {
                    delete cart[productId]; // ऑब्जेक्ट से आइटम डिलीट करें
                    saveCartItems(cart);     // सेव करें
                    displayCart();          // स्क्रीन दोबारा रेंडर करें
                }
            };

            // 4. कार्ट में मौजूद प्रोडक्ट्स को इमेज और डिलीट बटन सहित शो करना
            function displayCart() {
                const cart = getCartItems();
                const cartArray = Object.values(cart);

                if (cartArray.length === 0) {
                    cartContainer.style.display = 'none';
                    emptyMsg.style.display = 'block';
                    return;
                }

                cartContainer.style.display = 'block';
                emptyMsg.style.display = 'none';
                itemsBody.innerHTML = ''; 
                let grandTotal = 0;

                cartArray.forEach(item => {
                    const itemTotal = item.price * item.qty;
                    grandTotal += itemTotal;

                    let imagePath = item.img || `image/${item.title.toLowerCase()}01.png`; 

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>
                            <div class="product-info">
                                <img src="${imagePath}" class="cart-product-img" alt="${item.title}" onerror="this.src='image/02.png';">
                                <div>
                                    <strong style="font-size: 16px;">${item.title}</strong>
                                </div>
                            </div>
                        </td>
                        <td>₹${item.price.toLocaleString('en-IN')}</td>
                        <td>
                            <span class="quantity-badge">${item.qty}</span>
                        </td>
                        <td><strong>₹${itemTotal.toLocaleString('en-IN')}</strong></td>
                        <td>
                            <button class="delete-btn" onclick="deleteCartItem('${item.id}')">Remove</button>
                        </td>
                    `;
                    itemsBody.appendChild(row);
                });

                // ग्रैंड टोटल अपडेट करना
                grandTotalEl.textContent = `₹${grandTotal.toLocaleString('en-IN')}`;
            }

            // पेज लोड होने पर कार्ट दिखाएं
            document.addEventListener('DOMContentLoaded', displayCart);
        })();
        document.addEventListener('DOMContentLoaded', () => {
    const CART_KEY = 'oms_cart';

    // 1. LocalStorage से कार्ट डेटा पढ़ना
    function getCartItems() {
        try {
            return JSON.parse(localStorage.getItem(CART_KEY)) || {};
        } catch(e) {
            return {};
        }
    }

    // 2. LocalStorage में कार्ट डेटा सुरक्षित करना
    function saveCartItems(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
    }

    // 3. सभी "Add to Cart" बटन्स पर क्लिक इवेंट सेट करना
    const addToCartButtons = document.querySelectorAll('.add-to-cart');

    addToCartButtons.forEach((button, index) => {
        button.addEventListener('click', (e) => {
            const productDiv = e.target.parentElement;
            
            // प्रोडक्ट की जानकारी निकालना
            const title = productDiv.querySelector('h2').textContent.trim();
            const priceText = productDiv.querySelector('h3').textContent;
            
            // कीमत से ₹ हटाकर केवल नंबर निकालना (उदा: ₹79000 -> 79000)
            const price = parseInt(priceText.replace(/[^0-9]/g, ''), 10); 
            const imgEl = productDiv.querySelector('img');
            const img = imgEl ? imgEl.getAttribute('src') : '';
            
            // प्रत्येक प्रोडक्ट के लिए एक विशिष्ट ID (जैसे: prod_0, prod_1)
            const productId = `prod_${index}`;
            const cart = getCartItems();

            // यदि प्रोडक्ट पहले से कार्ट में है तो मात्रा (Quantity) बढ़ाएं
            if (cart[productId]) {
                cart[productId].qty += 1;
            } else {
                cart[productId] = {
                    id: productId,
                    title: title,
                    price: price,
                    img: img,
                    qty: 1
                };
            }

            saveCartItems(cart);
            alert(`${title} को सफलतापूर्वक कार्ट में जोड़ा गया!`);
        });
    });
});
    </script>
</body>
</html>