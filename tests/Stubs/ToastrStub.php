<?php
declare(strict_types=1);

namespace MemberSelfRegistration\Tests\Stubs;

class ToastrStub
{
    public string $message;
    public string $type = '';

    public function __construct(string $message) { $this->message = $message; }
    public function success(): self { $this->type = 'success'; return $this; }
    public function error(): self   { $this->type = 'error';   return $this; }
    public function jsAlert(): self { return $this; }
}
