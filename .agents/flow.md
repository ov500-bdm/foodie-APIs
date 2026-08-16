# FoodieGo — API Contract

> **Source of truth for all API endpoints.**
> Backend team: build APIs to match this spec.
> Frontend team: code against this spec using mock data until APIs are ready.

---

## Base URL

Managed via `.env` files — never hardcoded.

```env
# .env.development
API_BASE_URL=http://localhost:3000/api/v1

# .env.staging
API_BASE_URL=https://staging-api.foodiego.com/api/v1

# .env.production
API_BASE_URL=https://api.foodiego.com/api/v1
```

---

## Common Headers

All requests include:

```
Content-Type: application/json
Accept: application/json
Authorization: Bearer <token>        # After login (omit for public endpoints)
X-Device-Id: <device-uuid>
X-App-Version: 1.0.0
X-Platform: android | ios
```

---

## Standard Response Shape

```json
{
  "success": true,
  "data": { },
  "message": "Optional message",
  "pagination": {
    "page": 1,
    "limit": 20,
    "total": 85,
    "hasMore": true
  }
}
```

### Error Response

```json
{
  "success": false,
  "data": null,
  "message": "Human-readable error message",
  "errorCode": "INVALID_OTP",
  "errors": [
    { "field": "phone", "message": "Phone number is required" }
  ]
}
```

### HTTP Status Codes

| Code | Meaning                |
| ---- | ---------------------- |
| 200  | Success                |
| 201  | Created                |
| 400  | Bad Request            |
| 401  | Unauthorized           |
| 403  | Forbidden              |
| 404  | Not Found              |
| 422  | Validation Error       |
| 429  | Rate Limited           |
| 500  | Internal Server Error  |

---

## 1. Authentication

### 1.1 Send OTP

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/auth/send-otp`           |
| Auth    | ❌ Not required            |
| Screen  | Login                      |

**Payload**

```json
{
  "phone": "9876543210",
  "countryCode": "+91"
}
```

**Response (200)**

```json
{
  "success": true,
  "data": {
    "otpId": "otp_abc123",
    "expiresInSeconds": 120,
    "retryAfterSeconds": 30
  },
  "message": "OTP sent successfully"
}
```

---

### 1.2 Verify OTP

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/auth/verify-otp`         |
| Auth    | ❌ Not required            |
| Screen  | OTP Verification           |

**Payload**

```json
{
  "otpId": "otp_abc123",
  "phone": "9876543210",
  "countryCode": "+91",
  "otp": "4231"
}
```

**Response (200)**

```json
{
  "success": true,
  "data": {
    "token": "eyJhbGciOi...",
    "refreshToken": "eyJhbGciOi...",
    "expiresIn": 86400,
    "isNewUser": false,
    "user": {
      "id": "usr_001",
      "name": "Sanjay",
      "phone": "+919876543210",
      "email": "sanjay@email.com",
      "avatar": null
    }
  },
  "message": "Login successful"
}
```

---

### 1.3 Resend OTP

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/auth/resend-otp`         |
| Auth    | ❌ Not required            |
| Screen  | OTP Verification           |

**Payload**

```json
{
  "otpId": "otp_abc123",
  "phone": "9876543210",
  "countryCode": "+91"
}
```

**Response (200)**

```json
{
  "success": true,
  "data": {
    "otpId": "otp_def456",
    "expiresInSeconds": 120,
    "retryAfterSeconds": 30
  },
  "message": "OTP resent successfully"
}
```

---

### 1.4 Google Sign-In

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/auth/google`             |
| Auth    | ❌ Not required            |
| Screen  | Login                      |

**Payload**

```json
{
  "idToken": "google-id-token-string"
}
```

**Response (200)** — Same shape as Verify OTP response.

---

### 1.5 Refresh Token

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/auth/refresh`            |
| Auth    | ❌ Not required            |

**Payload**

```json
{
  "refreshToken": "eyJhbGciOi..."
}
```

**Response (200)**

```json
{
  "success": true,
  "data": {
    "token": "eyJhbGciOi...",
    "refreshToken": "eyJhbGciOi...",
    "expiresIn": 86400
  }
}
```

---

### 1.6 Logout

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/auth/logout`             |
| Auth    | ✅ Required                |
| Screen  | Profile                    |

