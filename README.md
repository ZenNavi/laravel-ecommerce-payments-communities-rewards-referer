# Laravel eCommerce Platform

A comprehensive Laravel-based eCommerce platform with integrated Community features, Marketing Reward System, and Payment processing.

## Features

### 🛒 eCommerce System
- **Product Management**: Complete CRUD operations for products with categories
- **Shopping Cart**: Add, update, remove items with real-time stock management
- **Order Management**: Full order lifecycle from creation to delivery
- **Inventory Tracking**: Automatic stock updates on purchases and cancellations

### 👥 Community System
- **Posts & Comments**: Create, edit, and manage community content
- **Social Interactions**: Like posts and comments
- **User Profiles**: Follow/unfollow users
- **Engagement Tracking**: Views, likes, and comment counts

### 🎁 Reward System
- **Points on Purchases**: Earn points with every purchase
- **Referral Program**: Get bonus points for referring friends
- **Reward Redemption**: Exchange points for discounts, products, or vouchers
- **Points History**: Track all point transactions
- **Expiry Management**: Automatic point expiration handling

### 💳 Payment System
- **Multiple Payment Methods**:
  - Credit Card
  - PayPal
  - Stripe
  - Wallet (internal balance)
- **Payment Tracking**: Complete transaction history
- **Refund Management**: Request and process refunds
- **Wallet System**: Internal wallet with top-up functionality

### 💰 Asset Management System
- **Multiple Asset Types**:
  - Cash: Physical cash or bank account
  - Card: Credit/Debit card payments
  - Pay: Internal pay system with charge/approval flow
  - Reward Points: Points earned from activities
- **Asset Balance Tracking**: Real-time balance for each asset type
- **Transaction History**: Complete audit trail for all asset movements
- **Pay Charge System**:
  - User charge requests
  - Admin approval workflow
  - Automatic balance updates
- **Asset Transfer**: Transfer between asset types
- **Payment Integration**: Use assets for order payments

## Database Schema

### Core Tables
- **users**: User accounts with reward points and wallet balance
- **categories**: Product and post categories (hierarchical)
- **products**: Product catalog with pricing and inventory
- **carts**: Shopping cart management
- **orders**: Order processing and tracking

### Community Tables
- **posts**: User-generated content
- **comments**: Nested comments on posts
- **likes**: Polymorphic likes for posts and comments
- **follows**: User following relationships

### Reward Tables
- **rewards**: Available rewards for redemption
- **reward_redemptions**: User reward redemption history
- **reward_points_transactions**: Complete points ledger
- **referrals**: Referral tracking and bonus management

### Payment Tables
- **payments**: Payment transactions
- **refunds**: Refund requests and processing
- **wallet_transactions**: Wallet balance history

### Asset Management Tables
- **asset_types**: Types of assets (cash, card, pay, reward_point)
- **user_assets**: User balance for each asset type
- **asset_transactions**: Complete asset transaction history
- **pay_charge_requests**: Pay charge requests with approval workflow

## API Endpoints

### Public Endpoints

```
GET  /api/products              - List all products
GET  /api/products/{id}         - Get product details
GET  /api/posts                 - List all posts
GET  /api/posts/{id}            - Get post details
GET  /api/rewards               - List available rewards
GET  /api/users/{id}            - Get user profile
```

### eCommerce Endpoints

```
# Cart Management
GET    /api/cart                - Get current cart
POST   /api/cart/items          - Add item to cart
PUT    /api/cart/items/{id}     - Update cart item
DELETE /api/cart/items/{id}     - Remove cart item
DELETE /api/cart/clear           - Clear entire cart

# Orders
GET    /api/orders              - List user orders
GET    /api/orders/{id}         - Get order details
POST   /api/orders              - Create new order
POST   /api/orders/{id}/cancel  - Cancel order
```

### Community Endpoints

```
# Posts
POST   /api/posts               - Create new post
PUT    /api/posts/{id}          - Update post
DELETE /api/posts/{id}          - Delete post
POST   /api/posts/{id}/like     - Like/unlike post

# Comments
GET    /api/posts/{postId}/comments    - List comments
POST   /api/posts/{postId}/comments    - Add comment
PUT    /api/comments/{id}              - Update comment
DELETE /api/comments/{id}              - Delete comment
POST   /api/comments/{id}/like         - Like/unlike comment

# User Relationships
POST   /api/users/{id}/follow   - Follow/unfollow user
GET    /api/users/{id}/followers - Get user followers
GET    /api/users/{id}/following - Get users being followed
```

### Reward Endpoints

```
POST   /api/rewards/{id}/redeem        - Redeem reward
GET    /api/rewards/redemptions        - List my redemptions
GET    /api/rewards/points/history     - Get points history

# Referrals
GET    /api/referrals/code             - Get my referral code
GET    /api/referrals                  - List my referrals
POST   /api/referrals/complete         - Complete referral
```

### Payment Endpoints

```
# Payments
GET    /api/payments               - List my payments
GET    /api/payments/{id}          - Get payment details
POST   /api/payments               - Create payment
POST   /api/payments/{id}/confirm  - Confirm payment

# Refunds
GET    /api/refunds                - List my refunds
POST   /api/refunds                - Request refund
POST   /api/refunds/{id}/process   - Process refund (admin)

# Wallet
GET    /api/wallet/balance         - Get wallet balance
GET    /api/wallet/transactions    - Get wallet history
POST   /api/wallet/add-funds       - Add funds to wallet
```

