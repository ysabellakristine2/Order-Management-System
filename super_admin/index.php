<?php 
require_once __DIR__ .'/classes/ClassLoader.php'; 

$products = $productObj->getAllProducts();
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <!-- FAVICON -->
    <link rel="icon" type="image/x-icon" href="../images/skewer.png"> <!--CREDITS:<a href="https://www.flaticon.com/free-icons/skewer" title="skewer icons">Skewer icons created by Superarticons - Flaticon</a> -->

    <title>Pinoy Street Food Ordering System</title>

    <!-- Imported font (ADDED THIS) -->
    <link href="https://fonts.googleapis.com/css2?family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <!-- CSS FRAMEWORK IS TAILWIND -->
    <script src="https://cdn.tailwindcss.com"></script>
  </head>
  <body class="font-[Sour Gummy] bg-gradient-to-br from-pink-50 to-pink-400 text-gray-800 bg-fixed">

    <!-- Navbar -->
    <?php include 'navbar.php'; ?>

    <!-- Home Section -->
    <section id="home" class="active">
    <div class="h-[400px] flex flex-col items-center justify-center text-center text-white bg-cover bg-center " 
            style="background-image: url('../images/Landing page.jpg'); 
                    text-shadow: 2px 2px 8px rgba(0,0,0,0.6);  
                    background-color: rgba(0, 0, 0, 0.5); 
                    background-blend-mode: overlay; 
                    text-shadow: 2px 2px 8px rgba(0,0,0,0.6);">
      <h1 class="text-8xl font-bold mb-2 bg-purple-500 font-[Poppins] rounded-3xl mb-10">  - Da Pinoy Stall-  </h1>
      <p class="text-lg bg-purple-500 font-[Poppins] mt-10">Order na, free 1 bottle of any drink of your choice per order!</p>
    </div>
    <div class="flex justify-center items-center py-12">
      <div class="max-w-2xl p-8 rounded-2xl bg-white/40 backdrop-blur-md shadow-lg border border-white/30 text-center ">
        <h2 class="text-3xl font-bold text-purple-800 mb-2 font-[Poppins] rounded-xl">Maayong Buntag!</h2>
        <p class="text-gray-700 text-lg leading-relaxed ">
          Welcome to <span class="font-semibold text-red-700">Da Pinoy Stall</span> — your one-stop spot for your favorite
          <span class="italic">street food cravings</span>! Experience the taste of home with every bite of isaw, paa, dugo, and more.
        </p>
</div>
    </section>
 
  
    <!-- Order now section -->
    <section id="order-now" class="hidden py-10 px-6 max-w-6xl mx-auto">
      <h2 class="text-3xl font-bold text-center text-red-700 mb-8 font-[Poppins]">Menu</h2>
      
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
            <div class="bg-white rounded-xl shadow-lg text-center p-5 transition transform hover:-translate-y-2 hover:shadow-2xl">
                <img src="../uploads/<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="w-full object-cover rounded-lg mb-3">
                <h3 class="text-purple-700 font-bold text-xl mb-1"><?= htmlspecialchars($product['name']) ?></h3>
                <p class="font-semibold mb-3">₱<?= number_format($product['price'], 2) ?></p>
                <input type="number" id="<?= strtolower($product['name']) ?>-qty" placeholder="Quantity" min="0" class="w-4/5 p-2 border border-gray-300 rounded-lg mb-3 focus:outline-none">
                <button onclick="addToCart('<?= addslashes($product['name']) ?>', <?= $product['price'] ?>, '<?= strtolower($product['name']) ?>-qty')" class="bg-purple-700 text-white px-4 py-2 rounded-lg hover:bg-purple-800 transition">Add to Cart</button>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="col-span-full text-center text-red-600 bg-white">No products available yet.</p>
        <?php endif; ?>
        </div>

      <!-- The cart -->
      <div id="cart" class="mt-10 bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-2xl font-bold text-purple-700 mb-4 font-[Poppins]">Your Cart</h3>
        <ul id="cart-items" class="divide-y divide-gray-200 mb-3"></ul>
        <p class="mb-4">Total: <strong><span id="total">0</span> PHP</strong></p>
        <input type="number" id="cash" placeholder="Enter cash (PHP)" min="0" class="w-full p-2 border border-gray-300 rounded-lg mb-3 focus:outline-none">
        <button onclick="submitOrder()" class="bg-purple-700 text-white px-6 py-2 rounded-lg hover:bg-purple-800 transition w-full">Submit Order</button>
      </div>
    </section>

    <!-- The modal -->
    <div id="receiptModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center z-[1000]">
  <div class="bg-white p-10 rounded-2xl max-w-sm w-full text-center shadow-2xl space-y-6 animate-[popUp_0.3s_ease]">
    <h2 class="text-3xl font-bold text-purple-700 font-[Poppins]">Receipt</h2>
    
    <div id="receiptDetails" class="text-gray-700 text-left whitespace-pre-line leading-relaxed px-4"></div>
    
    <button class="close-btn bg-red-700 text-white px-6 py-3 rounded-lg hover:bg-red-800 transition" onClick="closeModal()">
      Close
    </button>
  </div>
