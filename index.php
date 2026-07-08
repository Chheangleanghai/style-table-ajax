<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="./js/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <div class="wrap">
        <div class="topbar">
            <h2>Product CRUD with Image</h2>
            <button class="btn btn-primary" id="btnAddProduct">Add Product</button>
        </div>

        <div id="serverMessage" class="message"></div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="productTable">
                    <tr class="empty-row">
                        <td colspan="6">Loading...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal-overlay" id="productModalOverlay">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="formTitle">Add Product</h3>
                <button type="button" class="modal-close" id="btnCloseProductModal">&times;</button>
            </div>

            <form id="productForm">
                <input type="hidden" id="productId">

                <div class="field">
                    <label for="name">Product name</label>
                    <input type="text" id="name" placeholder="Product name">
                </div>

                <div class="field">
                    <label for="price">Price</label>
                    <input type="number" id="price" step="0.01" placeholder="0.00">
                </div>

                <div class="field">
                    <label for="stock">Stock</label>
                    <input type="number" id="stock" step="1" min="0" placeholder="0">
                </div>

                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" placeholder="Product description"></textarea>
                </div>

                <div class="field">
                    <label for="image">Image</label>
                    <input type="file" id="image" accept="image/*">
                    <img id="imagePreview" class="preview" alt="preview">
                </div>

                <span class="error" id="formError"></span>

                <div class="modal-actions">
                    <button type="submit" class="btn btn-primary" id="submitBtn">Save</button>
                    <button type="button" class="btn btn-secondary" id="btnCancel">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</body>
<script>
    $(function() {

        loadProducts();

        function loadProducts() {
            $.ajax({
                url: 'api/get-products.php',
                method: 'GET',
                dataType: 'json',
                success: function(res) {
                    const rows = (res.data || []).map(p => `
                        <tr>
                            <td><img src="uploads/${p.image}" class="thumb"></td>
                            <td>${p.name}</td>
                            <td>${p.price}</td>
                            <td>${p.stock}</td>
                            <td>${p.description}</td>
                            <td>
                                <button class="btn btn-edit btn-sm" onclick="editProduct(${p.id})">Edit</button>
                                <button class="btn btn-delete btn-sm" onclick="deleteProduct(${p.id})">Delete</button>
                            </td>
                        </tr>
                    `).join('');

                    $('#productTable').html(
                        rows || '<tr class="empty-row"><td colspan="6">No products found</td></tr>'
                    );
                },
                error: function(xhr) {
                    alert("Failed to load products.");
                    console.error(xhr.responseText);
                }
            });
        }

        function openModal(title) {
            $('#formTitle').text(title);
            $('#formError').text('');
            $('#productModalOverlay').addClass('active');
        }

        $('#btnAddProduct').click(() => {
            $('#productForm')[0].reset();
            $('#productId').val('');
            $('#imagePreview').removeClass('show');
            openModal('Add Product');
        });

        $('#btnCloseProductModal, #btnCancel').click(() => $('#productModalOverlay').removeClass('active'));
        $('#productModalOverlay').click(e => {
            if (e.target.id === 'productModalOverlay') $('#productModalOverlay').removeClass('active');
        });

        $('#image').change(function() {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => $('#imagePreview').attr('src', e.target.result).addClass('show');
            reader.readAsDataURL(file);
        })
        
        function showMessage(text, type) {
            $('#serverMessage').text(text).removeClass('success error').addClass(`show ${type}`);
            setTimeout(() => $('#serverMessage').removeClass('show'), 3000);
        }


    });
</script>


</html>