<?php

namespace Drupal\ffm_formatter\Plugin\Field\FieldFormatter;

use Drupal\Core\Field\FieldItemListInterface;
use Drupal\file\Plugin\Field\FieldFormatter\GenericFileFormatter;

/**
 * Plugin implementation of the 'File without icon' formatter.
 *
 * @FieldFormatter(
 *   id = "ffm_formatter_file_without_icon",
 *   label = @Translation("File without icon"),
 *   field_types = {
 *     "file"
 *   }
 * )
 */
class FileWithoutIconFormatter extends GenericFileFormatter {

  /**
   * {@inheritdoc}
   */
  public function viewElements(FieldItemListInterface $items, $langcode) {

    $elements = [];

    foreach ($this->getEntitiesToView($items, $langcode) as $delta => $file) {
      $item = $file->_referringItem;
      $field_parent = $item->getEntity();
      $elements[$delta] = [
        '#theme' => 'ffm_link',
        '#file' => $file,
        '#description' => "<span>" . $field_parent->get('name')->getString() . "</span>",
        '#cache' => [
          'tags' => $file->getCacheTags(),
        ],
      ];
      // Pass field item attributes to the theme function.
      if (isset($item->_attributes)) {
        $elements[$delta] += ['#attributes' => []];
        $elements[$delta]['#attributes'] += $item->_attributes;
        // Unset field item attributes since they have been included in the
        // formatter output and should not be rendered in the field template.
        unset($item->_attributes);
      }
    }

    return $elements;

  }

}
