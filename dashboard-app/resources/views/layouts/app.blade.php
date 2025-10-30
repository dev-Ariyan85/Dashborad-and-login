<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex h-screen">
  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-md flex flex-col">
    <div class="p-6 text-2xl font-bold border-b">Admin Panel</div>
    <nav class="mt-6 flex-1 space-y-1">
      <button onclick="showSection('dashboard')" class="w-full text-left px-6 py-3 hover:bg-gray-100 rounded">Dashboard</button>
      <button onclick="showSection('users')" class="w-full text-left px-6 py-3 hover:bg-gray-100 rounded">Users</button>
      <button onclick="showSection('products')" class="w-full text-left px-6 py-3 hover:bg-gray-100 rounded">Products</button>
      <button onclick="showSection('analytics')" class="w-full text-left px-6 py-3 hover:bg-gray-100 rounded">Analytics</button>
      <button onclick="showSection('settings')" class="w-full text-left px-6 py-3 hover:bg-gray-100 rounded">Settings</button>
    <button onclick="logout()" class="w-full text-left px-6 py-3 hover:bg-gray-100 rounded mt-auto text-red-500 font-semibold">Logout</button>
<script>
  function logout() {
    // Redirect to the sign-in page
    window.location.href = '/signin'; // Adjust the URL as needed
  }
</script>

   
    </nav>
  </aside>

  <!-- Main content -->
  <main class="flex-1 p-6 overflow-auto">
    <!-- Dashboard -->
    <section id="dashboard" class="content-section bg-white p-6 rounded shadow">
      <h1 class="text-3xl font-bold mb-4">Dashboard</h1>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 bg-blue-100 rounded shadow">
          <h2 class="font-semibold">Total Users</h2>
          <p class="text-2xl font-bold">150</p>
        </div>
        <div class="p-4 bg-green-100 rounded shadow">
          <h2 class="font-semibold">Total Products</h2>
          <p class="text-2xl font-bold">75</p>
        </div>
        <div class="p-4 bg-yellow-100 rounded shadow">
          <h2 class="font-semibold">Revenue</h2>
          <p class="text-2xl font-bold">$12,300</p>
        </div>
      </div>
    </section>

   <!-- Users Section -->
<section id="users" class="content-section hidden bg-white p-6 rounded shadow">
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Users</h1>
    <label for="user-modal" class="bg-blue-500 text-white px-4 py-2 rounded cursor-pointer hover:bg-blue-600">Add User</label>
  </div>
  <table id="usersTable" class="w-full table-auto border-collapse border border-gray-200 mb-4">
    <thead class="bg-gray-200">
      <tr>
        <th class="border px-4 py-2">ID</th>
        <th class="border px-4 py-2">Name</th>
        <th class="border px-4 py-2">Email</th>
        <th class="border px-4 py-2">Phone</th>
        <th class="border px-4 py-2">Action</th>
      </tr>
    </thead>
    <tbody id="usersTbody">
      <tr class="border-t">
        <td class="border px-4 py-2">1</td>
        <td class="border px-4 py-2">John Doe</td>
        <td class="border px-4 py-2">john@example.com</td>
        <td class="border px-4 py-2">123-456-7890</td>
        <td class="border px-4 py-2 text-center">
          <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 delete-btn">Delete</button>
        </td>
      </tr>
    </tbody>
  </table>
</section>

