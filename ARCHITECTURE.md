# PhonePe Payment Gateway Integration - Architecture

## System Overview

```
┌─────────────────────────────────────────────────────────────────┐
│                     PhonePe Payment Gateway                      │
│                      PHP SDK Integration                         │
└─────────────────────────────────────────────────────────────────┘

┌──────────────┐         ┌──────────────┐         ┌──────────────┐
│   Customer   │         │  Your Server │         │   PhonePe    │
│   Browser    │         │     (PHP)    │         │    Server    │
└──────┬───────┘         └──────┬───────┘         └──────┬───────┘
       │                        │                        │
       │                        │                        │
```

## Payment Flow Diagram

```
Customer                 Your Application              PhonePe
   │                           │                          │
   │  1. Visit website         │                          │
   ├──────────────────────────>│                          │
   │                           │                          │
   │  2. Display payment form  │                          │
   │<──────────────────────────┤                          │
   │                           │                          │
   │  3. Submit payment        │                          │
   ├──────────────────────────>│                          │
   │     (amount, details)     │                          │
   │                           │                          │
   │                           │  4. Create payment       │
   │                           │  request (SDK)           │
   │                           ├─────────────────────────>│
   │                           │                          │
   │                           │  5. Return redirect URL  │
   │                           │<─────────────────────────┤
   │                           │                          │
   │  6. Redirect to PhonePe   │                          │
   │<──────────────────────────┤                          │
   │                           │                          │
   │  7. PhonePe payment page  │                          │
   ├─────────────────────────────────────────────────────>│
   │                           │                          │
   │  8. Complete payment      │                          │
   │     (UPI/Card/Wallet)     │                          │
   ├──────────────────────────────────────────────────────┤
   │                           │                          │
   │                           │  9. Webhook callback     │
   │                           │<─────────────────────────┤
   │                           │     (payment status)     │
   │                           │                          │
   │                           │  10. Acknowledge (200)   │
   │                           ├─────────────────────────>│
   │                           │                          │
   │  11. Redirect to success  │                          │
   │<──────────────────────────────────────────────────────┤
   │                           │                          │
   │  12. Display status       │                          │
   │<──────────────────────────┤                          │
   │                           │                          │
   │                           │  13. Check order status  │
   │                           ├─────────────────────────>│
   │                           │                          │
   │                           │  14. Return status       │
   │                           │<─────────────────────────┤
   │                           │                          │
   │  15. Show final status    │                          │
   │<──────────────────────────┤                          │
   │                           │                          │
```

## File Structure & Responsibilities

```
PHPSDK/
│
├── 🎨 FRONTEND (User Interface)
│   │
│   ├── index.php
│   │   ├── Display payment form
│   │   ├── Collect customer details
│   │   ├── Client-side validation
│   │   └── Submit to process_payment.php
│   │
│   └── success.php
│       ├── Display payment status
│       ├── Fetch order details
│       └── Show transaction info
│
├── ⚙️ BACKEND (Business Logic)
│   │
│   ├── process_payment.php
│   │   ├── Validate form data
│   │   ├── Initialize PhonePe SDK
│   │   ├── Create payment request
│   │   ├── Generate order ID
│   │   ├── Log payment initiation
│   │   └── Redirect to PhonePe
│   │
│   ├── callback.php (Webhook Handler)
│   │   ├── Receive PhonePe callback
│   │   ├── Verify callback signature
│   │   ├── Extract payment status
│   │   ├── Update database
│   │   ├── Log callback
│   │   └── Return HTTP 200
│   │
│   ├── check_status.php (API)
│   │   ├── Accept order ID
│   │   ├── Call PhonePe status API
│   │   ├── Return JSON response
│   │   └── Handle errors
│   │
│   ├── refund.php
│   │   ├── Process refund requests
│   │   ├── Create refund via SDK
│   │   ├── Log refund
│   │   └── Return refund ID
│   │
│   └── check_refund_status.php
│       ├── Check refund status
│       └── Return refund details
│
├── 🧪 TESTING & UTILITIES
│   │
│   ├── test.php
│   │   ├── Environment checks
│   │   ├── File structure validation
│   │   ├── Configuration status
│   │   └── Quick action buttons
│   │
│   └── view_logs.php
│       ├── Read log files
│       └── Display logs
│
├── ⚙️ CONFIGURATION
│   │
│   ├── composer.json
│   │   ├── Dependencies
│   │   ├── PhonePe SDK
│   │   ├── Dotenv
│   │   └── JsonMapper
│   │
│   ├── .env
│   │   ├── CLIENT_ID
│   │   ├── CLIENT_SECRET
│   │   ├── CLIENT_VERSION
│   │   └── URLs
│   │
│   └── .env.example
│       └── Template configuration
│
├── 📝 LOGS
│   └── logs/
│       ├── payments.log
│       ├── callback.log
│       └── refunds.log
│
└── 📚 DOCUMENTATION
    ├── README.md
    ├── QUICKSTART.md
    ├── ARCHITECTURE.md (this file)
    └── install.sh
```

## Data Flow

### 1. Payment Initiation
```
User Input → Validation → SDK Request → PhonePe → Redirect URL
```

### 2. Payment Completion
```
PhonePe Page → User Action → Webhook → Your Server → Database Update
```

### 3. Status Check
```
User Request → Your Server → PhonePe API → Response → Display
```

## Component Interactions