**Payload** — None

**Response (200)**

```json
{
  "success": true,
  "data": null,
  "message": "Logged out successfully"
}
```

---

## 2. User Profile

### 2.1 Get Profile

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/user/profile`            |
| Auth    | ✅ Required                |
| Screen  | Profile                    |

**Payload** — None

**Response (200)**

```json
{
  "success": true,
  "data": {
    "id": "usr_001",
    "name": "Sanjay",
    "phone": "+919876543210",
    "email": "sanjay@email.com",
    "avatar": "https://cdn.foodiego.com/avatars/usr_001.jpg",
    "notificationPrefs": {
      "orderUpdates": true,
      "promotions": true,
      "offers": false
    }
  }
}
```

---

### 2.2 Update Profile

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `PATCH`                    |
| URL     | `/user/profile`            |
| Auth    | ✅ Required                |
| Screen  | Profile (Edit)             |

**Payload**

```json
{
  "name": "Sanjay Kumar",
  "email": "sanjay.kumar@email.com"
}
```

**Response (200)**

```json
{
  "success": true,
  "data": {
    "id": "usr_001",
    "name": "Sanjay Kumar",
    "phone": "+919876543210",
    "email": "sanjay.kumar@email.com",
    "avatar": null
  },
  "message": "Profile updated"
}
```

---

### 2.3 Update Notification Preferences

| Field   | Value                           |
| ------- | ------------------------------- |
| Method  | `PATCH`                         |
| URL     | `/user/notification-prefs`      |
| Auth    | ✅ Required                     |
| Screen  | Profile                         |

**Payload**

```json
{
  "orderUpdates": true,
  "promotions": true,
  "offers": false
}
```

**Response (200)**

```json
{
  "success": true,
  "data": {
    "orderUpdates": true,
    "promotions": true,
    "offers": false
  },
  "message": "Preferences updated"
}
```

---

## 3. Addresses

### 3.1 Get Addresses

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/user/addresses`          |
| Auth    | ✅ Required                |
| Screen  | Checkout, Profile          |

**Payload** — None

**Response (200)**

```json
{
  "success": true,
  "data": [
    {
      "id": "addr_001",
      "type": "Home",
      "address": "42, Maple Street, Koramangala",
      "city": "Bangalore",
      "pincode": "560034",
      "landmark": "Near Metro Station",
      "isDefault": true
    },
    {
      "id": "addr_002",
      "type": "Office",
      "address": "7th Floor, Tower B, Prestige Tech Park",
      "city": "Bangalore",
      "pincode": "560066",
      "landmark": null,
      "isDefault": false
    }
  ]
}
```

---

### 3.2 Add Address

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/user/addresses`          |
| Auth    | ✅ Required                |
| Screen  | Checkout                   |

**Payload**

```json
{
  "type": "Home",
  "address": "42, Maple Street, Koramangala",
  "city": "Bangalore",
  "pincode": "560034",
  "landmark": "Near Metro Station",
  "isDefault": true
}
```

**Response (201)**

```json
{
  "success": true,
  "data": {
    "id": "addr_003",
    "type": "Home",
    "address": "42, Maple Street, Koramangala",
    "city": "Bangalore",
    "pincode": "560034",
    "landmark": "Near Metro Station",
    "isDefault": true
  },
  "message": "Address added"
}
```

---

### 3.3 Update Address

| Field   | Value                          |
| ------- | ------------------------------ |
| Method  | `PATCH`                        |
| URL     | `/user/addresses/:addressId`   |
| Auth    | ✅ Required                    |

**Payload** — Same fields as Add (all optional).

**Response (200)** — Updated address object.

---

### 3.4 Delete Address

| Field   | Value                          |
| ------- | ------------------------------ |
| Method  | `DELETE`                       |
| URL     | `/user/addresses/:addressId`   |
| Auth    | ✅ Required                    |

**Payload** — None

**Response (200)**

```json
{
  "success": true,
  "data": null,
  "message": "Address deleted"
}
```

---

## 4. Home

### 4.1 Get Home Feed

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/home/feed`               |
| Auth    | ⚪ Optional (personalised if logged in) |
| Screen  | Home                       |

