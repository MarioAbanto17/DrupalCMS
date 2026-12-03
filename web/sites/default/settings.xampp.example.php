<?php

/**
 * @file
 * Configuración local de Drupal 11 para Windows + XAMPP / Laragon.
 *
 * El script scripts\setup-xampp.bat copia este archivo a:
 *   web/sites/default/settings.xampp.php (ignorado por Git).
 *
 * Si usas otra clave o nombre de base de datos en XAMPP, edita
 * únicamente tu copia local settings.xampp.php.
 */

$databases['default']['default'] = [
  'database' => 'newscms_drupal',
  'username' => 'root',
  'password' => '',
  'prefix' => '',
  'host' => '127.0.0.1',
  'port' => '3306',
  'isolation_level' => 'READ COMMITTED',
  'namespace' => 'Drupal\\mysql\\Driver\\Database\\mysql',
  'driver' => 'mysql',
  'autoload' => 'core/modules/mysql/src/Driver/Database/mysql/',
];

$settings['hash_salt'] = 'newscms-unsm-drupal11-local-xampp-dev-salt-2026';

$settings['config_sync_directory'] = 'sites/default/files/sync';

$settings['trusted_host_patterns'] = [
  '^localhost$',
  '^127\.0\.0\.1$',
  '^newscms\.local$',
  '^.+\.ddev\.site$',
];

$settings['file_scan_ignore_directories'] = [
  'node_modules',
  'bower_components',
];
