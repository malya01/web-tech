  </main>

  <!-- Global Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <!-- Brand & Project Info -->
        <div class="footer-brand">
          <h4>
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#60A5FA" stroke-width="2.2">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            FindIt – Lost & Found Portal
          </h4>
          <p class="footer-desc">
            A centralized, community-driven college campus portal designed to bridge the gap between lost belongings and their rightful owners.
          </p>
          <p class="footer-desc" style="color: #60a5fa; font-weight: 500; font-size: 0.85rem;">
            MCA Major Project | Web Technologies & Secure Systems
          </p>
        </div>

        <!-- Quick Platform Links -->
        <div class="footer-links">
          <h5>Quick Links</h5>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="browse.php">Browse All Items</a></li>
            <li><a href="report.php?type=lost">Report Lost Item</a></li>
            <li><a href="report.php?type=found">Report Found Item</a></li>
            <li><a href="dashboard.php">Student Dashboard</a></li>
            <li><a href="login.php">Portal Sign In</a></li>
          </ul>
        </div>

        <!-- Campus Categories -->
        <div class="footer-links">
          <h5>Categories</h5>
          <ul>
            <li><a href="browse.php?category=Electronics">Electronics & Chargers</a></li>
            <li><a href="browse.php?category=Documents">IDs & Documents</a></li>
            <li><a href="browse.php?category=Books">Books & Courseware</a></li>
            <li><a href="browse.php?category=Accessories">Wallets, Keys & Bags</a></li>
            <li><a href="browse.php?category=Others">Other Campus Belongings</a></li>
          </ul>
        </div>
      </div>

      <!-- Footer Bottom -->
      <div class="footer-bottom">
        <div>
          &copy; <?php echo date('Y'); ?> FindIt Portal. Built with pure HTML5, CSS3, JavaScript, and PHP.
        </div>
        <div style="color: #64748b;">
          Designed &amp; Developed for MCA Major Project Viva Demonstration
        </div>
      </div>
    </div>
  </footer>

  <!-- Vanilla JavaScript -->
  <script src="assets/js/script.js"></script>
</body>
</html>
