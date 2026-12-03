<?php

/**
 * @file
 * Idempotent synchronization script for NewsCMS Drupal 11 improvements:
 * 1. Fixes /rss.xml (views.view.frontpage feed_1) so published 'noticia' nodes appear automatically.
 * 2. Removes duplicate 'Inicio' menu link in 'main' menu.
 * 3. Adds 'Panel Drupal' link to 'account' menu for editorial/admin roles.
 * 4. Places SportsScoreboardBlock in 'hero' region for Sports News theme.
 * 5. Enriches Social Feed config with embedded latest posts/tweets.
 * 6. Grants native Drupal admin screen permissions to 'editor' and 'redactor'.
 */

use Drupal\block\Entity\Block;
use Drupal\menu_link_content\Entity\MenuLinkContent;
use Drupal\user\Entity\Role;
use Drupal\views\Entity\View;

// 1. Fix /rss.xml feed in views.view.frontpage so it lists published 'noticia' nodes.
$view = View::load('frontpage');
if ($view) {
  $display = &$view->getDisplay('feed_1');
  if ($display) {
    $display['display_options']['defaults']['filters'] = FALSE;
    $display['display_options']['defaults']['filter_groups'] = FALSE;
    $display['display_options']['filter_groups'] = [
      'operator' => 'AND',
      'groups' => [1 => 'AND'],
    ];
    $display['display_options']['filters'] = [
      'status' => [
        'id' => 'status',
        'table' => 'node_field_data',
        'field' => 'status',
        'entity_type' => 'node',
        'entity_field' => 'status',
        'plugin_id' => 'boolean',
        'value' => '1',
        'group' => 1,
      ],
      'type' => [
        'id' => 'type',
        'table' => 'node_field_data',
        'field' => 'type',
        'entity_type' => 'node',
        'entity_field' => 'type',
        'plugin_id' => 'bundle',
        'value' => ['noticia' => 'noticia'],
        'group' => 1,
      ],
    ];
    $display['display_options']['pager']['options']['items_per_page'] = 20;
    $display['display_options']['style']['options']['description'] = 'Últimas noticias publicadas en NewsCMS — Portal Informativo Universitario UNSM.';
    $view->save();
    echo "[OK] Vista RSS (/rss.xml) actualizada para publicar noticias automáticamente.\n";
  }
}

// 2. Remove duplicate 'Inicio' custom menu link (keep Drupal's native standard.front_page or single link).
$mlc_storage = \Drupal::entityTypeManager()->getStorage('menu_link_content');
$inicio_links = $mlc_storage->loadByProperties([
  'menu_name' => 'main',
  'title' => 'Inicio',
]);
foreach ($inicio_links as $link) {
  $link->delete();
  echo "[OK] Enlace duplicado 'Inicio' eliminado del menú principal.\n";
}

// 3. Ensure 'Panel Drupal' shortcut exists in 'account' menu for users who can access /admin/content.
$panel_links = $mlc_storage->loadByProperties([
  'menu_name' => 'account',
  'title' => 'Panel Drupal',
]);
if (!$panel_links) {
  MenuLinkContent::create([
    'title' => 'Panel Drupal',
    'link' => ['uri' => 'internal:/admin/content'],
    'menu_name' => 'account',
    'weight' => -10,
    'expanded' => FALSE,
  ])->save();
  echo "[OK] Acceso directo 'Panel Drupal' añadido al menú de cuenta.\n";
}

// 4. Place SportsScoreboardBlock in 'hero' region right under Ticker.
if (!Block::load('newscms_sports_scoreboard_block')) {
  Block::create([
    'id' => 'newscms_sports_scoreboard_block',
    'theme' => 'newscms',
    'region' => 'hero',
    'weight' => 1,
    'plugin' => 'newscms_marcadores_vivo',
    'settings' => [
      'id' => 'newscms_marcadores_vivo',
      'label' => 'NewsCMS: Marcadores en Vivo',
      'label_display' => '0',
    ],
    'status' => TRUE,
  ])->save();
  echo "[OK] Bloque 'Marcadores en Vivo (Sports News)' ubicado en la región Hero.\n";
}

