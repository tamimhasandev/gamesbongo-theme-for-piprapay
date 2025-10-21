<?php
    $theme_meta = [
        'Theme Name'        => 'Games Bongo',
        'Theme URI'         => 'https://gamesbongo.com',
        'Description'       => 'Responsive,Goof, lightweight, fast, and modern UI for Games Bongo.',
        'Version'           => '1.0.2',
        'Author'            => 'Games Bongo',
        'Author URI'        => 'https://gamesbongo.com/',
        'License'           => 'GPL-2.0+',
        'License URI'       => 'http://www.gnu.org/licenses/gpl-2.0.txt',
        'Text Domain'       => 'games-bongo',
        'Domain Path'       => '/gamesbongo',
        'Requires at least' => '1.0.0',
        'Requires PHP'      => '7.4',
    ];
        
    $funcFile = __DIR__ . '/functions.php';
    if (file_exists($funcFile)) {
        require_once $funcFile;
    }
?>