// --- FULL JAVASCRIPT CODE STARTS HERE ---
    
    const categoryData = [
        {name:"Men’s Fashion & Accessories", mobileName: "Men Fashion", img:"cat1.png", key:"men_fashion"},
        {name:"Women’s Fashion & Accessories", mobileName: "Women Fashion", img:"cat2.png", key:"women_fashion"},
        {name:"Gadgets, electronics ", mobileName: "Gadgets", img:"cat3.png", key:"gadgets"},
        {name:"Health & Wellness", mobileName: "Health", img:"cat4.png", key:"health"},
        {name:"Beauty & Cosmetics", mobileName: "Beauty", img:"cat5.png", key:"beauty"},
        {name:"Home Appliances", mobileName: "Appliances", img:"cat6.png", key:"home_appliances"},
        {name:"Groceries & Daily Needs", mobileName: "Groceries", img:"cat7.png", key:"essentials"},
        {name:"Kids & Baby", mobileName: "Kids & Baby", img:"cat8.png", key:"kids_baby"},
        {name:"Kitchenware & Dining", mobileName: "Kitchenware", img:"cat9.png", key:"kitchenware"},
        {name:"Office & School Supplies", mobileName: "School", img:"cat10.png", key:"office"},
        {name:"Home Improvement & Tools", mobileName: "Home Tools", img:"cat11.png", key:"tools"},
        {name:"Pet Supplies", mobileName: "Pet Supplies", img:"cat12.png", key:"pets"},
        {name:"Automotive (Car & Motorcycle)", mobileName: "Auto / Moto", img:"cat13.png", key:"automotive"},
        {name:"Bags, Travel & Luggage", mobileName: "Travel Bags", img:"cat14.png", key:"travel_bags"},
        {name:"Sports & Outdoors", mobileName: "Sports", img:"cat15.png", key:"sports"},
        {name: "Toys, Games & Hobbies", mobileName: "Toys & Games" , img:"cat16.png", key:"toys"}
    ];
    

    // ── Products are loaded from the database via API ──────────────
    // The 'products' object is built dynamically from the DB response.
    // It maps category keys → arrays of product objects.
    let products = {};          // keyed by category (filled after fetch)
    let allProductsFlat = [];   // flat array (filled after fetch)
    let productIdCounter = 1;

    let allUsers = [];      // All registered users
    let currentUser = null; // Currently logged-in user

    /**
     * Fetch all products from the database and rebuild the
     * products{} and allProductsFlat[] structures, then re-render
     * the page sections that depend on products.
     */
    function _buildProductStructure(rawProducts) {
        products = {};
        allProductsFlat = [];
        rawProducts.forEach(p => {
            const priceStr = '₱' + Number(p.price).toLocaleString('en-PH', {maximumFractionDigits: 0});
            const prod = {
                id:          p.id,
                title:       p.title,
                price:       priceStr,
                img:         p.img,
                desc:        p.description || '',
                rating:      parseFloat(p.rating) || 4.0,
                reviewCount: parseInt(p.review_count) || 0,
                stock:       parseInt(p.stock) || 0,
                category:    p.category
            };
            if (!products[p.category]) products[p.category] = [];
            products[p.category].push(prod);
            allProductsFlat.push(prod);
        });
        productIdCounter = allProductsFlat.length
            ? Math.max(...allProductsFlat.map(x => x.id)) + 1
            : 1;
    }

    function loadProductsFromDB() {
        // ── Use PHP-preloaded data if available (instant, no flicker) ──
        if (window.__preloadedProducts && window.__preloadedProducts.length > 0) {
            _buildProductStructure(window.__preloadedProducts);
            renderTopProducts();
            renderRandomProducts();
            renderCategories();
            // Silently refresh stock map in background
            fetch('test.php?get_products=1')
                .then(r => r.json())
                .then(data => {
                    if (data && data.products) {
                        window._stockMap = {};
                        data.products.forEach(p => { window._stockMap[p.id] = p.stock; });
                    }
                }).catch(()=>{});
            return;
        }
        // ── Fallback: full async fetch ──
        fetch('test.php?get_products=1')
            .then(r => r.json())
            .then(data => {
                if (!data.success || !data.products) return;
                _buildProductStructure(data.products);
                renderTopProducts();
                renderRandomProducts();
                renderCategories();
            })
            .catch(err => console.warn('Could not load products from DB:', err));
    }
    
    // --- DOM Elements --- //
    const mainHeader = document.getElementById("header"); // Main header container
    const catHeader = document.getElementById("catHeader"); // Categories header
    const catContainer = document.getElementById("catcontainer"); // Container for category boxes
    const slider = document.getElementById("slider"); // Category product listing slider
    const sliderGrid = document.getElementById("sliderGrid"); // Grid inside the slider
    const sliderTitle = document.getElementById("sliderTitle"); // Title of the slider
    const backBtn = document.getElementById("backBtn"); // Back button for category slider
    const topProductsHeader = document.getElementById("topProductsHeader"); // Top Products header
    const topProductsGrid = document.getElementById("topProductsGrid"); // Grid for top products
    const topProductsContainer = document.querySelector(".top-product-container"); // Container for top products section
    const randomproductHeader = document.getElementById("randomproductHeader"); // Daily Random Product header
    const randomProductsGrid = document.getElementById("randomProductsGrid"); // Grid for random products
    const randomProductsContainer = document.querySelector(".random-product-container"); // Container for random products section
    const mainProduct = document.getElementById("mainProduct"); // Main product detail slider 

    const productBack = document.getElementById("productBack"); // Back button for product detail slider
    const productImg = document.getElementById("productImg"); // Product image element
    const productName = document.getElementById("productName"); // Product name display
    const productPriceDisplay = document.getElementById("productPriceDisplay"); // Product price display
    const productDescription = document.getElementById("productDescription"); // Product description display
    const productRating = document.getElementById("productRating"); // Product rating display
    const reviewCountDisplay = document.getElementById("reviewCountDisplay"); // Display for total review count
    const addCartBtn = document.getElementById("addCartBtn"); // Add to Cart button
    const buyNowBtn = document.getElementById("buyNowBtn"); // Buy Now button
    const checkoutSlider = document.getElementById("checkoutSlider");
    const checkoutImg = document.getElementById("checkoutImg");
    const checkoutName = document.getElementById("checkoutName");
    const checkoutPrice = document.getElementById("checkoutPrice");
    const checkoutTotal = document.getElementById("checkoutTotal");
    const checkoutQty = document.getElementById("checkoutQty");
    const checkoutBackBtn = document.getElementById("checkoutBackBtn"); // Back button for co slider
    const mainAdCarousel1 = document.getElementById("mainAdCarousel1"); // Main ad carousel
    const adrightBoxTop = document.querySelector(".adright-box-top"); // Top right ad box
    const adrightBoxBottom = document.querySelector(".adright-box-bottom"); // Bottom right ad box
    
    const mainSearchInput = document.getElementById("mainSearchInput"); // Input for main search bar
    const mainSearchBtn = document.getElementById("mainSearchBtn"); // Button for main search bar
    const suggestionBox = document.getElementById('searchSuggestions'); // NEW

    const sliderSearchInput = document.getElementById("sliderSearchInput"); // Input for category slider search bar
    const sliderSearchBtn = document.getElementById("sliderSearchBtn"); // Button for category slider search bar
    const cartCounter = document.getElementById("cartCounter"); // Main header cart item counter
    // Cart counters for different headers
    const sliderCartCounter = document.getElementById("sliderCartCounter"); // Category slider cart item counter
    const productCartCounter = document.getElementById("productCartCounter"); // Product detail slider cart item counter

    // Cart Buttons (Access points to open the cart slider)
    const cartBtn = document.getElementById("cartBtn"); // Main Header Cart button
    const sliderCartBtn = document.getElementById("sliderCartBtn"); // Category Slider Header Cart button
    const productCartBtn = document.getElementById("productCartBtn"); // Product Detail Slider Header Cart button
    
    // Cart Slider Elements
    const cartSlider = document.getElementById("cartSlider"); // Shopping cart full-screen slider
    const cartBackBtn = document.getElementById("cartBackBtn"); // Back button for cart slider
    const cartItemsContainer = document.getElementById("cartItemsContainer"); // Container for cart item list
    const grandTotalDisplay = document.getElementById("grandTotalDisplay"); // Display for grand total price
    const cartCountDisplay = document.getElementById("cartCountDisplay"); // Display for unique item count in cart header
    const removeCheckedBtn = document.getElementById("removeCheckedBtn"); // Button to remove checked items
    const checkoutBtn = document.getElementById("checkoutBtn"); // Button to proceed to checkout
    
    // Modal Elements (Quantity Modal)
    const qtyModal = document.getElementById("qtyModal"); // Quantity selection modal
    const modalProductName = document.getElementById("modalProductName"); // Product name in the modal
    const currentQtyInput = document.getElementById("currentQty"); // Quantity input field
    const decreaseQtyBtn = document.getElementById("decreaseQty"); // Decrease quantity button
    const increaseQtyBtn = document.getElementById("increaseQty"); // Increase quantity button
    const cancelQtyBtn = document.getElementById("cancelQtyBtn"); // Cancel button in modal
    const addToCartConfirmBtn = document.getElementById("addToCartConfirm"); // Confirm Add to Cart button
    
    // --- USER AUTHENTICATION ELEMENTS (NEW) ---
    const userBtn = document.getElementById('userBtn'); // Main header user/profile button
    const authSlider = document.getElementById('authSlider'); // Login/Signup full-screen slider
    const userSlider = document.getElementById('userSlider'); // User profile full-screen slider
    const settingsSlider = document.getElementById('settingsSlider'); // Settings full-screen slider
    const authBackBtn = document.getElementById('authBackBtn'); // Back button for Auth Slider
    const userBackBtn = document.getElementById('userBackBtn'); // Back button for User Slider
    const settingsBackBtn = document.getElementById('settingsBackBtn'); // Back button for Settings Slider
    const settingsBtn = document.getElementById('settingsBtn'); // Button to open Settings from User Slider
    const footerProfileBtn = document.getElementById('footerProfileBtn'); // Footer profile button
    const settingsLogoutBtn = document.getElementById('settingsLogoutBtn'); // Logout button in Settings
    const loginForm = document.getElementById('loginForm'); // Login form container
    const signupForm = document.getElementById('signupForm'); // Signup form container
    const authSliderTitle = document.getElementById('authSliderTitle'); // Title in Auth Slider
    const switchToSignup = document.getElementById('switchToSignup'); // Link to switch to Signup form
    const switchToLogin = document.getElementById('switchToLogin'); // Link to switch to Login form
    const switchBackToLogin = document.getElementById('switchBackToLogin'); // Link to go back to Login from Verify
    const loginSubmitBtn = document.getElementById('loginSubmitBtn'); // Button to submit Login
    const signupSubmitBtn = document.getElementById('signupSubmitBtn'); // Button to submit Signup
    const loginEmailInput = document.getElementById('loginEmail'); // Login email input
    const loginPasswordInput = document.getElementById('loginPassword'); // Login password input
    const signupUsernameInput = document.getElementById('signupUsername'); // Signup username input
    const signupEmailInput = document.getElementById('signupEmail'); // Signup email input
    const signupPasswordInput = document.getElementById('signupPassword'); // Signup password input
    const verifyForm = document.getElementById('verifyForm'); // Verify form container
    
    // New Night Mode Element
    const nightModeToggle = document.getElementById('nightModeToggle');
    // -------------------------------------------

// --- Global State and Utility Functions ---

    let cart = []; // Array to hold cart items

    let currentCategoryKey = null; // Key of the currently viewed category

    let productToAddToCart = null; // Holds the product object selected for the modal

