<?php

namespace Broarm\CookieConsent\Model;

use \Page;
use Broarm\CookieConsent\CookieConsent;
use SilverStripe\Core\Config\Config;
use SilverStripe\ORM\DB;

/**
 * Model for creating a default privacy policy page
 *
 * @package Broarm
 * @subpackage CookieConsent
 */
class PrivacyPolicyPage extends Page
{
    private static $table_name = 'PrivacyPolicyPage';

    private static $defaults = [
        'ShowInMenus' => 0
    ];

    public function populateDefaults()
    {
        $this->Title = _t(self::class . '.Title', 'Privacy Policy');
        $this->Content = _t(self::class .'.Content', '<p>Default privacy policy</p>');
        parent::populateDefaults();
    }

    /**
     * @throws Exception
     */
    public function requireDefaultRecords()
    {
        parent::requireDefaultRecords();
        if (Config::inst()->get(CookieConsent::class, 'create_default_pages') && !self::get()->exists()) {
            $page = self::create();
            $page->write();
            $page->flushCache();
            DB::alteration_message('Privacy Policy page created', 'created');
        }
    }
}
