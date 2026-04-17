<?php
namespace Zamzam\SalesNotification\Admin;

use Zamzam\SalesNotification\Core\Settings;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class SettingsPage
{
    private Settings $settings;

    public function __construct(Settings $settings)
    {
        $this->settings = $settings;
    }

    public function boot(): void
    {
        add_action('admin_menu', [$this, 'registerMenu']);
        add_action('admin_init', [$this, 'registerSettings']);
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
        add_action('admin_head', [$this, 'hideNoticesOnSettingsPage'], 999);
    }

    public function registerMenu(): void
    {
        add_menu_page(
            __('Sales Notification', 'zamzam-sales-notification'),
            __('Sales Notification', 'zamzam-sales-notification'),
            'manage_woocommerce',
            'zamzam-sales-notification',
            [$this, 'renderPage'],
            'dashicons-megaphone',
            56
        );
    }

    public function registerSettings(): void
    {
        register_setting(
            'zamsm_sales_notification_group',
            Settings::OPTION_KEY,
            [
                'type'              => 'array',
                'sanitize_callback' => [$this->settings, 'sanitize'],
                'default'           => $this->settings->defaults(),
            ]
        );
    }

    public function enqueueAssets(string $hook): void
    {
        if ($hook !== 'toplevel_page_zamzam-sales-notification') {
            return;
        }

        wp_enqueue_style('wp-color-picker');

        wp_enqueue_style(
            'zamsm-admin',
            ZANSM_URL . 'assets/admin.css',
            ['wp-color-picker'],
            ZANSM_VERSION
        );

        wp_enqueue_script(
            'zamsm-admin',
            ZANSM_URL . 'assets/admin.js',
            ['jquery', 'wp-color-picker'],
            ZANSM_VERSION,
            true
        );
    }

    public function renderPage(): void
    {
        $settings        = $this->settings->getAll();
        $selectOptions   = $this->settings->selectOptions();
        $durationOptions = $this->settings->durationOptions();
        ?>
        <div class="wrap zamsm-admin">
            <form method="post" action="options.php" class="zamsm-admin__form">
                <div class="zamsm-admin__footer zamsm-admin__footer--top">
                    <?php submit_button(__('Save Settings', 'zamzam-sales-notification'), 'primary zamsm-save-button', 'submit', false); ?>
                </div>
                <?php settings_fields('zamsm_sales_notification_group'); ?>

                <div class="zamsm-grid">
                    <div class="zamsm-card">
                        <div class="zamsm-card__head">
                            <h2><?php esc_html_e('General', 'zamzam-sales-notification'); ?></h2>
                            <p><?php esc_html_e('Core visibility and order source settings.', 'zamzam-sales-notification'); ?></p>
                        </div>
                        <div class="zamsm-fields">
                            <?php $this->renderSwitcher('enabled', __('Enable Sales Notification', 'zamzam-sales-notification'), __('Enable or disable the frontend popup.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderSelect('layout', __('Notification Layout', 'zamzam-sales-notification'), __('Choose how the card looks.', 'zamzam-sales-notification'), $selectOptions['layout'], $settings); ?>
                            <?php $this->renderSelect('position', __('Position', 'zamzam-sales-notification'), __('Set where the notification appears on the frontend.', 'zamzam-sales-notification'), $selectOptions['position'], $settings); ?>
                            <?php $this->renderSelect('image_position', __('Image Position', 'zamzam-sales-notification'), __('Control where the product image stays inside the notification.', 'zamzam-sales-notification'), $selectOptions['image_position'], $settings); ?>
                            <?php $this->renderNumber('recent_orders_limit', __('Recent Order Count', 'zamzam-sales-notification'), __('Specify the number of recent WooCommerce orders to load.', 'zamzam-sales-notification'), $settings, 1, 50); ?>
                            <?php $this->renderSwitcher('processing_only', __('Only Processing Orders', 'zamzam-sales-notification'), __('Show notifications only from orders with processing status.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderSwitcher('show_mobile', __('Show On Mobile', 'zamzam-sales-notification'), __('Display the popup on mobile devices too.', 'zamzam-sales-notification'), $settings); ?>
                        </div>
                    </div>

                    <div class="zamsm-card">
                        <div class="zamsm-card__head">
                            <h2><?php esc_html_e('Timing', 'zamzam-sales-notification'); ?></h2>
                            <p><?php esc_html_e('Define when the popup appears, stays, and rotates.', 'zamzam-sales-notification'); ?></p>
                        </div>
                        <div class="zamsm-fields">
                            <?php $this->renderSelect('first_load_time', __('First Loading Time', 'zamzam-sales-notification'), __('When the first notification starts to show.', 'zamzam-sales-notification'), $durationOptions, $settings); ?>
                            <?php $this->renderSelect('display_time', __('Notification Showing Time', 'zamzam-sales-notification'), __('How long the popup remains visible.', 'zamzam-sales-notification'), $durationOptions, $settings); ?>
                            <?php $this->renderSelect('interval_time', __('Time Interval', 'zamzam-sales-notification'), __('Set the delay between notifications.', 'zamzam-sales-notification'), $durationOptions, $settings); ?>
                            <?php $this->renderSelect('animation_in', __('Animation In', 'zamzam-sales-notification'), __('Choose the entrance animation.', 'zamzam-sales-notification'), $selectOptions['animation_in'], $settings); ?>
                            <?php $this->renderSelect('animation_out', __('Animation Out', 'zamzam-sales-notification'), __('Choose the exit animation.', 'zamzam-sales-notification'), $selectOptions['animation_out'], $settings); ?>
                        </div>
                    </div>

                    <div class="zamsm-card">
                        <div class="zamsm-card__head">
                            <h2><?php esc_html_e('Content', 'zamzam-sales-notification'); ?></h2>
                            <p><?php esc_html_e('Decide what customer and product information is shown.', 'zamzam-sales-notification'); ?></p>
                        </div>
                        <div class="zamsm-fields">
                            <?php $this->renderSwitcher('show_buyer_name', __('Show Buyer Name', 'zamzam-sales-notification'), __('Display or hide the buyer name.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderSwitcher('show_city', __('Show City', 'zamzam-sales-notification'), __('Display or hide the customer city.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderSwitcher('show_state', __('Show State', 'zamzam-sales-notification'), __('Display or hide the customer state.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderSwitcher('show_country', __('Show Country', 'zamzam-sales-notification'), __('Display or hide the customer country.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderSwitcher('show_close_button', __('Show Close Button', 'zamzam-sales-notification'), __('Allow customers to dismiss the popup.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderSwitcher('product_link_enabled', __('Enable Product Link', 'zamzam-sales-notification'), __('Wrap the product title and image with its product URL.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderNumber('product_title_max_words', __('Product Title Maximum Words', 'zamzam-sales-notification'), __('Limit product title length for compact popup design.', 'zamzam-sales-notification'), $settings, 2, 20); ?>
                            <?php $this->renderText('purchased_by_label', __('Purchased By Label', 'zamzam-sales-notification'), __('Set a custom label for buyer info.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderText('price_label', __('Price Label', 'zamzam-sales-notification'), __('Set a custom label for the price text.', 'zamzam-sales-notification'), $settings); ?>
                        </div>
                    </div>

                    <div class="zamsm-card">
                        <div class="zamsm-card__head">
                            <h2><?php esc_html_e('Style', 'zamzam-sales-notification'); ?></h2>
                            <p><?php esc_html_e('Fine tune popup size and colors for desktop and mobile.', 'zamzam-sales-notification'); ?></p>
                        </div>
                        <div class="zamsm-fields">
                            <?php $this->renderNumber('width_desktop', __('Width', 'zamzam-sales-notification'), __('Control the notification width for desktop.', 'zamzam-sales-notification'), $settings, 240, 700); ?>
                            <?php $this->renderNumber('width_mobile', __('Width For Mobile', 'zamzam-sales-notification'), __('Control the notification width for mobile.', 'zamzam-sales-notification'), $settings, 220, 480); ?>
                            <?php $this->renderColor('background_color', __('Background Color', 'zamzam-sales-notification'), __('Set the card background color.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderColor('heading_color', __('Heading Color', 'zamzam-sales-notification'), __('Set the product title color.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderColor('content_color', __('Content Color', 'zamzam-sales-notification'), __('Set the content text color.', 'zamzam-sales-notification'), $settings); ?>
                            <?php $this->renderColor('cross_icon_color', __('Cross Icon Color', 'zamzam-sales-notification'), __('Set the close button icon color.', 'zamzam-sales-notification'), $settings); ?>
                        </div>
                    </div>
                </div>
                <div class="zamsm-admin__footer">
                    <?php submit_button(__('Save Settings', 'zamzam-sales-notification'), 'primary zamsm-save-button', 'submit', false); ?>
                
            </form>
        </div>
        <?php
    }

    public function hideNoticesOnSettingsPage(): void
    {
       $screen = get_current_screen();

        if (!$screen || $screen->id !== 'toplevel_page_zamzam-sales-notification') {
            return;
        }

        remove_all_actions('admin_notices');
        remove_all_actions('all_admin_notices');
        remove_all_actions('network_admin_notices');
        remove_all_actions('user_admin_notices');
    }

    private function renderSwitcher(string $key, string $label, string $help, array $settings): void
    {
        $name    = Settings::OPTION_KEY . '[' . $key . ']';
        $checked = ($settings[$key] ?? 'no') === 'yes';
        ?>
        <div class="zamsm-field zamsm-field--switch">
            <div class="zamsm-field__content">
                <label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
                <p><?php echo esc_html($help); ?></p>
            </div>
            <label class="zamsm-switch">
                <input type="hidden" name="<?php echo esc_attr($name); ?>" value="no">
                <input id="<?php echo esc_attr($key); ?>" type="checkbox" name="<?php echo esc_attr($name); ?>" value="yes" <?php checked($checked); ?>>
                <span class="zamsm-switch__slider"></span>
            </label>
        </div>
        <?php
    }

    private function renderSelect(string $key, string $label, string $help, array $options, array $settings): void
    {
        $name = Settings::OPTION_KEY . '[' . $key . ']';
        ?>
        <div class="zamsm-field">
            <label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <p><?php echo esc_html($help); ?></p>
            <select id="<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($name); ?>">
                <?php foreach ($options as $value => $optionLabel) : ?>
                    <option value="<?php echo esc_attr((string) $value); ?>" <?php selected((string) ($settings[$key] ?? ''), (string) $value); ?>>
                        <?php echo esc_html($optionLabel); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php
    }

    private function renderNumber(string $key, string $label, string $help, array $settings, int $min, int $max): void
    {
        $name = Settings::OPTION_KEY . '[' . $key . ']';
        ?>
        <div class="zamsm-field">
            <label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <p><?php echo esc_html($help); ?></p>
            <input id="<?php echo esc_attr($key); ?>" type="number" min="<?php echo esc_attr((string) $min); ?>" max="<?php echo esc_attr((string) $max); ?>" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr((string) ($settings[$key] ?? '')); ?>">
        </div>
        <?php
    }

    private function renderText(string $key, string $label, string $help, array $settings): void
    {
        $name = Settings::OPTION_KEY . '[' . $key . ']';
        ?>
        <div class="zamsm-field">
            <label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <p><?php echo esc_html($help); ?></p>
            <input id="<?php echo esc_attr($key); ?>" type="text" name="<?php echo esc_attr($name); ?>" value="<?php echo esc_attr((string) ($settings[$key] ?? '')); ?>">
        </div>
        <?php
    }

    private function renderColor(string $key, string $label, string $help, array $settings): void
    {
        $name     = Settings::OPTION_KEY . '[' . $key . ']';
        $defaults = $this->settings->defaults();
        $value    = (string) ($settings[$key] ?? '');
        $default  = (string) ($defaults[$key] ?? '');
        ?>
        <div class="zamsm-field">
            <label for="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></label>
            <p><?php echo esc_html($help); ?></p>
            <div class="zamsm-color-field">
                <input
                    id="<?php echo esc_attr($key); ?>"
                    type="text"
                    class="zamsm-wp-color-picker"
                    name="<?php echo esc_attr($name); ?>"
                    value="<?php echo esc_attr($value); ?>"
                >
            </div>
        </div>
        <?php
    }
}
