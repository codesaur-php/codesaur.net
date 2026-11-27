<?php

namespace Web\Portal;

use Psr\Log\LogLevel;

use Web\Template\TemplateController;

/**
 * Class PrivacyController
 * ---------------------------------------------------------------
 * codesaur-ийн нийтэлсэн мобайл аппуудын нууцлалын бодлогын хуудас
 * (/privacy/{app}). Google Play Console-ийн "Privacy policy URL" талбарт
 * эдгээр хаягийг өгнө.
 *
 * Аппын түлхүүр бүр өөрийн template-тэй (privacy-{key}.html) бөгөөд
 * template дотроо mn / en хоёр хэлийг агуулна. Шинэ апп нэмэхдээ APPS-д
 * бүртгээд template-ийг үүсгэнэ.
 *
 * @package Web\Portal
 */
class PrivacyController extends TemplateController
{
    /** Аппын түлхүүр => [mn гарчиг, en гарчиг] */
    public const APPS = [
        'mrpam-oil-report' => ['MRPAM Oil Report - Нууцлалын бодлого', 'MRPAM Oil Report - Privacy Policy'],
    ];

    /**
     * Нэг аппын нууцлалын бодлого.
     *
     * @param string $app Аппын түлхүүр (APPS whitelist)
     * @return void
     */
    public function app(string $app)
    {
        if (!isset(self::APPS[$app])) {
            throw new \Exception('Хуудас олдсонгүй', 404);
        }

        $code = $this->getLanguageCode();
        $lang = PortalContent::lang($code);
        $title = self::APPS[$app][$lang === 'mn' ? 0 : 1];

        $this->allowBrowserCache();
        $this->webTemplate(__DIR__ . "/privacy-$app.html", [
            'layout' => 'portal',
            'title' => $title,
            'description' => $title,
            'lang' => $lang,
            'page_title' => $title,
        ])->render();

        $this->log('web', LogLevel::NOTICE, '[{server_request.code}] Нууцлалын бодлого уншиж байна', ['action' => 'privacy-app', 'app' => $app]);
    }
}
