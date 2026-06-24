<?php

namespace App\Controller;

use App\Entity\Driver;
use App\Repository\DriverRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * REST CRUD API для сутності "Водій" (варіант №47 — Driver).
 */
#[Route('/api/v1')]
final class DriverController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
    }

    private const REQUIRED_FIELDS = [
        'fullName',
        'licenseNumber',
        'licenseCategory',
        'phone',
        'birthDate',
        'hireDate',
    ];

    #[Route('/drivers', name: 'get_drivers', methods: [Request::METHOD_GET])]
    public function getDrivers(Request $request): JsonResponse
    {
        /** @var DriverRepository $repository */
        $repository = $this->entityManager->getRepository(Driver::class);

        $drivers = $repository->search($request->query->all());

        return new JsonResponse(['data' => $drivers], Response::HTTP_OK);
    }

    #[Route('/drivers/{id}', name: 'get_driver_item', methods: [Request::METHOD_GET])]
    public function getDriver(int $id): JsonResponse
    {
        $driver = $this->entityManager->getRepository(Driver::class)->find($id);

        if (!$driver) {
            return $this->notFound($id);
        }

        return new JsonResponse(['data' => $driver], Response::HTTP_OK);
    }

    #[Route('/drivers', name: 'post_drivers', methods: [Request::METHOD_POST])]
    public function createDriver(Request $request): JsonResponse
    {
        $requestData = json_decode($request->getContent(), true) ?? [];

        foreach (self::REQUIRED_FIELDS as $field) {
            if (empty($requestData[$field])) {
                return new JsonResponse(
                    ['data' => ['error' => "Поле \"{$field}\" є обов'язковим"]],
                    Response::HTTP_BAD_REQUEST
                );
            }
        }

        $driver = new Driver();
        $driver->setFullName($requestData['fullName'])
            ->setLicenseNumber($requestData['licenseNumber'])
            ->setLicenseCategory($requestData['licenseCategory'])
            ->setPhone($requestData['phone'])
            ->setBirthDate(new \DateTimeImmutable($requestData['birthDate']))
            ->setHireDate(new \DateTimeImmutable($requestData['hireDate']))
            ->setStatus($requestData['status'] ?? 'active');

        $this->entityManager->persist($driver);
        $this->entityManager->flush();

        return new JsonResponse(['data' => $driver], Response::HTTP_CREATED);
    }

    #[Route('/drivers/{id}', name: 'patch_drivers', methods: [Request::METHOD_PATCH])]
    public function updateDriver(int $id, Request $request): JsonResponse
    {
        $driver = $this->entityManager->getRepository(Driver::class)->find($id);

        if (!$driver) {
            return $this->notFound($id);
        }

        $requestData = json_decode($request->getContent(), true) ?? [];

        if (isset($requestData['fullName'])) {
            $driver->setFullName($requestData['fullName']);
        }
        if (isset($requestData['licenseNumber'])) {
            $driver->setLicenseNumber($requestData['licenseNumber']);
        }
        if (isset($requestData['licenseCategory'])) {
            $driver->setLicenseCategory($requestData['licenseCategory']);
        }
        if (isset($requestData['phone'])) {
            $driver->setPhone($requestData['phone']);
        }
        if (isset($requestData['birthDate'])) {
            $driver->setBirthDate(new \DateTimeImmutable($requestData['birthDate']));
        }
        if (isset($requestData['hireDate'])) {
            $driver->setHireDate(new \DateTimeImmutable($requestData['hireDate']));
        }
        if (isset($requestData['status'])) {
            $driver->setStatus($requestData['status']);
        }

        $this->entityManager->flush();

        return new JsonResponse(['data' => $driver], Response::HTTP_OK);
    }

    #[Route('/drivers/{id}', name: 'delete_drivers', methods: [Request::METHOD_DELETE])]
    public function deleteDriver(int $id): JsonResponse
    {
        $driver = $this->entityManager->getRepository(Driver::class)->find($id);

        if (!$driver) {
            return $this->notFound($id);
        }

        $this->entityManager->remove($driver);
        $this->entityManager->flush();

        return new JsonResponse([], Response::HTTP_NO_CONTENT);
    }

    private function notFound(int $id): JsonResponse
    {
        return new JsonResponse(
            ['data' => ['error' => 'Не знайдено водія з id ' . $id]],
            Response::HTTP_NOT_FOUND
        );
    }
}
