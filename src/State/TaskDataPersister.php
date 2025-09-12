<?php

namespace App\State;

use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Task;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Core\Exception\AuthenticationCredentialsNotFoundException;

/**
 * @implements ProcessorInterface<Task, Task>
 */
class TaskDataPersister implements ProcessorInterface
{
    private EntityManagerInterface $entityManager;
    private Security $security;

    public function __construct(EntityManagerInterface $entityManager, Security $security)
    {
        $this->entityManager = $entityManager;
        $this->security = $security;
    }

    public function process(mixed $data, HttpOperation|Operation $operation, array $uriVariables = [], array $context = []): Task
    {

        $user = $this->security->getUser();
        if (!$user instanceof User) {
            throw new AuthenticationCredentialsNotFoundException('User must be authenticated');
        }

        $now = new \DateTime();

        // POST NEW
        if ($operation instanceof HttpOperation && $operation->getMethod() === Request::METHOD_POST) {
            $data->setUser($user);
            $data->setCreatedAt($now);
            $data->setUpdatedAt($now);
        }

        // PATCH EDIT
        if ($operation instanceof HttpOperation && $operation->getMethod() === Request::METHOD_PATCH) {
            $data->setUpdatedAt($now);
        }

        $this->entityManager->persist($data);
        $this->entityManager->flush();

        return $data;
    }
}
