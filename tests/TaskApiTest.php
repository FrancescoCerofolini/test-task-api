<?php

namespace App\Tests;

use App\Entity\User;
use App\Kernel;
use Doctrine\ORM\EntityManagerInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class TaskApiTest extends WebTestCase
{
    private KernelBrowser $client;

    /** @var EntityManagerInterface */
    private $entityManager;

    protected static function getKernelClass(): string
    {
        return Kernel::class;
    }

    protected function setUp(): void
    {
        $this->client = static::createClient();
        /** @var EntityManagerInterface $em */
        $em = $this->client->getContainer()->get(EntityManagerInterface::class);
        $this->entityManager = $em;
    }

    #[Test]
    public function testGetTasksPublicEndpoint(): void
    {
        $this->client->request('GET', '/api/tasks', [], [], [
            'HTTP_ACCEPT' => 'application/ld+json',
        ]);

        $this->assertResponseIsSuccessful();

        $contentType = $this->client->getResponse()->headers->get('content-type');
        $this->assertTrue(
            str_contains((string) $contentType, 'application/ld+json')
            || str_contains((string) $contentType, 'application/json'),
            sprintf('Unexpected content-type: %s', $contentType)
        );

        $responseData = json_decode((string) $this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
    }

    #[Test]
    public function testPostTaskWithoutAuthentication(): void
    {
        $payload = [
            'title' => 'Test task',
            'description' => 'Test description',
        ];

        $this->client->request(
            'POST',
            '/api/tasks',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/ld+json',
                'HTTP_ACCEPT' => 'application/ld+json, application/json',
            ],
            (string) json_encode($payload)
        );

        $this->assertResponseStatusCodeSame(401);

        $contentType = $this->client->getResponse()->headers->get('content-type');
        $this->assertTrue(
            str_contains((string) $contentType, 'application/ld+json')
            || str_contains((string) $contentType, 'application/json'),
            sprintf('Unexpected content-type: %s', $contentType)
        );
    }

    #[Test]
    public function testPostTaskWithAuthentication(): void
    {
        /** @var User|null $user */
        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'demo@example.com']);
        $this->assertNotNull($user);

        $token = $this->getJwtToken($user);

        $payload = [
            'title' => 'Test authenticated task',
            'description' => 'Test description with auth',
        ];

        $this->client->request(
            'POST',
            '/api/tasks',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/ld+json',
                'HTTP_ACCEPT' => 'application/ld+json, application/json',
                'HTTP_AUTHORIZATION' => 'Bearer ' . $token,
            ],
            (string) json_encode($payload)
        );

        $this->assertResponseStatusCodeSame(201);

        $contentType = $this->client->getResponse()->headers->get('content-type');
        $this->assertTrue(
            str_contains((string) $contentType, 'application/ld+json')
            || str_contains((string) $contentType, 'application/json'),
            sprintf('Unexpected content-type: %s', $contentType)
        );

        $responseData = json_decode((string) $this->client->getResponse()->getContent(), true);
        $this->assertIsArray($responseData);
        $this->assertEquals('Test authenticated task', $responseData['title']);
        $this->assertArrayHasKey('user', $responseData);
        $this->assertEquals($user->getId(), $responseData['user']['id']);
    }

    #[Test]
    public function testPostTaskWithInvalidTitle(): void
    {
        /** @var User|null $user */
        $user = $this->entityManager->getRepository(User::class)
            ->findOneBy(['email' => 'demo@example.com']);
        $this->assertNotNull($user);

        $token = $this->getJwtToken($user);

        $payload = [
            'title' => 'AB', // titolo troppo corto
            'description' => 'Test description',
        ];

        $this->client->request(
            'POST',
            '/api/tasks',
            [],
            [],
            [
                'CONTENT_TYPE' => 'application/ld+json',
                'HTTP_AUTHORIZATION' => 'Bearer ' . $token,
            ],
            (string) json_encode($payload)
        );

        $this->assertResponseStatusCodeSame(422);
    }

    private function getJwtToken(User $user): string
    {
        /** @var JWTTokenManagerInterface $jwtManager */
        $jwtManager = $this->client->getContainer()->get(JWTTokenManagerInterface::class);
        return $jwtManager->create($user);
    }
}
