// Product page behaviour: dropdowns, search, cart, buy-now, accessibility, and JSON Rendering
(() => {
    // 1. आपकी JSON प्रोडक्ट लिस्ट (डेटा सोर्स)
    const jsonData = {
      "products": [
        { "id": 1, "name": "Apple", "image": "image/apple01.png", "price": 79000 },
        { "id": 2, "name": "Apple", "image": "image/apple02.png", "price": 32000 },
        { "id": 3, "name": "Apple", "image": "image/apple03.png", "price": 35000 },
        { "id": 4, "name": "Apple", "image": "image/apple04.png", "price": 47000 },
        { "id": 5, "name": "Apple", "image": "image/apple05.png", "price": 49000 },
        { "id": 6, "name": "Apple", "image": "image/apple06.png", "price": 55000 },
        { "id": 7, "name": "Apple", "image": "image/Apple07.png", "price": 45000 },
        { "id": 8, "name": "Apple", "image": "image/Apple08.png", "price": 66000 },
        { "id": 9, "name": "Apple", "image": "image/Apple09.png", "price": 48000 },
        { "id": 10, "name": "Samsung", "image": "image/samsung01.png", "price": 89999 },
        { "id": 11, "name": "Samsung", "image": "image/samsung02.png", "price": 11000 },
        { "id": 12, "name": "Samsung", "image": "image/samsung03.png", "price": 12500 },
        { "id": 13, "name": "Samsung", "image": "image/samsung04.png", "price": 20000 },
        { "id": 14, "name": "Samsung", "image": "image/samsung05.png", "price": 19000 },
        { "id": 15, "name": "Samsung", "image": "image/samsung06.png", "price": 16000 },
        { "id": 16, "name": "Samsung", "image": "image/samsung07.png", "price": 13000 },
        { "id": 17, "name": "Samsung", "image": "image/samsung08.png", "price": 14000 },
        { "id": 18, "name": "Samsung", "image": "image/samsung09.png", "price": 15500 },
        { "id": 19, "name": "OnePlus", "image": "image/One01.png", "price": 34000 },
        { "id": 20, "name": "OnePlus", "image": "image/One02.png", "price": 25000 },
        { "id": 21, "name": "OnePlus", "image": "image/One03.png", "price": 20000 },
        { "id": 22, "name": "OnePlus", "image": "image/One04.png", "price": 36000 },
        { "id": 23, "name": "Realme", "image": "image/r01.png", "price": 35000 },
        { "id": 24, "name": "Realme", "image": "image/r02.png", "price": 10000 },
        { "id": 25, "name": "Realme", "image": "image/r03.png", "price": 13000 },
        { "id": 26, "name": "Realme", "image": "image/r04.png", "price": 12000 },
        { "id": 27, "name": "Xiaomi", "image": "image/mi01.png", "price": 35000 },
        { "id": 28, "name": "Xiaomi", "image": "image/mi02.png", "price": 25000 },
        { "id": 29, "name": "Xiaomi", "image": "image/mi03.png", "price": 22000 },
        { "id": 30, "name": "Xiaomi", "image": "image/mi04.png", "price": 30000 },
        { "id": 31, "name": "Xiaomi", "image": "image/mi05.png", "price": 23000 },
        { "id": 32, "name": "Xiaomi", "image": "image/mi06.png", "price": 24000 },
        { "id": 33, "name": "Vivo", "image": "image/v01.png", "price": 29000 },
        { "id": 34, "name": "Vivo", "image": "image/v02.png", "price": 20000 },
        { "id": 35, "name": "Vivo", "image": "image/v03.png", "price": 25000 },
        { "id": 36, "name": "Vivo", "image": "image/v04.png", "price": 30000 }
      ]
    };

    // Helpers
    const qs = s => document.querySelector(s);
    const qsa = s => Array.from(document.querySelectorAll(s));
    const formatPrice = p => typeof p === 'number' ? `₹${p.toLocaleString('en-IN')}` : p;

    // 2. JSON डेटा से प्रोडक्ट्स को HTML के अंदर शो (Render) करना
    function renderProductsFromJSON() {
        const main = qs('main');
        if (!main) return;

        // पुराने मैन्युअल लिखे हुए divs को साफ़ करना (यदि कोई हो)
        qsa('main > div').forEach(el => el.remove());

        // JSON एरे का उपयोग करके नए divs बनाना
        jsonData.products.forEach(product => {
            const productEl = document.createElement('div');
            productEl.setAttribute('data-id', `p${product.id}`);
            
            productEl.innerHTML = `
                <img src="${product.image}" alt="Product Image" width="300">
                <h2>${product.name}</h2>
                <p>High quality ${product.name} Phone with noise cancellation.</p>
                <h3>Price: ${formatPrice(product.price)}</h3>
                <button class="add-to-cart">Add to Cart</button>
                <button class="buy-now">Buy Now</button>
            `;
            main.appendChild(productEl);
        });
    }

    // Dropdown menus (Account / Cart)
    function initDropdowns() {
        qsa('.dropdown').forEach(drop => {
            const btn = drop.querySelector('.dropbtn');
            const menu = drop.querySelector('.dropdown-content');
            if (!btn || !menu) return;
            btn.setAttribute('aria-haspopup', 'true');
            btn.setAttribute('aria-expanded', 'false');
            menu.setAttribute('role', 'menu');
            
            btn.addEventListener('click', e => {
                const expanded = btn.getAttribute('aria-expanded') === 'true';
                btn.setAttribute('aria-expanded', String(!expanded));
                menu.classList.toggle('open', !expanded);
            });
            
            // close on outside click
            document.addEventListener('click', ev => {
                if (!drop.contains(ev.target)) {
                    btn.setAttribute('aria-expanded', 'false');
                    menu.classList.remove('open');
                }
            });
        });
    }

    // Product model extraction (Fixed Price extraction bug)
    function readProducts() {
        const items = qsa('main > div');
        return items.map((el, idx) => {
            const img = el.querySelector('img')?.getAttribute('src') || '';
            const title = el.querySelector('h2')?.textContent?.trim() || `Product ${idx+1}`;
            const desc = el.querySelector('p')?.textContent?.trim() || '';
            const priceText = el.querySelector('h3')?.textContent || '';
            
            // Fixed: केवल अंकों को निकालकर सही नंबर में बदलें
            const cleanPrice = priceText.replace(/[^0-9]/g, '');
            const price = cleanPrice ? parseInt(cleanPrice, 10) : null;
            
            const id = el.getAttribute('data-id') || `p${idx+1}`;
            el.setAttribute('data-id', id);
            return { id, el, img, title, desc, price };
        });
    }

    // Cart stored in localStorage under 'oms_cart'
    const CART_KEY = 'oms_cart';
    function loadCart() {
        try { return JSON.parse(localStorage.getItem(CART_KEY)) || {}; }
        catch(e) { return {}; }
    } 
    
    function saveCart(cart) {
        localStorage.setItem(CART_KEY, JSON.stringify(cart));
        updateCartUI(cart);
    }

    // Update minimal cart UI: sets cart count on Cart button if present
    function updateCartUI(cart) {
        const count = Object.values(cart).reduce((s,n) => s + n.qty, 0);
        const cartBtns = qsa('.dropbtn').filter(b => b.textContent.trim().toLowerCase().startsWith('cart'));
        cartBtns.forEach(b => {
            let badge = b.querySelector('.cart-count');
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'cart-count';
                badge.setAttribute('aria-hidden','true');
                b.appendChild(badge);
            }
            badge.textContent = count > 0 ? ` (${count})` : '';
        });
    }

    // Add to cart action (Fixed: Added product image storage)
    function addToCartAction(products) {
        qsa('.add-to-cart').forEach((btn, idx) => {
            btn.addEventListener('click', e => {
                const product = products[idx];
                if (!product) return;
                const cart = loadCart();
                
                // Fixed: यहाँ पर 'img' प्रॉपर्टी को भी कार्ट ऑब्जेक्ट में पास किया गया है
                const existing = cart[product.id] || { 
                    id: product.id, 
                    title: product.title, 
                    price: product.price || 0, 
                    img: product.img, // अलग-अलग इमेज लोड करने के लिए ज़रूरी बदलाव
                    qty: 0 
                };
                
                existing.qty += 1;
                cart[product.id] = existing;
                saveCart(cart);
                showToast(`${product.title} added to cart.`);
            });
        });
    }

    // Buy now action: shortcut to checkout
    function buyNowAction(products) {
        qsa('.buy-now').forEach((btn, idx) => {
            btn.addEventListener('click', e => {
                const product = products[idx];
                if (!product) return;
                const cart = {};
                // Fixed: यहाँ भी इमेज पास की गई है ताकि सीधे "Buy Now" करने पर भी इमेज दिखे
                cart[product.id] = { id: product.id, title: product.title, price: product.price || 0, img: product.img, qty: 1 };
                saveCart(cart);
                
                const checkoutUrl = 'checkout.php';
                if (location.pathname.endsWith('index.php') || location.pathname.endsWith('.html') || location.pathname === '/') {
                    location.href = checkoutUrl;
                } else {
                    showToast(`Proceeding to checkout for ${product.title}.`);
                    setTimeout(() => location.href = checkoutUrl, 700);
                }
            });
        });
    }

    // Search box behaviour: filter product divs based on title/desc/price
    function initSearch(products) {
        const input = qs('header input[type="text"]');
        const button = qs('header button[type="submit"]');
        if (!input) return;
        const perform = () => {
            const q = input.value.trim().toLowerCase();
            products.forEach(p => {
                const text = (p.title + ' ' + p.desc + ' ' + (p.price || '')).toLowerCase();
                p.el.style.display = q === '' || text.includes(q) ? '' : 'none';
            });
        };
        input.value = ''; // पुराना सर्च साफ़ करें
        input.addEventListener('input', perform);
        if (button) button.addEventListener('click', e => { e.preventDefault(); perform(); });
    }

    // Simple toast for feedback
    let toastTimer = null;
    function showToast(text) {
        let toast = qs('#om-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.id = 'om-toast';
            toast.style.position = 'fixed';
            toast.style.right = '16px';
            toast.style.bottom = '16px';
            toast.style.background = 'rgba(0,0,0,0.8)';
            toast.style.color = '#fff';
            toast.style.padding = '10px 14px';
            toast.style.borderRadius = '6px';
            toast.style.fontSize = '14px';
            toast.style.zIndex = '9999';
            toast.style.transition = 'opacity 0.3s ease';
            document.body.appendChild(toast);
        }
        toast.textContent = text;
        toast.style.opacity = '1';
        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => { toast.style.opacity = '0'; }, 2400);
    }

    // Small accessibility & keyboard support
    function initKeyboardSupport() {
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                qsa('.dropdown .dropdown-content.open').forEach(m => m.classList.remove('open'));
                qsa('.dropbtn[aria-expanded="true"]').forEach(b => b.setAttribute('aria-expanded', 'false'));
            }
        });
    }

    // Provide product listing enhancement: add tabindex, role and aria labels
    function enhanceProductMarkup(products) {
        products.forEach(p => {
            p.el.setAttribute('tabindex', '0');
            p.el.setAttribute('role', 'group');
            const priceEl = p.el.querySelector('h3');
            if (priceEl && p.price != null) priceEl.setAttribute('aria-label', `Price ${p.price}`);
        });
    }

    // Init all
    function init() {
        renderProductsFromJSON(); 
        initDropdowns();
        const products = readProducts(); 
        enhanceProductMarkup(products);
        addToCartAction(products);
        buyNowAction(products);
        initSearch(products);
        initKeyboardSupport();
        updateCartUI(loadCart());
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();