// Assumed global variables from your code snippet (must be defined elsewhere):
// let currentUser = null; // Current user object
// let allUsers = []; // Array of all registered user objects
// const categoryData = []; // Array of category metadata
// const products = {}; // Object mapping category keys to product arrays
// const allProductsFlat = []; // Flattened array of all products

    function isMobileView() {
    return window.innerWidth <= 599; // Check if the viewport is small (mobile size)
}

    function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array; // Returns a shuffled copy of the array
}

    function parsePrice(priceStr) {
    if (typeof priceStr !== 'string') return 0;
    // Removes currency symbol (₱) and commas (,) then converts to float
    return parseFloat(priceStr.replace('₱', '').replace(/,/g, ''));
}

    function formatPrice(num) {
    // Formats number back to ₱X,XXX.XX format
    return '₱' + num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// --- NEW Custom Notification Functions ---

    function showToast(message, type = 'info', duration = 3000) {
    const container = document.getElementById('toast-container'); // Container for toast messages
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = `toast ${type}`; // Add 'toast' class and type ('info', 'success', etc.)
    toast.textContent = message;

    container.appendChild(toast);

    // Show the toast with a slight delay for transition
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);

    // Hide the toast after duration
    setTimeout(() => {
        toast.classList.remove('show');
        // Remove from DOM after transition
        setTimeout(() => {
            container.removeChild(toast);
        }, 300);
    }, duration);
}

    function customConfirm(message, callback) {
    const overlay = document.getElementById('custom-confirm-overlay'); // Full screen overlay
    const msgElement = document.getElementById('confirm-message'); // Message text element
    const yesBtn = document.getElementById('confirm-yes-btn'); // 'Yes' button
    const noBtn = document.getElementById('confirm-no-btn'); // 'No' button

    if (!overlay || !msgElement || !yesBtn || !noBtn) {
        // Fallback to built-in confirm if elements are missing
        const result = confirm(message);
        callback(result);
        return;
    }

    msgElement.textContent = message;
    
    // Show the modal
    overlay.classList.remove('hidden-confirm-overlay');
    toggleBodyScroll(true); // Lock scroll

    // Clear previous listeners and set new ones
    yesBtn.onclick = () => {
        overlay.classList.add('hidden-confirm-overlay');
        toggleBodyScroll(false); // Unlock scroll
        callback(true); // Execute callback with true (Yes)
    };

    noBtn.onclick = () => {
        overlay.classList.add('hidden-confirm-overlay');
        toggleBodyScroll(false); // Unlock scroll
        callback(false); // Execute callback with false (No)
    };
}



    function saveCart() {
    // Only save the cart if a user is logged in
    if (currentUser && currentUser.id) {
        // Save the cart using the user's ID
        localStorage.setItem(`userCart_${currentUser.id}`, JSON.stringify(cart));
    }
    // If not logged in, the cart is not saved
}

    function loadCart() {
    const userId = localStorage.getItem('currentUserId'); // Get the ID of the last logged-in user

    // Only load the cart if a user ID is present in localStorage
    if (userId) {
        const savedCart = localStorage.getItem(`userCart_${userId}`);
        cart = savedCart ? JSON.parse(savedCart) : []; // Load cart or initialize as empty array
    } else {
        // If no user is logged in, the cart is ALWAYS empty.
        cart = [];
        // Ensure any old anonymous cart data is removed
        localStorage.removeItem('anonymousCart');
    }
}

// ----------------------------------------

// --- USER AUTHENTICATION FUNCTIONS (NEW) ---

    const saveUsers = () => {
    localStorage.setItem('allUsers', JSON.stringify(allUsers)); // Save all user data
};


    const loadUsers = () => {
    const users = localStorage.getItem('allUsers');
    if (users) {
        allUsers = JSON.parse(users); // Load all user data
    }
};

    const updateUserProfileDisplay = () => {
    if (currentUser) {
        // Update username and email display in the User Slider
        document.getElementById('displayUsername').textContent = currentUser.username;
        document.getElementById('displayEmail').textContent = currentUser.email;
    }
};

    const checkLoginStatus = () => {
    if (window.serverUser) {
        currentUser = window.serverUser;
        localStorage.setItem('currentUserId', currentUser.id);
        updateUserProfileDisplay();
    } else {
        loadUsers(); // Load all users from storage
        const userId = localStorage.getItem('currentUserId'); // Get ID of last session user

        if (userId) {
            currentUser = allUsers.find(u => u.id === userId); // Find the user object
            if (currentUser) {
                updateUserProfileDisplay(); // Update UI if user found
            } else {
                localStorage.removeItem('currentUserId'); // Clear ID if user not found (deleted)
                currentUser = null;
            }
        } else {
            currentUser = null;
        }
    }

    // KRUSYAL: Load/Clear cart based on the final login status
    loadCart(); // Load user-specific cart or clear if logged out
    updateCartCounter(); // Update UI counters
};

    const showAuthSlider = (mode) => {
    // Always use getElementById so this never fails due to scope
    var _login   = document.getElementById('loginForm');
    var _signup  = document.getElementById('signupForm');
    var _verify  = document.getElementById('verifyForm');
    var _forgot  = document.getElementById('forgotPasswordForm');
    var _slider  = document.getElementById('authSlider');
    var _title   = document.getElementById('authSliderTitle');

    document.getElementById('userSlider').classList.remove('show');
    document.getElementById('settingsSlider').classList.remove('show');

    // Hide ALL forms first
    _login.style.display  = 'none';
    _signup.style.display = 'none';
    _verify.style.display = 'none';
    _forgot.style.display = 'none';

    // Then show only the right one
    if (mode === 'login') {
        _login.style.display = 'block';
        _title.textContent = 'Log In to LaShopper';
    } else if (mode === 'signup') {
        _signup.style.display = 'block';
        _title.textContent = 'Sign Up for LaShopper';
    } else if (mode === 'verify') {
        _verify.style.display = 'block';
        _title.textContent = 'Verify Your Email';
    } else if (mode === 'forgot') {
        _forgot.style.display = 'block';
        _title.textContent = 'Reset Your Password';
        // Auto-fill email if user is already logged in
        var emailInput = document.getElementById('forgotEmailInput');
        if (emailInput) {
            if (currentUser && currentUser.email) {
                emailInput.value = currentUser.email;
            } else if (window.serverUser && window.serverUser.email) {
                emailInput.value = window.serverUser.email;
            }
        }
    }

    _slider.classList.add('show');
    toggleBodyScroll(true);
};

    const logout = () => {
    // Use customConfirm to ask for confirmation
    customConfirm("Are you sure you want to log out of LaShopper?", (result) => {
        if (result) {
            // Call logout.php to destroy PHP session
            fetch('logout.php')
                .then(() => {
                    // Clear user data
                    currentUser = null;
                    localStorage.removeItem('currentUserId');

                    // --- CLEAR THE CART ON LOGOUT ---
                    cart = []; // Clear in-memory cart

                    updateCartCounter(); // Update the displayed counts to zero

                    // Hide sliders
                    userSlider.classList.remove('show');
                    settingsSlider.classList.remove('show');
                    toggleBodyScroll(false); // Unlock scroll after logout

                    showToast("You have been logged out.", 'info'); // Notification after logout

                    // Redirect to home page
                    setTimeout(() => {
                        window.location.href = 'test.php?auth=login';
                    }, 1000);
                })
                .catch((error) => {
                    console.error('Logout error:', error);
                    showToast("Error logging out. Please try again.", 'error');
                });
        } else {
            // User canceled logout
            showToast("Logout cancelled.", 'info');
        }
    });
};


// -------------------------------------------

//  Define the footer element to be used by all functions and scroll listener.
const footer = document.querySelector('.footer');


// --- SCROLL LOCK FUNCTION (With footer adjustment) ---

function toggleBodyScroll(lock) {
    if (lock) {
        document.body.style.overflow = 'hidden'; // Lock body scroll
        // Hide footer when scroll is locked (slider/modal open) on mobile view
        if (window.innerWidth <= 800 && footer) { // Added footer check
            footer.classList.remove('show'); 
        }
    } else {
        // Check if ANY other slider/modal is still open before unlocking scroll
        const anySliderOpen = slider.classList.contains("show") || 
            mainProduct.classList.contains("show") || 
            cartSlider.classList.contains("show") ||
            authSlider.classList.contains("show") || // NEW check
            userSlider.classList.contains("show") || // NEW check
            settingsSlider.classList.contains("show") || // NEW check
            qtyModal.classList.contains("show") ||
            document.getElementById('custom-confirm-overlay').classList.contains('hidden-confirm-overlay') === false; // NEW CHECK for Confirm Modal

        if (!anySliderOpen) {
            document.body.style.overflow = ''; // Unlock body scroll

            // If nothing is open, SHOW the footer again in mobile view
            if (window.innerWidth <= 800 && footer) { // Added footer check
                // Check if scroll is near the top (to prevent interference with scroll listener logic)
                if (window.scrollY <= 50) { 
                    footer.classList.add('show');
                }
            }
        }
    }
}

// ----------------------------

// --- Cart Management Functions ---

    function updateCartCounter() {
    // Calculate total quantity of items in the cart
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);

    // 1. Update Main Header Counter
    if (cartCounter) {
        cartCounter.textContent = totalItems;
    }

    // 2. Update Category Slider Counter
    if (sliderCartCounter) {
        sliderCartCounter.textContent = totalItems; 
    }

    // 3. Update Main Product Slider Counter
    if (productCartCounter) {
        productCartCounter.textContent = totalItems;
    }

    // Update total unique items count (Cart Slider Header)
    cartCountDisplay.textContent = cart.length; 
}


    function addToCart(product, quantity = 1) {
    // Find if the product already exists in the cart
    let existingItem = cart.find(item => item.id === product.id);

    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({
            id: product.id,
            title: product.title,
            img: product.img,
            quantity: quantity,
            isChecked: true,
            unitPrice: parsePrice(product.price)
        });
    }

    saveCart();
    updateCartCounter();
    renderCart();

    // Save cart item to database so it persists
    if (typeof currentUser !== "undefined" && currentUser) {
        const fd = new FormData();
        fd.append("save_cart_item", "1");
        fd.append("product_id", product.id);
        fd.append("title", product.title);
        fd.append("img", product.img);
        fd.append("unit_price", parsePrice(product.price));
        fd.append("quantity", quantity);
        fetch("test.php", { method: "POST", body: fd })
        .catch(err => console.error("Cart DB save error:", err));
    }
}

