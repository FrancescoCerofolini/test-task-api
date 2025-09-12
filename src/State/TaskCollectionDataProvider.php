<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Repository\TaskRepository;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * @implements ProviderInterface<TaskCollection>
 */
class TaskCollectionDataProvider implements ProviderInterface
{
    private TaskRepository $taskRepository;
    private RequestStack $requestStack;

    public function __construct(TaskRepository $taskRepository, RequestStack $requestStack) {
        $this->taskRepository = $taskRepository;
        $this->requestStack = $requestStack;
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        $request = $this->requestStack->getCurrentRequest();

        $status = $request?->query->get('status');
        $status = is_string($status) ? $status : null;

        $page = max(1, (int) $request?->query->get('page', 1));
        $perPage = min(100, max(1, (int) $request?->query->get('itemsPerPage', 30)));

        $tasks = $this->taskRepository->findForList($status, $page, $perPage);
        $totalItems = $this->taskRepository->countForList($status);

        return new TaskCollection($tasks, $totalItems, $page, $perPage);
    }
}
