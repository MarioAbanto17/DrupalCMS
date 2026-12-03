<?php

declare(strict_types=1);

namespace Drupal\newscms_core\Plugin\Block;

use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Provides the 'Marcadores en Vivo' block for Sports News theme & Deportes section.
 */
#[Block(
  id: 'newscms_marcadores_vivo',
  admin_label: new TranslatableMarkup('NewsCMS: Marcadores en Vivo (Sports News)'),
  category: new TranslatableMarkup('NewsCMS'),
)]
class SportsScoreboardBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build(): array {
    $current_path = \Drupal::service('path.current')->getPath();
    $alias = \Drupal::service('path_alias.manager')->getAliasByPath($current_path);
    $always_visible = str_contains(mb_strtolower($alias), 'deportes');

    $matches = [
      [
        'torneo' => 'Fútbol Interfacultades',
        'estado' => 'EN VIVO · 74\'',
        'finalizado' => FALSE,
        'local' => 'Ing. Sistemas UNSM',
        'goles_local' => '2',
        'visita' => 'Ing. Civil UNSM',
        'goles_visita' => '1',
      ],
      [
        'torneo' => 'Vóley Mixto Regional',
        'estado' => 'EN VIVO · Set 3',
        'finalizado' => FALSE,
        'local' => 'UNSM Tarapoto',
        'goles_local' => '2',
        'visita' => 'UNAP Iquitos',
        'goles_visita' => '1',
      ],
      [
        'torneo' => 'Básquet Universitario',
        'estado' => 'FINAL',
        'finalizado' => TRUE,
        'local' => 'Selección UNSM',
        'goles_local' => '78',
        'visita' => 'UCV Tarapoto',
        'goles_visita' => '71',
      ],
      [
        'torneo' => 'Atletismo 4x100m',
        'estado' => 'FINAL',
        'finalizado' => TRUE,
        'local' => 'Posta UNSM',
        'goles_local' => '41.8s',
        'visita' => 'Récord Reg.',
        'goles_visita' => 'ORO',
      ],
    ];

    return [
      '#theme' => 'newscms_sports_scoreboard',
      '#matches' => $matches,
      '#always_visible' => $always_visible,
      '#cache' => [
        'contexts' => ['url.path'],
      ],
    ];
  }

}