// --- CORRECTED updateQuantity FUNCTION (Using customConfirm) ---
    function updateQuantity(itemId, change) {
    let itemIndex = cart.findIndex(i => i.id === itemId);
    if (itemIndex < 0) return; 

    let item = cart[itemIndex];

    // CHECK 1 & 2: If quantity is 1 AND the minus button is pressed (change === -1)
    if (item.quantity === 1 && change === -1) {
        // Use customConfirm (Asynchronous operation)
        customConfirm(`Are you sure you want to remove ${item.title} from your cart?`, (result) => {
            if (result) {
                // Remove item if user confirms
                cart.splice(itemIndex, 1); 
                // Save and update the display inside the async callback
                saveCart();
                updateCartCounter();
                renderCart();
            }
        });
        
        // : Return immediately because the update/removal is handled by the async callback
        return; 
    } 
    
    // Normal quantity change (synchronous flow)
    else {
        item.quantity += change;
        // Ensure quantity doesn't become negative (should be caught by the if-block, but as a safeguard)
        if (item.quantity <= 0) {
            cart.splice(itemIndex, 1); // Remove item if quantity is zero or less
        }
    }

    // Save and update the display for synchronous changes
    saveCart();
    updateCartCounter();
    renderCart();
}

    function toggleCheck(itemId) {
    let item = cart.find(i => i.id === itemId);
    if (item) {
        item.isChecked = !item.isChecked; // Toggle the checked state
    }

    // Save the cart state to Local Storage
    saveCart();
    renderCart(); // Re-render to update total
}

    function calculateGrandTotal() {
    let total = 0;
    cart.forEach(item => {
        if (item.isChecked) {
            total += item.unitPrice * item.quantity; // Sum only checked items
        }
    });
    return total;
}
    function updateCheckoutTotals() {
    let total = 0;
    
    // 1. Calculate the total based on checked items
    cart.forEach(item => {
        if (item.isChecked) {
            total += item.unitPrice * item.quantity;
        }
    });

    // Format the number to currency (₱0.00)
    const formattedTotal = `₱${total.toLocaleString(undefined, {minimumFractionDigits: 2})}`;

    // 2. I-update yung Subtotal sa loob ng Checkout Slider
    // Siguraduhin na ang ID nito sa HTML mo ay 'coSubtotal'
    const coSubtotal = document.getElementById('coSubtotal');
    if (coSubtotal) {
        coSubtotal.innerText = formattedTotal;
    }

    // 3. I-update yung Final Total sa Footer
    const finalTotalDisplay = document.getElementById('finalTotalDisplay');
    if (finalTotalDisplay) {
        finalTotalDisplay.innerText = formattedTotal;
    }
}


    function removeCheckedItems() {
    const itemsToRemove = cart.filter(item => item.isChecked);
    
    if (itemsToRemove.length === 0) {
        showToast("Please select items to remove using the checkboxes.", 'warning'); // Use toast
        return;
    }

    // Use customConfirm for confirmation
    customConfirm(`Are you sure you want to remove ${itemsToRemove.length} checked item(s) from your cart?`, (result) => {
        if (result) {
            cart = cart.filter(item => !item.isChecked); // Filter out checked items
            // Save the new cart state
            saveCart();
            updateCartCounter();
            renderCart();
            showToast("Checked item(s) removed.", 'success'); // Use toast
        }
    });
}

    function checkoutCheckedItems() {
    const checkedItems = cart.filter(item => item.isChecked);
    const total = calculateGrandTotal();

    if (checkedItems.length === 0) {
        showToast("Please select items in your cart to proceed to checkout.", 'warning');
        return;
    }

    if (!currentUser) {
        showToast("Please log in to proceed to checkout.", 'warning');
        showAuthSlider('login');
        return;
    }

    // If multiple checked items, use the first checked one for the checkout slider
    // (single-product checkout flow)
    const firstItem = checkedItems[0];

    // Populate checkout slider with first checked item
    const checkoutSlider = document.getElementById("checkoutSlider");
    const checkoutImgEl  = document.getElementById("checkoutImg");
    const checkoutNameEl = document.getElementById("checkoutName");
    const checkoutPriceEl= document.getElementById("checkoutPrice");
    const checkoutQtyEl  = document.getElementById("checkoutQty");
    const finalTotalEl   = document.getElementById("finalTotalDisplay");
    const checkoutTotalEl= document.getElementById("checkoutTotal");
    const placeOrderBtn  = document.getElementById("placeOrderBtn");

    // Find the matching product object so we can get img and id
    const productObj = allProductsFlat.find(p => p.id === firstItem.id) || firstItem;

    if (checkoutImgEl)   checkoutImgEl.src = firstItem.img || '';
    if (checkoutNameEl)  checkoutNameEl.textContent = firstItem.title;
    if (checkoutPriceEl) checkoutPriceEl.textContent = formatPrice(firstItem.unitPrice);
    if (checkoutQtyEl)   checkoutQtyEl.textContent = firstItem.quantity;
    if (placeOrderBtn)   placeOrderBtn.dataset.productId = firstItem.id;

    // Store product for Done button navigation
    _lastProduct = productObj;

    const shipping = 36;
    const subtotal = firstItem.unitPrice * firstItem.quantity;
    const grandTotal = subtotal + shipping;
    if (checkoutTotalEl) checkoutTotalEl.textContent = formatPrice(subtotal);
    if (finalTotalEl)    finalTotalEl.textContent = formatPrice(grandTotal);

    refreshCheckoutAddress();

    // Close cart slider, open checkout slider
    const cartSliderEl = document.getElementById("cartSlider");
    if (cartSliderEl) cartSliderEl.classList.remove("show");
    if (checkoutSlider) checkoutSlider.classList.add("show");
}

    function renderCart() {
    cartItemsContainer.innerHTML = ''; // Clear existing content
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p style="text-align:center; padding: 20px; color: #222;">Your cart is empty.</p>';
    }
    cart.forEach(item => {
        const itemTotal = item.unitPrice * item.quantity;
        const div = document.createElement("div");
        div.className = "cart-item";
        div.innerHTML = `
            <input type="checkbox" class="cart-item-checkbox" ${item.isChecked ? 'checked' : ''} onchange="toggleCheck(${item.id})">
            <img src="${item.img}" alt="${item.title}" class="cart-item-img">
            <div class="cart-item-details">
                <div class="cart-item-title">${item.title}</div>
                <div class="cart-item-price-unit">${formatPrice(item.unitPrice)} per item</div>
                <div class="cart-item-qty-controls">
                    <button class="qty-btn" onclick="updateQuantity(${item.id}, -1)">-</button>
                    <span class="item-qty">${item.quantity}</span>
                    <button class="qty-btn" onclick="updateQuantity(${item.id}, 1)">+</button>
                </div>
            </div>
            <div class="cart-item-total" id="itemTotal_${item.id}">${formatPrice(itemTotal)}</div>
        `;
        cartItemsContainer.appendChild(div);
    });
    grandTotalDisplay.textContent = formatPrice(calculateGrandTotal()); // Update grand total display
}


// --- Rendering Functions (No change) ---

    function createProductElement(p) {
    const div = document.createElement("div");
    div.className = "product";
    div.innerHTML = `<img src="${p.img}" alt="${p.title}"><div class='product-title'>${p.title}</div><div class='product-price'>${p.price}</div>`;
    div.onclick = () => showProductDetails(p); // Set click handler to show details
    return div;
}

    function renderCategories() {
    catContainer.innerHTML = '';
    const isMobile = isMobileView();
    categoryData.forEach(cat=>{
        const displayName = isMobile ? cat.mobileName : cat.name;
        const div = document.createElement("div");
        div.className = "catbox";
        div.dataset.key = cat.key;
        div.innerHTML = `
            <img src="${cat.img}" alt="${cat.name}">
            <div class="cat-label">${displayName}</div>
        `;
        div.onclick = ()=> showSlider(cat.key, cat.name); // Set click handler to show category slider
        catContainer.appendChild(div);
    });
}

    function renderTopProducts() {
    topProductsGrid.innerHTML = '';
    // Sort products by price (descending)
    const sortedProducts = allProductsFlat.sort((a, b) => parsePrice(b.price) - parsePrice(a.price));
    const top4 = sortedProducts.slice(0, 4); // Get top 4
    top4.forEach(p => {
        const productEl = createProductElement(p);
        topProductsGrid.appendChild(productEl);
    });
}

    function renderRandomProducts(filterText = '') {
    randomProductsGrid.innerHTML = '';
    let filteredProducts = allProductsFlat;
    if (filterText) {
        const lowerCaseFilter = filterText.toLowerCase();
        // Filter products based on title search
        filteredProducts = allProductsFlat.filter(p => p.title.toLowerCase().includes(lowerCaseFilter));
    }

    function searchAndRedirect(searchTerm) {
        if (!searchTerm) return;
        const lowerTerm = searchTerm.toLowerCase();
        const matches = allProductsFlat.filter(p => p.title.toLowerCase().includes(lowerTerm));

        if (matches.length === 1) {
            showProductDetails(matches[0]);
            mainSearchInput.value = '';
            slider.classList.remove('show');
        } else {
            sliderTitle.textContent = `Results: "${searchTerm}"`;
            sliderGrid.innerHTML = "";
            if (matches.length > 0) matches.forEach(p => sliderGrid.appendChild(createProductElement(p)));
            else sliderGrid.innerHTML = `<p style="text-align:center; color:white;">No products found.</p>`;
            slider.classList.add("show"); toggleBodyScroll(true); currentCategoryKey = null;
        }
    }

// ----------------------------------------
// 1. Letter-priority sorting function
// ----------------------------------------
    function sortByLetterPriority(items, letter) {
    const L = letter.toLowerCase();
    const startsWith = [];
    const contains = [];

    items.forEach(item => {
        const title = item.title.toLowerCase();
        if (title.startsWith(L)) {
            startsWith.push(item);
        } else if (title.includes(L)) {
            contains.push(item);
        }
    });

    startsWith.sort((a, b) => a.title.localeCompare(b.title));
    contains.sort((a, b) => a.title.localeCompare(b.title));

    return [...startsWith, ...contains];
}

// ----------------------------------------
// 2. Real-time search suggestions
// ----------------------------------------
    mainSearchInput.addEventListener('input', function() {
    const term = this.value.toLowerCase().trim();
    suggestionBox.innerHTML = '';

    if (term.length < 1) { 
        suggestionBox.style.display = 'none'; 
        return;
    }

    let matches = allProductsFlat.filter(p =>
        p.title.toLowerCase().includes(term)
    );

    if (term.length === 1) {
        matches = sortByLetterPriority(matches, term);
    } else {
        matches.sort((a, b) => a.title.localeCompare(b.title));
    }

    if (matches.length > 0) {
        matches.forEach(p => {
            const div = document.createElement('div');
            div.className = 'suggestion-item';
            div.innerHTML = `<img src="${p.img}"><span>${p.title}</span>`;
            div.onclick = () => { 
                mainSearchInput.value = p.title; 
                suggestionBox.style.display = 'none'; 
            };
            suggestionBox.appendChild(div);
        });
        suggestionBox.style.display = 'block';
    } else {
        suggestionBox.style.display = 'none';
    }
});

// Close suggestions if click outside
    document.addEventListener('click', (e) => {
    if (!mainSearchInput.contains(e.target) && !suggestionBox.contains(e.target)) {
        suggestionBox.style.display = 'none';
    }
});

// ----------------------------------------
// 3. Search button & Enter key
// ----------------------------------------
    mainSearchBtn.onclick = () => { 
    suggestionBox.style.display = 'none'; 
    const term = mainSearchInput.value.trim();
    if(term) searchAndRedirect(term); 
    else showToast("Enter search term.", "warning");
};

    mainSearchInput.addEventListener('keyup', (e) => {
    if (e.key === 'Enter') mainSearchBtn.onclick();
});

    sliderSearchBtn.onclick = () => { 
    if(sliderSearchInput.value.trim()) searchAndRedirect(sliderSearchInput.value.trim()); 
};
    sliderSearchInput.addEventListener('keyup', (e) => { 
    if(e.key==='Enter') sliderSearchBtn.onclick(); 
});

// ----------------------------------------
// 4. Search & redirect function
// ----------------------------------------
    function searchAndRedirect(searchTerm) {
    if (!searchTerm) return;
    const lowerTerm = searchTerm.toLowerCase();

    let matches = allProductsFlat.filter(p =>
        p.title.toLowerCase().includes(lowerTerm)
    );

    if (lowerTerm.length === 1) {
        matches = sortByLetterPriority(matches, lowerTerm);
    } else {
        matches.sort((a, b) => a.title.localeCompare(b.title));
    }

    if (matches.length === 1) {
        showProductDetails(matches[0]);
        mainSearchInput.value = '';
        slider.classList.remove('show');
    } else {
        sliderTitle.textContent = `Results: "${searchTerm}"`;
        sliderGrid.innerHTML = "";
        if (matches.length > 0) {
            matches.forEach(p => sliderGrid.appendChild(createProductElement(p)));
        } else {
            sliderGrid.innerHTML = `<p style="text-align:center; color:white;">No products found.</p>`;
        }

        slider.classList.add("show");
        toggleBodyScroll(true);
        currentCategoryKey = null;
    }
}

// ----------------------------------------
// 5. Shuffle & display random products
// ----------------------------------------
    const randomProducts = shuffleArray([...filteredProducts]);
    let displayProducts = randomProducts.slice(0, 20);

    if (filterText && displayProducts.length === 0) {
    randomProductsGrid.innerHTML =
        '<p style="text-align:center; padding: 20px; color: #fff; grid-column: 1 / -1;">No products found matching your search. Please try a different term.</p>';
    return [];
}   else if (displayProducts.length === 0 && !filterText) {
    randomProductsGrid.innerHTML =
        '<p style="text-align:center; padding: 20px; color: #fff; grid-column: 1 / -1;">No products available for display.</p>';
    return [];
}

    displayProducts.forEach(p => {
    const productEl = createProductElement(p);
    randomProductsGrid.appendChild(productEl);
});

    return displayProducts;
}

