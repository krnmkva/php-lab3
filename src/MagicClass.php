<?php

namespace App;

class MagicClass
{
    private $data = [];

    public function __construct()
    {
        echo "__construct\n";
    }

    public function __destruct()
    {
        echo "__destruct\n";
    }

    public function __call($name, $arguments)
    {
        echo "__call\n";
    }

    public static function __callStatic($name, $arguments)
    {
        echo "__callStatic\n";
    }

    public function __get($name)
    {
        echo "__get\n";
        return $this->data[$name] ?? null;
    }

    public function __set($name, $value)
    {
        echo "__set\n";
        $this->data[$name] = $value;
    }

    public function __isset($name)
    {
        echo "__isset\n";
        return isset($this->data[$name]);
    }

    public function __unset($name)
    {
        echo "__unset\n";
        unset($this->data[$name]);
    }

    public function __sleep()
    {
        echo "__sleep\n";
        return ['data'];
    }

    public function __wakeup()
    {
        echo "__wakeup\n";
    }

    public function __toString()
    {
        return "__toString";
    }

    public function __invoke()
    {
        echo "__invoke\n";
    }

    public static function __set_state($properties)
    {
        echo "__set_state\n";

        $object = new self();
        $object->data = $properties['data'];

        return $object;
    }

    public function __clone()
    {
        echo "__clone\n";
    }

    public function __debugInfo()
    {
        echo "__debugInfo\n";
        return $this->data;
    }
}