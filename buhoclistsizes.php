<?php
/**
 * Buhoc Sizes in Product Lists
 *
 * Shows the values of an attribute group (usually "Size") under each product of the
 * product lists, next to the colours the theme already shows. PrestaShop only sends
 * the colours to the list template, so the sizes of every product on the page are
 * loaded in a single query (hook actionProductSearchAfter) and printed per product.
 *
 * @author    Buhoc <https://www.buhoc.com>
 * @copyright Buhoc
 * @license   MIT
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class Buhoclistsizes extends Module
{
    public const NOTICE_URL = 'https://www.buhoc.com/wp-json/buhoc/v1/aviso';

    public const OUT_OF_STOCK_HIDE = 'hide';
    public const OUT_OF_STOCK_STRIKE = 'strike';
    public const OUT_OF_STOCK_SHOW = 'show';

    private const CONFIG = [
        'BUHOCLISTSIZES_GROUP' => 0,
        'BUHOCLISTSIZES_AUTO' => 1,
        'BUHOCLISTSIZES_OUT_OF_STOCK' => self::OUT_OF_STOCK_STRIKE,
        'BUHOCLISTSIZES_MAX' => 8,
        'BUHOCLISTSIZES_LABEL' => '',
    ];

    /**
     * Request cache: [id_product => [id_attribute => ['name' => string, 'available' => bool]]]
     *
     * @var array<int, array<int, array{name: string, available: bool}>>
     */
    private static array $cache = [];

    public function __construct()
    {
        $this->name = 'buhoclistsizes';
        $this->tab = 'front_office_features';
        $this->version = '1.0.3';
        $this->author = 'Buhoc';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '9.0.0', 'max' => '9.99.99'];

        parent::__construct();

        $this->displayName = $this->l('Buhoc Sizes in Product Lists');
        $this->description = $this->l('Shows the sizes (or any attribute group) under each product in category, search and home lists, with their stock. Free module by Buhoc.');
    }

    public function install()
    {
        if (!parent::install()
            || !$this->registerHook('actionProductSearchAfter')
            || !$this->registerHook('displayProductListReviews')
            || !$this->registerHook('displayBuhocListSizes')
            || !$this->registerHook('actionFrontControllerSetMedia')) {
            return false;
        }
        foreach (self::CONFIG as $key => $value) {
            Configuration::updateValue($key, $value);
        }
        // A group called "Size" or "Talla" is chosen on install when it exists.
        Configuration::updateValue('BUHOCLISTSIZES_GROUP', $this->guessGroup());
        $this->sendInstallNotice('install');

        return true;
    }

    /**
     * Tells Buhoc the domain where the module is installed or upgraded, with the module, PrestaShop
     * and PHP versions. Waits 3 seconds at most and never makes the installation fail.
     */
    public function sendInstallNotice(string $event): void
    {
        try {
            if (!function_exists('curl_init')) {
                return;
            }
            $shop = $this->context->shop ?? null;
            $domain = $shop && $shop->domain ? $shop->domain : (string) Configuration::get('PS_SHOP_DOMAIN');
            $url = $shop && method_exists($shop, 'getBaseURL') ? (string) $shop->getBaseURL(true) : '';
            $ch = curl_init(self::NOTICE_URL);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query([
                    'module' => $this->name,
                    'version' => $this->version,
                    'event' => $event,
                    'domain' => $domain,
                    'shop_url' => $url,
                    'shop_name' => (string) Configuration::get('PS_SHOP_NAME'),
                    'ps' => _PS_VERSION_,
                    'php' => PHP_VERSION,
                ]),
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_CONNECTTIMEOUT => 2,
                CURLOPT_TIMEOUT => 3,
                CURLOPT_USERAGENT => 'Buhoc module notice',
            ]);
            curl_exec($ch);
        } catch (\Throwable $e) {
            // No connection or no cURL: the installation goes on.
        }
    }

    public function uninstall()
    {
        foreach (array_keys(self::CONFIG) as $key) {
            Configuration::deleteByName($key);
        }

        return parent::uninstall();
    }

    /**
     * Common Buhoc footer: link to buhoc.com and to the PDF guides in docs/.
     */
    private function buhocFooter(): array
    {
        $guides = [];
        foreach (['es' => 'Guía (ES)', 'en' => 'Guide (EN)'] as $lang => $label) {
            if (is_file(_PS_MODULE_DIR_ . $this->name . '/docs/readme_' . $lang . '.pdf')) {
                $guides[] = ['label' => $label, 'url' => $this->_path . 'docs/readme_' . $lang . '.pdf'];
            }
        }

        return [
            'by' => $this->l('Developed by', 'configure'),
            'name' => $this->l('Sizes in product lists', 'configure'),
            'version' => $this->version,
            'guides' => $guides,
        ];
    }

    private function guessGroup(): int
    {
        $names = ['size', 'talla', 'taille', 'größe', 'taglia', 'tamanho', 'tamaño'];
        $rows = Db::getInstance()->executeS('SELECT id_attribute_group AS id, LOWER(name) AS name FROM ' . _DB_PREFIX_ . 'attribute_group_lang') ?: [];
        foreach ($rows as $row) {
            if (in_array(trim($row['name']), $names, true)) {
                return (int) $row['id'];
            }
        }

        return 0;
    }

    // ------------------------------------------------------------------ back office

    public function getContent()
    {
        $messages = [];
        if (Tools::isSubmit('submitBuhoclistsizes')) {
            $out = (string) Tools::getValue('BUHOCLISTSIZES_OUT_OF_STOCK');
            if (!in_array($out, [self::OUT_OF_STOCK_HIDE, self::OUT_OF_STOCK_STRIKE, self::OUT_OF_STOCK_SHOW], true)) {
                $out = self::OUT_OF_STOCK_STRIKE;
            }
            Configuration::updateValue('BUHOCLISTSIZES_GROUP', (int) Tools::getValue('BUHOCLISTSIZES_GROUP'));
            Configuration::updateValue('BUHOCLISTSIZES_AUTO', (int) (bool) Tools::getValue('BUHOCLISTSIZES_AUTO'));
            Configuration::updateValue('BUHOCLISTSIZES_OUT_OF_STOCK', $out);
            Configuration::updateValue('BUHOCLISTSIZES_MAX', max(0, min(50, (int) Tools::getValue('BUHOCLISTSIZES_MAX'))));
            $labels = [];
            foreach (Language::getLanguages(false) as $language) {
                $labels[(int) $language['id_lang']] = trim(strip_tags((string) Tools::getValue('BUHOCLISTSIZES_LABEL_' . $language['id_lang'])));
            }
            Configuration::updateValue('BUHOCLISTSIZES_LABEL', $labels);
            $messages[] = ['type' => 'success', 'text' => $this->l('Settings saved.')];
        }

        $idLang = (int) $this->context->language->id;
        $groups = Db::getInstance()->executeS('SELECT ag.id_attribute_group AS id, agl.name, ag.is_color_group,
                (SELECT COUNT(*) FROM ' . _DB_PREFIX_ . 'attribute a WHERE a.id_attribute_group = ag.id_attribute_group) AS n_values
            FROM ' . _DB_PREFIX_ . 'attribute_group ag
            INNER JOIN ' . _DB_PREFIX_ . 'attribute_group_lang agl ON agl.id_attribute_group = ag.id_attribute_group AND agl.id_lang = ' . $idLang . '
            ORDER BY ag.position, agl.name') ?: [];

        $languages = [];
        foreach (Language::getLanguages(false) as $language) {
            $languages[] = [
                'id' => (int) $language['id_lang'],
                'iso' => $language['iso_code'],
                'label' => (string) Configuration::get('BUHOCLISTSIZES_LABEL', (int) $language['id_lang']),
            ];
        }

        $this->context->controller->addCSS($this->_path . 'views/css/admin.css?v=' . $this->version);
        $this->context->controller->addCSS($this->_path . 'views/css/front.css?v=' . $this->version);
        $this->context->smarty->assign([
            'bls' => [
                'logo' => $this->_path . 'logo.png?v=' . $this->version,
                'shop' => $this->context->shop->name,
                'version' => $this->version,
                'pie' => $this->buhocFooter(),
                'action' => $this->context->link->getAdminLink('AdminModules', true, [], ['configure' => $this->name]),
                'messages' => $messages,
                'groups' => $groups,
                'group' => (int) Configuration::get('BUHOCLISTSIZES_GROUP'),
                'auto' => (bool) Configuration::get('BUHOCLISTSIZES_AUTO'),
                'out_of_stock' => (string) Configuration::get('BUHOCLISTSIZES_OUT_OF_STOCK'),
                'max' => (int) Configuration::get('BUHOCLISTSIZES_MAX'),
                'languages' => $languages,
                'stock_management' => (bool) Configuration::get('PS_STOCK_MANAGEMENT'),
                'hook_code' => "{hook h='displayBuhocListSizes' product=\$product}",
            ],
        ]);

        return $this->display(__FILE__, 'views/templates/admin/configure.tpl');
    }

    // ------------------------------------------------------------------ front office

    public function hookActionFrontControllerSetMedia()
    {
        if (!(int) Configuration::get('BUHOCLISTSIZES_GROUP')) {
            return;
        }
        $this->context->controller->registerStylesheet(
            'module-buhoclistsizes',
            'modules/' . $this->name . '/views/css/front.css',
            ['media' => 'all', 'priority' => 200, 'version' => $this->version]
        );
    }

    /**
     * Loads the sizes of every product on the page in one query.
     */
    public function hookActionProductSearchAfter(array $params)
    {
        if (empty($params['products']) || !is_iterable($params['products'])) {
            return;
        }
        $ids = [];
        foreach ($params['products'] as $product) {
            if (isset($product['id_product'])) {
                $ids[] = (int) $product['id_product'];
            }
        }
        $this->preload($ids);
    }

    /**
     * Automatic position: the hook every theme prints in the product miniature.
     */
    public function hookDisplayProductListReviews(array $params)
    {
        if (!(int) Configuration::get('BUHOCLISTSIZES_AUTO')) {
            return '';
        }

        return $this->render($params);
    }

    /**
     * Manual position: {hook h='displayBuhocListSizes' product=$product} in the theme.
     */
    public function hookDisplayBuhocListSizes(array $params)
    {
        return $this->render($params);
    }

    private function render(array $params): string
    {
        $idProduct = (int) ($params['product']['id_product'] ?? 0);
        if (!$idProduct) {
            return '';
        }
        $sizes = $this->sizes($idProduct);
        $mode = (string) Configuration::get('BUHOCLISTSIZES_OUT_OF_STOCK');
        if ($mode === self::OUT_OF_STOCK_HIDE) {
            $sizes = array_filter($sizes, static fn (array $size) => $size['available']);
        } elseif ($mode === self::OUT_OF_STOCK_SHOW) {
            $sizes = array_map(static fn (array $size) => ['name' => $size['name'], 'available' => true], $sizes);
        }
        if (!$sizes) {
            return '';
        }
        $max = (int) Configuration::get('BUHOCLISTSIZES_MAX');
        $more = 0;
        if ($max > 0 && count($sizes) > $max) {
            $more = count($sizes) - $max;
            $sizes = array_slice($sizes, 0, $max, true);
        }

        $this->context->smarty->assign('buhoc_sizes', [
            'items' => array_values($sizes),
            'more' => $more,
            'label' => (string) Configuration::get('BUHOCLISTSIZES_LABEL', (int) $this->context->language->id),
        ]);

        return $this->fetch('module:buhoclistsizes/views/templates/hook/list-sizes.tpl');
    }

    /**
     * @return array<int, array{name: string, available: bool}>
     */
    private function sizes(int $idProduct): array
    {
        if (!array_key_exists($idProduct, self::$cache)) {
            // Lists without the search hook (home, related products…): one query for this product.
            $this->preload([$idProduct]);
        }

        return self::$cache[$idProduct] ?? [];
    }

    /**
     * @param int[] $ids
     */
    private function preload(array $ids): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        $ids = array_values(array_filter($ids, static fn (int $id) => !array_key_exists($id, self::$cache)));
        if (!$ids) {
            return;
        }
        foreach ($ids as $id) {
            self::$cache[$id] = [];
        }
        $groupId = (int) Configuration::get('BUHOCLISTSIZES_GROUP');
        if (!$groupId) {
            return;
        }

        $idLang = (int) $this->context->language->id;
        $idShop = (int) $this->context->shop->id;
        $stockManagement = (bool) Configuration::get('PS_STOCK_MANAGEMENT');

        $sql = new DbQuery();
        $sql->select('pa.id_product, a.id_attribute, al.name, MAX(IFNULL(sa.quantity, 0)) AS quantity, MAX(IFNULL(sa.out_of_stock, 2)) AS out_of_stock');
        $sql->from('product_attribute', 'pa');
        $sql->innerJoin('product_attribute_shop', 'pas', 'pas.id_product_attribute = pa.id_product_attribute AND pas.id_shop = ' . $idShop);
        $sql->innerJoin('product_attribute_combination', 'pac', 'pac.id_product_attribute = pa.id_product_attribute');
        $sql->innerJoin('attribute', 'a', 'a.id_attribute = pac.id_attribute AND a.id_attribute_group = ' . $groupId);
        $sql->innerJoin('attribute_lang', 'al', 'al.id_attribute = a.id_attribute AND al.id_lang = ' . $idLang);
        $sql->leftJoin('stock_available', 'sa', 'sa.id_product = pa.id_product AND sa.id_product_attribute = pa.id_product_attribute'
            . StockAvailable::addSqlShopRestriction(null, $idShop, 'sa'));
        $sql->where('pa.id_product IN (' . implode(',', $ids) . ')');
        $sql->groupBy('pa.id_product, a.id_attribute, al.name, a.position');
        $sql->orderBy('pa.id_product, a.position ASC, al.name ASC');

        $rows = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql) ?: [];
        foreach ($rows as $row) {
            $idProduct = (int) $row['id_product'];
            self::$cache[$idProduct][(int) $row['id_attribute']] = [
                'name' => (string) $row['name'],
                'available' => !$stockManagement || (int) $row['quantity'] > 0
                    || Product::isAvailableWhenOutOfStock((int) $row['out_of_stock']),
            ];
        }
    }
}