// --- Slider and Product Detail Functions (Modified alert calls) ---

    function showSlider(key, name, filterText = '') {
    currentCategoryKey = key;
    const isMobile = isMobileView();
    const cat = categoryData.find(c => c.key === key);
    const displayName = (isMobile && cat.mobileName) ? cat.mobileName.toUpperCase() : name.toUpperCase();
    sliderTitle.textContent = displayName;
    sliderGrid.innerHTML = "";
    let categoryProducts = products[key] || [];

    if (filterText) {
        const lowerCaseFilter = filterText.toLowerCase();
        categoryProducts = categoryProducts.filter(p => p.title.toLowerCase().includes(lowerCaseFilter)); // Filter by search text
    }

    if (categoryProducts.length > 0) {
        categoryProducts.forEach(p => {
            const productEl = createProductElement(p);
            sliderGrid.appendChild(productEl);
        });
    } else {
        sliderGrid.innerHTML = '<p style="text-align:center; padding: 20px; color: #fff; grid-column: 1 / -1;">No products found in this category matching your search.</p>';
    }

    if (!slider.classList.contains("show")) {
        slider.classList.add("show"); // Show the slider
        toggleBodyScroll(true); // LOCK SCROLL
    }
}

    function showProductDetails(product) {

    // 1. Update Product Info
    productImg.src = product.img;
    productImg.alt = product.title;
    productName.textContent = product.title;
    productPriceDisplay.textContent = product.price;
    productDescription.textContent = product.desc; 


    // 2. Rating Logic
    const productRatingValue = product.rating || 4.2; 
    const reviewCount = product.reviewCount || 95; 

    // Function to generate star icons based on rating
    function generateStars(rating) {
        let starsHtml = '';
        const fullStars = Math.floor(rating);
        const hasHalfStar = (rating % 1) >= 0.3 && (rating % 1) <= 0.7; // Check for half star logic

        for (let i = 0; i < fullStars; i++) {
            starsHtml += '★'; // Full star
        }
        if (hasHalfStar) {
            starsHtml += '½'; // Half star
        }
        // Fill remaining with empty stars
        for (let i = starsHtml.length; i < 5; i++) {
            starsHtml += '☆'; // Empty star
        }
        return starsHtml;
    }

    // Insert Rating HTML
    productRating.innerHTML = `
        <span class="stars">${generateStars(productRatingValue)}</span>
        <span class="review-count">(${productRatingValue.toFixed(1)} / ${reviewCount} Reviews)</span>
    `;


    // 3. Update Reviews Section Header
    reviewCountDisplay.textContent = reviewCount;

    // 4. Store the product globally for modal confirmation
    productToAddToCart = product;
    _lastProduct = product; // remember for Done button


    // 5. Add to Cart button opens the modal
    addCartBtn.onclick = () => {

        // --- MODIFIED LOGIC: CHECK FOR LOGIN ---
        if (!currentUser) {
            qtyModal.classList.remove("show"); // Close modal if open
            mainProduct.classList.remove("show"); // Close product view to go to login
            toggleBodyScroll(false); // Unlock scroll
            showToast("Please log in to add items to your cart.", 'warning'); // Use toast
            showAuthSlider('login'); // Redirect to login
            return;
        }
        // -----------------------------------

        modalProductName.textContent = product.title;
        currentQtyInput.value = 1; // Reset quantity
        qtyModal.classList.add("show"); // Show the quantity modal
        toggleBodyScroll(true); // LOCK SCROLL (when modal opens)
    };
// Buy Now checks login first, stores product ID on placeOrderBtn
    buyNowBtn.onclick = () => {
    if (!currentUser) {
        showToast("Please log in to purchase this item.", "warning");
        showAuthSlider("login");
        return;
    }
    checkoutImg.src = product.img;
    checkoutName.textContent = product.title;
    checkoutPrice.textContent = product.price;
    checkoutQty.textContent = 1;
    const price = Number(product.price.replace(/[^0-9.]/g, ""));
    const shipping = 36;
    checkoutTotal.textContent = "₱" + (price + shipping).toLocaleString();
    // Store product ID so Place Order confirm panel knows which product
    const placeOrderBtn = document.getElementById("placeOrderBtn");
    if (placeOrderBtn) placeOrderBtn.dataset.productId = product.id;
    const finalTotalDisplay = document.getElementById("finalTotalDisplay");
    if (finalTotalDisplay) finalTotalDisplay.textContent = "₱" + (price + shipping).toLocaleString();
    refreshCheckoutAddress();
    checkoutSlider.classList.add("show");
};

    // Load real reviews from database when product is opened
    loadReviews(product.id);

    // Wire star rating input buttons
    const starBtns = document.querySelectorAll(".star-btn");
    const selectedRatingInput = document.getElementById("selectedRating");
    if (starBtns.length && selectedRatingInput) {
        starBtns.forEach(star => {
            star.classList.remove("active");
            star.onmouseover = () => {
                let val = parseInt(star.dataset.value);
                starBtns.forEach(s => s.classList.toggle("active", parseInt(s.dataset.value) <= val));
            };
            star.onmouseout = () => {
                let sel = parseInt(selectedRatingInput.value) || 0;
                starBtns.forEach(s => s.classList.toggle("active", parseInt(s.dataset.value) <= sel));
            };
            star.onclick = () => {
                selectedRatingInput.value = star.dataset.value;
                starBtns.forEach(s => s.classList.toggle("active", parseInt(s.dataset.value) <= parseInt(star.dataset.value)));
            };
        });
    }

    // Wire submit review button - saves to database with product title
    const submitReviewBtn = document.getElementById("submitReviewBtn");
    if (submitReviewBtn) {
        submitReviewBtn._pid = product.id;
        submitReviewBtn._ptitle = product.title;
        submitReviewBtn.onclick = () => {
            if (!currentUser) {
                showToast("Please log in to submit a review.", "warning");
                showAuthSlider("login");
                return;
            }
            const rating = parseInt(selectedRatingInput.value) || 0;
            const comment = document.getElementById("reviewComment").value.trim();
            if (rating < 1) { showToast("Please select a star rating.", "warning"); return; }
            if (!comment)   { showToast("Please write a comment.", "warning"); return; }
            const fd = new FormData();
            fd.append("submit_review", "1");
            fd.append("product_id", submitReviewBtn._pid);
            fd.append("product_title", submitReviewBtn._ptitle);
            fd.append("rating", rating);
            fd.append("comment", comment);
            fetch("test.php", { method: "POST", body: fd })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast("Review submitted! Thank you.", "success");
                    document.getElementById("reviewComment").value = "";
                    selectedRatingInput.value = 0;
                    starBtns.forEach(s => s.classList.remove("active"));
                    loadReviews(submitReviewBtn._pid);
                } else {
                    showToast(data.message, "error");
                }
            })
            .catch(() => showToast("Network error. Try again.", "error"));
        };
    }

    mainProduct.classList.add("show"); // Show the product detail slider
    toggleBodyScroll(true); // LOCK SCROLL
}

    // Load reviews from DB and update real rating display under the price
    // ---------- REVIEW GLOBALS ----------
    let _allReviewsData   = [];   // all reviews fetched from server
    let _starFilter       = 0;    // 0 = all, 1-5 = filter by that star
    let _hasPurchased     = false;
    let _lastProduct      = null; // product opened most recently (for Done button)

    function loadReviews(productId) {
    const container = document.getElementById('reviewsContainer');
    const countEl   = document.getElementById('reviewCountDisplay');
    const ratingEl  = document.getElementById('productRating');
    if (!container) return;

    // Reset filter to "All"
    _starFilter = 0;
    document.querySelectorAll('.star-filter-btn').forEach(b => {
        b.classList.toggle('active', b.dataset.star === '0');
    });

    container.innerHTML = "<p style='text-align:center;color:#222;'>Loading reviews...</p>";

    fetch('test.php?get_reviews=1&product_id=' + productId)
    .then(r => r.json())
    .then(data => {
        _allReviewsData = data.reviews || [];
        _hasPurchased   = !!data.has_purchased;

        // ---- Update star rating display ----
        const avg   = data.avg_rating   || 0;
        const total = data.total_reviews || 0;
        if (ratingEl) {
            if (total === 0) {
                ratingEl.innerHTML = "<span class='stars'>☆☆☆☆☆</span> <span class='review-count'>(No ratings yet)</span>";
            } else {
                const full = Math.floor(avg);
                const half = (avg % 1) >= 0.3 && (avg % 1) <= 0.7;
                let sh = '★'.repeat(full) + (half ? '½' : '');
                while (sh.replace('½','x').length < 5) sh += '☆';
                ratingEl.innerHTML =
                    "<span class='stars'>" + sh + "</span> " +
                    "<span class='review-count'>(" + avg.toFixed(1) + " / " + total + " Reviews)</span>";
            }
        }

        // ---- Update star filter button counts ----
        const sc = data.star_counts || {};
        document.querySelectorAll('.star-filter-btn').forEach(btn => {
            const s = parseInt(btn.dataset.star);
            if (s > 0) btn.textContent = '★ ' + s + ' (' + (sc[s] || 0) + ')';
        });

        // ---- Show/hide write-review box based on purchase ----
        const writeBox  = document.getElementById('writeReviewBox');
        const noticeEl  = document.getElementById('reviewPurchaseNotice');
        if (writeBox) {
            if (_hasPurchased) {
                writeBox.style.display = 'block';
                if (noticeEl) noticeEl.style.display = 'none';
            } else {
                writeBox.style.display = 'none';
                if (noticeEl) {
                    noticeEl.style.display = 'block';
                    noticeEl.innerHTML = currentUser
                        ? '🛒 You need to <strong>purchase this item</strong> to write a review.'
                        : '🔒 Please <a href="#" onclick="showAuthSlider(\'login\');return false;" style="color:#e74c3c;font-weight:700;">log in</a> and purchase this item to leave a review.';
                }
            }
        }

        renderReviews();
    })
    .catch(() => {
        container.innerHTML = "<p style='color:#222;text-align:center;'>Could not load reviews.</p>";
    });
}

    function renderReviews() {
    const container = document.getElementById('reviewsContainer');
    const countEl   = document.getElementById('reviewCountDisplay');
    if (!container) return;

    const list = _starFilter > 0
        ? _allReviewsData.filter(r => parseInt(r.rating) === _starFilter)
        : _allReviewsData;

    if (countEl) countEl.textContent = _allReviewsData.length;

    if (list.length === 0) {
        container.innerHTML = _starFilter > 0
            ? "<p style='color:#222;text-align:center;'>No " + _starFilter + "-star reviews yet.</p>"
            : "<p style='color:#222;text-align:center;'>No reviews yet. Be the first!</p>";
        return;
    }

    container.innerHTML = '';
    list.forEach(rv => {
        const stars   = '★'.repeat(rv.rating) + '☆'.repeat(5 - rv.rating);
        const initial = rv.username ? rv.username[0].toUpperCase() : '?';
        const date    = rv.review_date ? rv.review_date.substring(0, 10) : '';
        const likes   = parseInt(rv.likes)      || 0;
        const liked   = parseInt(rv.user_liked) === 1;

        const card = document.createElement('div');
        card.className = 'review-card';
        card.innerHTML =
            "<div class='review-card-header'>" +
                "<div class='review-avatar'>" + initial + "</div>" +
                "<div class='review-username'>" + rv.username + "</div>" +
                "<div class='review-date'>" + date + "</div>" +
            "</div>" +
            "<div class='review-stars-display'>" + stars + "</div>" +
            "<div class='review-comment'>" + rv.comment + "</div>" +
            "<button class='review-like-btn" + (liked ? " liked" : "") + "' data-review-id='" + rv.id + "' data-liked='" + (liked?1:0) + "' data-count='" + likes + "'>" +
                "<span class='like-heart'>" + (liked ? '♥' : '♡') + "</span> " +
                "<span class='like-label'>" + (liked ? 'Liked' : 'Like') + "</span> " +
                "<span class='like-count'>(" + likes + ")</span>" +
            "</button>";
        container.appendChild(card);
    });

    // Wire like buttons
    container.querySelectorAll('.review-like-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!currentUser) {
                showToast('Please log in to like reviews.', 'warning');
                showAuthSlider('login');
                return;
            }
            const rid = btn.dataset.reviewId;
            const fd  = new FormData();
            fd.append('like_review', '1');
            fd.append('review_id',   rid);
            btn.disabled = true;
            fetch('test.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                btn.disabled = false;
                if (data.success) {
                    btn.classList.toggle('liked', data.liked);
                    btn.querySelector('.like-heart').textContent  = data.liked ? '♥' : '♡';
                    btn.querySelector('.like-label').textContent  = data.liked ? 'Liked' : 'Like';
                    btn.querySelector('.like-count').textContent  = '(' + data.likes + ')';
                    // keep cache in sync
                    const rv = _allReviewsData.find(r => String(r.id) === String(rid));
                    if (rv) { rv.likes = data.likes; rv.user_liked = data.liked ? 1 : 0; }
                }
            })
            .catch(() => { btn.disabled = false; showToast('Could not process like.', 'error'); });
        });
    });
}

    // Wire star filter buttons once DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.star-filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            _starFilter = parseInt(btn.dataset.star);
            document.querySelectorAll('.star-filter-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            renderReviews();
        });
    });
});

    function showCart() {

    // --- MODIFIED LOGIC: CHECK FOR LOGIN ---
    if (!currentUser) {
        showToast("Please log in to view your cart.", 'warning'); // Use toast
        showAuthSlider('login'); // Redirect to login
        return;
    }
    // -----------------------------------

    renderCart(); // Render cart items before showing the slider
    cartSlider.classList.add("show"); // Show the cart slider
    toggleBodyScroll(true); // LOCK SCROLL
}

    // --- Ad Carousel Logic (No change) ---

    const desktopCarouselImages = ['ads1.png', 'ads2.png', 'ads3.png'];

    const sideBoxImages = ['ads4.png', 'ads5.png'];

    let currentImageIndex = 0;

    function isMobileAdView() { return window.matchMedia("(max-width: 950px)").matches; }

    function updateAllCarousels() {
    const isMobile = isMobileAdView();
    if (mainAdCarousel1) {
        const images = isMobile ? [...desktopCarouselImages, ...sideBoxImages] : desktopCarouselImages;
        const imageIndex = (currentImageIndex) % images.length;
        mainAdCarousel1.style.backgroundImage = `url('${images[imageIndex]}')`; // Update main carousel image
    }

    if (!isMobile) {
        if (adrightBoxTop) {
            adrightBoxTop.style.backgroundImage = `url('${sideBoxImages[0]}')`; // Update top right ad image
        }
        if (adrightBoxBottom) {
            adrightBoxBottom.style.backgroundImage = `url('${sideBoxImages[1]}')`; // Update bottom right ad image
        }
    }

    currentImageIndex++;
}

    // --- Sticky Header Scroll Effects (No change) ---

    const expandDistance = 100;

    function handleHeaderScroll(headerElement, contentContainer) {
    // Skip scroll effects if the body is locked (a slider is open)
    if (document.body.style.overflow === 'hidden') {
        return;
    }

    const scrollY = window.scrollY;
    const mainHeaderBottom = mainHeader.offsetHeight;

    if (scrollY >= expandDistance) {
        // Fully expanded/sticky state
        headerElement.style.width = "100%";
        headerElement.style.borderRadius = "0";
        headerElement.style.textAlign = "center";
    } else {
        // Transition state
        const percent = 92 + (8 * (scrollY / expandDistance));
        const radius = 10 - (10 * (scrollY / expandDistance));
        headerElement.style.width = percent + "%";
        headerElement.style.borderRadius = radius + "px";
        headerElement.style.textAlign = "left";
    }

    const headerTop = headerElement.getBoundingClientRect().top;
    const contentBottom = contentContainer.getBoundingClientRect().bottom;

    if (headerTop <= mainHeaderBottom) {
        // Apply sticky style when header reaches the bottom of the main header
        headerElement.style.position = "sticky";
        headerElement.style.top = mainHeaderBottom + "px";
        headerElement.style.zIndex = "10";
    }
    else {
        // Remove sticky style
        headerElement.style.position = "relative";
        headerElement.style.top = "0";
        headerElement.style.zIndex = "1";
    }

    // Hide the header if its content container has scrolled past the main header
    if (contentBottom <= mainHeaderBottom + 5) {
        headerElement.style.display = "none";
    } else {
        headerElement.style.display = "block";
    }
}

    // --- Event Listeners (Modified alert calls) ---

    // Main Search (Universal Search)
    mainSearchBtn.onclick = () => {
    const searchTerm = mainSearchInput.value.trim();
    if (searchTerm) {
        renderRandomProducts(searchTerm); // Search through random products (universal)
    } else {
        renderRandomProducts(); // Reset to default random products
    }
};

    mainSearchInput.addEventListener('keyup', (e) => {
    if (e.key === 'Enter') {
        mainSearchBtn.onclick();
    }
});

    // Slider Search (Category Search)
    sliderSearchBtn.onclick = () => {
    if (currentCategoryKey) {
        const cat = categoryData.find(c => c.key === currentCategoryKey);
        showSlider(currentCategoryKey, cat.name, sliderSearchInput.value.trim()); // Filter products in current category
    }
};

    sliderSearchInput.addEventListener('keyup', (e) => {
    if (e.key === 'Enter') {
        if (currentCategoryKey) {
            const cat = categoryData.find(c => c.key === currentCategoryKey);
            showSlider(currentCategoryKey, cat.name, sliderSearchInput.value.trim());
        }
    }
});

    // Back Buttons
    backBtn.onclick = ()=> {
    slider.classList.remove("show"); // Hide category slider
    sliderSearchInput.value = ''; // Clear search input
    currentCategoryKey = null; // Reset current category
    toggleBodyScroll(false); // UNLOCK SCROLL
};

    productBack.onclick = ()=> {
    mainProduct.classList.remove("show"); // Hide product detail slider
    toggleBodyScroll(false); // UNLOCK SCROLL
};
    checkoutBackBtn.onclick = ()=> {
    checkoutSlider.classList.remove("show");
    mainProduct.classList.add("show");
    // Also hide confirm panel if user goes back
    const panel = document.getElementById("orderConfirmPanel");
    if (panel) panel.style.display = "none";
    const placeBtn = document.getElementById("placeOrderBtn");
    if (placeBtn) placeBtn.style.display = "";
};