<!-- Add User Modal -->
<input type="checkbox" id="user-modal" class="modal-toggle hidden" />
<div class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
  <div class="bg-white p-6 rounded shadow w-1/3 relative">
    <label for="user-modal" class="absolute top-2 right-2 cursor-pointer text-gray-500 hover:text-gray-800 text-xl">&times;</label>
    <h2 class="text-xl font-bold mb-4">Add User</h2>
    <form id="addUserForm">
      <input type="text" id="userName" placeholder="Name" class="w-full mb-2 p-2 border rounded" required/>
      <input type="email" id="userEmail" placeholder="Email" class="w-full mb-2 p-2 border rounded" required/>
      <input type="text" id="userPhone" placeholder="Phone" class="w-full mb-2 p-2 border rounded"/>
      <div class="flex justify-end">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  const addUserForm = document.getElementById('addUserForm');
  const usersTbody = document.getElementById('usersTbody');
  let userIdCounter = usersTbody.children.length + 1;

  function addDeleteEvent(button) {
    button.addEventListener('click', function(){
      this.closest('tr').remove();
    });
  }

  // Add delete event to existing rows
  document.querySelectorAll('.delete-btn').forEach(addDeleteEvent);

  addUserForm.addEventListener('submit', function(e){
    e.preventDefault();

    const name = document.getElementById('userName').value;
    const email = document.getElementById('userEmail').value;
    const phone = document.getElementById('userPhone').value;

    const tr = document.createElement('tr');
    tr.classList.add('border-t');
    tr.innerHTML = `
      <td class="border px-4 py-2">${userIdCounter}</td>
      <td class="border px-4 py-2">${name}</td>
      <td class="border px-4 py-2">${email}</td>
      <td class="border px-4 py-2">${phone}</td>
      <td class="border px-4 py-2 text-center">
        <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 delete-btn">Delete</button>
      </td>
    `;
    usersTbody.appendChild(tr);

    // Add delete event to the new button
    addDeleteEvent(tr.querySelector('.delete-btn'));

    userIdCounter++;
    addUserForm.reset();
    document.getElementById('user-modal').checked = false;
  });
</script>



    <!-- Products Section -->
<section id="products" class="content-section hidden bg-white p-6 rounded shadow">
  <div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Products</h1>
    <label for="product-modal" class="bg-green-500 text-white px-4 py-2 rounded cursor-pointer hover:bg-green-600">Add Product</label>
  </div>
  <table id="productsTable" class="w-full table-auto border-collapse border border-gray-200 mb-4">
    <thead class="bg-gray-200">
      <tr>
        <th class="border px-4 py-2">ID</th>
        <th class="border px-4 py-2">Product Name</th>
        <th class="border px-4 py-2">Price</th>
        <th class="border px-4 py-2">Action</th>
      </tr>
    </thead>
    <tbody id="productsTbody">
      <tr class="border-t">
        <td class="border px-4 py-2">1</td>
        <td class="border px-4 py-2">Laptop</td>
        <td class="border px-4 py-2">$1200</td>
        <td class="border px-4 py-2">
          <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600" onclick="deleteProduct(this)">Delete</button>
        </td>
      </tr>
    </tbody>
  </table>
</section>

<!-- Add Product Modal -->
<input type="checkbox" id="product-modal" class="modal-toggle hidden" />
<div class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
  <div class="bg-white p-6 rounded shadow w-1/3 relative">
    <label for="product-modal" class="absolute top-2 right-2 cursor-pointer text-gray-500 hover:text-gray-800 text-xl">&times;</label>
    <h2 class="text-xl font-bold mb-4">Add Product</h2>
    <form id="addProductForm">
      <input type="text" id="productName" placeholder="Product Name" class="w-full mb-2 p-2 border rounded" required/>
      <input type="number" id="productPrice" placeholder="Price" class="w-full mb-2 p-2 border rounded" required/>
      <div class="flex justify-end">
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Save</button>
      </div>
    </form>
  </div>
</div>

<script>
  const addProductForm = document.getElementById('addProductForm');
  const productsTbody = document.getElementById('productsTbody');
  let productIdCounter = productsTbody.children.length + 1;

  addProductForm.addEventListener('submit', function(e){
    e.preventDefault();

    const name = document.getElementById('productName').value;
    const price = document.getElementById('productPrice').value;

    const tr = document.createElement('tr');
    tr.classList.add('border-t');
    tr.innerHTML = `
      <td class="border px-4 py-2">${productIdCounter}</td>
      <td class="border px-4 py-2">${name}</td>
      <td class="border px-4 py-2">$${price}</td>
      <td class="border px-4 py-2">
        <button class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600" onclick="deleteProduct(this)">Delete</button>
      </td>
    `;
    productsTbody.appendChild(tr);

    productIdCounter++;

    addProductForm.reset();
    document.getElementById('product-modal').checked = false;
  });

  // Delete product row
  function deleteProduct(button){
    button.closest('tr').remove();
  }