**Payload** — None

**Response (200)**

```json
{
  "success": true,
  "data": {
    "banners": [
      {
        "id": "ban_001",
        "title": "50% OFF",
        "subtitle": "On your first order • Use WELCOME50",
        "gradient": ["#FF5A3C", "#FF8A65"],
        "actionType": "coupon",
        "actionValue": "WELCOME50"
      }
    ],
    "categories": [
      { "id": 1, "name": "Biryani", "emoji": "🍚", "slug": "biryani" }
    ],
    "popularRestaurants": [
      {
        "id": 1,
        "name": "Spice Garden",
        "cuisine": "North Indian • Mughlai",
        "rating": 4.5,
        "deliveryTime": "30-35 min",
        "deliveryFee": 30,
        "imageUrl": "https://cdn.foodiego.com/restaurants/1.jpg",
        "offer": "50% OFF",
        "isFavorite": false
      }
    ],
    "recommendedDishes": [
      {
        "id": 1,
        "name": "Chicken Biryani",
        "restaurantName": "Spice Garden",
        "restaurantId": 1,
        "price": 299,
        "imageUrl": "https://cdn.foodiego.com/dishes/1.jpg",
        "isVeg": false
      }
    ],
    "topRated": [
      {
        "id": 2,
        "name": "Paradise Biryani",
        "cuisine": "Hyderabadi • Biryani • Kebabs",
        "rating": 4.7,
        "deliveryTime": "25-30 min",
        "priceRange": "₹400 for two",
        "imageUrl": "https://cdn.foodiego.com/restaurants/2.jpg",
        "isFavorite": true
      }
    ]
  }
}
```

---

## 5. Restaurants

### 5.1 List Restaurants

| Field   | Value                          |
| ------- | ------------------------------ |
| Method  | `GET`                          |
| URL     | `/restaurants`                 |
| Auth    | ⚪ Optional                    |
| Screen  | Restaurant Listing             |

**Query Params**

| Param        | Type     | Default | Description                          |
| ------------ | -------- | ------- | ------------------------------------ |
| `page`       | number   | 1       | Pagination page                      |
| `limit`      | number   | 20      | Items per page                       |
| `sort`       | string   | `popular` | `popular`, `rating`, `deliveryTime`, `name` |
| `rating`     | number   | —       | Minimum rating filter (e.g., `4.0`)  |
| `vegOnly`    | boolean  | false   | Show only veg restaurants            |
| `hasOffer`   | boolean  | false   | Show only restaurants with offers    |
| `category`   | string   | —       | Filter by category slug              |

