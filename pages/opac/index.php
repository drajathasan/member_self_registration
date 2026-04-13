<?php
use SLiMS\Url;

defined('INDEX_AUTH') or die('Direct access is not allowed!');

$schema = getActiveSchemaData();
if ($schema === null) throw new Exception("Tidak ada Skema yang aktif.");

// Fix typo: 'actuion' → 'action'
$action = $_POST['action'] ?? $_GET['action'] ?? null;

if ($action !== null) action('save', ['schema' => $schema]);

if (!isset($opac)) $opac = $this;

$path = str_replace(['\'', '"'], '', strip_tags($_GET['p']));

// Show error message if any
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['self_regis_error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
        . htmlspecialchars($_SESSION['self_regis_error'])
        . '<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>'
        . '</div>';
    unset($_SESSION['self_regis_error']);
}

echo formGenerator($schema, actionUrl: Url::getSelf(fn($self) => $self . '?p=' . $path), opac: $opac);
