    <!-- Core JavaScript -->
    <script src="<?php echo $base_url; ?>/js/jquery-3.3.1.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/jquery-migrate-3.0.1.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/jquery-ui.js"></script>
    <script src="<?php echo $base_url; ?>/js/popper.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/bootstrap.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/owl.carousel.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/jquery.stellar.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/jquery.countdown.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/bootstrap-datepicker.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/jquery.easing.1.3.js"></script>
    <script src="<?php echo $base_url; ?>/js/aos.js"></script>
    <script src="<?php echo $base_url; ?>/js/jquery.fancybox.min.js"></script>
    <script src="<?php echo $base_url; ?>/js/jquery.sticky.js"></script>
    <script src="<?php echo $base_url; ?>/js/main.js"></script>
    
    <!-- Chatbot -->
    <script src="<?php echo $base_url; ?>/js/chatbot.js"></script>

    <?php if (isset($additional_js)): ?>
        <?php foreach ($additional_js as $js): ?>
            <script src="<?php echo $base_url . $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html> 