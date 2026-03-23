<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <title>PHP App</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
    <h2 class="bg-dark text-white p-2">PHP App</h2>
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Add</button>

    <table class="table border">
        <thead>
            <tr>
                <th>#</th><th>Name</th><th>Age</th><th>Email</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM users");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['email']}</td>
                    <td>
                        <button class='btn btn-primary btn-sm' onclick='openEditModal({$row['id']})'>Edit</button>
                        <a href='delete.php?id={$row['id']}' class='btn btn-primary btn-sm' onclick='return confirm(\"Delete Record?\")'>Delete</a> 
                    </td>
                </tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="add.php" method="POST" class="modal-content">
                <div class="modal-header"><h5>Add New User</h5></div>
                <div class="modal-body">
                    <label>First Name</label>
                    <input type="text" name="name" class="form-control mb-2" required>
                    <label>Age</label>
                    <input type="number" name="age" class="form-control mb-2" required>
                    <label>Email</label>
                    <input type="email" name="email" class="form-control mb-2" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="save" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="save_edit.php" method="POST" class="modal-content">
                <div class="modal-header"><h5>Edit User</h5></div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="edit_id">
                    <label>First Name</label>
                    <input type="text" name="name" id="edit_name" class="form-control mb-2" required>
                    <label>Age</label>
                    <input type="number" name="age" id="edit_age" class="form-control mb-2" required>
                    <label>Email</label>
                    <input type="email" name="email" id="edit_email" class="form-control mb-2" required>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="save_edit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function openEditModal(id) {
            // Gọi file edit.php để lấy dữ liệu JSON
            fetch('edit.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    // Điền dữ liệu vào các input của Modal Edit
                    document.getElementById('edit_id').value = data.id;
                    document.getElementById('edit_name').value = data.name;
                    document.getElementById('edit_age').value = data.age;
                    document.getElementById('edit_email').value = data.email;
                    
                    // Mở Modal Edit
                    var myModal = new bootstrap.Modal(document.getElementById('editModal'));
                    myModal.show();
                })
                .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>