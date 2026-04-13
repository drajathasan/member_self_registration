<?php
declare(strict_types=1);

namespace MemberSelfRegistration\Tests\Stubs;

class PluginsStub
{
    public static function getInstance(): self { return new self(); }
    public function execute(string $hook, array $data = []): void {}
    public function loadPlugins(): void {}
    public function getMenus(string $type): array { return []; }
}
