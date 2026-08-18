<?php
/**
 * Payment Modal Component
 * 
 * Usage:
 * include 'partials/payment_modal.php';
 * 
 * Then trigger with JavaScript:
 * openPaymentModal(planName, amount);
 */
?>

<!-- Payment Processing Modal -->
<div id="paymentModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h2>Payment Processing</h2>
      <button type="button" class="modal-close" onclick="closePaymentModal()">×</button>
    </div>

    <div class="modal-body">
      <div style="margin-bottom:24px;padding:16px;background:#1a1814;border:1px solid var(--line);border-radius:4px;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
          <span style="color:var(--concrete-mid);font-size:0.9rem;">Membership Plan:</span>
          <span id="paymentPlanName" style="color:var(--chalk);font-weight:bold;">Standard</span>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;">
          <span style="color:var(--concrete-mid);font-size:0.9rem;">Amount Due:</span>
          <span id="paymentAmount" style="color:var(--plate-yellow);font-size:1.4rem;font-weight:bold;">₱0</span>
        </div>
      </div>

      <form id="paymentForm">
        <div class="form-group full" style="margin-bottom:16px;">
          <label for="cardName">Cardholder Name *</label>
          <input type="text" id="cardName" name="cardName" required placeholder="Full Name">
        </div>

        <div class="form-group full" style="margin-bottom:16px;">
          <label for="cardNumber">Card Number *</label>
          <input type="text" id="cardNumber" name="cardNumber" required placeholder="1234 5678 9012 3456" maxlength="19">
        </div>

        <div class="form-grid" style="margin-bottom:16px;">
          <div class="form-group">
            <label for="expiry">Expiry Date (MM/YY) *</label>
            <input type="text" id="expiry" name="expiry" required placeholder="12/25" maxlength="5">
          </div>
          
          <div class="form-group">
            <label for="cvv">CVV *</label>
            <input type="text" id="cvv" name="cvv" required placeholder="123" maxlength="4">
          </div>
        </div>

        <div class="alert error" id="paymentError">
          Payment processing failed. Please check your card details.
        </div>

        <div class="alert success" id="paymentSuccess">
          Payment successful! Welcome to Sonier's Fitness Gym.
        </div>

        <div style="display:flex;gap:12px;">
          <button type="button" class="btn secondary" onclick="closePaymentModal()" style="flex:1;">Cancel</button>
          <button type="submit" class="btn" style="flex:1;" id="processPaymentBtn">Process Payment</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// ════════════════════════════════════════════════
// PAYMENT MODAL FUNCTIONS
// ════════════════════════════════════════════════

const paymentModal = document.getElementById('paymentModal');
const paymentForm = document.getElementById('paymentForm');

function openPaymentModal(planName = 'Standard', amount = '₱0', memberName = '') {
  document.getElementById('paymentPlanName').textContent = planName;
  document.getElementById('paymentAmount').textContent = amount;
  if (memberName) {
    document.getElementById('cardName').value = memberName;
  }
  paymentModal.classList.add('active');
}

function closePaymentModal() {
  paymentModal.classList.remove('active');
  document.getElementById('paymentError').classList.remove('active');
  document.getElementById('paymentSuccess').classList.remove('active');
  paymentForm.reset();
}

// Payment form submission
paymentForm.addEventListener('submit', function(e) {
  e.preventDefault();
  
  const cardNumber = document.getElementById('cardNumber').value.trim();
  const expiry = document.getElementById('expiry').value.trim();
  const cvv = document.getElementById('cvv').value.trim();

  document.getElementById('paymentError').classList.remove('active');

  // Basic validation
  if (!cardNumber || !expiry || !cvv) {
    document.getElementById('paymentError').classList.add('active');
    return;
  }

  // Simulate payment processing
  const processPaymentBtn = document.getElementById('processPaymentBtn');
  processPaymentBtn.disabled = true;
  processPaymentBtn.textContent = 'Processing...';

  setTimeout(() => {
    // Simulate success
    document.getElementById('paymentSuccess').classList.add('active');
    
    setTimeout(() => {
      alert('Payment successful! Welcome to Sonier\'s Fitness Gym.');
      window.location.href = '/';
    }, 2000);
  }, 2000);
});

// Card formatting
document.getElementById('cardNumber').addEventListener('input', function(e) {
  let value = e.target.value.replace(/\s+/g, '');
  let formattedValue = value.replace(/(\d{4})/g, '$1 ').trim();
  e.target.value = formattedValue;
});

document.getElementById('expiry').addEventListener('input', function(e) {
  let value = e.target.value.replace(/\D/g, '');
  if (value.length >= 2) {
    value = value.slice(0, 2) + '/' + value.slice(2, 4);
  }
  e.target.value = value;
});

// Prevent non-numeric input on CVV
document.getElementById('cvv').addEventListener('input', function(e) {
  e.target.value = e.target.value.replace(/\D/g, '');
});

// Close modal when clicking outside
paymentModal.addEventListener('click', function(e) {
  if (e.target === paymentModal) {
    closePaymentModal();
  }
});
</script>
