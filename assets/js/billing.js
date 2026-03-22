/**
 * LaunchLayer Digital – Billing & Cart Interactions
 * Handles coupon application, cart updates, and AJAX calls.
 */
document.addEventListener('DOMContentLoaded', function() {
    // ========== CSRF Token Helper ==========
    function getCsrfToken() {
        return document.querySelector('input[name="csrf_token"]')?.value;
    }

    // ========== Apply Coupon (AJAX) ==========
    const couponForm = document.querySelector('.coupon-form');
    if (couponForm) {
        couponForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const codeInput = this.querySelector('input[name="coupon_code"]');
            const code = codeInput.value.trim();
            if (!code) {
                showMessage('Please enter a coupon code.', 'error');
                return;
            }

            const formData = new URLSearchParams();
            formData.append('code', code);
            formData.append('csrf_token', getCsrfToken());

            try {
                const response = await fetch('/ajax/apply-coupon.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    showMessage('Coupon applied!', 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showMessage(data.error || 'Invalid coupon.', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Something went wrong. Please try again.', 'error');
            }
        });
    }

    // ========== Add to Cart via AJAX (optional) ==========
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', async function(e) {
            e.preventDefault();
            const packageId = this.dataset.packageId;
            if (!packageId) return;

            const formData = new URLSearchParams();
            formData.append('package_id', packageId);
            formData.append('csrf_token', getCsrfToken());

            try {
                const response = await fetch('/ajax/change-plan.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    showMessage('Package added to cart!', 'success');
                    updateCartCount();
                } else {
                    showMessage(data.error || 'Could not add to cart.', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Error adding to cart.', 'error');
            }
        });
    });

    // ========== Update Cart Quantity (if using cart page) ==========
    const quantityInputs = document.querySelectorAll('.cart-quantity');
    quantityInputs.forEach(input => {
        input.addEventListener('change', async function(e) {
            const row = this.closest('tr');
            const index = row.dataset.index;
            const quantity = parseInt(this.value);
            if (isNaN(quantity) || quantity < 1) return;

            const formData = new URLSearchParams();
            formData.append('index', index);
            formData.append('quantity', quantity);
            formData.append('csrf_token', getCsrfToken());

            try {
                const response = await fetch('/ajax/update-cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    location.reload();
                } else {
                    showMessage(data.error || 'Update failed.', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Error updating cart.', 'error');
            }
        });
    });

    // ========== Remove from Cart (if using AJAX) ==========
    const removeButtons = document.querySelectorAll('.remove-item');
    removeButtons.forEach(button => {
        button.addEventListener('click', async function(e) {
            e.preventDefault();
            const index = this.dataset.index;
            const formData = new URLSearchParams();
            formData.append('index', index);
            formData.append('csrf_token', getCsrfToken());

            try {
                const response = await fetch('/ajax/remove-from-cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    location.reload();
                } else {
                    showMessage(data.error || 'Could not remove item.', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Error removing item.', 'error');
            }
        });
    });

    // ========== Helper: Show floating message ==========
    function showMessage(message, type = 'info') {
        const existingMsg = document.querySelector('.floating-message');
        if (existingMsg) existingMsg.remove();

        const msgDiv = document.createElement('div');
        msgDiv.className = `floating-message ${type}`;
        msgDiv.textContent = message;
        document.body.appendChild(msgDiv);

        setTimeout(() => {
            msgDiv.classList.add('fade-out');
            setTimeout(() => msgDiv.remove(), 300);
        }, 3000);
    }

    // ========== Helper: Update cart count in navbar ==========
    function updateCartCount() {
        fetch('/ajax/get-cart-count.php')
            .then(res => res.json())
            .then(data => {
                const cartBadge = document.querySelector('.cart-count');
                if (cartBadge) {
                    cartBadge.textContent = data.count;
                    cartBadge.style.display = data.count > 0 ? 'inline-block' : 'none';
                }
            })
            .catch(err => console.error('Error updating cart count:', err));
    }

    // ========== Newsletter Subscription (AJAX) ==========
    const newsletterForm = document.querySelector('.newsletter form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const email = this.querySelector('input[type="email"]').value.trim();
            if (!email) return;

            const formData = new URLSearchParams();
            formData.append('email', email);
            formData.append('csrf_token', getCsrfToken());

            try {
                const response = await fetch('/ajax/subscribe.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: formData
                });
                const data = await response.json();
                if (data.success) {
                    showMessage('Thank you for subscribing!', 'success');
                    this.querySelector('input[type="email"]').value = '';
                } else {
                    showMessage(data.error || 'Subscription failed.', 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showMessage('Something went wrong. Please try again.', 'error');
            }
        });
    }

    // ========== Form Validation for Auth Pages ==========
    const loginForm = document.querySelector('#login-form form');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const email = this.querySelector('input[name="email"]').value.trim();
            const password = this.querySelector('input[name="password"]').value.trim();
            if (!email || !password) {
                e.preventDefault();
                showMessage('Please fill in both fields.', 'error');
            }
        });
    }

    const registerForm = document.querySelector('#register-form form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const name = this.querySelector('input[name="name"]').value.trim();
            const email = this.querySelector('input[name="email"]').value.trim();
            const password = this.querySelector('input[name="password"]').value;
            const confirm = this.querySelector('input[name="confirm_password"]').value;
            if (!name || !email || !password || !confirm) {
                e.preventDefault();
                showMessage('All fields are required.', 'error');
            } else if (password !== confirm) {
                e.preventDefault();
                showMessage('Passwords do not match.', 'error');
            } else if (password.length < 6) {
                e.preventDefault();
                showMessage('Password must be at least 6 characters.', 'error');
            }
        });
    }
});