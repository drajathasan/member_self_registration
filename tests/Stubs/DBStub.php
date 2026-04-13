<?php
declare(strict_types=1);

namespace MemberSelfRegistration\Tests\Stubs;

/**
 * Minimal PDOStatement stub for testing DB interactions.
 */
class PDOStatementStub
{
    private int $rowCount;
    private array $rows;
    private int $cursor = 0;

    public function __construct(int $rowCount = 0, array $rows = [])
    {
        $this->rowCount = $rowCount;
        $this->rows     = $rows;
    }

    public function execute(array $params = []): bool { return true; }
    public function rowCount(): int { return $this->rowCount; }
    public function fetch(int $mode = \PDO::FETCH_ASSOC): array|false
    {
        return $this->rows[$this->cursor++] ?? false;
    }
    public function fetchObject(): object|false
    {
        $row = $this->rows[$this->cursor++] ?? false;
        return $row ? (object)$row : false;
    }
}

/**
 * DB stub — configure expected query results via static methods.
 */
class DBStub
{
    /** @var array<string, PDOStatementStub> */
    private static array $stubs = [];

    public static function getInstance(): self
    {
        return new self();
    }

    /**
     * Register a stub result for a query pattern.
     * Pattern is matched via str_contains (case-insensitive).
     */
    public static function willReturn(string $pattern, int $rowCount, array $rows = []): void
    {
        self::$stubs[strtolower($pattern)] = new PDOStatementStub($rowCount, $rows);
    }

    public static function reset(): void
    {
        self::$stubs = [];
    }

    public function prepare(string $sql): PDOStatementStub
    {
        foreach (self::$stubs as $pattern => $stub) {
            if (str_contains(strtolower($sql), $pattern)) {
                return $stub;
            }
        }
        return new PDOStatementStub(0);
    }

    public function query(string $sql): PDOStatementStub
    {
        return $this->prepare($sql);
    }
}