**Response (200)**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Spice Garden",
      "cuisine": "North Indian • Mughlai • Biryani",
      "rating": 4.5,
      "ratingCount": 1240,
      "deliveryTime": "30-35 min",
      "deliveryFee": 30,
      "priceRange": "₹300 for two",
      "imageUrl": "https://cdn.foodiego.com/restaurants/1.jpg",
      "isOpen": true,
      "opensAt": null,
      "offer": "50% OFF up to ₹100",
      "isFavorite": false
    },
    {
      "id": 4,
      "name": "Dragon Palace",
      "cuisine": "Chinese • Thai • Asian",
      "rating": 4.1,
      "ratingCount": 650,
      "deliveryTime": "40-45 min",
      "deliveryFee": 35,
      "priceRange": "₹350 for two",
      "imageUrl": "https://cdn.foodiego.com/restaurants/4.jpg",
      "isOpen": false,
      "opensAt": "11:00 AM",
      "offer": null,
      "isFavorite": false
    }
  ],
  "pagination": { "page": 1, "limit": 20, "total": 6, "hasMore": false }
}
```

---

### 5.2 Get Restaurant Details

| Field   | Value                              |
| ------- | ---------------------------------- |
| Method  | `GET`                              |
| URL     | `/restaurants/:restaurantId`       |
| Auth    | ⚪ Optional                        |
| Screen  | Restaurant Details                 |

**Response (200)**

```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Spice Garden",
    "cuisine": "North Indian • Mughlai • Biryani",
    "rating": 4.5,
    "ratingCount": 1240,
    "deliveryTime": "30-35 min",
    "deliveryFee": 30,
    "priceRange": "₹300 for two",
    "imageUrl": "https://cdn.foodiego.com/restaurants/1.jpg",
    "coverUrl": "https://cdn.foodiego.com/restaurants/1_cover.jpg",
    "isOpen": true,
    "offer": "50% OFF up to ₹100",
    "couponCode": "WELCOME50",
    "isFavorite": false,
    "description": "Authentic North Indian cuisine with rich flavors and aromatic spices.",
    "address": "Koramangala, Bangalore",
    "menuCategories": ["Popular", "Starters", "Main Course", "Breads", "Desserts"],
    "menu": [
      {
        "id": 1,
        "name": "Chicken Biryani",
        "description": "Fragrant basmati rice layered with tender marinated chicken",
        "price": 299,
        "originalPrice": 399,
        "isVeg": false,
        "rating": 4.6,
        "ratingCount": 324,
        "imageUrl": "https://cdn.foodiego.com/dishes/1.jpg",
        "category": "Popular",
        "isAvailable": true
      }
    ],
    "reviews": [
      {
        "id": 1,
        "userName": "Priya M.",
        "userAvatar": "PM",
        "rating": 5,
        "text": "The biryani was absolutely divine!",
        "date": "2 days ago"
      }
    ]
  }
}
```

---

## 6. Food / Dishes

### 6.1 Get Food Details

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/dishes/:dishId`          |
| Auth    | ⚪ Optional                |
| Screen  | Food Details               |

**Response (200)**

```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Chicken Biryani",
    "description": "Fragrant basmati rice layered with tender marinated chicken, slow-cooked with aromatic spices and saffron. Served with raita and salan.",
    "price": 299,
    "originalPrice": 399,
    "isVeg": false,
    "rating": 4.6,
    "ratingCount": 324,
    "imageUrl": "https://cdn.foodiego.com/dishes/1.jpg",
    "restaurantId": 1,
    "restaurantName": "Spice Garden",
    "ingredients": [
      { "name": "Basmati Rice", "emoji": "🌾" },
      { "name": "Chicken", "emoji": "🍗" },
      { "name": "Saffron", "emoji": "🧡" },
      { "name": "Mint", "emoji": "🌿" },
      { "name": "Yogurt", "emoji": "🥛" },
      { "name": "Ghee", "emoji": "🧈" }
    ],
    "customizations": [
      {
        "id": "size",
        "title": "Choose Size",
        "required": true,
        "type": "radio",
        "options": [
          { "id": "regular", "label": "Regular", "price": 0 },
          { "id": "family", "label": "Family Pack", "price": 150 }
        ]
      },
      {
        "id": "addons",
        "title": "Extra Add-ons",
        "required": false,
        "type": "checkbox",
        "options": [
          { "id": "raita", "label": "Extra Raita", "price": 40 },
          { "id": "salan", "label": "Extra Salan", "price": 30 },
          { "id": "egg", "label": "Boiled Egg", "price": 25 }
        ]
      }
    ]
  }
}
```

---

## 7. Search

### 7.1 Search Dishes & Restaurants

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/search`                  |
| Auth    | ⚪ Optional                |
| Screen  | Search                     |

**Query Params**

| Param   | Type   | Required | Description          |
| ------- | ------ | -------- | -------------------- |
| `q`     | string | ✅       | Search query         |
| `page`  | number | —        | Pagination (default 1) |
| `limit` | number | —        | Items per page (default 20) |

**Response (200)**

```json
{
  "success": true,
  "data": {
    "dishes": [
      {
        "id": 1,
        "name": "Chicken Biryani",
        "restaurantName": "Spice Garden",
        "restaurantId": 1,
        "price": 299,
        "isVeg": false,
        "imageUrl": "https://cdn.foodiego.com/dishes/1.jpg"
      }
    ],
    "restaurants": [
      {
        "id": 1,
        "name": "Spice Garden",
        "cuisine": "North Indian • Mughlai",
        "rating": 4.5,
        "deliveryTime": "30-35 min",
        "imageUrl": "https://cdn.foodiego.com/restaurants/1.jpg"
      }
    ]
  }
}
```

---

### 7.2 Get Trending Searches

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/search/trending`         |
| Auth    | ❌ Not required            |
| Screen  | Search (default state)     |