// --- CHECKOUT QUANTITY CONTROLS ---
    const coDecreaseQty = document.getElementById('coDecreaseQty');
    const coIncreaseQty = document.getElementById('coIncreaseQty');

    function updateCheckoutTotals() {
    const qtyEl    = document.getElementById('checkoutQty');
    const priceEl  = document.getElementById('checkoutPrice');
    const totalEl  = document.getElementById('checkoutTotal');
    const finalEl  = document.getElementById('finalTotalDisplay');
    if (!qtyEl || !priceEl) return;
    const qty      = parseInt(qtyEl.textContent) || 1;
    const unitPrice = parseFloat((priceEl.textContent || '0').replace(/[^0-9.]/g, '')) || 0;
    const shipping  = 36;
    const total     = unitPrice * qty + shipping;
    if (totalEl)  totalEl.textContent  = '₱' + total.toLocaleString();
    if (finalEl)  finalEl.textContent  = '₱' + total.toLocaleString();
}

    if (coDecreaseQty) {
    coDecreaseQty.onclick = () => {
        const qtyEl = document.getElementById('checkoutQty');
        let qty = parseInt(qtyEl.textContent) || 1;
        if (qty > 1) { qtyEl.textContent = qty - 1; updateCheckoutTotals(); }
    };
}
    if (coIncreaseQty) {
    coIncreaseQty.onclick = () => {
        const qtyEl = document.getElementById('checkoutQty');
        let qty = parseInt(qtyEl.textContent) || 1;
        qtyEl.textContent = qty + 1;
        updateCheckoutTotals();
    };
}

    // Place Order - shows inline confirmation panel before submitting
    const placeOrderBtn   = document.getElementById("placeOrderBtn");
    const orderConfirmPanel = document.getElementById("orderConfirmPanel");
    const confirmYesBtn   = document.getElementById("confirmYesBtn");
    const confirmNoBtn    = document.getElementById("confirmNoBtn");

    function hideOrderConfirm() {
    if (orderConfirmPanel) orderConfirmPanel.style.display = "none";
    if (placeOrderBtn) placeOrderBtn.style.display = "";
}

// No button just hides the panel, stays in checkout
    if (confirmNoBtn) confirmNoBtn.onclick = () => hideOrderConfirm();

    if (placeOrderBtn) {
    placeOrderBtn.onclick = function() {
        if (!currentUser) {
            showToast("Please log in to place an order.", "warning");
            showAuthSlider("login");
            return;
        }
        // Validate address is set
        const savedAddr = getSavedAddress();
        if (!savedAddr) {
            showToast("Please add a delivery address before placing your order.", "warning");
            showAddressForm();
            return;
        }
        const productTitle  = document.getElementById("checkoutName")?.textContent || "";
        const priceText     = document.getElementById("checkoutPrice")?.textContent || "0";
        const unitPrice     = parseFloat(priceText.replace(/[^0-9.]/g, "")) || 0;
        const quantity      = parseInt(document.getElementById("checkoutQty")?.textContent) || 1;
        const paymentMethod = document.getElementById("paymentMethod")?.value || "cod";
        const payLabel      = paymentMethod === "cod" ? "Cash on Delivery" : "GCash";
        const totalAmount   = unitPrice * quantity + 36;

        if (!productTitle || unitPrice <= 0) {
            showToast("Order data is incomplete.", "error");
            return;
        }

        // Show Yes/No panel inside the checkout slider (not on main page)
        const summaryEl = document.getElementById("confirmOrderSummary");
        if (summaryEl) summaryEl.textContent = productTitle + " | " + payLabel + " | ₱" + totalAmount.toLocaleString();
        if (orderConfirmPanel) orderConfirmPanel.style.display = "block";
        placeOrderBtn.style.display = "none";
    };
}

// Yes button - submits order to DB and returns to main page on success
    if (confirmYesBtn) {
    confirmYesBtn.onclick = function() {
        hideOrderConfirm();
        const productId     = placeOrderBtn ? placeOrderBtn.dataset.productId || 0 : 0;
        const productTitle  = document.getElementById("checkoutName")?.textContent || "";
        const productImg    = document.getElementById("checkoutImg")?.src || "";
        const quantity      = parseInt(document.getElementById("checkoutQty")?.textContent) || 1;
        const priceText     = document.getElementById("checkoutPrice")?.textContent || "0";
        const unitPrice     = parseFloat(priceText.replace(/[^0-9.]/g, "")) || 0;
        const shippingFee   = 36;
        const totalAmount   = unitPrice * quantity + shippingFee;
        const paymentMethod = document.getElementById("paymentMethod")?.value || "cod";
        const sellerMessage = document.getElementById("sellerMessage")?.value || "";
        const deliveryAddress = document.getElementById("checkoutCustomerAddress")?.textContent || "";

        confirmYesBtn.disabled = true;
        confirmYesBtn.textContent = "Placing...";

        const fd = new FormData();
        fd.append("place_order", "1");
        fd.append("product_id", productId);
        fd.append("product_title", productTitle);
        fd.append("product_img", productImg);
        fd.append("quantity", quantity);
        fd.append("unit_price", unitPrice);
        fd.append("shipping_fee", shippingFee);
        fd.append("total_amount", totalAmount);
        fd.append("payment_method", paymentMethod);
        fd.append("seller_message", sellerMessage);
        fd.append("delivery_address", deliveryAddress);

        fetch("test.php", { method: "POST", body: fd })
        .then(r => r.json())
        .then(data => {
            confirmYesBtn.disabled = false;
            confirmYesBtn.textContent = "Yes, Order!";
            if (data.success) {
                checkoutSlider.classList.remove("show");
                mainProduct.classList.remove("show");
                slider.classList.remove("show");
                toggleBodyScroll(false);
                const panel = document.getElementById("orderConfirmPanel");
                if (panel) panel.style.display = "none";
                alert("Purchase Successful! 🎉\n\nThank you for your order!\nYour order has been placed and is now being processed.");
            } else {
                showToast("Order failed: " + data.message, "error");
            }
        })
        .catch(err => {
            confirmYesBtn.disabled = false;
            confirmYesBtn.textContent = "Yes, Order!";
            showToast("Network error. Please try again.", "error");
            console.error(err);
        });
    };
}

    // --- CART BUTTON FUNCTIONALITY ---

    // 1. Main Header Cart Button
    cartBtn.onclick = showCart;

    // 2. Category Slider Header Cart Button
    if (sliderCartBtn) {
    sliderCartBtn.onclick = showCart;
}

    // 3. Product Detail Slider Header Cart Button
    if (productCartBtn) {
    productCartBtn.onclick = showCart;
}

    // Cart Slider Back Button and Checkout Actions
    cartBackBtn.onclick = () => {
    cartSlider.classList.remove("show"); // Hide cart slider
    toggleBodyScroll(false); // UNLOCK SCROLL
}

    removeCheckedBtn.onclick = removeCheckedItems;

    checkoutBtn.onclick = checkoutCheckedItems;
// --- MODAL CONTROLS ---

