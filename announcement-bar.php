<?php

/**
 * Plugin Name:  Announcement Bar
 * Description: Lightweight, customizable announcement bar for WordPress. Display a site‑wide message at the top of your site with an optional CTA button, color controls, and a dismiss button. Responsive and accessible.
 * Version: 1.0
 * Author: Khaled Heakal
 */
//to prevent direct access to the file
if (!defined('ABSPATH')) {
    exit;
}

//to add menu page in admin panel
add_action('admin_menu', function () {
    add_menu_page(
        'Announcement Bar',
        'Announcement Bar',
        'manage_options',
        'announcement_bar',
        'announcement_bar_settings_page',
        'dashicons-megaphone',
        20
    );
});


//to save data in database (WP_options table)
add_action('admin_init', function () {
    register_setting('announcement_bar_settings', 'ann_text');
    register_setting('announcement_bar_settings', 'ann_btn_text');
    register_setting('announcement_bar_settings', 'ann_btn_link');
    register_setting('announcement_bar_settings', 'ann_bg');
    register_setting('announcement_bar_settings', 'ann_color');
    register_setting('announcement_bar_settings', 'ann_close_btn');
});


function announcement_bar_settings_page(){
    ?>
    <div class="wrap">
        <h1>إعدادات شريط الإعلان</h1>

        <form method="post" action="options.php">
            <?php
                settings_fields('announcement_bar_settings');
                do_settings_sections('announcement_bar_settings');
            ?>

            <table class="form-table">

                <tr>
                    <th>نص الإعلان:</th>
                    <td>
                        <input type="text" name="ann_text"
                               value="<?php echo esc_attr(get_option('ann_text')); ?>"
                               class="regular-text">
                    </td>
                </tr>

                <tr>
                    <th>نص الزر:</th>
                    <td>
                        <input type="text" name="ann_btn_text"
                               value="<?php echo esc_attr(get_option('ann_btn_text')); ?>"
                               class="regular-text">
                    </td>
                </tr>

                <tr>
                    <th>رابط الزر:</th>
                    <td>
                        <input type="text" name="ann_btn_link"
                               value="<?php echo esc_attr(get_option('ann_btn_link')); ?>"
                               class="regular-text">
                    </td>
                </tr>

                <tr>
                    <th>لون الخلفية:</th>
                    <td>
                        <input type="color" name="ann_bg"
                               value="<?php echo esc_attr(get_option('ann_bg', '#ff6600')); ?>">
                    </td>
                </tr>

                <tr>
                    <th>لون النص:</th>
                    <td>
                        <input type="color" name="ann_color"
                               value="<?php echo esc_attr(get_option('ann_color', '#ffffff')); ?>">
                    </td>
                </tr>

                <tr>
                    <th>إظهار زر الإغلاق؟</th>
                    <td>
                        <input type="checkbox" name="ann_close_btn" value="1"
                               <?php checked(get_option('ann_close_btn'), 1); ?>>
                    </td>
                </tr>

            </table>

            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}


add_action('wp_body_open', function(){
$ann_text = get_option('ann_text');
if( !$ann_text ) return;//if no text, return nothing

$ann_btn_text = get_option('ann_btn_text');
$ann_btn_link = get_option('ann_btn_link');
$ann_bg = get_option('ann_bg');
$ann_color = get_option('ann_color');
$ann_close_btn = get_option('ann_close_btn');

?>
<div id="announcement-ann-bar" class="announcement-ann-bar" style="background-color: <?php echo $ann_bg; ?>; color: <?php echo $ann_color; ?>;">
    <span><?php echo $ann_text; ?></span>
    <?php if($ann_btn_text && $ann_btn_link): ?>
        <a href="<?php echo $ann_btn_link; ?>" class="announcement-bar-btn"><?php echo $ann_btn_text;?></a>
        <?php endif;?>
        <?php if($ann_close_btn): ?>
            <button class="announcement-bar-close" type="button" aria-label="<?php esc_attr_e('Close announcement', 'announcement-bar'); ?>" title="<?php esc_attr_e('Close', 'announcement-bar'); ?>">×</button>
        <?php endif;?>
    </div>
    <script>
        (function(){
            var bar = document.getElementById('announcement-ann-bar');
            if(!bar) return;
            var closeBtn = bar.querySelector('.announcement-bar-close');
            if(!closeBtn) return;
            closeBtn.addEventListener('click', function(){
                bar.style.display = 'none';
            });
        })();
        </script>
<?php
});

add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style('announcement-bar-style', plugin_dir_url(__FILE__) . 'assets/style.css');
});