// 5. Enrich Social Feed with latest embedded posts/tweets.
\Drupal::configFactory()->getEditable('newscms_core.social')
  ->set('links', [
    [
      'plataforma' => 'Facebook',
      'titulo' => 'UNSM Página Oficial',
      'descripcion' => 'Comunicados académicos, transmisiones en vivo y agenda institucional.',
      'ultimo_post' => 'Inauguramos nuestro Laboratorio de Inteligencia Artificial con servidores GPU para proyectos amazónicos de pregrado y posgrado. #UNSM #Investigación',
      'fecha_post' => 'Hace 2 horas',
      'url' => 'https://www.facebook.com/unsm.edu.pe',
      'visible' => TRUE,
    ],
    [
      'plataforma' => 'Instagram',
      'titulo' => '@unsm.oficial',
      'descripcion' => 'Fotoperiodismo del campus, vida universitaria y cobertura cultural.',
      'ultimo_post' => 'Postales del Festival Universitario de Cine y Artes Amazónicas desde el Auditorio Central. ¡Ingreso libre toda la semana! #CulturaAmazónica',
      'fecha_post' => 'Hace 4 horas',
      'url' => 'https://www.instagram.com/',
      'visible' => TRUE,
    ],
    [
      'plataforma' => 'X',
      'titulo' => '@NewsCMS_UNSM',
      'descripcion' => 'Alertas informativas en tiempo real y titulares de última hora.',
      'ultimo_post' => 'ÚLTIMA HORA: El Consejo Universitario aprobó 35 becas integrales de movilidad internacional 2026 para estudiantes del quinto superior. #BecasUNSM',
      'fecha_post' => 'Hace 35 min',
      'url' => 'https://x.com/',
      'visible' => TRUE,
    ],
    [
      'plataforma' => 'TikTok',
      'titulo' => '@unsm.universidad',
      'descripcion' => 'Resúmenes en video de ciencia, deportes y proyectos estudiantiles.',
      'ultimo_post' => 'Mira cómo el rover autónomo de nuestro equipo de Robótica superó las pruebas LiDAR rumbo a la gran final nacional. #RobóticaUNSM',
      'fecha_post' => 'Ayer · 18:20',
      'url' => 'https://www.tiktok.com/',
      'visible' => TRUE,
    ],
  ])
  ->save();
echo "[OK] Feed de Redes Sociales actualizado con últimos posts/tweets embebidos.\n";

// 6. Enable Social Login defaults.
$sl_config = \Drupal::configFactory()->getEditable('newscms_core.social_login');
if ($sl_config->get('enabled') === NULL) {
  $sl_config
    ->set('enabled', TRUE)
    ->set('google_enabled', TRUE)
    ->set('facebook_enabled', TRUE)
    ->set('x_enabled', TRUE)
    ->save();
  echo "[OK] Configuración de Login Social inicializada.\n";
}

// 7. Grant faithful Drupal admin navigation & screen permissions to Editor and Redactor.
$editor = Role::load('editor');
if ($editor) {
  foreach (['access administration pages', 'access navigation', 'access taxonomy overview'] as $perm) {
    $editor->grantPermission($perm);
  }
  $editor->save();
  echo "[OK] Permisos administrativos Drupal actualizados para 'Editor General'.\n";
}

$redactor = Role::load('redactor');
if ($redactor) {
  foreach (['access administration pages', 'access navigation'] as $perm) {
    $redactor->grantPermission($perm);
  }
  $redactor->save();
  echo "[OK] Permisos administrativos Drupal actualizados para 'Redactor Universitario'.\n";
}

echo "=== Sincronización NewsCMS completada ===\n";