### Asset Management Endpoints

```
# Asset Types & Balances
GET    /api/assets/types                        - List all asset types
GET    /api/assets                              - Get user's all assets
GET    /api/assets/{assetTypeCode}/balance      - Get specific asset balance
GET    /api/assets/transactions                 - Get all asset transactions
GET    /api/assets/{assetTypeCode}/transactions - Get transactions by type
POST   /api/assets/transfer                     - Transfer between assets

# Pay Charge Requests (User)
POST   /api/pay/charge-requests                 - Create charge request
GET    /api/pay/charge-requests                 - List my charge requests
GET    /api/pay/charge-requests/{id}            - Get charge request details
POST   /api/pay/charge-requests/{id}/cancel     - Cancel charge request

# Pay Charge Requests (Admin)
POST   /api/pay/charge-requests/{id}/approve    - Approve charge request
POST   /api/pay/charge-requests/{id}/reject     - Reject charge request
GET    /api/pay/charge-requests/admin/pending   - Get pending requests
GET    /api/pay/charge-requests/admin/statistics - Get charge statistics
```

## Installation

### Prerequisites
- PHP 8.1 or higher
- Composer
- MySQL 5.7+ or PostgreSQL
- Node.js & NPM (for asset compilation)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel-ecommerce-payments-communities-rewards-referer
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment configuration**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   Edit `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=laravel_ecommerce
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Configure payment gateways**
   Edit `.env` file:
   ```env
   STRIPE_KEY=your_stripe_key
   STRIPE_SECRET=your_stripe_secret
   PAYPAL_CLIENT_ID=your_paypal_client_id
   PAYPAL_SECRET=your_paypal_secret
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed database (optional)**
   ```bash
   php artisan db:seed
   ```

8. **Start development server**
   ```bash
   php artisan serve
   ```

The application will be available at `http://localhost:8000`

## Configuration

### Reward System

Configure reward settings in `.env`:
```env
REWARD_POINTS_PER_PURCHASE=10
REFERRAL_BONUS_POINTS=100
POINTS_TO_CURRENCY_RATIO=0.01
```

### Payment System

Configure payment settings in `.env`:
```env
PAYMENT_GATEWAY=stripe
PAYMENT_CURRENCY=USD
TAX_RATE=0.10
SHIPPING_COST=10.00
```

### Asset Management System

Configure asset settings in `.env`:
```env
ASSET_CURRENCY=USD
PAY_MIN_CHARGE_AMOUNT=1000
PAY_MAX_CHARGE_AMOUNT=1000000
PAY_AUTO_APPROVAL=false
PAY_AUTO_APPROVAL_LIMIT=10000
ASSET_DAILY_LIMIT=1000000
ASSET_MONTHLY_LIMIT=10000000
```

After running migrations, seed the default asset types:
```bash
php artisan db:seed --class=AssetTypeSeeder
```

## Authentication

The API uses Laravel Sanctum for authentication. Include the authentication token in the request header:

```
Authorization: Bearer {token}
```

## Business Logic

### Order Flow
1. User adds products to cart
2. User creates order from cart
3. Cart is cleared and order is created with "pending" status
4. User initiates payment
5. On successful payment, order status changes to "processing"
6. Reward points are awarded to user
7. Product stock is automatically decreased

### Reward Points
- Earn 10% of purchase amount in points
- 1 point = $0.01
- Points can be used to redeem rewards
- Referral bonus: 100 points per successful referral

### Wallet System
- Internal wallet for storing balance
- Can be used for purchases
- Receives refunds automatically
- Can be topped up via payment gateways

### Asset Management Flow
1. System has 4 asset types: Cash, Card, Pay, Reward Points
2. Each user has separate balance for each asset type
3. User can view all asset balances and transaction history
4. Assets can be used for order payments (by selecting asset_type_code)

### Pay Charge Flow
1. User creates charge request with amount and payment proof
2. Request status is set to "pending"
3. Admin reviews charge request
4. Admin approves or rejects request
5. On approval:
   - User's Pay asset balance is increased
   - Asset transaction is recorded
   - Charge request is marked as "approved"
6. User can now use Pay balance for purchases

### Payment with Assets
1. When creating payment, specify `asset_type_code` (cash, card, pay)
2. For "Pay" type:
   - System checks if user has sufficient Pay balance
   - Deducts amount from Pay asset
   - Records asset transaction
   - Completes payment
3. For "Cash" and "Card":
   - Direct payment without balance check
   - Records payment transaction
4. Order status changes to "processing"
5. Reward points are automatically awarded

## Development

### Key Relationships

**User Model** connects to:
- Orders (one-to-many)
- Cart (one-to-one)
- Posts (one-to-many)
- Referrals (one-to-many)
- Payments (one-to-many)
- Reward Points (one-to-many)

**Product Model** connects to:
- Category (belongs-to)
- Cart Items (one-to-many)
- Order Items (one-to-many)

**Order Model** connects to:
- User (belongs-to)
- Order Items (one-to-many)
- Payments (one-to-many)
- Refunds (one-to-many)

## License

This project is open-sourced software licensed under the MIT license.

## Support

For issues and questions, please open an issue on GitHub.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.