**Response (200)**

```json
{
  "success": true,
  "data": [
    "Chicken Biryani", "Margherita Pizza", "Masala Dosa",
    "Pasta", "Momos", "Burger", "Rolls", "Fries"
  ]
}
```

---

## 8. Cart

### 8.1 Get Cart

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/cart`                    |
| Auth    | ✅ Required                |
| Screen  | Cart                       |

**Response (200)**

```json
{
  "success": true,
  "data": {
    "restaurantId": 1,
    "restaurantName": "Spice Garden",
    "restaurantAddress": "Koramangala, Bangalore",
    "items": [
      {
        "cartItemId": "ci_001",
        "dishId": 1,
        "name": "Chicken Biryani",
        "isVeg": false,
        "quantity": 1,
        "basePrice": 299,
        "customizations": [
          { "groupId": "size", "optionId": "regular", "label": "Regular", "price": 0 },
          { "groupId": "addons", "optionId": "raita", "label": "Extra Raita", "price": 40 }
        ],
        "itemTotal": 339
      },
      {
        "cartItemId": "ci_002",
        "dishId": 5,
        "name": "Garlic Naan",
        "isVeg": true,
        "quantity": 2,
        "basePrice": 69,
        "customizations": [],
        "itemTotal": 138
      }
    ],
    "bill": {
      "itemTotal": 477,
      "deliveryFee": 30,
      "taxesAndCharges": 24,
      "couponDiscount": 0,
      "couponCode": null,
      "grandTotal": 531
    }
  }
}
```

---

### 8.2 Add to Cart

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/cart/items`              |
| Auth    | ✅ Required                |
| Screen  | Food Details               |

**Payload**

```json
{
  "dishId": 1,
  "quantity": 1,
  "customizations": [
    { "groupId": "size", "optionId": "regular" },
    { "groupId": "addons", "optionId": "raita" }
  ]
}
```

**Response (200)** — Returns full updated cart (same as Get Cart response).

---

### 8.3 Update Cart Item Quantity

| Field   | Value                              |
| ------- | ---------------------------------- |
| Method  | `PATCH`                            |
| URL     | `/cart/items/:cartItemId`          |
| Auth    | ✅ Required                        |
| Screen  | Cart                               |

**Payload**

```json
{
  "quantity": 2
}
```

**Response (200)** — Returns full updated cart.

---

### 8.4 Remove Cart Item

| Field   | Value                              |
| ------- | ---------------------------------- |
| Method  | `DELETE`                           |
| URL     | `/cart/items/:cartItemId`          |
| Auth    | ✅ Required                        |
| Screen  | Cart                               |

**Response (200)** — Returns full updated cart.

---

### 8.5 Apply Coupon

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/cart/apply-coupon`       |
| Auth    | ✅ Required                |
| Screen  | Cart                       |

**Payload**

```json
{
  "couponCode": "WELCOME50"
}
```

**Response (200)**

```json
{
  "success": true,
  "data": {
    "couponCode": "WELCOME50",
    "discountAmount": 50,
    "message": "₹50 off applied! You saved ₹50"
  }
}
```

**Error Response (400)**

```json
{
  "success": false,
  "data": null,
  "message": "Invalid or expired coupon code",
  "errorCode": "INVALID_COUPON"
}
```

---

### 8.6 Remove Coupon

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `DELETE`                   |
| URL     | `/cart/coupon`             |
| Auth    | ✅ Required                |

**Response (200)** — Returns full updated cart (discount reset to 0).

---

## 9. Orders

### 9.1 Place Order

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/orders`                  |
| Auth    | ✅ Required                |
| Screen  | Checkout                   |

**Payload**

