<?php

namespace App\Serializer;

use App\State\TaskCollection;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class TaskCollectionNormalizer implements NormalizerInterface
{
    public function __construct(private NormalizerInterface $decorated) {}

    /**
     * @param mixed $data
     * @param string|null $format
     * @param array<string, mixed> $context
     */
    public function supportsNormalization($data, string $format = null, array $context = []): bool
    {
        return $data instanceof TaskCollection;
    }

    /**
     * @param TaskCollection|mixed $data
     * @param string|null $format
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    public function normalize($data, string $format = null, array $context = []): array
    {
        if (!$data instanceof TaskCollection) {
            /** @var array<string, mixed> $normalized */
            $normalized = (array) $this->decorated->normalize($data, $format, $context);
            return $normalized;
        }

        $member = [];
        foreach ($data as $task) {
            /** @var array<string, mixed> $normalizedTask */
            $normalizedTask = (array) $this->decorated->normalize($task, $format, [
                'groups' => ['task:read'],
            ]);
            $member[] = $normalizedTask;
        }

        return [
            '@context' => '/api/contexts/Task',
            '@type' => 'hydra:Collection',
            'hydra:totalItems' => $data->getTotalItems(),
            'hydra:member' => $member,
            'currentPage' => $data->getCurrentPage(),
            'itemsPerPage' => $data->getPerPage(),
            'totalPages' => $data->getTotalPages(),
        ];
    }

    public function getSupportedTypes(?string $format): array
    {
        return [
            TaskCollection::class => true,
        ];
    }
}