// Quantity Increase/Decrease
    increaseQtyBtn.onclick = function() {
    let qty = parseInt(currentQtyInput.value) || 1;
    if (qty < 99) { // Set a max limit
        currentQtyInput.value = qty + 1;
    }
};

    decreaseQtyBtn.onclick = function() {
    let qty = parseInt(currentQtyInput.value) || 1;
    if (qty > 1) {
        currentQtyInput.value = qty - 1;
    }
};

    // Cancel Button (Close Modal)
    cancelQtyBtn.onclick = function() {
    qtyModal.classList.remove("show"); // Hide quantity modal
    productToAddToCart = null; // Clear the selected product
    toggleBodyScroll(false); // UNLOCK SCROLL
};

    // NEW: Standalone Fly-to-Cart Toast Function (Fixed Top-Right Corner)
    // *** NOTE: This function has been MODIFIED to use a flight time of 1 second (1000ms) for faster travel, 
    //           while keeping the initial 2-second wait in the center. ***
    function showFlyToCartToastStandalone(productName, quantity) { 
    
    // Message to display in the toast
    const message = `Successfully added ${quantity}x ${productName} to cart.`;

    const toast = document.createElement('div');
    toast.textContent = message; 
    document.body.appendChild(toast);

    // --- Timing Variables ---
    const flightTime = 1000; // MODIFIED: Flight duration (1 second)
    const flightTimeSec = (flightTime / 1000).toFixed(1) + 's';
    const initialWait = 2000; // Wait time at center before flying (2 seconds)

    // --- Base CSS and Initial Position (Center) ---
    toast.style.cssText = `
        position: fixed;
        z-index: 10000;
        
        /* Appearance */
        width: 300px; 
        padding: 15px 20px; 
        font-size: 18px; 
        font-weight: bold; 
        background-color: #28a745; 
        color: white;
        text-align: center;
        border-radius: 5px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
        
        /* Initial Position: Center of screen */
        top: 50%; 
        left: 50%;
        
        /* Initial State */
        opacity: 0;
        transform: translate(-50%, -50%) scale(0.8); 
        
        /* Fast transition for initial show */
        transition: opacity 0.1s ease-out, transform 0.1s ease-out; 
        
        pointer-events: none;
    `;
    
    // --- TOP RIGHT CORNER DESTINATION ---
    const targetTop = 20; // Target offset from top
    const targetRight = 20; // Target offset from right

    // STEP 1: QUICKLY SHOW IN CENTER (2ms)
    setTimeout(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translate(-50%, -50%) scale(1)';
    }, 2); 

    // STEP 2: INITIATE FLY-TO-CORNER TRANSITION (After 2 seconds)
    setTimeout(() => {
        
        // Change transition property to include the flight time
        toast.style.transition = `
            left ${flightTimeSec} ease-in-out, 
            top ${flightTimeSec} ease-in-out, 
            opacity 0.5s ease, 
            transform ${flightTimeSec} ease-in-out
        `;

        // Set the final TOP position
        toast.style.top = `${targetTop}px`;
        
        // Calculate the final LEFT position based on window width, toast width, and right offset
        const finalLeft = window.innerWidth - toast.offsetWidth - targetRight;
        toast.style.left = `${finalLeft}px`; 
        
        // Reset translate to achieve top-right corner alignment
        toast.style.transform = `scale(1)`; 
        
    }, initialWait); 


    // STEP 3: FADE OUT/REMOVE (Total time: initialWait + flightTime)
    setTimeout(() => {
        
        // Set the final state (fade out and scale down)
        toast.style.opacity = '0'; 
        toast.style.transform = 'scale(0.1)'; 
        
        // Remove element from DOM after fade transition
        setTimeout(() => {
            document.body.removeChild(toast);
        }, 500); 

    }, initialWait + flightTime); 
}

        // Confirm Button (Add to Cart)

    addToCartConfirmBtn.onclick = function() {

    const quantity = parseInt(currentQtyInput.value);

    if (productToAddToCart && quantity > 0) {

        addToCart(productToAddToCart, quantity);

        // Call the modified function with faster flight time
        showFlyToCartToastStandalone(productToAddToCart.title, quantity); 

        qtyModal.classList.remove("show"); // Hide modal

        productToAddToCart = null; // Clear selected product

        toggleBodyScroll(false); // UNLOCK SCROLL

    } else {

        showToast("Invalid quantity. Please enter 1 or more.", 'error'); // Show error toast

    }

};


// --- USER AUTHENTICATION LISTENERS (NEW) ---

    // 1. User Button Handler (For desktop/main header icons)
    document.addEventListener('click', (event) => {
    const userButton = event.target.closest('#userBtn');

    if (userButton) {
        if (currentUser) {
            // Logged in: Show Profile Slider
            updateUserProfileDisplay(); 
            userSlider.classList.add('show');
            toggleBodyScroll(true); // Lock scroll
        } else {
            // Logged out: Show Auth Slider (Login by default)
            showAuthSlider('login');
        }
    }
});

    // 2. Auth/User/Settings Back Buttons
    authBackBtn.onclick = () => {
    authSlider.classList.remove('show'); // Hide Auth Slider
    toggleBodyScroll(false); // Unlock scroll
};

    userBackBtn.onclick = () => {
    userSlider.classList.remove('show'); // Hide User Profile Slider
    toggleBodyScroll(false); // Unlock scroll
};

    settingsBackBtn.onclick = () => {
    settingsSlider.classList.remove('show'); // Hide Settings Slider
    // Return to User Slider
    userSlider.classList.add('show');
};

    // 3. Settings Button (from User Profile)
    settingsBtn.onclick = () => {
    settingsSlider.classList.add('show'); // Show Settings Slider
};

    // forgotPasswordLink is wired inside DOMContentLoaded below

    // 4. Auth Form Switchers
    switchToSignup.onclick = (e) => {
    e.preventDefault();
    showAuthSlider('signup'); // Switch to Signup form
};

    switchToLogin.onclick = (e) => {
    e.preventDefault();
    showAuthSlider('login'); // Switch to Login form
};

    switchBackToLogin.onclick = (e) => {
    e.preventDefault();
    showAuthSlider('login'); // Switch back to Login form from Verify
};

    // 5. Logout Buttons (Handles logout from Settings)
    [settingsLogoutBtn].forEach(btn => {
    btn.onclick = logout;
});

    // 6. Signup & Login are handled by the PHP backend via normal form submission.
    // Remove localStorage-only authentication so MySQL receives the signup/login POST data.

    // No client-side form interception here; the server will process the POST data.

    // 7. OTP Input Handler (Auto-advance to next box)
    const otpBoxes = document.querySelectorAll('.otp-box');
    otpBoxes.forEach((box, index) => {
    box.addEventListener('input', (e) => {
        // Only numbers
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
        
        // Auto-advance to next box
        if (e.target.value.length === 1 && index < otpBoxes.length - 1) {
            otpBoxes[index + 1].focus();
        }
    });

    // Handle backspace to go to previous box
    box.addEventListener('keydown', (e) => {
        if (e.key === 'Backspace' && e.target.value === '' && index > 0) {
            otpBoxes[index - 1].focus();
        }
    });

    // Handle paste event to fill all boxes
    box.addEventListener('paste', (e) => {
        e.preventDefault();
        const pastedData = e.clipboardData.getData('text').replace(/[^0-9]/g, '');
        pastedData.split('').forEach((digit, i) => {
            if (index + i < otpBoxes.length) {
                otpBoxes[index + i].value = digit;
            }
        });
        if (pastedData.length > 0) {
            otpBoxes[Math.min(index + pastedData.length - 1, otpBoxes.length - 1)].focus();
        }
    });
});

// -------------------------------------------

// 1B. Footer Profile Button Handler (Handles mobile footer profile click)

    if (footerProfileBtn) {
    footerProfileBtn.onclick = (e) => {
        // Prevent default anchor link action
        e.preventDefault(); 

        // Use the same logic as the desktop userBtn:
        if (currentUser) { 
            updateUserProfileDisplay(); // Update display before showing
            userSlider.classList.add('show'); // Show profile
            toggleBodyScroll(true); // Lock scroll
        } else {
            showAuthSlider('login'); // Show login
        }
    };
}

// Footer tracking button - opens order tracking slider
//  Wire both header and footer tracking buttons
    const headerTrackingBtn = document.getElementById("headerTrackingBtn");
    const footerTrackingBtn = document.getElementById("footerTrackingBtn");
    const trackingSlider    = document.getElementById("trackingSlider");
    const trackingBackBtn   = document.getElementById("trackingBackBtn");
    const trackingContent   = document.getElementById("trackingContent");

    function openTrackingSlider(e) {
    if (e) e.preventDefault();
    if (!currentUser) {
        showToast("Please log in to view your orders.", "warning");
        showAuthSlider("login");
        return;
    }
    loadMyOrders();
    trackingSlider.classList.add("show");
    toggleBodyScroll(true);
}

    if (headerTrackingBtn) headerTrackingBtn.onclick = openTrackingSlider;
    if (footerTrackingBtn) footerTrackingBtn.onclick = openTrackingSlider;

// My Orders button inside User Profile slider
    const userMyOrdersBtn = document.getElementById('userMyOrdersBtn');
    if (userMyOrdersBtn) {
    userMyOrdersBtn.onclick = () => {
        userSlider.classList.remove('show');
        loadMyOrders();
        trackingSlider.classList.add('show');
        toggleBodyScroll(true);
    };
}

    if (trackingBackBtn) {
    trackingBackBtn.onclick = () => {
        trackingSlider.classList.remove("show");
        toggleBodyScroll(false);
    };
}

// Clear button - hides cancelled orders from view only (does NOT delete from DB)
    const clearCancelledBtn = document.getElementById("clearCancelledBtn");
    if (clearCancelledBtn) {
    clearCancelledBtn.onclick = function(e) {
        e.preventDefault();
        const confirmed = confirm("Clear all cancelled orders from view?");
        if (!confirmed) return;
        // Remove all cancelled cards from the UI
        const cards = trackingContent.querySelectorAll(".order-track-card");
        let cleared = 0;
        cards.forEach(card => {
            if (card.querySelector(".status-cancelled")) {
                card.remove();
                cleared++;
            }
        });
        if (cleared === 0) {
            alert("No cancelled orders to clear.");
        }
        // If no cards remain, show empty state
        if (trackingContent.querySelectorAll(".order-track-card").length === 0) {
            trackingContent.innerHTML =
                "<div class='orders-empty'>" +
                    "<div class='empty-icon'>📦</div>" +
                    "<p>You have no orders yet.<br>Start shopping!</p>" +
                "</div>";
        }
    };
}

// Cancel order - only works on pending orders
    function cancelOrder(orderId, btn) {
    customConfirm("Are you sure you want to cancel this order?", (confirmed) => {
        if (!confirmed) return;

        // After Yes — show the reason modal
        const overlay    = document.getElementById('cancel-reason-overlay');
        const confirmBtn = document.getElementById('cancel-reason-confirm');
        const dismissBtn = document.getElementById('cancel-reason-dismiss');
        if (!overlay) return;

        // Reset radio buttons
        document.querySelectorAll('input[name="cancel_reason"]').forEach(r => r.checked = false);
        overlay.style.display = 'flex';

        function handleConfirm() {
            const selected = document.querySelector('input[name="cancel_reason"]:checked');
            if (!selected) {
                showToast("Please select a reason to cancel.", "warning");
                return;
            }
            const reason = selected.value;
            overlay.style.display = 'none';
            cleanup();

            const fd = new FormData();
            fd.append("cancel_order", "1");
            fd.append("order_id", orderId);
            fd.append("cancel_reason", reason);
            fetch("test.php", { method: "POST", body: fd })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast("Order cancelled.", "success");
                    loadMyOrders();
                } else {
                    showToast(data.message, "error");
                }
            })
            .catch(() => showToast("Network error.", "error"));
        }

        function handleDismiss() {
            overlay.style.display = 'none';
            cleanup();
        }

        function cleanup() {
            confirmBtn.removeEventListener('click', handleConfirm);
            dismissBtn.removeEventListener('click', handleDismiss);
        }

        confirmBtn.addEventListener('click', handleConfirm);
        dismissBtn.addEventListener('click', handleDismiss);
    });
}
    window.cancelOrder = cancelOrder;