```json
{
  "addressId": "addr_001",
  "contactNumber": "9876543210",
  "deliveryInstructions": "Leave at the door",
  "paymentMethod": "cod",
  "couponCode": "WELCOME50"
}
```

**Response (201)**

```json
{
  "success": true,
  "data": {
    "orderId": "FG-28471",
    "status": "confirmed",
    "estimatedDelivery": "30-40 min",
    "total": 481,
    "paymentMethod": "cod"
  },
  "message": "Order placed successfully"
}
```

**Error Response (402) — Payment Failure**

```json
{
  "success": false,
  "data": null,
  "message": "Your card was declined. Please try again or choose a different payment method.",
  "errorCode": "PAYMENT_FAILED"
}
```

---

### 9.2 Get Orders

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/orders`                  |
| Auth    | ✅ Required                |
| Screen  | My Orders                  |

**Query Params**

| Param    | Type   | Default  | Description                       |
| -------- | ------ | -------- | --------------------------------- |
| `status` | string | `all`    | `ongoing`, `past`, `all`          |
| `page`   | number | 1        | Pagination                        |
| `limit`  | number | 20       | Items per page                    |

**Response (200)**

```json
{
  "success": true,
  "data": [
    {
      "orderId": "FG-28471",
      "restaurantId": 1,
      "restaurantName": "Spice Garden",
      "date": "27 Jul 2026, 12:30 PM",
      "status": "preparing",
      "items": [
        { "name": "Chicken Biryani", "quantity": 1, "isVeg": false },
        { "name": "Garlic Naan", "quantity": 2, "isVeg": true }
      ],
      "total": 439
    },
    {
      "orderId": "FG-28392",
      "restaurantId": 2,
      "restaurantName": "Paradise Biryani",
      "date": "25 Jul 2026, 8:15 PM",
      "status": "delivered",
      "items": [
        { "name": "Hyderabadi Dum Biryani", "quantity": 2, "isVeg": false },
        { "name": "Seekh Kebab", "quantity": 1, "isVeg": false }
      ],
      "total": 1026
    }
  ],
  "pagination": { "page": 1, "limit": 20, "total": 4, "hasMore": false }
}
```

---

### 9.3 Get Order Details

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/orders/:orderId`         |
| Auth    | ✅ Required                |

**Response (200)**

```json
{
  "success": true,
  "data": {
    "orderId": "FG-28471",
    "restaurantId": 1,
    "restaurantName": "Spice Garden",
    "date": "27 Jul 2026, 12:30 PM",
    "status": "preparing",
    "estimatedDelivery": "30-40 min",
    "items": [
      { "name": "Chicken Biryani", "quantity": 1, "price": 299, "isVeg": false, "customizations": "Regular • Extra Raita" },
      { "name": "Garlic Naan", "quantity": 2, "price": 69, "isVeg": true, "customizations": null }
    ],
    "bill": {
      "itemTotal": 437,
      "deliveryFee": 30,
      "taxesAndCharges": 22,
      "couponDiscount": 50,
      "grandTotal": 439
    },
    "deliveryAddress": "42, Maple Street, Koramangala, Bangalore 560034",
    "paymentMethod": "cod"
  }
}
```

---

### 9.4 Reorder

| Field   | Value                          |
| ------- | ------------------------------ |
| Method  | `POST`                         |
| URL     | `/orders/:orderId/reorder`     |
| Auth    | ✅ Required                    |
| Screen  | My Orders                      |

**Payload** — None

**Response (200)** — Returns full cart (same as Get Cart response) with reordered items added.

---

## 10. Wishlist / Favorites

