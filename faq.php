<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>FAQ | ViewWear</title>
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            margin:0; padding:0; 
            background:linear-gradient(135deg, #f8f9fa, #eceff1); 
            color:#333;
        }
        .container { 
            max-width:850px; 
            margin:50px auto; 
            padding:25px; 
            background:#fff; 
            border-radius:12px;
            box-shadow:0 6px 16px rgba(0,0,0,0.12); 
            animation: fadeIn 0.6s ease-in-out;
        }
        h2 { 
            text-align:center; 
            margin-bottom:35px; 
            font-size:30px; 
            color:#222; 
            letter-spacing:1px; 
        }
        .faq-item { 
            border-bottom:1px solid #ddd; 
            padding:18px 12px; 
            transition: background 0.2s; 
        }
        .faq-item:hover { background:#fafafa; }
        .faq-question { 
            display:flex; 
            justify-content:space-between; 
            align-items:center;
            cursor:pointer; 
            font-weight:600; 
            font-size:17px; 
            color:#222;
        }
        .faq-answer { 
            display:none; 
            margin-top:12px; 
            color:#555; 
            font-size:15px; 
            line-height:1.7; 
        }
        .icon { 
            font-size:20px; 
            font-weight:bold; 
            color:#f39c12; 
            transition:transform 0.2s; 
        }
        .faq-item.active .faq-answer { display:block; }
        .faq-item.active .icon { transform:rotate(180deg); }

        @keyframes fadeIn {
            from { opacity:0; transform:translateY(15px); }
            to { opacity:1; transform:translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>❓ Frequently Asked Questions</h2>

        <div class="faq-item">
            <div class="faq-question">
                <span>How can I place an order?</span>
                <span class="icon">+</span>
            </div>
            <div class="faq-answer">
                Browse products, add them to your cart, and proceed to checkout. 
                You can pay online or choose Cash on Delivery for convenience.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>What payment methods are accepted?</span>
                <span class="icon">+</span>
            </div>
            <div class="faq-answer">
                We accept secure online payments through UPI and also provide a Cash on Delivery option. 
                You can pay with PayPal too.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How long does delivery take?</span>
                <span class="icon">+</span>
            </div>
            <div class="faq-answer">
                Orders are usually delivered within 5–7 working days depending on your location.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>Do you offer custom clothing?</span>
                <span class="icon">+</span>
            </div>
            <div class="faq-answer">
                Yes! You can place custom orders with your measurements and fabric preferences. 
                Visit the <b>Custom Orders</b> section in your account to get started.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How can I download my invoice?</span>
                <span class="icon">+</span>
            </div>
            <div class="faq-answer">
                After placing an order, go to <b>My Orders</b> in the menu.  
                Each order will have a <b>Download Invoice</b> option to get a PDF copy of your invoice.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How can I choose products of a specific category?</span>
                <span class="icon">+</span>
            </div>
            <div class="faq-answer">
                Products are divided into types: <b>Women</b>, <b>Men</b>, and <b>Kids Wear</b>.  
                Inside each type, you’ll find categories like <b>Ethnic</b>, <b>Festive</b>, <b>Party</b>, 
                <b>Work Wear</b>, <b>Sleep Wear</b>, <b>Sports Wear</b>, <b>Seasonal</b> and more.  
                Just click on the category to view all related products.
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How can I contact ViewWear?</span>
                <span class="icon">+</span>
            </div>
            <div class="faq-answer">
                You can reach us through the contact details in the <b>About Us</b> page.  
                Phone: 📞 9987939199 (10am – 10pm)  
                Email: ✉️ viewwear28@gmail.com
            </div>
        </div>

        <div class="faq-item">
            <div class="faq-question">
                <span>How do I know more about ViewWear?</span>
                <span class="icon">+</span>
            </div>
            <div class="faq-answer">
                Visit our <b>About Us</b> page to learn about our story, values, custom order services, 
                and our dedication to providing stylish, quality, and affordable fashion.
            </div>
        </div>
    </div>

    <script>
        const items = document.querySelectorAll(".faq-item");
        items.forEach(item => {
            item.querySelector(".faq-question").addEventListener("click", () => {
                item.classList.toggle("active");
                const icon = item.querySelector(".icon");
                icon.textContent = item.classList.contains("active") ? "-" : "+";
            });
        });
    </script>
</body>
</html>
