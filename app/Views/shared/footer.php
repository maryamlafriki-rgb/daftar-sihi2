</div><!-- .content -->
</main>
<script>
// Tab system
document.querySelectorAll('.tab-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const target = btn.dataset.tab;
    document.querySelectorAll('.tab-btn,.tab-content').forEach(el => el.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById(target)?.classList.add('active');
  });
});
// Auto-dismiss flash
setTimeout(() => document.querySelector('.flash')?.remove(), 5000);
</script>
</body>
</html>
