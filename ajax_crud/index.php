<!DOCTYPE html>
<html>
<head>
    <title>CRUD PRO</title>

    <style>
.pagination .active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
    color: #fff;
}

.pagination .page-link {
    cursor: pointer;
}
</style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4"> AJAX CRUD (Bootstrap + Modals)</h2>

    <!-- ADD BUTTON -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
        Add User
    </button>

    <!-- SEARCH -->
    <input type="text" id="search" class="form-control mb-3" placeholder="Search...">

    <!-- TABLE -->
    <div id="table-data"></div>

</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5>Add User</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="text" id="name" class="form-control mb-2" placeholder="Name">
<input type="text" id="email" class="form-control mb-2" placeholder="Email">
<input type="text" id="phone" class="form-control mb-2" placeholder="Phone">
<input type="text" id="position" class="form-control mb-2" placeholder="Position">
</div>

<div class="modal-footer">
<button class="btn btn-success" id="saveUser">Save</button>
</div>

</div>
</div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h5>Edit User</h5>
<button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" id="edit_id">
<input type="text" id="edit_name" class="form-control mb-2">
<input type="text" id="edit_email" class="form-control mb-2">
<input type="text" id="edit_phone" class="form-control mb-2">
<input type="text" id="edit_position" class="form-control mb-2">
</div>

<div class="modal-footer">
<button class="btn btn-primary" id="updateUser">Update</button>
</div>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>

</body>
</html>