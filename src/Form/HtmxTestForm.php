<?php

namespace Drupal\thic\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Htmx\Htmx;
use Drupal\taxonomy\TermStorageInterface;

class HtmxTestForm extends FormBase {

  public function getFormId() {
    return 'thic_htmx_test_form';
  }

  public function buildForm(array $form, FormStateInterface $form_state) {
    $brands = [];
    $models = [];

    /** @var \Drupal\taxonomy\TermStorageInterface $term_storage */
    $term_storage = \Drupal::entityTypeManager()->getStorage('taxonomy_term');
    $tree = $term_storage->loadTree('brands_and_models', 0, 2, TRUE);

    // Organize brands and models.
    foreach ($tree as $term) {
      if ($term->depth == 0) {
        // Brand (level 1).
        $brands[$term->id()] = $term->getName();
        $models[$term->id()] = [];
      }
    }
    // Now add models (level 2).
    foreach ($tree as $term) {
      if ($term->depth == 1 && isset($models[$term->parent->target_id])) {
        $models[$term->parent->target_id][$term->id()] = $term->getName();
      }
    }

    $form['brand'] = [
      '#title' => 'Brand',
      '#type' => 'select',
      '#options' => $brands,
    ];

    (new Htmx())
      ->post()
      ->swap('none')
      ->applyTo($form['brand']);

    $form['model'] = [
      '#title' => 'Model',
      '#type' => 'select',
      '#options' => $models[$form_state->getValue('brand', 0)] ?? [],
      '#wrapper_attributes' => ['id' => 'models-wrapper'],
    ];

    (new Htmx())
      ->swapOob(TRUE)
      ->applyTo($form['model'], '#wrapper_attributes');

    return $form;
  }

  public function submitForm(array &$form, FormStateInterface $form_state) {
    // No submission handling needed for this example.
  }
}