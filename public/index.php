<?php
/**
 * Simple Store Front Page
 * File: public/index.php
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Demo - CyberSource Integration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f7fa;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
        }
        
        .header h1 {
            font-size: 36px;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }
        
        .product-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-name {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .product-description {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
            line-height: 1.5;
        }
        
        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 20px;
        }
        
        .product-price {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        
        .buy-button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .buy-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.3);
        }
        
        .buy-button:active {
            transform: translateY(0);
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin: 60px 0;
        }
        
        .feature {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .feature-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #333;
        }
        
        .feature-description {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }
        
        .footer {
            text-align: center;
            padding: 40px 20px;
            background: #2d3748;
            color: white;
            margin-top: 60px;
        }
        
        .footer p {
            margin-bottom: 10px;
        }
        
        .footer a {
            color: #667eea;
            text-decoration: none;
        }
        
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🛍️ Demo Store</h1>
        <p>Powered by CyberSource Unified Checkout</p>
    </div>
    
    <div class="container">
        <div class="features">
            <div class="feature">
                <div class="feature-icon">🔒</div>
                <div class="feature-title">Secure Payments</div>
                <div class="feature-description">
                    PCI DSS compliant payment processing with end-to-end encryption
                </div>
            </div>
            
            <div class="feature">
                <div class="feature-icon">⚡</div>
                <div class="feature-title">Fast Checkout</div>
                <div class="feature-description">
                    Seamless payment experience with Microform integration
                </div>
            </div>
            
            <div class="feature">
                <div class="feature-icon">💳</div>
                <div class="feature-title">Multiple Cards</div>
                <div class="feature-description">
                    Accept Visa, Mastercard, Amex, and Discover cards
                </div>
            </div>
        </div>
        
        <h2 style="font-size: 28px; margin-top: 60px; margin-bottom: 20px; color: #333;">Featured Products</h2>
        
        <div class="product-grid">
            <div class="product-card">
                <div class="product-image">📱</div>
                <div class="product-info">
                    <div class="product-name">Premium Smartphone</div>
                    <div class="product-description">
                        Latest technology with amazing features. Perfect for everyday use.
                    </div>
                    <div class="product-footer">
                        <div class="product-price">$99.99</div>
                        <a href="checkout.php" class="buy-button">Buy Now</a>
                    </div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">💻</div>
                <div class="product-info">
                    <div class="product-name">Laptop Computer</div>
                    <div class="product-description">
                        High-performance laptop for work and entertainment.
                    </div>
                    <div class="product-footer">
                        <div class="product-price">$149.99</div>
                        <a href="checkout.php" class="buy-button">Buy Now</a>
                    </div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">🎧</div>
                <div class="product-info">
                    <div class="product-name">Wireless Headphones</div>
                    <div class="product-description">
                        Premium sound quality with noise cancellation technology.
                    </div>
                    <div class="product-footer">
                        <div class="product-price">$79.99</div>
                        <a href="checkout.php" class="buy-button">Buy Now</a>
                    </div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">⌚</div>
                <div class="product-info">
                    <div class="product-name">Smart Watch</div>
                    <div class="product-description">
                        Track your fitness and stay connected on the go.
                    </div>
                    <div class="product-footer">
                        <div class="product-price">$129.99</div>
                        <a href="checkout.php" class="buy-button">Buy Now</a>
                    </div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">📷</div>
                <div class="product-info">
                    <div class="product-name">Digital Camera</div>
                    <div class="product-description">
                        Capture stunning photos with professional quality.
                    </div>
                    <div class="product-footer">
                        <div class="product-price">$199.99</div>
                        <a href="checkout.php" class="buy-button">Buy Now</a>
                    </div>
                </div>
            </div>
            
            <div class="product-card">
                <div class="product-image">🎮</div>
                <div class="product-info">
                    <div class="product-name">Gaming Console</div>
                    <div class="product-description">
                        Next-gen gaming experience with immersive graphics.
                    </div>
                    <div class="product-footer">
                        <div class="product-price">$299.99</div>
                        <a href="checkout.php" class="buy-button">Buy Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p><strong>CyberSource Integration Demo</strong></p>
        <p>This is a demonstration of CyberSource Unified Checkout integration</p>
        <p style="margin-top: 20px; font-size: 14px; opacity: 0.8;">
            For testing, use card: <strong>4111 1111 1111 1111</strong> | CVV: <strong>123</strong> | Exp: Any future date
        </p>
        <p style="margin-top: 20px;">
            <a href="https://developer.cybersource.com" target="_blank">CyberSource Documentation</a>
        </p>
    </div>
</body>
</html>