<?php
class WPSR_Settings {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
    }

    public function add_menu() {
        add_options_page('Stealth Redirect', 'Stealth Redirect', 'manage_options', 'wpsr-settings', [$this, 'render_page']);
    }

    public function render_page() {
        if (isset($_POST['wpsr_save'])) {
            update_option('wpsr_slug', sanitize_title($_POST['wpsr_slug']));
            update_option('wpsr_salt', sanitize_text_field($_POST['wpsr_salt']));
            update_option('wpsr_timer', absint($_POST['wpsr_timer']));
            update_option('wpsr_ad_top', $_POST['wpsr_ad_top']);
            update_option('wpsr_ad_bottom', $_POST['wpsr_ad_bottom']);
            update_option('wpsr_text_title', sanitize_text_field($_POST['wpsr_text_title']));
            update_option('wpsr_text_desc', sanitize_text_field($_POST['wpsr_text_desc']));
            update_option('wpsr_text_btn', sanitize_text_field($_POST['wpsr_text_btn']));
            
            flush_rewrite_rules();
            echo '<div class="updated"><p>Settings saved successfully!</p></div>';
        }

        ?>
        <div class="wrap">
            <h1>Stealth Redirector Settings</h1>
            <form method="post">
                <table class="form-table">
                    <tr>
                        <th colspan="2"><h3>Core Settings</h3></th>
                    </tr>
                    <tr>
                        <th>URL Slug</th>
                        <td><input type="text" name="wpsr_slug" value="<?php echo get_option('wpsr_slug', 'visit'); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Secret Salt</th>
                        <td><input type="text" name="wpsr_salt" value="<?php echo get_option('wpsr_salt', 'SECURE_SALT_99'); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th colspan="2"><h3>Content Customization (English)</h3></th>
                    </tr>
                    <tr>
                        <th>Bridge Page Title</th>
                        <td><input type="text" name="wpsr_text_title" value="<?php echo get_option('wpsr_text_title', 'Your Link is Almost Ready'); ?>" class="large-text"></td>
                    </tr>
                    <tr>
                        <th>Description Text</th>
                        <td><input type="text" name="wpsr_text_desc" value="<?php echo get_option('wpsr_text_desc', 'Please wait while we are processing your link.'); ?>" class="large-text"></td>
                    </tr>
                    <tr>
                        <th>Button Text</th>
                        <td><input type="text" name="wpsr_text_btn" value="<?php echo get_option('wpsr_text_btn', 'Continue to Destination'); ?>" class="regular-text"></td>
                    </tr>
                    <tr>
                        <th>Timer (Seconds)</th>
                        <td><input type="number" name="wpsr_timer" value="<?php echo get_option('wpsr_timer', 10); ?>"></td>
                    </tr>
                    <tr>
                        <th colspan="2"><h3>Advertisements (HTML/JS)</h3></th>
                    </tr>
                    <tr>
                        <th>Top Ad Code</th>
                        <td><textarea name="wpsr_ad_top" rows="5" class="large-text"><?php echo esc_textarea(get_option('wpsr_ad_top')); ?></textarea></td>
                    </tr>
                    <tr>
                        <th>Bottom Ad Code</th>
                        <td><textarea name="wpsr_ad_bottom" rows="5" class="large-text"><?php echo esc_textarea(get_option('wpsr_ad_bottom')); ?></textarea></td>
                    </tr>
                </table>
                <input type="submit" name="wpsr_save" class="button button-primary" value="Save All Changes">
            </form>
        </div>
        <?php
    }
}