// loadMyOrders - redesigned cards matching app theme, shows customer info, order#, cancel button
    function loadMyOrders() {
    if (!trackingContent) return;
    trackingContent.innerHTML = "<p style='text-align:center;color:#222;padding:40px 0;'>Loading your orders...</p>";
    fetch("test.php?get_my_orders=1")
    .then(r => r.json())
    .then(data => {
        const orderCounter = document.getElementById("orderCounter");
        if (!data.success || data.orders.length === 0) {
            trackingContent.innerHTML =
                "<div class='orders-empty'>" +
                    "<div class='empty-icon'>📦</div>" +
                    "<p>You have no orders yet.<br>Start shopping!</p>" +
                "</div>";
            if (orderCounter) { orderCounter.style.display = "none"; orderCounter.textContent = "0"; }
            return;
        }
        // Update order bubble count — only active orders (exclude cancelled/received)
        const activeOrders = data.orders.filter(o => o.status !== 'cancelled' && o.status !== 'received');
        if (orderCounter) {
            if (activeOrders.length > 0) {
                orderCounter.textContent = activeOrders.length;
                orderCounter.style.display = "block";
            } else {
                orderCounter.style.display = "none";
            }
        }
        trackingContent.innerHTML = "";
        // order_number from DB (1,2,3... per user)
        data.orders.forEach((order, index) => {
            const orderNum   = order.order_number || (data.orders.length - index);
            const statusClass = "status-" + (order.status || "pending");
            const statusLabel = (order.status || "pending").charAt(0).toUpperCase() + (order.status || "pending").slice(1);
            const date       = order.order_date ? order.order_date.substring(0, 16).replace("T", " ") : "";
            const payLabel   = order.payment_method === "cod" ? "Cash on Delivery" : (order.payment_method || "");
            const total      = parseFloat(order.total_amount || 0).toLocaleString();
            const unitPrice  = parseFloat(order.unit_price || 0).toLocaleString();
            const shipping   = parseFloat(order.shipping_fee || 0).toLocaleString();
            const isPending    = order.status === "pending";
            const isDelivered  = order.status === "delivered";

            const card = document.createElement("div");
            card.className = "order-track-card";
            card.style.cursor = "pointer";
            card.style.position = "relative";
            card.innerHTML =
                "<img class='order-track-img' src='" + (order.product_img || "") + "' alt=''>" +
                "<div class='order-track-info'>" +
                    "<div class='order-track-num'>Order #" + orderNum + " &nbsp;·&nbsp; " + date + "</div>" +
                    "<div class='order-track-title'>" + (order.product_title || "Product") + "</div>" +
                    // Show customer name and email
                    "<div class='order-track-customer'>" + (order.customer_name || "") + " &nbsp;·&nbsp; " + (order.customer_email || "") + "</div>" +
                    "<div class='order-track-meta'>" +
                        "Qty: " + order.quantity +
                        " &nbsp;|&nbsp; " + payLabel +
                        (order.delivery_address ? " &nbsp;|&nbsp; 📍 " + order.delivery_address : "") +
                    "</div>" +
                    "<span class='order-track-status " + statusClass + "'>" + statusLabel + "</span>" +
                    "<div class='order-track-total'>&#8369;" + total +
                        " <span style='font-size:11px;color:#222;font-weight:normal;'>(Item: &#8369;" + unitPrice + " + Ship: &#8369;" + shipping + ")</span>" +
                    "</div>" +
                    // Cancel button only shows for pending orders
                    (isPending ? "<button class='cancel-order-btn' onclick='cancelOrder(" + order.id + ", this)'>Cancel</button>" : "") +
                    "<div style='font-size:11px;color:#999;margin-top:6px;'>Tap card to view product details ›</div>" +
                "</div>" +
                // Order Received button — bottom right, only for delivered
                (isDelivered
                    ? "<button class='order-received-btn' data-order-id='" + order.id + "' onclick='markOrderReceived(" + order.id + "," + order.product_id + ", this)' style='position:absolute;bottom:12px;right:12px;background:#22c55e;color:#fff;border:none;padding:7px 15px;border-radius:20px;font-size:11px;font-weight:700;cursor:pointer;z-index:20;box-shadow:0 2px 8px rgba(0,0,0,0.18);letter-spacing:0.3px;'>✓ Order Received</button>"
                    : "");

            // Clicking the card (but NOT the Cancel button) opens the product details
            card.addEventListener("click", function(e) {
                if (e.target.classList.contains("cancel-order-btn")) return;
                const pid = parseInt(order.product_id);
                let found = null;
                for (const key in products) {
                    found = products[key].find(p => p.id === pid);
                    if (found) break;
                }
                if (found) {
                    trackingSlider.classList.remove("show");
                    showProductDetails(found);
                } else {
                    showToast("Product details not available.", "warning");
                }
            });

            trackingContent.appendChild(card);
        });
    })
    .catch(() => {
        trackingContent.innerHTML = "<p style='text-align:center;color:#222;'>Could not load orders. Try again.</p>";
    });
}

// Scroll listener for sticky headers

    window.addEventListener("scroll", () => {
    handleHeaderScroll(catHeader, catContainer);
    handleHeaderScroll(topProductsHeader, topProductsContainer);
    handleHeaderScroll(randomproductHeader, randomProductsContainer);
});

// Expose functions globally for use in HTML (onchange, onclick)

    window.updateQuantity = updateQuantity;
    window.toggleCheck = toggleCheck;

// --- Mark Order as Received ---
async function markOrderReceived(orderId, productId, btn) {
    if (!confirm('Confirm that you have received this order?')) return;
    btn.disabled = true;
    btn.textContent = 'Processing…';
    const fd = new FormData();
    fd.append('mark_order_received', '1');
    fd.append('order_id', orderId);
    try {
        const resp = await fetch('test.php', { method: 'POST', body: fd });
        const result = await resp.json();
        if (result.success) {
            btn.textContent = '✓ Received!';
            btn.style.background = '#16a34a';
            btn.style.cursor = 'default';
            // Slide to product details
            const pid = parseInt(productId);
            let found = null;
            for (const key in products) {
                found = products[key].find(p => p.id === pid);
                if (found) break;
            }
            if (found) {
                const trackingSlider = document.getElementById('trackingSlider');
                if (trackingSlider) trackingSlider.classList.remove('show');
                setTimeout(() => showProductDetails(found), 200);
            } else {
                setTimeout(() => loadUserOrders(), 800);
            }
        } else {
            alert('Error: ' + (result.message || 'Unknown error'));
            btn.disabled = false;
            btn.textContent = '✓ Order Received';
        }
    } catch {
        alert('Network error. Please try again.');
        btn.disabled = false;
        btn.textContent = '✓ Order Received';
    }
}
    window.markOrderReceived = markOrderReceived;

// --- Toggle password visibility (eye icon) ---
        function togglePw(inputId, btn) {
    var input = document.getElementById(inputId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        btn.innerHTML = '<i class="fas fa-eye"></i>';
    } else {
        input.type = 'password';
        btn.innerHTML = '<i class="fas fa-eye-slash"></i>';
    }
}
    window.togglePw = togglePw;

// --- Initialization ---

    document.addEventListener('DOMContentLoaded', () => {
    
    checkLoginStatus(); // Check login status, load users, and load cart

    const params = new URLSearchParams(window.location.search);
    const authMode = params.get('auth');
    const error = params.get('error');
    const verified = params.get('verified');
    const warning = params.get('warning');

    // Show warning messages
    if (warning === 'email_failed') {
        const errorMsg = params.get('error') || 'Unknown email error';
        showToast('Email could not be sent: ' + errorMsg + '. Check your Gmail setup or use dev mode.', 'error');
    }

    // Show verification messages
    if (verified === '1') {
        showToast('Email verified successfully! Please log in.', 'success');
        showAuthSlider('login');
    } else if (params.get('password_changed') === '1') {                    
        showToast('Password updated successfully! Please log in with your new password.', 'success');
        showAuthSlider('login');
    } else if (authMode === 'verify') {
        showAuthSlider('verify');
    } else if (authMode === 'signup') {
        showAuthSlider('signup');
        if (error === 'empty_username') {
            showToast('Please enter a username.', 'warning');
        } else if (error === 'empty_email') {
            showToast('Please enter your email address.', 'warning');
        } else if (error === 'empty_password') {
            showToast('Please enter a password.', 'warning');
        } else if (error === 'invalid_email') {
            showToast('Invalid email format. Please enter a valid email address.', 'error');
        }

    } else if (authMode === 'forgot') {                                
        showAuthSlider('forgot');
        if (error === 'password_mismatch') {
            showToast('Passwords do not match. Please try again.', 'error'); 
        } else if (error === 'empty_password') {
            showToast('Password cannot be empty.', 'warning');            
        } else if (error === 'no_user') {
            showToast('No account found with that email.', 'error');        
        }
        
    } else if (authMode === 'login') {
        showAuthSlider('login');
        if (error === 'empty_email') {
            showToast('Please enter your email address.', 'warning');
        } else if (error === 'empty_password') {
            showToast('Please enter your password.', 'warning');
        } else if (error === 'expired') {
            showToast('Verification code expired. Your code was valid for 10 minutes. Please sign up again.', 'error');
        } else if (error === 'invalid') {
            showToast('Invalid verification code. Please enter the correct 6-digit code sent to your email.', 'error');
        } else if (error === 'not_verified') {
            showToast('Your email is not verified yet. Please check your inbox for the verification code.', 'warning');
        } else if (error === 'wrong_password') {
            showToast('Incorrect password. Please check your password and try again.', 'error');
        } else if (error === 'no_user') {
            showToast('This email is not registered. Please sign up or check that you entered the correct email address.', 'error');
        } else if (error === 'exists') {
            showToast('This email is already registered. Please log in with your password instead.', 'warning');
        } else if (error === 'invalid_email') {
            showToast('Invalid email format. Please enter a valid email address.', 'error');
        }
    }

    // Load all products from the database first, then render
    loadProductsFromDB();
    // renderCategories / renderTopProducts / renderRandomProducts are called
    // inside loadProductsFromDB() after the fetch completes.

    updateAllCarousels(); // Initial ad carousel update
    setInterval(updateAllCarousels, 3000); // Set interval for carousel updates

    // FIX 1: Ensure footer is shown on mobile after loading
    if (window.innerWidth <= 800 && footer) { // Check for mobile view and footer existence
        footer.classList.add('show');
    }

    // FIXED: Wire forgotPasswordLink inside DOMContentLoaded so element is guaranteed to exist
    var _fpLink = document.getElementById('forgotPasswordLink');
    if (_fpLink) {
        _fpLink.onclick = function(e) {
            e.preventDefault();
            showAuthSlider('forgot');
        };
    }
});

// Expose showAuthSlider globally so inline scripts in test.php can call it
    window.showAuthSlider = showAuthSlider;

    window.addEventListener('resize', () => {
    renderCategories();
    updateAllCarousels();
});


// Footer Scroll Logic (Handles showing/hiding footer on mobile scroll)

    let lastScrollY = window.scrollY;


    window.addEventListener('scroll', () => {
    const currentScrollY = window.scrollY;


    // Only run if no slider/modal is open AND it's mobile view
    if (document.body.style.overflow !== 'hidden' && window.innerWidth <= 800 && footer) { // Check for mobile view and footer existence
        if (currentScrollY > lastScrollY && currentScrollY > 50) { 
            // Scrolling down (hide footer)
            footer.classList.remove('show');
        } 
        else if (currentScrollY < lastScrollY || currentScrollY <= 50) {
            // Scrolling up or near the top (show footer)
            footer.classList.add('show');
        }
    }
    lastScrollY = currentScrollY;
});
// Function to apply or remove the dark mode class
    function setNightMode(isEnabled) {
    if (isEnabled) {
        document.body.classList.add('dark-mode');
        localStorage.setItem('nightMode', 'enabled');
    } else {
        document.body.classList.remove('dark-mode');
        localStorage.setItem('nightMode', 'disabled');
    }
}

