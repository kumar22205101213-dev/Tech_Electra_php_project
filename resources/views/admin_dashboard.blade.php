<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechElectra Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {background:#f4f6f9; font-family:Arial, sans-serif;}
        .sidebar {position:fixed; left:0; top:0; width:250px; height:100vh; background:#1e293b; color:white; padding:30px 20px;}
        .sidebar h4 {color:#fbbf24; text-align:center;}
        .sidebar a {color:white; display:block; padding:12px 20px; border-radius:8px; margin:8px 0; text-decoration:none;}
        .sidebar a:hover, .sidebar a.active {background:#334155;}
        .main {margin-left:270px; padding:40px;}
        .card {background:white; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.1); padding:25px;}
        .btn-add {background:#10b981; color:white; border:none; padding:10px 20px; border-radius:50px;}
        .btn-edit {background:#f59e0b;}
        .btn-delete {background:#ef4444;}
    </style>
</head>
<body>


<div class="sidebar">
    <div class="sidebar-header">
        <h4>Tech Electra</h4>
    </div>
    
    <a href="#" onclick="showSection('dashboard')" class="sidebar-link active">
        Dashboard
    </a>
    <a href="#" onclick="showSection('register-data')" class="sidebar-link">
        Register Data
    </a>
    <a href="#" onclick="showSection('checkout-data')" class="sidebar-link">
        Checkout Data
    </a>

    <hr class="sidebar-divider">

    <a href="/admin_login" class="logout-btn">
        LOGOUT
    </a>
</div>

<style>
.sidebar {
    width: 280px;
    background: #10375c;
    color: #e2e8f0;
    height: 100vh;
    padding: 20px 0;
    box-shadow: 4px 0 20px rgba(0,0,0,0.4);
    position: fixed;
    left: 0;
    top: 0;
    overflow-y: auto;
}

.sidebar-header h4 {
    text-align: center;
    font-weight: 700;
    font-size: 26px;
    color: #fbbf24;
    margin: 0 20px 40px;
    padding-bottom: 15px;
    border-bottom: 2px solid #475569;
    letter-spacing: 3px;
}

.sidebar-link {
    display: block;
    padding: 16px 30px;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
    transition: all 0.3s ease;
    margin: 6px 20px;
    border-radius: 12px;
}

.sidebar-link:hover,
.sidebar-link.active {
    background: #334155;
    color: #fbbf24;
    transform: translateX(10px);
}

.sidebar-divider {
    border-color: #475569;
    margin: 30px 25px;
}

.logout-btn {
    display: block;
    background: linear-gradient(90deg, #dc2626, #b91c1c);
    color: white;
    text-align: center;
    padding: 20px;
    margin: 20px 25px;
    border-radius: 14px;
    font-size: 19px;
    font-weight: 700;
    text-decoration: none;
    box-shadow: 0 8px 25px rgba(220, 38, 38, 0.5);
    letter-spacing: 2px;
    transition: all 0.3s;
}

.logout-btn:hover {
    background: linear-gradient(90deg, #b91c1c, #991b1b);
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(220, 38, 38, 0.6);
}
</style>


<div class="main">



    <!-- Dashboard -->

<div id="dashboard" class="section active">
    <h2 style="text-align:center ;color:red">Dashboard</h2>
    <p style="text-align:center">Welcome Admin!</p>
    
    <!-- Top row: Total Users and Total Orders -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card text-center">
                <h5>Total Users</h5>
                <h3 id="totalUsers" class="text-primary">0</h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center">
                <h5>Total Orders</h5>
                <h3 id="totalOrders" class="text-success">0</h3>
            </div>
        </div>
    </div>

    <!-- Bottom row: Current Date and Current Time (side by side) -->
    <div class="row g-4 mt-4">
        <div class="col-md-6">
            <div class="card text-center">
                <h5>Current Date</h5>
                <h3 id="currentDate" class="text-warning">--</h3>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center">
                <h5>Current Time</h5>
                <h3 id="currentTime" class="text-info">--</h3>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for live Date and Time -->
<script>
    function updateDateTime() {
        const now = new Date();

        // Format Date: e.g., Tuesday, 16 December 2025
        const dateOptions = {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        };
        const formattedDate = now.toLocaleDateString('en-US', dateOptions);

        // Format Time: short - e.g., 03:45 PM
        const timeOptions = {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        };
        const formattedTime = now.toLocaleTimeString('en-US', timeOptions);

        // Update elements
        document.getElementById('currentDate').textContent = formattedDate;
        document.getElementById('currentTime').textContent = formattedTime;
    }

    // Run immediately and every second
    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>


    <!-- Register Data -->
    <div id="register-data" class="section" style="display:none">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Registered Users</h2>
            <button class="btn btn-add" onclick="openModal()">
                Add New User
            </button>
        </div>

        <input type="text" id="searchUser" class="form-control w-50 mb-3" placeholder="Search by name, email, phone..." onkeyup="loadUsers(1)">

        <div class="card">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th><th>Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Action</th>
                    </tr>
                </thead>
                <tbody id="userTableBody"></tbody>
            </table>
            <div id="userPagination" class="p-3"></div>
        </div>
    </div>

    <!-- Checkout Data -->
    <div id="checkout-data" class="section" style="display:none">
        <h2>Checkout / Orders</h2>
        <input type="text" id="searchOrder" class="form-control w-50 mb-3" placeholder="Search orders..." onkeyup="loadOrders(1)">
        <div class="card">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th><th>Name</th><th>Phone</th><th>District</th><th>Payment</th><th>Delivery</th><th>Action</th>
                    </tr>
                </thead>
                <tbody id="orderTableBody"></tbody>
            </table>
            <div id="orderPagination" class="p-3"></div>
        </div>
    </div>

</div>

<!-- Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Add New User</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="userForm">
                <div class="modal-body">
                    <input type="hidden" id="userId">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" id="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" id="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password <small class="text-muted">(leave blank if not changing)</small></label>
                        <input type="password" id="password" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="saveUser()">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Switch sections
function showSection(id) {
    document.querySelectorAll('.section').forEach(s => s.style.display = 'none');
    document.getElementById(id).style.display = 'block';
    document.querySelectorAll('.sidebar a').forEach(a => a.classList.remove('active'));
    event.target.classList.add('active');

    if(id === 'register-data') loadUsers(1);
    if(id === 'checkout-data') loadOrders(1);
    if(id === 'dashboard') loadStats();
}

// Load Dashboard Statistics (Users & Orders)
function loadStats() {
    fetch('/admin/register-data').then(r=>r.json()).then(d=>document.getElementById('totalUsers').innerText = d.total || 0);
    fetch('/admin/order-data').then(r=>r.json()).then(d=>document.getElementById('totalOrders').innerText = d.total || 0);
}

// Load Registered Users (READ)
function loadUsers(page = 1) {
    const search = document.getElementById('searchUser').value;
    fetch(`/admin/register-data?page=${page}&search=${search}`)
        .then(r => r.json())
        .then(d => {
            let html = '';
            d.data.forEach(u => {
                html += `<tr>
                    <td>${u.id}</td>
                    <td>${u.name}</td>
                    <td>${u.username}</td>
                    <td>${u.email}</td>
                    <td>${u.phone}</td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" onclick="editUser(${u.id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="deleteUser(${u.id})">Delete</button>
                    </td>
                </tr>`;
            });
            document.getElementById('userTableBody').innerHTML = html;
            paginate(d, 'userPagination', loadUsers);
        });
}

// Load Orders (READ)
function loadOrders(page = 1) {
    const search = document.getElementById('searchOrder').value;
    fetch(`/admin/order-data?page=${page}&search=${search}`)
        .then(r => r.json())
        .then(d => {
            let html = '';
            d.data.forEach(o => {
                html += `<tr>
                    <td>${o.id}</td>
                    <td>${o.first_name} ${o.last_name || ''}</td>
                    <td>${o.phone}</td>
                    <td>${o.district}</td>
                    <td>${o.payment_method}</td>
                    <td>${o.delivery_method}</td>
                    <td>
                        <button class="btn btn-danger btn-sm" onclick="deleteOrder(${o.id})">Delete</button>
                    </td>
                </tr>`;
            });
            document.getElementById('orderTableBody').innerHTML = html;
            paginate(d, 'orderPagination', loadOrders);
        });
}

// CREATE (Add New User)
// Open Add Modal

function openModal() {
    document.getElementById('userForm').reset();
    document.getElementById('userId').value = '';
    document.getElementById('modalTitle').innerText = 'Add New User';
    new bootstrap.Modal(document.getElementById('userModal')).show();
}

// UPDATE (Edit User)
function editUser(id) {
    fetch('/admin/register-data')
        .then(r => r.json())
        .then(d => {
            const user = d.data.find(u => u.id == id);
            if(user) {
                document.getElementById('userId').value = user.id;
                document.getElementById('name').value = user.name;
                document.getElementById('username').value = user.username;
                document.getElementById('email').value = user.email;
                document.getElementById('phone').value = user.phone;
                document.getElementById('modalTitle').innerText = 'Edit User';
                new bootstrap.Modal(document.getElementById('userModal')).show();
            }
        });
}



// Store New User (CREATE)

function saveUser() {
    const id = document.getElementById('userId').value;
    const url = id ? `/admin/register-update/${id}` : '/admin/register-store';

    const data = new FormData();
    data.append('name', document.getElementById('name').value);
    data.append('username', document.getElementById('username').value);
    data.append('email', document.getElementById('email').value);
    data.append('phone', document.getElementById('phone').value);
    if(document.getElementById('password').value) {
        data.append('password', document.getElementById('password').value);
    }
    data.append('_method', id ? 'PUT' : 'POST'); 
    fetch(url, {
        method: 'POST', 
        body: data,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(r => r.json())
    .then(res => {
        if(res.success) {
            document.querySelector('#userModal .btn-close').click();
            loadUsers(1);
            Swal.fire('Success', id ? 'User updated!' : 'User added!', 'success');
        }
    });
}


// DELETE (Remove Data)
// Delete User
function deleteUser(id) {
    Swal.fire({
        title: 'Delete?', text: "Can't undo!", icon: 'warning', showCancelButton: true
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/admin/register-delete/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
            }).then(() => {
                loadUsers(1);
                Swal.fire('Deleted!', '', 'success');
            });
        }
    });
}

// Delete Order
function deleteOrder(id) {
    if(confirm('Delete this order?')) {
        fetch(`/admin/order-delete/${id}`, {method:'DELETE', headers:{'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}})
        .then(() => loadOrders(1));
    }
}

// Pagination
function paginate(data, elementId, callback) {
    let nav = `<ul class="pagination">`;
    if(data.prev_page_url) nav += `<li class="page-item"><a class="page-link" href="#" onclick="${callback.name}(${data.current_page-1})">Previous</a></li>`;
    nav += `<li class="page-item active"><a class="page-link">${data.current_page}</a></li>`;
    if(data.next_page_url) nav += `<li class="page-item"><a class="page-link" href="#" onclick="${callback.name}(${data.current_page+1})">Next</a></li>`;
    nav += `</ul>`;
    document.getElementById(elementId).innerHTML = nav;
}

// Load on start
loadStats();
</script>
</body>
</html>