</script>


    
    <!-- Analytics -->
<section id="analytics" class="content-section hidden bg-white p-6 rounded shadow">
  <h1 class="text-2xl font-bold mb-4">Analytics</h1>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- Bar Chart -->
    <div class="p-4 bg-purple-100 rounded shadow">
      <h2 class="font-semibold mb-2">Users Growth</h2>
      <canvas id="barChart"></canvas>
    </div>
    <!-- Line Chart -->
    <div class="p-4 bg-purple-200 rounded shadow">
      <h2 class="font-semibold mb-2">Revenue Trend</h2>
      <canvas id="lineChart"></canvas>
    </div>
  </div>
</section>

<!-- Add Chart.js at the end of body -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  // Bar Chart (Users Growth)
  const barCtx = document.getElementById('barChart').getContext('2d');
  const barChart = new Chart(barCtx, {
      type: 'bar',
      data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{
              label: 'New Users',
              data: [50, 75, 60, 90, 120, 150],
              backgroundColor: '#7C3AED'
          }]
      },
      options: {
          responsive: true,
          plugins: {
              legend: { display: false }
          }
      }
  });

  // Line Chart (Revenue Trend)
  const lineCtx = document.getElementById('lineChart').getContext('2d');
  const lineChart = new Chart(lineCtx, {
      type: 'line',
      data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
          datasets: [{
              label: 'Revenue ($)',
              data: [1000, 1500, 1200, 2000, 2500, 3000],
              borderColor: '#6D28D9',
              backgroundColor: 'rgba(109, 40, 217, 0.2)',
              fill: true,
              tension: 0.4
          }]
      },
      options: {
          responsive: true,
          plugins: {
              legend: { display: false }
          }
      }
  });
</script>


    <!-- Settings -->
    <section id="settings" class="content-section hidden bg-white p-6 rounded shadow">
      <h1 class="text-2xl font-bold mb-4">Settings</h1>
      <form class="space-y-4">
        <div>
          <label class="block font-semibold mb-1">Site Title</label>
          <input type="text" class="w-full p-2 border rounded" placeholder="Admin Panel"/>
        </div>
        <div>
          <label class="block font-semibold mb-1">Admin Email</label>
          <input type="email" class="w-full p-2 border rounded" placeholder="


  </main>
</div>

<!-- User Modal -->
<input type="checkbox" id="user-modal" class="modal-toggle hidden" />
<div class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
  <div class="bg-white p-6 rounded shadow w-1/3 relative">
    <label for="user-modal" class="absolute top-2 right-2 cursor-pointer text-gray-500 hover:text-gray-800 text-xl">&times;</label>
    <h2 class="text-xl font-bold mb-4">Add User</h2>
    <form>
      <input type="text" placeholder="Name" class="w-full mb-2 p-2 border rounded"/>
      <input type="email" placeholder="Email" class="w-full mb-2 p-2 border rounded"/>
      <div class="flex justify-end">
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Product Modal -->
<input type="checkbox" id="product-modal" class="modal-toggle hidden" />
<div class="modal fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
  <div class="bg-white p-6 rounded shadow w-1/3 relative">
    <label for="product-modal" class="absolute top-2 right-2 cursor-pointer text-gray-500 hover:text-gray-800 text-xl">&times;</label>
    <h2 class="text-xl font-bold mb-4">Add Product</h2>
    <form>
      <input type="text" placeholder="Product Name" class="w-full mb-2 p-2 border rounded"/>
      <input type="number" placeholder="Price" class="w-full mb-2 p-2 border rounded"/>
      <div class="flex justify-end">
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Save</button>
      </div>
    </form>
  </div>
</div>

<style>
  input:checked + .modal {
    display: flex;
  }
</style>

<script>
function showSection(sectionId) {
  const sections = document.querySelectorAll('.content-section');
  sections.forEach(section => {
    section.classList.add('hidden');
  });
  document.getElementById(sectionId).classList.remove('hidden');
}
</script>

</body>
</html>
