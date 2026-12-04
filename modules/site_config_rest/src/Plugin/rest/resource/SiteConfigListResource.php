<?php

namespace Drupal\site_config_rest\Plugin\rest\resource;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Attribute\RestResource;

/**
 * Represents SiteConfig records as resources.
 */
#[RestResource(
  id: "site_config_list",
  label: new TranslatableMarkup("Site Config List"),
  uri_paths: [
    "canonical" => "/api/site-config",
  ],
)]
class SiteConfigListResource extends SiteConfigResourceBase {

  /**
   * {@inheritdoc}
   */
  protected function getData(?string $id = NULL): array {
    return $this->siteConfigService->getSiteConfig();
  }

}
