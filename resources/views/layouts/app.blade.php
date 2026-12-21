
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Store</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #1e293b;
        }

        /* Navbar */
        .navbar {
            background: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px #00000010;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #2563eb;
        }

        .nav-links {
            display: flex;
            gap: 25px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #334155;
        }

        /* Hero */
        .hero {
            background: #dbeafe;
            padding: 80px 7%;
            text-align: center;
        }

        .hero h1 {
            font-size: 42px;
            margin-bottom: 15px;
        }

        .hero p {
            color: #475569;
            margin-bottom: 25px;
        }

        .hero button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 13px 28px;
            border-radius: 6px;
            cursor: pointer;
        }

        /* Products */
        .featured {
            padding: 65px 7%;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-heading h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 15px #00000010;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .product-info {
            padding: 20px;
        }

        .category {
            color: #64748b;
            font-size: 13px;
        }

        .product-info h3 {
            margin: 12px 0;
        }

        .description {
            color: #64748b;
            font-size: 14px;
            line-height: 1.5;
        }

        .price {
            color: #2563eb;
            font-size: 20px;
            margin-top: 15px;
        }

        /* Footer */
        footer {
            background: #0f172a;
            color: white;
            text-align: center;
            padding: 30px;
            margin-top: 40px;
        }

        /* Tablet */
        @media (max-width: 900px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Mobile */
        @media (max-width: 600px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                gap: 15px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .product-grid {
                grid-template-columns: 1fr;
            }
        }

/* Mobile Screen */
@media (max-width: 600px) {
    .navbar {
        flex-direction: column;
        gap: 15px;
    }

    .nav-links {
        gap: 15px;
    }

    .hero {
        padding: 50px 5%;
    }

    .hero h1 {
        font-size: 28px;
    }

    .featured {
        padding: 40px 15px;
    }

    .section-heading h2 {
        font-size: 25px;
    }

    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .product-card {
        border-radius: 10px;
    }

    .product-card img {
        height: 145px;
    }

    .product-info {
        padding: 12px;
    }

    .product-info h3 {
        font-size: 15px;
        margin: 8px 0;
    }

    .product-info .description {
        font-size: 12px;
    }

    .product-info .price {
        font-size: 17px;
        margin-top: 10px;
    }

    .category {
        font-size: 11px;
    }

    footer {
        padding: 22px 12px;
    }
}
/* Mobile Screen */
@media screen and (max-width: 600px) {
    .product-grid {
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        gap: 12px;
    }

    .product-card {
        width: 100%;
        min-width: 0;
    }

    .product-card img {
        width: 100%;
        height: 140px;
        object-fit: cover;
    }

    .product-info {
        padding: 10px;
    }

    .product-info h3 {
        font-size: 14px;
    }

    .product-info .description {
        font-size: 12px;
    }

    .product-info .price {
        font-size: 16px;
    }
}
@media screen and (max-width: 600px) {
    .product-grid {
        display: grid;
        grid-template-columns: 1fr !important;
        gap: 20px;
    }

    .product-card {
        width: 100%;
    }

    .product-card img {
        width: 100%;
        height: 220px;
        object-fit: cover;
    }
}
.product-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 25px;
}

/* Medium screen */
@media (max-width: 900px) {
    .product-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

/* Small screen */
@media (max-width: 600px) {
    .product-grid {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">MyStore.</div>

        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#products">Products</a></li>
            <li><a href="#footer">Contact</a></li>
        </ul>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <h1>Discover Amazing Products</h1>
        <p>Find the best products for your everyday life.</p>
        <button onclick="document.getElementById('products').scrollIntoView()">
            Shop Now
        </button>
    </section>

    <!-- Featured Products -->
    <section class="featured" id="products">

        <div class="section-heading">
            <h2>Featured Products</h2>
            <p>Explore our latest collection</p>
        </div>

        <div class="product-grid">

            <!-- Product 1 -->
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e"
                     alt="Headphones">

                <div class="product-info">
                    <span class="category">Electronics</span>
                    <h3>Wireless Headphones</h3>
                    <p class="description">
                        High quality wireless headphones with clear sound.
                    </p>
                    <h4 class="price">$59.99</h4>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30"
                     alt="Smart Watch">

                <div class="product-info">
                    <span class="category">Electronics</span>
                    <h3>Smart Watch</h3>
                    <p class="description">
                        A modern smartwatch for your everyday activities.
                    </p>
                    <h4 class="price">$89.99</h4>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff"
                     alt="Running Shoes">

                <div class="product-info">
                    <span class="category">Fashion</span>
                    <h3>Running Shoes</h3>
                    <p class="description">
                        Comfortable shoes for sports and daily activities.
                    </p>
                    <h4 class="price">$49.99</h4>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="product-card">
                <img src="https://images.unsplash.com/photo-1553062407-98eeb64c6a62"
                     alt="Backpack">

                <div class="product-info">
                    <span class="category">Accessories</span>
                    <h3>Travel Backpack</h3>
                    <p class="description">
                        A stylish backpack for school and travelling.
                    </p>
                    <h4 class="price">$35.99</h4>
                </div>
            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer id="footer">
        <p>&copy; 2026 MyStore. All rights reserved.</p>
    </footer>

</body>
</html>
