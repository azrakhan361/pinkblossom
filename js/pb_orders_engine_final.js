/**
 * PinkBlossom Premium UI Logic
 * Consolidates all interactive features: Cart, Wishlist, Search, Sliders.
 */

// --- Global Helpers ---
const formatPrice = (num) => 'Rs. ' + (num || 0).toLocaleString();
const parsePrice = (str) => parseInt(str?.replace(/[^\d]/g, '') || 0);

document.addEventListener('DOMContentLoaded', () => {
    console.log('PinkBlossom UI Initialized');

    try {
        // --- State ---
        let cart = JSON.parse(localStorage.getItem('pinkblossom_cart')) || [];
        let wishlist = JSON.parse(localStorage.getItem('pinkblossom_wishlist')) || [];

        // --- Selectors ---
        const body = document.body;
        const navbar = document.querySelector('.navbar');
        const cartSidebar = document.querySelector('.cart-sidebar');
        const cartOverlay = document.querySelector('.cart-overlay');
        const wishlistSidebar = document.querySelector('.wishlist-sidebar');
        const wishlistOverlay = document.querySelector('.wishlist-overlay');
        const cartItemsContainer = document.querySelector('.cart-items');
        const wishlistItemsContainer = document.querySelector('.wishlist-items');
        const cartCountElements = document.querySelectorAll('.cart-count');
        const totalAmountElement = document.querySelector('.total-amount');

        // --- UI Update: Cart ---
        const updateCartUI = () => {
            const totalItems = cart.reduce((total, item) => total + (item.quantity || 1), 0);
            cartCountElements.forEach(el => el.innerText = totalItems);

            if (cartItemsContainer) {
                if (cart.length === 0) {
                    cartItemsContainer.innerHTML = '<div class="empty-cart-msg">Your bag is empty.</div>';
                    if (totalAmountElement) totalAmountElement.innerText = formatPrice(0);
                } else {
                    let html = '';
                    let totalPrice = 0;
                    cart.forEach((item, index) => {
                        const price = parsePrice(item.price);
                        totalPrice += price * (item.quantity || 1);
                        html += `
                        <div class="cart-item">
                            <img src="${item.image}" alt="${item.name}">
                            <div class="item-details">
                                <h4>${item.name}</h4>
                                <p class="item-price">${item.price}</p>
                                <div class="qty-controls">
                                    <button class="qty-btn minus" data-index="${index}">-</button>
                                    <span class="qty-val">${item.quantity || 1}</span>
                                    <button class="qty-btn plus" data-index="${index}">+</button>
                                    <button class="remove-btn" data-index="${index}"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>`;
                    });
                    cartItemsContainer.innerHTML = html;
                    if (totalAmountElement) totalAmountElement.innerText = formatPrice(totalPrice);
                }
            }
        };

        const saveCart = () => {
            localStorage.setItem('pinkblossom_cart', JSON.stringify(cart));
            updateCartUI();
            if (typeof updateCheckoutSummary === 'function') updateCheckoutSummary();
        };

        // --- UI Update: Wishlist ---
        const updateWishlistUI = () => {
            if (!wishlistItemsContainer) return;
            if (wishlist.length === 0) {
                wishlistItemsContainer.innerHTML = `
                    <div class="wishlist-empty">
                        <i class="far fa-heart"></i>
                        <h4>Your wishlist is empty</h4>
                        <p>Save your favourite fragrances here</p>
                    </div>`;
            } else {
                let html = '';
                wishlist.forEach((item, index) => {
                    html += `
                    <div class="wishlist-item">
                        <div class="wishlist-item-img">
                            <img src="${item.image}" alt="${item.name}">
                        </div>
                        <div class="wishlist-item-info">
                            <h4>${item.name}</h4>
                            <span class="wishlist-item-price">${item.price}</span>
                            <div class="wishlist-item-actions">
                                <button class="wl-add-btn add-to-cart-from-wishlist" data-index="${index}">
                                    <i class="fas fa-shopping-bag"></i> Add to Cart
                                </button>
                                <button class="wl-remove-btn remove-wishlist-btn" data-index="${index}" title="Remove">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>`;
                });
                wishlistItemsContainer.innerHTML = html;
            }

            // Sync heart icons on page
            document.querySelectorAll('.wishlist-btn').forEach(btn => {
                const card = btn.closest('.product-card');
                const addBtn = card?.querySelector('.add-to-cart-btn');
                const id = addBtn?.dataset.id;
                if (id && wishlist.some(i => i.id === id)) {
                    btn.classList.add('active');
                    btn.querySelector('i').className = 'fas fa-heart';
                    btn.style.color = '#ff4d4d';
                } else {
                    btn.classList.remove('active');
                    btn.querySelector('i').className = 'far fa-heart';
                    btn.style.color = '';
                }
            });
        };

        const saveWishlist = () => {
            localStorage.setItem('pinkblossom_wishlist', JSON.stringify(wishlist));
            updateWishlistUI();
        };

        // --- Event Handlers: Global ---
        document.addEventListener('click', (e) => {
            // Cart Sidebar Toggles
            if (e.target.closest('.cart-icon')) { e.preventDefault(); cartSidebar?.classList.add('active'); cartOverlay?.classList.add('active'); }
            if (e.target.closest('.close-cart-btn') || e.target === cartOverlay) { cartSidebar?.classList.remove('active'); cartOverlay?.classList.remove('active'); }

            // Checkout Button in Sidebar
            if (e.target.closest('.checkout-btn')) {
                e.preventDefault();
                if (cart.length === 0) {
                    alert('Your bag is empty!');
                    return;
                }
                window.location.href = 'checkout.php';
            }

            // Wishlist Sidebar Toggles
            if (e.target.closest('.wishlist-icon-btn')) { e.preventDefault(); wishlistSidebar?.classList.add('active'); wishlistOverlay?.classList.add('active'); }
            if (e.target.closest('.close-wishlist-btn') || e.target === wishlistOverlay) { wishlistSidebar?.classList.remove('active'); wishlistOverlay?.classList.remove('active'); }

            // Add to Cart Buttons
            const addBtn = e.target.closest('.add-to-cart-btn');
            if (addBtn) {
                e.preventDefault();
                const product = {
                    id: addBtn.dataset.id,
                    name: addBtn.dataset.name,
                    price: formatPrice(parsePrice(addBtn.dataset.price)),
                    image: addBtn.dataset.image,
                    quantity: parseInt(document.getElementById('qty')?.value || 1)
                };
                const existing = cart.find(i => i.id === product.id);
                if (existing) existing.quantity++;
                else cart.push(product);
                saveCart();
                cartSidebar?.classList.add('active');
                cartOverlay?.classList.add('active');
            }

            // Buy Now Button
            const buyNowBtn = e.target.closest('#buy-now-btn');
            if (buyNowBtn) {
                e.preventDefault();
                const card = buyNowBtn.closest('.product-card') || document.querySelector('.product-details-container');
                if (!card) return;

                const addBtnLoc = card.querySelector('.add-to-cart-btn');
                const product = {
                    id: addBtnLoc?.dataset.id || Date.now(),
                    name: addBtnLoc?.dataset.name || card.querySelector('.product-title')?.innerText,
                    price: formatPrice(parsePrice(addBtnLoc?.dataset.price || card.querySelector('.product-price')?.innerText)),
                    image: addBtnLoc?.dataset.image || card.querySelector('.main-image img')?.src,
                    quantity: parseInt(document.getElementById('qty')?.value || 1)
                };

                const existing = cart.find(i => i.id === product.id);
                if (existing) existing.quantity += product.quantity;
                else cart.push(product);

                saveCart();
                window.location.href = 'checkout.php';
            }

            // Wishlist Heart Buttons
            const wishBtn = e.target.closest('.wishlist-btn');
            if (wishBtn) {
                e.preventDefault();
                const card = wishBtn.closest('.product-card');
                const addBtnLoc = card?.querySelector('.add-to-cart-btn');
                if (!addBtnLoc) return;
                const product = {
                    id: addBtnLoc.dataset.id,
                    name: addBtnLoc.dataset.name,
                    price: formatPrice(parsePrice(addBtnLoc.dataset.price)),
                    image: addBtnLoc.dataset.image
                };
                const idx = wishlist.findIndex(i => i.id === product.id);
                if (idx > -1) wishlist.splice(idx, 1);
                else wishlist.push(product);
                saveWishlist();
            }

            // Cart Controls (Plus/Minus/Remove)
            const qtyBtn = e.target.closest('.qty-btn, .remove-btn');
            if (qtyBtn && qtyBtn.closest('.cart-sidebar')) {
                const idx = parseInt(qtyBtn.dataset.index);
                if (qtyBtn.classList.contains('plus')) cart[idx].quantity++;
                else if (qtyBtn.classList.contains('minus') && cart[idx].quantity > 1) cart[idx].quantity--;
                else if (qtyBtn.classList.contains('remove-btn')) cart.splice(idx, 1);
                saveCart();
            }

            // Wishlist Sidebar Controls
            if (e.target.closest('.add-to-cart-from-wishlist')) {
                const idx = parseInt(e.target.dataset.index);
                const item = wishlist[idx];
                const existing = cart.find(c => c.id === item.id);
                if (existing) existing.quantity++;
                else cart.push({ ...item, quantity: 1 });
                saveCart();
                cartSidebar?.classList.add('active');
                cartOverlay?.classList.add('active');
            }
            if (e.target.closest('.remove-wishlist-btn')) {
                const idx = parseInt(e.target.closest('.remove-wishlist-btn').dataset.index);
                wishlist.splice(idx, 1);
                saveWishlist();
            }

            // Search Toggle
            if (e.target.closest('.search-btn-toggle')) {
                e.preventDefault();
                const searchCont = document.querySelector('.search-container');
                searchCont?.classList.toggle('active');
                searchCont?.querySelector('input')?.focus();
            }
            if (e.target.closest('.search-close')) document.querySelector('.search-container')?.classList.remove('active');

            // Mobile Menu
            if (e.target.closest('.mobile-menu-btn')) {
                document.querySelector('.mobile-menu')?.classList.add('active');
                document.querySelector('.mobile-menu-overlay')?.classList.add('active');
            }
            if (e.target.closest('.close-menu-btn') || e.target.closest('.mobile-menu-overlay')) {
                document.querySelector('.mobile-menu')?.classList.remove('active');
                document.querySelector('.mobile-menu-overlay')?.classList.remove('active');
            }

            // User Dropdown
            const userBtn = e.target.closest('.user-icon-btn');
            const dropdown = document.querySelector('.user-dropdown-content');
            if (userBtn) {
                e.preventDefault();
                dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
            } else if (!e.target.closest('.user-dropdown')) {
                if (dropdown) dropdown.style.display = 'none';
            }
        });

        // --- Checkout Logic ---
        const updateCheckoutSummary = () => {
            const container = document.getElementById('checkout-items');
            if (!container) return;
            const subtotalEl = document.getElementById('checkout-subtotal');
            const shippingEl = document.getElementById('checkout-shipping');
            const totalEl = document.getElementById('checkout-total');

            let subtotal = 0;
            let html = '';
            cart.forEach(item => {
                const price = parsePrice(item.price);
                const lineTotal = price * (item.quantity || 1);
                subtotal += lineTotal;
                html += `
                <div class="checkout-item">
                    <div class="item-main">
                        <img src="${item.image}" alt="${item.name}">
                        <div class="item-info">
                            <h4>${item.name}</h4>
                            <p>${item.quantity} x ${item.price}</p>
                        </div>
                    </div>
                    <strong>${formatPrice(lineTotal)}</strong>
                </div>`;
            });
            container.innerHTML = html || '<p>Your bag is empty.</p>';

            const shipping = subtotal > 0 && subtotal < 4000 ? 200 : 0;
            if (subtotalEl) subtotalEl.innerText = formatPrice(subtotal);
            if (shippingEl) {
                shippingEl.innerText = shipping === 0 ? (subtotal >= 4000 ? 'FREE' : 'Rs. 0') : formatPrice(shipping);
                shippingEl.style.color = shipping === 0 && subtotal >= 4000 ? '#44a08d' : '';
            }
            if (totalEl) totalEl.innerText = formatPrice(subtotal + shipping);
        };

        // --- Hero Slider ---
        const runHeroSlider = () => {
            const slides = document.querySelectorAll('.slide');
            if (slides.length < 2) return;
            let current = 0;
            setInterval(() => {
                slides[current].classList.remove('active');
                current = (current + 1) % slides.length;
                slides[current].classList.add('active');
            }, 5000);
        };

        // --- Initialization ---
        updateCartUI();
        updateWishlistUI();
        updateCheckoutSummary();
        runHeroSlider();

        // Scroll reveals
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => { if (entry.isIntersecting) entry.target.classList.add('active'); });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // Checkout form submission
        const checkoutForm = document.getElementById('checkout-form');
        checkoutForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = document.getElementById('place-order-btn');
            if (btn) btn.disabled = true;
            btn.querySelector('.btn-text').style.display = 'none';
            btn.querySelector('.btn-loader').style.display = 'inline-block';

            const formData = new FormData(checkoutForm);
            const orderData = {
                order_number: 'PB-' + Math.floor(10000 + Math.random() * 90000),
                fname: formData.get('fname'),
                lname: formData.get('lname'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                address: formData.get('address'),
                city: formData.get('city'),
                zip: formData.get('zip'),
                payment_method: formData.get('payment_method'),
                payment_details: formData.get('payment_method') === 'bank' ? 'TRX ID: ' + document.getElementById('bank_trx_id')?.value : 'Manual Check Required',
                total_amount: document.getElementById('checkout-total')?.innerText || '0',
                items: cart
            };

            try {
                const res = await fetch('place_order.php', { method: 'POST', body: JSON.stringify(orderData) });
                const result = await res.json();
                if (result.success) {
                    const modal = document.getElementById('order-success-modal');
                    if (modal) {
                        modal.style.display = 'flex';
                        document.getElementById('success-order-id').innerText = '#' + orderData.order_number;
                        document.getElementById('success-email').innerText = orderData.email;
                    }
                    cart = [];
                    saveCart();
                } else alert(result.message);
            } catch (err) { console.error(err); alert('Order failed. Try again.'); }
            finally { if (btn) btn.disabled = false; }
        });

    } catch (err) {
        console.error('PinkBlossom UI Error:', err);
    }
});
