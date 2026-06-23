<?php
namespace Middleware;

interface Middleware
{
    public function before(): void;
}