<?php
namespace Zamzam\SalesNotification\Frontend;

use Zamzam\SalesNotification\Core\Settings;
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class NotificationManager
{
    private Settings $settings;

    public function __construct( Settings $settings )
    {
        $this->settings = $settings;
    }

    public function boot(): void
    {
        add_action('wp_enqueue_scripts', [$this, 'enqueueAssets']);
        add_action('wp_footer', [$this, 'zamsmrenderContainer']);
    }

    public function enqueueAssets(): void
    {
        $settings = $this->settings->getAll();

        if ($settings['enabled'] !== 'yes') {
            return;
        }

        $orders = (new OrderRepository($this->settings))->getNotifications();

        if ($orders === []) {
            return;
        }

        wp_enqueue_style(
            'zamsm-frontend',
            ZANSM_URL . 'assets/frontend.css',
            [],
            ZANSM_VERSION
        );

        wp_enqueue_script(
            'zamsm-frontend',
            ZANSM_URL . 'assets/frontend.js',
            [],
            ZANSM_VERSION,
            true
        );

        wp_localize_script(
            'zamsm-frontend',
            'zamsmData',
            [
                'notifications' => $orders,
                'settings'      => [
                    'position'         => $settings['position'],
                    'layout'           => $settings['layout'],
                    'imagePosition'    => $settings['image_position'],
                    'firstLoadTime'    => (int) $settings['first_load_time'] * 1000,
                    'displayTime'      => (int) $settings['display_time'] * 1000,
                    'intervalTime'     => (int) $settings['interval_time'] * 1000,
                    'showCloseButton'  => $settings['show_close_button'] === 'yes',
                    'showMobile'       => $settings['show_mobile'] === 'yes',
                    'productLink'      => $settings['product_link_enabled'] === 'yes',
                    'animationIn'      => $settings['animation_in'],
                    'animationOut'     => $settings['animation_out'],
                    'widthDesktop'     => (int) $settings['width_desktop'],
                    'widthMobile'      => (int) $settings['width_mobile'],
                    'backgroundColor'  => $settings['background_color'],
                    'headingColor'     => $settings['heading_color'],
                    'contentColor'     => $settings['content_color'],
                    'crossIconColor'   => $settings['cross_icon_color'],
                    'purchasedByLabel' => $settings['purchased_by_label'],
                    'priceLabel'       => $settings['price_label'],
                    'strings'          => [
                        'close' => __('Close notification', 'zamzam-sales-notification'),
                    ],
                ],
            ]
        );
    }

    public function zamsmrenderContainer(): void
    {
        $settings = $this->settings->getAll();

        if ($settings['enabled'] !== 'yes') {
            return;
        }
        ?>
        <div
            id="zamsm-sales-notification"
            class="zamsm-notification zamsm-notification--<?php echo esc_attr($settings['position']); ?> zamsm-notification--<?php echo esc_attr($settings['layout']); ?>"
            hidden
            aria-live="polite"
        ></div>
        <?php
    }
}

