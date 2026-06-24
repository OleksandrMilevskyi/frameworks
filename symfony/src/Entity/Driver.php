<?php

namespace App\Entity;

use App\Repository\DriverRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JsonSerializable;

/**
 * Сутність "Водій" (варіант №47).
 */
#[ORM\Entity(repositoryClass: DriverRepository::class)]
#[ORM\Table(name: 'drivers')]
class Driver implements JsonSerializable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $fullName = null;

    #[ORM\Column(length: 50, unique: true)]
    private ?string $licenseNumber = null;

    #[ORM\Column(length: 10)]
    private ?string $licenseCategory = null;

    #[ORM\Column(length: 20)]
    private ?string $phone = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $birthDate = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $hireDate = null;

    #[ORM\Column(length: 20)]
    private string $status = 'active';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFullName(): ?string
    {
        return $this->fullName;
    }

    public function setFullName(string $fullName): static
    {
        $this->fullName = $fullName;

        return $this;
    }

    public function getLicenseNumber(): ?string
    {
        return $this->licenseNumber;
    }

    public function setLicenseNumber(string $licenseNumber): static
    {
        $this->licenseNumber = $licenseNumber;

        return $this;
    }

    public function getLicenseCategory(): ?string
    {
        return $this->licenseCategory;
    }

    public function setLicenseCategory(string $licenseCategory): static
    {
        $this->licenseCategory = $licenseCategory;

        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(string $phone): static
    {
        $this->phone = $phone;

        return $this;
    }

    public function getBirthDate(): ?\DateTimeImmutable
    {
        return $this->birthDate;
    }

    public function setBirthDate(\DateTimeImmutable $birthDate): static
    {
        $this->birthDate = $birthDate;

        return $this;
    }

    public function getHireDate(): ?\DateTimeImmutable
    {
        return $this->hireDate;
    }

    public function setHireDate(\DateTimeImmutable $hireDate): static
    {
        $this->hireDate = $hireDate;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function jsonSerialize(): mixed
    {
        return [
            'id'              => $this->getId(),
            'fullName'        => $this->getFullName(),
            'licenseNumber'   => $this->getLicenseNumber(),
            'licenseCategory' => $this->getLicenseCategory(),
            'phone'           => $this->getPhone(),
            'birthDate'       => $this->getBirthDate()?->format('Y-m-d'),
            'hireDate'        => $this->getHireDate()?->format('Y-m-d'),
            'status'          => $this->getStatus(),
        ];
    }
}