### 10.1 Get Wishlist

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/wishlist`                |
| Auth    | ✅ Required                |
| Screen  | Wishlist                   |

**Query Params**

| Param  | Type   | Default       | Description                    |
| ------ | ------ | ------------- | ------------------------------ |
| `type` | string | `restaurants` | `restaurants` or `dishes`      |

**Response (200)**

```json
{
  "success": true,
  "data": {
    "restaurants": [
      {
        "id": 2,
        "name": "Paradise Biryani",
        "rating": 4.7,
        "deliveryTime": "25 min",
        "imageUrl": "https://cdn.foodiego.com/restaurants/2.jpg"
      }
    ],
    "dishes": []
  }
}
```

---

### 10.2 Add to Wishlist

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `POST`                     |
| URL     | `/wishlist`                |
| Auth    | ✅ Required                |
| Screen  | Home, Restaurant Details   |

**Payload**

```json
{
  "itemId": 2,
  "itemType": "restaurant"
}
```

**Response (201)**

```json
{
  "success": true,
  "data": { "id": 2, "itemType": "restaurant" },
  "message": "Added to wishlist"
}
```

---

### 10.3 Remove from Wishlist

| Field   | Value                              |
| ------- | ---------------------------------- |
| Method  | `DELETE`                           |
| URL     | `/wishlist/:itemType/:itemId`      |
| Auth    | ✅ Required                        |
| Screen  | Wishlist, Restaurant Details       |

**Response (200)**

```json
{
  "success": true,
  "data": null,
  "message": "Removed from wishlist"
}
```

---

## 11. Notifications

### 11.1 Get Notifications

| Field   | Value                      |
| ------- | -------------------------- |
| Method  | `GET`                      |
| URL     | `/notifications`           |
| Auth    | ✅ Required                |
| Screen  | Notifications              |

**Query Params**

| Param  | Type   | Default | Description          |
| ------ | ------ | ------- | -------------------- |
| `page` | number | 1       | Pagination           |
| `limit`| number | 30      | Items per page       |

**Response (200)**

```json
{
  "success": true,
  "data": [
    {
      "id": "notif_001",
      "type": "order",
      "icon": "📦",
      "iconBg": "#FFF3E0",
      "title": "Order Preparing",
      "text": "Your order #FG-28471 from Spice Garden is being prepared",
      "time": "5 min ago",
      "isRead": false,
      "createdAt": "2026-07-27T12:35:00Z"
    }
  ],
  "pagination": { "page": 1, "limit": 30, "total": 5, "hasMore": false }
}
```

---

### 11.2 Mark Notification as Read

| Field   | Value                                  |
| ------- | -------------------------------------- |
| Method  | `PATCH`                                |
| URL     | `/notifications/:notificationId/read`  |
| Auth    | ✅ Required                            |

**Payload** — None

**Response (200)**

```json
{
  "success": true,
  "data": null,
  "message": "Marked as read"
}
```

---

### 11.3 Mark All Notifications as Read

| Field   | Value                          |
| ------- | ------------------------------ |
| Method  | `PATCH`                        |
| URL     | `/notifications/read-all`      |
| Auth    | ✅ Required                    |

**Response (200)**

```json
{
  "success": true,
  "data": null,
  "message": "All notifications marked as read"
}
```

---

## 12. Reviews

### 12.1 Get Restaurant Reviews

| Field   | Value                                      |
| ------- | ------------------------------------------ |
| Method  | `GET`                                      |
| URL     | `/restaurants/:restaurantId/reviews`       |
| Auth    | ❌ Not required                            |
| Screen  | Restaurant Details                         |

**Query Params**

| Param  | Type   | Default | Description    |
| ------ | ------ | ------- | -------------- |
| `page` | number | 1       | Pagination     |
| `limit`| number | 10      | Items per page |

**Response (200)**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "userName": "Priya M.",
      "userAvatar": "PM",
      "rating": 5,
      "text": "The biryani was absolutely divine! Perfect blend of spices.",
      "photos": [],
      "date": "2 days ago",
      "createdAt": "2026-07-25T14:30:00Z"
    }
  ],
  "pagination": { "page": 1, "limit": 10, "total": 3, "hasMore": false }
}
```

---

### 12.2 Submit Review

| Field   | Value                                      |
| ------- | ------------------------------------------ |
| Method  | `POST`                                     |
| URL     | `/restaurants/:restaurantId/reviews`       |
| Auth    | ✅ Required                                |
| Screen  | Write Review                               |

**Headers** — `Content-Type: multipart/form-data` (when uploading photos)

**Payload**