</div>

    <!-- Manage menu section -->
    <section id="manage-menu" class="hidden py-10 px-6 max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-purple-700 mb-8 font-[Poppins]">Manage Da Products</h2>

        <!-- Add Products -->
         
        <form action="backend/add_product.php" method="POST" enctype="multipart/form-data"
                class="bg-white p-6 rounded-xl shadow-md mb-10">
            <h3 class="text-2xl font-semibold mb-4 text-center font-[Poppins]">Add New Product</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <input type="text" name="name" placeholder="Product Name" required
                    class="border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-pink-500 text-center">
            <input type="number" name="price" placeholder="Price (₱)" step="0.01" required
                    class="border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-pink-500 text-center">
            <input type="file" name="image" accept="image/*" required
                    class="col-span-full border border-gray-300 rounded-lg p-2 bg-white w-full text-center 
                    file:bg-pink-500 file:text-white file:border-none file:rounded-md file:px-4 file:py-2
                    file:hover:bg-pink-600 file:transition file:mx-auto block">
            </div>

            <button type="submit"
                    class="mt-4 bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-800 transition mx-auto block">
            Add Product
            </button>
        </form>

        <!-- Product List -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="bg-white rounded-xl shadow-lg p-5 text-center transition transform hover:-translate-y-2 hover:shadow-2xl">
                    <img src="../uploads/<?= htmlspecialchars($product['image_path']) ?>" 
                        alt="<?= htmlspecialchars($product['name']) ?>" 
                        class="w-full object-cover rounded-lg mb-3">
                    <h3 class="text-red-700 font-bold text-xl mb-1"><?= htmlspecialchars($product['name']) ?></h3>
                    <p class="font-semibold mb-2">₱<?= number_format($product['price'], 2) ?></p>
                    <p class="text-sm text-gray-600 mb-2">
                        Added by: <?= htmlspecialchars($product['added_by_name']) ?>
                    </p>
                    <p class="text-xs text-gray-500 mb-3">
                        Added on: <?= htmlspecialchars($product['date_added']) ?>
                    </p>

                    <form action="backend/delete_product.php" method="POST">
                        <input type="hidden" name="id" value="<?= $product['product_id'] ?>">
                        <button type="submit"
                                class="bg-red-600 text-white px-4 py-1 rounded-lg hover:bg-red-700 transition">
                        Delete
                        </button>
                    </form>
                    </div>
                <?php endforeach; ?>
                <?php else: ?>
                <p class="col-span-full text-center text-gray-600">No products added yet.</p>
                <?php endif; ?>
            </div>