```
┌──────────────────────────────────────────────────────────────┐
│                     Your Application                          │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐          │
│  │   Web UI    │  │   Backend   │  │   Database  │          │
│  │             │  │             │  │             │          │
│  │ index.php   │  │ process.php │  │   Orders    │          │
│  │ success.php │  │ callback.php│  │   Logs      │          │
│  │ test.php    │  │ status.php  │  │             │          │
│  └──────┬──────┘  └──────┬──────┘  └──────┬──────┘          │
│         │                │                 │                 │
│         └────────────────┴─────────────────┘                 │
│                          │                                    │
└──────────────────────────┼────────────────────────────────────┘
                           │
                           │  PhonePe SDK
                           │  (composer package)
                           │
┌──────────────────────────┼────────────────────────────────────┐
│                          │                                    │
│               ┌──────────▼──────────┐                         │
│               │  PhonePe Gateway    │                         │
│               │                     │                         │
│               │  • Payment APIs     │                         │
│               │  • Status APIs      │                         │
│               │  • Refund APIs      │                         │
│               │  • Webhooks         │                         │
│               └─────────────────────┘                         │
│                   PhonePe Server                              │
└───────────────────────────────────────────────────────────────┘
```

## Security Architecture

```
┌────────────────────────────────────────────────────────────┐
│                   Security Layers                           │
├────────────────────────────────────────────────────────────┤
│                                                             │
│  1. HTTPS/SSL                                              │
│     └─> Encrypted communication                            │
│                                                             │
│  2. Environment Variables (.env)                           │
│     └─> Secure credential storage                          │
│                                                             │
│  3. SDK Signature Verification                             │
│     └─> Webhook authenticity check                         │
│                                                             │
│  4. Input Validation                                       │
│     └─> Form data sanitization                             │
│                                                             │
│  5. CSRF Protection                                        │
│     └─> Prevent cross-site attacks                         │
│                                                             │
│  6. Rate Limiting                                          │
│     └─> Prevent abuse                                      │
│                                                             │
│  7. Logging & Monitoring                                   │
│     └─> Track all transactions                             │
│                                                             │
└────────────────────────────────────────────────────────────┘
```

## API Endpoints

```
┌─────────────────────┬──────────┬────────────────────────┐
│ Endpoint            │ Method   │ Purpose                │
├─────────────────────┼──────────┼────────────────────────┤
│ /                   │ GET      │ Payment form           │
│ index.php           │          │                        │
├─────────────────────┼──────────┼────────────────────────┤
│ process_payment.php │ POST     │ Initiate payment       │
├─────────────────────┼──────────┼────────────────────────┤
│ callback.php        │ POST     │ Receive webhook        │
├─────────────────────┼──────────┼────────────────────────┤
│ success.php         │ GET      │ Payment status page    │
│ ?orderId={id}       │          │                        │
├─────────────────────┼──────────┼────────────────────────┤
│ check_status.php    │ GET      │ Check payment status   │
│ ?orderId={id}       │          │ (JSON API)             │
├─────────────────────┼──────────┼────────────────────────┤
│ refund.php          │ POST     │ Initiate refund        │
├─────────────────────┼──────────┼────────────────────────┤
│ check_refund_       │ GET      │ Check refund status    │
│ status.php          │          │ (JSON API)             │
│ ?refundId={id}      │          │                        │
├─────────────────────┼──────────┼────────────────────────┤
│ test.php            │ GET      │ Test suite             │
├─────────────────────┼──────────┼────────────────────────┤
│ view_logs.php       │ GET      │ View logs              │
│ ?type={type}        │          │                        │
└─────────────────────┴──────────┴────────────────────────┘
```

## Technology Stack

```
┌──────────────────────────────────────────────────────────┐
│                    Technology Stack                       │
├──────────────────────────────────────────────────────────┤
│                                                           │
│  Backend:     PHP 8.2+                                   │
│  SDK:         PhonePe PHP SDK v2.0                       │
│  Dependency:  Composer                                   │
│  Config:      Dotenv                                     │
│  Mapping:     JsonMapper                                 │
│  Frontend:    HTML5, CSS3, JavaScript                    │
│  Server:      PHP Built-in / Apache / Nginx              │
│                                                           │
└──────────────────────────────────────────────────────────┘
```

## Deployment Architecture

```
┌─────────────────────────────────────────────────────────┐
│                   Production Setup                       │
└─────────────────────────────────────────────────────────┘

         Internet
            │
            ▼
    ┌───────────────┐
    │  Load Balancer │
    │  (SSL/HTTPS)   │
    └───────┬───────┘
            │
    ┌───────┴───────┐
    │               │
┌───▼───┐       ┌───▼───┐
│Web    │       │Web    │
│Server │       │Server │
│(PHP)  │       │(PHP)  │
└───┬───┘       └───┬───┘
    │               │
    └───────┬───────┘
            │
    ┌───────▼───────┐
    │   Database    │
    │  (Orders/Logs)│
    └───────────────┘
```

## Error Handling Flow

```
Error Occurs
    │
    ├─> Catch Exception
    │       │
    │       ├─> Log Error
    │       │       │
    │       │       └─> logs/[type].log
    │       │
    │       ├─> User-Friendly Message
    │       │       │
    │       │       └─> Redirect with error
    │       │
    │       └─> Return Error Response
    │               │
    │               └─> JSON with error code
    │
    └─> Monitor & Alert
            │
            └─> Email/SMS notification
```

## Best Practices

1. **Singleton Pattern**: SDK client initialized once
2. **Logging**: All transactions logged
3. **Error Handling**: Try-catch blocks everywhere
4. **Validation**: Server-side validation always
5. **Security**: Environment variables for secrets
6. **Webhooks**: Always verify signatures
7. **Idempotency**: Use unique order IDs
8. **Testing**: Test suite included

## Scalability Considerations

- Use database for order tracking
- Implement caching for status checks
- Queue webhook processing
- Monitor API rate limits
- Use CDN for static assets
- Horizontal scaling with load balancers
- Database replication for reads
- Separate webhook processing service

---

**This architecture is production-ready and follows PhonePe's best practices.**
