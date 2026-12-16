# 🎓 AI-Powered E-Commerce Chatbot with Machine Learning

[![Python 3.11+](https://img.shields.io/badge/python-3.11+-blue.svg)](https://www.python.org/downloads/)
[![PHP 8.2+](https://img.shields.io/badge/php-8.2+-purple.svg)](https://www.php.net/)
[![MySQL 8.0](https://img.shields.io/badge/mysql-8.0-orange.svg)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/license-MIT-green.svg)]()

## 🏆 Project Highlights

- **🤖 AI Chatbot**: Rule-based responses with a runtime-trained SVM intent classifier
- **📊 ML Runtime**: Classifier artifacts are built from the included intent datasets
- **🌍 Multilingual**: English, French, Kinyarwanda support
- **🛒 Full E-Commerce**: 118+ products, cart, orders, reviews, wishlist
- **📈 Analytics Dashboard**: Real-time metrics, customer segmentation, ML monitoring
- **🎤 Voice Input**: Speech-to-text hands-free shopping
- **🔒 Enterprise Security**: CSRF, SQL injection, XSS protection
- **📱 Responsive Design**: Mobile-first, works on all devices

---

## Setup Instructions

### 1. Requirements
- XAMPP (Apache + MySQL + PHP 8.2+)
- OpenAI API key (optional — chatbot works without it using rule-based NLP)

### 2. Installation
1. Copy the `ecommerce-chatbot/` folder to `C:/xampp/htdocs/`
2. Create and select the `ecommerce_chatbot` database in phpMyAdmin, then import `database.sql`
3. Copy `.env.example` to `.env` and set your database credentials
4. Visit: `http://localhost/ecommerce-chatbot`

### 3. Admin Account
For security, the sample database does not create an administrator account. Register with your own email, then promote that account to admin in MySQL:
```sql
UPDATE users SET role = 'admin' WHERE email = 'your-email@example.com';
```

### 4. Purchasing Process
The platform features a streamlined multi-step purchasing flow:
1. **Browse**: Explore products in the shop or use the AI chatbot to find items.
2. **Cart**: Add items to your cart. Shipping is calculated automatically (Free over RWF 50,000).
3. **Checkout**: Enter delivery details and choose from multiple payment options:
   - **MTN MoMo / Airtel Money**: Direct mobile payment instructions provided.
   - **Card**: Secure entry for Visa/Mastercard.
   - **Bank Transfer**: Details for BK bank transfer.
   - **Cash on Delivery**: Pay when items arrive.
4. **Authorization**: For secure methods (MoMo, Airtel, Card), a simulated **Payment Gateway Authorization** step is triggered where customers must enter their **PIN or Password** to confirm the transfer.
5. **Confirmation**: Receive an instant order summary and email confirmation.

### 5. OpenAI Integration (optional)
Set `OPENAI_API_KEY` in `.env`.
Without a key, the chatbot uses built-in rule-based responses.

## Pages
| Page | URL |
|------|-----|
| Home | /index.php |
| Products | /products.php |
| Cart | /cart.php |
| Orders | /orders.php |
| Admin Dashboard | /admin/index.php |
| Admin Products | /admin/products.php |
| Admin Orders | /admin/orders.php |
| Chatbot Logs | /admin/chatbot_logs.php |

## Chatbot Capabilities
- Greetings & farewells
- Order status tracking (by order number)
- Delivery & shipping info
- Return & refund policy
- Payment methods
- Product search (queries the live database)
- OpenAI GPT-3.5 fallback for unknown questions
