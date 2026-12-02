/**
 * FindIt - Lost & Found Portal
 * Interactive Client Scripts (Pure Vanilla JavaScript)
 * 
 * Developed for MCA Major Project
 */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Mobile Navigation Toggle
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');

  if (navToggle && navLinks) {
    navToggle.addEventListener('click', function () {
      navLinks.classList.toggle('active');
    });

    // Close mobile nav when clicking outside
    document.addEventListener('click', function (e) {
      if (!navToggle.contains(e.target) && !navLinks.contains(e.target)) {
        navLinks.classList.remove('active');
      }
    });
  }

  // 2. Auto-dismiss Flash Alerts
  const alerts = document.querySelectorAll('.alert');
  alerts.forEach(function (alert) {
    const closeBtn = alert.querySelector('.alert-close');
    if (closeBtn) {
      closeBtn.addEventListener('click', function () {
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 250);
      });
    }

    // Auto fade after 7 seconds
    setTimeout(function () {
      if (document.body.contains(alert)) {
        alert.style.transition = 'opacity 0.4s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 400);
      }
    }, 7000);
  });

  // 3. Image Upload Preview (Report Form)
  const imageInput = document.getElementById('itemImageInput');
  const previewContainer = document.getElementById('imagePreviewContainer');
  const previewImg = document.getElementById('imagePreview');
  const removeImageBtn = document.getElementById('removeImageBtn');

  if (imageInput && previewContainer && previewImg) {
    imageInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        // Validate size (max 5MB)
        if (file.size > 5 * 1024 * 1024) {
          alert('Selected image exceeds 5MB size limit. Please choose a smaller file.');
          this.value = '';
          previewContainer.style.display = 'none';
          return;
        }

        // Validate type
        const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!validTypes.includes(file.type)) {
          alert('Please select a valid image file (JPG, PNG, or WebP).');
          this.value = '';
          previewContainer.style.display = 'none';
          return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
          previewImg.src = e.target.result;
          previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(file);
      } else {
        previewContainer.style.display = 'none';
      }
    });

    if (removeImageBtn) {
      removeImageBtn.addEventListener('click', function () {
        imageInput.value = '';
        previewContainer.style.display = 'none';
        previewImg.src = '';
      });
    }
  }

  // 4. Tab Switching Component (Dashboard & Admin)
  const tabButtons = document.querySelectorAll('.tab-btn');
  tabButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const targetId = this.getAttribute('data-tab');
      const parentContainer = this.closest('.tabs-wrapper') || document;

      // Update active state on tab buttons
      parentContainer.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      // Update active state on tab panes
      parentContainer.querySelectorAll('.tab-pane').forEach(pane => {
        if (pane.id === targetId) {
          pane.style.display = 'block';
        } else {
          pane.style.display = 'none';
        }
      });
    });
  });

  // 5. Claim Modal Handler
  const claimModal = document.getElementById('claimModal');
  const openClaimBtn = document.getElementById('openClaimBtn');
  const closeClaimBtns = document.querySelectorAll('.close-claim-modal');

  if (claimModal) {
    if (openClaimBtn) {
      openClaimBtn.addEventListener('click', function () {
        claimModal.classList.add('active');
      });
    }

    closeClaimBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        claimModal.classList.remove('active');
      });
    });

    // Close when clicking background
    claimModal.addEventListener('click', function (e) {
      if (e.target === claimModal) {
        claimModal.classList.remove('active');
      }
    });
  }

  // 6. Client-Side Form Validations
  const reportForm = document.getElementById('reportItemForm');
  if (reportForm) {
    reportForm.addEventListener('submit', function (e) {
      const title = document.getElementById('itemName');
      const category = document.getElementById('itemCategory');
      const location = document.getElementById('itemLocation');
      const date = document.getElementById('itemDate');
      const desc = document.getElementById('itemDescription');

      let hasError = false;
      let firstErrorField = null;

      function checkField(field, condition, message) {
        if (!condition) {
          field.style.borderColor = '#dc2626';
          hasError = true;
          if (!firstErrorField) firstErrorField = field;
        } else {
          field.style.borderColor = '#e2e8f0';
        }
      }

      checkField(title, title.value.trim().length >= 3, 'Title is too short');
      checkField(category, category.value !== '', 'Please select a category');
      checkField(location, location.value.trim().length >= 3, 'Location is required');
      checkField(date, date.value !== '', 'Date is required');
      checkField(desc, desc.value.trim().length >= 10, 'Description should be at least 10 characters');

      if (hasError) {
        e.preventDefault();
        alert('Please fill out all required fields with complete details.');
        if (firstErrorField) firstErrorField.focus();
      }
    });
  }

  // 7. Delete Confirmation Safety
  const deleteForms = document.querySelectorAll('.form-delete-confirm');
  deleteForms.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      const confirmed = confirm('Are you sure you want to permanently delete this listing? This action cannot be undone.');
      if (!confirmed) {
        e.preventDefault();
      }
    });
  });
});

/**
 * Quick-fill demo credentials on login page for viva demonstration
 */
function fillDemoAccount(email, password) {
  const emailInput = document.getElementById('loginEmail');
  const passwordInput = document.getElementById('loginPassword');

  if (emailInput && passwordInput) {
    emailInput.value = email;
    passwordInput.value = password;
    emailInput.focus();
  }
}
