<?php include 'frontheader.php'; ?>

<main class="checkout-page section">
    <div class="container">
        <h1 class="section-title reveal">Secure Checkout</h1>
        <p class="section-subtitle reveal">Complete your order by providing your shipping and payment details.</p>

        <div class="checkout-container">
            <!-- Billing Details Form -->
            <div class="checkout-form-col reveal">
                <div class="checkout-card">
                    <h3 class="checkout-subtitle"><i class="fas fa-shipping-fast"></i> Shipping Details</h3>
                    <form id="checkout-form" class="needs-validation auth-form-integrated" novalidate>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="fname" class="form-label">First Name</label>
                                <input type="text" id="fname" name="fname" class="form-control" placeholder="Jane" required>
                                <div class="invalid-feedback">First name is required.</div>
                            </div>
                            <div class="form-group">
                                <label for="lname" class="form-label">Last Name</label>
                                <input type="text" id="lname" name="lname" class="form-control" placeholder="Doe" required>
                                <div class="invalid-feedback">Last name is required.</div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="jane@example.com" required>
                            <div class="invalid-feedback">A valid email is required.</div>
                        </div>

                        <div class="form-group">
                            <label for="address" class="form-label">Street Address</label>
                            <input type="text" id="address" name="address" class="form-control" placeholder="House number and street name" required>
                            <div class="invalid-feedback">Address is required.</div>
                        </div>

                        <div class="form-group">
                            <input type="text" id="address2" name="address2" class="form-control" placeholder="Apartment, suite, unit etc. (optional)">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city" class="form-label">City</label>
                                <select id="city" name="city" class="form-control" required>
                                    <option value="" disabled selected>Select City</option>
                                    <option value="Karachi">Karachi</option>
                                    <option value="Lahore">Lahore</option>
                                    <option value="Islamabad">Islamabad</option>
                                    <option value="Rawalpindi">Rawalpindi</option>
                                    <option value="Faisalabad">Faisalabad</option>
                                    <option value="Multan">Multan</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="zip" class="form-label">Postcode / ZIP</label>
                                <input type="text" id="zip" name="zip" class="form-control" placeholder="75500" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="+92 3XX XXXXXXX" required>
                        </div>

                        <h3 class="checkout-subtitle" style="margin-top: 40px;"><i class="fas fa-credit-card"></i> Payment Method</h3>
                        <div class="payment-methods">
                            <div class="payment-option">
                                <input type="radio" id="cod" name="payment_method" value="cod" checked>
                                <label for="cod">
                                    <span class="method-title">Cash on Delivery (COD)</span>
                                    <span class="method-desc">Pay with cash when your order is delivered.</span>
                                </label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" id="card" name="payment_method" value="card">
                                <label for="card">
                                    <span class="method-title">Credit / Debit Card</span>
                                    <span class="method-desc">Securely pay using your Visa, Mastercard or Amex.</span>
                                </label>
                            </div>

                            <!-- Integrated Card Input Fields (Hidden by default) -->
                            <div id="card-details-fields" class="payment-details-box" style="display: none;">
                                <div class="form-group">
                                    <label class="form-label">Card Number</label>
                                    <input type="text" class="form-control" placeholder="1234 5678 9101 1121" id="card_num" maxlength="19">
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Expiry Date</label>
                                        <input type="text" class="form-control" placeholder="MM / YY" id="card_exp" maxlength="5">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">CVV</label>
                                        <input type="password" class="form-control" placeholder="123" id="card_cvv" maxlength="4">
                                    </div>
                                </div>
                                <p class="secure-notice"><i class="fas fa-lock"></i> Your transaction is encrypted and secure.</p>
                            </div>

                            <div class="payment-option">
                                <input type="radio" id="bank" name="payment_method" value="bank">
                                <label for="bank">
                                    <span class="method-title">Direct Bank Transfer</span>
                                    <span class="method-desc">Transfer funds directly to our local bank account.</span>
                                </label>
                            </div>

                            <!-- Bank Transfer Details (Hidden by default) -->
                            <div id="bank-details-box" class="payment-details-box" style="display: none;">
                                <div class="bank-info-item">
                                    <strong>Account Name:</strong> <span>PinkBlossom Fragrances</span>
                                </div>
                                <div class="bank-info-item">
                                    <strong>Bank Name:</strong> <span>Meezan Bank</span>
                                </div>
                                <div class="bank-info-item">
                                    <strong>Account Number:</strong> <span>1234-5678-9012-3456</span>
                                </div>
                                <div class="bank-info-item">
                                    <strong>IBAN:</strong> <span>PK00 MEZN 0000 1234 5678 9012</span>
                                </div>
                                <div class="form-group" style="margin-top: 20px;">
                                    <label class="form-label">Transaction ID / Reference #</label>
                                    <input type="text" class="form-control" id="bank_trx_id" placeholder="TRX-XXXXXX" style="background: #fff;">
                                    <small style="color: var(--text-muted);">Enter the reference number from your bank transfer slip.</small>
                                </div>
                                <p class="payment-instruction"><i class="fas fa-info-circle"></i> Please use your Order ID as the payment reference. Your order will not be shipped until the funds have cleared in our account.</p>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth checkout-submit-btn" id="place-order-btn" style="margin-top: 30px;">
                            <span class="btn-text">Place Order</span>
                            <span class="btn-loader" style="display: none;"><i class="fas fa-spinner fa-spin"></i> Processing...</span>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="checkout-summary-col reveal">
                <div class="order-summary-box">
                    <h3>Order Summary</h3>
                    <div class="summary-items" id="checkout-items">
                        <!-- Items Injected by JS -->
                        <div class="loading-items">
                            <i class="fas fa-circle-notch fa-spin"></i>
                            <p>Calculating total...</p>
                        </div>
                    </div>

                    <div class="summary-totals">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <strong id="checkout-subtotal">Rs. 0</strong>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span id="checkout-shipping" class="free-shipping">FREE</span>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-row total">
                            <span>Grand Total</span>
                            <strong id="checkout-total">Rs. 0</strong>
                        </div>
                    </div>
                    
                    <div class="trust-badges">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-apple-pay"></i>
                        <i class="fas fa-shield-alt"></i>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<!-- Success Modal (Hidden) -->
