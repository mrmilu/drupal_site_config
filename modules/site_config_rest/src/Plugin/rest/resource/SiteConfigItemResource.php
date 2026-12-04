<?php

namespace Drupal\site_config_rest\Plugin\rest\resource;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\rest\Attribute\RestResource;

/**
 * Represents SiteConfig records as resources.
 */
#[RestResource(
  id: "site_config_item",
  label: new TranslatableMarkup("Site Config Item"),
  uri_paths: [
    "canonical" => "/api/site-config/{id}",
  ],
)]
class SiteConfigItemResource extends SiteConfigResourceBase {

  /**
   * {@inheritdoc}
   */
  protected function getData(?string $id = NULL): array {
    return $this->siteConfigService->getSiteConfigById($id);
  }

}
