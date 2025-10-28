<?php

namespace Drupal\thic\Controller;

use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Drupal\Core\Form\FormBuilderInterface;
use Drupal\Core\Render\RendererInterface;

class HtmxTestController extends ControllerBase {

  /**
   * @var \Drupal\Core\Form\FormBuilderInterface
   */
  protected $formBuilder;

  /**
   * @var \Drupal\Core\Render\RendererInterface
   */
  protected $renderer;

  public function __construct(FormBuilderInterface $form_builder, RendererInterface $renderer) {
    $this->formBuilder = $form_builder;
    $this->renderer = $renderer;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('form_builder'),
      $container->get('renderer')
    );
  }

  /**
   * Returns the HTMX test form.
   */
  public function htmxForm(Request $request) {
    $form = $this->formBuilder->getForm('\Drupal\thic\Form\HtmxTestForm');
    // If this is an HTMX request, return only the form HTML.
    if ($request->headers->get('HX-Request')) {
      return new Response($this->renderer->renderRoot($form));
    }
    // Otherwise, render in a page.
    return [
      '#markup' => '<h2>HTMX Test Form</h2>',
      'form' => $form,
    ];
  }

  public function htmxUpdateModels(Request $request) {
    // Build the form state from the request.
    $input = $request->request->all();
    $form_state = (new \Drupal\Core\Form\FormState())
      ->setValues($input);

    $form_object = \Drupal::formBuilder()->getForm('\Drupal\thic\Form\HtmxTestForm', $form_state);
    // Only return the model select wrapper.
    return new Response($this->renderer->renderRoot($form_object['model']));
  }

}