# Sonier's Fitness Gym - Implementation Guide

## 📋 Project Structure Overview

This guide walks through the new unified footer, signup page, and payment modal implementation.

---

## 1️⃣ Unified Footer (All Pages)

### Location
- **Template**: `app/Views/partials/footer.php`
- **Unified HTML**: `soniershtml/footer-unified.html`

### Features
✅ Consistent styling across all pages  
✅ Brand logo with yellow dot  
✅ Copyright and Staff Login link  
✅ Responsive mobile design  
✅ Matches design system colors

### How to Apply to HTML Pages

For **soniershtml** folder pages, replace the existing footer code:

**OLD CODE (Remove):**
```html
<footer class="site-footer" style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S</div>
  </div>
</footer>
```

**NEW CODE (Add):**

Include the unified footer component in your style block:

```html
<style>
  /* ... existing styles ... */
  
  /* Add this section from footer-unified.html */
  .site-footer {
    padding: 50px 0 40px;
    border-top: 1px solid var(--line);
    background: var(--concrete-dark);
    margin-top: auto;
  }

  .site-footer .nav-inner {
    max-width: 1120px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 0 28px;
  }

  .site-footer .brand {
    font-family: 'Anton', sans-serif;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .site-footer .brand .dot {
    width: 9px;
    height: 9px;
    background: var(--plate-yellow);
    border-radius: 50%;
    display: inline-block;
  }

  .site-footer .fine {
    font-family: 'JetBrains Mono', monospace;
    font-size: 0.68rem;
    color: var(--concrete-mid);
    letter-spacing: 0.05em;
    text-align: right;
  }

  .site-footer .fine a {
    text-decoration: none;
    color: inherit;
  }

  @media (max-width: 768px) {
    .site-footer .nav-inner {
      flex-direction: column;
      text-align: center;
      gap: 12px;
    }

    .site-footer .fine {
      text-align: center;
    }
  }
</style>
```

Then update the footer HTML:

```html
<footer class="site-footer">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S · <a href="#" style="opacity:0.7;transition:opacity 0.2s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0.7'">Staff Login</a></div>
  </div>
</footer>
```

---

## 2️⃣ Signup Page with Account Creation

### Location
- **CodeIgniter View**: `app/Views/signup.php`
- **Template**: `app/Views/layout.php`

### Features
✅ Full account creation form  
✅ Personal information (name, email, phone)  
✅ Account credentials (username, password)  
✅ Membership plan selection (Monthly/Quarterly/Annual)  
✅ Form validation  
✅ Direct payment modal integration  

### Pages Available
- **Homepage**: `http://localhost/` (navigation point)
- **Signup**: `http://localhost/signup`
- **Login**: `http://localhost/login`

### Form Fields
```
Personal Information:
  - First Name
  - Last Name
  - Email Address
  - Phone Number

Account Credentials:
  - Username
  - Password
  - Confirm Password

Membership Plan Selection:
  - Monthly (₱999/month)
  - Quarterly (₱2,499/3 months)
  - Annual (₱9,999/year)

Agreement:
  - Terms of Service & Privacy Policy
```

### Validation Rules
- All fields required
- Password must match confirmation
- Must select a membership plan
- Must agree to terms
- Shows error alerts if validation fails

---

## 3️⃣ Payment Processing Modal

### Standalone Component
- **Location**: `app/Views/partials/payment_modal.php`
- **Integrated in**: `app/Views/signup.php`

### Features
✅ Professional payment form  
✅ Displays plan name and amount due  
✅ Card number formatting (spaces every 4 digits)  
✅ Expiry date formatting (MM/YY)  
✅ CVV validation (numeric only)  
✅ Success/error feedback  
✅ Close button and outside-click dismissal  

### Payment Form Fields
```
- Cardholder Name (auto-filled from signup)
- Card Number (16 digits, formatted)
- Expiry Date (MM/YY format)
- CVV (3-4 digits)
```

### Usage in Other Pages

To include the payment modal in other pages:

```php
<?php include 'partials/payment_modal.php'; ?>
```

Then trigger it with JavaScript:

```javascript
// Basic usage
openPaymentModal();

// With custom data
openPaymentModal('Monthly (₱999)', '₱999', 'Juan Dela Cruz');

// Close the modal
closePaymentModal();
```

---

## 📁 File Structure

```
app/Views/
  ├── signup.php              ← Account creation page
  ├── layout.php              ← Master template
  ├── partials/
  │   ├── footer.php          ← Reusable footer
  │   └── payment_modal.php   ← Reusable payment modal
  ├── login.php
  ├── landing.php
  └── ... other views

soniershtml/
  ├── footer-unified.html     ← Footer template for HTML pages
  ├── homepage.html           ← Apply unified footer here
  ├── admin-homepage.html     ← Apply unified footer here
  ├── membership-plans.html   ← Apply unified footer here
  └── ... other HTML pages

public/
  ├── css/
  ├── js/
  └── ... assets
```

---

## 🎨 Design System

### Color Palette
```
--concrete-dark:  #26241f   (Dark background)
--concrete-mid:   #726b5e   (Mid-tone text)
--chalk:          #eee7d7   (Light text)
--plate-yellow:   #f0b429   (Primary accent)
--rust:           #b6402e   (Danger/secondary)
--line:           rgba(238,231,215,0.14)  (Borders)
```

### Typography
```
Headers (h1, h2, h3):    'Oswald', sans-serif
Body Text:               'Work Sans', sans-serif
Monospace/Labels:        'JetBrains Mono', monospace
Brand:                   'Anton', sans-serif
```

---

## 🚀 Quick Start

### For CodeIgniter Views:
1. ✅ Footer partial created at `app/Views/partials/footer.php`
2. ✅ Master layout ready at `app/Views/layout.php`
3. ✅ Signup page complete at `app/Views/signup.php`
4. ✅ Payment modal ready at `app/Views/partials/payment_modal.php`

### For Static HTML Pages:
1. Copy footer styles from `soniershtml/footer-unified.html`
2. Replace footer in each HTML page
3. Test responsive design on mobile

---

## ✨ Features Implemented

### Signup Page Flow
1. User fills account creation form
2. Form validates all fields
3. Shows success message
4. Opens payment modal automatically
5. User enters card details
6. Payment processes (simulated)
7. Success page and redirect

### Payment Modal Features
- Automatic cardholder name population
- Real-time card number formatting
- Expiry date validation (MM/YY)
- CVV numeric validation
- Processing state feedback
- Error/success alerts
- Click-outside dismissal
- Cancel button option

---

## 📝 Notes

- All forms include comprehensive validation
- Payment processing is simulated (can be integrated with real gateway)
- Mobile responsive design included
- Consistent with existing Sonier's brand design
- Uses CSS custom properties (variables) for easy theme updates

---

## Next Steps

1. **Update all HTML pages** with unified footer
2. **Connect signup form** to database
3. **Integrate payment gateway** (Stripe/PayPal)
4. **Add user authentication** to CodeIgniter
5. **Create member dashboard** pages

---

**Created**: 2026-08-13  
**Version**: 1.0  
**Framework**: CodeIgniter 4
