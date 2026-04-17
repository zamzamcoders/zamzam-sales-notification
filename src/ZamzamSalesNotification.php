<?php
namespace Zamzam\SalesNotification;

use Zamzam\SalesNotification\Admin\SettingsPage;
use Zamzam\SalesNotification\Core\Settings;
use Zamzam\SalesNotification\Frontend\NotificationManager;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
final class ZamzamSalesNotification
{
    public function boot(): void
    {
        $settings = new Settings();

        (new SettingsPage($settings))->boot();
        (new NotificationManager($settings))->boot();
    }
}

