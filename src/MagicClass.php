<?php

namespace App;

class MagicClass
{
    private $data = [];

    public function __construct()
    {
        echo "__construct вызван<br>\n";
    }

    public function __destruct()
    {
        echo "__destruct вызван<br>\n";
    }

    public function __call($name, $arguments)
    {
        echo "__call вызван (метод: $name)<br>\n";
    }

    public static function __callStatic($name, $arguments)
    {
        echo "__callStatic вызван (метод: $name)<br>\n";
    }

    public function __get($name)
    {
        echo "__get вызван (свойство: $name)<br>\n";
        return $this->data[$name] ?? null;
    }

    public function __set($name, $value)
    {
        echo "__set вызван (свойство: $name = $value)<br>\n";
        $this->data[$name] = $value;
    }

    public function __isset($name)
    {
        echo "__isset вызван (свойство: $name)<br>\n";
        return isset($this->data[$name]);
    }

    public function __unset($name)
    {
        echo "__unset вызван (свойство: $name)<br>\n";
        unset($this->data[$name]);
    }

    public function __sleep()
    {
        echo "__sleep вызван<br>\n";
        return ['data'];
    }

    public function __wakeup()
    {
        echo "__wakeup вызван<br>\n";
    }

    public function __toString()
    {
        echo "__toString вызван<br>\n";
        return "MagicClass как строка";
    }

    public function __invoke($arg = null)
    {
        echo "__invoke вызван (аргумент: " . var_export($arg, true) . ")<br>\n";
    }

    public static function __set_state($an_array)
    {
        echo "__set_state вызван<br>\n";
        return new self();
    }

    public function __clone()
    {
        echo "__clone вызван<br>\n";
    }

    public function __debugInfo()
    {
        echo "__debugInfo вызван<br>\n";
        return ['data' => $this->data];
    }
}