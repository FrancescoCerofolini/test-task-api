<?php

namespace App\State;

use App\Entity\Task;
use IteratorAggregate;
use Symfony\Component\Serializer\Attribute\Groups;
use Traversable;

/**
 * @implements IteratorAggregate<int, Task>
 */
class TaskCollection implements IteratorAggregate
{
    /** @var Task[] */
    private array $tasks;
    #[Groups("task:read")]
    private int $totalItems;
    #[Groups("task:read")]

    private int $currentPage;
    #[Groups("task:read")]

    private int $perPage;
    #[Groups("task:read")]

    private int $totalPages;
    /**
     * @param Task[] $tasks
     */
    public function __construct(array $tasks, int $totalItems, int $currentPage, int $perPage)
    {
        $this->tasks = $tasks;
        $this->totalItems = $totalItems;
        $this->currentPage = $currentPage;
        $this->perPage = $perPage;
        $this->totalPages = (int) ceil($totalItems / $perPage);
    }

    public function getIterator(): Traversable
    {
        foreach ($this->tasks as $task) {
            yield $task;
        }
    }

    public function getTotalItems(): int
    {
        return $this->totalItems;
    }

    public function getCurrentPage(): int
    {
        return $this->currentPage;
    }

    public function getPerPage(): int
    {
        return $this->perPage;
    }

    public function getTotalPages(): int
    {
        return $this->totalPages;
    }
}
