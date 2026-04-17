<?php

namespace Zamzam\SalesNotification\Core;
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
final class Settings
{
    public const OPTION_KEY = 'zamsm_sales_notification';

    public function getAll(): array
    {
        return wp_parse_args(get_option(self::OPTION_KEY, []), $this->defaults());
    }

    public function get(string $key)
    {
        $settings = $this->getAll();

        return $settings[$key] ?? null;
    }

    public function defaults(): array
    {
        return [
            'enabled'                 => 'yes',
            'layout'                  => 'modern',
            'position'                => 'bottom-left',
            'image_position'          => 'left',
            'first_load_time'         => '5',
            'display_time'            => '5',
            'interval_time'           => '6',
            'recent_orders_limit'     => 10,
            'show_buyer_name'         => 'yes',
            'show_city'               => 'yes',
            'show_state'              => 'no',
            'show_country'            => 'yes',
            'show_close_button'       => 'yes',
            'purchased_by_label'      => __('Purchased by', 'zamzam-sales-notification'),
            'price_label'             => __('Price:', 'zamzam-sales-notification'),
            'show_mobile'             => 'yes',
            'processing_only'         => 'yes',
            'product_link_enabled'    => 'yes',
            'product_title_max_words' => 8,
            'animation_in'            => 'slide-up',
            'animation_out'           => 'fade',
            'width_desktop'           => 360,
            'width_mobile'            => 300,
            'background_color'        => '#ffffff',
            'heading_color'           => '#0f172a',
            'content_color'           => '#475467',
            'cross_icon_color'        => '#0f172a',
        ];
    }

    public function durationOptions(): array
    {
        $seconds = range(2, 50);
        $options = [];

        foreach ($seconds as $second) {
            // translators: %d is the number of seconds.
            $options[(string) $second] = sprintf(__('%d Seconds', 'zamzam-sales-notification'), $second); // translators: %d is the number of seconds.
        }

        $options['60']  = __('1 Minute', 'zamzam-sales-notification');
        $options['90']  = __('1.5 Minutes', 'zamzam-sales-notification');
        $options['120'] = __('2 Minutes', 'zamzam-sales-notification');

        return $options;
    }

    public function selectOptions(): array
    {
        return [
            'layout' => [
                'modern'  => __('Modern Card', 'zamzam-sales-notification'),
                'minimal' => __('Minimal', 'zamzam-sales-notification'),
                'classic' => __('Classic', 'zamzam-sales-notification'),
            ],
            'position' => [
                'top-left'     => __('Top Left', 'zamzam-sales-notification'),
                'top-right'    => __('Top Right', 'zamzam-sales-notification'),
                'bottom-left'  => __('Bottom Left', 'zamzam-sales-notification'),
                'bottom-right' => __('Bottom Right', 'zamzam-sales-notification'),
            ],
            'image_position' => [
                'left'  => __('Image Left', 'zamzam-sales-notification'),
                'right' => __('Image Right', 'zamzam-sales-notification'),
            ],
            'animation_in' => [
                'fade'       => __('Fade', 'zamzam-sales-notification'),
                'slide-up'   => __('Slide Up', 'zamzam-sales-notification'),
                'slide-down' => __('Slide Down', 'zamzam-sales-notification'),
                'zoom-in'    => __('Zoom In', 'zamzam-sales-notification'),
            ],
            'animation_out' => [
                'fade'        => __('Fade', 'zamzam-sales-notification'),
                'slide-down'  => __('Slide Down', 'zamzam-sales-notification'),
                'slide-up'    => __('Slide Up', 'zamzam-sales-notification'),
                'zoom-out'    => __('Zoom Out', 'zamzam-sales-notification'),
            ],
        ];
    }

    public function sanitize(array $input): array
    {
        $defaults         = $this->defaults();
        $durationKeys     = array_map('strval', array_keys($this->durationOptions()));
        $selectOptions    = $this->selectOptions();
        $sanitized        = [];
        $switcherFields   = [
            'enabled',
            'show_buyer_name',
            'show_city',
            'show_state',
            'show_country',
            'show_close_button',
            'show_mobile',
            'processing_only',
            'product_link_enabled',
        ];

        foreach ($switcherFields as $field) {
            $sanitized[$field] = (! empty($input[$field]) && $input[$field] === 'yes') ? 'yes' : 'no';
        }

        foreach (['layout', 'position', 'image_position', 'animation_in', 'animation_out'] as $field) {
            $value = isset($input[$field]) ? sanitize_text_field((string) $input[$field]) : (string) $defaults[$field];

            $sanitized[$field] = isset($selectOptions[$field][$value]) ? $value : $defaults[$field];
        }

        foreach (['first_load_time', 'display_time', 'interval_time'] as $field) {
            $value = isset($input[$field]) ? sanitize_text_field((string) $input[$field]) : (string) $defaults[$field];

            $sanitized[$field] = in_array($value, $durationKeys, true) ? $value : (string) $defaults[$field];
        }

        $sanitized['recent_orders_limit']     = max(1, min(50, absint($input['recent_orders_limit'] ?? $defaults['recent_orders_limit'])));
        $sanitized['product_title_max_words'] = max(2, min(20, absint($input['product_title_max_words'] ?? $defaults['product_title_max_words'])));
        $sanitized['width_desktop']           = max(240, min(700, absint($input['width_desktop'] ?? $defaults['width_desktop'])));
        $sanitized['width_mobile']            = max(220, min(480, absint($input['width_mobile'] ?? $defaults['width_mobile'])));
        $sanitized['purchased_by_label']      = sanitize_text_field((string) ($input['purchased_by_label'] ?? $defaults['purchased_by_label']));
        $sanitized['price_label']             = sanitize_text_field((string) ($input['price_label'] ?? $defaults['price_label']));
        foreach (['background_color', 'heading_color', 'content_color', 'cross_icon_color'] as $field) {
            $raw = isset($input[$field]) ? trim((string) $input[$field]) : (string) $defaults[$field];

            if ($raw === '') {
                $sanitized[$field] = (string) $defaults[$field];
                continue;
            }

            $sanitized[$field] = sanitize_hex_color($raw) ?: (string) $defaults[$field];
        }

        return wp_parse_args($sanitized, $defaults);
    }
}