</section>

    <!--View Orders -->
    <section id="view-orders" class="hidden py-10 px-6 max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-center text-purple-700 mb-6 font-[Poppins]">Order History</h2>

        <div class="overflow-x-auto">
            <table class="w-full bg-white shadow-lg rounded-lg overflow-hidden">
            <thead class="bg-purple-600 text-white bg-gray-200">
                <tr>
                <th class="py-2 px-4">Order ID</th>
                <th class="py-2 px-4">Items</th>
                <th class="py-2 px-4">Total (₱)</th>
                <th class="py-2 px-4">Cashier</th>
                <th class="py-2 px-4">Date</th>
                </tr>
            </thead>
            <tbody id="orders-table" class="divide-y divide-gray-300"></tbody>
            </table>
        </div>

    </section>
    
    <!--View Reports -->
    <section id="view-reports" class="hidden py-10 px-6 max-w-6xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-purple-700 mb-6 font-[Poppins]">Reports</h2>

        <div class="flex justify-center mb-6 space-x-4">
            <div>
                <label for="date_start" class="font-semibold">Start Date:</label>
                <input type="date" id="date_start" class="border p-2 rounded-lg">
            </div>
            <div>
                <label for="date_end" class="font-semibold">End Date:</label>
                <input type="date" id="date_end" class="border p-2 rounded-lg">
            </div>
                <button onclick="loadReports()" class="bg-purple-700 text-white px-4 py-2 rounded-lg hover:bg-purple-800 transition">Filter</button>
                <button onclick="printPDF()" class="bg-green-700 text-white px-4 py-2 rounded-lg hover:bg-green-800 transition">Print PDF</button>
        </div>

  <div class="overflow-x-auto">
            <table class="w-full bg-white shadow-lg rounded-lg overflow-hidden" id="reports-table">
            <thead class="bg-purple-600 text-white">
                <tr>
                <th class="py-2 px-4">Order ID</th>
                <th class="py-2 px-4">Items</th>
                <th class="py-2 px-4">Total (₱)</th>
                <th class="py-2 px-4">Cashier</th>
                <th class="py-2 px-4">Date</th>
                </tr>
            </thead>
            <tbody id="reports-body" class="divide-y divide-gray-300"></tbody>
            <tfoot>
                <tr class="bg-gray-200 font-bold">
                <td colspan="2" class="py-2 px-4 text-right">Total:</td>
                <td id="reports-total" class="py-2 px-4">₱0.00</td>
                <td colspan="2"></td>
                </tr>
            </tfoot>
            </table>
        </div>
    </section>

            <!--Manage Admin -->
            <section id="manage-admins" class="hidden py-10 px-6 max-w-6xl mx-auto">
                <h2 class="text-3xl font-bold text-center text-purple-700 mb-6 font-[Poppins]">Manage Admin Accounts</h2>

                <!-- Create Admin Form -->
                <form id="create-admin-form" class="bg-white p-6 rounded-xl shadow-md mb-10">
                    <h3 class="text-2xl font-semibold mb-4 font-[Poppins] text-purple-500">Create Admin</h3>
                    <input type="text" name="username" placeholder="Admin Username" required class="border p-2 rounded-lg mb-2 w-full">
                    <input type="email" name="email" placeholder="Admin Email" required class="border p-2 rounded-lg mb-2 w-full">
                    <input type="password" name="password" placeholder="Password" required class="border p-2 rounded-lg mb-2 w-full">
                    <button type="submit" class="bg-purple-700 text-white px-6 py-2 rounded-lg hover:bg-purple-800 transition">Create Admin</button>
                </form>

                <!-- Admin List -->
            <div id="admin-list" class="grid gap-4"></div>

    </section>

    <!-- START OF JS HELL -->
    <script>
      let cart = [];
      let total = 0;

    // the one that handles navbar
      function showSection(id) {
        document.querySelectorAll("section").forEach((s) => s.classList.add("hidden"));
        document.getElementById(id).classList.remove("hidden");
      }

      //order section
      function addToCart(name, price, qtyId) {
        const qty = parseInt(document.getElementById(qtyId).value);
        if (!qty || qty <= 0) {
            alert("Enter valid quantity!");
            return;
        }

        const existing = cart.find(item => item.name === name);
        if (existing) {
            existing.quantity += qty;
        } else {
            cart.push({ name, price, quantity: qty });
        }
        renderCart();
        }

        function renderCart() {
        const cartList = document.getElementById("cart-items");
        const totalElement = document.getElementById("total");
        cartList.innerHTML = "";
        let total = 0;

        cart.forEach(item => {
            const subtotal = item.price * item.quantity;
            total += subtotal;
            cartList.innerHTML += `
            <li class="flex justify-between py-2">
                <span>${item.name} x${item.quantity}</span>
                <span>₱${subtotal}</span>
            </li>`;
        });

        totalElement.textContent = total.toFixed(2);
        }

        function submitOrder() {
        if (cart.length === 0) {
            alert("Your cart is empty!");
            return;
        }

        const cash = parseFloat(document.getElementById("cash").value);
            let total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

            if (!cash || cash < total) {
                alert("Insufficient cash!");
                return;
            }

    const change = cash - total;
    const cartData = JSON.stringify(cart);

    fetch("backend/submit_order.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "cart=" + encodeURIComponent(cartData)
        })
        .then(response => response.text())
        .then(data => {
            // Create receipt text
            let receiptText = "";
            cart.forEach(item => {
                receiptText += `${item.name} x${item.quantity} - ₱${(item.price * item.quantity).toFixed(2)}\n`;
            });

            receiptText += `\nTotal: ₱${total.toFixed(2)}`;
            receiptText += `\nCash: ₱${cash.toFixed(2)}`;
            receiptText += `\nChange: ₱${change.toFixed(2)}`;

            // Insert into modal
            document.getElementById("receiptDetails").textContent = receiptText;

            // Show modal
            document.getElementById("receiptModal").classList.remove("hidden");

            // Clear cart
            cart = [];
            renderCart();
            document.getElementById("cash").value = "";
        })
        .catch(err => alert("Error submitting order."));
            }
            function closeModal() {
                document.getElementById("receiptModal").classList.add("hidden");
            }

        //view orders
        function loadOrders() {
                fetch("backend/get_orders.php")
                    .then(response => response.json())
                    .then(data => {
                    let html = "";
                    data.forEach(order => {
                        html += `
                        <tr class="text-center hover:bg-gray-100">
                            <td class="py-2 px-4">${order.order_id}</td>
                            <td class="py-2 px-4">${order.items}</td>
                            <td class="py-2 px-4">₱${parseFloat(order.total_amount).toFixed(2)}</td>
                            <td class="py-2 px-4">${order.cashier}</td>
                            <td class="py-2 px-4">${order.date_added}</td>
                        </tr>
                        `;
                    });
                    document.getElementById("orders-table").innerHTML = html;
                    });
                }

