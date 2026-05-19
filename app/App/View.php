<?php
namespace Kuncoro\FuzzyLogicNilai\App;

class View
{
    public static function render(string $view, ?object $model = null): void
    {
        $model = (object) $model;
        require __DIR__ . "/../View/" . $view . ".php";
    }
}