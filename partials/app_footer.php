</div>
</div>
<script>
(function(){
    var btn = document.getElementById('navToggle');
    var sidebar = document.getElementById('sidebar');
    if(btn && sidebar){
        btn.addEventListener('click', function(){
            sidebar.classList.toggle('collapsed');
        });
    }
})();
</script>
<?php include(__DIR__ . '/footer.php'); ?>
