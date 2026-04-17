<?php
namespace Zamzam\SalesNotification\Frontend;

use Zamzam\SalesNotification\Core\Settings;
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
final class OrderRepository
{
    private Settings $settings;

    public function __construct(Settings $settings)
    {
        $this->settings = $settings;
    }

    public function getNotifications(): array
    {
        if (! function_exists('wc_get_orders')) {
            return [];
        }

        $settings = $this->settings->getAll();
        $statuses = $settings['processing_only'] === 'yes'
            ? ['processing']
            : ['processing', 'completed', 'on-hold'];

        $orders = wc_get_orders(
            [
                'limit'   => (int) $settings['recent_orders_limit'],
                'status'  => $statuses,
                'orderby' => 'date',
                'order'   => 'DESC',
                'return'  => 'objects',
            ]
        );

        $items = [];

        foreach ($orders as $order) {
            if (! $order instanceof \WC_Order) {
                continue;
            }

            foreach ($order->get_items() as $item) {
                $product = $item->get_product();

                if (! $product instanceof \WC_Product) {
                    continue;
                }

                $items[] = $this->formatItem($order, $item, $product, $settings);
            }
        }

        return array_values(array_filter($items));
    }

    private function formatItem(\WC_Order $order, \WC_Order_Item_Product $item, \WC_Product $product, array $settings): array
    {
        $location = array_values(
            array_filter(
                [
                    $settings['show_city'] === 'yes' ? $order->get_billing_city() : '',
                    $settings['show_state'] === 'yes' ? $order->get_billing_state() : '',
                    $settings['show_country'] === 'yes' ? $order->get_billing_country() : '',
                ]
            )
        );

        $buyerName = '';

        if ($settings['show_buyer_name'] === 'yes') {
            $buyerName = trim($order->get_billing_first_name() . ' ' . $order->get_billing_last_name());

            if ($buyerName === '') {
                $buyerName = __('Customer', 'zamzam-sales-notification');
            }
        }

        $title = wp_trim_words($product->get_name(), (int) $settings['product_title_max_words'], '...');
        $image = wp_get_attachment_image_url($product->get_image_id(), 'thumbnail');

        if (! $image) {
            $image = wc_placeholder_img_src('thumbnail');
        }

        $createdAt = $order->get_date_created();
        $timestamp = $createdAt ? $createdAt->getTimestamp() : time();

        return [
            'title'       => $title,
            'fullTitle'   => $product->get_name(),
            'productUrl'  => get_permalink($product->get_id()) ?: '',
            'imageUrl'    => $image,
            'buyerName'   => $buyerName,
            'location'    => implode(', ', $location),
            'price'       => wp_strip_all_tags($order->get_formatted_line_subtotal($item)),
            'status'      => wc_get_order_status_name($order->get_status()),
            'timeAgo'     => human_time_diff($timestamp, time()) . ' ' . __('ago', 'zamzam-sales-notification'),
        ];
    }
}
