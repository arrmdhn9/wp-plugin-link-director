<?php
class WPSR_Template {
    public function __construct() {
        add_action('init', [$this, 'add_rule']);
        add_filter('query_vars', function($v){ $v[] = 'wpsr_page'; return $v; });
        add_action('template_redirect', [$this, 'render_bridge']);
    }

    public function add_rule() {
        $slug = get_option('wpsr_slug', 'visit');
        add_rewrite_rule("^$slug/?$", 'index.php?wpsr_page=1', 'top');
    }

    public function render_bridge() {
        if (get_query_var('wpsr_page')) {
            $hash = $_GET['hash'] ?? '';
            $salt = get_option('wpsr_salt', 'SECURE_SALT_99');
            $url = strrev(str_replace($salt, "", base64_decode($hash)));

            if (!filter_var($url, FILTER_VALIDATE_URL)) { wp_redirect(home_url()); exit; }

            // Ambil setting kustom
            $title = get_option('wpsr_text_title', 'Your Link is Almost Ready');
            $desc  = get_option('wpsr_text_desc', 'Please wait while we are processing your link.');
            $btn_t = get_option('wpsr_text_btn', 'Continue to Destination');
            $ad_t  = get_option('wpsr_ad_top');
            $ad_b  = get_option('wpsr_ad_bottom');
            $timer = get_option('wpsr_timer', 10);

            get_header(); 
            ?>
            <div style="padding: 60px 20px; display: flex; justify-content: center; align-items: center;">
                <div style="max-width: 700px; width: 100%; padding: 40px; border-radius: 15px; text-align: center; border: 1px solid rgba(128,128,128,0.2);">
                    
                    <h2 style="margin-bottom: 10px;"><?php echo esc_html($title); ?></h2>
                    <p style="opacity: 0.8;"><?php echo esc_html($desc); ?></p>

                    <!-- Iklan Atas: Hanya muncul jika ada isinya -->
                    <?php if (!empty($ad_t)) : ?>
                        <div style="margin: 30px 0; min-height: 100px;"><?php echo $ad_t; ?></div>
                    <?php endif; ?>

                    <div id="wpsr-wait">
                        <div style="font-size: 48px; font-weight: bold; margin: 20px 0; color: #ff4757;" id="wpsr-timer"><?php echo $timer; ?></div>
                        <p>seconds remaining...</p>
                    </div>

                    <div id="wpsr-btn" style="display: none; margin-top: 20px;">
                        <a href="<?php echo esc_url($url); ?>" class="button button-primary" style="padding: 15px 40px; font-size: 18px; font-weight: bold; border-radius: 30px; text-decoration: none;">
                            <?php echo esc_html($btn_t); ?> &raquo;
                        </a>
                    </div>

                    <!-- Iklan Bawah: Hanya muncul jika ada isinya -->
                    <?php if (!empty($ad_b)) : ?>
                        <div style="margin: 30px 0; min-height: 100px;"><?php echo $ad_b; ?></div>
                    <?php endif; ?>

                </div>
            </div>

            <script>
                (function() {
                    var count = <?php echo $timer; ?>;
                    var interval = setInterval(function() {
                        count--;
                        document.getElementById('wpsr-timer').innerHTML = count;
                        if (count <= 0) {
                            clearInterval(interval);
                            document.getElementById('wpsr-wait').style.display = 'none';
                            document.getElementById('wpsr-btn').style.display = 'block';
                        }
                    }, 1000);
                })();
            </script>
            <?php 
            get_footer(); 
            exit; 
        }
    }
}