// Listener
document.getElementById("view-orders-btn").addEventListener("click", loadOrders);

        // REPORT SECTION
        function loadReports() {
            const start = document.getElementById("date_start").value;
            const end = document.getElementById("date_end").value;

            fetch(`backend/get_reports.php?start=${start}&end=${end}`)
                .then(res => res.json())
                .then(data => {
                    let html = "";
                    let totalSum = 0;

                    if (data.length === 0) {
                        // Show message when no orders are found
                        html = `<tr><td colspan="5" class="text-center py-4 text-gray-600">No orders found for the selected date range.</td></tr>`;
                    } else {
                        data.forEach(order => {
                            html += `
                            <tr class="text-center hover:bg-gray-100">
                                <td class="py-2 px-4">${order.order_id}</td>
                                <td class="py-2 px-4">${order.items}</td>
                                <td class="py-2 px-4">₱${parseFloat(order.total_amount).toFixed(2)}</td>
                                <td class="py-2 px-4">${order.cashier}</td>
                                <td class="py-2 px-4">${order.date_added}</td>
                            </tr>`;
                            totalSum += parseFloat(order.total_amount);
                        });
                    }

                    document.getElementById("reports-body").innerHTML = html;
                    document.getElementById("reports-total").textContent = `₱${totalSum.toFixed(2)}`;
                })
                .catch(err => console.error(err));
        }

                //PDF JS
                    function printPDF() {
                        const table = document.getElementById("reports-table").outerHTML;
                        const newWin = window.open("");
                            newWin.document.write(`
                                <html>
                                <head>
                                    <title>The Downloaded PDF</title>
                                    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
                                <style>
                                    @media print {
                                    .bg-pink-400 { background-color: #f9a8d4 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                                    .text-white { color: #ffffff !important; }
                                    }
                            </style>
                                    </head>
                                <body class="font-[Sour Gummy] bg-gradient-to-br from-pink-50 to-pink-400 text-gray-800 bg-fixed">
                                    ${table}
                                </body>
                                </html>
                            `);
                            newWin.print();
                }
        // Listener
        document.getElementById("view-reports-btn").addEventListener("click", loadReports);

        // MANAGE Admins (reminder to remove for cashier)
            function loadAdmins() {
                fetch("backend/get_admins.php")
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById("admin-list");
                    container.innerHTML = "";

                    data.forEach(admin => {
                        let actionButtons = "";

                if (admin.role !== 'superadmin') {
                    if (admin.account_status === 'active') {
                        // Show only the Suspend button
                        actionButtons = `
                            <button onclick="suspendAdmin(${admin.user_id})"
                                    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                Suspend
                            </button>`;
                    } else if (admin.account_status === 'suspended') {
                        // Show only the Reactivate button
                        actionButtons = `
                            <button onclick="reactivateAdmin(${admin.user_id})"
                                    class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                Reactivate
                            </button>`;
                    }
                }

                container.innerHTML += `
                    <div class="p-4 bg-white font-bold rounded shadow flex justify-between items-center">
                        <span>${admin.username} 
                            <span class="text-sm text-gray-600 italic">(${admin.account_status})</span>
                        </span>
                        <div>${actionButtons}</div>
                    </div>`;
            });
        });
}

            // creation
            document.getElementById("create-admin-form").addEventListener("submit", function(e){
                e.preventDefault();
                const formData = new FormData(this);
                fetch("backend/create_admin.php", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    loadAdmins();
                });
            });

            // Suspend them
            function suspendAdmin(userId){
                fetch("backend/suspend_admin.php", {
                    method: "POST",
                    headers: {"Content-Type": "application/x-www-form-urlencoded"},
                    body: "user_id=" + userId
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    loadAdmins();
                });
            }
            function reactivateAdmin(userId){
                fetch("backend/reactivate_admin.php", {
                    method: "POST",
                    headers: {"Content-Type": "application/x-www-form-urlencoded"},
                    body: "user_id=" + userId
                })
                .then(res => res.json())
                .then(data => {
                    alert(data.message);
                    loadAdmins();
                });
            }

            // Listener
            document.getElementById("view-admin-btn").addEventListener("click", loadAdmins);

    </script>
  </body>
</html>