```json
{
  "orderId": "FG-28471",
  "rating": 4,
  "text": "The biryani was excellent! Perfect amount of spice.",
  "photos": ["<binary file 1>", "<binary file 2>"]
}
```

**Response (201)**

```json
{
  "success": true,
  "data": {
    "id": 4,
    "rating": 4,
    "text": "The biryani was excellent! Perfect amount of spice.",
    "photos": [
      "https://cdn.foodiego.com/reviews/r4_1.jpg"
    ],
    "date": "Just now"
  },
  "message": "Thanks for your review! 🎉"
}
```

---

## API Summary Table

| #    | Method   | Endpoint                              | Auth | Screen                 |
| ---- | -------- | ------------------------------------- | ---- | ---------------------- |
| 1.1  | POST     | `/auth/send-otp`                      | ❌   | Login                  |
| 1.2  | POST     | `/auth/verify-otp`                    | ❌   | OTP                    |
| 1.3  | POST     | `/auth/resend-otp`                    | ❌   | OTP                    |
| 1.4  | POST     | `/auth/google`                        | ❌   | Login                  |
| 1.5  | POST     | `/auth/refresh`                       | ❌   | Auto                   |
| 1.6  | POST     | `/auth/logout`                        | ✅   | Profile                |
| 2.1  | GET      | `/user/profile`                       | ✅   | Profile                |
| 2.2  | PATCH    | `/user/profile`                       | ✅   | Profile Edit           |
| 2.3  | PATCH    | `/user/notification-prefs`            | ✅   | Profile                |
| 3.1  | GET      | `/user/addresses`                     | ✅   | Checkout               |
| 3.2  | POST     | `/user/addresses`                     | ✅   | Checkout               |
| 3.3  | PATCH    | `/user/addresses/:id`                 | ✅   | Checkout               |
| 3.4  | DELETE   | `/user/addresses/:id`                 | ✅   | Checkout               |
| 4.1  | GET      | `/home/feed`                          | ⚪   | Home                   |
| 5.1  | GET      | `/restaurants`                        | ⚪   | Restaurant Listing     |
| 5.2  | GET      | `/restaurants/:id`                    | ⚪   | Restaurant Details     |
| 6.1  | GET      | `/dishes/:id`                         | ⚪   | Food Details           |
| 7.1  | GET      | `/search?q=`                          | ⚪   | Search                 |
| 7.2  | GET      | `/search/trending`                    | ❌   | Search                 |
| 8.1  | GET      | `/cart`                               | ✅   | Cart                   |
| 8.2  | POST     | `/cart/items`                         | ✅   | Food Details           |
| 8.3  | PATCH    | `/cart/items/:id`                     | ✅   | Cart                   |
| 8.4  | DELETE   | `/cart/items/:id`                     | ✅   | Cart                   |
| 8.5  | POST     | `/cart/apply-coupon`                  | ✅   | Cart                   |
| 8.6  | DELETE   | `/cart/coupon`                        | ✅   | Cart                   |
| 9.1  | POST     | `/orders`                             | ✅   | Checkout               |
| 9.2  | GET      | `/orders`                             | ✅   | My Orders              |
| 9.3  | GET      | `/orders/:id`                         | ✅   | Order Details          |
| 9.4  | POST     | `/orders/:id/reorder`                 | ✅   | My Orders              |
| 10.1 | GET      | `/wishlist`                           | ✅   | Wishlist               |
| 10.2 | POST     | `/wishlist`                           | ✅   | Home, Details          |
| 10.3 | DELETE   | `/wishlist/:type/:id`                 | ✅   | Wishlist               |
| 11.1 | GET      | `/notifications`                      | ✅   | Notifications          |
| 11.2 | PATCH    | `/notifications/:id/read`             | ✅   | Notifications          |
| 11.3 | PATCH    | `/notifications/read-all`             | ✅   | Notifications          |
| 12.1 | GET      | `/restaurants/:id/reviews`            | ❌   | Restaurant Details     |
| 12.2 | POST     | `/restaurants/:id/reviews`            | ✅   | Write Review           |

> ✅ = Required | ⚪ = Optional (personalised if logged in) | ❌ = Not required