<div id="order-success-modal" class="modal-overlay" style="display:none;">
    <div class="modal-content success-card">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h2>Thank You for Your Order!</h2>
        <p>Your order <span id="success-order-id" style="font-weight: 700; color: var(--p-pink-dark);">#PB-XXXXX</span> has been placed successfully.</p>
        <p id="success-instruction"></p>
        <p>We've sent a confirmation email to <strong id="success-email">user@example.com</strong>.</p>
        <div class="modal-actions">
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
        </div>
    </div>
</div>

<style>
/* Checkout Page Specific Overrides */
.checkout-page {
    background-color: var(--bg-soft);
    padding: 100px 0;
}

.checkout-container {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 40px;
    margin-top: 40px;
}

.checkout-card {
    background: #fff;
    padding: 35px;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-md);
}

.checkout-subtitle {
    display: flex;
    align-items: center;
    gap: 12px;
    font-family: var(--font-heading);
    font-size: 1.3rem;
    color: var(--text-main);
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.checkout-subtitle i {
    color: var(--p-pink);
    font-size: 1.1rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.checkout-form .form-group {
    margin-bottom: 20px;
}

.payment-methods {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.payment-option {
    position: relative;
}

.payment-option input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.payment-option label {
    display: flex;
    flex-direction: column;
    padding: 15px 20px;
    border: 1px solid #e1e1e1;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: var(--transition);
}

.payment-option input[type="radio"]:checked + label {
    border-color: var(--p-pink);
    background-color: rgba(216, 130, 157, 0.05);
}

.method-title {
    font-weight: 700;
    color: var(--text-main);
    font-size: 1rem;
    margin-bottom: 4px;
}

.method-desc {
    font-size: 0.85rem;
    color: var(--text-muted);
}

.payment-details-box {
    margin-top: 10px;
    background: #fdf6f8;
    padding: 20px;
    border-radius: var(--radius-sm);
    border-left: 4px solid var(--p-pink);
    display: none;
}

/* CSS Fallback for modern browsers */
.payment-methods:has(#card:checked) #card-details-fields {
    display: block !important;
}

.payment-methods:has(#bank:checked) #bank-details-box {
    display: block !important;
}

.bank-info-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 0.95rem;
    border-bottom: 1px dashed #eee;
    padding-bottom: 5px;
}

.bank-info-item strong {
    color: var(--text-main);
}

.payment-instruction {
    font-size: 0.85rem;
    color: var(--text-muted);
    margin-top: 15px;
    line-height: 1.4;
}

.secure-notice {
    font-size: 0.8rem;
    color: #44a08d;
    margin-top: 15px;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* Order Summary Box */
.order-summary-box {
    background: #fff;
    padding: 30px;
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-md);
    position: sticky;
    top: 100px;
}

.order-summary-box h3 {
    margin-bottom: 25px;
    font-size: 1.4rem;
    color: var(--text-main);
}

.summary-items {
    max-height: 400px;
    overflow-y: auto;
    margin-bottom: 20px;
}

.checkout-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px dashed #eee;
}

.checkout-item .item-main {
    display: flex;
    align-items: center;
    gap: 12px;
}

.checkout-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.checkout-item .item-info h4 {
    font-size: 0.95rem;
    margin: 0;
    color: var(--text-main);
}

.checkout-item .item-info p {
    font-size: 0.85rem;
    color: var(--text-muted);
    margin: 0;
}

.summary-totals {
    margin-top: 25px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 12px;
    font-size: 1rem;
    color: var(--text-main);
}

.summary-divider {
    height: 1px;
    background: #eee;
    margin: 15px 0;
}

.summary-row.total {
    font-size: 1.3rem;
    font-weight: 700;
}

.free-shipping {
    color: #44a08d;
    font-weight: 700;
}

.trust-badges {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
    font-size: 1.5rem;
    color: #ccc;
}

/* Modal Implementation */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.success-card {
    background: #fff;
    width: 90%;
    max-width: 500px;
    padding: 50px 40px;
    text-align: center;
    border-radius: var(--radius-lg);
    box-shadow: 0 30px 60px rgba(0, 0, 0, 0.3);
}

.success-icon {
    font-size: 5rem;
    color: #44a08d;
    margin-bottom: 25px;
}

@media (max-width: 992px) {
    .checkout-container {
        grid-template-columns: 1fr;
    }
    .order-summary-box {
        position: static;
    }
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'includes/frontfooter.php'; ?>
