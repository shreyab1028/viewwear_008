<?php 
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>About Us | ViewWear</title>
    <style>
        body { font-family: 'Poppins', sans-serif; margin:0; padding:0; background:#fafafa; color:#333; }
        .container { max-width:900px; margin:40px auto; padding:20px; background:#fff; border-radius:10px;
                     box-shadow:0 4px 12px rgba(0,0,0,0.1); }
        h2 { text-align:center; margin-bottom:20px; color:#222; font-size:28px; }
        p { line-height:1.8; font-size:16px; margin-bottom:15px; text-align:justify; }
        .highlight { background:#f8e9a1; padding:2px 6px; border-radius:4px; }

        /* Contact Section */
        .contact-section { 
            background:#222; 
            color:white; 
            padding:30px 20px; 
            margin-top:40px; 
            border-radius:12px; 
            max-width:900px; 
            margin-left:auto; 
            margin-right:auto; 
            box-shadow:0 4px 12px rgba(0,0,0,0.3);
        }
        .contact-section h3 { 
            text-align:center; 
            margin-bottom:25px; 
            font-size:24px; 
            color:#f8e9a1; 
        }
        .contact-item { 
            display:flex; 
            align-items:flex-start; 
            gap:12px; 
            margin-bottom:18px; 
            font-size:16px; 
        }
        .contact-item span { 
            font-size:20px; 
            min-width:25px; 
            color:#f8e9a1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>About ViewWear</h2>
        
        <p>Welcome to <span class="highlight">ViewWear</span>, your trusted fashion partner.  
        We are passionate about bringing you the latest styles in <b>Women</b>, <b>Men</b>, and <b>Kids Wear</b>, 
        carefully crafted to blend comfort, elegance, and trend.</p>

        <p>From <b>ethnic celebrations</b> to <b>casual everyday wear</b>, from <b>party outfits</b> to <b>work wear</b>,  
        our collections are designed to make you feel confident and stylish.  
        We believe fashion should be <b>accessible, sustainable, and empowering</b>.</p>

        <p>✨ One of our specialties is <b>Custom Orders</b>.  
        Every individual is unique, and so should their outfit be.  
        With ViewWear, you can share your fabric, design preferences, and body measurements,  
        and we will craft a piece that is made just for <b>you</b>.  
        Perfect fit, perfect style – tailored with love. 💛</p>

        <p>We work closely with experienced <b>artisans and tailors</b> who bring each design to life with precision and care.  
        Every stitch tells a story of dedication, quality, and fine craftsmanship.</p>

        <p>🌱 At ViewWear, we also care about sustainability.  
        Our goal is to minimize waste, encourage ethical production, and create fashion that not only looks good but also feels responsible.</p>

        <p>Our journey started with a simple mission: to provide <b>quality products</b> at affordable prices 
        while ensuring the best customer experience. Today, ViewWear is proud to serve customers with a growing collection of modern, trendy, and custom-tailored outfits.</p>

        <p><i>Thank you for being part of our story. Let’s continue this journey of style together –  
        because fashion is not just about clothes, it’s about <b>YOU</b>. 🌟</i></p>
    </div>

    <!-- Contact Us Section -->
    <div class="contact-section">
        <h3>📞 Contact Us</h3>
        <div class="contact-item">
            <span>📱</span> <div>9987939199 <br><small>(10am - 10pm)</small></div>
        </div>
        <div class="contact-item">
            <span>✉️</span> <div>viewwear28@gmail.com</div>
        </div>
        <div class="contact-item">
            <span>🏠</span> <div>GROUND FLOOR, 892, JAIKAR WADI, MISREE ROAD,<br> WADALA EAST, MUMBAI 400037</div>
        </div>
    </div>
</body>
</html>
