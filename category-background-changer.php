<?php
/**
 * Plugin Name: Category Background Changer
 * Plugin URI: https://github.com/elizarov-n906/category-background-changer
 * Description: Позволяет менять фоновое изображение или цвет сайта в зависимости от рубрики. Гибкая настройка стилей CSS.
 * Version: 2.3.0
 * Author: Elizarov_n906
 * Author URI: https://github.com/elizarov-n906
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: category-background-changer
 */

if (!defined('ABSPATH')) {
    exit;
}

class Category_Background_Changer_Secure {
    
    private $option_name = 'cbc_secure_settings';

    public function __construct() {
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), array($this, 'add_plugin_action_links'));
        add_action('wp_head', array($this, 'output_frontend_styles'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_media_scripts'));
        add_action('send_headers', array($this, 'add_security_headers'));
    }

    public function add_security_headers() {
        if (!is_admin()) {
            header("X-Content-Type-Options: nosniff");
            header("X-Frame-Options: SAMEORIGIN");
        }
    }

    public function register_settings() {
        register_setting(
            'cbc_secure_group',
            $this->option_name,
            array(
                'type'              => 'array',
                'sanitize_callback' => array($this, 'sanitize_and_validate_input'),
                'default'           => array(
                    'mode'          => 'image', 
                    'selector'      => 'body', 
                    'images'        => array(), 
                    'colors'        => array(),
                    'default_image' => 0,
                    'default_color' => '#ffffff',
                    'bg_size'       => 'cover',
                    'bg_position'   => 'center center',
                    'bg_repeat'     => 'no-repeat',
                    'bg_attachment' => 'fixed'
                )
            )
        );
    }

    public function sanitize_and_validate_input($input) {
        $output = array();

        $output['mode'] = isset($input['mode']) && in_array($input['mode'], array('image', 'color')) ? $input['mode'] : 'image';

        $raw_selector = isset($input['selector']) ? trim($input['selector']) : 'body';
        if (preg_match('/^[a-zA-Z0-9\s\.\#\-\_\:\(\)\[\]\=\'\"]+$/', $raw_selector)) {
            $output['selector'] = $raw_selector;
        } else {
            $output['selector'] = 'body';
        }

        $output['images'] = array();
        if (isset($input['images']) && is_array($input['images'])) {
            foreach ($input['images'] as $term_id => $attach_id) {
                $clean_term_id = intval($term_id);
                $clean_attach_id = intval($attach_id);
                if ($clean_attach_id > 0 && wp_attachment_is_image($clean_attach_id)) {
                    $output['images'][$clean_term_id] = $clean_attach_id;
                } elseif ($clean_attach_id === 0) {
                    $output['images'][$clean_term_id] = 0;
                }
            }
        }

        $output['colors'] = array();
        if (isset($input['colors']) && is_array($input['colors'])) {
            foreach ($input['colors'] as $term_id => $color) {
                $clean_color = sanitize_hex_color($color);
                if ($clean_color) {
                    $output['colors'][intval($term_id)] = $clean_color;
                }
            }
        }

        $default_img = isset($input['default_image']) ? intval($input['default_image']) : 0;
        if ($default_img > 0 && wp_attachment_is_image($default_img)) {
            $output['default_image'] = $default_img;
        } else {
            $output['default_image'] = 0;
        }

        $default_color = isset($input['default_color']) ? sanitize_hex_color($input['default_color']) : '#ffffff';
        $output['default_color'] = $default_color ? $default_color : '#ffffff';

        $valid_sizes = array('cover', 'contain', 'auto', '100% 100%', 'initial', 'inherit');
        $output['bg_size'] = isset($input['bg_size']) && in_array($input['bg_size'], $valid_sizes) ? $input['bg_size'] : 'cover';

        $valid_positions = array('center center', 'top left', 'top center', 'top right', 'center left', 'center right', 'bottom left', 'bottom center', 'bottom right');
        $output['bg_position'] = isset($input['bg_position']) && in_array($input['bg_position'], $valid_positions) ? $input['bg_position'] : 'center center';

        $valid_repeats = array('no-repeat', 'repeat', 'repeat-x', 'repeat-y');
        $output['bg_repeat'] = isset($input['bg_repeat']) && in_array($input['bg_repeat'], $valid_repeats) ? $input['bg_repeat'] : 'no-repeat';

        $valid_attachments = array('scroll', 'fixed', 'local');
        $output['bg_attachment'] = isset($input['bg_attachment']) && in_array($input['bg_attachment'], $valid_attachments) ? $input['bg_attachment'] : 'fixed';

        return $output;
    }

    public function add_admin_menu() {
        add_submenu_page(
            'index.php',
            'Настройки фона',
            'Смена фона',
            'manage_options',
            'cbc-secure-settings',
            array($this, 'render_settings')
        );
    }

    public function add_plugin_action_links($links) {
        $settings_link = '<a href="' . esc_url(admin_url('index.php?page=cbc-secure-settings')) . '" style="font-weight: bold;">Настройки</a>';
        array_unshift($links, $settings_link);
        return $links;
    }

    public function enqueue_media_scripts($hook) {
        if ($hook !== 'dashboard_page_cbc-secure-settings') {
            return;
        }
        wp_enqueue_media();
        wp_add_inline_script('jquery', '
            jQuery(document).ready(function($) {
                function updateModeVisibility() {
                    var mode = $("input[name=\"cbc_secure_settings[mode]\"]:checked").val();
                    if (mode === "image") {
                        $(".cbc-images-section").show();
                        $(".cbc-colors-section").hide();
                        $(".cbc-bg-style-image-only").show();
                    } else {
                        $(".cbc-images-section").hide();
                        $(".cbc-colors-section").show();
                        $(".cbc-bg-style-image-only").hide();
                    }
                }

                $("input[name=\"cbc_secure_settings[mode]\"]").on("change", updateModeVisibility);
                updateModeVisibility();

                $(".cbc-upload-btn, .cbc-default-upload-btn").click(function(e) {
                    e.preventDefault();
                    var button = $(this);
                    var isDefault = button.hasClass("cbc-default-upload-btn");
                    var inputField = isDefault ? $("#cbc-default-image-id") : button.closest(".cbc-img-wrapper").find(".cbc-image-id");
                    var previewImg = isDefault ? $("#cbc-default-preview-img") : button.closest(".cbc-img-wrapper").find(".cbc-preview-img");
                    
                    var frame = wp.media({
                        title: "Выберите изображение",
                        button: { text: "Использовать" },
                        library: { type: "image" }
                    });

                    frame.on("select", function() {
                        var attachment = frame.state().get("selection").first().toJSON();
                        inputField.val(attachment.id);
                        previewImg.attr("src", attachment.url).show();
                        if(isDefault) {
                            $(".cbc-default-remove-btn").show();
                        } else {
                            button.siblings(".cbc-remove-btn").show();
                        }
                    });
                    frame.open();
                });

                $(".cbc-remove-btn, .cbc-default-remove-btn").click(function(e) {
                    e.preventDefault();
                    var isDefault = $(this).hasClass("cbc-default-remove-btn");
                    var inputField = isDefault ? $("#cbc-default-image-id") : $(this).closest(".cbc-img-wrapper").find(".cbc-image-id");
                    var previewImg = isDefault ? $("#cbc-default-preview-img") : $(this).closest(".cbc-img-wrapper").find(".cbc-preview-img");
                    
                    inputField.val(0);
                    previewImg.hide();
                    $(this).hide();
                });
            });
        ');
    }

    public function render_settings() {
        if (!current_user_can('manage_options')) return;

        $settings = get_option($this->option_name, array(
            'mode' => 'image', 'selector' => 'body', 'images' => array(), 'colors' => array(),
            'default_image' => 0, 'default_color' => '#ffffff', 'bg_size' => 'cover',
            'bg_position' => 'center center', 'bg_repeat' => 'no-repeat', 'bg_attachment' => 'fixed'
        ));
        
        $mode = esc_attr($settings['mode']);
        $selector = esc_attr($settings['selector']);
        $images = isset($settings['images']) ? $settings['images'] : array();
        $colors = isset($settings['colors']) ? $settings['colors'] : array();
        $default_image = isset($settings['default_image']) ? intval($settings['default_image']) : 0;
        $default_color = isset($settings['default_color']) ? $settings['default_color'] : '#ffffff';
        
        $bg_size = esc_attr($settings['bg_size']);
        $bg_position = esc_attr($settings['bg_position']);
        $bg_repeat = esc_attr($settings['bg_repeat']);
        $bg_attachment = esc_attr($settings['bg_attachment']);
        
        $default_img_url = $default_image ? wp_get_attachment_image_url($default_image, 'thumbnail') : '';
        $categories = get_categories(array('hide_empty' => false));
        ?>
        <div class="wrap elizarov_n906">
            <style>
                .elizarov_n906 { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; }
                .elizarov_n906 .custom-container { max-width: 900px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-top: 20px; border: 1px solid #c3c4c7; }
                .elizarov_n906 h1 { margin-top: 0; font-size: 23px; font-weight: 600; }
                .elizarov_n906 table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                .elizarov_n906 th, .elizarov_n906 td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; vertical-align: middle; }
                .elizarov_n906 th { background: #f6f7f7; font-weight: 600; color: #1d2327; }
                .elizarov_n906 .stats-box { background: #f0f6fc; border: 1px solid #c5d9ed; padding: 15px; border-radius: 4px; margin-top: 20px; }
                .elizarov_n906 .stats-box ul { margin: 10px 0 0 20px; padding: 0; }
                .elizarov_n906 .stats-box li { margin-bottom: 5px; }
                .elizarov_n906 .custom-btn { display: inline-block; padding: 10px 20px; background: #2271b1; color: white !important; text-decoration: none; border-radius: 4px; font-weight: 500; border: none; cursor: pointer; font-size: 14px; margin-top: 20px; transition: background 0.2s; }
                .elizarov_n906 .custom-btn:hover { background: #135e96; }
                .elizarov_n906 .author-footer { margin-top: 40px; color: #666; font-size: 13px; border-top: 1px solid #ddd; padding-top: 10px; }
                .cbc-mode-selector { margin: 0; padding: 10px 0; }
                .cbc-mode-selector label { margin-right: 20px; cursor: pointer; }
                .cbc-img-wrapper { display: flex; align-items: center; gap: 10px; }
                .cbc-preview-img { max-height: 60px; max-width: 100px; border: 1px solid #ccc; display: none; object-fit: cover; }
                .cbc-controls { display: flex; flex-direction: column; gap: 5px; }
                .cbc-remove-btn { color: #d63638; font-size: 12px; text-decoration: underline; cursor: pointer; border: none; background: none; padding: 0; display: <?php echo $default_image ? 'block' : 'none'; ?>; }
                .cbc-color-input { width: 80px; height: 35px; padding: 0; border: 1px solid #8c8f94; border-radius: 4px; cursor: pointer; }
                .cbc-default-block { background: #fff8e5; border: 1px solid #dba617; padding: 20px; border-radius: 6px; margin-top: 20px; }
                .cbc-default-block h3 { margin-top: 0; color: #8a6100; }
                .cbc-style-block { background: #f0f6fc; border: 1px solid #c5d9ed; padding: 20px; border-radius: 6px; margin-top: 20px; }
                .cbc-style-block h3 { margin-top: 0; color: #1d2327; }
                .cbc-style-row { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 15px; }
                .cbc-style-item { flex: 1; min-width: 200px; }
                .cbc-style-item label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 13px; }
                .cbc-style-item select { width: 100%; padding: 5px; border: 1px solid #8c8f94; border-radius: 4px; }
            </style>

            <div class="custom-container">
                <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
                
                <div class="stats-box">
                    <strong>Инструкция:</strong>
                    <ul>
                        <li>Выберите режим: <strong>Изображение</strong> или <strong>Цвет</strong>.</li>
                        <li>Настройте CSS-свойства фона (размер, позиция, фиксация).</li>
                        <li>Укажите CSS-селектор (например: <code>body</code>, <code>body div#outer-wrap</code>).</li>
                        <li>Настройте фон/цвет по умолчанию.</li>
                        <li>Для каждой рубрики можно задать свой фон/цвет — он <strong>перезапишет</strong> дефолтный.</li>
                    </ul>
                </div>

                <form method="post" action="options.php">
                    <?php settings_fields('cbc_secure_group'); ?>
                    
                    <table>
                        <tr>
                            <th scope="row" style="width: 30%;"><label>Режим работы</label></th>
                            <td>
                                <div class="cbc-mode-selector">
                                    <label><input type="radio" name="cbc_secure_settings[mode]" value="image" <?php checked($mode, 'image'); ?>> Изображение</label>
                                    <label><input type="radio" name="cbc_secure_settings[mode]" value="color" <?php checked($mode, 'color'); ?>> Цвет</label>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row"><label for="cbc_selector">CSS селектор цели</label></th>
                            <td>
                                <input type="text" id="cbc_selector" name="cbc_secure_settings[selector]" value="<?php echo esc_attr($selector); ?>" placeholder="body" style="width: 100%; max-width: 400px;" />
                                <p class="description">К какому элементу применять фон.</p>
                            </td>
                        </tr>
                    </table>

                    <div class="cbc-style-block cbc-bg-style-image-only">
                        <h3>Настройки отображения фона (CSS)</h3>
                        <div class="cbc-style-row">
                            <div class="cbc-style-item">
                                <label>Размер (background-size)</label>
                                <select name="cbc_secure_settings[bg_size]">
                                    <option value="cover" <?php selected($bg_size, 'cover'); ?>>Cover (заполнить всё)</option>
                                    <option value="contain" <?php selected($bg_size, 'contain'); ?>>Contain (вместить целиком)</option>
                                    <option value="auto" <?php selected($bg_size, 'auto'); ?>>Auto (оригинал)</option>
                                    <option value="100% 100%" <?php selected($bg_size, '100% 100%'); ?>>Stretch (растянуть)</option>
                                </select>
                            </div>
                            <div class="cbc-style-item">
                                <label>Позиция (background-position)</label>
                                <select name="cbc_secure_settings[bg_position]">
                                    <option value="center center" <?php selected($bg_position, 'center center'); ?>>Центр</option>
                                    <option value="top center" <?php selected($bg_position, 'top center'); ?>>Верх Центр</option>
                                    <option value="bottom center" <?php selected($bg_position, 'bottom center'); ?>>Низ Центр</option>
                                    <option value="center left" <?php selected($bg_position, 'center left'); ?>>Центр Лево</option>
                                    <option value="center right" <?php selected($bg_position, 'center right'); ?>>Центр Право</option>
                                    <option value="top left" <?php selected($bg_position, 'top left'); ?>>Верх Лево</option>
                                    <option value="top right" <?php selected($bg_position, 'top right'); ?>>Верх Право</option>
                                </select>
                            </div>
                        </div>
                        <div class="cbc-style-row">
                            <div class="cbc-style-item">
                                <label>Повторение (background-repeat)</label>
                                <select name="cbc_secure_settings[bg_repeat]">
                                    <option value="no-repeat" <?php selected($bg_repeat, 'no-repeat'); ?>>Не повторять</option>
                                    <option value="repeat" <?php selected($bg_repeat, 'repeat'); ?>>Повторять (XY)</option>
                                    <option value="repeat-x" <?php selected($bg_repeat, 'repeat-x'); ?>>По горизонтали (X)</option>
                                    <option value="repeat-y" <?php selected($bg_repeat, 'repeat-y'); ?>>По вертикали (Y)</option>
                                </select>
                            </div>
                            <div class="cbc-style-item">
                                <label>Фиксация (background-attachment)</label>
                                <select name="cbc_secure_settings[bg_attachment]">
                                    <option value="fixed" <?php selected($bg_attachment, 'fixed'); ?>>Fixed (Параллакс)</option>
                                    <option value="scroll" <?php selected($bg_attachment, 'scroll'); ?>>Scroll (Скроллится)</option>
                                    <option value="local" <?php selected($bg_attachment, 'local'); ?>>Local</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="cbc-default-block">
                        <h3>Настройки по умолчанию (для всех страниц)</h3>
                        <p style="margin: 0 0 15px 0; color: #8a6100;">Эти значения применяются, если у рубрики нет своего фона/цвета.</p>

                        <div class="cbc-images-section">
                            <label style="font-weight: 600; display: block; margin-bottom: 10px;">Фоновое изображение по умолчанию:</label>
                            <div class="cbc-img-wrapper">
                                <img src="<?php echo esc_url($default_img_url); ?>" id="cbc-default-preview-img" class="cbc-preview-img" style="<?php echo $default_img_url ? 'display:block;' : ''; ?>">
                                <input type="hidden" id="cbc-default-image-id" name="cbc_secure_settings[default_image]" value="<?php echo intval($default_image); ?>">
                                <div class="cbc-controls">
                                    <button type="button" class="button cbc-default-upload-btn">Выбрать фото</button>
                                    <button type="button" class="cbc-remove-btn cbc-default-remove-btn" style="display: <?php echo $default_image ? 'block' : 'none'; ?>;">Удалить</button>
                                </div>
                            </div>
                        </div>

                        <div class="cbc-colors-section">
                            <label style="font-weight: 600; display: block; margin-bottom: 10px;">Цвет фона по умолчанию:</label>
                            <input type="color" class="cbc-color-input" name="cbc_secure_settings[default_color]" value="<?php echo esc_attr($default_color); ?>">
                        </div>
                    </div>

                    <div class="cbc-images-section">
                        <h3>Изображения для рубрик (приоритет выше)</h3>
                        <table>
                            <thead><tr><th>Рубрика</th><th style="width: 350px;">Фоновое изображение</th></tr></thead>
                            <tbody>
                                <?php if (!empty($categories)) : ?>
                                    <?php foreach ($categories as $category) : 
                                        $current_img_id = isset($images[$category->term_id]) ? $images[$category->term_id] : 0;
                                        $img_url = $current_img_id ? wp_get_attachment_image_url($current_img_id, 'thumbnail') : '';
                                    ?>
                                        <tr>
                                            <td><?php echo esc_html($category->name); ?></td>
                                            <td>
                                                <div class="cbc-img-wrapper">
                                                    <img src="<?php echo esc_url($img_url); ?>" class="cbc-preview-img" style="<?php echo $img_url ? 'display:block;' : ''; ?>">
                                                    <input type="hidden" class="cbc-image-id" name="cbc_secure_settings[images][<?php echo intval($category->term_id); ?>]" value="<?php echo intval($current_img_id); ?>">
                                                    <div class="cbc-controls">
                                                        <button type="button" class="button cbc-upload-btn">Выбрать фото</button>
                                                        <button type="button" class="cbc-remove-btn" style="display: <?php echo $current_img_id ? 'block' : 'none'; ?>;">Удалить</button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr><td colspan="2" style="color: #d63638;">Рубрики не найдены.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="cbc-colors-section">
                        <h3>Цвета для рубрик (приоритет выше)</h3>
                        <table>
                            <thead><tr><th>Рубрика</th><th style="width: 150px;">Цвет фона</th></tr></thead>
                            <tbody>
                                <?php if (!empty($categories)) : ?>
                                    <?php foreach ($categories as $category) : 
                                        $current_color = isset($colors[$category->term_id]) ? $colors[$category->term_id] : '#ffffff';
                                    ?>
                                        <tr>
                                            <td><?php echo esc_html($category->name); ?></td>
                                            <td><input type="color" class="cbc-color-input" name="cbc_secure_settings[colors][<?php echo intval($category->term_id); ?>]" value="<?php echo esc_attr($current_color); ?>"></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr><td colspan="2" style="color: #d63638;">Рубрики не найдены.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php submit_button('Сохранить настройки', 'primary custom-btn'); ?>
                </form>

                <div class="author-footer">Автор плагина: <strong>elizarov_n906</strong></div>
            </div>
        </div>
        <?php
    }

    public function output_frontend_styles() {
        $settings = get_option($this->option_name, array(
            'mode' => 'image', 'selector' => 'body', 'images' => array(), 'colors' => array(),
            'default_image' => 0, 'default_color' => '#ffffff', 'bg_size' => 'cover',
            'bg_position' => 'center center', 'bg_repeat' => 'no-repeat', 'bg_attachment' => 'fixed'
        ));
        
        $mode = isset($settings['mode']) ? $settings['mode'] : 'image';
        $selector = sanitize_text_field($settings['selector']);
        if (empty($selector) || !preg_match('/^[a-zA-Z0-9\s\.\#\-\_\:\(\)\[\]\=\'\"]+$/', $selector)) {
            $selector = 'body';
        }
        
        $images = isset($settings['images']) ? $settings['images'] : array();
        $colors = isset($settings['colors']) ? $settings['colors'] : array();
        $default_image = isset($settings['default_image']) ? intval($settings['default_image']) : 0;
        $default_color = isset($settings['default_color']) ? $settings['default_color'] : '#ffffff';
        
        $bg_size = esc_attr($settings['bg_size']);
        $bg_position = esc_attr($settings['bg_position']);
        $bg_repeat = esc_attr($settings['bg_repeat']);
        $bg_attachment = esc_attr($settings['bg_attachment']);
        
        $target_img_url = null;
        $target_color = null;
        $current_category_id = null;
        
        if (is_category()) {
            $queried_object = get_queried_object();
            if ($queried_object && isset($queried_object->term_id)) {
                $current_category_id = $queried_object->term_id;
            }
        } elseif (is_single()) {
            $categories = get_the_category();
            if (!empty($categories) && is_array($categories)) {
                $current_category_id = $categories[0]->term_id;
            }
        }

        if ($current_category_id !== null) {
            if ($mode === 'image' && isset($images[$current_category_id]) && $images[$current_category_id] > 0) {
                $target_img_url = wp_get_attachment_url($images[$current_category_id]);
            } elseif ($mode === 'color' && isset($colors[$current_category_id])) {
                $target_color = $colors[$current_category_id];
            }
        }

        if ($mode === 'image' && !$target_img_url && $default_image > 0) {
            $target_img_url = wp_get_attachment_url($default_image);
        } elseif ($mode === 'color' && !$target_color) {
            $target_color = $default_color;
        }

        if ($mode === 'image' && $target_img_url) {
            $clean_url = esc_url($target_img_url);
            $clean_sel = esc_html($selector);
            echo '<style>' . "\n";
            echo "{$clean_sel} { " .
                 "background-image: url('{$clean_url}') !important; " .
                 "background-size: {$bg_size} !important; " .
                 "background-position: {$bg_position} !important; " .
                 "background-repeat: {$bg_repeat} !important; " .
                 "background-attachment: {$bg_attachment} !important; " .
                 "} \n";
            echo '</style>' . "\n";
        } elseif ($mode === 'color' && $target_color) {
            $clean_color = sanitize_hex_color($target_color);
            $clean_sel = esc_html($selector);
            if ($clean_color) {
                echo '<style>' . "\n";
                echo "{$clean_sel} { background-color: {$clean_color} !important; }" . "\n";
                echo '</style>' . "\n";
            }
        }
    }
}

new Category_Background_Changer_Secure();