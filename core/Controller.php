<?php
namespace Core;

abstract class Controller
{
    protected function view(string $view, array $data = [], ?string $layout = null): void
    { View::make($view, $data, $layout); }
}