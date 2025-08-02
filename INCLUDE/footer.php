</div>
<script>
  const toggleBtn = document.getElementById('adminDropdown');
  const dropdownMenu = document.getElementById('dropdownMenu');

  toggleBtn.addEventListener('click', () => {
    dropdownMenu.style.display =
      dropdownMenu.style.display === 'block' ? 'none' : 'block';
  });

  // Close the dropdown when clicking outside
  document.addEventListener('click', (event) => {
    if (!toggleBtn.contains(event.target) && !dropdownMenu.contains(event.target)) {
      dropdownMenu.style.display = 'none';
    }
  });
</script>

</body>
</html>