
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script>
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const mainContent = document.querySelector('.flex-fill');

  if (window.innerWidth < 768) {
    if (sidebar.style.left === '-250px' || sidebar.style.left === '') {
      sidebar.style.left = '0';
      mainContent.style.marginLeft = '250px';
    } else {
      sidebar.style.left = '-250px';
      mainContent.style.marginLeft = '0';
    }
  }
}

// Close sidebar on mobile when clicking outside
document.addEventListener('click', function(event) {
  const sidebar = document.getElementById('sidebar');
  const toggleBtn = document.querySelector('button[onclick="toggleSidebar()"]');

  if (window.innerWidth < 768 &&
      !sidebar.contains(event.target) &&
      event.target !== toggleBtn) {
    sidebar.style.left = '-250px';
    document.querySelector('.flex-fill').style.marginLeft = '0';
  }
});

// Initialize sidebar state on load
document.addEventListener('DOMContentLoaded', function() {
  if (window.innerWidth < 768) {
    document.getElementById('sidebar').style.left = '-250px';
    document.querySelector('.flex-fill').style.marginLeft = '0';
  }
});
</script>

</body>
</html>