// Function to initialize night mode based on stored preference
    function loadNightModePreference() {
    const preference = localStorage.getItem('nightMode');
    const isEnabled = preference === 'enabled';
    setNightMode(isEnabled);
    // Sync the toggle state with the loaded preference
    if (nightModeToggle) {
        nightModeToggle.checked = isEnabled;
    }
}
    document.addEventListener('DOMContentLoaded', () => {
    // ... existing calls
    
    // NEW: Load and setup Night Mode
    loadNightModePreference();
    if (nightModeToggle) {
        nightModeToggle.addEventListener('change', (e) => {
            setNightMode(e.target.checked);
        });
    }
});



        document.addEventListener('DOMContentLoaded', function() {

        /* Wire verify form Back to Login */
        var verifyBackBtn = document.getElementById('switchBackToLoginVerify');
        if (verifyBackBtn) {
            verifyBackBtn.onclick = function(e) {
                e.preventDefault();
                showAuthSlider('login');
            };
        }

        /* Wire Forgot Password link - done here to guarantee it runs after main.js */
        var fpLink = document.getElementById('forgotPasswordLink');
        if (fpLink) {
            fpLink.onclick = function(e) {
                e.preventDefault();
                showAuthSlider('forgot');
            };
        }

        /* ===== FORGOT PASSWORD 3-STEP FLOW ===== */
        let fpEmail = '';

        // OTP auto-advance for forgot password boxes
        document.querySelectorAll('.fp-otp-box').forEach((box, i, boxes) => {
            box.addEventListener('input', () => {
                box.value = box.value.replace(/\D/g, '');
                if (box.value && i < boxes.length - 1) boxes[i + 1].focus();
            });
            box.addEventListener('keydown', e => {
                if (e.key === 'Backspace' && !box.value && i > 0) boxes[i - 1].focus();
            });
        });

        function fpGetOtp() {
            return ['fp_c1','fp_c2','fp_c3','fp_c4','fp_c5','fp_c6']
                .map(id => document.getElementById(id)?.value || '').join('');
        }

        function fpSetStep(step) {
            document.getElementById('forgotStep1').style.display = step === 1 ? 'block' : 'none';
            document.getElementById('forgotStep2').style.display = step === 2 ? 'block' : 'none';
            document.getElementById('forgotStep3').style.display = step === 3 ? 'block' : 'none';
        }

        // Step 1 — Send OTP
        document.getElementById('forgotSendOtpBtn')?.addEventListener('click', async () => {
            fpEmail = document.getElementById('forgotEmailInput')?.value.trim();
            if (!fpEmail) { showToast('Please enter your email.', 'warning'); return; }

            const btn = document.getElementById('forgotSendOtpBtn');
            btn.disabled = true; btn.textContent = 'Sending...';

            const fd = new FormData();
            fd.append('forgot_send_otp', '1');
            fd.append('forgot_email', fpEmail);

            const res  = await fetch('test.php', { method: 'POST', body: fd }).then(r => r.json()).catch(() => null);
            btn.disabled = false; btn.textContent = 'Send Verification Code';

            if (!res?.success) { showToast(res?.message || 'Failed to send code.', 'error'); return; }

            document.getElementById('forgotEmailDisplay').textContent = fpEmail;
            fpSetStep(2);
            document.getElementById('fp_c1')?.focus();
            showToast('Code sent! Check your email.', 'success');
        });

        // Resend OTP
        document.getElementById('forgotResendOtp')?.addEventListener('click', async (e) => {
            e.preventDefault();
            if (!fpEmail) { fpSetStep(1); return; }
            const fd = new FormData();
            fd.append('forgot_send_otp', '1');
            fd.append('forgot_email', fpEmail);
            const res = await fetch('test.php', { method: 'POST', body: fd }).then(r => r.json()).catch(() => null);
            if (res?.success) showToast('New code sent!', 'success');
            else showToast(res?.message || 'Failed to resend.', 'error');
            // Clear boxes
            document.querySelectorAll('.fp-otp-box').forEach(b => b.value = '');
            document.getElementById('fp_c1')?.focus();
        });

        // Step 2 — Verify OTP
        document.getElementById('forgotVerifyOtpBtn')?.addEventListener('click', async () => {
            const otp = fpGetOtp();
            if (otp.length < 6) { showToast('Please enter the full 6-digit code.', 'warning'); return; }

            const btn = document.getElementById('forgotVerifyOtpBtn');
            btn.disabled = true; btn.textContent = 'Verifying...';

            const fd = new FormData();
            fd.append('forgot_verify_otp', '1');
            fd.append('forgot_email', fpEmail);
            fd.append('otp_code', otp);

            const res = await fetch('test.php', { method: 'POST', body: fd }).then(r => r.json()).catch(() => null);
            btn.disabled = false; btn.textContent = 'Verify Code';

            if (!res?.success) { showToast(res?.message || 'Invalid code.', 'error'); return; }
            fpSetStep(3);
            showToast('Code verified!', 'success');
        });

        // Step 3 — Reset password
        document.getElementById('forgotResetBtn')?.addEventListener('click', async () => {
            const newPw  = document.getElementById('forgotNewPassword')?.value;
            const confPw = document.getElementById('forgotConfirmPassword')?.value;

            if (!newPw)          { showToast('Please enter a new password.', 'warning'); return; }
            if (newPw !== confPw) { showToast('Passwords do not match.', 'error'); return; }

            const btn = document.getElementById('forgotResetBtn');
            btn.disabled = true; btn.textContent = 'Updating...';

            const fd = new FormData();
            fd.append('do_reset', '1');
            fd.append('forgot_email', fpEmail);
            fd.append('new_password', newPw);
            fd.append('confirm_password', confPw);

            const res = await fetch('test.php', { method: 'POST', body: fd }).then(r => r.json()).catch(() => null);
            btn.disabled = false; btn.textContent = 'Update Password';

            if (!res?.success) { showToast(res?.message || 'Reset failed.', 'error'); return; }

            showToast('Password updated! Please log in.', 'success');
            fpSetStep(1);
            fpEmail = '';
            document.getElementById('forgotEmailInput').value = '';
            document.querySelectorAll('.fp-otp-box').forEach(b => b.value = '');
            document.getElementById('forgotNewPassword').value = '';
            document.getElementById('forgotConfirmPassword').value = '';
            showAuthSlider('login');
        });

        // Back to login from forgot
        document.getElementById('switchBackToLogin')?.addEventListener('click', e => {
            e.preventDefault();
            fpSetStep(1);
            showAuthSlider('login');
        });

    });
// --- FULL JAVASCRIPT CODE ENDS HERE ---//

/* =========================
   ADDRESS MANAGEMENT (DB)
========================= */

    let _cachedAddress = undefined; // undefined = not fetched yet

    function formatAddressString(a) {
    const parts = [];
    const st = [a.streetNo || a.street_no, a.street].filter(Boolean).join(' ');
    if (st)             parts.push(st);
    if (a.barangay)     parts.push('Brgy. ' + a.barangay);
    if (a.municipality) parts.push(a.municipality);
    if (a.country)      parts.push(a.country);
    if (a.zip)          parts.push(a.zip);
    return parts.join(', ');
}

    function getSavedAddress() {
    return (_cachedAddress !== undefined) ? _cachedAddress : null;
}

    function refreshCheckoutAddress(forceReload) {
    const emptyEl  = document.getElementById('coAddressEmpty');
    const filledEl = document.getElementById('coAddressFilled');
    const formEl   = document.getElementById('coAddressForm');
    const editBtn  = document.getElementById('coAddressEditBtn');
    const nameEl   = document.getElementById('checkoutCustomerName');
    const addrEl   = document.getElementById('checkoutCustomerAddress');
    if (!emptyEl) return;

    function render(saved) {
        if (saved) {
            emptyEl.style.display  = 'none';
            filledEl.style.display = 'block';
            formEl.style.display   = 'none';
            if (editBtn) editBtn.style.display = 'inline';
            if (nameEl)  nameEl.textContent = (window.serverUser && window.serverUser.username) ? window.serverUser.username : 'Customer';
            if (addrEl)  addrEl.textContent = formatAddressString(saved);
        } else {
            emptyEl.style.display  = 'block';
            filledEl.style.display = 'none';
            formEl.style.display   = 'none';
            if (editBtn) editBtn.style.display = 'none';
        }
    }

    if (_cachedAddress !== undefined && !forceReload) { render(_cachedAddress); return; }

    fetch('test.php?get_address=1')
        .then(r => r.json())
        .then(d => { _cachedAddress = (d.success && d.address) ? d.address : null; render(_cachedAddress); })
        .catch(() => { _cachedAddress = null; render(null); });
}

    function showAddressForm() {
    const emptyEl  = document.getElementById('coAddressEmpty');
    const filledEl = document.getElementById('coAddressFilled');
    const formEl   = document.getElementById('coAddressForm');
    const editBtn  = document.getElementById('coAddressEditBtn');
    if (emptyEl)  emptyEl.style.display  = 'none';
    if (filledEl) filledEl.style.display = 'none';
    if (formEl)   formEl.style.display   = 'block';
    if (editBtn)  editBtn.style.display  = 'none';

    const saved = _cachedAddress;
    if (saved) {
        const f = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
        f('addrStreetNo',     saved.street_no   || saved.streetNo   || '');
        f('addrStreet',       saved.street      || '');
        f('addrBarangay',     saved.barangay    || '');
        f('addrMunicipality', saved.municipality|| '');
        f('addrCountry',      saved.country     || 'Philippines');
        f('addrZip',          saved.zip         || '');
    }
    if (formEl) formEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

/* =========================
   PURCHASE SUCCESS MODAL
========================= */
    function showPurchaseSuccess(orderId, productTitle, totalAmount, payLabel) {
    const overlay   = document.getElementById('purchaseSuccessOverlay');
    const detailsEl = document.getElementById('purchaseSuccessDetails');
    if (!overlay) return;

    if (detailsEl) {
        const fmt = n => parseFloat(n).toLocaleString('en-PH', { minimumFractionDigits: 2 });
        detailsEl.innerHTML =
            '<div class="psd-row"><span>Order ID</span><strong>#' + orderId + '</strong></div>' +
            '<div class="psd-row"><span>Item</span><strong>' + (productTitle || '') + '</strong></div>' +
            '<div class="psd-row"><span>Total</span><strong>₱' + fmt(totalAmount) + '</strong></div>' +
            '<div class="psd-row"><span>Payment</span><strong>' + (payLabel || 'Cash on Delivery') + '</strong></div>';
    }
    overlay.style.display = 'flex';
}

/* Wire all address + success modal buttons after DOM ready */
    document.addEventListener('DOMContentLoaded', function () {

    /* --- address: open form links --- */
    const addLink = document.getElementById('coAddressAddLink');
    if (addLink) addLink.onclick = (e) => { e.preventDefault(); showAddressForm(); };

    const editBtn = document.getElementById('coAddressEditBtn');
    if (editBtn) editBtn.onclick = (e) => { e.preventDefault(); showAddressForm(); };

    /* --- address: cancel --- */
    const cancelBtn = document.getElementById('addrCancelBtn');
    if (cancelBtn) cancelBtn.onclick = () => refreshCheckoutAddress();

    /* --- address: save to DB --- */
    const saveBtn = document.getElementById('addrSaveBtn');
    if (saveBtn) saveBtn.onclick = function () {
        const streetNo     = (document.getElementById('addrStreetNo')?.value     || '').trim();
        const street       = (document.getElementById('addrStreet')?.value       || '').trim();
        const barangay     = (document.getElementById('addrBarangay')?.value     || '').trim();
        const municipality = (document.getElementById('addrMunicipality')?.value || '').trim();
        const country      =  document.getElementById('addrCountry')?.value      || '';
        const zip          = (document.getElementById('addrZip')?.value          || '').trim();

        if (!barangay)     { showToast('Please enter your Barangay.', 'warning');           return; }
        if (!municipality) { showToast('Please enter your Municipality / City.', 'warning'); return; }
        if (!country)      { showToast('Please select your Country.', 'warning');            return; }
        if (!zip)          { showToast('Please enter your ZIP Code.', 'warning');             return; }

        const addrObj  = { street_no: streetNo, street, barangay, municipality, country, zip };
        const fullAddr = formatAddressString(addrObj);

        saveBtn.disabled    = true;
        saveBtn.textContent = 'Saving...';

        const fd = new FormData();
        fd.append('save_address',  '1');
        fd.append('street_no',     streetNo);
        fd.append('street',        street);
        fd.append('barangay',      barangay);
        fd.append('municipality',  municipality);
        fd.append('country',       country);
        fd.append('zip',           zip);
        fd.append('full_address',  fullAddr);

        fetch('test.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(d => {
                saveBtn.disabled    = false;
                saveBtn.textContent = 'Save Address';
                if (d.success) {
                    _cachedAddress = addrObj;
                    showToast('✅ Address saved!', 'success');
                    refreshCheckoutAddress();
                } else {
                    showToast('Error: ' + d.message, 'error');
                }
            })
            .catch(() => {
                saveBtn.disabled    = false;
                saveBtn.textContent = 'Save Address';
                showToast('Network error. Please try again.', 'error');
            });
    };

    /* --- Done button: close success overlay and open My Orders --- */
    const okBtn = document.getElementById('purchaseSuccessOkBtn');
    if (okBtn) okBtn.onclick = () => {
        document.getElementById('purchaseSuccessOverlay').style.display = 'none';
        // Go straight to My Orders so the user can see their new order
        loadMyOrders();
        const _trackingSlider = document.getElementById('trackingSlider');
        if (_trackingSlider) _trackingSlider.classList.add('show');
        toggleBodyScroll(true);
    };

    // Silently update order bubble count on page load if user is logged in
    if (currentUser) {
        fetch("test.php?get_my_orders=1")
        .then(r => r.json())
        .then(data => {
            const orderCounter = document.getElementById("orderCounter");
            if (orderCounter && data.success && data.orders && data.orders.length > 0) {
                orderCounter.textContent = data.orders.length;
                orderCounter.style.display = "block";
            }
        })
        .catch(() => {});
    }
});