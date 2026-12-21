
@extends('layouts.app')

@section('content')

<section class="hero">
    <h1>Discover Our Products</h1>
    <p>Find your favorite products at the best prices.</p>
</section>

<div class="container" id="products">

    <div class="section-heading">
        <div>
            <h2>Featured Products</h2>
            <p>Explore our latest collection.</p>
        </div>

        <button onclick="toggleForm()">
            + Add Product
        </button>
    </div>

    <!-- Add Product Form -->
    <div class="form-box" id="productForm">

        <h2>Add New Product</h2>

        <p class="message" id="message"></p>

        <form id="addForm">

            <label>Product Name</label>
            <input type="text" id="name" required>

            <label>Category</label>
            <input type="text" id="category" required>

            <label>Price ($)</label>
            <input type="number" id="price"
                   min="0" step="0.01" required>

            <label>Image URL</label>
            <input type="url" id="image"
                   placeholder="https://example.com/image.jpg">

            <label>Description</label>
            <textarea id="description" rows="3"></textarea>

            <div class="form-actions">
                <button type="submit" id="saveBtn">
                    Save Product
                </button>

                <button type="button"
                        class="cancel-btn"
                        onclick="toggleForm()">
                    Cancel
                </button>
            </div>

        </form>
    </div>

    <!-- Products from PostgreSQL -->
    <div class="product-grid" id="productList">
        <p>Loading products...</p>
    </div>

</div>

<script>

    const API = '/api/products';

    // Show and hide form
    function toggleForm() {
        const form = document.getElementById('productForm');

        form.style.display =
            form.style.display === 'block' ? 'none' : 'block';
    }

    // Load products from database
    async function loadProducts() {

        const productList = document.getElementById('productList');

        try {

            const response = await fetch(API, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load products');
            }

            const products = await response.json();

            productList.innerHTML = '';

            if (products.length === 0) {
                productList.innerHTML =
                    '<p>No products available. Add your first product!</p>';
                return;
            }

            products.forEach(product => {

                const card = document.createElement('div');
                card.className = 'product-card';

                const image = document.createElement('img');
                image.src = product.image ||
                    'https://placehold.co/400x300?text=Product';
                image.alt = product.name;

                image.onerror = function () {
                    this.onerror = null;
                    this.src =
                        'https://placehold.co/400x300?text=Product';
                };

                const info = document.createElement('div');
                info.className = 'product-info';

                const name = document.createElement('h3');
                name.textContent = product.name;

                const category = document.createElement('span');
                category.className = 'category';
                category.textContent = product.category;

                const price = document.createElement('p');
                price.className = 'price';
                price.textContent =
                    '$' + Number(product.price).toFixed(2);

                const description = document.createElement('p');
                description.className = 'description';
                description.textContent =
                    product.description || 'No description available.';

                info.append(name, category, price, description);

                card.append(image, info);

                productList.appendChild(card);

            });

        } catch (error) {

            productList.textContent = error.message;

        }
    }

    // Submit product to Laravel API
    document.getElementById('addForm')
        .addEventListener('submit', async function(event) {

            event.preventDefault();

            const saveBtn = document.getElementById('saveBtn');
            const message = document.getElementById('message');

            saveBtn.disabled = true;
            saveBtn.textContent = 'Saving...';
            message.textContent = '';

            const product = {
                name: document.getElementById('name').value.trim(),
                category: document.getElementById('category').value.trim(),
                price: document.getElementById('price').value,
                image: document.getElementById('image').value.trim() || null,
                description: document.getElementById('description').value.trim() || null
            };

            try {

                const response = await fetch(API, {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },

                    body: JSON.stringify(product)
                });

                const result = await response.json();

                if (!response.ok) {

                    if (result.errors) {
                        message.textContent =
                            Object.values(result.errors).flat().join(' | ');
                    } else {
                        message.textContent =
                            result.message || 'Unable to save product.';
                    }

                    return;
                }

                alert('Product saved successfully!');

                document.getElementById('addForm').reset();

                document.getElementById('productForm').style.display = 'none';

                await loadProducts();

            } catch (error) {

                message.textContent = 'Connection error: ' + error.message;

            } finally {

                saveBtn.disabled = false;
                saveBtn.textContent = 'Save Product';

            }

        });

    // Load data when page opens
    loadProducts();

</script>

@endsection
