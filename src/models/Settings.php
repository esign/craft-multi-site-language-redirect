<?php

namespace esign\craftmultisitelanguageredirect\models;

use Craft;
use craft\base\Model;

class Settings extends Model
{
    public bool $enabled = false;

    public array $httpMethodsIgnored = ['POST', 'PUT', 'PATCH', 'DELETE'];

    public string $cookieName = 'language';

    public array $primarySites = [];

    public ?array $disabledSitesByGroupId = null;

    public array $globalExcludedRoutes = [
        ['route' => '/robots.txt'],
    ];

    public array $excludedRoutesByGroupId = [];

    public function init(): void
    {
        parent::init();
        $this->sanitizeStaleReferences();
    }

    /**
     * Remove references to sites and site groups that no longer exist.
     * This prevents Twig errors when rendering settings after sites are deleted.
     */
    private function sanitizeStaleReferences(): void
    {
        // Craft may not be fully initialized yet (e.g. during install)
        if (!Craft::$app->getIsInstalled()) {
            return;
        }

        $sitesService = Craft::$app->getSites();
        $validGroupIds = array_map(
            fn($group) => (int) $group->id,
            $sitesService->getAllGroups(),
        );

        // Sanitize primarySites: remove entries for non-existent groups or sites
        if (!empty($this->primarySites)) {
            $this->primarySites = array_filter(
                $this->primarySites,
                function ($siteId, $groupId) use ($sitesService, $validGroupIds): bool {
                    return in_array((int) $groupId, $validGroupIds, true)
                        && $sitesService->getSiteById((int) $siteId) !== null;
                },
                ARRAY_FILTER_USE_BOTH,
            );
        }

        // Sanitize disabledSitesByGroupId: remove non-existent groups and site IDs
        if (!empty($this->disabledSitesByGroupId)) {
            $sanitized = [];
            foreach ($this->disabledSitesByGroupId as $groupId => $siteIds) {
                if (!in_array((int) $groupId, $validGroupIds, true)) {
                    continue;
                }
                if (!is_array($siteIds)) {
                    continue;
                }
                $validSiteIds = array_filter(
                    $siteIds,
                    fn($siteId) => $sitesService->getSiteById((int) $siteId) !== null,
                );
                if (!empty($validSiteIds)) {
                    $sanitized[$groupId] = array_values($validSiteIds);
                }
            }
            $this->disabledSitesByGroupId = !empty($sanitized) ? $sanitized : null;
        }

        // Sanitize excludedRoutesByGroupId: remove entries for non-existent groups
        if (!empty($this->excludedRoutesByGroupId)) {
            $this->excludedRoutesByGroupId = array_filter(
                $this->excludedRoutesByGroupId,
                fn($routes, $groupId) => in_array((int) $groupId, $validGroupIds, true),
                ARRAY_FILTER_USE_BOTH,
            );
        }
    }

    public function rules(): array
    {
        return [
            [['enabled'], 'boolean'],
            [['httpMethodsIgnored'], 'required'],
            [['httpMethodsIgnored'], 'each', 'rule' => ['string']],
            [['cookieName'], 'required'],
            [['cookieName'], 'string', 'min' => 1],
            [['cookieName'], 'match', 'pattern' => '/^[a-zA-Z][a-zA-Z0-9_]*$/', 'message' => 'Cookie name must start with a letter and can only contain letters, numbers, and underscores'],
            [['primarySites'], 'each', 'rule' => ['integer']],
            [['globalExcludedRoutes'], 'validateRoutes'],
            [['excludedRoutesByGroupId'], 'validateGroupRoutes'],
        ];
    }

    public function validateRoutes($attribute, $params): void
    {
        if (!is_array($this->$attribute)) {
            return;
        }

        foreach ($this->$attribute as $index => $route) {
            if (!is_array($route) || !isset($route['route']) || empty(trim($route['route']))) {
                $this->addError($attribute, "Route at position " . ($index + 1) . " is invalid or empty.");
                continue;
            }

            $routePath = trim($route['route']);
            if (!str_starts_with($routePath, '/')) {
                $this->addError($attribute, "Route '{$routePath}' must start with a forward slash (/).");
            }
        }
    }

    public function validateGroupRoutes($attribute, $params): void
    {
        if (!is_array($this->$attribute)) {
            return;
        }

        foreach ($this->$attribute as $groupId => $routes) {
            if (!is_array($routes)) {
                continue;
            }

            foreach ($routes as $index => $route) {
                if (!is_array($route) || !isset($route['route']) || empty(trim($route['route']))) {
                    $this->addError($attribute, "Route at position " . ($index + 1) . " for group {$groupId} is invalid or empty.");
                    continue;
                }

                $routePath = trim($route['route']);
                if (!str_starts_with($routePath, '/')) {
                    $this->addError($attribute, "Route '{$routePath}' for group {$groupId} must start with a forward slash (/).");
                }
            }
        }
    }

    public function attributeLabels(): array
    {
        return [
            'enabled' => Craft::t('multi-site-language-redirect', 'Enable Localization'),
            'httpMethodsIgnored' => Craft::t('multi-site-language-redirect', 'Ignored HTTP Methods'),
            'cookieName' => Craft::t('multi-site-language-redirect', 'Cookie Name'),
            'primarySites' => Craft::t('multi-site-language-redirect', 'Primary Sites'),
            'globalExcludedRoutes' => Craft::t('multi-site-language-redirect', 'Global Excluded Routes'),
            'excludedRoutesByGroupId' => Craft::t('multi-site-language-redirect', 'Excluded Routes by Site Group'),
        ];
    }
}
