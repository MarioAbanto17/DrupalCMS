<?php

declare(strict_types=1);

namespace Drupal\newscms_core\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Admin form to configure Social Login (OAuth 2.0) for Comments & User Login.
 */
class SocialLoginSettingsForm extends ConfigFormBase {

  /**
   * {@inheritdoc}
   */
  protected function getEditableConfigNames(): array {
    return ['newscms_core.social_login'];
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'newscms_social_login_settings_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $config = $this->config('newscms_core.social_login');

    $form['intro'] = [
      '#markup' => '<p>' . $this->t('Configura los proveedores de <strong>Login Social (OAuth 2.0)</strong> para permitir a los lectores comentar e iniciar sesión con Google, Facebook o X desde el portal Drupal.') . '</p>',
    ];

    $form['enabled'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Mostrar botones de Login Social en comentarios y formulario de acceso'),
      '#default_value' => $config->get('enabled') ?? TRUE,
    ];

    foreach (['google' => 'Google', 'facebook' => 'Facebook', 'x' => 'X (Twitter)'] as $key => $label) {
      $form[$key] = [
        '#type' => 'details',
        '#title' => $label,
        '#open' => TRUE,
      ];
      $form[$key][$key . '_enabled'] = [
        '#type' => 'checkbox',
        '#title' => $this->t('Habilitar acceso con @p', ['@p' => $label]),
        '#default_value' => $config->get($key . '_enabled') ?? TRUE,
      ];
      $form[$key][$key . '_client_id'] = [
        '#type' => 'textfield',
        '#title' => $this->t('Client ID (@p)', ['@p' => $label]),
        '#default_value' => $config->get($key . '_client_id') ?: '',
        '#description' => $this->t('Ingresa el Client ID OAuth 2.0 de @p para activar redirección real de autenticación.', ['@p' => $label]),
      ];
    }

    return parent::buildForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state): void {
    $cfg = $this->config('newscms_core.social_login');
    $cfg->set('enabled', (bool) $form_state->getValue('enabled'));
    foreach (['google', 'facebook', 'x'] as $key) {
      $cfg->set($key . '_enabled', (bool) $form_state->getValue($key . '_enabled'));
      $cfg->set($key . '_client_id', trim((string) $form_state->getValue($key . '_client_id')));
    }
    $cfg->save();

    parent::submitForm($form, $form_state);
  }

}
