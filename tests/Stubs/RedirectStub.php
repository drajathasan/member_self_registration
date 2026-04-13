<?php
declare(strict_types=1);

namespace MemberSelfRegistration\Tests\Stubs;

class RedirectStub
{
    public string $lastMessage = '';
    public string $lastKey     = '';

    public function back(): self { return $this; }
    public function withMessage(string $key, string $msg): self
    {
        $this->lastKey     = $key;
        $this->lastMessage = $msg;
        return $this;
    }
    public function simbioAJAX(string $url): void {}
}
